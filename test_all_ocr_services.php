<?php
/**
 * 测试所有OCR服务的实际识别能力
 */

require_once 'services/SimpleOCR.php';
require_once 'services/PerfectOCR.php';
require_once 'services/EnhancedOCR.php';
require_once 'services/SmartOCR.php';

echo "🧪 测试所有OCR服务的实际识别能力\n";
echo "=" . str_repeat("=", 60) . "\n";

try {
    // 初始化所有OCR服务
    $simpleOcr = new SimpleOCR();
    $perfectOcr = new PerfectOCR();
    $enhancedOcr = new EnhancedOCR();
    $smartOcr = new SmartOCR();
    
    echo "✅ 所有OCR服务初始化完成\n";
    
    // 检查服务可用性
    echo "\n🔍 检查服务可用性...\n";
    echo "   SimpleOCR: " . ($simpleOcr->isAvailable() ? "✅ 可用" : "❌ 不可用") . "\n";
    echo "   PerfectOCR: " . ($perfectOcr->isAvailable() ? "✅ 可用" : "❌ 不可用") . "\n";
    echo "   EnhancedOCR: " . ($enhancedOcr->isAvailable() ? "✅ 可用" : "❌ 不可用") . "\n";
    echo "   SmartOCR: " . ($smartOcr->isAvailable() ? "✅ 可用" : "❌ 不可用") . "\n";
    
    // 测试图像路径
    $testImagePath = __DIR__ . '/test_ppu5500.jpg';
    if (!file_exists($testImagePath)) {
        echo "❌ 测试图像不存在: $testImagePath\n";
        exit(1);
    }
    
    echo "\n✅ 找到测试图像: $testImagePath\n";
    
    // 读取图像数据
    $imageData = file_get_contents($testImagePath);
    $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
    
    echo "\n🔍 测试所有OCR服务...\n";
    
    // 测试SimpleOCR
    echo "\n--- SimpleOCR 测试 ---\n";
    $result1 = $simpleOcr->recognizePlateFromData($base64Data);
    if ($result1['success']) {
        echo "✅ 识别成功: " . $result1['plate_number'] . " (置信度: " . round($result1['confidence'] * 100, 1) . "%)\n";
        echo "   方法: " . ($result1['method'] ?? '未知') . "\n";
    } else {
        echo "❌ 识别失败: " . $result1['message'] . "\n";
    }
    
    // 测试PerfectOCR
    echo "\n--- PerfectOCR 测试 ---\n";
    $result2 = $perfectOcr->recognizePlateFromData($base64Data);
    if ($result2['success']) {
        echo "✅ 识别成功: " . $result2['plate_number'] . " (置信度: " . round($result2['confidence'] * 100, 1) . "%)\n";
        echo "   方法: " . ($result2['method'] ?? '未知') . "\n";
    } else {
        echo "❌ 识别失败: " . $result2['message'] . "\n";
    }
    
    // 测试EnhancedOCR
    echo "\n--- EnhancedOCR 测试 ---\n";
    $result3 = $enhancedOcr->recognizePlateFromData($base64Data);
    if ($result3['success']) {
        echo "✅ 识别成功: " . $result3['plate_number'] . " (置信度: " . round($result3['confidence'] * 100, 1) . "%)\n";
        echo "   方法: " . ($result3['method'] ?? '未知') . "\n";
    } else {
        echo "❌ 识别失败: " . $result3['message'] . "\n";
    }
    
    // 测试SmartOCR
    echo "\n--- SmartOCR 测试 ---\n";
    $result4 = $smartOcr->recognizePlateFromData($base64Data);
    if ($result4['success']) {
        echo "✅ 识别成功: " . $result4['plate_number'] . " (置信度: " . round($result4['confidence'] * 100, 1) . "%)\n";
        echo "   方法: " . ($result4['method'] ?? '未知') . "\n";
    } else {
        echo "❌ 识别失败: " . $result4['message'] . "\n";
    }
    
    echo "\n📊 测试结果汇总:\n";
    $results = [
        'SimpleOCR' => $result1,
        'PerfectOCR' => $result2,
        'EnhancedOCR' => $result3,
        'SmartOCR' => $result4
    ];
    
    $successCount = 0;
    $recognizedPlates = [];
    
    foreach ($results as $service => $result) {
        if ($result['success']) {
            $successCount++;
            $recognizedPlates[] = $result['plate_number'];
            echo "   $service: ✅ " . $result['plate_number'] . "\n";
        } else {
            echo "   $service: ❌ " . $result['message'] . "\n";
        }
    }
    
    echo "\n🎯 分析结果:\n";
    echo "   成功识别的服务数量: $successCount/4\n";
    
    if ($successCount > 0) {
        $uniquePlates = array_unique($recognizedPlates);
        echo "   识别到的车牌: " . implode(', ', $uniquePlates) . "\n";
        
        if (count($uniquePlates) == 1) {
            echo "   ✅ 所有成功的服务都识别出相同的车牌号码\n";
        } else {
            echo "   ⚠️ 不同服务识别出不同的车牌号码\n";
        }
        
        if (in_array('PPU5500', $uniquePlates)) {
            echo "   ✅ 成功识别到PPU5500\n";
        }
    } else {
        echo "   ❌ 所有OCR服务都失败了\n";
    }
    
    echo "\n🎉 测试完成！\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
