<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>系统快速测试</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .test-item {
            background: white;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .test-item h3 {
            color: #333;
            margin-bottom: 10px;
        }
        .status {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
            margin: 5px 0;
        }
        .status.success { background: #d4edda; color: #155724; }
        .status.error { background: #f8d7da; color: #721c24; }
        .status.warning { background: #fff3cd; color: #856404; }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 5px;
        }
        .btn:hover { background: #0056b3; }
        .btn.success { background: #28a745; }
        .btn.danger { background: #dc3545; }
        pre {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <h1>🚀 车牌识别系统 - 快速测试</h1>
    
    <?php
    // 测试1: 登录重定向
    echo '<div class="test-item">';
    echo '<h3>1. 登录重定向测试</h3>';
    
    session_start();
    $isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
    
    if ($isLoggedIn) {
        echo '<div class="status success">✅ 已登录</div>';
        echo '<p>当前用户: ' . ($_SESSION['admin_username'] ?? '未知') . '</p>';
        echo '<a href="index.php?page=scan" class="btn">进入扫描页面</a>';
        echo '<a href="index.php?page=login&action=logout" class="btn danger">退出登录</a>';
    } else {
        echo '<div class="status warning">⚠️ 未登录</div>';
        echo '<p>访问系统将自动跳转到登录页面</p>';
        echo '<a href="index.php" class="btn">测试访问首页</a>';
        echo '<a href="index.php?page=login" class="btn">直接访问登录页</a>';
    }
    echo '</div>';
    
    // 测试2: 数据库连接
    echo '<div class="test-item">';
    echo '<h3>2. 数据库连接测试</h3>';
    
    try {
        require_once 'config/database.php';
        $database = new Database();
        $conn = $database->getConnection();
        
        if ($conn) {
            echo '<div class="status success">✅ 数据库连接成功</div>';
            
            // 检查表
            $stmt = $conn->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo '<p>数据表: ' . implode(', ', $tables) . '</p>';
            
            // 检查管理员
            $stmt = $conn->query("SELECT COUNT(*) FROM admins");
            $adminCount = $stmt->fetchColumn();
            echo '<p>管理员数量: ' . $adminCount . '</p>';
            
            // 检查车主
            $stmt = $conn->query("SELECT COUNT(*) FROM car_owners");
            $ownerCount = $stmt->fetchColumn();
            echo '<p>车主数量: ' . $ownerCount . '</p>';
            
        } else {
            echo '<div class="status error">❌ 数据库连接失败</div>';
        }
    } catch (Exception $e) {
        echo '<div class="status error">❌ 数据库错误: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    echo '</div>';
    
    // 测试3: Python环境
    echo '<div class="test-item">';
    echo '<h3>3. Python/OCR环境测试</h3>';
    
    // 检查Python
    $pythonCommands = ['python3', 'python'];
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
        echo '<div class="status success">✅ Python环境: ' . $pythonVersion . '</div>';
        
        // 检查pytesseract
        $cmd = strpos($pythonVersion, 'Python 3') !== false ? 'python3' : 'python';
        $pytesseractOutput = @shell_exec("$cmd -c \"import pytesseract; print('OK')\" 2>&1");
        if (strpos($pytesseractOutput, 'OK') !== false) {
            echo '<div class="status success">✅ pytesseract库已安装</div>';
        } else {
            echo '<div class="status error">❌ pytesseract库未安装</div>';
        }
        
    } else {
        echo '<div class="status error">❌ Python环境未找到</div>';
    }
    
    // 检查Tesseract
    $tesseractOutput = @shell_exec('tesseract --version 2>&1');
    if ($tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false) {
        echo '<div class="status success">✅ Tesseract OCR已安装</div>';
    } else {
        echo '<div class="status error">❌ Tesseract OCR未安装</div>';
    }
    
    echo '</div>';
    
    // 测试4: 文件权限
    echo '<div class="test-item">';
    echo '<h3>4. 文件权限测试</h3>';
    
    $directories = [
        'temp_images' => '临时图像目录',
        'ocr' => 'OCR脚本目录',
        'config' => '配置文件目录'
    ];
    
    foreach ($directories as $dir => $desc) {
        if (is_dir($dir)) {
            if (is_writable($dir)) {
                echo '<div class="status success">✅ ' . $desc . ' 可写</div>';
            } else {
                echo '<div class="status warning">⚠️ ' . $desc . ' 不可写</div>';
            }
        } else {
            echo '<div class="status error">❌ ' . $desc . ' 不存在</div>';
        }
    }
    
    echo '</div>';
    
    // 测试5: 关键文件
    echo '<div class="test-item">';
    echo '<h3>5. 关键文件检查</h3>';
    
    $files = [
        'index.php' => '主入口文件',
        'config/database.php' => '数据库配置',
        'controllers/AuthController.php' => '认证控制器',
        'views/auth/login.php' => '登录页面',
        'ocr/web_ocr.py' => 'OCR脚本',
        'services/SmartPythonOCR.php' => 'Python OCR服务'
    ];
    
    foreach ($files as $file => $desc) {
        if (file_exists($file)) {
            echo '<div class="status success">✅ ' . $desc . '</div>';
        } else {
            echo '<div class="status error">❌ ' . $desc . ' 缺失</div>';
        }
    }
    
    echo '</div>';
    ?>
    
    <div class="test-item">
        <h3>🎯 测试建议</h3>
        <ol>
            <li><strong>登录测试:</strong> 访问 <a href="index.php">首页</a> 应该自动跳转到登录页面</li>
            <li><strong>认证测试:</strong> 使用默认账户 admin/admin123 登录</li>
            <li><strong>功能测试:</strong> 登录后应该进入扫描页面</li>
            <li><strong>OCR测试:</strong> 使用测试车牌 PPU5500 进行识别</li>
            <li><strong>系统诊断:</strong> 运行 <a href="系统诊断工具.php">系统诊断工具</a> 进行全面检查</li>
        </ol>
        
        <h4>🔧 默认管理员账户</h4>
        <pre>用户名: admin
密码: admin123

或者使用您数据库中的实际密码</pre>
        
        <h4>📋 测试车牌数据</h4>
        <pre>PPU5500 - 有人脸数据 (推荐测试)
VS2277 - 无人脸数据
ABC1234 - 国际格式</pre>
    </div>
    
    <div class="test-item">
        <h3>📞 获取帮助</h3>
        <p>如果遇到问题，请：</p>
        <ul>
            <li>查看 <a href="系统诊断工具.php">系统诊断工具</a> 的详细报告</li>
            <li>参考 <a href="服务器部署检查清单.md">部署检查清单</a></li>
            <li>查看 <a href="服务器Python配置指南.md">Python配置指南</a></li>
            <li>检查服务器错误日志</li>
        </ul>
        
        <a href="index.php" class="btn">🚀 进入系统</a>
        <a href="系统诊断工具.php" class="btn success">🔍 详细诊断</a>
    </div>
</body>
</html>
