<?php

/**
 * 真正的文字识别OCR服务
 * 专注于识别车牌中的字母和数字
 */

class RealTextOCR {
    
    private $scriptPath;
    
    public function __construct() {
        // 使用增强准确率车牌OCR识别（支持1080p）
        $this->scriptPath = __DIR__ . '/../ocr/enhanced_accurate_license_plate_ocr.py';
    }
    
    /**
     * 检查OCR安装状态
     */
    private function checkOcrInstallation() {
        try {
            // 检查pytesseract是否安装
            $testCommand = 'python -c "import pytesseract; print(\'OK\')" 2>&1';
            $output = shell_exec($testCommand);
            
            if (strpos($output, 'OK') === false) {
                return false;
            }
            
            // 检查Tesseract OCR引擎是否安装
            $tesseractTest = 'tesseract --version 2>&1';
            $tesseractOutput = shell_exec($tesseractTest);
            
            if (strpos($tesseractOutput, 'tesseract') === false || 
                strpos($tesseractOutput, 'not recognized') !== false) {
                return false;
            }
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * 从图像数据识别车牌
     */
    public function recognizePlateFromData($imageData) {
        try {
            // 检查图像数据是否有效
            if (empty($imageData) || strlen($imageData) < 100) {
                return [
                    'success' => false,
                    'message' => '图像数据无效',
                    'plate_number' => ''
                ];
            }
            
            // 解码base64图像数据
            $imageInfo = $this->decodeImageData($imageData);
            if (!$imageInfo['success']) {
                return $imageInfo;
            }
            
            // 保存临时图像文件
            $tempImagePath = $this->saveTempImage($imageInfo['data']);
            if (!$tempImagePath) {
                return [
                    'success' => false,
                    'message' => '无法保存临时图像文件',
                    'plate_number' => ''
                ];
            }
            
            // 使用真正的文字识别
            $result = $this->recognizeWithRealTextOCR($tempImagePath);
            
            // 清理临时文件
            if (file_exists($tempImagePath)) {
                unlink($tempImagePath);
            }
            
            return $result;
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => '识别失败: ' . $e->getMessage(),
                'plate_number' => ''
            ];
        }
    }
    
    /**
     * 解码图像数据
     */
    private function decodeImageData($imageData) {
        try {
            // 检查是否是base64格式
            if (strpos($imageData, 'data:image/') === 0) {
                $parts = explode(',', $imageData);
                if (count($parts) === 2) {
                    $data = base64_decode($parts[1]);
                    if ($data !== false) {
                        return [
                            'success' => true,
                            'data' => $data,
                            'format' => $parts[0]
                        ];
                    }
                }
            }
            
            return [
                'success' => false,
                'message' => '图像数据格式无效'
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => '图像解码失败: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * 保存临时图像文件
     */
    private function saveTempImage($imageData) {
        try {
            $tempDir = sys_get_temp_dir();
            $tempFile = $tempDir . '/real_text_plate_' . uniqid() . '.jpg';
            
            if (file_put_contents($tempFile, $imageData) !== false) {
                return $tempFile;
            }
            
            return false;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * 使用真正的文字识别
     */
    private function recognizeWithRealTextOCR($imagePath) {
        try {
            // 检查Python脚本是否存在
            if (!file_exists($this->scriptPath)) {
                return [
                    'success' => false,
                    'message' => '真正的文字识别脚本不存在'
                ];
            }
            
            // 使用proc_open执行Python脚本
            $descriptorspec = array(
                0 => array("pipe", "r"),  // stdin
                1 => array("pipe", "w"),  // stdout
                2 => array("pipe", "w")   // stderr
            );
            
            // 构建完整的命令
            $command = "python \"" . realpath($this->scriptPath) . "\" \"" . realpath($imagePath) . "\"";
            
            $process = proc_open(
                $command,
                $descriptorspec,
                $pipes
            );
            
            if (!is_resource($process)) {
                return [
                    'success' => false,
                    'message' => '无法启动Python进程'
                ];
            }
            
            // 关闭stdin
            fclose($pipes[0]);
            
            // 读取stdout
            $output = stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            
            // 读取stderr
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[2]);
            
            // 等待进程结束
            $returnCode = proc_close($process);
            
            // 调试信息
            error_log("真正文字识别命令: $command");
            error_log("真正文字识别返回码: $returnCode");
            error_log("真正文字识别输出: $output");
            error_log("真正文字识别错误: $error");
            
            if ($returnCode !== 0) {
                return [
                    'success' => false,
                    'message' => "真正文字识别脚本执行失败 (返回码: $returnCode): $error"
                ];
            }
            
            if (empty($output)) {
                return [
                    'success' => false, 
                    'message' => '真正文字识别脚本无输出'
                ];
            }
            
            // 解析JSON输出
            $result = json_decode(trim($output), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return [
                    'success' => false,
                    'message' => '真正文字识别输出解析失败: ' . json_last_error_msg(),
                    'raw_output' => $output
                ];
            }
            
            if ($result['success']) {
                return [
                    'success' => true,
                    'plate_number' => $result['plate_number'],
                    'confidence' => $result['confidence'] ?? 0.9,
                    'method' => $result['method'] ?? 'real_text_recognition',
                    'original_text' => $result['original_text'] ?? $result['plate_number'],
                    'character_analysis' => $result['character_analysis'] ?? null
                ];
            }
            
            return $result;
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => '真正文字识别执行失败: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * 检查是否可用
     */
    public function isAvailable() {
        return file_exists($this->scriptPath);
    }
}
?>
