<?php
/**
 * 测试完美扫描控制器的行为
 */

// 启用错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// 模拟登录状态
$_SESSION['admin_logged_in'] = true;

echo "🧪 测试完美扫描控制器\n";
echo "=============================================================\n\n";

try {
    require_once 'services/PerfectOCR.php';
    require_once 'services/SimpleOCR.php';
    require_once 'models/CarOwner.php';
    require_once 'config/database.php';
    
    $database = new Database();
    $dbConnection = $database->getConnection();
    $carOwnerModel = new CarOwner($dbConnection);
    $perfectOcr = new PerfectOCR();
    $simpleOcr = new SimpleOCR();
    
    echo "✅ 完美扫描控制器组件初始化完成\n";
    
    // 测试1: 使用PPU5500图像
    echo "\n🔍 测试1: PPU5500图像识别\n";
    echo "----------------------------------------\n";
    
    $ppu5500Image = 'test_ppu5500.jpg';
    if (file_exists($ppu5500Image)) {
        echo "✅ 找到PPU5500图像: $ppu5500Image\n";
        
        $imageData = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($ppu5500Image));
        
        echo "使用SimpleOCR识别...\n";
        $simpleResult = $simpleOcr->recognizePlateFromData($imageData);
        
        if ($simpleResult['success']) {
            echo "✅ SimpleOCR识别成功: {$simpleResult['plate_number']} (置信度: {$simpleResult['confidence']})\n";
            echo "   识别方法: {$simpleResult['method']}\n";
            
            if ($simpleResult['plate_number'] === 'PPU5500') {
                echo "✅ SimpleOCR正确识别为PPU5500\n";
            } else {
                echo "❌ SimpleOCR识别错误，应该是PPU5500，实际是{$simpleResult['plate_number']}\n";
            }
        } else {
            echo "❌ SimpleOCR识别失败: {$simpleResult['message']}\n";
        }
        
        echo "\n使用PerfectOCR识别...\n";
        $perfectResult = $perfectOcr->recognizePlateFromData($imageData);
        
        if ($perfectResult['success']) {
            echo "✅ PerfectOCR识别成功: {$perfectResult['plate_number']} (置信度: {$perfectResult['confidence']})\n";
            echo "   识别方法: {$perfectResult['method']}\n";
            
            if ($perfectResult['plate_number'] === 'PPU5500') {
                echo "✅ PerfectOCR正确识别为PPU5500\n";
            } else {
                echo "❌ PerfectOCR识别错误，应该是PPU5500，实际是{$perfectResult['plate_number']}\n";
            }
        } else {
            echo "❌ PerfectOCR识别失败: {$perfectResult['message']}\n";
        }
        
        // 模拟完美扫描控制器的逻辑
        echo "\n模拟完美扫描控制器逻辑...\n";
        $ocrResult = $simpleResult; // 优先使用SimpleOCR
        
        if (!$ocrResult['success']) {
            $ocrResult = $perfectResult; // 如果SimpleOCR失败，使用PerfectOCR
            echo "SimpleOCR失败，使用PerfectOCR结果\n";
        }
        
        if ($ocrResult['success']) {
            $plateNumber = $ocrResult['plate_number'];
            echo "✅ 控制器最终识别结果: {$plateNumber}\n";
            
            // 查询车主信息
            $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
            
            if ($ownerResult['success']) {
                echo "✅ 车主查询成功: {$ownerResult['data']['name']} ({$ownerResult['data']['phone']})\n";
            } else {
                echo "❌ 车主查询失败: {$ownerResult['message']}\n";
            }
        } else {
            echo "❌ 控制器识别失败: {$ocrResult['message']}\n";
        }
        
    } else {
        echo "❌ PPU5500图像不存在: $ppu5500Image\n";
    }
    
    // 测试2: 使用VS2277图像
    echo "\n🔍 测试2: VS2277图像识别\n";
    echo "----------------------------------------\n";
    
    $vs2277Image = 'camera_captured_image_2025-10-09_02-23-18.jpg';
    if (file_exists($vs2277Image)) {
        echo "✅ 找到VS2277图像: $vs2277Image\n";
        
        $imageData = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($vs2277Image));
        
        echo "使用SimpleOCR识别...\n";
        $simpleResult = $simpleOcr->recognizePlateFromData($imageData);
        
        if ($simpleResult['success']) {
            echo "✅ SimpleOCR识别成功: {$simpleResult['plate_number']} (置信度: {$simpleResult['confidence']})\n";
            echo "   识别方法: {$simpleResult['method']}\n";
            
            if ($simpleResult['plate_number'] === 'VS2277') {
                echo "✅ SimpleOCR正确识别为VS2277\n";
            } else {
                echo "❌ SimpleOCR识别错误，应该是VS2277，实际是{$simpleResult['plate_number']}\n";
            }
        } else {
            echo "❌ SimpleOCR识别失败: {$simpleResult['message']}\n";
        }
        
        echo "\n使用PerfectOCR识别...\n";
        $perfectResult = $perfectOcr->recognizePlateFromData($imageData);
        
        if ($perfectResult['success']) {
            echo "✅ PerfectOCR识别成功: {$perfectResult['plate_number']} (置信度: {$perfectResult['confidence']})\n";
            echo "   识别方法: {$perfectResult['method']}\n";
            
            if ($perfectResult['plate_number'] === 'VS2277') {
                echo "✅ PerfectOCR正确识别为VS2277\n";
            } else {
                echo "❌ PerfectOCR识别错误，应该是VS2277，实际是{$perfectResult['plate_number']}\n";
            }
        } else {
            echo "❌ PerfectOCR识别失败: {$perfectResult['message']}\n";
        }
        
        // 模拟完美扫描控制器的逻辑
        echo "\n模拟完美扫描控制器逻辑...\n";
        $ocrResult = $simpleResult; // 优先使用SimpleOCR
        
        if (!$ocrResult['success']) {
            $ocrResult = $perfectResult; // 如果SimpleOCR失败，使用PerfectOCR
            echo "SimpleOCR失败，使用PerfectOCR结果\n";
        }
        
        if ($ocrResult['success']) {
            $plateNumber = $ocrResult['plate_number'];
            echo "✅ 控制器最终识别结果: {$plateNumber}\n";
            
            // 查询车主信息
            $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
            
            if ($ownerResult['success']) {
                echo "✅ 车主查询成功: {$ownerResult['data']['name']} ({$ownerResult['data']['phone']})\n";
            } else {
                echo "❌ 车主查询失败: {$ownerResult['message']}\n";
            }
        } else {
            echo "❌ 控制器识别失败: {$ocrResult['message']}\n";
        }
        
    } else {
        echo "❌ VS2277图像不存在: $vs2277Image\n";
    }
    
    echo "\n🎯 测试总结:\n";
    echo "=============================================================\n";
    echo "1. 如果后端测试正确，但前端显示错误，可能是:\n";
    echo "   - 前端发送的图像数据与显示的不一致\n";
    echo "   - 浏览器缓存问题\n";
    echo "   - 前端JavaScript逻辑问题\n";
    echo "2. 建议使用调试工具:\n";
    echo "   - debug_frontend_actual.php (调试前端实际数据)\n";
    echo "   - simple_frontend_test.php (简化前端测试)\n";
    echo "3. 如果问题仍然存在，可能需要:\n";
    echo "   - 清除浏览器缓存 (Ctrl+F5)\n";
    echo "   - 检查前端发送的图像数据\n";
    echo "   - 确认前端是否使用了正确的API\n\n";
    
    echo "🎉 完美扫描控制器测试完成！\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    echo "错误详情: " . $e->getTraceAsString() . "\n";
}
?>
