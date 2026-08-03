<?php

/**
 * 车牌自动修正服务
 * 当OCR识别结果接近已录入的车牌号时自动修正
 */

require_once 'config/database.php';

class LicensePlateAutoCorrection {
    
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    /**
     * 计算两个车牌的相似度
     */
    private function calculateSimilarity($plate1, $plate2) {
        // 标准化车牌号（移除空格，转大写）
        $plate1 = strtoupper(str_replace(' ', '', $plate1));
        $plate2 = strtoupper(str_replace(' ', '', $plate2));
        
        // 如果完全相同，相似度为100%
        if ($plate1 === $plate2) {
            return 100.0;
        }
        
        // 计算编辑距离相似度
        $editDistance = $this->levenshteinDistance($plate1, $plate2);
        $maxLength = max(strlen($plate1), strlen($plate2));
        
        if ($maxLength === 0) {
            return 0.0;
        }
        
        $similarity = (1 - ($editDistance / $maxLength)) * 100;
        
        // 应用字符相似度修正
        $similarity = $this->applyCharacterSimilarityCorrection($plate1, $plate2, $similarity);
        
        return round($similarity, 1);
    }
    
    /**
     * 计算编辑距离
     */
    private function levenshteinDistance($str1, $str2) {
        $len1 = strlen($str1);
        $len2 = strlen($str2);
        
        if ($len1 === 0) return $len2;
        if ($len2 === 0) return $len1;
        
        $matrix = [];
        
        // 初始化第一行和第一列
        for ($i = 0; $i <= $len1; $i++) {
            $matrix[$i][0] = $i;
        }
        for ($j = 0; $j <= $len2; $j++) {
            $matrix[0][$j] = $j;
        }
        
        // 填充矩阵
        for ($i = 1; $i <= $len1; $i++) {
            for ($j = 1; $j <= $len2; $j++) {
                $cost = ($str1[$i - 1] === $str2[$j - 1]) ? 0 : 1;
                $matrix[$i][$j] = min(
                    $matrix[$i - 1][$j] + 1,      // 删除
                    $matrix[$i][$j - 1] + 1,      // 插入
                    $matrix[$i - 1][$j - 1] + $cost  // 替换
                );
            }
        }
        
        return $matrix[$len1][$len2];
    }
    
    /**
     * 应用字符相似度修正
     * 考虑常见OCR错误
     */
    private function applyCharacterSimilarityCorrection($plate1, $plate2, $baseSimilarity) {
        // 常见OCR错误映射
        $commonErrors = [
            'O' => ['0', 'Q', 'D'],
            '0' => ['O', 'Q', 'D'],
            'I' => ['1', 'L', '|'],
            '1' => ['I', 'L', '|'],
            'S' => ['5', '8'],
            '5' => ['S', '8'],
            'B' => ['8', 'R'],
            '8' => ['B', 'R'],
            'G' => ['6', 'C'],
            '6' => ['G', 'C'],
            'Z' => ['2', '7'],
            '2' => ['Z', '7'],
            'T' => ['7', 'F'],
            '7' => ['T', 'F']
        ];
        
        // 如果只有一个字符不同，检查是否是常见错误
        if (strlen($plate1) === strlen($plate2)) {
            $diffCount = 0;
            $diffPositions = [];
            
            for ($i = 0; $i < strlen($plate1); $i++) {
                if ($plate1[$i] !== $plate2[$i]) {
                    $diffCount++;
                    $diffPositions[] = $i;
                }
            }
            
            // 如果只有一个字符不同
            if ($diffCount === 1) {
                $pos = $diffPositions[0];
                $char1 = $plate1[$pos];
                $char2 = $plate2[$pos];
                
                // 检查是否是常见OCR错误
                foreach ($commonErrors as $correct => $errors) {
                    if (($char1 === $correct && in_array($char2, $errors)) ||
                        ($char2 === $correct && in_array($char1, $errors))) {
                        // 如果是常见错误，提高相似度
                        return min($baseSimilarity + 15, 95.0);
                    }
                }
            }
        }
        
        return $baseSimilarity;
    }
    
    /**
     * 查找相似的车牌号
     */
    public function findSimilarPlates($recognizedPlate, $threshold = 70.0) {
        try {
            // 获取所有已录入的车牌号
            $query = "SELECT DISTINCT license_plate FROM car_owners WHERE license_plate IS NOT NULL AND license_plate != ''";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            $allPlates = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $similarPlates = [];
            
            foreach ($allPlates as $plate) {
                $similarity = $this->calculateSimilarity($recognizedPlate, $plate);
                
                if ($similarity >= $threshold) {
                    $similarPlates[] = [
                        'plate' => $plate,
                        'similarity' => $similarity,
                        'confidence_boost' => $this->calculateConfidenceBoost($similarity)
                    ];
                }
            }
            
            // 按相似度排序
            usort($similarPlates, function($a, $b) {
                return $b['similarity'] <=> $a['similarity'];
            });
            
            return $similarPlates;
            
        } catch (Exception $e) {
            error_log('查找相似车牌失败: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * 计算置信度提升
     */
    private function calculateConfidenceBoost($similarity) {
        if ($similarity >= 95) {
            return 0.3; // 相似度95%以上，大幅提升置信度
        } elseif ($similarity >= 85) {
            return 0.2; // 相似度85%以上，中等提升
        } elseif ($similarity >= 75) {
            return 0.1; // 相似度75%以上，小幅提升
        } else {
            return 0.05; // 相似度70%以上，微幅提升
        }
    }
    
    /**
     * 获取车主信息
     */
    public function getOwnerInfo($licensePlate) {
        try {
            $query = "SELECT * FROM car_owners WHERE license_plate = ? LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$licensePlate]);
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                return [
                    'success' => true,
                    'data' => $result
                ];
            } else {
                return [
                    'success' => false,
                    'message' => '未找到车主信息'
                ];
            }
            
        } catch (Exception $e) {
            error_log('获取车主信息失败: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => '数据库查询失败'
            ];
        }
    }
    
    /**
     * 处理自动修正
     */
    public function processAutoCorrection($recognizedPlate, $originalConfidence) {
        $similarPlates = $this->findSimilarPlates($recognizedPlate, 70.0);
        
        if (empty($similarPlates)) {
            return [
                'success' => false,
                'message' => '未找到相似的车牌号',
                'original_plate' => $recognizedPlate,
                'corrected_plate' => null,
                'similarity' => 0
            ];
        }
        
        $bestMatch = $similarPlates[0];
        $correctedPlate = $bestMatch['plate'];
        $similarity = $bestMatch['similarity'];
        $confidenceBoost = $bestMatch['confidence_boost'];
        
        // 计算修正后的置信度
        $correctedConfidence = min($originalConfidence + $confidenceBoost, 1.0);
        
        // 获取车主信息
        $ownerInfo = $this->getOwnerInfo($correctedPlate);
        
        return [
            'success' => true,
            'message' => '找到相似车牌号，已自动修正',
            'original_plate' => $recognizedPlate,
            'corrected_plate' => $correctedPlate,
            'similarity' => $similarity,
            'original_confidence' => $originalConfidence,
            'corrected_confidence' => $correctedConfidence,
            'confidence_boost' => $confidenceBoost,
            'owner_info' => $ownerInfo,
            'all_similar' => $similarPlates
        ];
    }
}
?>
