<?php
require_once 'models/CarOwner.php';

class FaceInputController {
    private $database;
    private $carOwner;

    public function __construct() {
        $this->database = new Database();
        $this->carOwner = new CarOwner($this->database->getConnection());
    }

    public function index() {
        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            header('Location: index.php?page=login');
            exit;
        }

        $owner_id = $_GET['owner_id'] ?? '';
        $owner_name = $_GET['owner_name'] ?? '';

        if (empty($owner_id) || empty($owner_name)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        // 获取车主信息
        if (!$this->carOwner->getById($owner_id)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        include 'views/face_input/index.php';
    }

    public function save() {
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

        $owner_id = $_POST['owner_id'] ?? '';
        $face_data = $_POST['face_data'] ?? '';

        if (empty($owner_id)) {
            echo json_encode(['success' => false, 'message' => __('err_missing_owner_id')]);
            exit;
        }

        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            // 处理人脸数据 - 提取特征用于识别
            $face_features = $this->extractFaceFeatures($face_data);
            
            // 保存人脸数据和特征
            $updateQuery = "UPDATE car_owners SET face_uploaded = 1, face_data = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bindParam(1, $face_features);
            $updateStmt->bindParam(2, $owner_id);
            
            if ($updateStmt->execute()) {
                if ($updateStmt->rowCount() > 0) {
                    echo json_encode(['success' => true, 'message' => __('msg_face_saved')]);
                } else {
                    echo json_encode(['success' => false, 'message' => __('err_owner_not_found')]);
                }
            } else {
                echo json_encode(['success' => false, 'message' => __('err_enroll_failed')]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => __('err_db', ['message' => $e->getMessage()])]);
        }
    }
    
    /**
     * 提取人脸特征
     */
    private function extractFaceFeatures($imageData) {
        try {
            // 解码base64图像数据
            $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageBinary = base64_decode($imageData);
            
            if (!$imageBinary) {
                return json_encode([]);
            }
            
            // 保存到临时文件
            $tempFile = tempnam(sys_get_temp_dir(), 'face_input_');
            file_put_contents($tempFile, $imageBinary);
            
            // 提取特征
            $features = [];
            
            // 获取图像信息
            $imageInfo = getimagesize($tempFile);
            if ($imageInfo) {
                // 计算图像的哈希值作为特征
                $hash = md5($imageBinary);
                
                // 提取颜色特征
                $image = imagecreatefromstring($imageBinary);
                if ($image) {
                    $features['dominant_colors'] = $this->getDominantColors($image);
                    $features['brightness'] = $this->calculateBrightness($image);
                    $features['contrast'] = $this->calculateContrast($image);
                    $features['hash'] = $hash;
                    
                    imagedestroy($image);
                }
            }
            
            // 清理临时文件
            unlink($tempFile);
            
            return json_encode($features);
            
        } catch (Exception $e) {
            return json_encode([]);
        }
    }
    
    /**
     * 获取主要颜色
     */
    private function getDominantColors($image) {
        $colors = [];
        $width = imagesx($image);
        $height = imagesy($image);
        
        // 采样图像中的像素
        $sampleSize = 100;
        for ($i = 0; $i < $sampleSize; $i++) {
            $x = rand(0, $width - 1);
            $y = rand(0, $height - 1);
            $rgb = imagecolorat($image, $x, $y);
            $colors[] = [
                'r' => ($rgb >> 16) & 0xFF,
                'g' => ($rgb >> 8) & 0xFF,
                'b' => $rgb & 0xFF
            ];
        }
        
        return $colors;
    }
    
    /**
     * 计算图像亮度
     */
    private function calculateBrightness($image) {
        $width = imagesx($image);
        $height = imagesy($image);
        $totalBrightness = 0;
        $pixelCount = 0;
        
        // 采样计算亮度
        $sampleSize = min(1000, $width * $height);
        for ($i = 0; $i < $sampleSize; $i++) {
            $x = rand(0, $width - 1);
            $y = rand(0, $height - 1);
            $rgb = imagecolorat($image, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            
            // 使用加权平均计算亮度
            $brightness = 0.299 * $r + 0.587 * $g + 0.114 * $b;
            $totalBrightness += $brightness;
            $pixelCount++;
        }
        
        return $totalBrightness / $pixelCount;
    }
    
    /**
     * 计算图像对比度
     */
    private function calculateContrast($image) {
        $width = imagesx($image);
        $height = imagesy($image);
        $brightnesses = [];
        
        // 采样计算亮度值
        $sampleSize = min(500, $width * $height);
        for ($i = 0; $i < $sampleSize; $i++) {
            $x = rand(0, $width - 1);
            $y = rand(0, $height - 1);
            $rgb = imagecolorat($image, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            
            $brightness = 0.299 * $r + 0.587 * $g + 0.114 * $b;
            $brightnesses[] = $brightness;
        }
        
        // 计算标准差作为对比度
        $mean = array_sum($brightnesses) / count($brightnesses);
        $variance = 0;
        
        foreach ($brightnesses as $brightness) {
            $variance += pow($brightness - $mean, 2);
        }
        
        return sqrt($variance / count($brightnesses));
    }
}
?>
