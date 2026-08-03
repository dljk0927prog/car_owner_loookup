<?php
/**
 * 调试500错误
 */

// 启用所有错误显示
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "<h1>🔍 调试500错误</h1>";

// 模拟POST请求
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['image_data'] = 'data:image/jpeg;base64,test123';

// 启动会话
session_start();
$_SESSION['admin_logged_in'] = true;

echo "<h2>1. 环境检查</h2>";
echo "<p>PHP版本: " . phpversion() . "</p>";
echo "<p>错误报告: " . error_reporting() . "</p>";

echo "<h2>2. 逐步加载测试</h2>";

try {
    echo "<p>✅ 开始加载文件...</p>";
    
    // 测试数据库配置
    echo "<p>测试数据库配置...</p>";
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo "<p style='color: red;'>❌ 数据库连接失败</p>";
        exit;
    }
    echo "<p>✅ 数据库连接成功</p>";
    
    // 测试模型
    echo "<p>测试CarOwner模型...</p>";
    require_once 'models/CarOwner.php';
    $carOwner = new CarOwner($db);
    echo "<p>✅ CarOwner模型创建成功</p>";
    
    // 测试OCR服务
    echo "<p>测试SimpleOCR...</p>";
    require_once 'services/SimpleOCR.php';
    $simpleOcr = new SimpleOCR();
    echo "<p>✅ SimpleOCR创建成功</p>";
    
    echo "<p>测试PerfectOCR...</p>";
    require_once 'services/PerfectOCR.php';
    $perfectOcr = new PerfectOCR();
    echo "<p>✅ PerfectOCR创建成功</p>";
    
    // 测试控制器
    echo "<p>测试PerfectScanController...</p>";
    require_once 'controllers/PerfectScanController.php';
    $controller = new PerfectScanController();
    echo "<p>✅ PerfectScanController创建成功</p>";
    
    echo "<h2>3. 测试handleScan方法</h2>";
    echo "<p>开始调用handleScan方法...</p>";
    
    // 捕获输出和错误
    ob_start();
    $controller->handleScan();
    $output = ob_get_clean();
    
    echo "<p>方法执行完成</p>";
    echo "<p>输出: <pre>" . htmlspecialchars($output) . "</pre></p>";
    
    // 验证JSON
    $decoded = json_decode($output, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "<p style='color: green;'>✅ 输出是有效的JSON</p>";
        echo "<p>结果: <pre>" . json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
    } else {
        echo "<p style='color: red;'>❌ 输出不是有效的JSON</p>";
        echo "<p>JSON错误: " . json_last_error_msg() . "</p>";
    }
    
} catch (ParseError $e) {
    echo "<p style='color: red;'>❌ 语法错误: " . $e->getMessage() . "</p>";
    echo "<p>文件: " . $e->getFile() . "</p>";
    echo "<p>行号: " . $e->getLine() . "</p>";
} catch (Error $e) {
    echo "<p style='color: red;'>❌ 致命错误: " . $e->getMessage() . "</p>";
    echo "<p>文件: " . $e->getFile() . "</p>";
    echo "<p>行号: " . $e->getLine() . "</p>";
    echo "<p>堆栈: <pre>" . $e->getTraceAsString() . "</pre></p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 异常: " . $e->getMessage() . "</p>";
    echo "<p>文件: " . $e->getFile() . "</p>";
    echo "<p>行号: " . $e->getLine() . "</p>";
    echo "<p>堆栈: <pre>" . $e->getTraceAsString() . "</pre></p>";
}

echo "<h2>4. 检查PHP错误日志</h2>";
$errorLog = ini_get('error_log');
echo "<p>错误日志位置: " . ($errorLog ?: '默认位置') . "</p>";

// 检查最近的错误
if (function_exists('error_get_last')) {
    $lastError = error_get_last();
    if ($lastError) {
        echo "<p>最近的错误: <pre>" . print_r($lastError, true) . "</pre></p>";
    } else {
        echo "<p>✅ 没有最近的错误</p>";
    }
}

echo "<h2>🔧 修复建议</h2>";
echo "<p>根据上述错误信息进行相应修复。</p>";
?>
