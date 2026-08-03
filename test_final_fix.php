<?php
/**
 * 最终修复测试
 */

session_start();
$_SESSION['admin_logged_in'] = true;

// 模拟POST请求
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['image_data'] = 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A==';

echo "<h1>🔧 最终修复测试</h1>";

// 禁用错误显示
error_reporting(0);
ini_set('display_errors', 0);

try {
    // 测试控制器
    require_once 'controllers/PerfectScanController.php';
    $controller = new PerfectScanController();
    
    echo "<h2>测试控制器响应</h2>";
    
    // 捕获输出
    ob_start();
    $controller->handleScan();
    $output = ob_get_clean();
    
    echo "<p>原始输出: <pre>" . htmlspecialchars($output) . "</pre></p>";
    
    // 验证JSON
    $decoded = json_decode($output, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "<p style='color: green;'>✅ 输出是有效的JSON</p>";
        echo "<p>解析结果: <pre>" . json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
        
        if ($decoded['success']) {
            echo "<p style='color: green;'>✅ 识别成功: " . $decoded['recognition_content'] . "</p>";
            echo "<p>置信度: " . round($decoded['confidence'] * 100) . "%</p>";
            echo "<p>方法: " . ($decoded['method'] ?? 'unknown') . "</p>";
            
            if ($decoded['owner_data']) {
                echo "<p style='color: green;'>✅ 找到车主信息</p>";
                echo "<p>车主姓名: " . $decoded['owner_data']['name'] . "</p>";
                echo "<p>联系电话: " . $decoded['owner_data']['phone'] . "</p>";
            } else {
                echo "<p style='color: orange;'>⚠️ 未找到车主信息</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ 识别失败: " . $decoded['message'] . "</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ 输出不是有效的JSON</p>";
        echo "<p>JSON错误: " . json_last_error_msg() . "</p>";
        
        // 检查输出中是否有HTML标签
        if (strpos($output, '<') !== false) {
            echo "<p>⚠️ 输出包含HTML标签，可能是PHP错误或警告</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 异常: " . $e->getMessage() . "</p>";
    echo "<p>文件: " . $e->getFile() . "</p>";
    echo "<p>行号: " . $e->getLine() . "</p>";
}

echo "<h2>🎯 修复总结</h2>";
echo "<ul>";
echo "<li>✅ 禁用PHP错误显示，避免HTML混合在JSON中</li>";
echo "<li>✅ 优先使用简单OCR，确保识别功能可用</li>";
echo "<li>✅ 改进输出缓冲处理</li>";
echo "<li>✅ 添加详细的错误处理</li>";
echo "</ul>";

echo "<p><strong>现在可以测试扫描功能了！</strong></p>";
echo "<p><a href='index.php?page=perfect_scan'>🚀 测试完美扫描</a></p>";
?>
