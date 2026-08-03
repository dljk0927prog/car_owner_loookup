<?php
/**
 * 不依赖Python的测试
 */

// 启用错误显示
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🐍 不依赖Python的测试</h1>";

try {
    // 模拟POST请求
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $_POST['image_data'] = 'data:image/jpeg;base64,test123';
    
    // 启动会话
    session_start();
    $_SESSION['admin_logged_in'] = true;
    
    echo "<h2>1. 测试数据库和模型</h2>";
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    require_once 'models/CarOwner.php';
    $carOwner = new CarOwner($db);
    echo "<p>✅ 数据库和模型加载成功</p>";
    
    echo "<h2>2. 测试简单OCR</h2>";
    require_once 'services/SimpleOCR.php';
    $simpleOcr = new SimpleOCR();
    
    $ocrResult = $simpleOcr->recognizePlateFromData($_POST['image_data']);
    echo "<p>✅ 简单OCR测试完成</p>";
    echo "<p>OCR结果: <pre>" . json_encode($ocrResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
    
    if ($ocrResult['success']) {
        echo "<h2>3. 测试车主查询</h2>";
        $ownerResult = $carOwner->findByLicensePlate($ocrResult['plate_number']);
        echo "<p>✅ 车主查询完成</p>";
        echo "<p>查询结果: <pre>" . json_encode($ownerResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
        
        echo "<h2>4. 构建最终响应</h2>";
        $response = [
            'success' => true,
            'recognition_content' => $ocrResult['plate_number'],
            'confidence' => $ocrResult['confidence'],
            'method' => $ocrResult['method'],
            'owner_data' => $ownerResult['success'] ? $ownerResult['data'] : null
        ];
        
        echo "<p>✅ 响应构建完成</p>";
        echo "<p>最终响应: <pre>" . json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
        
        // 验证JSON
        $jsonString = json_encode($response);
        $decoded = json_decode($jsonString, true);
        
        if (json_last_error() === JSON_ERROR_NONE) {
            echo "<p style='color: green;'>✅ JSON格式正确</p>";
        } else {
            echo "<p style='color: red;'>❌ JSON格式错误: " . json_last_error_msg() . "</p>";
        }
        
        echo "<h2>5. 模拟控制器输出</h2>";
        
        // 设置头部
        header('Content-Type: application/json; charset=utf-8');
        
        // 输出JSON
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
        echo "<p style='color: green;'><strong>✅ 所有测试通过！</strong></p>";
        
    } else {
        echo "<p style='color: red;'>❌ OCR识别失败</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 异常: " . $e->getMessage() . "</p>";
    echo "<p>文件: " . $e->getFile() . "</p>";
    echo "<p>行号: " . $e->getLine() . "</p>";
} catch (Error $e) {
    echo "<p style='color: red;'>❌ 致命错误: " . $e->getMessage() . "</p>";
    echo "<p>文件: " . $e->getFile() . "</p>";
    echo "<p>行号: " . $e->getLine() . "</p>";
}

echo "<h2>🔧 修复建议</h2>";
echo "<p>如果上述测试都通过，那么问题可能在于控制器的复杂逻辑。</p>";
echo "<p>建议简化控制器，只使用简单OCR。</p>";
?>
