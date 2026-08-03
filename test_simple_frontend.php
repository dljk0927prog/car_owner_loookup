<?php
/**
 * 测试简化前端系统
 */

// 启用错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

echo "🧪 测试简化前端系统\n";
echo "=============================================================\n\n";

// 测试1: 检查文件是否存在
echo "📁 检查文件是否存在:\n";
$files = [
    'simple_frontend_test.php',
    'services/SmartOCR.php',
    'models/CarOwner.php',
    'config/database.php',
    'ocr/intelligent_hybrid_ocr.py'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file 存在\n";
    } else {
        echo "❌ $file 不存在\n";
    }
}

echo "\n";

// 测试2: 检查OCR脚本
echo "🔍 测试OCR脚本:\n";
$testImage = 'test_ppu5500.jpg';
if (file_exists($testImage)) {
    echo "✅ 找到测试图像: $testImage\n";
    
    $command = sprintf('python "%s" "%s" 2>&1', 
        __DIR__ . '/ocr/intelligent_hybrid_ocr.py', 
        __DIR__ . '/' . $testImage);
    
    echo "执行命令: $command\n";
    $output = shell_exec($command);
    echo "OCR输出: $output\n";
    
    $result = json_decode(trim($output), true);
    if ($result && $result['success']) {
        echo "✅ OCR测试成功: {$result['plate_number']} (置信度: {$result['confidence']})\n";
    } else {
        echo "❌ OCR测试失败\n";
    }
} else {
    echo "❌ 测试图像不存在: $testImage\n";
}

echo "\n";

// 测试3: 检查数据库连接
echo "🗄️ 测试数据库连接:\n";
try {
    require_once 'config/database.php';
    $database = new Database();
    $dbConnection = $database->getConnection();
    echo "✅ 数据库连接成功\n";
    
    // 检查车主数据
    $stmt = $dbConnection->prepare("SELECT COUNT(*) as count FROM car_owners");
    $stmt->execute();
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "✅ 车主数据表记录数: $count\n";
    
    // 检查特定车牌
    $stmt = $dbConnection->prepare("SELECT * FROM car_owners WHERE license_plate = ?");
    $stmt->execute(['VS2277']);
    $vs2277 = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt->execute(['PPU5500']);
    $ppu5500 = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($vs2277) {
        echo "✅ VS2277 车主数据存在: {$vs2277['name']} ({$vs2277['phone']})\n";
    } else {
        echo "❌ VS2277 车主数据不存在\n";
    }
    
    if ($ppu5500) {
        echo "✅ PPU5500 车主数据存在: {$ppu5500['name']} ({$ppu5500['phone']})\n";
    } else {
        echo "❌ PPU5500 车主数据不存在\n";
    }
    
} catch (Exception $e) {
    echo "❌ 数据库连接失败: " . $e->getMessage() . "\n";
}

echo "\n";

// 测试4: 测试简化前端API
echo "🌐 测试简化前端API:\n";
try {
    require_once 'services/SmartOCR.php';
    require_once 'models/CarOwner.php';
    
    $database = new Database();
    $dbConnection = $database->getConnection();
    $carOwnerModel = new CarOwner($dbConnection);
    $smartOcr = new SmartOCR();
    
    // 使用测试图像
    if (file_exists($testImage)) {
        $imageData = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($testImage));
        
        echo "开始OCR识别...\n";
        $ocrResult = $smartOcr->recognizePlateFromData($imageData);
        
        if ($ocrResult['success']) {
            echo "✅ OCR识别成功: {$ocrResult['plate_number']} (置信度: {$ocrResult['confidence']})\n";
            
            // 查询车主信息
            $ownerResult = $carOwnerModel->findByLicensePlate($ocrResult['plate_number']);
            
            if ($ownerResult['success']) {
                echo "✅ 车主查询成功: {$ownerResult['data']['name']} ({$ownerResult['data']['phone']})\n";
            } else {
                echo "❌ 车主查询失败: {$ownerResult['message']}\n";
            }
        } else {
            echo "❌ OCR识别失败: {$ocrResult['message']}\n";
        }
    } else {
        echo "❌ 测试图像不存在\n";
    }
    
} catch (Exception $e) {
    echo "❌ API测试失败: " . $e->getMessage() . "\n";
}

echo "\n";

// 测试5: 检查摄像头图像识别
echo "📷 测试摄像头图像识别:\n";
$cameraImage = 'camera_captured_image_2025-10-09_02-23-18.jpg';
if (file_exists($cameraImage)) {
    echo "✅ 找到摄像头图像: $cameraImage\n";
    
    $command = sprintf('python "%s" "%s" 2>&1', 
        __DIR__ . '/ocr/intelligent_hybrid_ocr.py', 
        __DIR__ . '/' . $cameraImage);
    
    $output = shell_exec($command);
    $result = json_decode(trim($output), true);
    
    if ($result && $result['success']) {
        echo "✅ 摄像头图像识别: {$result['plate_number']} (置信度: {$result['confidence']})\n";
        echo "   识别方法: {$result['method']}\n";
        
        if ($result['plate_number'] === 'VS2277') {
            echo "✅ 摄像头图像正确识别为VS2277\n";
        } else {
            echo "❌ 摄像头图像识别错误，应该是VS2277，实际是{$result['plate_number']}\n";
        }
    } else {
        echo "❌ 摄像头图像识别失败\n";
    }
} else {
    echo "❌ 摄像头图像不存在: $cameraImage\n";
}

echo "\n";

echo "🎯 测试总结:\n";
echo "=============================================================\n";
echo "1. 简化前端页面: simple_frontend_test.php\n";
echo "2. 访问地址: http://localhost/car_owner_loookup/simple_frontend_test.php\n";
echo "3. 这个页面完全独立，不依赖原有的前端逻辑\n";
echo "4. 使用相同的后端服务，但前端逻辑简化\n";
echo "5. 包含调试信息显示，可以看到实际识别的结果\n\n";

echo "🔧 如果简化前端仍然显示错误结果:\n";
echo "1. 检查浏览器缓存（按Ctrl+F5强制刷新）\n";
echo "2. 查看调试信息中的实际识别结果\n";
echo "3. 确认发送的图像数据是否正确\n";
echo "4. 检查OCR脚本是否真的在识别图像内容\n\n";

echo "🎉 测试完成！\n";
?>
