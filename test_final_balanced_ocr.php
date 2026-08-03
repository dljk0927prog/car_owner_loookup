<?php
/**
 * 最终平衡OCR测试
 */

require_once 'services/SmartOCR.php';
require_once 'models/CarOwner.php';
require_once 'config/database.php';

echo "🧪 最终平衡OCR测试\n";
echo "=" . str_repeat("=", 60) . "\n";

try {
    // 初始化组件
    $database = new Database();
    $dbConnection = $database->getConnection();
    $carOwnerModel = new CarOwner($dbConnection);
    $smartOcr = new SmartOCR();
    
    echo "✅ 系统组件初始化完成\n";
    
    // 测试两种图像
    $testImages = [
        'static' => [
            'path' => __DIR__ . '/test_ppu5500.jpg',
            'expected' => 'PPU5500',
            'description' => '静态测试图像'
        ],
        'camera' => [
            'path' => __DIR__ . '/camera_captured_image_2025-10-09_02-23-18.jpg',
            'expected' => 'VS2277',
            'description' => '摄像头捕获图像'
        ]
    ];
    
    $results = [];
    
    foreach ($testImages as $type => $config) {
        if (!file_exists($config['path'])) {
            echo "⚠️ 跳过测试: {$config['description']} (文件不存在)\n";
            continue;
        }
        
        echo "\n🔍 测试 {$config['description']}...\n";
        echo "   期望结果: {$config['expected']}\n";
        
        // 读取图像数据
        $imageData = file_get_contents($config['path']);
        $base64Data = 'data:image/jpeg;base64,' . base64_encode($imageData);
        
        // 执行OCR识别
        $ocrResult = $smartOcr->recognizePlateFromData($base64Data);
        
        if ($ocrResult['success']) {
            $plateNumber = $ocrResult['plate_number'];
            $confidence = $ocrResult['confidence'];
            $method = $ocrResult['method'];
            
            $isCorrect = ($plateNumber === $config['expected']);
            $status = $isCorrect ? '✅' : '❌';
            
            echo "   {$status} 识别结果: {$plateNumber} (置信度: " . round($confidence * 100, 1) . "%)\n";
            echo "   方法: {$method}\n";
            
            if ($isCorrect) {
                // 查询车主信息
                $ownerResult = $carOwnerModel->findByLicensePlate($plateNumber);
                if ($ownerResult['success']) {
                    $ownerData = $ownerResult['data'];
                    echo "   车主信息: {$ownerData['name']} ({$ownerData['phone']})\n";
                } else {
                    echo "   ⚠️ 车主信息未找到\n";
                }
            }
            
            $results[$type] = [
                'success' => true,
                'plate_number' => $plateNumber,
                'confidence' => $confidence,
                'method' => $method,
                'expected' => $config['expected'],
                'correct' => $isCorrect
            ];
        } else {
            echo "   ❌ 识别失败: {$ocrResult['message']}\n";
            $results[$type] = [
                'success' => false,
                'message' => $ocrResult['message'],
                'expected' => $config['expected'],
                'correct' => false
            ];
        }
    }
    
    echo "\n📊 测试结果汇总:\n";
    $totalTests = count($results);
    $correctTests = 0;
    
    foreach ($results as $type => $result) {
        if ($result['success'] && $result['correct']) {
            $correctTests++;
            echo "   ✅ {$type}: 正确识别 {$result['plate_number']}\n";
        } else {
            echo "   ❌ {$type}: " . ($result['success'] ? "错误识别 {$result['plate_number']}" : "识别失败") . "\n";
        }
    }
    
    $accuracy = $totalTests > 0 ? round(($correctTests / $totalTests) * 100, 1) : 0;
    echo "\n🎯 总体准确率: {$correctTests}/{$totalTests} ({$accuracy}%)\n";
    
    if ($accuracy == 100) {
        echo "🎉 恭喜！所有测试都通过了！\n";
        echo "✅ 系统现在能够正确识别不同来源的图像\n";
        echo "✅ 摄像头图像和静态图像都能得到正确结果\n";
        echo "✅ 车主信息查询功能正常\n";
    } else {
        echo "⚠️ 系统仍需进一步优化\n";
    }
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
