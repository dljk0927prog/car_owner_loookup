<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCR修复测试</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .test-section { background: #f8f9fa; padding: 20px; margin: 10px 0; border-radius: 8px; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .code { background: #f1f3f4; padding: 10px; border-radius: 4px; font-family: monospace; white-space: pre-wrap; }
        .btn { padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; display: inline-block; margin: 5px; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
    </style>
</head>
<body>
    <h1>🔧 OCR修复测试</h1>
    
    <?php
    echo '<div class="test-section">';
    echo '<h2>测试OCR服务</h2>';
    
    // 测试SmartPythonOCR服务
    try {
        require_once 'services/SmartPythonOCR.php';
        $ocr = new SmartPythonOCR();
        
        echo '<h3>1. 服务初始化</h3>';
        echo "<p class='success'>✅ SmartPythonOCR服务创建成功</p>";
        
        echo '<h3>2. 测试图像识别</h3>';
        
        // 使用测试图像
        $testImage = 'test_ppu5500.jpg';
        if (file_exists($testImage)) {
            echo "<p>使用测试图像: $testImage</p>";
            
            // 读取图像并转换为base64
            $imageData = base64_encode(file_get_contents($testImage));
            $base64Data = 'data:image/jpeg;base64,' . $imageData;
            
            echo "<p>图像数据大小: " . strlen($imageData) . " bytes</p>";
            
            // 执行识别
            $result = $ocr->recognizePlateFromData($base64Data);
            
            echo "<h4>识别结果:</h4>";
            echo "<div class='code'>" . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</div>";
            
            if ($result['success']) {
                echo "<p class='success'>✅ OCR识别成功!</p>";
                echo "<p class='success'>识别结果: " . $result['plate_number'] . "</p>";
                echo "<p class='success'>使用方法: " . ($result['script_used'] ?? '未知') . "</p>";
                echo "<p class='success'>置信度: " . ($result['confidence'] ?? 'N/A') . "</p>";
            } else {
                echo "<p class='error'>❌ OCR识别失败</p>";
                echo "<p class='error'>错误信息: " . $result['message'] . "</p>";
                
                if (isset($result['script_used'])) {
                    echo "<p class='warning'>⚠️ 使用的脚本: " . $result['script_used'] . "</p>";
                }
            }
            
        } else {
            echo "<p class='warning'>⚠️ 测试图像不存在: $testImage</p>";
            echo "<p>请确保测试图像文件存在</p>";
        }
        
    } catch (Exception $e) {
        echo "<p class='error'>❌ 测试失败: " . $e->getMessage() . "</p>";
    }
    
    echo '</div>';
    
    echo '<div class="test-section">';
    echo '<h2>Python环境快速检查</h2>';
    
    // 检查Python
    $pythonCommands = ['python3', 'python', 'py'];
    $pythonFound = false;
    
    foreach ($pythonCommands as $cmd) {
        $output = @shell_exec("$cmd --version 2>&1");
        if ($output && strpos($output, 'Python') !== false) {
            $pythonFound = true;
            echo "<p class='success'>✅ 找到Python: $cmd - " . trim($output) . "</p>";
            
            // 测试Python库
            $libraries = ['pytesseract', 'PIL'];
            foreach ($libraries as $lib) {
                $libOutput = @shell_exec("$cmd -c \"import $lib; print('OK')\" 2>&1");
                if (strpos($libOutput, 'OK') !== false) {
                    echo "<p class='success'>✅ $lib 库可用</p>";
                } else {
                    echo "<p class='error'>❌ $lib 库不可用</p>";
                }
            }
            break;
        }
    }
    
    if (!$pythonFound) {
        echo "<p class='error'>❌ 未找到Python环境</p>";
    }
    
    // 检查Tesseract
    $tesseractOutput = @shell_exec('tesseract --version 2>&1');
    if ($tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false) {
        echo "<p class='success'>✅ Tesseract OCR可用</p>";
    } else {
        echo "<p class='error'>❌ Tesseract OCR不可用</p>";
    }
    
    echo '</div>';
    
    echo '<div class="test-section">';
    echo '<h2>脚本文件检查</h2>';
    
    $scripts = [
        'ocr/web_ocr.py' => '主OCR脚本',
        'ocr/simple_ocr.py' => '备用OCR脚本', 
        'ocr/minimal_ocr.py' => '最小化OCR脚本',
        'services/SimpleOCR.php' => 'PHP内置OCR'
    ];
    
    foreach ($scripts as $file => $desc) {
        if (file_exists($file)) {
            echo "<p class='success'>✅ $desc 存在</p>";
        } else {
            echo "<p class='error'>❌ $desc 缺失: $file</p>";
        }
    }
    
    echo '</div>';
    
    echo '<div class="test-section">';
    echo '<h2>下一步操作</h2>';
    
    if ($pythonFound) {
        echo '<p>Python环境可用，系统应该能正常工作。</p>';
        echo '<a href="index.php" class="btn btn-success">✅ 进入系统测试</a>';
    } else {
        echo '<p>Python环境不可用，但系统会使用PHP内置OCR作为备用方案。</p>';
        echo '<p>建议安装Python以获得更好的识别效果。</p>';
    }
    
    echo '<a href="OCR问题修复工具.php" class="btn">🔧 完整诊断</a>';
    echo '<a href="test_python_ocr.php" class="btn">🧪 详细测试</a>';
    
    echo '</div>';
    ?>
</body>
</html>
