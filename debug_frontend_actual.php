<?php
/**
 * 调试前端发送的实际图像数据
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
    
    try {
        require_once 'services/SmartOCR.php';
        require_once 'models/CarOwner.php';
        require_once 'config/database.php';
        
        $database = new Database();
        $dbConnection = $database->getConnection();
        $carOwnerModel = new CarOwner($dbConnection);
        $smartOcr = new SmartOCR();
        
        $imageData = $_POST['image_data'];
        
        // 保存前端发送的实际图像
        $base64_parts = explode(',', $imageData);
        $encoded_image = end($base64_parts);
        $decoded_image = base64_decode($encoded_image);
        
        $frontendImagePath = __DIR__ . '/frontend_actual_debug_' . date('Y-m-d_H-i-s') . '.jpg';
        file_put_contents($frontendImagePath, $decoded_image);
        
        // 分析前端图像的特征
        $frontendImageInfo = getimagesize($frontendImagePath);
        $frontendImageSize = filesize($frontendImagePath);
        
        // 执行OCR识别
        $ocrResult = $smartOcr->recognizePlateFromData($imageData);
        
        // 直接调用Python脚本测试前端图像
        $pythonCommand = sprintf('python "%s" "%s" 2>&1', 
            __DIR__ . '/ocr/image_based_plate_recognition.py', 
            $frontendImagePath);
        $pythonOutput = shell_exec($pythonCommand);
        $pythonResult = json_decode(trim($pythonOutput), true);
        
        // 查询车主信息
        $ownerResult = null;
        if ($ocrResult['success']) {
            $ownerResult = $carOwnerModel->findByLicensePlate($ocrResult['plate_number']);
        }
        
        $response = [
            'success' => $ocrResult['success'],
            'recognition_content' => $ocrResult['plate_number'] ?? 'none',
            'confidence' => $ocrResult['confidence'] ?? 0,
            'method' => $ocrResult['method'] ?? 'none',
            'owner_data' => $ownerResult && $ownerResult['success'] ? $ownerResult['data'] : null,
            'debug_info' => [
                'timestamp' => date('Y-m-d H:i:s'),
                'frontend_image_path' => $frontendImagePath,
                'frontend_image_info' => [
                    'width' => $frontendImageInfo[0],
                    'height' => $frontendImageInfo[1],
                    'size' => $frontendImageSize,
                    'mime' => $frontendImageInfo['mime']
                ],
                'php_ocr_result' => [
                    'success' => $ocrResult['success'],
                    'plate_number' => $ocrResult['plate_number'] ?? 'none',
                    'confidence' => $ocrResult['confidence'] ?? 0,
                    'method' => $ocrResult['method'] ?? 'none'
                ],
                'python_direct_result' => $pythonResult,
                'comparison' => [
                    'same_result' => ($ocrResult['plate_number'] ?? 'none') === ($pythonResult['plate_number'] ?? 'none'),
                    'php_plate' => $ocrResult['plate_number'] ?? 'none',
                    'python_plate' => $pythonResult['plate_number'] ?? 'none'
                ]
            ]
        ];
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => '调试失败: ' . $e->getMessage(),
            'error' => $e->getTraceAsString()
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
    <title>调试前端实际数据</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .test-image { max-width: 100%; border: 2px solid #ddd; margin: 20px 0; }
        .button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 10px 5px; }
        .result { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; margin: 20px 0; }
        .success { background: #d4edda; border-color: #c3e6cb; color: #155724; }
        .error { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .info { background: #d1ecf1; border-color: #bee5eb; color: #0c5460; }
        .warning { background: #fff3cd; border-color: #ffeaa7; color: #856404; }
        .debug { background: #fff3cd; border-color: #ffeaa7; color: #856404; font-family: monospace; font-size: 12px; white-space: pre-wrap; }
        .video-container { border: 2px solid #007bff; border-radius: 10px; padding: 15px; margin: 20px 0; }
        video { max-width: 100%; border-radius: 5px; }
        canvas { display: none; }
        .comparison { display: flex; gap: 20px; }
        .comparison-item { flex: 1; }
    </style>
</head>
<body>
    <h1>🔍 调试前端实际数据</h1>
    <p>这个工具用于调试前端发送的实际图像数据，检查是否与显示的一致。</p>
    
    <div class="video-container">
        <h3>📷 摄像头图像：</h3>
        <video id="videoElement" autoplay muted playsinline style="max-width: 100%; border-radius: 5px;"></video>
        <canvas id="canvasElement" style="display: none;"></canvas>
        <div>
            <button class="button" onclick="startCamera()">启动摄像头</button>
            <button class="button" onclick="captureAndDebug()">捕获并调试</button>
            <button class="button" onclick="stopCamera()">停止摄像头</button>
        </div>
    </div>
    
    <div class="comparison">
        <div class="comparison-item">
            <h3>📁 对比图像1 - PPU5500：</h3>
            <img id="compareImage1" class="test-image" src="test_ppu5500.jpg" alt="PPU5500对比图像">
        </div>
        <div class="comparison-item">
            <h3>📁 对比图像2 - VS2277：</h3>
            <img id="compareImage2" class="test-image" src="camera_captured_image_2025-10-09_02-23-18.jpg" alt="VS2277对比图像">
        </div>
    </div>
    
    <div id="results"></div>

    <script>
        let videoStream = null;
        
        function addResult(message, type = 'result') {
            const results = document.getElementById('results');
            const div = document.createElement('div');
            div.className = `result ${type}`;
            div.innerHTML = `<strong>${new Date().toLocaleTimeString()}</strong> - ${message}`;
            results.appendChild(div);
            results.scrollTop = results.scrollHeight;
        }
        
        async function startCamera() {
            try {
                addResult('启动摄像头...', 'info');
                
                videoStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 800 },
                        height: { ideal: 600 }
                    }
                });
                
                const videoElement = document.getElementById('videoElement');
                videoElement.srcObject = videoStream;
                videoElement.style.display = 'block';
                
                addResult('摄像头启动成功', 'success');
            } catch (error) {
                addResult(`摄像头启动失败: ${error.message}`, 'error');
            }
        }
        
        function stopCamera() {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
                
                const videoElement = document.getElementById('videoElement');
                videoElement.style.display = 'none';
                
                addResult('摄像头已停止', 'info');
            }
        }
        
        async function captureAndDebug() {
            if (!videoStream) {
                addResult('请先启动摄像头', 'error');
                return;
            }
            
            try {
                addResult('开始捕获和调试...', 'info');
                
                // 捕获摄像头图像
                const videoElement = document.getElementById('videoElement');
                const canvas = document.getElementById('canvasElement');
                const context = canvas.getContext('2d');
                
                canvas.width = videoElement.videoWidth;
                canvas.height = videoElement.videoHeight;
                context.drawImage(videoElement, 0, 0);
                
                const imageData = canvas.toDataURL('image/jpeg', 0.8);
                
                addResult(`前端捕获图像尺寸: ${canvas.width}x${canvas.height}, 数据长度: ${imageData.length}`, 'info');
                
                // 发送调试请求
                const formData = new FormData();
                formData.append('image_data', imageData);
                
                const response = await fetch('debug_frontend_actual.php?_t=' + Date.now(), {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                
                addResult(`调试结果: ${JSON.stringify(result, null, 2)}`, 'debug');
                
                // 分析结果
                if (result.success) {
                    const phpPlate = result.debug_info.php_ocr_result.plate_number;
                    const pythonPlate = result.debug_info.python_direct_result.plate_number;
                    
                    addResult(`前端图像信息: ${result.debug_info.frontend_image_info.width}x${result.debug_info.frontend_image_info.height}, 大小: ${result.debug_info.frontend_image_info.size}字节`, 'info');
                    
                    if (result.debug_info.comparison.same_result) {
                        addResult(`✅ PHP和Python结果一致: ${phpPlate}`, 'success');
                    } else {
                        addResult(`❌ PHP和Python结果不一致: PHP=${phpPlate}, Python=${pythonPlate}`, 'error');
                    }
                    
                    if (phpPlate === 'VS2277') {
                        addResult(`✅ 前端图像正确识别为VS2277`, 'success');
                    } else if (phpPlate === 'PPU5500') {
                        addResult(`✅ 前端图像正确识别为PPU5500`, 'success');
                    } else {
                        addResult(`⚠️ 前端图像识别为其他结果: ${phpPlate}`, 'warning');
                    }
                    
                    if (result.owner_data) {
                        addResult(`✅ 车主信息: ${result.owner_data.name} (${result.owner_data.phone})`, 'success');
                    } else {
                        addResult(`❌ 未找到车主信息`, 'error');
                    }
                }
                
            } catch (error) {
                addResult(`捕获和调试失败: ${error.message}`, 'error');
            }
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            addResult('前端实际数据调试工具加载完成', 'info');
        });
        
        // 页面卸载时停止摄像头
        window.addEventListener('beforeunload', function() {
            stopCamera();
        });
    </script>
</body>
</html>
