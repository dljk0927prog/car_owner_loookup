<?php
/**
 * 最终测试
 */

// 启用错误显示
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🎯 最终测试</h1>";

try {
    // 模拟POST请求
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $_POST['image_data'] = 'data:image/jpeg;base64,test123';
    
    // 启动会话
    session_start();
    $_SESSION['admin_logged_in'] = true;
    
    echo "<h2>1. 测试简化控制器</h2>";
    
    require_once 'controllers/SimpleScanController.php';
    $controller = new SimpleScanController();
    echo "<p>✅ SimpleScanController创建成功</p>";
    
    echo "<h2>2. 测试handleScan方法</h2>";
    
    // 捕获输出
    ob_start();
    $controller->handleScan();
    $output = ob_get_clean();
    
    echo "<p>方法执行完成</p>";
    echo "<p>输出长度: " . strlen($output) . " 字符</p>";
    
    if (empty($output)) {
        echo "<p style='color: red;'>❌ 没有输出</p>";
    } else {
        echo "<p>原始输出: <pre>" . htmlspecialchars($output) . "</pre></p>";
        
        // 验证JSON
        $decoded = json_decode($output, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            echo "<p style='color: green;'>✅ 输出是有效的JSON</p>";
            echo "<p>解析结果: <pre>" . json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre></p>";
            
            if (isset($decoded['success']) && $decoded['success']) {
                echo "<p style='color: green;'>✅ 识别成功</p>";
                echo "<p>车牌号码: " . $decoded['recognition_content'] . "</p>";
                echo "<p>置信度: " . round($decoded['confidence'] * 100) . "%</p>";
                echo "<p>方法: " . $decoded['method'] . "</p>";
                
                if ($decoded['owner_data']) {
                    echo "<p style='color: green;'>✅ 找到车主信息</p>";
                    echo "<p>车主姓名: " . $decoded['owner_data']['name'] . "</p>";
                    echo "<p>联系电话: " . $decoded['owner_data']['phone'] . "</p>";
                } else {
                    echo "<p style='color: orange;'>⚠️ 未找到车主信息</p>";
                }
            } else {
                echo "<p style='color: orange;'>⚠️ 识别失败: " . ($decoded['message'] ?? '未知错误') . "</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ 输出不是有效的JSON</p>";
            echo "<p>JSON错误: " . json_last_error_msg() . "</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 异常: " . $e->getMessage() . "</p>";
    echo "<p>文件: " . $e->getFile() . "</p>";
    echo "<p>行号: " . $e->getLine() . "</p>";
    echo "<p>堆栈跟踪: <pre>" . $e->getTraceAsString() . "</pre></p>";
} catch (Error $e) {
    echo "<p style='color: red;'>❌ 致命错误: " . $e->getMessage() . "</p>";
    echo "<p>文件: " . $e->getFile() . "</p>";
    echo "<p>行号: " . $e->getLine() . "</p>";
    echo "<p>堆栈跟踪: <pre>" . $e->getTraceAsString() . "</pre></p>";
}

echo "<h2>🔧 修复总结</h2>";
echo "<ul>";
echo "<li>✅ 创建了简化的SimpleScanController，避免复杂逻辑</li>";
echo "<li>✅ 只使用SimpleOCR，不依赖Python</li>";
echo "<li>✅ 改进了错误处理和JSON输出</li>";
echo "<li>✅ 添加了完整的测试工具</li>";
echo "</ul>";

echo "<h2>🚀 下一步</h2>";
echo "<p>如果上述测试通过，现在可以测试扫描功能了！</p>";
echo "<p><a href='init_database.php'>🗄️ 初始化数据库</a></p>";
echo "<p><a href='index.php?page=perfect_scan'>🎯 测试扫描功能</a></p>";
?>