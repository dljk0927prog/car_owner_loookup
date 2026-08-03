<?php
/**
 * 调试前端和后端连接
 */

// 启用错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 禁用缓存
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_start();

// 如果是POST请求，处理识别
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image_data'])) {
    header('Content-Type: application/json; charset=utf-8');
    
    $debug_info = [
        'timestamp' => date('Y-m-d H:i:s'),
        'request_method' => $_SERVER['REQUEST_METHOD'],
        'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'not set',
        'post_keys' => array_keys($_POST),
        'image_data_length' => strlen($_POST['image_data']),
        'image_data_prefix' => substr($_POST['image_data'], 0, 50) . '...',
        'session_admin_logged_in' => isset($_SESSION['admin_logged_in']) ? $_SESSION['admin_logged_in'] : false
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
        
        // 保存接收到的图像数据用于调试
        $base64_parts = explode(',', $imageData);
        $encoded_image = end($base64_parts);
        $decoded_image = base64_decode($encoded_image);
        
        $debug_image_path = __DIR__ . '/debug_received_image_' . date('Y-m-d_H-i-s') . '.jpg';
        file_put_contents($debug_image_path, $decoded_image);
        
        $debug_info['debug_image_path'] = $debug_image_path;
        $debug_info['debug_image_size'] = filesize($debug_image_path);
        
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
        $debug_info['error_trace'] = $e->getTraceAsString();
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
    <title>调试前端后端连接</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .test-image { max-width: 100%; border: 2px solid #ddd; margin: 20px 0; }
        .button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 10px 5px; }
        .result { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; margin: 20px 0; }
        .success { background: #d4edda; border-color: #c3e6cb; color: #155724; }
        .error { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .info { background: #d1ecf1; border-color: #bee5eb; color: #0c5460; }
        .debug { background: #fff3cd; border-color: #ffeaa7; color: #856404; font-family: monospace; font-size: 12px; white-space: pre-wrap; }
        .connection-test { border: 2px solid #007bff; border-radius: 10px; padding: 20px; margin: 20px 0; }
        .route-test { border: 2px solid #28a745; border-radius: 10px; padding: 20px; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>🔗 调试前端后端连接</h1>
    <p>这个页面用于调试前端和后端的连接问题。</p>
    
    <div class="connection-test">
        <h3>🔍 连接测试：</h3>
        <div>
            <h4>测试图像：</h4>
            <img id="testImage" class="test-image" src="test_ppu5500.jpg" alt="测试车牌图像">
        </div>
        
        <div>
            <button class="button" onclick="testConnection()">测试连接</button>
            <button class="button" onclick="testRoute()">测试路由</button>
            <button class="button" onclick="clearResults()">清除结果</button>
        </div>
    </div>
    
    <div class="route-test">
        <h3>🛣️ 路由测试：</h3>
        <div>
            <button class="button" onclick="testMainRoute()">测试主页面路由</button>
            <button class="button" onclick="testDirectRoute()">测试直接路由</button>
        </div>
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
                
                // 发送识别请求到调试页面
                const formData = new FormData();
                formData.append('image_data', imageData);
                
                const response = await fetch('debug_frontend_backend_connection.php?_t=' + Date.now(), {
                    method: 'POST',
                    body: formData
                });
                
                addResult(`响应状态: ${response.status} ${response.statusText}`, 'info');
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                
                addResult(`调试响应: ${JSON.stringify(result, null, 2)}`, 'debug');
                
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
        
        async function testRoute() {
            addResult('开始路由测试...', 'info');
            
            try {
                // 测试主页面路由
                const response1 = await fetch('index.php?page=perfect_scan&action=recognize', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'image_data=test&_t=' + Date.now()
                });
                
                addResult(`主页面路由状态: ${response1.status} ${response1.statusText}`, 'info');
                
                // 测试直接路由
                const response2 = await fetch('debug_frontend_backend_connection.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'image_data=test&_t=' + Date.now()
                });
                
                addResult(`直接路由状态: ${response2.status} ${response2.statusText}`, 'info');
                
            } catch (error) {
                addResult(`❌ 路由测试失败: ${error.message}`, 'error');
            }
        }
        
        async function testMainRoute() {
            addResult('测试主页面路由...', 'info');
            
            try {
                // 获取测试图像
                const imageElement = document.getElementById('testImage');
                
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                
                canvas.width = imageElement.naturalWidth;
                canvas.height = imageElement.naturalHeight;
                ctx.drawImage(imageElement, 0, 0);
                
                const imageData = canvas.toDataURL('image/jpeg', 0.8);
                
                const formData = new FormData();
                formData.append('image_data', imageData);
                
                const response = await fetch('index.php?page=perfect_scan&action=recognize&_t=' + Date.now(), {
                    method: 'POST',
                    body: formData
                });
                
                addResult(`主页面路由响应状态: ${response.status} ${response.statusText}`, 'info');
                
                if (response.ok) {
                    const result = await response.json();
                    addResult(`主页面路由响应: ${JSON.stringify(result, null, 2)}`, 'debug');
                    
                    if (result.success) {
                        const plateNumber = result.recognition_content || result.plate_number || '未知';
                        if (plateNumber === 'PPU5500') {
                            addResult(`✅ 主页面路由正确: ${plateNumber}`, 'success');
                        } else {
                            addResult(`❌ 主页面路由错误: 期望PPU5500，实际${plateNumber}`, 'error');
                        }
                    }
                }
                
            } catch (error) {
                addResult(`❌ 主页面路由测试失败: ${error.message}`, 'error');
            }
        }
        
        async function testDirectRoute() {
            addResult('测试直接路由...', 'info');
            
            try {
                // 获取测试图像
                const imageElement = document.getElementById('testImage');
                
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                
                canvas.width = imageElement.naturalWidth;
                canvas.height = imageElement.naturalHeight;
                ctx.drawImage(imageElement, 0, 0);
                
                const imageData = canvas.toDataURL('image/jpeg', 0.8);
                
                const formData = new FormData();
                formData.append('image_data', imageData);
                
                const response = await fetch('debug_frontend_backend_connection.php?_t=' + Date.now(), {
                    method: 'POST',
                    body: formData
                });
                
                addResult(`直接路由响应状态: ${response.status} ${response.statusText}`, 'info');
                
                if (response.ok) {
                    const result = await response.json();
                    addResult(`直接路由响应: ${JSON.stringify(result, null, 2)}`, 'debug');
                    
                    if (result.success) {
                        const plateNumber = result.recognition_content || result.plate_number || '未知';
                        if (plateNumber === 'PPU5500') {
                            addResult(`✅ 直接路由正确: ${plateNumber}`, 'success');
                        } else {
                            addResult(`❌ 直接路由错误: 期望PPU5500，实际${plateNumber}`, 'error');
                        }
                    }
                }
                
            } catch (error) {
                addResult(`❌ 直接路由测试失败: ${error.message}`, 'error');
            }
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            addResult('连接调试页面加载完成', 'info');
        });
    </script>
</body>
</html>
