<?php

/**
 * License plate scan controller
 * Server Python OCR when available; otherwise browser OCR + server lookup.
 */

require_once 'services/SmartPythonOCR.php';
require_once 'services/LicensePlateAutoCorrection.php';
require_once 'models/CarOwner.php';

class RealTextScanController {
    
    private $realTextOcr;
    private $autoCorrection;
    private $carOwnerModel;
    private $ocrInfo;
    
    public function __construct() {
        require_once 'config/database.php';
        $database = new Database();
        $dbConnection = $database->getConnection();
        
        if (!$dbConnection) {
            throw new Exception(__('err_db_connect'));
        }
        
        $this->realTextOcr = new SmartPythonOCR();
        $this->autoCorrection = new LicensePlateAutoCorrection();
        $this->carOwnerModel = new CarOwner($dbConnection);
        $this->ocrInfo = $this->realTextOcr->getPythonInfo();
    }
    
    /**
     * Process scan: server OCR, or plate lookup from browser OCR.
     */
    public function handleScan() {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-cache, must-revalidate');
        
        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => __('err_unauthorized')]);
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => __('err_method_not_allowed')]);
            exit;
        }

        // Browser OCR path: plate already recognized client-side
        $browserPlate = strtoupper(preg_replace('/[^A-Z0-9]/', '', $_POST['plate_number'] ?? ''));
        $browserConfidence = floatval($_POST['confidence'] ?? 0.7);
        $browserMethod = $_POST['ocr_method'] ?? 'browser_tesseract';

        if ($browserPlate !== '') {
            $this->respondWithPlateLookup($browserPlate, $browserConfidence, $browserMethod, null);
            return;
        }
        
        $imageData = $_POST['image_data'] ?? '';
        
        if (empty($imageData)) {
            echo json_encode(['success' => false, 'message' => __('err_missing_image')]);
            exit;
        }
        
        try {
            $ocrResult = $this->realTextOcr->recognizePlateFromData($imageData);

            // Tell frontend to use browser OCR instead of failing hard
            if (empty($ocrResult['success']) && !empty($ocrResult['host_limitation'])) {
                echo json_encode([
                    'success' => false,
                    'use_browser_ocr' => true,
                    'message' => $ocrResult['message'] ?? __('err_ocr_host'),
                    'detail' => $ocrResult['detail'] ?? null
                ]);
                return;
            }
            
            if (!empty($ocrResult['success'])) {
                $this->respondWithPlateLookup(
                    $ocrResult['plate_number'],
                    $ocrResult['confidence'],
                    $ocrResult['method'] ?? 'smart_plate_ocr',
                    $ocrResult
                );
            } else {
                echo json_encode([
                    'success' => false,
                    'use_browser_ocr' => true,
                    'message' => __('msg_ocr_failed', ['message' => $ocrResult['message'] ?? ''])
                ]);
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'use_browser_ocr' => true,
                'message' => __('msg_ocr_error', ['message' => $e->getMessage()])
            ]);
        }
    }

    /**
     * Shared owner lookup + auto-correction response.
     */
    private function respondWithPlateLookup($recognizedPlate, $originalConfidence, $method, $ocrResult) {
        $recognizedPlate = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string)$recognizedPlate));
        $processingTime = $ocrResult['processing_time_ms'] ?? null;

        $ownerResult = $this->carOwnerModel->findByLicensePlate($recognizedPlate);
        
        if ($ownerResult['success']) {
            $cleanOwnerData = $ownerResult['data'];
            if (isset($cleanOwnerData['face_data'])) {
                unset($cleanOwnerData['face_data']);
            }
            
            echo json_encode([
                'success' => true,
                'recognition_type' => 'plate',
                'recognition_content' => $recognizedPlate,
                'confidence' => $originalConfidence,
                'method' => $method,
                'processing_time_ms' => $processingTime,
                'owner_data' => $cleanOwnerData,
                'message' => __('msg_ocr_owner_found'),
                'auto_correction' => [
                    'applied' => false,
                    'reason' => __('msg_direct_match')
                ]
            ]);
            return;
        }

        $correctionResult = $this->autoCorrection->processAutoCorrection($recognizedPlate, $originalConfidence);
        
        if ($correctionResult['success']) {
            $cleanOwnerData = null;
            if ($correctionResult['owner_info']['success'] && isset($correctionResult['owner_info']['data'])) {
                $cleanOwnerData = $correctionResult['owner_info']['data'];
                if (isset($cleanOwnerData['face_data'])) {
                    unset($cleanOwnerData['face_data']);
                }
            }
            
            echo json_encode([
                'success' => true,
                'recognition_type' => 'plate',
                'recognition_content' => $correctionResult['corrected_plate'],
                'confidence' => $correctionResult['corrected_confidence'],
                'method' => $method . '_auto_corrected',
                'processing_time_ms' => $processingTime,
                'owner_data' => $cleanOwnerData,
                'message' => __('msg_auto_corrected', ['plate' => $correctionResult['corrected_plate']]),
                'auto_correction' => [
                    'applied' => true,
                    'original_plate' => $correctionResult['original_plate'],
                    'corrected_plate' => $correctionResult['corrected_plate'],
                    'similarity' => $correctionResult['similarity'],
                    'confidence_boost' => $correctionResult['confidence_boost'],
                    'reason' => __('msg_auto_corrected_reason'),
                    'all_similar' => $correctionResult['all_similar']
                ]
            ]);
            return;
        }

        echo json_encode([
            'success' => true,
            'recognition_type' => 'plate',
            'recognition_content' => $recognizedPlate,
            'confidence' => $originalConfidence,
            'method' => $method,
            'processing_time_ms' => $processingTime,
            'owner_data' => null,
            'message' => __('msg_ocr_no_owner', ['plate' => $recognizedPlate]),
            'auto_correction' => [
                'applied' => false,
                'reason' => __('msg_no_similar')
            ]
        ]);
    }
    
    public function showScanPage() {
        $ocrInfo = $this->ocrInfo;
        $serverOcrRunnable = !empty($ocrInfo['is_runnable']);
        include 'views/real_text_scan/index.php';
    }
}
?>
