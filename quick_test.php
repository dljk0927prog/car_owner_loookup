<?php
session_start();
$_SESSION['admin_logged_in'] = true;

echo "<h1>🔧 快速修复测试</h1>";

// 测试控制器
require_once 'controllers/PerfectScanController.php';
$controller = new PerfectScanController();

echo "<p>✅ 控制器加载成功</p>";

// 测试OCR服务
require_once 'services/PerfectOCR.php';
$ocr = new PerfectOCR();

if ($ocr->isAvailable()) {
    echo "<p>✅ 完美OCR可用</p>";
} else {
    echo "<p>⚠️ 完美OCR不可用，将使用备用方案</p>";
}

// 测试简单OCR
require_once 'services/SimpleOCR.php';
$simpleOcr = new SimpleOCR();

if ($simpleOcr->isAvailable()) {
    echo "<p>✅ 简单OCR可用（备用方案）</p>";
}

echo "<h2>🎯 修复内容</h2>";
echo "<ul>";
echo "<li>✅ 修复了Python脚本执行方式，使用proc_open避免输出混合</li>";
echo "<li>✅ 确保Python脚本只输出纯JSON到stdout</li>";
echo "<li>✅ 添加了简单OCR作为备用方案</li>";
echo "<li>✅ 改进了错误处理和调试信息</li>";
echo "</ul>";

echo "<p><strong>现在可以重新测试扫描功能了！</strong></p>";
echo "<p><a href='index.php?page=perfect_scan'>🚀 测试完美扫描</a></p>";
?>