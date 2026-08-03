<?php
/**
 * 最小化测试
 */

// 启用错误显示
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🧪 最小化测试</h1>";

try {
    // 测试1: 基本PHP功能
    echo "<h2>测试1: 基本PHP功能</h2>";
    echo "<p>✅ PHP运行正常</p>";
    
    // 测试2: 会话
    session_start();
    $_SESSION['admin_logged_in'] = true;
    echo "<p>✅ 会话设置成功</p>";
    
    // 测试3: 数据库连接
    echo "<h2>测试2: 数据库连接</h2>";
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p>✅ 数据库连接成功</p>";
        
        // 测试表是否存在
        $stmt = $db->query("SHOW TABLES LIKE 'car_owners'");
        if ($stmt->rowCount() > 0) {
            echo "<p>✅ car_owners表存在</p>";
            
            // 测试数据
            $stmt = $db->query("SELECT COUNT(*) as count FROM car_owners");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "<p>✅ 表中有 {$result['count']} 条记录</p>";
        } else {
            echo "<p>❌ car_owners表不存在</p>";
            echo "<p><a href='init_database.php'>初始化数据库</a></p>";
        }
    } else {
        echo "<p>❌ 数据库连接失败</p>";
    }
    
    // 测试4: 简单OCR
    echo "<h2>测试3: 简单OCR</h2>";
    require_once 'services/SimpleOCR.php';
    $simpleOcr = new SimpleOCR();
    
    $testData = 'data:image/jpeg;base64,test123';
    $result = $simpleOcr->recognizePlateFromData($testData);
    
    echo "<p>✅ 简单OCR测试完成</p>";
    echo "<p>结果: <pre>" . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
    
    // 测试5: 模拟完整流程
    echo "<h2>测试4: 模拟完整流程</h2>";
    
    if ($result['success']) {
        $carOwner = new CarOwner($db);
        $ownerResult = $carOwner->findByLicensePlate($result['plate_number']);
        
        echo "<p>✅ 车主查询完成</p>";
        echo "<p>查询结果: <pre>" . json_encode($ownerResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
        
        // 构建最终响应
        $finalResponse = [
            'success' => true,
            'recognition_content' => $result['plate_number'],
            'confidence' => $result['confidence'],
            'method' => $result['method'],
            'owner_data' => $ownerResult['success'] ? $ownerResult['data'] : null
        ];
        
        echo "<p>✅ 最终响应构建完成</p>";
        echo "<p>最终响应: <pre>" . json_encode($finalResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
        
        // 验证JSON
        $jsonString = json_encode($finalResponse);
        $decoded = json_decode($jsonString, true);
        
        if (json_last_error() === JSON_ERROR_NONE) {
            echo "<p style='color: green;'>✅ JSON格式正确</p>";
        } else {
            echo "<p style='color: red;'>❌ JSON格式错误: " . json_last_error_msg() . "</p>";
        }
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

echo "<h2>🎯 结论</h2>";
echo "<p>如果上述所有测试都通过，那么问题可能在于控制器的具体实现。</p>";
echo "<p>如果某个测试失败，请根据错误信息进行修复。</p>";
?>
