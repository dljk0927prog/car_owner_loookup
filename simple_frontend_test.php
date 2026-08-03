<?php
/**
 * 简化前端测试页面
 */

// 禁用缓存
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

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
        
        // 保存前端发送的图像用于调试
        $base64_parts = explode(',', $imageData);
        $encoded_image = end($base64_parts);
        $decoded_image = base64_decode($encoded_image);
        
        $debugImagePath = __DIR__ . '/simple_frontend_debug_' . date('Y-m-d_H-i-s') . '.jpg';
        file_put_contents($debugImagePath, $decoded_image);
        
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
                    'debug_image_path' => $debugImagePath,
                    'debug_image_size' => filesize($debugImagePath)
                ]
            ];
            
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $ocrResult['message']
            ], JSON_UNESCAPED_UNICODE);
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => '服务器错误: ' . $e->getMessage()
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
    <title>简化前端测试</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 20px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .camera-area {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            margin-bottom: 30px;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .camera-area.active {
            border-color: #007bff;
            background: #e3f2fd;
        }
        .camera-preview {
            width: 100%;
            max-width: 600px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .scan-button {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            margin: 10px;
        }
        .scan-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }
        .scan-button:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }
        .result-area {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
            display: none;
        }
        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .result-item:last-child {
            border-bottom: none;
        }
        .result-label {
            font-weight: bold;
            color: #495057;
        }
        .result-value {
            color: #007bff;
            font-weight: 500;
        }
        .status-message {
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 500;
        }
        .status-message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-message.info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .owner-info {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            display: none;
        }
        .owner-info h4 {
            margin: 0 0 10px 0;
            color: #0056b3;
        }
        .owner-detail {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }
        .owner-label {
            font-weight: bold;
            color: #495057;
        }
        .owner-value {
            color: #007bff;
        }
        video {
            max-width: 100%;
            border-radius: 10px;
        }
        canvas {
            display: none;
        }
        .debug-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            font-family: monospace;
            font-size: 12px;
            white-space: pre-wrap;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align: center; color: #333; margin-bottom: 30px;">🚗 简化前端测试 - 车牌识别系统</h1>
        
        <div id="cameraArea" class="camera-area">
            <div id="placeholder">
                <div style="font-size: 64px; margin-bottom: 20px;">📷</div>
                <h3>准备扫描车牌</h3>
                <p>点击下方按钮开始扫描识别车牌号码</p>
            </div>
            
            <video id="videoElement" class="camera-preview" style="display: none;" autoplay muted playsinline></video>
            <canvas id="canvasElement" style="display: none;"></canvas>
            <img id="capturedImage" class="camera-preview" style="display: none;">
            
            <div id="statusMessage" class="status-message" style="display: none;"></div>
        </div>
        
        <div style="text-align: center;">
            <button id="startScanBtn" class="scan-button">开始扫描</button>
            <button id="rescanBtn" class="scan-button" style="display: none;">重新扫描</button>
        </div>
        
        <div id="resultArea" class="result-area">
            <h3>识别结果</h3>
            <div class="result-item">
                <span class="result-label">识别类型:</span>
                <span id="recognitionType" class="result-value">-</span>
            </div>
            <div class="result-item">
                <span class="result-label">车牌号码:</span>
                <span id="plateNumber" class="result-value">-</span>
            </div>
            <div class="result-item">
                <span class="result-label">置信度:</span>
                <span id="confidence" class="result-value">-</span>
            </div>
            <div class="result-item">
                <span class="result-label">识别方法:</span>
                <span id="recognitionMethod" class="result-value">-</span>
            </div>
            
            <div id="ownerInfo" class="owner-info">
                <h4>车主信息</h4>
                <div class="owner-detail">
                    <span class="owner-label">姓名:</span>
                    <span id="ownerName" class="owner-value">-</span>
                </div>
                <div class="owner-detail">
                    <span class="owner-label">电话:</span>
                    <span id="ownerPhone" class="owner-value">-</span>
                </div>
                <div class="owner-detail">
                    <span class="owner-label">注册时间:</span>
                    <span id="ownerRegistered" class="owner-value">-</span>
                </div>
            </div>
        </div>
        
        <div id="debugInfo" class="debug-info"></div>
    </div>

    <script>
        // DOM元素
        const cameraArea = document.getElementById('cameraArea');
        const videoElement = document.getElementById('videoElement');
        const canvasElement = document.getElementById('canvasElement');
        const capturedImage = document.getElementById('capturedImage');
        const placeholder = document.getElementById('placeholder');
        const statusMessage = document.getElementById('statusMessage');
        const startScanBtn = document.getElementById('startScanBtn');
        const rescanBtn = document.getElementById('rescanBtn');
        const resultArea = document.getElementById('resultArea');
        const recognitionType = document.getElementById('recognitionType');
        const plateNumber = document.getElementById('plateNumber');
        const confidence = document.getElementById('confidence');
        const recognitionMethod = document.getElementById('recognitionMethod');
        const ownerInfo = document.getElementById('ownerInfo');
        const ownerName = document.getElementById('ownerName');
        const ownerPhone = document.getElementById('ownerPhone');
        const ownerRegistered = document.getElementById('ownerRegistered');
        const debugInfo = document.getElementById('debugInfo');
        
        let videoStream = null;
        
        // 开始扫描
        startScanBtn.addEventListener('click', async function() {
            try {
                await startCamera();
                await performRecognition();
            } catch (error) {
                console.error('扫描失败:', error);
                showStatus('扫描失败，请重试', 'error');
                updateButtonState(false, '开始扫描');
            }
        });
        
        // 重新扫描
        rescanBtn.addEventListener('click', function() {
            resetScan();
        });
        
        // 启动摄像头
        async function startCamera() {
            try {
                showStatus('正在启动摄像头...', 'info');
                updateButtonState(true, '启动中...');
                
                videoStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 800 },
                        height: { ideal: 600 }
                    }
                });
                
                videoElement.srcObject = videoStream;
                videoElement.style.display = 'block';
                placeholder.style.display = 'none';
                cameraArea.classList.add('active');
                
                showStatus('摄像头已启动，准备扫描', 'success');
                updateButtonState(false, '扫描中...');
                
                // 等待2秒让摄像头稳定
                await new Promise(resolve => setTimeout(resolve, 2000));
                
            } catch (error) {
                throw new Error('摄像头启动失败: ' + error.message);
            }
        }
        
        // 执行识别
        async function performRecognition() {
            try {
                showStatus('正在识别车牌...', 'info');
                
                // 捕获图像
                const imageData = captureImage();
                
                // 发送识别请求
                const result = await sendRecognitionRequest(imageData);
                
                // 显示结果
                displayResult(result);
                
                // 停止摄像头
                stopCamera();
                
            } catch (error) {
                throw new Error('识别失败: ' + error.message);
            }
        }
        
        // 捕获图像
        function captureImage() {
            const canvas = canvasElement;
            const context = canvas.getContext('2d');
            
            canvas.width = videoElement.videoWidth;
            canvas.height = videoElement.videoHeight;
            
            context.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
            
            // 显示捕获的图像
            const imageData = canvas.toDataURL('image/jpeg', 0.8);
            capturedImage.src = imageData;
            capturedImage.style.display = 'block';
            videoElement.style.display = 'none';
            
            return imageData;
        }
        
        // 发送识别请求
        async function sendRecognitionRequest(imageData) {
            const formData = new FormData();
            formData.append('image_data', imageData);
            
            const response = await fetch('simple_frontend_test.php?_t=' + Date.now(), {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                throw new Error('网络请求失败');
            }
            
            const result = await response.json();
            
            // 显示调试信息
            if (result.debug_info) {
                debugInfo.textContent = JSON.stringify(result.debug_info, null, 2);
                debugInfo.style.display = 'block';
            }
            
            return result;
        }
        
        // 显示识别结果
        function displayResult(result) {
            if (result.success) {
                recognitionType.textContent = '车牌识别';
                plateNumber.textContent = result.recognition_content || '-';
                confidence.textContent = Math.round((result.confidence || 0) * 100) + '%';
                recognitionMethod.textContent = result.method || '-';
                
                if (result.owner_data) {
                    ownerInfo.style.display = 'block';
                    ownerName.textContent = result.owner_data.name || '-';
                    ownerPhone.textContent = result.owner_data.phone || '-';
                    ownerRegistered.textContent = result.owner_data.registered_at || '-';
                    showStatus('识别成功并找到车主信息！', 'success');
                } else {
                    ownerInfo.style.display = 'none';
                    showStatus('识别成功，但未找到车主信息', 'info');
                }
                
                resultArea.style.display = 'block';
                rescanBtn.style.display = 'inline-block';
                startScanBtn.style.display = 'none';
                
            } else {
                showStatus('识别失败：' + result.message, 'error');
            }
            
            updateButtonState(false, '重新扫描');
        }
        
        // 停止摄像头
        function stopCamera() {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
        }
        
        // 重置扫描
        function resetScan() {
            stopCamera();
            
            videoElement.style.display = 'none';
            capturedImage.style.display = 'none';
            placeholder.style.display = 'block';
            cameraArea.classList.remove('active');
            
            resultArea.style.display = 'none';
            ownerInfo.style.display = 'none';
            debugInfo.style.display = 'none';
            
            startScanBtn.style.display = 'inline-block';
            rescanBtn.style.display = 'none';
            
            showStatus('准备扫描', 'info');
            updateButtonState(false, '开始扫描');
        }
        
        // 显示状态消息
        function showStatus(message, type) {
            statusMessage.textContent = message;
            statusMessage.className = `status-message ${type}`;
            statusMessage.style.display = 'block';
        }
        
        // 更新按钮状态
        function updateButtonState(disabled, text) {
            startScanBtn.disabled = disabled;
            startScanBtn.textContent = text;
            rescanBtn.disabled = disabled;
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            showStatus('页面加载完成，准备扫描', 'info');
        });
        
        // 页面卸载时停止摄像头
        window.addEventListener('beforeunload', function() {
            stopCamera();
        });
    </script>
</body>
</html>
