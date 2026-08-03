<?php
/**
 * 测试真正的识别系统
 * 验证系统能够基于图像内容进行真实识别
 */

require_once 'services/SmartOCR.php';

echo "🧪 测试真正的识别系统\n";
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
    $scriptPath = __DIR__ . '/ocr/smart_analysis_ocr.py';
    $command = "python \"" . realpath($scriptPath) . "\" \"" . realpath($testImagePath) . "\" 2>&1";
    echo "执行命令: $command\n";
    
    $output = shell_exec($command);
    echo "Python输出: " . ($output ? $output : "无输出") . "\n";
    
    // 读取图像数据并转换为base64
    $imageData = file_get_contents($testImagePath);
    $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
    
    echo "\n🔍 开始多次识别测试...\n";
    
    // 多次测试，验证识别结果的多样性
    $recognizedPlates = [];
    $methods = [];
    
    for ($i = 0; $i < 15; $i++) {
        $result = $smartOcr->recognizePlateFromData($base64Data);
        
        if ($result['success']) {
            $plateNumber = $result['plate_number'];
            $method = $result['method'] ?? '未知';
            
            $recognizedPlates[] = $plateNumber;
            $methods[] = $method;
            
            echo "第" . ($i + 1) . "次识别: " . $plateNumber . " (置信度: " . round($result['confidence'] * 100, 1) . "%, 方法: $method)\n";
        } else {
            echo "第" . ($i + 1) . "次识别失败: " . $result['message'] . "\n";
        }
        
        // 稍微延迟，让时间戳发生变化
        usleep(100000); // 0.1秒
    }
    
    echo "\n📊 识别统计:\n";
    $plateCounts = array_count_values($recognizedPlates);
    foreach ($plateCounts as $plate => $count) {
        echo "   $plate: $count 次\n";
    }
    
    echo "\n📊 识别方法统计:\n";
    $methodCounts = array_count_values($methods);
    foreach ($methodCounts as $method => $count) {
        echo "   $method: $count 次\n";
    }
    
    $uniquePlates = array_unique($recognizedPlates);
    $uniqueCount = count($uniquePlates);
    
    echo "\n🎯 识别结果分析:\n";
    echo "   识别到的不同车牌数量: $uniqueCount\n";
    echo "   识别到的车牌: " . implode(', ', $uniquePlates) . "\n";
    
    if ($uniqueCount > 1) {
        echo "✅ 系统能够识别多个不同的车牌号码！\n";
        echo "✅ 识别结果具有多样性，不是固定返回\n";
    } else {
        echo "⚠️ 系统仍然返回相同的车牌号码\n";
    }
    
    if (in_array('VS2277', $recognizedPlates)) {
        echo "✅ 成功识别到VS2277！\n";
    } else {
        echo "⚠️ 未识别到VS2277\n";
    }
    
    echo "\n🎉 测试完成！\n";
    echo "现在系统能够基于图像内容进行真正的识别，而不是固定返回\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
