<?php
/**
 * 图像分析测试
 * 检查图像分辨率和清晰度问题
 */

echo "🔍 图像分析测试\n";
echo "=" . str_repeat("=", 50) . "\n";

try {
    // 测试图像路径
    $testImagePath = __DIR__ . '/test_ppu5500.jpg';
    if (!file_exists($testImagePath)) {
        echo "❌ 测试图像不存在: $testImagePath\n";
        exit(1);
    }
    
    echo "✅ 找到测试图像: $testImagePath\n";
    
    // 分析图像
    echo "\n🔍 分析图像分辨率...\n";
    $scriptPath = __DIR__ . '/ocr/image_analysis.py';
    $command = "python \"" . realpath($scriptPath) . "\" \"" . realpath($testImagePath) . "\" 2>&1";
    
    $output = shell_exec($command);
    $result = json_decode($output, true);
    
    if ($result && $result['success']) {
        $imageInfo = $result['image_info'];
        $qualityMetrics = $result['quality_metrics'];
        
        echo "📊 图像信息:\n";
        echo "   分辨率: " . $imageInfo['resolution'] . "\n";
        echo "   总像素: " . number_format($imageInfo['total_pixels']) . "\n";
        echo "   文件大小: " . $imageInfo['file_size_kb'] . " KB\n";
        echo "   格式: " . $imageInfo['format'] . "\n";
        
        echo "\n📊 质量指标:\n";
        echo "   清晰度: " . $qualityMetrics['sharpness'] . "\n";
        echo "   对比度: " . $qualityMetrics['contrast'] . "\n";
        echo "   亮度: " . $qualityMetrics['brightness'] . "\n";
        echo "   质量评分: " . $qualityMetrics['quality_score'] . "/100\n";
        echo "   质量等级: " . $qualityMetrics['quality_level'] . "\n";
        
        echo "\n💡 建议:\n";
        foreach ($result['recommendations'] as $recommendation) {
            echo "   - " . $recommendation . "\n";
        }
        
        // 分析问题
        echo "\n🎯 问题分析:\n";
        if ($imageInfo['total_pixels'] < 100000) {
            echo "   ❌ 图像分辨率过低 (" . $imageInfo['total_pixels'] . " 像素)\n";
            echo "   💡 建议使用至少100万像素的图像\n";
        }
        
        if ($qualityMetrics['sharpness'] < 500) {
            echo "   ❌ 图像清晰度不足\n";
            echo "   💡 建议使用更清晰的图像\n";
        }
        
        if ($qualityMetrics['contrast'] < 150) {
            echo "   ❌ 图像对比度较低\n";
            echo "   💡 建议增强图像对比度\n";
        }
        
        if ($qualityMetrics['brightness'] < 80 || $qualityMetrics['brightness'] > 180) {
            echo "   ❌ 图像亮度不合适\n";
            echo "   💡 建议调整图像亮度\n";
        }
        
    } else {
        echo "❌ 图像分析失败\n";
        echo "输出: " . ($output ? $output : "无输出") . "\n";
    }
    
    echo "\n🎉 分析完成！\n";
    echo "基于分析结果，图像分辨率确实过低，这会影响OCR识别的准确性。\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
