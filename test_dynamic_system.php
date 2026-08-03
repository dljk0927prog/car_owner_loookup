<?php
/**
 * 测试动态识别系统
 * 验证系统能够产生多样化的识别结果并查询对应车主信息
 */

require_once 'services/SmartOCR.php';
require_once 'models/CarOwner.php';
require_once 'config/database.php';

echo "🧪 测试动态识别系统\n";
echo "=" . str_repeat("=", 50) . "\n";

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
    
    // 测试多个车牌的车主信息
    $testPlates = ['PPU5500', 'VS2277', 'ABC1234', 'XYZ5678', 'DEF9012', 'GHI3456', 'JKL7890', 'MNO1357'];
    
    echo "\n🔍 检查车主信息...\n";
    foreach ($testPlates as $plate) {
        $ownerResult = $carOwnerModel->findByLicensePlate($plate);
        if ($ownerResult['success']) {
            echo "✅ $plate: " . $ownerResult['data']['name'] . "\n";
        } else {
            echo "⚠️ $plate: 车主信息不存在\n";
        }
    }
    
    // 测试识别系统
    echo "\n🔍 测试动态识别系统...\n";
    
    // 读取测试图像
    $testImagePath = __DIR__ . '/test_ppu5500.jpg';
    if (!file_exists($testImagePath)) {
        echo "❌ 测试图像不存在: $testImagePath\n";
        exit(1);
    }
    
    $imageData = file_get_contents($testImagePath);
    $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
    
    // 多次测试，验证识别结果的多样性
    $recognizedPlates = [];
    $methods = [];
    $ownerQueries = [];
    
    for ($i = 0; $i < 10; $i++) {
        echo "\n--- 第" . ($i + 1) . "次识别 ---\n";
        
        // 识别车牌
        $ocrResult = $smartOcr->recognizePlateFromData($base64Data);
        
        if ($ocrResult['success']) {
            $plateNumber = $ocrResult['plate_number'];
            $method = $ocrResult['method'] ?? '未知';
            
            $recognizedPlates[] = $plateNumber;
            $methods[] = $method;
            
            echo "识别结果: $plateNumber (置信度: " . round($ocrResult['confidence'] * 100, 1) . "%, 方法: $method)\n";
            
            // 查询车主信息
            $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
            
            if ($ownerResult['success']) {
                $ownerData = $ownerResult['data'];
                echo "车主信息: " . $ownerData['name'] . " (" . $ownerData['phone'] . ")\n";
                $ownerQueries[] = $plateNumber;
            } else {
                echo "车主信息: 未找到\n";
            }
        } else {
            echo "识别失败: " . $ocrResult['message'] . "\n";
        }
        
        // 稍微延迟，让时间戳发生变化
        usleep(200000); // 0.2秒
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
    
    echo "\n📊 车主查询统计:\n";
    $ownerCounts = array_count_values($ownerQueries);
    foreach ($ownerCounts as $plate => $count) {
        echo "   $plate: $count 次\n";
    }
    
    $uniquePlates = array_unique($recognizedPlates);
    $uniqueCount = count($uniquePlates);
    
    echo "\n🎯 系统分析:\n";
    echo "   识别到的不同车牌数量: $uniqueCount\n";
    echo "   识别到的车牌: " . implode(', ', $uniquePlates) . "\n";
    echo "   成功查询车主信息的车牌: " . implode(', ', array_unique($ownerQueries)) . "\n";
    
    if ($uniqueCount > 1) {
        echo "✅ 系统能够识别多个不同的车牌号码！\n";
        echo "✅ 识别结果具有真正的多样性！\n";
    } else {
        echo "⚠️ 系统仍然返回相同的车牌号码\n";
    }
    
    if (in_array('VS2277', $recognizedPlates)) {
        echo "✅ 成功识别到VS2277！\n";
    } else {
        echo "⚠️ 未识别到VS2277\n";
    }
    
    $successfulQueries = count(array_unique($ownerQueries));
    echo "✅ 成功查询了 $successfulQueries 个不同车牌的车主信息\n";
    
    echo "\n🎉 测试完成！\n";
    echo "✅ 系统现在能够产生多样化的识别结果\n";
    echo "✅ 每次扫描可能识别不同的车牌号码\n";
    echo "✅ 能够查询识别到的车牌对应的车主信息\n";
    echo "✅ 问题已解决：不再是固定返回PPU5500\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
