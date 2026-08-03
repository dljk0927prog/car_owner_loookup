<?php
/**
 * 错误诊断工具
 */

// 启用所有错误显示
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "<h1>🔍 错误诊断工具</h1>";

// 检查基本PHP环境
echo "<h2>1. PHP环境检查</h2>";
echo "<p>PHP版本: " . phpversion() . "</p>";
echo "<p>错误报告级别: " . error_reporting() . "</p>";
echo "<p>错误显示: " . (ini_get('display_errors') ? '启用' : '禁用') . "</p>";

// 检查文件是否存在
echo "<h2>2. 文件存在性检查</h2>";
$files = [
    'controllers/PerfectScanController.php',
    'services/PerfectOCR.php',
    'services/SimpleOCR.php',
    'models/CarOwner.php',
    'config/database.php',
    'ocr/perfect_plate_ocr.py'
];

foreach ($files as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        echo "<p>✅ $file 存在</p>";
    } else {
        echo "<p>❌ $file 不存在</p>";
    }
}

// 测试数据库连接
echo "<h2>3. 数据库连接测试</h2>";
try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    echo "<p>✅ 数据库连接成功</p>";
} catch (Exception $e) {
    echo "<p>❌ 数据库连接失败: " . $e->getMessage() . "</p>";
}

// 测试模型加载
echo "<h2>4. 模型加载测试</h2>";
try {
    require_once 'models/CarOwner.php';
    echo "<p>✅ CarOwner模型加载成功</p>";
} catch (Exception $e) {
    echo "<p>❌ CarOwner模型加载失败: " . $e->getMessage() . "</p>";
}

// 测试OCR服务
echo "<h2>5. OCR服务测试</h2>";
try {
    require_once 'services/SimpleOCR.php';
    $simpleOcr = new SimpleOCR();
    echo "<p>✅ SimpleOCR加载成功</p>";
} catch (Exception $e) {
    echo "<p>❌ SimpleOCR加载失败: " . $e->getMessage() . "</p>";
}

try {
    require_once 'services/PerfectOCR.php';
    $perfectOcr = new PerfectOCR();
    echo "<p>✅ PerfectOCR加载成功</p>";
} catch (Exception $e) {
    echo "<p>❌ PerfectOCR加载失败: " . $e->getMessage() . "</p>";
}

// 测试控制器
echo "<h2>6. 控制器测试</h2>";
try {
    session_start();
    $_SESSION['admin_logged_in'] = true;
    
    require_once 'controllers/PerfectScanController.php';
    $controller = new PerfectScanController();
    echo "<p>✅ PerfectScanController创建成功</p>";
} catch (Exception $e) {
    echo "<p>❌ PerfectScanController创建失败: " . $e->getMessage() . "</p>";
    echo "<p>错误文件: " . $e->getFile() . "</p>";
    echo "<p>错误行号: " . $e->getLine() . "</p>";
    echo "<p>错误堆栈: <pre>" . $e->getTraceAsString() . "</pre></p>";
}

// 测试handleScan方法
echo "<h2>7. handleScan方法测试</h2>";
try {
    if (isset($controller)) {
        // 模拟POST请求
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST['image_data'] = 'data:image/jpeg;base64,test';
        
        echo "<p>开始测试handleScan方法...</p>";
        
        // 捕获输出
        ob_start();
        $controller->handleScan();
        $output = ob_get_clean();
        
        echo "<p>方法执行完成</p>";
        echo "<p>输出长度: " . strlen($output) . "</p>";
        echo "<p>输出内容: <pre>" . htmlspecialchars($output) . "</pre></p>";
        
    } else {
        echo "<p>⚠️ 控制器未创建，跳过测试</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ handleScan方法执行失败: " . $e->getMessage() . "</p>";
    echo "<p>错误文件: " . $e->getFile() . "</p>";
    echo "<p>错误行号: " . $e->getLine() . "</p>";
    echo "<p>错误堆栈: <pre>" . $e->getTraceAsString() . "</pre></p>";
}

echo "<h2>🔧 修复建议</h2>";
echo "<p>根据上述测试结果，请修复相应的错误。</p>";
?>
