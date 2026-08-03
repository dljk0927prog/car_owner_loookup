<?php
/**
 * 前端OCR测试页面 - 强制无缓存
 */

// 禁用所有缓存
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>前端OCR测试 - 无缓存</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .test-image {
            max-width: 100%;
            border: 2px solid #ddd;
            border-radius: 5px;
            margin: 20px 0;
        }
        .button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 5px;
        }
        .button:hover {
            background: #0056b3;
        }
        .result {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
        .success {
            background: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        .error {
            background: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .info {
            background: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
        }
        .debug {
            background: #fff3cd;
            border-color: #ffeaa7;
            color: #856404;
            font-family: monospace;
            font-size: 12px;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 前端OCR测试页面</h1>
        <p>这个页面用于测试前端OCR识别功能，强制无缓存。</p>
        
        <div>
            <h3>测试图像：</h3>
            <img id="testImage" class="test-image" src="test_ppu5500.jpg" alt="测试车牌图像">
        </div>
        
        <div>
            <button class="button" onclick="testOCR()">开始OCR识别测试</button>
            <button class="button" onclick="clearResults()">清除结果</button>
            <button class="button" onclick="testMultiple()">多次测试</button>
        </div>
        
        <div id="results"></div>
        
        <div id="debug" class="debug" style="display: none;"></div>
    </div>

    <script>
        let testCount = 0;
        
        function addResult(message, type = 'info') {
            const results = document.getElementById('results');
            const div = document.createElement('div');
            div.className = `result ${type}`;
            div.innerHTML = `<strong>${new Date().toLocaleTimeString()}</strong> - ${message}`;
            results.appendChild(div);
            results.scrollTop = results.scrollHeight;
        }
        
        function addDebug(message) {
            const debug = document.getElementById('debug');
            debug.style.display = 'block';
            debug.textContent += new Date().toLocaleTimeString() + ': ' + message + '\n';
            debug.scrollTop = debug.scrollHeight;
        }
        
        function clearResults() {
            document.getElementById('results').innerHTML = '';
            document.getElementById('debug').textContent = '';
            document.getElementById('debug').style.display = 'none';
        }
        
        async function testOCR() {
            testCount++;
            addResult(`开始第${testCount}次OCR识别测试...`, 'info');
            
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
                
                addDebug(`图像尺寸: ${canvas.width}x${canvas.height}`);
                addDebug(`图像数据长度: ${imageData.length}`);
                
                // 发送识别请求
                const response = await fetch('index.php?page=perfect_scan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `image_data=${encodeURIComponent(imageData)}&_t=${Date.now()}`
                });
                
                addDebug(`响应状态: ${response.status}`);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                addDebug(`响应数据: ${JSON.stringify(result, null, 2)}`);
                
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
                        addResult(`车主信息: ${result.owner_data.name} (${result.owner_data.phone})`, 'info');
                    }
                } else {
                    addResult(`❌ 识别失败: ${result.message}`, 'error');
                }
                
            } catch (error) {
                addResult(`❌ 请求失败: ${error.message}`, 'error');
                addDebug(`错误详情: ${error.stack}`);
            }
        }
        
        async function testMultiple() {
            addResult('开始多次测试...', 'info');
            for (let i = 0; i < 5; i++) {
                await testOCR();
                await new Promise(resolve => setTimeout(resolve, 1000));
            }
            addResult('多次测试完成', 'info');
        }
        
        // 页面加载完成
        window.addEventListener('load', function() {
            addResult('页面加载完成，准备测试', 'info');
            addDebug('测试页面已加载，时间戳: ' + Date.now());
        });
    </script>
</body>
</html>
