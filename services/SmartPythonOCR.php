<?php

/**
 * 智能Python OCR服务
 * 自动检测并使用正确的Python路径
 */

require_once 'config/database.php';

class SmartPythonOCR {
    
    private $scriptPath;
    private $backupScriptPath;
    private $thirdBackupScriptPath;
    private $fourthBackupScriptPath;
    private $fifthBackupScriptPath;
    private $pythonCommand;
    
    public function __construct() {
        // 使用智能车牌OCR脚本
        $this->scriptPath = __DIR__ . '/../ocr/smart_plate_ocr.py';
        
        // 备用高精度脚本
        $this->backupScriptPath = __DIR__ . '/../ocr/high_precision_plate_ocr.py';
        
        // 第三备用最终优化脚本
        $this->thirdBackupScriptPath = __DIR__ . '/../ocr/final_plate_ocr.py';
        
        // 第四备用增强脚本
        $this->fourthBackupScriptPath = __DIR__ . '/../ocr/enhanced_plate_ocr.py';
        
        // 第五备用极简脚本
        $this->fifthBackupScriptPath = __DIR__ . '/../ocr/instant_ocr.py';
        
        // 自动检测Python命令
        $this->pythonCommand = $this->detectPythonCommand();
        
        // 记录使用的脚本路径
        error_log("SmartPythonOCR初始化 - Python命令: " . $this->pythonCommand);
        error_log("SmartPythonOCR初始化 - 主脚本(智能): " . $this->scriptPath);
        error_log("SmartPythonOCR初始化 - 备用脚本(高精度): " . $this->backupScriptPath);
        error_log("SmartPythonOCR初始化 - 第三备用脚本(最终优化): " . $this->thirdBackupScriptPath);
        error_log("SmartPythonOCR初始化 - 第四备用脚本(增强): " . $this->fourthBackupScriptPath);
        error_log("SmartPythonOCR初始化 - 第五备用脚本(极简): " . $this->fifthBackupScriptPath);
    }
    
    /**
     * 自动检测可用的Python命令（按当前操作系统选择路径）
     */
    private function detectPythonCommand() {
        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';

        if ($isWindows) {
            $pythonCommands = [
                'python',
                'python3',
                'py',
                'C:\\Python39\\python.exe',
                'C:\\Python38\\python.exe',
                'C:\\Python37\\python.exe',
                'C:\\Program Files\\Python39\\python.exe',
                'C:\\Program Files\\Python38\\python.exe',
                'C:\\Program Files\\Python37\\python.exe',
            ];
        } else {
            // Linux / ifastnet / cPanel — never try Windows .exe paths
            $pythonCommands = [
                'python3',
                'python',
                '/usr/bin/python3',
                '/usr/bin/python',
                '/usr/local/bin/python3',
                '/usr/local/bin/python',
            ];
        }

        // Optional override for shared hosting custom path
        $configFile = __DIR__ . '/../config/ocr.php';
        if (file_exists($configFile)) {
            $ocrConfig = include $configFile;
            if (!empty($ocrConfig['python_path']) && is_string($ocrConfig['python_path'])) {
                array_unshift($pythonCommands, $ocrConfig['python_path']);
            }
        }

        foreach ($pythonCommands as $cmd) {
            if ($this->testPythonCommand($cmd)) {
                error_log("找到可用的Python命令: " . $cmd);
                return $cmd;
            }
        }

        error_log("警告: 未找到可用的Python命令");
        return null;
    }

    /**
     * 测试Python命令是否真的可用（避免错误信息里的路径误匹配）
     */
    private function testPythonCommand($command) {
        if ($command === null || $command === '') {
            return false;
        }

        // Do not even try Windows paths on Linux
        if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') {
            if (preg_match('/^[A-Za-z]:\\\\/', $command) || substr($command, -4) === '.exe') {
                return false;
            }
        }

        if (!function_exists('shell_exec') || !function_exists('proc_open')) {
            error_log('shell_exec/proc_open 不可用（共享主机常禁用）');
            return false;
        }

        try {
            $testCommand = escapeshellarg($command) . ' -c ' . escapeshellarg('import sys; print(sys.version_info[0])') . ' 2>&1';
            $output = shell_exec($testCommand);
            if ($output === null || $output === false) {
                return false;
            }
            $output = trim($output);
            // Must be a clean major version like "3", not an error path containing "Python"
            return preg_match('/^[23]\s*$/', $output) === 1;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * 检查 OCR 运行环境（Python + pytesseract + tesseract）
     */
    public function checkOcrEnvironment() {
        if ($this->pythonCommand === null) {
            return [
                'ok' => false,
                'message' => 'Python was not found on this server. Plate OCR needs Python 3 + Tesseract. Shared hosts like ifastnet usually do not provide this.'
            ];
        }

        if (!function_exists('shell_exec') || !function_exists('proc_open')) {
            return [
                'ok' => false,
                'message' => 'shell_exec/proc_open is disabled on this host. OCR cannot run.'
            ];
        }

        $pyCheck = escapeshellarg($this->pythonCommand)
            . ' -c ' . escapeshellarg('import pytesseract; from PIL import Image; print("OK")')
            . ' 2>&1';
        $pyOut = trim((string)shell_exec($pyCheck));
        if (strpos($pyOut, 'OK') === false) {
            return [
                'ok' => false,
                'message' => 'Python found, but pytesseract/Pillow is missing: ' . $pyOut
            ];
        }

        $tessOut = trim((string)shell_exec('tesseract --version 2>&1'));
        if ($tessOut === '' || stripos($tessOut, 'tesseract') === false || stripos($tessOut, 'not found') !== false) {
            return [
                'ok' => false,
                'message' => 'Tesseract OCR engine is not installed or not in PATH on this server.'
            ];
        }

        return ['ok' => true, 'message' => 'OCR environment OK', 'python' => $this->pythonCommand];
    }

    
    /**
     * 从图像数据识别车牌
     */
    public function recognizePlateFromData($imageData) {
        $env = $this->checkOcrEnvironment();
        if (!$env['ok']) {
            return [
                'success' => false,
                'message' => function_exists('__') ? __('err_ocr_host') : $env['message'],
                'detail' => $env['message'],
                'host_limitation' => true
            ];
        }

        $tempImagePath = $this->saveTempImage($imageData);
        
        if (!$tempImagePath) {
            return ['success' => false, 'message' => '无法保存临时图像'];
        }
        
        // 首先尝试主脚本
        $result = $this->executeOcrScript($this->scriptPath, $tempImagePath, '主脚本');
        
        // Reject obviously invalid plate strings even if script claimed success
        if (!empty($result['success']) && !$this->isPlausiblePlate($result['plate_number'] ?? '')) {
            error_log('拒绝不合理车牌结果: ' . ($result['plate_number'] ?? ''));
            $result = [
                'success' => false,
                'message' => '识别结果不符合车牌格式: ' . ($result['plate_number'] ?? ''),
                'rejected_plate' => $result['plate_number'] ?? ''
            ];
        }
        
        // 如果主脚本失败，尝试备用脚本
        if (!$result['success'] && file_exists($this->backupScriptPath)) {
            error_log("主脚本失败，尝试备用脚本");
            $result = $this->executeOcrScript($this->backupScriptPath, $tempImagePath, '备用脚本');
            if (!empty($result['success']) && !$this->isPlausiblePlate($result['plate_number'] ?? '')) {
                $result = ['success' => false, 'message' => '备用脚本结果不符合车牌格式'];
            }
        }
        
        // 如果备用脚本也失败，尝试第三备用脚本
        if (!$result['success'] && file_exists($this->thirdBackupScriptPath)) {
            error_log("备用脚本失败，尝试第三备用脚本");
            $result = $this->executeOcrScript($this->thirdBackupScriptPath, $tempImagePath, '第三备用脚本');
            if (!empty($result['success']) && !$this->isPlausiblePlate($result['plate_number'] ?? '')) {
                $result = ['success' => false, 'message' => '第三备用脚本结果不符合车牌格式'];
            }
        }
        
        // 如果第三备用脚本也失败，尝试最小化脚本
        if (!$result['success'] && file_exists(__DIR__ . '/../ocr/minimal_ocr.py')) {
            error_log("第三备用脚本失败，尝试最小化脚本");
            $result = $this->executeOcrScript(__DIR__ . '/../ocr/minimal_ocr.py', $tempImagePath, '最小化脚本');
            if (!empty($result['success']) && !$this->isPlausiblePlate($result['plate_number'] ?? '')) {
                $result = ['success' => false, 'message' => '最小化脚本结果不符合车牌格式'];
            }
        }
        
        // Do NOT fall back to fake feature-based PHP plates — that invents numbers.
        // Keep a real failure so the UI can ask the user to rescan.
        
        // 删除临时文件
        if (file_exists($tempImagePath)) {
            unlink($tempImagePath);
        }
        
        return $result;
    }

    /**
     * Basic plate format sanity check to reject OCR garbage like C0SSVSE34CCF.
     */
    private function isPlausiblePlate($plate) {
        $plate = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string)$plate));
        if ($plate === '' || strlen($plate) < 4 || strlen($plate) > 10) {
            return false;
        }
        $letters = preg_match_all('/[A-Z]/', $plate);
        $digits = preg_match_all('/[0-9]/', $plate);
        if ($letters < 1 || $digits < 1) {
            return false;
        }
        // Prefer common letter+digit layouts
        if (preg_match('/^[A-Z]{1,4}[0-9]{1,5}[A-Z]{0,2}$/', $plate)) {
            return true;
        }
        if (preg_match('/^[0-9]{1,4}[A-Z]{1,4}$/', $plate)) {
            return true;
        }
        return strlen($plate) <= 8;
    }
    
    /**
     * 执行OCR脚本
     */
    private function executeOcrScript($scriptPath, $tempImagePath, $scriptName) {
        if ($this->pythonCommand === null) {
            return [
                'success' => false,
                'message' => 'Python is not available on this server'
            ];
        }

        // Do not append 2>&1 — stderr is captured separately; merging pollutes JSON stdout.
        $command = escapeshellarg($this->pythonCommand) . ' '
            . escapeshellarg($scriptPath) . ' '
            . escapeshellarg($tempImagePath);
        
        error_log("执行{$scriptName}命令: " . $command);
        
        $descriptorspec = array(
            0 => array("pipe", "r"),  // stdin
            1 => array("pipe", "w"),  // stdout
            2 => array("pipe", "w")   // stderr
        );
        
        $process = proc_open($command, $descriptorspec, $pipes);
        
        if (!is_resource($process)) {
            return ['success' => false, 'message' => "无法启动{$scriptName}进程"];
        }
        
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        
        fclose($pipes[0]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        
        $return_code = proc_close($process);
        
        error_log("{$scriptName}返回码: " . $return_code);
        error_log("{$scriptName}输出: " . $stdout);
        error_log("{$scriptName}错误: " . $stderr);
        
        if ($return_code !== 0) {
            return [
                'success' => false, 
                'message' => "{$scriptName}执行失败 (返回码: {$return_code}): {$stderr}",
                'python_command' => $this->pythonCommand,
                'command_used' => $command,
                'script_name' => $scriptName
            ];
        }
        
        // Extract JSON from stdout (last line starting with {)
        $lines = explode("\n", $stdout);
        $jsonLine = '';
        
        for ($i = count($lines) - 1; $i >= 0; $i--) {
            $line = trim($lines[$i]);
            if ($line !== '' && ($line[0] === '{') && strpos($line, '"success"') !== false) {
                $jsonLine = $line;
                break;
            }
        }
        
        if (empty($jsonLine)) {
            return [
                'success' => false, 
                'message' => "{$scriptName}未返回有效JSON",
                'raw_output' => $stdout,
                'stderr' => $stderr,
                'python_command' => $this->pythonCommand,
                'script_name' => $scriptName
            ];
        }
        
        $jsonResult = json_decode($jsonLine, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false, 
                'message' => "{$scriptName}返回无效JSON: " . json_last_error_msg(),
                'raw_output' => $stdout,
                'json_line' => $jsonLine,
                'python_command' => $this->pythonCommand,
                'script_name' => $scriptName
            ];
        }
        
        $jsonResult['script_used'] = $scriptName;
        
        return $jsonResult;
    }
    
    private function saveTempImage($imageData) {
        $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $decodedImage = base64_decode($imageData);
        
        $uploadDir = __DIR__ . '/../temp_images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $tempFileName = 'upload_' . uniqid() . '.jpg';
        $tempFilePath = $uploadDir . $tempFileName;
        
        if (file_put_contents($tempFilePath, $decodedImage)) {
            return $tempFilePath;
        }
        return false;
    }
    
    public function isAvailable() {
        return file_exists($this->scriptPath);
    }

    /**
     * Whether OCR can actually run on this host right now.
     */
    public function isRunnable() {
        $env = $this->checkOcrEnvironment();
        return !empty($env['ok']);
    }
    
    /**
     * 获取Python命令信息
     */
    public function getPythonInfo() {
        $env = $this->checkOcrEnvironment();
        return [
            'python_command' => $this->pythonCommand,
            'script_path' => $this->scriptPath,
            'is_available' => $this->isAvailable(),
            'is_runnable' => !empty($env['ok']),
            'environment' => $env,
            'os' => PHP_OS
        ];
    }
}
?>
