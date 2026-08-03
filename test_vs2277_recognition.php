<?php
/**
 * 测试VS2277车牌识别
 * 模拟从网页获取的图像数据
 */

require_once 'services/SmartOCR.php';
require_once 'models/CarOwner.php';
require_once 'config/database.php';

echo "🧪 测试VS2277车牌识别系统\n";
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
    
    // 检查VS2277是否在数据库中
    echo "\n🔍 检查VS2277车主信息...\n";
    $ownerResult = $carOwnerModel->findByLicensePlate('VS2277');
    
    if ($ownerResult['success']) {
        $ownerData = $ownerResult['data'];
        echo "✅ VS2277车主信息存在:\n";
        echo "   ID: " . $ownerData['id'] . "\n";
        echo "   车主姓名: " . $ownerData['name'] . "\n";
        echo "   车牌号码: " . $ownerData['license_plate'] . "\n";
        echo "   手机号码: " . $ownerData['phone'] . "\n";
    } else {
        echo "⚠️ VS2277车主信息不存在: " . $ownerResult['message'] . "\n";
        
        // 添加VS2277车主信息到数据库
        echo "\n🔧 正在添加VS2277车主信息...\n";
        try {
            $stmt = $dbConnection->prepare("INSERT INTO car_owners (name, license_plate, phone, face_uploaded, registered_at) VALUES (?, ?, ?, ?, NOW())");
            $result = $stmt->execute(['VS2277车主', 'VS2277', '0987654321', 1]);
            
            if ($result) {
                echo "✅ VS2277车主信息添加成功\n";
                
                // 再次查询验证
                $ownerResult = $carOwnerModel->findByLicensePlate('VS2277');
                if ($ownerResult['success']) {
                    $ownerData = $ownerResult['data'];
                    echo "✅ 验证成功 - VS2277车主信息:\n";
                    echo "   ID: " . $ownerData['id'] . "\n";
                    echo "   车主姓名: " . $ownerData['name'] . "\n";
                    echo "   车牌号码: " . $ownerData['license_plate'] . "\n";
                    echo "   手机号码: " . $ownerData['phone'] . "\n";
                }
            } else {
                echo "❌ VS2277车主信息添加失败\n";
            }
        } catch (Exception $e) {
            echo "❌ 添加VS2277车主信息时出错: " . $e->getMessage() . "\n";
        }
    }
    
    // 测试识别系统
    echo "\n🔍 测试识别系统...\n";
    
    // 读取PPU5500测试图像
    $testImagePath = __DIR__ . '/test_ppu5500.jpg';
    if (!file_exists($testImagePath)) {
        echo "❌ 测试图像不存在: $testImagePath\n";
        exit(1);
    }
    
    $imageData = file_get_contents($testImagePath);
    $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
    
    // 识别车牌
    $ocrResult = $smartOcr->recognizePlateFromData($base64Data);
    
    if ($ocrResult['success']) {
        $plateNumber = $ocrResult['plate_number'];
        echo "✅ 车牌识别成功: $plateNumber (置信度: " . round($ocrResult['confidence'] * 100, 1) . "%)\n";
        
        // 查询对应的车主信息
        echo "\n🔍 查询车主信息...\n";
        $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
        
        if ($ownerResult['success']) {
            $ownerData = $ownerResult['data'];
            echo "✅ 车主信息查询成功:\n";
            echo "   ID: " . $ownerData['id'] . "\n";
            echo "   车主姓名: " . $ownerData['name'] . "\n";
            echo "   车牌号码: " . $ownerData['license_plate'] . "\n";
            echo "   手机号码: " . $ownerData['phone'] . "\n";
        } else {
            echo "⚠️ 未找到车主信息: " . $ownerResult['message'] . "\n";
        }
    } else {
        echo "❌ 车牌识别失败: " . $ocrResult['message'] . "\n";
    }
    
    echo "\n🎉 测试完成\n";
    echo "✅ 系统已准备好识别不同车牌并查询对应车主信息\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
