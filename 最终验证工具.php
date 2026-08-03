<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCR系统最终验证工具</title>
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
            max-height: 200px;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>✅ OCR系统最终验证工具</h1>
        <p>全面验证OCR系统架构、功能完整性和服务器兼容性</p>
    </div>
    
    <?php
    // 验证结果统计
    $totalTests = 0;
    $passedTests = 0;
    $criticalFailures = [];
    $warnings = [];
    
    echo '<div class="section">';
    echo '<h2>🏗️ 系统架构验证</h2>';
    
    // 1. 检查核心文件结构
    echo '<h3>1. 核心文件结构</h3>';
    $totalTests++;
    
    $coreFiles = [
        'index.php' => '主入口文件',
        'controllers/RealTextScanController.php' => '扫描控制器',
        'services/SmartPythonOCR.php' => '智能OCR服务',
        'services/SimpleOCR.php' => 'PHP内置OCR',
        'services/LicensePlateAutoCorrection.php' => '自动修正服务',
        'models/CarOwner.php' => '车主数据模型',
        'views/real_text_scan/index.php' => '扫描界面',
        'config/database.php' => '数据库配置'
    ];
    
    $missingFiles = [];
    foreach ($coreFiles as $file => $desc) {
        if (file_exists($file)) {
            echo "<p class='success'>✅ $desc</p>";
            $passedTests++;
        } else {
            echo "<p class='error'>❌ $desc 缺失: $file</p>";
            $missingFiles[] = $file;
            $criticalFailures[] = "核心文件缺失: $file";
        }
    }
    
    if (empty($missingFiles)) {
        echo "<p class='success'>✅ 所有核心文件完整</p>";
    }
    
    // 2. 检查OCR脚本
    echo '<h3>2. OCR脚本验证</h3>';
    $totalTests++;
    
    $ocrScripts = [
        'ocr/web_ocr.py' => '主OCR脚本',
        'ocr/simple_ocr.py' => '备用OCR脚本',
        'ocr/minimal_ocr.py' => '最小化OCR脚本'
    ];
    
    $hasRealOCR = false;
    $hasHardcoded = false;
    
    foreach ($ocrScripts as $script => $desc) {
        if (file_exists($script)) {
            echo "<p class='success'>✅ $desc 存在</p>";
            $passedTests++;
            
            $content = file_get_contents($script);
            if (strpos($content, 'pytesseract.image_to_string') !== false) {
                $hasRealOCR = true;
                echo "<p class='info'>ℹ️ $script 包含真正的OCR识别</p>";
            }
            if (preg_match('/PPU5500|VS2277|ABC123/', $content)) {
                $hasHardcoded = true;
                echo "<p class='warning'>⚠️ $script 包含硬编码车牌</p>";
            }
        } else {
            echo "<p class='warning'>⚠️ $desc 缺失</p>";
            $warnings[] = "OCR脚本缺失: $script";
        }
    }
    
    if ($hasRealOCR && !$hasHardcoded) {
        echo "<p class='success'>✅ OCR脚本使用真正的文字识别</p>";
        $passedTests++;
    } elseif ($hasRealOCR && $hasHardcoded) {
        echo "<p class='warning'>⚠️ OCR脚本混合了真实识别和硬编码</p>";
        $warnings[] = "OCR脚本包含硬编码车牌";
    } else {
        echo "<p class='error'>❌ 未找到真正的OCR识别代码</p>";
        $criticalFailures[] = "缺少真正的OCR识别能力";
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🔧 服务器兼容性验证</h2>';
    
    // 3. PHP环境检查
    echo '<h3>3. PHP环境</h3>';
    $totalTests++;
    
    $phpVersion = PHP_VERSION;
    if (version_compare($phpVersion, '7.4.0', '>=')) {
        echo "<p class='success'>✅ PHP版本: $phpVersion</p>";
        $passedTests++;
    } else {
        echo "<p class='error'>❌ PHP版本过低: $phpVersion</p>";
        $criticalFailures[] = "PHP版本过低，需要7.4+";
    }
    
    // 检查必需函数
    $requiredFunctions = ['exec', 'shell_exec', 'proc_open', 'file_get_contents', 'file_put_contents'];
    $missingFunctions = [];
    
    foreach ($requiredFunctions as $func) {
        if (!function_exists($func)) {
            $missingFunctions[] = $func;
        }
    }
    
    if (empty($missingFunctions)) {
        echo "<p class='success'>✅ 所有必需的PHP函数可用</p>";
        $passedTests++;
    } else {
        echo "<p class='error'>❌ 缺失PHP函数: " . implode(', ', $missingFunctions) . "</p>";
        $criticalFailures[] = "服务器禁用必需函数";
    }
    
    // 4. Python环境检查
    echo '<h3>4. Python环境</h3>';
    $totalTests++;
    
    $pythonCommands = ['python3', 'python', 'py'];
    $pythonFound = false;
    $pythonVersion = '';
    
    foreach ($pythonCommands as $cmd) {
        $output = @shell_exec("$cmd --version 2>&1");
        if ($output && strpos($output, 'Python') !== false) {
            $pythonFound = true;
            $pythonVersion = trim($output);
            break;
        }
    }
    
    if ($pythonFound) {
        echo "<p class='success'>✅ Python环境: $pythonVersion</p>";
        $passedTests++;
        
        // 检查Python库
        $libraries = ['pytesseract', 'PIL'];
        $missingLibs = [];
        
        foreach ($libraries as $lib) {
            $output = @shell_exec("$cmd -c \"import $lib; print('OK')\" 2>&1");
            if (strpos($output, 'OK') === false) {
                $missingLibs[] = $lib;
            }
        }
        
        if (empty($missingLibs)) {
            echo "<p class='success'>✅ Python OCR库完整</p>";
            $passedTests++;
        } else {
            echo "<p class='warning'>⚠️ 缺失Python库: " . implode(', ', $missingLibs) . "</p>";
            $warnings[] = "Python库不完整";
        }
    } else {
        echo "<p class='warning'>⚠️ Python环境不可用</p>";
        $warnings[] = "Python环境不可用，将使用PHP内置OCR";
    }
    
    // 5. Tesseract检查
    echo '<h3>5. Tesseract OCR引擎</h3>';
    $totalTests++;
    
    $tesseractOutput = @shell_exec('tesseract --version 2>&1');
    if ($tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false) {
        echo "<p class='success'>✅ Tesseract OCR可用</p>";
        $passedTests++;
    } else {
        echo "<p class='warning'>⚠️ Tesseract OCR不可用</p>";
        $warnings[] = "Tesseract OCR不可用";
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🧪 功能完整性验证</h2>';
    
    // 6. 数据库连接测试
    echo '<h3>6. 数据库连接</h3>';
    $totalTests++;
    
    try {
        require_once 'config/database.php';
        $db = new Database();
        $conn = $db->getConnection();
        
        if ($conn) {
            echo "<p class='success'>✅ 数据库连接成功</p>";
            $passedTests++;
            
            // 测试查询
            $stmt = $conn->query("SELECT COUNT(*) as count FROM car_owners");
            if ($stmt) {
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                echo "<p class='info'>ℹ️ 车主数据: {$result['count']} 条记录</p>";
                $passedTests++;
            } else {
                echo "<p class='warning'>⚠️ 无法查询车主数据</p>";
                $warnings[] = "数据库查询失败";
            }
        } else {
            echo "<p class='error'>❌ 数据库连接失败</p>";
            $criticalFailures[] = "数据库连接失败";
        }
    } catch (Exception $e) {
        echo "<p class='error'>❌ 数据库错误: " . $e->getMessage() . "</p>";
        $criticalFailures[] = "数据库配置错误";
    }
    
    // 7. OCR服务测试
    echo '<h3>7. OCR服务测试</h3>';
    $totalTests++;
    
    try {
        require_once 'services/SmartPythonOCR.php';
        $ocr = new SmartPythonOCR();
        
        if ($ocr->isAvailable()) {
            echo "<p class='success'>✅ OCR服务可用</p>";
            $passedTests++;
            
            // 测试图像识别（使用测试图像）
            if (file_exists('test_ppu5500.jpg')) {
                $imageData = base64_encode(file_get_contents('test_ppu5500.jpg'));
                $base64Data = 'data:image/jpeg;base64,' . $imageData;
                
                $result = $ocr->recognizePlateFromData($base64Data);
                
                if ($result['success']) {
                    echo "<p class='success'>✅ OCR识别成功: " . $result['plate_number'] . "</p>";
                    echo "<p class='info'>ℹ️ 使用方法: " . ($result['script_used'] ?? '未知') . "</p>";
                    $passedTests++;
                } else {
                    echo "<p class='warning'>⚠️ OCR识别失败: " . $result['message'] . "</p>";
                    $warnings[] = "OCR识别功能异常";
                }
            } else {
                echo "<p class='info'>ℹ️ 跳过图像识别测试（无测试图像）</p>";
            }
        } else {
            echo "<p class='warning'>⚠️ OCR服务不可用</p>";
            $warnings[] = "OCR服务不可用";
        }
    } catch (Exception $e) {
        echo "<p class='error'>❌ OCR服务错误: " . $e->getMessage() . "</p>";
        $criticalFailures[] = "OCR服务初始化失败";
    }
    
    // 8. 自动修正服务测试
    echo '<h3>8. 自动修正服务</h3>';
    $totalTests++;
    
    try {
        require_once 'services/LicensePlateAutoCorrection.php';
        $correction = new LicensePlateAutoCorrection();
        
        echo "<p class='success'>✅ 自动修正服务可用</p>";
        $passedTests++;
    } catch (Exception $e) {
        echo "<p class='error'>❌ 自动修正服务错误: " . $e->getMessage() . "</p>";
        $criticalFailures[] = "自动修正服务不可用";
    }
    
    echo '</div>';
    
    // 计算总体结果
    $successRate = $totalTests > 0 ? round(($passedTests / $totalTests) * 100) : 0;
    
    echo '<div class="section">';
    echo '<h2>📊 验证结果汇总</h2>';
    
    echo '<div class="grid">';
    
    echo '<div class="card ' . (empty($criticalFailures) ? 'success' : 'error') . '">';
    echo '<h3>' . (empty($criticalFailures) ? '✅ 0' : '❌ ' . count($criticalFailures)) . '</h3>';
    echo '<p>严重问题</p>';
    echo '</div>';
    
    echo '<div class="card ' . (empty($warnings) ? 'success' : 'warning') . '">';
    echo '<h3>' . count($warnings) . '</h3>';
    echo '<p>警告项</p>';
    echo '</div>';
    
    echo '<div class="card success">';
    echo '<h3>' . $passedTests . '/' . $totalTests . '</h3>';
    echo '<p>通过测试</p>';
    echo '</div>';
    
    echo '<div class="card ' . ($successRate >= 80 ? 'success' : ($successRate >= 60 ? 'warning' : 'error')) . '">';
    echo '<h3>' . $successRate . '%</h3>';
    echo '<p>成功率</p>';
    echo '</div>';
    
    echo '</div>';
    
    // 显示问题详情
    if (!empty($criticalFailures)) {
        echo '<div class="test-result error">';
        echo '<h4>🚨 严重问题</h4>';
        echo '<ul>';
        foreach ($criticalFailures as $failure) {
            echo '<li>' . htmlspecialchars($failure) . '</li>';
        }
        echo '</ul>';
        echo '</div>';
    }
    
    if (!empty($warnings)) {
        echo '<div class="test-result warning">';
        echo '<h4>⚠️ 警告项</h4>';
        echo '<ul>';
        foreach ($warnings as $warning) {
            echo '<li>' . htmlspecialchars($warning) . '</li>';
        }
        echo '</ul>';
        echo '</div>';
    }
    
    // 系统状态评估
    if (empty($criticalFailures) && empty($warnings)) {
        echo '<div class="test-result success">';
        echo '<h4>🎉 系统状态：优秀</h4>';
        echo '<p>所有检查项都通过了，系统可以正常运行！</p>';
        echo '</div>';
    } elseif (empty($criticalFailures)) {
        echo '<div class="test-result warning">';
        echo '<h4>⚠️ 系统状态：良好</h4>';
        echo '<p>系统基本正常，但有一些警告项需要注意。</p>';
        echo '</div>';
    } else {
        echo '<div class="test-result error">';
        echo '<h4>❌ 系统状态：需要修复</h4>';
        echo '<p>系统存在严重问题，需要立即修复。</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    // 操作建议
    echo '<div class="section">';
    echo '<h2>🚀 下一步操作</h2>';
    
    echo '<div class="grid">';
    
    if (empty($criticalFailures)) {
        echo '<div class="card success">';
        echo '<h4>✅ 系统测试</h4>';
        echo '<p>系统基本正常，可以开始实际使用</p>';
        echo '<a href="index.php" class="btn btn-success">进入系统</a>';
        echo '</div>';
    } else {
        echo '<div class="card error">';
        echo '<h4>🔧 问题修复</h4>';
        echo '<p>需要先修复严重问题</p>';
        echo '<a href="OCR问题修复工具.php" class="btn btn-warning">修复问题</a>';
        echo '</div>';
    }
    
    echo '<div class="card">';
    echo '<h4>🧪 功能测试</h4>';
    echo '<p>测试OCR识别功能</p>';
    echo '<a href="test_ocr_fix.php" class="btn">功能测试</a>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<h4>📋 详细诊断</h4>';
    echo '<p>获取更详细的诊断信息</p>';
    echo '<a href="OCR系统完整性检查工具.php" class="btn">详细诊断</a>';
    echo '</div>';
    
    echo '</div>';
    echo '</div>';
    
    // 服务器部署建议
    echo '<div class="section">';
    echo '<h2>🌐 服务器部署建议</h2>';
    
    if ($pythonFound && empty($criticalFailures)) {
        echo '<div class="test-result success">';
        echo '<h4>✅ 服务器环境良好</h4>';
        echo '<p>当前环境适合部署到生产服务器。</p>';
        echo '</div>';
        
        echo '<h4>部署清单：</h4>';
        echo '<div class="code">';
        echo "1. 确保服务器PHP版本 >= 7.4\n";
        echo "2. 安装Python 3.7+环境\n";
        echo "3. 安装Python库: pip install pytesseract opencv-python Pillow\n";
        echo "4. 安装Tesseract OCR引擎\n";
        echo "5. 配置数据库连接参数\n";
        echo "6. 设置文件权限（temp_images目录可写）\n";
        echo "7. 测试OCR功能";
        echo '</div>';
    } else {
        echo '<div class="test-result warning">';
        echo '<h4>⚠️ 需要优化环境</h4>';
        echo '<p>建议在部署前优化服务器环境。</p>';
        echo '</div>';
        
        echo '<h4>优化建议：</h4>';
        if (!$pythonFound) {
            echo '<div class="code">';
            echo "# 安装Python环境\n";
            echo "# Ubuntu/Debian: sudo apt install python3 python3-pip\n";
            echo "# CentOS/RHEL: sudo yum install python3 python3-pip\n";
            echo "# 安装OCR库: pip3 install pytesseract opencv-python Pillow\n";
            echo "# 安装Tesseract: sudo apt install tesseract-ocr";
            echo '</div>';
        }
    }
    
    echo '</div>';
    ?>
    
    <div class="section">
        <h2>📞 技术支持</h2>
        <p>如果遇到问题，请检查：</p>
        <ul>
            <li>服务器错误日志</li>
            <li>文件权限设置</li>
            <li>Python和Tesseract安装</li>
            <li>数据库连接配置</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="?refresh=1" class="btn">🔄 重新验证</a>
            <a href="index.php" class="btn btn-success">🏠 返回首页</a>
        </div>
    </div>
</body>
</html>
