<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCR问题修复工具</title>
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
        .test-section {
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
        }
        .btn:hover { background: #0056b3; transform: translateY(-2px); }
        .btn-success { background: #28a745; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-danger { background: #dc3545; }
        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .status-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 2px solid #e9ecef;
        }
        .status-card.success { border-color: #28a745; background: #d4edda; }
        .status-card.error { border-color: #dc3545; background: #f8d7da; }
        .status-card.warning { border-color: #ffc107; background: #fff3cd; }
        .fix-steps {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #2196f3;
            margin: 20px 0;
        }
        .fix-steps h3 { color: #1976d2; margin-top: 0; }
        .fix-steps ol { margin: 15px 0; }
        .fix-steps li { margin: 8px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔧 OCR问题修复工具</h1>
        <p>智能诊断和修复车牌识别系统OCR问题</p>
    </div>
    
    <?php
    // 错误统计
    $totalIssues = 0;
    $criticalIssues = 0;
    $warnings = 0;
    $fixes = [];
    
    echo '<div class="test-section">';
    echo '<h2>🔍 环境诊断</h2>';
    
    // 1. PHP环境检查
    echo '<h3>1. PHP环境</h3>';
    $phpVersion = PHP_VERSION;
    if (version_compare($phpVersion, '7.4.0', '>=')) {
        echo "<p class='success'>✅ PHP版本: $phpVersion</p>";
    } else {
        echo "<p class='error'>❌ PHP版本过低: $phpVersion (需要7.4+)</p>";
        $criticalIssues++;
    }
    
    // 检查exec函数
    $execDisabled = in_array('exec', explode(',', ini_get('disable_functions')));
    if ($execDisabled) {
        echo "<p class='error'>❌ exec()函数被禁用</p>";
        $criticalIssues++;
        $fixes[] = "在php.ini中移除exec函数限制";
    } else {
        echo "<p class='success'>✅ exec()函数可用</p>";
    }
    
    $procOpenDisabled = in_array('proc_open', explode(',', ini_get('disable_functions')));
    if ($procOpenDisabled) {
        echo "<p class='error'>❌ proc_open()函数被禁用</p>";
        $criticalIssues++;
        $fixes[] = "在php.ini中移除proc_open函数限制";
    } else {
        echo "<p class='success'>✅ proc_open()函数可用</p>";
    }
    
    // 2. Python环境检查
    echo '<h3>2. Python环境</h3>';
    $pythonCommands = ['python3', 'python', 'py'];
    $pythonFound = false;
    $pythonCommand = '';
    $pythonVersion = '';
    
    foreach ($pythonCommands as $cmd) {
        $output = @shell_exec("$cmd --version 2>&1");
        if ($output && strpos($output, 'Python') !== false) {
            $pythonFound = true;
            $pythonCommand = $cmd;
            $pythonVersion = trim($output);
            break;
        }
    }
    
    if ($pythonFound) {
        echo "<p class='success'>✅ 找到Python: $pythonVersion</p>";
        
        // 检查Python库
        $libraries = ['pytesseract', 'PIL'];
        $missingLibs = [];
        
        foreach ($libraries as $lib) {
            $output = @shell_exec("$pythonCommand -c \"import $lib; print('OK')\" 2>&1");
            if (strpos($output, 'OK') !== false) {
                echo "<p class='success'>✅ $lib 库已安装</p>";
            } else {
                echo "<p class='error'>❌ $lib 库未安装</p>";
                $missingLibs[] = $lib;
                $criticalIssues++;
            }
        }
        
        if (!empty($missingLibs)) {
            $fixes[] = "安装Python库: pip install " . implode(' ', $missingLibs);
        }
        
    } else {
        echo "<p class='error'>❌ 未找到Python环境</p>";
        $criticalIssues++;
        $fixes[] = "安装Python 3.7+版本";
    }
    
    // 3. Tesseract OCR检查
    echo '<h3>3. Tesseract OCR</h3>';
    $tesseractOutput = @shell_exec('tesseract --version 2>&1');
    if ($tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false) {
        echo "<p class='success'>✅ Tesseract OCR已安装</p>";
        $tesseractLines = explode("\n", $tesseractOutput);
        echo "<p class='info'>ℹ️ " . $tesseractLines[0] . "</p>";
    } else {
        echo "<p class='error'>❌ Tesseract OCR未安装</p>";
        $criticalIssues++;
        $fixes[] = "安装Tesseract OCR引擎";
    }
    
    // 4. 文件检查
    echo '<h3>4. 文件检查</h3>';
    $requiredFiles = [
        'ocr/web_ocr.py' => '主OCR脚本',
        'ocr/simple_ocr.py' => '备用OCR脚本',
        'services/SmartPythonOCR.php' => 'OCR服务类',
        'test_python_debug.py' => 'Python诊断脚本'
    ];
    
    foreach ($requiredFiles as $file => $desc) {
        if (file_exists($file)) {
            echo "<p class='success'>✅ $desc 存在</p>";
        } else {
            echo "<p class='error'>❌ $desc 缺失: $file</p>";
            $warnings++;
        }
    }
    
    // 5. 目录权限检查
    echo '<h3>5. 目录权限</h3>';
    $directories = [
        'temp_images' => '临时图像目录',
        'ocr' => 'OCR脚本目录'
    ];
    
    foreach ($directories as $dir => $desc) {
        if (is_dir($dir)) {
            if (is_writable($dir)) {
                echo "<p class='success'>✅ $desc 可写</p>";
            } else {
                echo "<p class='error'>❌ $desc 不可写</p>";
                $warnings++;
                $fixes[] = "设置目录权限: chmod 755 $dir";
            }
        } else {
            echo "<p class='error'>❌ $desc 不存在</p>";
            $warnings++;
            $fixes[] = "创建目录: mkdir $dir";
        }
    }
    
    echo '</div>';
    
    // 6. 实际OCR测试
    echo '<div class="test-section">';
    echo '<h2>🧪 OCR功能测试</h2>';
    
    if ($pythonFound) {
        echo '<h3>Python脚本语法检查</h3>';
        
        // 检查主脚本
        if (file_exists('ocr/web_ocr.py')) {
            $syntaxOutput = @shell_exec("$pythonCommand -m py_compile ocr/web_ocr.py 2>&1");
            if (empty($syntaxOutput)) {
                echo "<p class='success'>✅ 主OCR脚本语法正确</p>";
            } else {
                echo "<p class='error'>❌ 主OCR脚本语法错误</p>";
                echo "<div class='code'>" . htmlspecialchars($syntaxOutput) . "</div>";
                $criticalIssues++;
            }
        }
        
        // 检查备用脚本
        if (file_exists('ocr/simple_ocr.py')) {
            $syntaxOutput = @shell_exec("$pythonCommand -m py_compile ocr/simple_ocr.py 2>&1");
            if (empty($syntaxOutput)) {
                echo "<p class='success'>✅ 备用OCR脚本语法正确</p>";
            } else {
                echo "<p class='error'>❌ 备用OCR脚本语法错误</p>";
                echo "<div class='code'>" . htmlspecialchars($syntaxOutput) . "</div>";
                $warnings++;
            }
        }
        
        // 测试Python诊断脚本
        if (file_exists('test_python_debug.py')) {
            echo '<h3>Python环境诊断</h3>';
            $output = @shell_exec("$pythonCommand test_python_debug.py 2>&1");
            echo "<div class='code'>" . htmlspecialchars($output) . "</div>";
            
            // 解析JSON结果
            $lines = explode("\n", $output);
            foreach ($lines as $line) {
                if (strpos($line, '{') !== false) {
                    $result = json_decode($line, true);
                    if ($result) {
                        echo "<h4>诊断结果:</h4>";
                        echo "<div class='code'>" . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</div>";
                        break;
                    }
                }
            }
        }
        
    } else {
        echo "<p class='error'>❌ 无法进行OCR测试，Python环境未安装</p>";
    }
    
    echo '</div>';
    
    // 统计结果
    $totalIssues = $criticalIssues + $warnings;
    
    // 显示状态汇总
    echo '<div class="test-section">';
    echo '<h2>📊 诊断结果汇总</h2>';
    
    echo '<div class="status-grid">';
    echo '<div class="status-card ' . ($criticalIssues == 0 ? 'success' : 'error') . '">';
    echo '<h3>' . $criticalIssues . '</h3>';
    echo '<p>严重问题</p>';
    echo '</div>';
    
    echo '<div class="status-card ' . ($warnings == 0 ? 'success' : 'warning') . '">';
    echo '<h3>' . $warnings . '</h3>';
    echo '<p>警告项</p>';
    echo '</div>';
    
    echo '<div class="status-card ' . ($totalIssues == 0 ? 'success' : 'warning') . '">';
    echo '<h3>' . $totalIssues . '</h3>';
    echo '<p>总问题数</p>';
    echo '</div>';
    
    echo '<div class="status-card ' . ($criticalIssues == 0 ? 'success' : 'error') . '">';
    echo '<h3>' . ($criticalIssues == 0 ? '正常' : '需修复') . '</h3>';
    echo '<p>系统状态</p>';
    echo '</div>';
    echo '</div>';
    
    if ($totalIssues == 0) {
        echo '<div class="fix-steps">';
        echo '<h3>🎉 恭喜！系统状态良好</h3>';
        echo '<p>所有检查项都通过了，OCR功能应该可以正常工作。</p>';
        echo '<p>如果仍有问题，请检查具体的错误日志。</p>';
        echo '</div>';
    } else {
        echo '<div class="fix-steps">';
        echo '<h3>🔧 修复建议</h3>';
        
        if ($criticalIssues > 0) {
            echo '<h4>⚠️ 严重问题 (必须修复):</h4>';
            echo '<ol>';
            foreach ($fixes as $fix) {
                if (strpos($fix, '安装') !== false || strpos($fix, '禁用') !== false) {
                    echo "<li>$fix</li>";
                }
            }
            echo '</ol>';
        }
        
        if ($warnings > 0) {
            echo '<h4>⚠️ 警告项 (建议修复):</h4>';
            echo '<ol>';
            foreach ($fixes as $fix) {
                if (strpos($fix, '权限') !== false || strpos($fix, '创建') !== false) {
                    echo "<li>$fix</li>";
                }
            }
            echo '</ol>';
        }
        
        echo '</div>';
        
        echo '<div class="fix-steps">';
        echo '<h3>📋 详细修复步骤</h3>';
        
        if ($criticalIssues > 0) {
            echo '<h4>1. 安装Python环境</h4>';
            echo '<div class="code">';
            echo "Windows:\n";
            echo "1. 下载Python: https://www.python.org/downloads/\n";
            echo "2. 安装时勾选 'Add Python to PATH'\n";
            echo "3. 验证: python --version\n\n";
            echo "Linux:\n";
            echo "sudo apt update\n";
            echo "sudo apt install python3 python3-pip\n\n";
            echo "验证: python3 --version";
            echo '</div>';
            
            echo '<h4>2. 安装Python库</h4>';
            echo '<div class="code">';
            echo "pip install pytesseract opencv-python Pillow\n";
            echo "# 或\n";
            echo "pip3 install pytesseract opencv-python Pillow";
            echo '</div>';
            
            echo '<h4>3. 安装Tesseract OCR</h4>';
            echo '<div class="code">';
            echo "Windows:\n";
            echo "下载并安装: https://github.com/UB-Mannheim/tesseract/wiki\n";
            echo "默认安装路径: C:\\Program Files\\Tesseract-OCR\\\n\n";
            echo "Linux:\n";
            echo "sudo apt install tesseract-ocr tesseract-ocr-eng\n\n";
            echo "macOS:\n";
            echo "brew install tesseract";
            echo '</div>';
            
            echo '<h4>4. 修复PHP函数限制</h4>';
            echo '<div class="code">';
            echo "编辑 php.ini 文件:\n";
            echo "1. 找到 disable_functions 行\n";
            echo "2. 移除 exec 和 proc_open\n";
            echo "3. 重启Web服务器";
            echo '</div>';
        }
        
        echo '</div>';
    }
    
    echo '</div>';
    
    // 快速操作按钮
    echo '<div class="test-section">';
    echo '<h2>🚀 快速操作</h2>';
    
    echo '<div style="text-align: center;">';
    
    if ($totalIssues == 0) {
        echo '<a href="index.php" class="btn btn-success">✅ 进入系统</a>';
        echo '<a href="test_python_ocr.php" class="btn">🧪 详细测试</a>';
    } else {
        echo '<a href="test_python_ocr.php" class="btn btn-warning">🔍 详细测试</a>';
        echo '<a href="系统诊断工具.php" class="btn">🔧 系统诊断</a>';
    }
    
    echo '<a href="index.php" class="btn">🏠 返回首页</a>';
    echo '<a href="?refresh=1" class="btn btn-danger">🔄 重新检查</a>';
    
    echo '</div>';
    echo '</div>';
    ?>
    
    <div class="test-section">
        <h2>📞 获取帮助</h2>
        <p>如果按照上述步骤修复后仍有问题，请：</p>
        <ul>
            <li>查看服务器错误日志</li>
            <li>检查Python和Tesseract的安装路径</li>
            <li>确认所有依赖库已正确安装</li>
            <li>测试Python脚本是否可以独立运行</li>
        </ul>
        
        <h3>常用测试命令</h3>
        <div class="code">
# 测试Python
python --version

# 测试Tesseract
tesseract --version

# 测试Python库
python -c "import pytesseract; print('OK')"
python -c "import PIL; print('OK')"

# 测试OCR脚本
python ocr/simple_ocr.py test_image.jpg
        </div>
    </div>
</body>
</html>
