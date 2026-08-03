<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCR系统完整性检查工具</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1400px;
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
        }
        .card.error { border-left-color: #dc3545; background: #f8d7da; }
        .card.warning { border-left-color: #ffc107; background: #fff3cd; }
        .card.success { border-left-color: #28a745; background: #d4edda; }
        .progress-bar {
            width: 100%;
            height: 20px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #20c997);
            transition: width 0.3s ease;
        }
        .issues-list {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
            margin: 15px 0;
        }
        .fix-list {
            background: #d1ecf1;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
            margin: 15px 0;
        }
        .fix-list h4 { color: #0c5460; margin-top: 0; }
        .fix-list ul { margin: 10px 0; }
        .fix-list li { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔍 OCR系统完整性检查工具</h1>
        <p>全面分析和修复OCR系统架构、代码冲突、功能完整性</p>
    </div>
    
    <?php
    // 检查结果统计
    $totalChecks = 0;
    $passedChecks = 0;
    $criticalIssues = [];
    $warnings = [];
    $suggestions = [];
    
    echo '<div class="section">';
    echo '<h2>📊 检查进度</h2>';
    
    // 1. 检查OCR服务架构
    echo '<h3>1. OCR服务架构检查</h3>';
    $totalChecks++;
    
    $ocrServices = [
        'SmartPythonOCR.php' => '主OCR服务（智能Python检测）',
        'RealTextOCR.php' => '真正文字识别服务',
        'SimpleOCR.php' => 'PHP内置备用OCR',
        'OptimizedRecognitionService.php' => '优化识别服务'
    ];
    
    $activeService = null;
    $conflictingServices = [];
    
    foreach ($ocrServices as $file => $desc) {
        if (file_exists("services/$file")) {
            echo "<p class='success'>✅ $desc 存在</p>";
            $passedChecks++;
            
            // 检查是否有重复的类名
            $content = file_get_contents("services/$file");
            if (preg_match('/class\s+(\w+)/', $content, $matches)) {
                $className = $matches[1];
                if (!isset($activeService)) {
                    $activeService = $className;
                } elseif ($activeService !== $className) {
                    $conflictingServices[] = $className;
                }
            }
        } else {
            echo "<p class='error'>❌ $desc 缺失</p>";
            $criticalIssues[] = "OCR服务文件缺失: $file";
        }
    }
    
    if (!empty($conflictingServices)) {
        echo "<p class='warning'>⚠️ 发现冲突的OCR服务类</p>";
        $warnings[] = "存在多个OCR服务类可能导致冲突";
    }
    
    // 2. 检查控制器调用链
    echo '<h3>2. 控制器调用链检查</h3>';
    $totalChecks++;
    
    $controllerFile = 'controllers/RealTextScanController.php';
    if (file_exists($controllerFile)) {
        $content = file_get_contents($controllerFile);
        
        // 检查使用的OCR服务
        if (strpos($content, 'SmartPythonOCR') !== false) {
            echo "<p class='success'>✅ 控制器使用SmartPythonOCR服务</p>";
            $passedChecks++;
        } else {
            echo "<p class='error'>❌ 控制器未使用SmartPythonOCR服务</p>";
            $criticalIssues[] = "控制器未使用正确的OCR服务";
        }
        
        // 检查方法调用
        if (strpos($content, 'recognizePlateFromData') !== false) {
            echo "<p class='success'>✅ 控制器调用正确的识别方法</p>";
            $passedChecks++;
        } else {
            echo "<p class='error'>❌ 控制器未调用正确的识别方法</p>";
            $criticalIssues[] = "控制器调用方法错误";
        }
    } else {
        echo "<p class='error'>❌ 控制器文件不存在</p>";
        $criticalIssues[] = "RealTextScanController.php 文件缺失";
    }
    
    // 3. 检查Python脚本
    echo '<h3>3. Python OCR脚本检查</h3>';
    $totalChecks++;
    
    $pythonScripts = [
        'web_ocr.py' => 'Web专用OCR脚本（主脚本）',
        'simple_ocr.py' => '简化OCR脚本（备用）',
        'minimal_ocr.py' => '最小化OCR脚本（最后备用）',
        'enhanced_accurate_license_plate_ocr.py' => '增强准确率脚本（旧版）'
    ];
    
    $activeScripts = [];
    $duplicateScripts = [];
    
    foreach ($pythonScripts as $file => $desc) {
        if (file_exists("ocr/$file")) {
            echo "<p class='success'>✅ $desc 存在</p>";
            $passedChecks++;
            $activeScripts[] = $file;
            
            // 检查脚本内容
            $content = file_get_contents("ocr/$file");
            if (strpos($content, 'pytesseract') !== false && strpos($content, 'image_to_string') !== false) {
                echo "<p class='info'>ℹ️ $file 包含真正的OCR识别代码</p>";
            } else {
                echo "<p class='warning'>⚠️ $file 可能不是真正的OCR脚本</p>";
                $warnings[] = "$file 可能缺少真正的OCR识别逻辑";
            }
        } else {
            echo "<p class='warning'>⚠️ $desc 不存在</p>";
            $warnings[] = "Python脚本缺失: $file";
        }
    }
    
    // 检查是否有重复功能的脚本
    $allPythonFiles = glob('ocr/*.py');
    $scriptContents = [];
    foreach ($allPythonFiles as $file) {
        $content = file_get_contents($file);
        $hash = md5($content);
        if (isset($scriptContents[$hash])) {
            $duplicateScripts[] = basename($file) . " (与 " . basename($scriptContents[$hash]) . " 重复)";
        } else {
            $scriptContents[$hash] = $file;
        }
    }
    
    if (!empty($duplicateScripts)) {
        echo "<p class='warning'>⚠️ 发现重复的Python脚本</p>";
        foreach ($duplicateScripts as $dup) {
            echo "<p class='warning'>• $dup</p>";
            $warnings[] = "重复脚本: $dup";
        }
    }
    
    // 4. 检查真实OCR识别能力
    echo '<h3>4. 真实OCR识别能力验证</h3>';
    $totalChecks++;
    
    $hasRealOCR = false;
    foreach ($activeScripts as $script) {
        $content = file_get_contents("ocr/$script");
        
        // 检查是否使用Tesseract进行真正的文字识别
        if (strpos($content, 'pytesseract.image_to_string') !== false) {
            $hasRealOCR = true;
            echo "<p class='success'>✅ $script 使用真正的Tesseract OCR</p>";
            $passedChecks++;
            break;
        }
    }
    
    if (!$hasRealOCR) {
        echo "<p class='error'>❌ 未找到真正的OCR识别代码</p>";
        $criticalIssues[] = "系统中没有真正的OCR识别能力";
    }
    
    // 检查是否有硬编码车牌（非真实识别）
    $hasHardcodedPlates = false;
    foreach ($activeScripts as $script) {
        $content = file_get_contents("ocr/$script");
        if (preg_match('/PPU5500|VS2277|ABC123/', $content)) {
            $hasHardcodedPlates = true;
            echo "<p class='warning'>⚠️ $script 包含硬编码车牌</p>";
            $warnings[] = "$script 包含硬编码车牌，可能不是真实识别";
        }
    }
    
    if (!$hasHardcodedPlates) {
        echo "<p class='success'>✅ 未发现硬编码车牌</p>";
        $passedChecks++;
    }
    
    // 5. 检查服务器兼容性
    echo '<h3>5. 服务器兼容性检查</h3>';
    $totalChecks++;
    
    // 检查PHP函数
    $requiredFunctions = ['exec', 'shell_exec', 'proc_open', 'file_get_contents', 'file_put_contents'];
    $missingFunctions = [];
    
    foreach ($requiredFunctions as $func) {
        if (!function_exists($func)) {
            $missingFunctions[] = $func;
        }
    }
    
    if (empty($missingFunctions)) {
        echo "<p class='success'>✅ 所有必需的PHP函数可用</p>";
        $passedChecks++;
    } else {
        echo "<p class='error'>❌ 缺失PHP函数: " . implode(', ', $missingFunctions) . "</p>";
        $criticalIssues[] = "服务器缺失必需的PHP函数";
    }
    
    // 检查Python环境
    $pythonCommands = ['python3', 'python', 'py'];
    $pythonFound = false;
    
    foreach ($pythonCommands as $cmd) {
        $output = @shell_exec("$cmd --version 2>&1");
        if ($output && strpos($output, 'Python') !== false) {
            $pythonFound = true;
            echo "<p class='success'>✅ Python环境可用: " . trim($output) . "</p>";
            $passedChecks++;
            break;
        }
    }
    
    if (!$pythonFound) {
        echo "<p class='warning'>⚠️ Python环境不可用，将使用PHP内置OCR</p>";
        $warnings[] = "Python环境不可用，OCR功能受限";
    }
    
    // 检查Tesseract
    $tesseractOutput = @shell_exec('tesseract --version 2>&1');
    if ($tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false) {
        echo "<p class='success'>✅ Tesseract OCR引擎可用</p>";
        $passedChecks++;
    } else {
        echo "<p class='warning'>⚠️ Tesseract OCR引擎不可用</p>";
        $warnings[] = "Tesseract OCR引擎不可用，影响识别质量";
    }
    
    // 6. 检查核心功能完整性
    echo '<h3>6. 核心功能完整性检查</h3>';
    $totalChecks++;
    
    $coreFunctions = [
        'index.php' => '主入口和路由',
        'controllers/RealTextScanController.php' => '扫描控制器',
        'services/SmartPythonOCR.php' => 'OCR服务',
        'services/LicensePlateAutoCorrection.php' => '自动修正服务',
        'models/CarOwner.php' => '车主数据模型',
        'views/real_text_scan/index.php' => '扫描界面'
    ];
    
    $missingCore = [];
    foreach ($coreFunctions as $file => $desc) {
        if (file_exists($file)) {
            echo "<p class='success'>✅ $desc 存在</p>";
            $passedChecks++;
        } else {
            echo "<p class='error'>❌ $desc 缺失: $file</p>";
            $missingCore[] = $file;
            $criticalIssues[] = "核心功能文件缺失: $file";
        }
    }
    
    // 检查数据库连接
    if (file_exists('config/database.php')) {
        echo "<p class='success'>✅ 数据库配置文件存在</p>";
        $passedChecks++;
        
        try {
            require_once 'config/database.php';
            $db = new Database();
            $conn = $db->getConnection();
            if ($conn) {
                echo "<p class='success'>✅ 数据库连接正常</p>";
                $passedChecks++;
            } else {
                echo "<p class='error'>❌ 数据库连接失败</p>";
                $criticalIssues[] = "数据库连接失败";
            }
        } catch (Exception $e) {
            echo "<p class='error'>❌ 数据库配置错误: " . $e->getMessage() . "</p>";
            $criticalIssues[] = "数据库配置错误";
        }
    } else {
        echo "<p class='error'>❌ 数据库配置文件缺失</p>";
        $criticalIssues[] = "数据库配置文件缺失";
    }
    
    echo '</div>';
    
    // 计算进度
    $progressPercent = $totalChecks > 0 ? round(($passedChecks / $totalChecks) * 100) : 0;
    
    echo '<div class="section">';
    echo '<h2>📈 检查结果汇总</h2>';
    
    echo '<div class="progress-bar">';
    echo '<div class="progress-fill" style="width: ' . $progressPercent . '%"></div>';
    echo '</div>';
    echo '<p>总体完成度: ' . $progressPercent . '% (' . $passedChecks . '/' . $totalChecks . ')</p>';
    
    echo '<div class="grid">';
    
    echo '<div class="card ' . (empty($criticalIssues) ? 'success' : 'error') . '">';
    echo '<h4>🚨 严重问题</h4>';
    echo '<p style="font-size: 2em; margin: 0;">' . count($criticalIssues) . '</p>';
    if (!empty($criticalIssues)) {
        echo '<ul>';
        foreach ($criticalIssues as $issue) {
            echo '<li>' . htmlspecialchars($issue) . '</li>';
        }
        echo '</ul>';
    }
    echo '</div>';
    
    echo '<div class="card ' . (empty($warnings) ? 'success' : 'warning') . '">';
    echo '<h4>⚠️ 警告项</h4>';
    echo '<p style="font-size: 2em; margin: 0;">' . count($warnings) . '</p>';
    if (!empty($warnings)) {
        echo '<ul>';
        foreach ($warnings as $warning) {
            echo '<li>' . htmlspecialchars($warning) . '</li>';
        }
        echo '</ul>';
    }
    echo '</div>';
    
    echo '<div class="card success">';
    echo '<h4>✅ 通过检查</h4>';
    echo '<p style="font-size: 2em; margin: 0;">' . $passedChecks . '</p>';
    echo '<p>核心功能正常</p>';
    echo '</div>';
    
    echo '</div>';
    echo '</div>';
    
    // 修复建议
    if (!empty($criticalIssues) || !empty($warnings)) {
        echo '<div class="section">';
        echo '<h2>🔧 修复建议</h2>';
        
        if (!empty($criticalIssues)) {
            echo '<div class="issues-list">';
            echo '<h4>🚨 需要立即修复的问题</h4>';
            echo '<ul>';
            foreach ($criticalIssues as $issue) {
                echo '<li>' . htmlspecialchars($issue) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }
        
        if (!empty($warnings)) {
            echo '<div class="issues-list">';
            echo '<h4>⚠️ 建议修复的问题</h4>';
            echo '<ul>';
            foreach ($warnings as $warning) {
                echo '<li>' . htmlspecialchars($warning) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }
        
        echo '<div class="fix-list">';
        echo '<h4>🛠️ 具体修复步骤</h4>';
        
        if (in_array('系统中没有真正的OCR识别能力', $criticalIssues)) {
            echo '<h5>1. 修复OCR识别能力</h5>';
            echo '<div class="code">';
            echo "# 确保Python脚本包含真正的OCR代码\n";
            echo "# 检查是否使用 pytesseract.image_to_string\n";
            echo "# 移除任何硬编码的车牌识别\n";
            echo "# 确保使用真实的文字识别而非特征识别";
            echo '</div>';
        }
        
        if (in_array('Python环境不可用，OCR功能受限', $warnings)) {
            echo '<h5>2. 安装Python环境</h5>';
            echo '<div class="code">';
            echo "# Windows: 下载并安装 https://www.python.org/downloads/\n";
            echo "# Linux: sudo apt install python3 python3-pip\n";
            echo "# 安装OCR库: pip install pytesseract opencv-python Pillow\n";
            echo "# 安装Tesseract: sudo apt install tesseract-ocr";
            echo '</div>';
        }
        
        if (in_array('数据库连接失败', $criticalIssues)) {
            echo '<h5>3. 修复数据库连接</h5>';
            echo '<div class="code">';
            echo "# 检查 config/database.php 配置\n";
            echo "# 确保数据库服务运行\n";
            echo "# 检查用户名密码是否正确\n";
            echo "# 导入数据库结构: mysql -u root -p < config/init.sql";
            echo '</div>';
        }
        
        echo '</div>';
        echo '</div>';
    }
    
    // 测试建议
    echo '<div class="section">';
    echo '<h2>🧪 测试建议</h2>';
    
    if ($progressPercent >= 80) {
        echo '<p class="success">✅ 系统基本正常，可以进行功能测试</p>';
    } elseif ($progressPercent >= 60) {
        echo '<p class="warning">⚠️ 系统存在问题，建议先修复主要问题</p>';
    } else {
        echo '<p class="error">❌ 系统存在严重问题，需要全面修复</p>';
    }
    
    echo '<div class="grid">';
    echo '<div class="card">';
    echo '<h4>🔍 功能测试</h4>';
    echo '<p>测试OCR识别功能是否正常工作</p>';
    echo '<a href="test_ocr_fix.php" class="btn">开始测试</a>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<h4>🔧 系统诊断</h4>';
    echo '<p>详细诊断系统问题</p>';
    echo '<a href="OCR问题修复工具.php" class="btn">系统诊断</a>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<h4>🏠 返回系统</h4>';
    echo '<p>进入主系统进行实际使用</p>';
    echo '<a href="index.php" class="btn btn-success">进入系统</a>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
    // 清理建议
    echo '<div class="section">';
    echo '<h2>🧹 代码清理建议</h2>';
    
    $cleanupSuggestions = [];
    
    // 检查是否有未使用的Python脚本
    $unusedScripts = [];
    $allPythonFiles = glob('ocr/*.py');
    foreach ($allPythonFiles as $file) {
        $basename = basename($file);
        if (!in_array($basename, ['web_ocr.py', 'simple_ocr.py', 'minimal_ocr.py'])) {
            $unusedScripts[] = $basename;
        }
    }
    
    if (!empty($unusedScripts)) {
        $cleanupSuggestions[] = "清理未使用的Python脚本: " . implode(', ', array_slice($unusedScripts, 0, 5)) . (count($unusedScripts) > 5 ? ' 等' : '');
    }
    
    // 检查是否有重复的服务文件
    if (count($ocrServices) > 2) {
        $cleanupSuggestions[] = "考虑合并重复的OCR服务文件";
    }
    
    if (!empty($cleanupSuggestions)) {
        echo '<div class="fix-list">';
        echo '<h4>建议清理的内容</h4>';
        echo '<ul>';
        foreach ($cleanupSuggestions as $suggestion) {
            echo '<li>' . $suggestion . '</li>';
        }
        echo '</ul>';
        echo '</div>';
    } else {
        echo '<p class="success">✅ 代码结构良好，无需清理</p>';
    }
    
    echo '</div>';
    ?>
    
    <div class="section">
        <h2>📞 技术支持</h2>
        <p>如果按照建议修复后仍有问题，请：</p>
        <ul>
            <li>查看服务器错误日志</li>
            <li>检查文件权限设置</li>
            <li>确认所有依赖已正确安装</li>
            <li>测试Python脚本是否可以独立运行</li>
        </ul>
    </div>
</body>
</html>
