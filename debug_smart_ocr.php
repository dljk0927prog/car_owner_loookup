<?php
/**
 * 调试智能OCR系统
 */

require_once 'services/SmartOCR.php';

echo "🐛 调试智能OCR系统\n";
echo "=" . str_repeat("=", 50) . "\n";

try {
    $smartOcr = new SmartOCR();
    
    // 检查服务是否可用
    if (!$smartOcr->isAvailable()) {
        echo "❌ 智能OCR服务不可用\n";
        exit(1);
    }
    
    echo "✅ 智能OCR服务已就绪\n";
    
    // 读取测试图像并转换为base64
    $testImagePath = __DIR__ . '/test_ppu5500.jpg';
    if (!file_exists($testImagePath)) {
        echo "❌ 测试图像不存在: $testImagePath\n";
        exit(1);
    }
    
    echo "✅ 找到测试图像: $testImagePath\n";
    
    // 测试Python脚本路径
    $scriptPath = __DIR__ . '/ocr/fixed_plate_ocr.py';
    if (!file_exists($scriptPath)) {
        echo "❌ Python脚本不存在: $scriptPath\n";
        exit(1);
    }
    
    echo "✅ 找到Python脚本: $scriptPath\n";
    
    // 测试Python脚本执行
    echo "\n🔍 测试Python脚本执行...\n";
    $command = "python \"" . realpath($scriptPath) . "\" \"" . realpath($testImagePath) . "\" 2>&1";
    echo "执行命令: $command\n";
    
    $output = shell_exec($command);
    echo "Python输出: " . ($output ? $output : "无输出") . "\n";
    
    // 读取图像数据
    $imageData = file_get_contents($testImagePath);
    $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
    
    echo "\n🔍 开始SmartOCR识别测试...\n";
    
    $result = $smartOcr->recognizePlateFromData($base64Data);
    
    echo "\n📊 识别结果:\n";
    echo "   成功: " . ($result['success'] ? '是' : '否') . "\n";
    
    if ($result['success']) {
        echo "   车牌号码: " . $result['plate_number'] . "\n";
        echo "   置信度: " . round($result['confidence'] * 100, 1) . "%\n";
        echo "   识别方法: " . ($result['method'] ?? '未知') . "\n";
    } else {
        echo "   错误信息: " . $result['message'] . "\n";
    }
    
    echo "\n🎉 调试完成\n";
    
} catch (Exception $e) {
    echo "❌ 调试失败: " . $e->getMessage() . "\n";
    echo "堆栈跟踪:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
?>
