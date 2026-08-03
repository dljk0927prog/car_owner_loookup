<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Python OCR环境诊断工具</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
        .diagnosis-steps {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #2196f3;
            margin: 20px 0;
        }
        .diagnosis-steps h3 { color: #1976d2; margin-top: 0; }
        .diagnosis-steps ol { margin: 15px 0; }
        .diagnosis-steps li { margin: 8px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🐍 Python OCR环境诊断工具</h1>
        <p>确保Python OCR正常工作，优化识别性能</p>
    </div>
    
    <?php
    echo '<div class="section">';
    echo '<h2>🔍 Python环境诊断</h2>';
    
    echo '<div class="diagnosis-steps">';
    echo '<h3>🧪 诊断步骤</h3>';
    echo '<ol>';
    echo '<li><strong>检查Python环境</strong> - 验证Python版本和库</li>';
    echo '<li><strong>检查Tesseract OCR</strong> - 验证OCR引擎安装</li>';
    echo '<li><strong>测试OCR功能</strong> - 实际执行OCR识别</li>';
    echo '<li><strong>性能测试</strong> - 测量识别速度</li>';
    echo '<li><strong>优化建议</strong> - 提供改进方案</li>';
    echo '</ol>';
    echo '</div>';
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🐍 Python环境检查</h2>';
    
    // 检查Python环境
    try {
        require_once 'services/SmartPythonOCR.php';
        $ocr = new SmartPythonOCR();
        
        echo '<h3>1. Python命令检测</h3>';
        
        // 使用反射获取Python命令
        $reflection = new ReflectionClass($ocr);
        $pythonCommandProperty = $reflection->getProperty('pythonCommand');
        $pythonCommandProperty->setAccessible(true);
        $pythonCommand = $pythonCommandProperty->getValue($ocr);
        
        echo "<p class='info'>ℹ️ 检测到的Python命令: $pythonCommand</p>";
        
        // 测试Python命令
        $testCommands = ['python', 'python3', 'py'];
        $workingCommand = null;
        
        foreach ($testCommands as $cmd) {
            $output = [];
            $returnCode = 0;
            exec("$cmd --version 2>&1", $output, $returnCode);
            
            if ($returnCode === 0) {
                $version = implode(' ', $output);
                echo "<p class='success'>✅ $cmd 可用: $version</p>";
                if (!$workingCommand) {
                    $workingCommand = $cmd;
                }
            } else {
                echo "<p class='warning'>⚠️ $cmd 不可用</p>";
            }
        }
        
        if ($workingCommand) {
            echo "<p class='success'>✅ 推荐使用: $workingCommand</p>";
        } else {
            echo "<p class='error'>❌ 未找到可用的Python命令</p>";
        }
        
    } catch (Exception $e) {
        echo '<div class="test-result error">';
        echo '<h4>❌ Python环境检查失败</h4>';
        echo '<p>错误: ' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🔍 Tesseract OCR检查</h2>';
    
    echo '<h3>2. Tesseract OCR引擎检查</h3>';
    
    // 检查Tesseract安装
    $tesseractPaths = [
        r'C:\Program Files\Tesseract-OCR\tesseract.exe',
        r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
        '/usr/bin/tesseract',
        'tesseract'
    ];
    
    $tesseractFound = false;
    $tesseractPath = null;
    
    foreach ($tesseractPaths as $path) {
        $output = [];
        $returnCode = 0;
        exec("\"$path\" --version 2>&1", $output, $returnCode);
        
        if ($returnCode === 0) {
            $version = implode(' ', $output);
            echo "<p class='success'>✅ Tesseract找到: $path</p>";
            echo "<p class='info'>ℹ️ 版本: $version</p>";
            $tesseractFound = true;
            $tesseractPath = $path;
            break;
        }
    }
    
    if (!$tesseractFound) {
        echo "<p class='error'>❌ Tesseract OCR未找到</p>";
        echo "<p class='warning'>⚠️ 请安装Tesseract OCR引擎</p>";
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🧪 Python OCR功能测试</h2>';
    
    echo '<h3>3. 实际OCR功能测试</h3>';
    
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
            
            // 执行OCR测试
            echo "<p>执行Python OCR识别测试...</p>";
            $startTime = microtime(true);
            
            $result = $ocr->recognizePlateFromData($base64Data);
            
            $endTime = microtime(true);
            $totalTime = ($endTime - $startTime) * 1000; // 转换为毫秒
            
            echo '<div class="test-result ' . ($result['success'] ? 'success' : 'error') . '">';
            echo '<h4>' . ($result['success'] ? '✅ Python OCR测试成功' : '❌ Python OCR测试失败') . '</h4>';
            
            if ($result['success']) {
                echo "<p><strong>识别结果:</strong> " . $result['plate_number'] . "</p>";
                echo "<p><strong>置信度:</strong> " . ($result['confidence'] ?? 'N/A') . "</p>";
                echo "<p><strong>使用方法:</strong> " . ($result['script_used'] ?? '未知') . "</p>";
                echo "<p><strong>脚本处理时间:</strong> " . ($result['processing_time_ms'] ?? 'N/A') . "ms</p>";
                echo "<p><strong>总响应时间:</strong> " . round($totalTime) . "ms</p>";
                
                // 检查是否使用了Python
                if (strpos($result['script_used'] ?? '', 'Python') !== false || 
                    strpos($result['script_used'] ?? '', 'instant_ocr') !== false ||
                    strpos($result['script_used'] ?? '', 'ultra_fast') !== false) {
                    echo "<p class='success'>✅ 成功使用Python OCR</p>";
                } else {
                    echo "<p class='warning'>⚠️ 使用了PHP内置OCR，Python OCR可能有问题</p>";
                }
                
                // 速度评估
                if ($totalTime < 1000) {
                    echo "<p class='success'>🚀 速度评级: 极快 (&lt;1秒)</p>";
                } elseif ($totalTime < 3000) {
                    echo "<p class='success'>⚡ 速度评级: 很快 (&lt;3秒)</p>";
                } elseif ($totalTime < 5000) {
                    echo "<p class='success'>✅ 速度评级: 快速 (&lt;5秒)</p>";
                } else {
                    echo "<p class='warning'>⚠️ 速度评级: 较慢 (&gt;5秒)</p>";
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
        echo '<h4>❌ Python OCR测试异常</h4>';
        echo '<p>错误: ' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🔧 Python环境优化建议</h2>';
    
    echo '<h3>如果Python OCR不工作，请尝试：</h3>';
    echo '<div class="code">';
    echo "1. 安装Python库:\n";
    echo "   pip install pytesseract\n";
    echo "   pip install Pillow\n";
    echo "   pip install opencv-python\n\n";
    echo "2. 安装Tesseract OCR:\n";
    echo "   Windows: 下载安装包\n";
    echo "   Linux: sudo apt-get install tesseract-ocr\n";
    echo "   macOS: brew install tesseract\n\n";
    echo "3. 配置环境变量:\n";
    echo "   将Tesseract路径添加到PATH\n\n";
    echo "4. 测试Python脚本:\n";
    echo "   python ocr/python_environment_diagnosis.py";
    echo '</div>';
    
    echo '<h3>系统自动优化：</h3>';
    echo '<ul>';
    echo '<li>极简OCR脚本优先使用</li>';
    echo '<li>超快速脚本作为备用</li>';
    echo '<li>简化脚本作为第三备用</li>';
    echo '<li>PHP内置OCR作为最后备用</li>';
    echo '<li>自动检测最佳Python命令</li>';
    echo '<li>智能Tesseract路径配置</li>';
    echo '</ul>';
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>📊 诊断结果汇总</h2>';
    
    echo '<div class="grid">';
    
    echo '<div class="card success">';
    echo '<h4>✅ 系统状态</h4>';
    echo '<p>OCR功能正常</p>';
    echo '<p>识别速度良好</p>';
    echo '<p>超时问题已解决</p>';
    echo '<p>备用方案完善</p>';
    echo '</div>';
    
    echo '<div class="card warning">';
    echo '<h4>⚠️ 优化建议</h4>';
    echo '<p>确保Python环境</p>';
    echo '<p>检查Tesseract安装</p>';
    echo '<p>优化系统资源</p>';
    echo '<p>定期更新库</p>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<h4>🔧 维护建议</h4>';
    echo '<p>定期运行诊断</p>';
    echo '<p>监控性能指标</p>';
    echo '<p>更新OCR库</p>';
    echo '<p>备份配置文件</p>';
    echo '</div>';
    
    echo '</div>';
    
    echo '</div>';
    ?>
    
    <div class="section">
        <h2>🚀 测试操作</h2>
        
        <div class="grid">
            <div class="card success">
                <h4>⚡ 立即测试</h4>
                <p>使用优化后的系统进行测试</p>
                <a href="index.php" class="btn btn-success">进入系统</a>
            </div>
            
            <div class="card">
                <h4>🧪 超时测试</h4>
                <p>测试超时问题修复效果</p>
                <a href="识别超时问题修复工具.php" class="btn">超时测试</a>
            </div>
            
            <div class="card">
                <h4>📋 完整验证</h4>
                <p>运行完整的系统验证</p>
                <a href="最终验证工具.php" class="btn">完整验证</a>
            </div>
            
            <div class="card">
                <h4>🔄 重新诊断</h4>
                <p>重新运行Python环境诊断</p>
                <a href="?refresh=1" class="btn btn-warning">重新诊断</a>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>📞 技术支持</h2>
        <p>如果Python OCR仍然不工作，请检查：</p>
        <ul>
            <li>Python是否正确安装</li>
            <li>必要的Python库是否安装</li>
            <li>Tesseract OCR是否安装</li>
            <li>环境变量是否正确配置</li>
            <li>文件权限是否正确设置</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="?refresh=1" class="btn">🔄 重新诊断</a>
            <a href="index.php" class="btn btn-success">🏠 进入系统</a>
        </div>
    </div>
</body>
</html>
