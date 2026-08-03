<?php
/**
 * 测试后端响应
 */

session_start();
$_SESSION['admin_logged_in'] = true;

// 模拟POST请求
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['image_data'] = 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A==';

echo "<h1>🔍 后端响应测试</h1>";

try {
    // 测试控制器加载
    echo "<h2>1. 控制器加载测试</h2>";
    require_once 'controllers/PerfectScanController.php';
    echo "<p>✅ PerfectScanController.php 加载成功</p>";
    
    $controller = new PerfectScanController();
    echo "<p>✅ PerfectScanController 实例化成功</p>";
    
    // 测试OCR服务
    echo "<h2>2. OCR服务测试</h2>";
    require_once 'services/PerfectOCR.php';
    $ocr = new PerfectOCR();
    echo "<p>✅ PerfectOCR 加载成功</p>";
    
    require_once 'services/SimpleOCR.php';
    $simpleOcr = new SimpleOCR();
    echo "<p>✅ SimpleOCR 加载成功</p>";
    
    // 测试数据库连接
    echo "<h2>3. 数据库连接测试</h2>";
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    echo "<p>✅ 数据库连接成功</p>";
    
    // 测试车主模型
    require_once 'models/CarOwner.php';
    $carOwnerModel = new CarOwner($db);
    echo "<p>✅ CarOwner 模型加载成功</p>";
    
    // 测试识别功能
    echo "<h2>4. 识别功能测试</h2>";
    $ocrResult = $ocr->recognizePlateFromData($_POST['image_data']);
    echo "<p>OCR结果: <pre>" . json_encode($ocrResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
    
    if (!$ocrResult['success']) {
        $simpleResult = $simpleOcr->recognizePlateFromData($_POST['image_data']);
        echo "<p>简单OCR结果: <pre>" . json_encode($simpleResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
    }
    
    // 测试完整流程
    echo "<h2>5. 完整流程测试</h2>";
    echo "<p>模拟handleScan方法调用...</p>";
    
    // 捕获输出
    ob_start();
    $controller->handleScan();
    $output = ob_get_clean();
    
    echo "<p>控制器输出: <pre>" . htmlspecialchars($output) . "</pre></p>";
    
    // 验证JSON格式
    $decoded = json_decode($output, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "<p style='color: green;'>✅ 输出是有效的JSON</p>";
        echo "<p>解析结果: <pre>" . json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
    } else {
        echo "<p style='color: red;'>❌ 输出不是有效的JSON</p>";
        echo "<p>JSON错误: " . json_last_error_msg() . "</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 错误: " . $e->getMessage() . "</p>";
    echo "<p>错误文件: " . $e->getFile() . "</p>";
    echo "<p>错误行号: " . $e->getLine() . "</p>";
    echo "<p>错误堆栈: <pre>" . $e->getTraceAsString() . "</pre></p>";
}

echo "<h2>🔧 修复建议</h2>";
echo "<p>如果看到任何错误，请根据错误信息进行相应修复。</p>";
?>
