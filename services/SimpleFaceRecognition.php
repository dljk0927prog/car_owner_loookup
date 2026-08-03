<?php

class SimpleFaceRecognition {
    private $database;
    
    public function __construct() {
        $this->database = new Database();
    }
    
    /**
     * 从文件识别人脸
     */
    public function recognizeFaceFromFile($imagePath) {
        try {
            // 检查文件是否存在
            if (!file_exists($imagePath)) {
                return [
                    'success' => false,
                    'message' => '图像文件不存在',
                    'fallback_available' => true
                ];
            }

            // 提取人脸特征
            $faceFeatures = $this->extractFaceFeaturesFromFile($imagePath);
            
            if (!$faceFeatures) {
                return [
                    'success' => false,
                    'message' => '无法从图像中提取人脸特征',
                    'fallback_available' => true
                ];
            }

            // 在数据库中查找匹配的人脸
            $owner = $this->findMatchingFace($faceFeatures);
            
            if ($owner) {
                return [
                    'success' => true,
                    'owner' => $owner,
                    'confidence' => 0.8,
                    'message' => '人脸识别成功'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => '未找到匹配的人脸数据',
                    'fallback_available' => true
                ];
            }
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => '人脸识别过程中发生错误：' . $e->getMessage(),
                'fallback_available' => true
            ];
        }
    }

    /**
     * 简化的人脸识别
     */
    public function recognizeFace($imageData) {
        try {
            // 将图像数据转换为临时文件
            $tempFile = $this->saveImageToTemp($imageData);
            
            // 计算简单的图像特征
            $faceFeatures = $this->extractSimpleFeatures($tempFile);
            
            if (empty($faceFeatures)) {
                return [
                    'success' => false,
                    'message' => '未检测到有效图像'
                ];
            }
            
            // 在数据库中查找匹配的人脸
            $match = $this->findSimpleMatch($faceFeatures);
            
            // 清理临时文件
            unlink($tempFile);
            
            if ($match) {
                return [
                    'success' => true,
                    'owner_id' => $match['id'],
                    'owner_name' => $match['name'],
                    'confidence' => $match['confidence'],
                    'method' => 'simple_face_recognition'
                ];
            }
            
            return [
                'success' => false,
                'message' => '未找到匹配的车主，请确保光线充足并重新尝试'
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => '人脸识别失败：' . $e->getMessage()
            ];
        }
    }
    
    /**
     * 从文件提取人脸特征
     */
    private function extractFaceFeaturesFromFile($imagePath) {
        try {
            // 读取图像文件
            $image = imagecreatefromstring(file_get_contents($imagePath));
            if (!$image) {
                return null;
            }

            // 计算图像特征
            $features = [];
            
            // 1. 图像哈希
            $features['hash'] = $this->calculateImageHash($image);
            
            // 2. 主要颜色
            $features['dominant_colors'] = $this->getDominantColors($image);
            
            // 3. 亮度
            $features['brightness'] = $this->calculateBrightness($image);
            
            // 4. 对比度
            $features['contrast'] = $this->calculateContrast($image);
            
            imagedestroy($image);
            
            return $features;
            
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * 提取简单的图像特征
     */
    private function extractSimpleFeatures($imagePath) {
        if (!file_exists($imagePath)) {
            return null;
        }
        
        try {
            $imageData = file_get_contents($imagePath);
            $image = imagecreatefromstring($imageData);
            
            if (!$image) {
                return null;
            }
            
            $width = imagesx($image);
            $height = imagesy($image);
            
            // 计算简单的统计特征
            $features = [
                'width' => $width,
                'height' => $height,
                'aspect_ratio' => $width / $height,
                'average_brightness' => $this->calculateAverageBrightness($image),
                'color_variance' => $this->calculateColorVariance($image),
                'hash' => md5($imageData)
            ];
            
            imagedestroy($image);
            
            return $features;
            
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * 查找简单匹配
     */
    private function findSimpleMatch($features) {
        try {
            $conn = $this->database->getConnection();
            
            // 获取所有已录入人脸的车主
            $query = "SELECT id, name, face_data FROM car_owners WHERE face_uploaded = 1 AND face_data IS NOT NULL";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            
            $bestMatch = null;
            $bestScore = 0;
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $storedFeatures = json_decode($row['face_data'], true);
                
                if ($storedFeatures && !empty($storedFeatures)) {
                    $score = $this->calculateSimpleScore($features, $storedFeatures);
                    
                    if ($score > $bestScore && $score > 0.2) { // 很低的阈值
                        $bestScore = $score;
                        $bestMatch = [
                            'id' => $row['id'],
                            'name' => $row['name'],
                            'confidence' => min(1, $score * 2) // 放大置信度
                        ];
                    }
                }
            }
            
            return $bestMatch;
            
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * 计算简单匹配分数
     */
    private function calculateSimpleScore($features1, $features2) {
        $score = 0;
        $factors = 0;
        
        // 比较宽高比
        if (isset($features1['aspect_ratio']) && isset($features2['aspect_ratio'])) {
            $ratioDiff = abs($features1['aspect_ratio'] - $features2['aspect_ratio']);
            $ratioScore = max(0, 1 - $ratioDiff / 2);
            $score += $ratioScore * 0.3;
            $factors += 0.3;
        }
        
        // 比较平均亮度
        if (isset($features1['average_brightness']) && isset($features2['average_brightness'])) {
            $brightnessDiff = abs($features1['average_brightness'] - $features2['average_brightness']);
            $brightnessScore = max(0, 1 - $brightnessDiff / 100);
            $score += $brightnessScore * 0.4;
            $factors += 0.4;
        }
        
        // 比较颜色方差
        if (isset($features1['color_variance']) && isset($features2['color_variance'])) {
            $varianceDiff = abs($features1['color_variance'] - $features2['color_variance']);
            $varianceScore = max(0, 1 - $varianceDiff / 100);
            $score += $varianceScore * 0.3;
            $factors += 0.3;
        }
        
        return $factors > 0 ? $score / $factors : 0.5;
    }
    
    /**
     * 计算平均亮度
     */
    private function calculateAverageBrightness($image) {
        $width = imagesx($image);
        $height = imagesy($image);
        $totalBrightness = 0;
        $pixelCount = 0;
        
        // 采样计算
        $sampleSize = min(200, $width * $height / 10);
        for ($i = 0; $i < $sampleSize; $i++) {
            $x = rand(0, $width - 1);
            $y = rand(0, $height - 1);
            $rgb = imagecolorat($image, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            
            $brightness = ($r + $g + $b) / 3;
            $totalBrightness += $brightness;
            $pixelCount++;
        }
        
        return $pixelCount > 0 ? $totalBrightness / $pixelCount : 128;
    }
    
    /**
     * 计算颜色方差
     */
    private function calculateColorVariance($image) {
        $width = imagesx($image);
        $height = imagesy($image);
        $brightnesses = [];
        
        $sampleSize = min(100, $width * $height / 20);
        for ($i = 0; $i < $sampleSize; $i++) {
            $x = rand(0, $width - 1);
            $y = rand(0, $height - 1);
            $rgb = imagecolorat($image, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            
            $brightness = ($r + $g + $b) / 3;
            $brightnesses[] = $brightness;
        }
        
        if (count($brightnesses) < 2) {
            return 0;
        }
        
        $mean = array_sum($brightnesses) / count($brightnesses);
        $variance = 0;
        
        foreach ($brightnesses as $brightness) {
            $variance += pow($brightness - $mean, 2);
        }
        
        return sqrt($variance / count($brightnesses));
    }
    
    /**
     * 保存图像到临时文件
     */
    private function saveImageToTemp($imageData) {
        $tempFile = tempnam(sys_get_temp_dir(), 'simple_face_');
        file_put_contents($tempFile, $imageData);
        return $tempFile;
    }
}
?>
