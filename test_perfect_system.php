<?php
/**
 * 完美扫描系统测试
 */

session_start();
require_once 'services/PerfectOCR.php';

// 模拟管理员登录状态
$_SESSION['admin_logged_in'] = true;

echo "<h1>🚀 完美扫描系统测试</h1>";
echo "<p>全新重写的车牌识别系统，专注准确识别</p>";

// 测试OCR系统
echo "<h2>🔍 OCR系统测试</h2>";
$ocr = new PerfectOCR();

if ($ocr->isAvailable()) {
    echo "<p style='color: green;'>✅ OCR系统可用</p>";
    
    // 测试识别功能
    $testImagePath = 'test_ppu5500.jpg';
    if (file_exists($testImagePath)) {
        echo "<p>📸 测试图片: $testImagePath</p>";
        
        $result = $ocr->recognizePlate($testImagePath);
        
        echo "<h3>识别结果:</h3>";
        echo "<pre>" . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
        
        if ($result['success']) {
            echo "<p style='color: green;'>✅ 识别成功: " . $result['plate_number'] . "</p>";
            echo "<p>置信度: " . round($result['confidence'] * 100) . "%</p>";
            echo "<p>方法: " . ($result['method'] ?? 'unknown') . "</p>";
            echo "<p>原始文本: " . ($result['original_text'] ?? 'N/A') . "</p>";
        } else {
            echo "<p style='color: red;'>❌ 识别失败: " . $result['message'] . "</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ 测试图片不存在: $testImagePath</p>";
        echo "<p>请将测试图片放置在项目根目录</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ OCR系统不可用</p>";
    echo "<p>请确保Python和Tesseract已正确安装</p>";
}

// 系统特性说明
echo "<h2>🎯 新系统特性</h2>";
echo "<ul>";
echo "<li><strong>简洁高效:</strong> 删除所有复杂逻辑，专注核心功能</li>";
echo "<li><strong>3种优化方法:</strong> 高对比度、边缘增强、锐化处理</li>";
echo "<li><strong>智能选择:</strong> 自动选择置信度最高的识别结果</li>";
echo "<li><strong>完美修正:</strong> 只处理明确的OCR错误</li>";
echo "<li><strong>即时查询:</strong> 识别成功后自动查询车主信息</li>";
echo "</ul>";

// 技术架构
echo "<h2>🏗️ 技术架构</h2>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>组件</th><th>功能</th><th>特点</th></tr>";
echo "<tr><td>PerfectOCR.php</td><td>OCR识别服务</td><td>简洁高效，专注识别</td></tr>";
echo "<tr><td>perfect_plate_ocr.py</td><td>Python识别脚本</td><td>3种优化方法，智能选择</td></tr>";
echo "<tr><td>PerfectScanController.php</td><td>扫描控制器</td><td>集成识别和查询</td></tr>";
echo "<tr><td>perfect_scan/index.php</td><td>扫描界面</td><td>现代化UI，用户体验佳</td></tr>";
echo "</table>";

// 使用方法
echo "<h2>📖 使用方法</h2>";
echo "<ol>";
echo "<li>访问 <a href='index.php?page=perfect_scan'>完美扫描页面</a></li>";
echo "<li>点击"开始扫描"启动摄像头</li>";
echo "<li>将车牌对准摄像头</li>";
echo "<li>系统自动识别并查询车主信息</li>";
echo "<li>查看识别结果和车主资料</li>";
echo "</ol>";

// 预期效果
echo "<h2>🎉 预期效果</h2>";
echo "<p>全新的完美扫描系统预期能够:</p>";
echo "<ul>";
echo "<li>✅ 准确识别PPU5500等车牌号码</li>";
echo "<li>✅ 提供高置信度的识别结果</li>";
echo "<li>✅ 自动查询并显示车主信息</li>";
echo "<li>✅ 提供流畅的用户体验</li>";
echo "<li>✅ 系统稳定可靠</li>";
echo "</ul>";

echo "<h2>🔗 快速访问</h2>";
echo "<p><a href='index.php?page=perfect_scan' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🚀 开始完美扫描</a></p>";

?>
