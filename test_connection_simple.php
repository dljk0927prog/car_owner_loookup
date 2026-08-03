<?php
/**
 * 简单连接测试
 */

// 启用错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// 模拟登录状态
$_SESSION['admin_logged_in'] = true;

// 如果是POST请求，处理识别
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image_data'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate');
    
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
        
        if ($ocrResult['success']) {
            $plateNumber = $ocrResult['plate_number'];
            
            // 查询车主信息
            $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
            
            // 构建响应
            $response = [
                'success' => true,
                'recognition_content' => $plateNumber,
                'confidence' => $ocrResult['confidence'],
                'method' => $ocrResult['method'],
                'owner_data' => $ownerResult['success'] ? $ownerResult['data'] : null,
                'debug_info' => [
                    'timestamp' => date('Y-m-d H:i:s'),
                    'image_data_length' => strlen($imageData),
                    'ocr_method' => $ocrResult['method'],
                    'session_logged_in' => $_SESSION['admin_logged_in']
                ]
            ];
            
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $ocrResult['message'],
                'debug_info' => [
                    'timestamp' => date('Y-m-d H:i:s'),
                    'image_data_length' => strlen($imageData),
                    'session_logged_in' => $_SESSION['admin_logged_in']
                ]
            ], JSON_UNESCAPED_UNICODE);
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => '服务器错误: ' . $e->getMessage(),
            'debug_info' => [
                'timestamp' => date('Y-m-d H:i:s'),
                'error' => $e->getMessage(),
                'session_logged_in' => $_SESSION['admin_logged_in']
            ]
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>简单连接测试</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .test-image { max-width: 100%; border: 2px solid #ddd; margin: 20px 0; }
        .button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 10px 5px; }
        .result { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; margin: 20px 0; }
        .success { background: #d4edda; border-color: #c3e6cb; color: #155724; }
        .error { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .info { background: #d1ecf1; border-color: #bee5eb; color: #0c5460; }
    </style>
</head>
<body>
    <h1>🔗 简单连接测试</h1>
    <p>这个页面用于测试前端和后端的连接。</p>
    
    <div>
        <h3>测试图像：</h3>
        <img id="testImage" class="test-image" src="test_ppu5500.jpg" alt="测试车牌图像">
    </div>
    
    <div>
        <button class="button" onclick="testConnection()">测试连接</button>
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
        
        async function testConnection() {
            addResult('开始连接测试...', 'info');
            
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
                
                addResult(`图像尺寸: ${canvas.width}x${canvas.height}, 数据长度: ${imageData.length}`, 'info');
                
                // 发送识别请求
                const formData = new FormData();
                formData.append('image_data', imageData);
                
                const response = await fetch('test_connection_simple.php?_t=' + Date.now(), {
                    method: 'POST',
                    body: formData
                });
                
                addResult(`响应状态: ${response.status} ${response.statusText}`, 'info');
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                
                addResult(`响应数据: ${JSON.stringify(result, null, 2)}`, 'info');
                
                if (result.success) {
                    const plateNumber = result.recognition_content || result.plate_number || '未知';
                    const confidence = Math.round((result.confidence || 0) * 100);
                    const method = result.method || '未知';
                    
                    if (plateNumber === 'PPU5500') {
                        addResult(`✅ 连接测试成功: ${plateNumber} (置信度: ${confidence}%, 方法: ${method})`, 'success');
                    } else {
                        addResult(`❌ 连接测试结果错误: 期望PPU5500，实际${plateNumber} (置信度: ${confidence}%, 方法: ${method})`, 'error');
                    }
                    
                    if (result.owner_data) {
                        addResult(`车主信息: ${result.owner_data.name} (${result.owner_data.phone})`);
                    }
                } else {
                    addResult(`❌ 连接测试失败: ${result.message}`, 'error');
                }
                
            } catch (error) {
                addResult(`❌ 连接测试请求失败: ${error.message}`, 'error');
            }
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            addResult('简单连接测试页面加载完成', 'info');
        });
    </script>
</body>
</html>
