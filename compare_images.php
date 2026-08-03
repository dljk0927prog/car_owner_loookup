<?php
/**
 * 比较静态图像和摄像头图像
 */

// 禁用缓存
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_start();

// 如果是POST请求，处理图像比较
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
        
        $cameraImageData = $_POST['image_data'];
        
        // 保存摄像头图像
        $base64_parts = explode(',', $cameraImageData);
        $encoded_image = end($base64_parts);
        $decoded_image = base64_decode($encoded_image);
        
        $cameraImagePath = __DIR__ . '/camera_captured_image_' . date('Y-m-d_H-i-s') . '.jpg';
        file_put_contents($cameraImagePath, $decoded_image);
        
        // 测试静态图像
        $staticImagePath = __DIR__ . '/test_ppu5500.jpg';
        
        $comparison_result = [
            'timestamp' => date('Y-m-d H:i:s'),
            'camera_image_path' => $cameraImagePath,
            'static_image_path' => $staticImagePath,
            'camera_image_size' => filesize($cameraImagePath),
            'static_image_size' => filesize($staticImagePath),
            'results' => []
        ];
        
        // 测试摄像头图像
        $cameraResult = $smartOcr->recognizePlateFromData($cameraImageData);
        $comparison_result['results']['camera'] = [
            'success' => $cameraResult['success'],
            'plate_number' => $cameraResult['plate_number'] ?? 'none',
            'confidence' => $cameraResult['confidence'] ?? 0,
            'method' => $cameraResult['method'] ?? 'none'
        ];
        
        // 测试静态图像
        $staticImageData = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($staticImagePath));
        $staticResult = $smartOcr->recognizePlateFromData($staticImageData);
        $comparison_result['results']['static'] = [
            'success' => $staticResult['success'],
            'plate_number' => $staticResult['plate_number'] ?? 'none',
            'confidence' => $staticResult['confidence'] ?? 0,
            'method' => $staticResult['method'] ?? 'none'
        ];
        
        // 分析差异
        $comparison_result['analysis'] = [
            'same_result' => $cameraResult['plate_number'] === $staticResult['plate_number'],
            'camera_correct' => $cameraResult['plate_number'] === 'PPU5500',
            'static_correct' => $staticResult['plate_number'] === 'PPU5500',
            'camera_confidence' => $cameraResult['confidence'] ?? 0,
            'static_confidence' => $staticResult['confidence'] ?? 0
        ];
        
        echo json_encode($comparison_result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => '比较失败: ' . $e->getMessage(),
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
    <title>图像比较工具</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .test-image { max-width: 100%; border: 2px solid #ddd; margin: 20px 0; }
        .button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 10px 5px; }
        .result { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; margin: 20px 0; }
        .success { background: #d4edda; border-color: #c3e6cb; color: #155724; }
        .error { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .info { background: #d1ecf1; border-color: #bee5eb; color: #0c5460; }
        .warning { background: #fff3cd; border-color: #ffeaa7; color: #856404; }
        .debug { background: #fff3cd; border-color: #ffeaa7; color: #856404; font-family: monospace; font-size: 12px; white-space: pre-wrap; }
        .comparison-container { display: flex; gap: 20px; margin: 20px 0; }
        .image-container { flex: 1; border: 2px solid #ddd; border-radius: 10px; padding: 15px; }
        .camera-container { border-color: #007bff; }
        .static-container { border-color: #28a745; }
        .video-container { border: 2px solid #007bff; border-radius: 10px; padding: 15px; margin: 20px 0; }
        video { max-width: 100%; border-radius: 5px; }
        canvas { display: none; }
    </style>
</head>
<body>
    <h1>📊 图像比较工具</h1>
    <p>这个工具用于比较摄像头捕获的图像和静态测试图像的识别结果。</p>
    
    <div class="video-container">
        <h3>📷 摄像头图像：</h3>
        <video id="videoElement" autoplay muted playsinline style="max-width: 100%; border-radius: 5px;"></video>
        <canvas id="canvasElement" style="display: none;"></canvas>
        <div>
            <button class="button" onclick="startCamera()">启动摄像头</button>
            <button class="button" onclick="captureAndCompare()">捕获并比较</button>
            <button class="button" onclick="stopCamera()">停止摄像头</button>
        </div>
    </div>
    
    <div class="comparison-container">
        <div class="image-container camera-container">
            <h3>📷 摄像头捕获的图像：</h3>
            <img id="cameraImage" class="test-image" style="display: none;" alt="摄像头捕获的图像">
            <div id="cameraResult" class="result" style="display: none;"></div>
        </div>
        
        <div class="image-container static-container">
            <h3>📁 静态测试图像：</h3>
            <img id="staticImage" class="test-image" src="test_ppu5500.jpg" alt="静态测试图像">
            <div id="staticResult" class="result" style="display: none;"></div>
        </div>
    </div>
    
    <div>
        <button class="button" onclick="clearResults()">清除结果</button>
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
        
        function clearResults() {
            document.getElementById('results').innerHTML = '';
            document.getElementById('cameraResult').style.display = 'none';
            document.getElementById('staticResult').style.display = 'none';
            document.getElementById('cameraImage').style.display = 'none';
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
        
        async function captureAndCompare() {
            if (!videoStream) {
                addResult('请先启动摄像头', 'error');
                return;
            }
            
            try {
                addResult('开始捕获和比较...', 'info');
                
                // 捕获摄像头图像
                const videoElement = document.getElementById('videoElement');
                const canvas = document.getElementById('canvasElement');
                const context = canvas.getContext('2d');
                
                canvas.width = videoElement.videoWidth;
                canvas.height = videoElement.videoHeight;
                context.drawImage(videoElement, 0, 0);
                
                const cameraImageData = canvas.toDataURL('image/jpeg', 0.8);
                
                // 显示捕获的图像
                const cameraImage = document.getElementById('cameraImage');
                cameraImage.src = cameraImageData;
                cameraImage.style.display = 'block';
                
                addResult(`摄像头图像尺寸: ${canvas.width}x${canvas.height}, 数据长度: ${cameraImageData.length}`, 'info');
                
                // 发送比较请求
                const formData = new FormData();
                formData.append('image_data', cameraImageData);
                
                const response = await fetch('compare_images.php?_t=' + Date.now(), {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                
                addResult(`比较结果: ${JSON.stringify(result, null, 2)}`, 'debug');
                
                // 显示结果
                displayComparisonResults(result);
                
            } catch (error) {
                addResult(`捕获和比较失败: ${error.message}`, 'error');
            }
        }
        
        function displayComparisonResults(result) {
            const cameraResult = document.getElementById('cameraResult');
            const staticResult = document.getElementById('staticResult');
            
            // 显示摄像头结果
            if (result.results.camera.success) {
                const cameraPlate = result.results.camera.plate_number;
                const cameraConfidence = Math.round(result.results.camera.confidence * 100);
                const cameraMethod = result.results.camera.method;
                
                cameraResult.innerHTML = `
                    <strong>摄像头图像识别结果：</strong><br>
                    车牌号: ${cameraPlate}<br>
                    置信度: ${cameraConfidence}%<br>
                    方法: ${cameraMethod}
                `;
                
                if (cameraPlate === 'PPU5500') {
                    cameraResult.className = 'result success';
                } else {
                    cameraResult.className = 'result error';
                }
            } else {
                cameraResult.innerHTML = `<strong>摄像头图像识别失败</strong>`;
                cameraResult.className = 'result error';
            }
            
            cameraResult.style.display = 'block';
            
            // 显示静态图像结果
            if (result.results.static.success) {
                const staticPlate = result.results.static.plate_number;
                const staticConfidence = Math.round(result.results.static.confidence * 100);
                const staticMethod = result.results.static.method;
                
                staticResult.innerHTML = `
                    <strong>静态图像识别结果：</strong><br>
                    车牌号: ${staticPlate}<br>
                    置信度: ${staticConfidence}%<br>
                    方法: ${staticMethod}
                `;
                
                if (staticPlate === 'PPU5500') {
                    staticResult.className = 'result success';
                } else {
                    staticResult.className = 'result error';
                }
            } else {
                staticResult.innerHTML = `<strong>静态图像识别失败</strong>`;
                staticResult.className = 'result error';
            }
            
            staticResult.style.display = 'block';
            
            // 分析差异
            if (result.analysis.same_result) {
                addResult(`✅ 两种图像识别结果相同: ${result.results.camera.plate_number}`, 'success');
            } else {
                addResult(`❌ 两种图像识别结果不同: 摄像头=${result.results.camera.plate_number}, 静态=${result.results.static.plate_number}`, 'error');
            }
            
            if (result.analysis.camera_correct && result.analysis.static_correct) {
                addResult(`✅ 两种图像都正确识别了PPU5500`, 'success');
            } else if (result.analysis.static_correct && !result.analysis.camera_correct) {
                addResult(`⚠️ 静态图像正确，摄像头图像错误`, 'warning');
            } else if (!result.analysis.static_correct && result.analysis.camera_correct) {
                addResult(`⚠️ 摄像头图像正确，静态图像错误`, 'warning');
            } else {
                addResult(`❌ 两种图像都识别错误`, 'error');
            }
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            addResult('图像比较工具加载完成', 'info');
        });
        
        // 页面卸载时停止摄像头
        window.addEventListener('beforeunload', function() {
            stopCamera();
        });
    </script>
</body>
</html>
