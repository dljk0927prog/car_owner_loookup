<?php
/**
 * 测试主页面功能
 */

// 禁用缓存
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_start();

// 模拟登录状态
$_SESSION['admin_logged_in'] = true;

// 如果是POST请求，处理识别（模拟主页面的请求）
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
        
        // 执行OCR识别
        $ocrResult = $smartOcr->recognizePlateFromData($imageData);
        
        if ($ocrResult['success']) {
            $plateNumber = $ocrResult['plate_number'];
            
            // 查询车主信息
            $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
            
            // 构建响应（与主页面完全相同的格式）
            $response = [
                'success' => true,
                'recognition_content' => $plateNumber,
                'confidence' => $ocrResult['confidence'],
                'method' => $ocrResult['method'],
                'owner_data' => $ownerResult['success'] ? $ownerResult['data'] : null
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
    <title>主页面功能测试</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .test-image { max-width: 100%; border: 2px solid #ddd; margin: 20px 0; }
        .button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 10px 5px; }
        .result { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; margin: 20px 0; }
        .success { background: #d4edda; border-color: #c3e6cb; color: #155724; }
        .error { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .info { background: #d1ecf1; border-color: #bee5eb; color: #0c5460; }
        .debug { background: #fff3cd; border-color: #ffeaa7; color: #856404; font-family: monospace; font-size: 12px; white-space: pre-wrap; }
        .main-page-simulation { border: 2px solid #007bff; border-radius: 10px; padding: 20px; margin: 20px 0; }
        .plate-display { background: #f8f9fa; border: 1px solid #dee2e6; padding: 10px; border-radius: 5px; font-family: monospace; font-size: 18px; font-weight: bold; text-align: center; }
    </style>
</head>
<body>
    <h1>🏠 主页面功能测试</h1>
    <p>这个页面模拟主页面的OCR识别功能。</p>
    
    <div class="main-page-simulation">
        <h3>📱 主页面模拟：</h3>
        <div>
            <h4>测试图像：</h4>
            <img id="testImage" class="test-image" src="test_ppu5500.jpg" alt="测试车牌图像">
        </div>
        
        <div>
            <h4>识别结果：</h4>
            <div id="plateResult" class="plate-display">等待识别...</div>
            <div id="confidenceResult">置信度: -</div>
            <div id="methodResult">方法: -</div>
            <div id="ownerResult">车主: -</div>
        </div>
        
        <div>
            <button class="button" onclick="testMainPageOCR()">开始识别（模拟主页面）</button>
            <button class="button" onclick="clearResults()">清除结果</button>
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
            document.getElementById('plateResult').textContent = '等待识别...';
            document.getElementById('confidenceResult').textContent = '置信度: -';
            document.getElementById('methodResult').textContent = '方法: -';
            document.getElementById('ownerResult').textContent = '车主: -';
        }
        
        function updateMainPageDisplay(result) {
            if (result.success) {
                document.getElementById('plateResult').textContent = result.recognition_content || result.plate_number || '未知';
                document.getElementById('confidenceResult').textContent = '置信度: ' + Math.round((result.confidence || 0) * 100) + '%';
                document.getElementById('methodResult').textContent = '方法: ' + (result.method || '未知');
                
                if (result.owner_data) {
                    document.getElementById('ownerResult').textContent = '车主: ' + result.owner_data.name + ' (' + result.owner_data.phone + ')';
                } else {
                    document.getElementById('ownerResult').textContent = '车主: 未找到';
                }
            } else {
                document.getElementById('plateResult').textContent = '识别失败';
                document.getElementById('confidenceResult').textContent = '置信度: 0%';
                document.getElementById('methodResult').textContent = '方法: 失败';
                document.getElementById('ownerResult').textContent = '车主: -';
            }
        }
        
        async function testMainPageOCR() {
            addResult('开始主页面OCR识别测试...', 'info');
            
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
                
                // 发送识别请求（模拟主页面的请求）
                const formData = new FormData();
                formData.append('image_data', imageData);
                
                const response = await fetch('test_main_page.php?_t=' + Date.now(), {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                
                // 更新主页面显示
                updateMainPageDisplay(result);
                
                if (result.success) {
                    const plateNumber = result.recognition_content || result.plate_number || '未知';
                    const confidence = Math.round((result.confidence || 0) * 100);
                    const method = result.method || '未知';
                    
                    if (plateNumber === 'PPU5500') {
                        addResult(`✅ 主页面识别成功: ${plateNumber} (置信度: ${confidence}%, 方法: ${method})`, 'success');
                    } else {
                        addResult(`❌ 主页面识别错误: 期望PPU5500，实际${plateNumber} (置信度: ${confidence}%, 方法: ${method})`, 'error');
                    }
                    
                    if (result.owner_data) {
                        addResult(`车主信息: ${result.owner_data.name} (${result.owner_data.phone})`);
                    }
                } else {
                    addResult(`❌ 主页面识别失败: ${result.message}`, 'error');
                }
                
            } catch (error) {
                addResult(`❌ 主页面请求失败: ${error.message}`, 'error');
            }
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            addResult('主页面测试准备完成', 'info');
        });
    </script>
</body>
</html>
