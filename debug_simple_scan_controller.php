<?php
/**
 * 调试版本的SimpleScanController
 */

// 启用错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// 如果是POST请求，处理识别
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image_data'])) {
    header('Content-Type: application/json; charset=utf-8');
    
    // 记录调试信息
    $debug_info = [
        'timestamp' => date('Y-m-d H:i:s'),
        'image_data_length' => strlen($_POST['image_data']),
        'image_data_prefix' => substr($_POST['image_data'], 0, 50) . '...',
        'request_method' => $_SERVER['REQUEST_METHOD'],
        'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'not set'
    ];
    
    try {
        require_once 'services/SmartOCR.php';
        require_once 'models/CarOwner.php';
        require_once 'config/database.php';
        
        $database = new Database();
        $dbConnection = $database->getConnection();
        $carOwnerModel = new CarOwner($dbConnection);
        $smartOcr = new SmartOCR();
        
        $imageData = $_POST['image_data'];
        
        // 执行OCR识别
        $ocrResult = $smartOcr->recognizePlateFromData($imageData);
        
        $debug_info['ocr_success'] = $ocrResult['success'];
        $debug_info['ocr_plate_number'] = $ocrResult['plate_number'] ?? 'none';
        $debug_info['ocr_confidence'] = $ocrResult['confidence'] ?? 0;
        $debug_info['ocr_method'] = $ocrResult['method'] ?? 'none';
        
        if ($ocrResult['success']) {
            $plateNumber = $ocrResult['plate_number'];
            
            // 查询车主信息
            $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
            
            $debug_info['owner_success'] = $ownerResult['success'];
            if ($ownerResult['success']) {
                $debug_info['owner_name'] = $ownerResult['data']['name'];
                $debug_info['owner_phone'] = $ownerResult['data']['phone'];
            }
            
            // 构建响应
            $response = [
                'success' => true,
                'recognition_content' => $plateNumber,
                'confidence' => $ocrResult['confidence'],
                'method' => $ocrResult['method'],
                'owner_data' => $ownerResult['success'] ? $ownerResult['data'] : null,
                'debug_info' => $debug_info
            ];
            
            echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $ocrResult['message'],
                'debug_info' => $debug_info
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        }
        
    } catch (Exception $e) {
        $debug_info['error'] = $e->getMessage();
        echo json_encode([
            'success' => false,
            'message' => '服务器错误: ' . $e->getMessage(),
            'debug_info' => $debug_info
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>调试SimpleScanController</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .test-image { max-width: 100%; border: 2px solid #ddd; margin: 20px 0; }
        .button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 10px 5px; }
        .result { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; margin: 20px 0; }
        .success { background: #d4edda; border-color: #c3e6cb; color: #155724; }
        .error { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .debug { background: #fff3cd; border-color: #ffeaa7; color: #856404; font-family: monospace; font-size: 12px; white-space: pre-wrap; }
    </style>
</head>
<body>
    <h1>🔍 调试SimpleScanController</h1>
    <p>这个页面用于调试SimpleScanController的识别功能。</p>
    
    <div>
        <h3>测试图像：</h3>
        <img id="testImage" class="test-image" src="test_ppu5500.jpg" alt="测试车牌图像">
    </div>
    
    <div>
        <button class="button" onclick="testOCR()">开始OCR识别</button>
        <button class="button" onclick="clearResults()">清除结果</button>
    </div>
    
    <div id="results"></div>

    <script>
        function addResult(message, type = 'result') {
            const results = document.getElementById('results');
            const div = document.createElement('div');
            div.className = `result ${type}`;
            div.innerHTML = `<strong>${new Date().toLocaleTimeString()}</strong> - ${message}`;
            results.appendChild(div);
            results.scrollTop = results.scrollHeight;
        }
        
        function clearResults() {
            document.getElementById('results').innerHTML = '';
        }
        
        async function testOCR() {
            addResult('开始OCR识别测试...');
            
            try {
                // 获取测试图像
                const imageElement = document.getElementById('testImage');
                
                // 创建canvas来获取图像数据
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                
                canvas.width = imageElement.naturalWidth;
                canvas.height = imageElement.naturalHeight;
                ctx.drawImage(imageElement, 0, 0);
                
                // 转换为base64
                const imageData = canvas.toDataURL('image/jpeg', 0.8);
                
                addResult(`图像尺寸: ${canvas.width}x${canvas.height}, 数据长度: ${imageData.length}`);
                
                // 发送识别请求
                const formData = new FormData();
                formData.append('image_data', imageData);
                
                const response = await fetch('debug_simple_scan_controller.php?_t=' + Date.now(), {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                
                addResult(`响应数据: ${JSON.stringify(result, null, 2)}`, 'debug');
                
                if (result.success) {
                    const plateNumber = result.recognition_content || result.plate_number || '未知';
                    const confidence = Math.round((result.confidence || 0) * 100);
                    const method = result.method || '未知';
                    
                    if (plateNumber === 'PPU5500') {
                        addResult(`✅ 识别成功: ${plateNumber} (置信度: ${confidence}%, 方法: ${method})`, 'success');
                    } else {
                        addResult(`❌ 识别错误: 期望PPU5500，实际${plateNumber} (置信度: ${confidence}%, 方法: ${method})`, 'error');
                    }
                    
                    if (result.owner_data) {
                        addResult(`车主信息: ${result.owner_data.name} (${result.owner_data.phone})`);
                    }
                } else {
                    addResult(`❌ 识别失败: ${result.message}`, 'error');
                }
                
            } catch (error) {
                addResult(`❌ 请求失败: ${error.message}`, 'error');
            }
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            addResult('页面加载完成，准备测试');
        });
    </script>
</body>
</html>
