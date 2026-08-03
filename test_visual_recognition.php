<?php
/**
 * 测试视觉识别系统
 * 使用真实的测试图像进行识别
 */

echo "🧪 测试视觉车牌识别系统\n";
echo "=" . str_repeat("=", 50) . "\n";

// 检查测试图像是否存在
$testImagePath = __DIR__ . '/test_ppu5500.jpg';
if (!file_exists($testImagePath)) {
    echo "❌ 测试图像不存在: $testImagePath\n";
    echo "   请确保测试图像文件存在\n";
    exit(1);
}

echo "✅ 找到测试图像: $testImagePath\n";

// 检查Python脚本是否存在
$scriptPath = __DIR__ . '/ocr/visual_plate_ocr.py';
if (!file_exists($scriptPath)) {
    echo "❌ Python脚本不存在: $scriptPath\n";
    exit(1);
}

echo "✅ 找到Python脚本: $scriptPath\n";

// 执行Python脚本进行测试
echo "\n🔍 开始视觉识别测试...\n";

$command = "python \"$scriptPath\" \"$testImagePath\" 2>&1";
echo "执行命令: $command\n\n";

$output = shell_exec($command);

if (empty($output)) {
    echo "❌ Python脚本无输出\n";
    exit(1);
}

echo "📊 Python脚本输出:\n";
echo $output . "\n";

// 尝试解析JSON输出
$result = json_decode(trim($output), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo "⚠️ JSON解析失败: " . json_last_error_msg() . "\n";
    echo "原始输出: " . $output . "\n";
} else {
    echo "✅ JSON解析成功\n";
    echo "识别结果:\n";
    echo "   成功: " . ($result['success'] ? '是' : '否') . "\n";
    
    if ($result['success']) {
        echo "   车牌号码: " . $result['plate_number'] . "\n";
        echo "   置信度: " . ($result['confidence'] * 100) . "%\n";
        echo "   识别方法: " . ($result['method'] ?? '未知') . "\n";
    } else {
        echo "   错误信息: " . $result['message'] . "\n";
    }
}

echo "\n🎉 测试完成\n";
?>
