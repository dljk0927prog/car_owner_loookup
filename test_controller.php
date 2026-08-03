<?php
/**
 * 控制器测试
 */

// 启用错误显示
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 模拟POST请求
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['image_data'] = 'data:image/jpeg;base64,test123';

// 启动会话
session_start();
$_SESSION['admin_logged_in'] = true;

echo "<h1>🎮 控制器测试</h1>";

try {
    echo "<h2>1. 加载控制器</h2>";
    require_once 'controllers/PerfectScanController.php';
    echo "<p>✅ 控制器文件加载成功</p>";
    
    echo "<h2>2. 创建控制器实例</h2>";
    $controller = new PerfectScanController();
    echo "<p>✅ 控制器实例创建成功</p>";
    
    echo "<h2>3. 测试handleScan方法</h2>";
    
    // 捕获所有输出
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
            } else {
                echo "<p style='color: orange;'>⚠️ 识别失败: " . ($decoded['message'] ?? '未知错误') . "</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ 输出不是有效的JSON</p>";
            echo "<p>JSON错误: " . json_last_error_msg() . "</p>";
            
            // 检查是否包含PHP错误
            if (strpos($output, 'Fatal error') !== false || 
                strpos($output, 'Parse error') !== false || 
                strpos($output, 'Warning') !== false ||
                strpos($output, 'Notice') !== false) {
                echo "<p style='color: red;'>❌ 输出包含PHP错误信息</p>";
            }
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

echo "<h2>🔧 修复建议</h2>";
echo "<p>根据上述测试结果进行相应修复。</p>";
echo "<p><a href='init_database.php'>🗄️ 初始化数据库</a></p>";
echo "<p><a href='simple_test.php'>🧪 简单测试</a></p>";
?>
