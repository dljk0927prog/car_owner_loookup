<?php
/**
 * 扫描系统调试工具
 */

session_start();
require_once 'services/PerfectOCR.php';

// 模拟管理员登录状态
$_SESSION['admin_logged_in'] = true;

echo "<h1>🔍 扫描系统调试</h1>";

// 测试OCR系统
echo "<h2>OCR系统状态</h2>";
$ocr = new PerfectOCR();

echo "<p>Python路径: " . (new ReflectionClass($ocr))->getMethod('findPython')->setAccessible(true)->invoke($ocr) . "</p>";
echo "<p>脚本路径: " . (new ReflectionClass($ocr))->getProperty('scriptPath')->setAccessible(true)->getValue($ocr) . "</p>";

if ($ocr->isAvailable()) {
    echo "<p style='color: green;'>✅ OCR系统可用</p>";
} else {
    echo "<p style='color: red;'>❌ OCR系统不可用</p>";
}

// 测试Python脚本
echo "<h2>Python脚本测试</h2>";
$scriptPath = __DIR__ . '/ocr/perfect_plate_ocr.py';
$pythonPath = 'python';

if (file_exists($scriptPath)) {
    echo "<p>✅ Python脚本存在: $scriptPath</p>";
    
    // 测试Python脚本执行
    $testCommand = "\"$pythonPath\" \"$scriptPath\" --help 2>&1";
    echo "<p>测试命令: $testCommand</p>";
    
    $output = shell_exec($testCommand);
    echo "<p>输出: <pre>$output</pre></p>";
    
} else {
    echo "<p style='color: red;'>❌ Python脚本不存在: $scriptPath</p>";
}

// 测试图像识别
echo "<h2>图像识别测试</h2>";
$testImagePath = 'test_ppu5500.jpg';

if (file_exists($testImagePath)) {
    echo "<p>✅ 测试图片存在: $testImagePath</p>";
    
    $result = $ocr->recognizePlate($testImagePath);
    
    echo "<h3>识别结果:</h3>";
    echo "<pre>" . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
    
} else {
    echo "<p style='color: orange;'>⚠️ 测试图片不存在: $testImagePath</p>";
}

// 测试控制器
echo "<h2>控制器测试</h2>";
if (class_exists('PerfectScanController')) {
    echo "<p>✅ PerfectScanController类存在</p>";
} else {
    echo "<p style='color: red;'>❌ PerfectScanController类不存在</p>";
}

// 测试数据库连接
echo "<h2>数据库连接测试</h2>";
try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p style='color: green;'>✅ 数据库连接成功</p>";
    } else {
        echo "<p style='color: red;'>❌ 数据库连接失败</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 数据库错误: " . $e->getMessage() . "</p>";
}

echo "<h2>🔧 修复建议</h2>";
echo "<ol>";
echo "<li>确保Python和Tesseract已正确安装</li>";
echo "<li>检查Python脚本路径和权限</li>";
echo "<li>确保测试图片存在</li>";
echo "<li>检查数据库连接</li>";
echo "</ol>";

?>
