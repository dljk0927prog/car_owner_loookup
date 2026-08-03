<?php
/**
 * 调试图像不匹配问题
 */

session_start();

// 模拟登录状态
$_SESSION['admin_logged_in'] = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image_data'])) {
    // 保存接收到的图像用于调试
    $imageData = $_POST['image_data'];
    
    // 解码图像数据
    if (strpos($imageData, 'data:image/') === 0) {
        $parts = explode(',', $imageData);
        if (count($parts) === 2) {
            $data = base64_decode($parts[1]);
            $timestamp = date('Y-m-d_H-i-s');
            $debugPath = "debug_received_image_{$timestamp}.jpg";
            
            file_put_contents($debugPath, $data);
            
            // 获取图像信息
            $image = imagecreatefromstring($data);
            $width = imagesx($image);
            $height = imagesy($image);
            $fileSize = strlen($data);
            
            imagedestroy($image);
            
            // 使用真正文字识别测试
            require_once 'services/RealTextOCR.php';
            $realTextOcr = new RealTextOCR();
            $result = $realTextOcr->recognizePlateFromData($imageData);
            
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'debug_info' => [
                    'timestamp' => $timestamp,
                    'image_path' => $debugPath,
                    'image_size' => "{$width}x{$height}",
                    'file_size' => $fileSize,
                    'data_length' => strlen($imageData)
                ],
                'recognition_result' => $result
            ]);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>调试图像不匹配问题</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .debug-area { border: 2px solid #007bff; padding: 20px; margin: 20px 0; }
        .result-area { border: 2px solid #28a745; padding: 20px; margin: 20px 0; }
        .error-area { border: 2px solid #dc3545; padding: 20px; margin: 20px 0; }
        button { padding: 10px 20px; margin: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .image-preview { max-width: 400px; border: 1px solid #ccc; margin: 10px 0; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔍 调试图像不匹配问题</h1>
    
    <div class="debug-area">
        <h3>📷 图像捕获和识别测试</h3>
        <p>这个工具用于调试前端发送的图像数据与识别结果不匹配的问题。</p>
        
        <video id="videoElement" style="display: none; max-width: 400px;" autoplay muted playsinline></video>
        <canvas id="canvasElement" style="display: none;"></canvas>
        
        <div id="imagePreview" style="display: none;">
            <h4>捕获的图像：</h4>
            <img id="capturedImage" class="image-preview">
        </div>
        
        <div>
            <button id="startCamera">启动摄像头</button>
            <button id="captureImage" style="display: none;">捕获图像</button>
            <button id="sendForDebug" style="display: none;">发送调试请求</button>
            <button id="clearResults">清除结果</button>
        </div>
        
        <div id="statusMessage" style="margin: 10px 0; padding: 10px; border-radius: 5px;"></div>
    </div>
    
    <div id="resultArea" class="result-area" style="display: none;">
        <h3>🎯 调试结果</h3>
        <div id="debugResults"></div>
    </div>
    
    <div id="errorArea" class="error-area" style="display: none;">
        <h3>❌ 错误信息</h3>
        <div id="errorResults"></div>
    </div>

    <script>
        let videoStream = null;
        let capturedImageData = null;
        
        const videoElement = document.getElementById('videoElement');
        const canvasElement = document.getElementById('canvasElement');
        const imagePreview = document.getElementById('imagePreview');
        const capturedImage = document.getElementById('capturedImage');
        const startCameraBtn = document.getElementById('startCamera');
        const captureImageBtn = document.getElementById('captureImage');
        const sendForDebugBtn = document.getElementById('sendForDebug');
        const clearResultsBtn = document.getElementById('clearResults');
        const statusMessage = document.getElementById('statusMessage');
        const resultArea = document.getElementById('resultArea');
        const errorArea = document.getElementById('errorArea');
        const debugResults = document.getElementById('debugResults');
        const errorResults = document.getElementById('errorResults');
        
        // 启动摄像头
        startCameraBtn.addEventListener('click', async function() {
            try {
                showStatus('正在启动摄像头...', 'info');
                
                videoStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: 800, height: 600 }
                });
                
                videoElement.srcObject = videoStream;
                videoElement.style.display = 'block';
                startCameraBtn.style.display = 'none';
                captureImageBtn.style.display = 'inline-block';
                
                showStatus('摄像头已启动，请点击"捕获图像"', 'success');
                
            } catch (error) {
                showStatus('摄像头启动失败: ' + error.message, 'error');
            }
        });
        
        // 捕获图像
        captureImageBtn.addEventListener('click', function() {
            try {
                const canvas = canvasElement;
                const context = canvas.getContext('2d');
                
                canvas.width = videoElement.videoWidth;
                canvas.height = videoElement.videoHeight;
                
                context.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
                
                capturedImageData = canvas.toDataURL('image/jpeg', 0.8);
                capturedImage.src = capturedImageData;
                imagePreview.style.display = 'block';
                
                // 停止摄像头
                if (videoStream) {
                    videoStream.getTracks().forEach(track => track.stop());
                    videoStream = null;
                }
                
                videoElement.style.display = 'none';
                captureImageBtn.style.display = 'none';
                sendForDebugBtn.style.display = 'inline-block';
                
                showStatus('图像已捕获，请点击"发送调试请求"', 'success');
                
            } catch (error) {
                showStatus('图像捕获失败: ' + error.message, 'error');
            }
        });
        
        // 发送调试请求
        sendForDebugBtn.addEventListener('click', async function() {
            if (!capturedImageData) {
                showStatus('没有捕获的图像数据', 'error');
                return;
            }
            
            try {
                showStatus('正在发送调试请求...', 'info');
                
                const formData = new FormData();
                formData.append('image_data', capturedImageData);
                
                const response = await fetch('debug_image_mismatch.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.debug_info && result.recognition_result) {
                    debugResults.innerHTML = `
                        <h4>📊 调试信息:</h4>
                        <pre>${JSON.stringify(result.debug_info, null, 2)}</pre>
                        
                        <h4>🔍 识别结果:</h4>
                        <pre>${JSON.stringify(result.recognition_result, null, 2)}</pre>
                        
                        <h4>📷 捕获的图像:</h4>
                        <img src="${capturedImageData}" style="max-width: 300px; border: 1px solid #ccc;">
                    `;
                    
                    resultArea.style.display = 'block';
                    errorArea.style.display = 'none';
                    
                    showStatus('调试请求完成', 'success');
                } else {
                    throw new Error('响应格式不正确');
                }
                
            } catch (error) {
                errorResults.innerHTML = `<pre>错误: ${error.message}</pre>`;
                errorArea.style.display = 'block';
                resultArea.style.display = 'none';
                showStatus('调试请求失败: ' + error.message, 'error');
            }
        });
        
        // 清除结果
        clearResultsBtn.addEventListener('click', function() {
            resultArea.style.display = 'none';
            errorArea.style.display = 'none';
            imagePreview.style.display = 'none';
            
            // 重置状态
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
            
            videoElement.style.display = 'none';
            startCameraBtn.style.display = 'inline-block';
            captureImageBtn.style.display = 'none';
            sendForDebugBtn.style.display = 'none';
            
            capturedImageData = null;
            
            showStatus('已清除所有结果', 'info');
        });
        
        // 显示状态消息
        function showStatus(message, type) {
            statusMessage.textContent = message;
            statusMessage.className = `status-${type}`;
            statusMessage.style.backgroundColor = type === 'success' ? '#d4edda' : 
                                                type === 'error' ? '#f8d7da' : '#d1ecf1';
            statusMessage.style.color = type === 'success' ? '#155724' : 
                                       type === 'error' ? '#721c24' : '#0c5460';
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            showStatus('调试工具已就绪', 'info');
        });
    </script>
</body>
</html>
