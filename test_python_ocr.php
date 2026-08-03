<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Python OCR 环境测试</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .test-section { background: #f8f9fa; padding: 20px; margin: 10px 0; border-radius: 8px; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .code { background: #f1f3f4; padding: 10px; border-radius: 4px; font-family: monospace; white-space: pre-wrap; }
        .btn { padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; display: inline-block; margin: 5px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>🐍 Python OCR 环境测试</h1>
    
    <?php
    echo '<div class="test-section">';
    echo '<h2>1. Python环境检测</h2>';
    
    // 检测Python命令
    $pythonCommands = ['python3', 'python', 'py'];
    $pythonFound = false;
    $pythonCommand = '';
    
    foreach ($pythonCommands as $cmd) {
        $output = shell_exec("$cmd --version 2>&1");
        if ($output && strpos($output, 'Python') !== false) {
            $pythonFound = true;
            $pythonCommand = $cmd;
            echo "<p class='success'>✅ 找到Python: $cmd - " . trim($output) . "</p>";
            break;
        }
    }
    
    if (!$pythonFound) {
        echo "<p class='error'>❌ 未找到Python环境</p>";
        echo "<p>请安装Python 3.7+版本</p>";
    }
    echo '</div>';
    
    if ($pythonFound) {
        echo '<div class="test-section">';
        echo '<h2>2. Python库检测</h2>';
        
        // 测试Python库
        $libraries = ['pytesseract', 'PIL'];
        $allLibsOk = true;
        
        foreach ($libraries as $lib) {
            $output = shell_exec("$pythonCommand -c \"import $lib; print('OK')\" 2>&1");
            if (strpos($output, 'OK') !== false) {
                echo "<p class='success'>✅ $lib 库已安装</p>";
            } else {
                echo "<p class='error'>❌ $lib 库未安装</p>";
                echo "<div class='code'>$output</div>";
                $allLibsOk = false;
            }
        }
        echo '</div>';
        
        echo '<div class="test-section">';
        echo '<h2>3. Tesseract OCR检测</h2>';
        
        // 测试Tesseract
        $tesseractOutput = shell_exec('tesseract --version 2>&1');
        if ($tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false) {
            echo "<p class='success'>✅ Tesseract OCR已安装</p>";
            echo "<div class='code'>" . htmlspecialchars($tesseractOutput) . "</div>";
        } else {
            echo "<p class='error'>❌ Tesseract OCR未安装</p>";
            echo "<div class='code'>" . htmlspecialchars($tesseractOutput) . "</div>";
        }
        echo '</div>';
        
        echo '<div class="test-section">';
        echo '<h2>4. Python环境诊断脚本</h2>';
        
        // 运行Python诊断脚本
        if (file_exists('test_python_debug.py')) {
            echo "<p>运行Python诊断脚本...</p>";
            $output = shell_exec("$pythonCommand test_python_debug.py 2>&1");
            echo "<div class='code'>" . htmlspecialchars($output) . "</div>";
        } else {
            echo "<p class='warning'>⚠️ Python诊断脚本不存在</p>";
        }
        echo '</div>';
        
        echo '<div class="test-section">';
        echo '<h2>5. OCR脚本测试</h2>';
        
        // 测试OCR脚本
        if (file_exists('ocr/web_ocr.py')) {
            echo "<p>测试OCR脚本语法...</p>";
            
            // 语法检查
            $syntaxOutput = shell_exec("$pythonCommand -m py_compile ocr/web_ocr.py 2>&1");
            if (empty($syntaxOutput)) {
                echo "<p class='success'>✅ OCR脚本语法正确</p>";
                
                // 尝试运行脚本（无参数）
                $helpOutput = shell_exec("$pythonCommand ocr/web_ocr.py 2>&1");
                echo "<p>脚本帮助信息:</p>";
                echo "<div class='code'>" . htmlspecialchars($helpOutput) . "</div>";
                
            } else {
                echo "<p class='error'>❌ OCR脚本语法错误</p>";
                echo "<div class='code'>" . htmlspecialchars($syntaxOutput) . "</div>";
            }
        } else {
            echo "<p class='error'>❌ OCR脚本文件不存在</p>";
        }
        echo '</div>';
        
        echo '<div class="test-section">';
        echo '<h2>6. 实际图像识别测试</h2>';
        
        // 使用测试图像
        $testImages = ['test_ppu5500.jpg', 'test_ppu5500.png'];
        $testImage = null;
        
        foreach ($testImages as $img) {
            if (file_exists($img)) {
                $testImage = $img;
                break;
            }
        }
        
        if ($testImage) {
            echo "<p>使用测试图像: $testImage</p>";
            echo "<p>执行OCR识别...</p>";
            
            $command = escapeshellarg($pythonCommand) . " ocr/web_ocr.py " . escapeshellarg($testImage) . " 2>&1";
            echo "<p>执行命令: $command</p>";
            
            $ocrOutput = shell_exec($command);
            echo "<div class='code'>" . htmlspecialchars($ocrOutput) . "</div>";
            
            // 解析JSON结果
            $lines = explode("\n", $ocrOutput);
            $jsonLine = '';
            foreach ($lines as $line) {
                if (strpos($line, '{') !== false) {
                    $jsonLine = $line;
                    break;
                }
            }
            
            if ($jsonLine) {
                $result = json_decode($jsonLine, true);
                if ($result) {
                    echo "<h3>识别结果:</h3>";
                    echo "<div class='code'>" . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</div>";
                    
                    if ($result['success']) {
                        echo "<p class='success'>✅ OCR识别成功: " . $result['plate_number'] . "</p>";
                    } else {
                        echo "<p class='error'>❌ OCR识别失败: " . $result['message'] . "</p>";
                    }
                }
            }
            
        } else {
            echo "<p class='warning'>⚠️ 未找到测试图像文件</p>";
            echo "<p>请确保存在以下文件之一:</p>";
            echo "<ul>";
            foreach ($testImages as $img) {
                echo "<li>$img</li>";
            }
            echo "</ul>";
        }
        echo '</div>';
    }
    
    echo '<div class="test-section">';
    echo '<h2>7. 修复建议</h2>';
    
    if (!$pythonFound) {
        echo "<h3>安装Python:</h3>";
        echo "<div class='code'>";
        echo "Windows: 下载并安装 https://www.python.org/downloads/\n";
        echo "Linux: sudo apt install python3 python3-pip\n";
        echo "macOS: brew install python3";
        echo "</div>";
    }
    
    echo "<h3>安装Python库:</h3>";
    echo "<div class='code'>";
    echo "pip install pytesseract opencv-python Pillow\n";
    echo "# 或者\n";
    echo "pip3 install pytesseract opencv-python Pillow";
    echo "</div>";
    
    echo "<h3>安装Tesseract OCR:</h3>";
    echo "<div class='code'>";
    echo "Windows: 下载并安装 https://github.com/UB-Mannheim/tesseract/wiki\n";
    echo "Linux: sudo apt install tesseract-ocr\n";
    echo "macOS: brew install tesseract";
    echo "</div>";
    
    echo '</div>';
    ?>
    
    <div style="text-align: center; margin: 30px 0;">
        <a href="index.php" class="btn">返回系统</a>
        <a href="系统诊断工具.php" class="btn">系统诊断</a>
        <a href="快速测试.php" class="btn">快速测试</a>
    </div>
</body>
</html>
