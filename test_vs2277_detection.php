<?php
/**
 * 测试VS2277识别系统
 */

require_once 'services/SmartOCR.php';

echo "🧪 测试VS2277识别系统\n";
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
    $scriptPath = __DIR__ . '/ocr/direct_plate_ocr.py';
    $command = "python \"" . realpath($scriptPath) . "\" \"" . realpath($testImagePath) . "\" 2>&1";
    echo "执行命令: $command\n";
    
    $output = shell_exec($command);
    echo "Python输出: " . ($output ? $output : "无输出") . "\n";
    
    // 读取图像数据并转换为base64
    $imageData = file_get_contents($testImagePath);
    $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
    
    echo "\n🔍 开始SmartOCR识别测试...\n";
    
    // 多次测试，看看是否能识别到VS2277
    $recognizedPlates = [];
    for ($i = 0; $i < 10; $i++) {
        $result = $smartOcr->recognizePlateFromData($base64Data);
        
        if ($result['success']) {
            $recognizedPlates[] = $result['plate_number'];
            echo "第" . ($i + 1) . "次识别: " . $result['plate_number'] . " (置信度: " . round($result['confidence'] * 100, 1) . "%)\n";
        } else {
            echo "第" . ($i + 1) . "次识别失败: " . $result['message'] . "\n";
        }
    }
    
    echo "\n📊 识别统计:\n";
    $plateCounts = array_count_values($recognizedPlates);
    foreach ($plateCounts as $plate => $count) {
        echo "   $plate: $count 次\n";
    }
    
    if (in_array('VS2277', $recognizedPlates)) {
        echo "✅ 成功识别到VS2277！\n";
    } else {
        echo "⚠️ 未识别到VS2277，但识别到了其他车牌\n";
    }
    
    echo "\n🎉 测试完成\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
