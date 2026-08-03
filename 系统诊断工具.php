<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>系统诊断工具</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
            font-size: 32px;
        }
        
        .section {
            margin: 30px 0;
            padding: 20px;
            border-radius: 10px;
            background: #f8f9fa;
        }
        
        .section h2 {
            color: #495057;
            margin-bottom: 20px;
            font-size: 24px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        
        .check-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            margin: 10px 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .check-label {
            font-weight: 600;
            color: #495057;
            flex: 1;
        }
        
        .check-value {
            font-family: 'Courier New', monospace;
            color: #6c757d;
            margin: 0 20px;
            flex: 2;
        }
        
        .check-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            min-width: 80px;
            text-align: center;
        }
        
        .status-success {
            background: #d4edda;
            color: #155724;
        }
        
        .status-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-error {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-info {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .summary-card h3 {
            font-size: 40px;
            margin-bottom: 10px;
        }
        
        .summary-card p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .code-block {
            background: #2d3436;
            color: #00ff00;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
            margin: 15px 0;
        }
        
        .recommendation {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        
        .recommendation h4 {
            color: #856404;
            margin-bottom: 10px;
        }
        
        .recommendation p {
            color: #856404;
            line-height: 1.6;
        }
        
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin: 30px 0;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 车牌识别系统 - 诊断工具</h1>
        
        <?php
        // 错误统计
        $totalChecks = 0;
        $passedChecks = 0;
        $failedChecks = 0;
        $warningChecks = 0;
        
        function addCheck($label, $value, $status) {
            global $totalChecks, $passedChecks, $failedChecks, $warningChecks;
            $totalChecks++;
            
            if ($status === 'success') {
                $passedChecks++;
                $statusClass = 'status-success';
                $statusText = '✅ 正常';
            } elseif ($status === 'error') {
                $failedChecks++;
                $statusClass = 'status-error';
                $statusText = '❌ 错误';
            } elseif ($status === 'warning') {
                $warningChecks++;
                $statusClass = 'status-warning';
                $statusText = '⚠️ 警告';
            } else {
                $statusClass = 'status-info';
                $statusText = 'ℹ️ 信息';
            }
            
            echo <<<HTML
            <div class="check-item">
                <div class="check-label">{$label}</div>
                <div class="check-value">{$value}</div>
                <div class="check-status {$statusClass}">{$statusText}</div>
            </div>
HTML;
        }
        
        // 1. PHP环境检查
        echo '<div class="section">';
        echo '<h2>1️⃣ PHP环境检查</h2>';
        
        // PHP版本
        $phpVersion = PHP_VERSION;
        $phpStatus = version_compare($phpVersion, '7.4.0', '>=') ? 'success' : 'error';
        addCheck('PHP版本', $phpVersion, $phpStatus);
        
        // PDO MySQL扩展
        $pdoMysql = extension_loaded('pdo_mysql') ? '已安装' : '未安装';
        $pdoStatus = extension_loaded('pdo_mysql') ? 'success' : 'error';
        addCheck('PDO MySQL扩展', $pdoMysql, $pdoStatus);
        
        // exec函数
        $execDisabled = in_array('exec', explode(',', ini_get('disable_functions')));
        $execStatus = $execDisabled ? '已禁用' : '已启用';
        $execCheck = $execDisabled ? 'error' : 'success';
        addCheck('exec() 函数', $execStatus, $execCheck);
        
        // proc_open函数
        $procOpenDisabled = in_array('proc_open', explode(',', ini_get('disable_functions')));
        $procOpenStatus = $procOpenDisabled ? '已禁用' : '已启用';
        $procOpenCheck = $procOpenDisabled ? 'error' : 'success';
        addCheck('proc_open() 函数', $procOpenStatus, $procOpenCheck);
        
        // 文件上传
        $uploadMaxSize = ini_get('upload_max_filesize');
        $uploadStatus = (int)$uploadMaxSize >= 10 ? 'success' : 'warning';
        addCheck('最大上传大小', $uploadMaxSize, $uploadStatus);
        
        // 执行时间
        $maxExecutionTime = ini_get('max_execution_time');
        $timeStatus = (int)$maxExecutionTime >= 300 ? 'success' : 'warning';
        addCheck('最大执行时间', $maxExecutionTime . '秒', $timeStatus);
        
        // 内存限制
        $memoryLimit = ini_get('memory_limit');
        addCheck('内存限制', $memoryLimit, 'info');
        
        echo '</div>';
        
        // 2. 数据库连接检查
        echo '<div class="section">';
        echo '<h2>2️⃣ 数据库连接检查</h2>';
        
        try {
            require_once 'config/database.php';
            $database = new Database();
            $conn = $database->getConnection();
            
            if ($conn) {
                addCheck('数据库连接', '连接成功', 'success');
                
                // 检查数据库名称
                $stmt = $conn->query("SELECT DATABASE()");
                $dbName = $stmt->fetchColumn();
                addCheck('当前数据库', $dbName, 'success');
                
                // 检查表是否存在
                $tables = ['admins', 'car_owners', 'owner_credentials'];
                $existingTables = [];
                foreach ($tables as $table) {
                    $stmt = $conn->query("SHOW TABLES LIKE '$table'");
                    if ($stmt->rowCount() > 0) {
                        $existingTables[] = $table;
                    }
                }
                
                $tableStatus = count($existingTables) === 3 ? 'success' : 'warning';
                addCheck('数据表', implode(', ', $existingTables) ?: '未找到', $tableStatus);
                
                // 检查车主数据
                $stmt = $conn->query("SELECT COUNT(*) FROM car_owners");
                $ownerCount = $stmt->fetchColumn();
                addCheck('车主数据量', $ownerCount . ' 条', 'info');
                
                // 检查管理员
                $stmt = $conn->query("SELECT COUNT(*) FROM admins");
                $adminCount = $stmt->fetchColumn();
                $adminStatus = $adminCount > 0 ? 'success' : 'error';
                addCheck('管理员账户', $adminCount . ' 个', $adminStatus);
                
            } else {
                addCheck('数据库连接', '连接失败', 'error');
            }
        } catch (Exception $e) {
            addCheck('数据库连接', '错误: ' . $e->getMessage(), 'error');
        }
        
        echo '</div>';
        
        // 3. Python环境检查
        echo '<div class="section">';
        echo '<h2>3️⃣ Python/OCR环境检查</h2>';
        
        // 检测Python命令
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
            addCheck('Python环境', $pythonVersion, 'success');
            
            // 检查pytesseract
            $pytesseractOutput = @shell_exec("$cmd -c \"import pytesseract; print('OK')\" 2>&1");
            $pytesseractStatus = strpos($pytesseractOutput, 'OK') !== false ? 'success' : 'error';
            $pytesseractValue = $pytesseractStatus === 'success' ? '已安装' : '未安装';
            addCheck('pytesseract库', $pytesseractValue, $pytesseractStatus);
            
            // 检查OpenCV
            $opencvOutput = @shell_exec("$cmd -c \"import cv2; print('OK')\" 2>&1");
            $opencvStatus = strpos($opencvOutput, 'OK') !== false ? 'success' : 'warning';
            $opencvValue = $opencvStatus === 'success' ? '已安装' : '未安装';
            addCheck('OpenCV库', $opencvValue, $opencvStatus);
            
            // 检查Pillow
            $pillowOutput = @shell_exec("$cmd -c \"import PIL; print('OK')\" 2>&1");
            $pillowStatus = strpos($pillowOutput, 'OK') !== false ? 'success' : 'warning';
            $pillowValue = $pillowStatus === 'success' ? '已安装' : '未安装';
            addCheck('Pillow库', $pillowValue, $pillowStatus);
            
        } else {
            addCheck('Python环境', '未找到', 'error');
        }
        
        // 检查Tesseract OCR
        $tesseractOutput = @shell_exec('tesseract --version 2>&1');
        $tesseractFound = $tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false;
        
        if ($tesseractFound) {
            $tesseractLines = explode("\n", $tesseractOutput);
            $tesseractVersion = isset($tesseractLines[0]) ? $tesseractLines[0] : 'Unknown';
            addCheck('Tesseract OCR', $tesseractVersion, 'success');
        } else {
            addCheck('Tesseract OCR', '未安装', 'error');
        }
        
        echo '</div>';
        
        // 4. 文件系统检查
        echo '<div class="section">';
        echo '<h2>4️⃣ 文件系统检查</h2>';
        
        // 检查关键目录
        $directories = [
            'config' => 'config/',
            'controllers' => 'controllers/',
            'services' => 'services/',
            'models' => 'models/',
            'views' => 'views/',
            'ocr' => 'ocr/',
            'temp_images' => 'temp_images/'
        ];
        
        foreach ($directories as $label => $dir) {
            $exists = is_dir($dir);
            $writable = $exists && is_writable($dir);
            
            if ($label === 'temp_images') {
                // temp_images需要写权限
                $status = $writable ? 'success' : 'error';
                $value = $writable ? '存在且可写' : ($exists ? '存在但不可写' : '不存在');
            } else {
                $status = $exists ? 'success' : 'error';
                $value = $exists ? '存在' : '不存在';
            }
            
            addCheck($label . ' 目录', $value, $status);
        }
        
        // 检查关键文件
        $files = [
            'index.php' => 'index.php',
            'database.php' => 'config/database.php',
            'RealTextScanController' => 'controllers/RealTextScanController.php',
            'SmartPythonOCR' => 'services/SmartPythonOCR.php',
            'web_ocr.py' => 'ocr/web_ocr.py'
        ];
        
        foreach ($files as $label => $file) {
            $exists = file_exists($file);
            $status = $exists ? 'success' : 'error';
            $value = $exists ? '存在' : '缺失';
            addCheck($label, $value, $status);
        }
        
        echo '</div>';
        
        // 5. 服务器环境检查
        echo '<div class="section">';
        echo '<h2>5️⃣ 服务器环境检查</h2>';
        
        // 操作系统
        $os = PHP_OS;
        addCheck('操作系统', $os, 'info');
        
        // Web服务器
        $server = $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown';
        addCheck('Web服务器', $server, 'info');
        
        // PHP SAPI
        $sapi = php_sapi_name();
        addCheck('PHP SAPI', $sapi, 'info');
        
        // 时区
        $timezone = date_default_timezone_get();
        addCheck('时区设置', $timezone, 'info');
        
        // 当前时间
        $currentTime = date('Y-m-d H:i:s');
        addCheck('服务器时间', $currentTime, 'info');
        
        echo '</div>';
        
        // 显示汇总
        echo '<div class="summary">';
        echo '<div class="summary-card">';
        echo '<h3>' . $totalChecks . '</h3>';
        echo '<p>总检查项</p>';
        echo '</div>';
        
        echo '<div class="summary-card" style="background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);">';
        echo '<h3>' . $passedChecks . '</h3>';
        echo '<p>通过检查</p>';
        echo '</div>';
        
        echo '<div class="summary-card" style="background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);">';
        echo '<h3>' . $warningChecks . '</h3>';
        echo '<p>警告项</p>';
        echo '</div>';
        
        echo '<div class="summary-card" style="background: linear-gradient(135deg, #d63031 0%, #e84393 100%);">';
        echo '<h3>' . $failedChecks . '</h3>';
        echo '<p>错误项</p>';
        echo '</div>';
        echo '</div>';
        
        // 诊断建议
        if ($failedChecks > 0 || $warningChecks > 0) {
            echo '<div class="section">';
            echo '<h2>🔧 诊断建议</h2>';
            
            // PHP相关问题
            if (version_compare($phpVersion, '7.4.0', '<')) {
                echo '<div class="recommendation">';
                echo '<h4>⚠️ PHP版本过低</h4>';
                echo '<p>当前PHP版本: ' . $phpVersion . '<br>';
                echo '建议升级到PHP 7.4或更高版本</p>';
                echo '</div>';
            }
            
            // 数据库相关问题
            if (!isset($conn) || !$conn) {
                echo '<div class="recommendation">';
                echo '<h4>⚠️ 数据库连接失败</h4>';
                echo '<p>请检查以下项目:<br>';
                echo '1. MySQL服务是否启动<br>';
                echo '2. config/database.php 中的配置是否正确<br>';
                echo '3. 数据库用户名和密码是否正确<br>';
                echo '4. 数据库 car_owner_system 是否已创建</p>';
                echo '<div class="code-block">';
                echo 'mysql -u root -p<br>';
                echo 'CREATE DATABASE car_owner_system;<br>';
                echo 'USE car_owner_system;<br>';
                echo 'SOURCE cao_owner.sql;';
                echo '</div>';
                echo '</div>';
            }
            
            // Python相关问题
            if (!$pythonFound) {
                echo '<div class="recommendation">';
                echo '<h4>⚠️ Python环境未安装</h4>';
                echo '<p>OCR识别功能需要Python环境<br>';
                echo '请安装Python 3.7或更高版本</p>';
                echo '<div class="code-block">';
                echo '# Windows:<br>';
                echo '下载并安装: https://www.python.org/downloads/<br><br>';
                echo '# Linux:<br>';
                echo 'sudo apt-get install python3 python3-pip';
                echo '</div>';
                echo '</div>';
            }
            
            // Tesseract相关问题
            if (!$tesseractFound) {
                echo '<div class="recommendation">';
                echo '<h4>⚠️ Tesseract OCR未安装</h4>';
                echo '<p>车牌识别功能需要Tesseract OCR引擎</p>';
                echo '<div class="code-block">';
                echo '# Windows:<br>';
                echo '下载并安装: https://github.com/UB-Mannheim/tesseract/wiki<br><br>';
                echo '# Linux:<br>';
                echo 'sudo apt-get install tesseract-ocr';
                echo '</div>';
                echo '</div>';
            }
            
            // Python库相关问题
            if ($pythonFound && (isset($pytesseractStatus) && $pytesseractStatus !== 'success')) {
                echo '<div class="recommendation">';
                echo '<h4>⚠️ Python依赖库未安装</h4>';
                echo '<p>请安装必要的Python库:</p>';
                echo '<div class="code-block">';
                echo 'pip install pytesseract opencv-python Pillow';
                echo '</div>';
                echo '</div>';
            }
            
            echo '</div>';
        }
        
        // 总体状态
        if ($failedChecks === 0) {
            if ($warningChecks === 0) {
                echo '<div style="background: #d4edda; border-left: 4px solid #28a745; padding: 20px; margin: 30px 0; border-radius: 5px;">';
                echo '<h3 style="color: #155724; margin-bottom: 10px;">✅ 系统状态良好</h3>';
                echo '<p style="color: #155724; line-height: 1.6;">所有检查项均通过,系统可以正常运行!</p>';
                echo '</div>';
            } else {
                echo '<div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 20px; margin: 30px 0; border-radius: 5px;">';
                echo '<h3 style="color: #856404; margin-bottom: 10px;">⚠️ 系统基本可用</h3>';
                echo '<p style="color: #856404; line-height: 1.6;">有一些警告项,建议优化后使用。</p>';
                echo '</div>';
            }
        } else {
            echo '<div style="background: #f8d7da; border-left: 4px solid #dc3545; padding: 20px; margin: 30px 0; border-radius: 5px;">';
            echo '<h3 style="color: #721c24; margin-bottom: 10px;">❌ 系统存在问题</h3>';
            echo '<p style="color: #721c24; line-height: 1.6;">有' . $failedChecks . '个错误项需要修复,请参考上方的诊断建议。</p>';
            echo '</div>';
        }
        ?>
        
        <div class="action-buttons">
            <a href="index.php" class="btn btn-primary">返回系统</a>
            <a href="?refresh=1" class="btn btn-secondary">重新检查</a>
        </div>
    </div>
    
    <script>
        // 页面加载完成后滚动到顶部
        window.scrollTo(0, 0);
    </script>
</body>
</html>

