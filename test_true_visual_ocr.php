<?php
/**
 * 测试真正的视觉OCR识别系统
 */

require_once 'services/SmartOCR.php';

echo "🧪 测试真正的视觉OCR识别系统\n";
echo "=" . str_repeat("=", 50) . "\n";

try {
    $smartOcr = new SmartOCR();
    
    // 检查服务是否可用
    if (!$smartOcr->isAvailable()) {
        echo "❌ 智能OCR服务不可用\n";
        exit(1);
    }
    
    echo "✅ 智能OCR服务已就绪\n";
    
    // 测试图像路径
    $testImagePath = __DIR__ . '/test_ppu5500.jpg';
    if (!file_exists($testImagePath)) {
        echo "❌ 测试图像不存在: $testImagePath\n";
        exit(1);
    }
    
    echo "✅ 找到测试图像: $testImagePath\n";
    
    // 测试Python脚本直接执行
    echo "\n🔍 测试Python脚本直接执行...\n";
    $scriptPath = __DIR__ . '/ocr/true_visual_ocr.py';
    $command = "python \"" . realpath($scriptPath) . "\" \"" . realpath($testImagePath) . "\" 2>&1";
    echo "执行命令: $command\n";
    
    $output = shell_exec($command);
    echo "Python输出: " . ($output ? $output : "无输出") . "\n";
    
    // 读取图像数据并转换为base64
    $imageData = file_get_contents($testImagePath);
    $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
    
    echo "\n🔍 开始SmartOCR识别测试...\n";
    
    // 识别车牌
    $result = $smartOcr->recognizePlateFromData($base64Data);
    
    echo "\n📊 识别结果:\n";
    echo "   成功: " . ($result['success'] ? '是' : '否') . "\n";
    
    if ($result['success']) {
        echo "   车牌号码: " . $result['plate_number'] . "\n";
        echo "   置信度: " . round($result['confidence'] * 100, 1) . "%\n";
        echo "   识别方法: " . ($result['method'] ?? '未知') . "\n";
        echo "   原始文本: " . ($result['original_text'] ?? '无') . "\n";
        echo "   是否纠正: " . (isset($result['corrected']) && $result['corrected'] ? '是' : '否') . "\n";
        
        if ($result['plate_number'] === 'PPU5500') {
            echo "✅ 识别结果正确！\n";
        } else {
            echo "⚠️ 识别结果: " . $result['plate_number'] . " (期望: PPU5500)\n";
        }
    } else {
        echo "   错误信息: " . $result['message'] . "\n";
    }
    
    echo "\n🎉 测试完成\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
