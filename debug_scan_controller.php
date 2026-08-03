<?php
/**
 * 调试扫描控制器
 */

// 启用错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 禁用缓存
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_start();

require_once 'services/SmartOCR.php';
require_once 'models/CarOwner.php';
require_once 'config/database.php';

echo "🧪 调试扫描控制器\n";
echo "=" . str_repeat("=", 60) . "\n";

try {
    // 模拟登录状态
    $_SESSION['admin_logged_in'] = true;
    
    // 初始化组件
    $database = new Database();
    $dbConnection = $database->getConnection();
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
    
    echo "\n🔍 开始OCR识别...\n";
    
    // 执行OCR识别
    $ocrResult = $smartOcr->recognizePlateFromData($base64Data);
    
    echo "📊 OCR识别结果:\n";
    echo "   成功: " . ($ocrResult['success'] ? '是' : '否') . "\n";
    if ($ocrResult['success']) {
        echo "   车牌号: " . $ocrResult['plate_number'] . "\n";
        echo "   置信度: " . round(($ocrResult['confidence'] ?? 0) * 100, 1) . "%\n";
        echo "   方法: " . ($ocrResult['method'] ?? '未知') . "\n";
        
        $plateNumber = $ocrResult['plate_number'];
        
        // 查询车主信息
        echo "\n🔍 查询车主信息...\n";
        $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
        
        echo "📊 车主查询结果:\n";
        echo "   成功: " . ($ownerResult['success'] ? '是' : '否') . "\n";
        if ($ownerResult['success']) {
            $ownerData = $ownerResult['data'];
            echo "   车主: " . $ownerData['name'] . "\n";
            echo "   电话: " . $ownerData['phone'] . "\n";
        }
        
        // 构建最终响应
        $response = [
            'success' => true,
            'recognition_content' => $plateNumber,
            'confidence' => $ocrResult['confidence'],
            'method' => $ocrResult['method'],
            'owner_data' => $ownerResult['success'] ? $ownerResult['data'] : null
        ];
        
        echo "\n📊 最终响应:\n";
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        
    } else {
        echo "   错误: " . $ocrResult['message'] . "\n";
    }
    
    echo "\n🎉 调试完成！\n";
    
} catch (Exception $e) {
    echo "❌ 调试失败: " . $e->getMessage() . "\n";
    echo "错误堆栈:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
?>
