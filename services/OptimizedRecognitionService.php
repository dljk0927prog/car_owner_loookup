<?php

/**
 * ä¼˜åŒ–çš„è¯†åˆ«æœåŠ¡
 * ä¸“æ³¨äºŽè½¦ç‰Œè¯†åˆ«ï¼Œç§»é™¤ä¸å¿…è¦çš„å¤æ‚é€»è¾‘
 */
class OptimizedRecognitionService {
    
    private $ocrService;
    
    public function __construct() {
        require_once 'services/RealTextOCR.php';
        $this->ocrService = new RealTextOCR();
    }
    
    /**
     * ä»Žæ–‡ä»¶è¯†åˆ«è½¦ç‰Œå·ç 
     */
    public function recognizeLicensePlateFromFile($imagePath) {
        try {
            // æ£€æŸ¥æ–‡ä»¶æ˜¯å¦å­˜åœ¨
            if (!file_exists($imagePath)) {
                return [
                    'success' => false,
                    'message' => 'å›¾åƒæ–‡ä»¶ä¸å­˜åœ¨'
                ];
            }
            
            // ä½¿ç”¨RealTextOCRè¿›è¡Œè¯†åˆ«
            $result = $this->ocrService->recognizePlateFromFile($imagePath);
            
            if ($result['success']) {
                $plateNumber = $result['plate_number'];
                
                // æ¸…ç†å’ŒéªŒè¯è½¦ç‰Œå·
                $cleanedPlate = $this->cleanPlateNumber($plateNumber);
                
                if ($this->validateLicensePlate($cleanedPlate)) {
                    return [
                        'success' => true,
                        'plate_number' => $cleanedPlate,
                        'confidence' => $result['confidence'] ?? 0.8,
                        'method' => $result['method'] ?? 'optimized_ocr',
                        'processing_time_ms' => $result['processing_time_ms'] ?? 0
                    ];
                } else {
                    return [
                        'success' => false,
                        'message' => 'è¯†åˆ«ç»“æžœä¸ç¬¦åˆè½¦ç‰Œæ ¼å¼ï¼š' . $cleanedPlate
                    ];
                }
            }
            
            return $result;
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'è¯†åˆ«è¿‡ç¨‹ä¸­å‘ç”Ÿé”™è¯¯ï¼š' . $e->getMessage()
            ];
        }
    }
    
    /**
     * æ¸…ç†è½¦ç‰Œå·ç 
     */
    private function cleanPlateNumber($plateNumber) {
        // ç§»é™¤æ‰€æœ‰éžå­—æ¯æ•°å­—å­—ç¬¦
        $plateNumber = preg_replace('/[^A-Za-z0-9]/', '', $plateNumber);
        
        // è½¬æ¢ä¸ºå¤§å†™
        $plateNumber = strtoupper($plateNumber);
        
        // é™åˆ¶é•¿åº¦
        if (strlen($plateNumber) > 10) {
            $plateNumber = substr($plateNumber, 0, 10);
        }
        
        return $plateNumber;
    }
    
    /**
     * éªŒè¯è½¦ç‰Œæ ¼å¼
     */
    private function validateLicensePlate($plateNumber) {
        // é©¬æ¥è¥¿äºšè½¦ç‰Œæ ¼å¼éªŒè¯
        $patterns = [
            '/^[A-Z]{3}[0-9]{4}$/',      // æ ‡å‡†æ ¼å¼ï¼š3å­—æ¯+4æ•°å­— (å¦‚PPU5500)
            '/^[A-Z]{2}[0-9]{4}[A-Z]$/', // 2å­—æ¯+4æ•°å­—+1å­—æ¯
            '/^[A-Z]{1}[0-9]{4}[A-Z]{2}$/', // 1å­—æ¯+4æ•°å­—+2å­—æ¯
            '/^[A-Z]{1,6}[0-9]{1,6}$/',  // é€šç”¨æ ¼å¼
            '/^[A-Z0-9]{3,10}$/'          // æœ€å®½æ¾æ ¼å¼ï¼š3-10ä½
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $plateNumber)) {
                return true;
            }
        }
        
        return false;
    }
}
?>
