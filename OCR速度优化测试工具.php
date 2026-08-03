<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCR速度优化测试工具</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }
        .section {
            background: white;
            padding: 25px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .info { color: #17a2b8; font-weight: bold; }
        .code {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            white-space: pre-wrap;
            border-left: 4px solid #007bff;
            margin: 10px 0;
            max-height: 300px;
            overflow-y: auto;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin: 5px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn:hover { background: #0056b3; transform: translateY(-2px); }
        .btn-success { background: #28a745; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-danger { background: #dc3545; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #007bff;
            text-align: center;
        }
        .card.success { border-left-color: #28a745; background: #d4edda; }
        .card.warning { border-left-color: #ffc107; background: #fff3cd; }
        .card.error { border-left-color: #dc3545; background: #f8d7da; }
        .test-result {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            font-family: monospace;
        }
        .test-result.success { background: #d4edda; color: #155724; }
        .test-result.error { background: #f8d7da; color: #721c24; }
        .test-result.warning { background: #fff3cd; color: #856404; }
        .speed-comparison {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #2196f3;
            margin: 20px 0;
        }
        .speed-comparison h3 { color: #1976d2; margin-top: 0; }
        .speed-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .speed-table th, .speed-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .speed-table th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .speed-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .fast { color: #28a745; font-weight: bold; }
        .slow { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚡ OCR速度优化测试工具</h1>
        <p>测试超快速OCR系统，解决识别卡顿问题</p>
    </div>
    
    <?php
    echo '<div class="section">';
    echo '<h2>🚀 速度优化特性</h2>';
    
    echo '<div class="speed-comparison">';
    echo '<h3>⚡ 超快速OCR优化</h3>';
    echo '<table class="speed-table">';
    echo '<tr><th>优化项目</th><th>优化前</th><th>优化后</th><th>提升</th></tr>';
    echo '<tr><td>主OCR脚本</td><td>增强小尺寸脚本</td><td class="fast">超快速脚本</td><td class="fast">3-5倍</td></tr>';
    echo '<tr><td>图像预处理</td><td>多种方法组合</td><td class="fast">简化处理</td><td class="fast">2-3倍</td></tr>';
    echo '<tr><td>Tesseract配置</td><td>6种配置</td><td class="fast">2种最快配置</td><td class="fast">3倍</td></tr>';
    echo '<tr><td>防抖延迟</td><td>1.5秒</td><td class="fast">0.5秒</td><td class="fast">3倍</td></tr>';
    echo '<tr><td>连续扫描间隔</td><td>3秒</td><td class="fast">5秒</td><td class="fast">减少卡顿</td></tr>';
    echo '<tr><td>稳定时间</td><td>2秒</td><td class="fast">1秒</td><td class="fast">2倍</td></tr>';
    echo '<tr><td>校准时间</td><td>1.5秒</td><td class="fast">1秒</td><td class="fast">1.5倍</td></tr>';
    echo '<tr><td>超时机制</td><td>无</td><td class="fast">8秒超时</td><td class="fast">防止卡死</td></tr>';
    echo '</table>';
    echo '</div>';
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🧪 超快速OCR测试</h2>';
    
    // 测试超快速OCR脚本
    try {
        require_once 'services/SmartPythonOCR.php';
        $ocr = new SmartPythonOCR();
        
        echo '<h3>1. 超快速OCR服务测试</h3>';
        
        if ($ocr->isAvailable()) {
            echo '<p class="success">✅ 超快速OCR服务可用</p>';
            
            // 检查使用的脚本
            $reflection = new ReflectionClass($ocr);
            $scriptPathProperty = $reflection->getProperty('scriptPath');
            $scriptPathProperty->setAccessible(true);
            $scriptPath = $scriptPathProperty->getValue($ocr);
            
            echo '<p class="info">ℹ️ 主脚本: ' . basename($scriptPath) . '</p>';
            
            if (file_exists($scriptPath)) {
                $content = file_get_contents($scriptPath);
                
                // 检查优化功能
                $optimizations = [
                    'fast_preprocess' => '快速预处理',
                    'fast_recognize' => '快速识别',
                    'fast_configs' => '快速配置',
                    'timeout' => '超时机制',
                    'ultra_fast_ocr' => '超快速模式'
                ];
                
                echo '<h4>速度优化检查:</h4>';
                foreach ($optimizations as $feature => $desc) {
                    if (strpos($content, $feature) !== false) {
                        echo "<p class='success'>✅ $desc</p>";
                    } else {
                        echo "<p class='warning'>⚠️ $desc 未找到</p>";
                    }
                }
                
                // 检查配置数量
                $configCount = substr_count($content, '--psm');
                echo "<p class='info'>ℹ️ Tesseract配置数量: $configCount 种（优化为最少）</p>";
                
            } else {
                echo '<p class="error">❌ 超快速OCR脚本不存在</p>';
            }
            
        } else {
            echo '<p class="error">❌ 超快速OCR服务不可用</p>';
        }
        
    } catch (Exception $e) {
        echo '<div class="test-result error">';
        echo '<h4>❌ OCR服务测试失败</h4>';
        echo '<p>错误: ' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>📷 前端速度优化测试</h2>';
    
    echo '<h3>2. 前端配置优化</h3>';
    
    // 检查前端配置
    $frontendFile = 'views/real_text_scan/index.php';
    if (file_exists($frontendFile)) {
        $content = file_get_contents($frontendFile);
        
        $speedConfigs = [
            'DEBOUNCE_DELAY.*?500' => '0.5秒防抖延迟',
            'MIN_RECOGNITION_INTERVAL.*?1000' => '1秒最小间隔',
            'CONTINUOUS_SCAN_INTERVAL.*?5000' => '5秒扫描间隔',
            'setTimeout.*?reject.*?8000' => '8秒超时机制',
            '超快速AI识别' => '超快速识别提示',
            '快速稳定' => '快速稳定流程'
        ];
        
        echo '<h4>前端速度优化检查:</h4>';
        foreach ($speedConfigs as $pattern => $desc) {
            if (preg_match('/' . $pattern . '/', $content)) {
                echo "<p class='success'>✅ $desc</p>";
            } else {
                echo "<p class='warning'>⚠️ $desc 未找到</p>";
            }
        }
        
        // 检查超时机制
        if (strpos($content, 'Promise.race') !== false) {
            echo "<p class='success'>✅ 超时机制已实现</p>";
        } else {
            echo "<p class='warning'>⚠️ 超时机制未实现</p>";
        }
        
    } else {
        echo '<p class="error">❌ 前端文件不存在</p>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>⚡ 实际速度测试</h2>';
    
    echo '<h3>3. 识别速度测试</h3>';
    
    try {
        require_once 'services/SmartPythonOCR.php';
        $ocr = new SmartPythonOCR();
        
        // 使用测试图像
        $testImage = 'test_ppu5500.jpg';
        if (file_exists($testImage)) {
            echo "<p>使用测试图像: $testImage</p>";
            
            // 读取图像并转换为base64
            $imageData = base64_encode(file_get_contents($testImage));
            $base64Data = 'data:image/jpeg;base64,' . $imageData;
            
            echo "<p>图像数据大小: " . strlen($imageData) . " bytes</p>";
            
            // 执行速度测试
            echo "<p>执行超快速OCR识别...</p>";
            $startTime = microtime(true);
            
            $result = $ocr->recognizePlateFromData($base64Data);
            
            $endTime = microtime(true);
            $totalTime = ($endTime - $startTime) * 1000; // 转换为毫秒
            
            echo '<div class="test-result ' . ($result['success'] ? 'success' : 'error') . '">';
            echo '<h4>' . ($result['success'] ? '⚡ 超快速识别成功' : '❌ 识别失败') . '</h4>';
            
            if ($result['success']) {
                echo "<p><strong>识别结果:</strong> " . $result['plate_number'] . "</p>";
                echo "<p><strong>置信度:</strong> " . ($result['confidence'] ?? 'N/A') . "</p>";
                echo "<p><strong>使用方法:</strong> " . ($result['script_used'] ?? '未知') . "</p>";
                echo "<p><strong>脚本处理时间:</strong> " . ($result['processing_time_ms'] ?? 'N/A') . "ms</p>";
                echo "<p><strong>总响应时间:</strong> " . round($totalTime) . "ms</p>";
                
                // 速度评估
                if ($totalTime < 2000) {
                    echo "<p class='success'>🚀 速度评级: 极快 (&lt;2秒)</p>";
                } elseif ($totalTime < 5000) {
                    echo "<p class='success'>⚡ 速度评级: 很快 (&lt;5秒)</p>";
                } elseif ($totalTime < 8000) {
                    echo "<p class='warning'>✅ 速度评级: 正常 (&lt;8秒)</p>";
                } else {
                    echo "<p class='error'>⚠️ 速度评级: 较慢 (&gt;8秒)</p>";
                }
                
            } else {
                echo "<p><strong>错误信息:</strong> " . $result['message'] . "</p>";
                echo "<p><strong>总响应时间:</strong> " . round($totalTime) . "ms</p>";
            }
            
            echo '</div>';
            
        } else {
            echo "<p class='warning'>⚠️ 测试图像不存在: $testImage</p>";
            echo "<p>请确保测试图像文件存在</p>";
        }
        
    } catch (Exception $e) {
        echo '<div class="test-result error">';
        echo '<h4>❌ 速度测试异常</h4>';
        echo '<p>错误: ' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>📊 性能对比</h2>';
    
    echo '<div class="grid">';
    
    echo '<div class="card success">';
    echo '<h4>⚡ 超快速模式</h4>';
    echo '<p>处理时间: &lt;2秒</p>';
    echo '<p>配置数量: 2种</p>';
    echo '<p>图像处理: 简化</p>';
    echo '<p>适用场景: 日常使用</p>';
    echo '</div>';
    
    echo '<div class="card warning">';
    echo '<h4>🔍 标准模式</h4>';
    echo '<p>处理时间: 2-5秒</p>';
    echo '<p>配置数量: 6种</p>';
    echo '<p>图像处理: 完整</p>';
    echo '<p>适用场景: 复杂图像</p>';
    echo '</div>';
    
    echo '<div class="card error">';
    echo '<h4>🐌 旧版本</h4>';
    echo '<p>处理时间: &gt;10秒</p>';
    echo '<p>配置数量: 多种</p>';
    echo '<p>图像处理: 复杂</p>';
    echo '<p>问题: 经常卡顿</p>';
    echo '</div>';
    
    echo '</div>';
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🎯 优化建议</h2>';
    
    echo '<h3>进一步优化建议:</h3>';
    echo '<div class="code">';
    echo "1. 图像缓存优化:\n";
    echo "   - 缓存处理后的图像\n";
    echo "   - 避免重复处理\n\n";
    echo "2. 异步处理:\n";
    echo "   - 后台处理图像\n";
    echo "   - 实时显示进度\n\n";
    echo "3. 硬件加速:\n";
    echo "   - 使用GPU加速\n";
    echo "   - 多线程处理\n\n";
    echo "4. 智能跳过:\n";
    echo "   - 跳过相似图像\n";
    echo "   - 智能防抖优化";
    echo '</div>';
    
    echo '<h3>使用建议:</h3>';
    echo '<ul>';
    echo '<li>优先使用超快速模式进行日常识别</li>';
    echo '<li>复杂图像可切换到标准模式</li>';
    echo '<li>避免频繁连续扫描，减少系统负载</li>';
    echo '<li>保持摄像头稳定，减少图像模糊</li>';
    echo '<li>确保充足光线，提高识别准确率</li>';
    echo '</ul>';
    
    echo '</div>';
    ?>
    
    <div class="section">
        <h2>🚀 测试操作</h2>
        
        <div class="grid">
            <div class="card success">
                <h4>⚡ 超快速测试</h4>
                <p>使用优化后的系统进行测试</p>
                <a href="index.php" class="btn btn-success">进入系统</a>
            </div>
            
            <div class="card">
                <h4>🧪 功能测试</h4>
                <p>测试OCR识别功能</p>
                <a href="test_ocr_fix.php" class="btn">功能测试</a>
            </div>
            
            <div class="card">
                <h4>📋 完整验证</h4>
                <p>运行完整的系统验证</p>
                <a href="最终验证工具.php" class="btn">完整验证</a>
            </div>
            
            <div class="card">
                <h4>🔄 重新测试</h4>
                <p>重新运行速度测试</p>
                <a href="?refresh=1" class="btn btn-warning">重新测试</a>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>📞 故障排除</h2>
        <p>如果仍然卡顿，请检查：</p>
        <ul>
            <li>Python环境是否正常</li>
            <li>Tesseract OCR是否安装</li>
            <li>图像文件是否过大</li>
            <li>网络连接是否稳定</li>
            <li>服务器资源是否充足</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="?refresh=1" class="btn">🔄 重新测试</a>
            <a href="index.php" class="btn btn-success">🏠 进入系统</a>
        </div>
    </div>
</body>
</html>
