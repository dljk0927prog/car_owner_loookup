<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>小尺寸车牌识别测试工具</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        .feature-list {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #2196f3;
            margin: 20px 0;
        }
        .feature-list h3 { color: #1976d2; margin-top: 0; }
        .feature-list ul { margin: 15px 0; }
        .feature-list li { margin: 8px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔍 小尺寸车牌识别测试工具</h1>
        <p>测试增强OCR系统对远距离和小尺寸车牌的识别能力</p>
    </div>
    
    <?php
    echo '<div class="section">';
    echo '<h2>🎯 增强功能特性</h2>';
    
    echo '<div class="feature-list">';
    echo '<h3>🚀 小尺寸车牌识别增强</h3>';
    echo '<ul>';
    echo '<li><strong>4K超高清摄像头</strong> - 支持3840x2160分辨率，远距离识别</li>';
    echo '<li><strong>多尺度图像放大</strong> - 1.5x, 2.0x, 2.5x, 3.0x自动缩放</li>';
    echo '<li><strong>多区域检测</strong> - 全图、中心区域、下半部分智能检测</li>';
    echo '<li><strong>图像预处理优化</strong> - 对比度增强、锐化、降噪、边缘增强</li>';
    echo '<li><strong>多种Tesseract配置</strong> - 6种不同配置组合优化识别</li>';
    echo '<li><strong>移动车辆支持</strong> - 60fps高帧率，连续扫描识别</li>';
    echo '<li><strong>智能防抖</strong> - 1秒防抖延迟，避免重复识别</li>';
    echo '<li><strong>置信度评估</strong> - 自动选择最佳识别结果</li>';
    echo '</ul>';
    echo '</div>';
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🧪 OCR脚本测试</h2>';
    
    // 测试增强OCR脚本
    try {
        require_once 'services/SmartPythonOCR.php';
        $ocr = new SmartPythonOCR();
        
        echo '<h3>1. 增强OCR服务测试</h3>';
        
        if ($ocr->isAvailable()) {
            echo '<p class="success">✅ 增强OCR服务可用</p>';
            
            // 检查使用的脚本
            $reflection = new ReflectionClass($ocr);
            $scriptPathProperty = $reflection->getProperty('scriptPath');
            $scriptPathProperty->setAccessible(true);
            $scriptPath = $scriptPathProperty->getValue($ocr);
            
            echo '<p class="info">ℹ️ 主脚本: ' . basename($scriptPath) . '</p>';
            
            if (file_exists($scriptPath)) {
                $content = file_get_contents($scriptPath);
                
                // 检查增强功能
                $features = [
                    'detect_license_plate_regions' => '多区域检测',
                    'enhance_image_for_small_plates' => '小尺寸图像增强',
                    'preprocess_for_small_plates' => '多尺度预处理',
                    'recognize_with_multiple_configs' => '多配置识别',
                    'scale_factor' => '图像缩放功能'
                ];
                
                echo '<h4>增强功能检查:</h4>';
                foreach ($features as $feature => $desc) {
                    if (strpos($content, $feature) !== false) {
                        echo "<p class='success'>✅ $desc</p>";
                    } else {
                        echo "<p class='warning'>⚠️ $desc 未找到</p>";
                    }
                }
                
                // 检查Tesseract配置
                $configCount = substr_count($content, '--psm');
                echo "<p class='info'>ℹ️ Tesseract配置数量: $configCount 种</p>";
                
            } else {
                echo '<p class="error">❌ 增强OCR脚本不存在</p>';
            }
            
        } else {
            echo '<p class="error">❌ 增强OCR服务不可用</p>';
        }
        
    } catch (Exception $e) {
        echo '<div class="test-result error">';
        echo '<h4>❌ OCR服务测试失败</h4>';
        echo '<p>错误: ' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>📷 摄像头配置测试</h2>';
    
    echo '<h3>2. 前端摄像头配置</h3>';
    
    // 检查前端配置
    $frontendFile = 'views/real_text_scan/index.php';
    if (file_exists($frontendFile)) {
        $content = file_get_contents($frontendFile);
        
        $configs = [
            '3840' => '4K分辨率支持',
            '2160' => '4K高度支持',
            '60' => '高帧率支持',
            'continuous' => '连续对焦',
            'CONTINUOUS_SCAN_INTERVAL' => '连续扫描间隔',
            'continuousScanning' => '连续扫描变量'
        ];
        
        echo '<h4>前端配置检查:</h4>';
        foreach ($configs as $config => $desc) {
            if (strpos($content, $config) !== false) {
                echo "<p class='success'>✅ $desc</p>";
            } else {
                echo "<p class='warning'>⚠️ $desc 未找到</p>";
            }
        }
        
        // 检查防抖配置
        if (preg_match('/DEBOUNCE_DELAY.*?(\d+)/', $content, $matches)) {
            $delay = $matches[1];
            echo "<p class='info'>ℹ️ 防抖延迟: {$delay}ms</p>";
        }
        
        if (preg_match('/MIN_RECOGNITION_INTERVAL.*?(\d+)/', $content, $matches)) {
            $interval = $matches[1];
            echo "<p class='info'>ℹ️ 最小识别间隔: {$interval}ms</p>";
        }
        
    } else {
        echo '<p class="error">❌ 前端文件不存在</p>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🔧 Python环境测试</h2>';
    
    echo '<h3>3. Python环境检查</h3>';
    
    // 检查Python环境
    $pythonCommands = ['python3', 'python', 'py'];
    $pythonFound = false;
    
    foreach ($pythonCommands as $cmd) {
        $output = @shell_exec("$cmd --version 2>&1");
        if ($output && strpos($output, 'Python') !== false) {
            $pythonFound = true;
            echo "<p class='success'>✅ Python环境: " . trim($output) . "</p>";
            
            // 测试增强OCR脚本语法
            $scriptPath = 'ocr/enhanced_small_plate_ocr.py';
            if (file_exists($scriptPath)) {
                $syntaxOutput = @shell_exec("$cmd -m py_compile $scriptPath 2>&1");
                if (empty($syntaxOutput)) {
                    echo "<p class='success'>✅ 增强OCR脚本语法正确</p>";
                } else {
                    echo "<p class='error'>❌ 增强OCR脚本语法错误</p>";
                    echo "<div class='code'>" . htmlspecialchars($syntaxOutput) . "</div>";
                }
            }
            break;
        }
    }
    
    if (!$pythonFound) {
        echo "<p class='warning'>⚠️ Python环境不可用，将使用PHP内置OCR</p>";
    }
    
    // 检查Tesseract
    $tesseractOutput = @shell_exec('tesseract --version 2>&1');
    if ($tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false) {
        echo "<p class='success'>✅ Tesseract OCR引擎可用</p>";
    } else {
        echo "<p class='warning'>⚠️ Tesseract OCR引擎不可用</p>";
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🧪 实际识别测试</h2>';
    
    echo '<h3>4. 小尺寸车牌识别测试</h3>';
    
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
            
            // 执行识别
            echo "<p>执行增强OCR识别...</p>";
            $result = $ocr->recognizePlateFromData($base64Data);
            
            echo '<div class="test-result ' . ($result['success'] ? 'success' : 'error') . '">';
            echo '<h4>' . ($result['success'] ? '✅ 识别成功' : '❌ 识别失败') . '</h4>';
            
            if ($result['success']) {
                echo "<p><strong>识别结果:</strong> " . $result['plate_number'] . "</p>";
                echo "<p><strong>置信度:</strong> " . ($result['confidence'] ?? 'N/A') . "</p>";
                echo "<p><strong>使用方法:</strong> " . ($result['script_used'] ?? '未知') . "</p>";
                echo "<p><strong>处理时间:</strong> " . ($result['processing_time_ms'] ?? 'N/A') . "ms</p>";
                
                if (isset($result['best_result_details'])) {
                    echo "<p><strong>最佳结果详情:</strong></p>";
                    echo "<div class='code'>";
                    echo json_encode($result['best_result_details'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                    echo "</div>";
                }
                
                if (isset($result['all_results']) && count($result['all_results']) > 1) {
                    echo "<p><strong>所有识别尝试:</strong> " . count($result['all_results']) . " 次</p>";
                }
                
            } else {
                echo "<p><strong>错误信息:</strong> " . $result['message'] . "</p>";
            }
            
            echo '</div>';
            
        } else {
            echo "<p class='warning'>⚠️ 测试图像不存在: $testImage</p>";
            echo "<p>请确保测试图像文件存在</p>";
        }
        
    } catch (Exception $e) {
        echo '<div class="test-result error">';
        echo '<h4>❌ 识别测试异常</h4>';
        echo '<p>错误: ' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>📊 性能优化建议</h2>';
    
    echo '<div class="grid">';
    
    echo '<div class="card">';
    echo '<h4>🎯 远距离识别</h4>';
    echo '<p>使用4K摄像头 + 3x图像放大</p>';
    echo '<p>建议距离: 10-20米</p>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<h4>🚗 移动车辆</h4>';
    echo '<p>60fps高帧率 + 连续扫描</p>';
    echo '<p>建议速度: < 30km/h</p>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<h4>🔍 小尺寸车牌</h4>';
    echo '<p>多尺度检测 + 图像增强</p>';
    echo '<p>支持1/4画面大小</p>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<h4>⚡ 性能优化</h4>';
    echo '<p>智能防抖 + 置信度评估</p>';
    echo '<p>处理时间: < 3秒</p>';
    echo '</div>';
    
    echo '</div>';
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🚀 使用建议</h2>';
    
    echo '<h3>最佳使用场景:</h3>';
    echo '<div class="code">';
    echo "1. 远距离识别 (10-20米):\n";
    echo "   - 使用4K摄像头\n";
    echo "   - 车牌占据画面1/4以上\n";
    echo "   - 光线充足的环境\n\n";
    echo "2. 移动车辆识别:\n";
    echo "   - 开启全自动扫描\n";
    echo "   - 车辆速度 < 30km/h\n";
    echo "   - 保持相机稳定\n\n";
    echo "3. 小尺寸车牌:\n";
    echo "   - 系统自动放大处理\n";
    echo "   - 多区域智能检测\n";
    echo "   - 多种预处理技术";
    echo '</div>';
    
    echo '<h3>注意事项:</h3>';
    echo '<ul>';
    echo '<li>确保摄像头支持4K分辨率</li>';
    echo '<li>保持充足的光线条件</li>';
    echo '<li>避免剧烈抖动</li>';
    echo '<li>车牌文字清晰可见</li>';
    echo '<li>避免反光和遮挡</li>';
    echo '</ul>';
    
    echo '</div>';
    ?>
    
    <div class="section">
        <h2>🎯 测试操作</h2>
        
        <div class="grid">
            <div class="card success">
                <h4>✅ 进入系统测试</h4>
                <p>使用增强OCR系统进行实际测试</p>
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
                <p>重新运行测试</p>
                <a href="?refresh=1" class="btn btn-warning">重新测试</a>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>📞 技术支持</h2>
        <p>如果遇到问题，请检查：</p>
        <ul>
            <li>摄像头是否支持4K分辨率</li>
            <li>Python环境和Tesseract安装</li>
            <li>图像质量和光线条件</li>
            <li>车牌清晰度和角度</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="?refresh=1" class="btn">🔄 重新测试</a>
            <a href="index.php" class="btn btn-success">🏠 进入系统</a>
        </div>
    </div>
</body>
</html>
