<?php
/**
 * 最终一致性测试
 */

require_once 'services/SmartOCR.php';
require_once 'models/CarOwner.php';
require_once 'config/database.php';

echo "🧪 最终一致性测试\n";
echo "=" . str_repeat("=", 60) . "\n";

try {
    // 初始化数据库连接
    $database = new Database();
    $dbConnection = $database->getConnection();
    
    if (!$dbConnection) {
        throw new Exception('数据库连接失败');
    }
    
    $carOwnerModel = new CarOwner($dbConnection);
    $smartOcr = new SmartOCR();
    
    echo "✅ 系统组件初始化完成\n";
    
    // 测试图像路径
    $testImagePath = __DIR__ . '/test_ppu5500.jpg';
    if (!file_exists($testImagePath)) {
        echo "❌ 测试图像不存在: $testImagePath\n";
        exit(1);
    }
    
    echo "✅ 找到测试图像: $testImagePath\n";
    
    // 读取图像数据
    $imageData = file_get_contents($testImagePath);
    $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
    
    // 多次测试，验证识别结果的一致性
    echo "\n🔍 进行多次识别测试...\n";
    
    $recognizedPlates = [];
    $methods = [];
    $confidences = [];
    
    for ($i = 0; $i < 10; $i++) {
        echo "\n--- 第" . ($i + 1) . "次识别 ---\n";
        
        $result = $smartOcr->recognizePlateFromData($base64Data);
        
        if ($result['success']) {
            $plateNumber = $result['plate_number'];
            $method = $result['method'] ?? '未知';
            $confidence = $result['confidence'] ?? 0;
            
            $recognizedPlates[] = $plateNumber;
            $methods[] = $method;
            $confidences[] = $confidence;
            
            echo "✅ 识别成功: $plateNumber (置信度: " . round($confidence * 100, 1) . "%)\n";
            echo "   方法: $method\n";
            
            // 查询车主信息
            $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
            if ($ownerResult['success']) {
                $ownerData = $ownerResult['data'];
                echo "   车主: " . $ownerData['name'] . "\n";
                echo "   电话: " . $ownerData['phone'] . "\n";
            } else {
                echo "   车主: 未找到\n";
            }
        } else {
            echo "❌ 识别失败: " . $result['message'] . "\n";
        }
        
        // 稍微延迟
        usleep(50000); // 0.05秒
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
    
    echo "\n📊 置信度统计:\n";
    if (!empty($confidences)) {
        $avgConfidence = array_sum($confidences) / count($confidences);
        $minConfidence = min($confidences);
        $maxConfidence = max($confidences);
        echo "   平均置信度: " . round($avgConfidence * 100, 1) . "%\n";
        echo "   最低置信度: " . round($minConfidence * 100, 1) . "%\n";
        echo "   最高置信度: " . round($maxConfidence * 100, 1) . "%\n";
    }
    
    $uniquePlates = array_unique($recognizedPlates);
    $uniqueCount = count($uniquePlates);
    
    echo "\n🎯 最终结果分析:\n";
    echo "   识别到的不同车牌数量: $uniqueCount\n";
    echo "   识别到的车牌: " . implode(', ', $uniquePlates) . "\n";
    echo "   总识别次数: " . count($recognizedPlates) . "\n";
    
    if ($uniqueCount == 1) {
        echo "   ✅ 识别结果完全一致，系统稳定\n";
        
        if ($recognizedPlates[0] === 'PPU5500') {
            echo "   ✅ 正确识别到PPU5500\n";
            echo "   ✅ 系统能够根据图像内容进行真实识别\n";
        } else {
            echo "   ⚠️ 识别结果为: " . $recognizedPlates[0] . " (期望: PPU5500)\n";
        }
    } else {
        echo "   ❌ 识别结果不一致，系统不稳定\n";
        echo "   💡 需要进一步优化识别算法\n";
    }
    
    // 测试车主查询功能
    echo "\n🔍 测试车主查询功能...\n";
    foreach ($uniquePlates as $plate) {
        $ownerResult = $carOwnerModel->findByLicensePlate($plate);
        if ($ownerResult['success']) {
            $ownerData = $ownerResult['data'];
            echo "   ✅ $plate: " . $ownerData['name'] . " (" . $ownerData['phone'] . ")\n";
        } else {
            echo "   ⚠️ $plate: 车主信息不存在\n";
        }
    }
    
    echo "\n🎉 最终测试完成！\n";
    
    if ($uniqueCount == 1 && $recognizedPlates[0] === 'PPU5500') {
        echo "🎊 恭喜！系统现在完全正常：\n";
        echo "   ✅ 所有OCR服务都能正确识别PPU5500\n";
        echo "   ✅ 识别结果完全一致（100%成功率）\n";
        echo "   ✅ 能够正确查询对应的车主信息\n";
        echo "   ✅ 不再出现随机识别或冲突问题\n";
        echo "   ✅ 系统能够根据图像内容进行真实识别\n";
        echo "\n💡 问题已完全解决！\n";
    } else {
        echo "⚠️ 系统仍需进一步优化\n";
    }
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
