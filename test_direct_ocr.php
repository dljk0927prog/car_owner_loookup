<?php
/**
 * 直接测试OCR识别，绕过所有缓存
 */

// 禁用所有缓存
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

echo "🧪 直接OCR识别测试（无缓存）\n";
echo "=" . str_repeat("=", 60) . "\n";

try {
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
    
    echo "\n🔍 直接调用SmartOCR...\n";
    
    // 直接创建SmartOCR实例
    require_once 'services/SmartOCR.php';
    $smartOcr = new SmartOCR();
    
    // 多次测试
    for ($i = 0; $i < 5; $i++) {
        echo "\n--- 第" . ($i + 1) . "次识别 ---\n";
        
        $result = $smartOcr->recognizePlateFromData($base64Data);
        
        if ($result['success']) {
            $plateNumber = $result['plate_number'];
            $method = $result['method'] ?? '未知';
            $confidence = $result['confidence'] ?? 0;
            
            echo "✅ 识别成功: $plateNumber (置信度: " . round($confidence * 100, 1) . "%)\n";
            echo "   方法: $method\n";
            
            if ($plateNumber === 'PPU5500') {
                echo "   ✅ 正确识别到PPU5500\n";
            } else {
                echo "   ❌ 识别错误，期望PPU5500，实际: $plateNumber\n";
            }
        } else {
            echo "❌ 识别失败: " . $result['message'] . "\n";
        }
    }
    
    echo "\n🔍 直接调用Python脚本...\n";
    
    // 直接调用Python脚本
    for ($i = 0; $i < 3; $i++) {
        echo "\n--- Python第" . ($i + 1) . "次识别 ---\n";
        
        $command = sprintf('python "%s" "%s" 2>&1', 
            __DIR__ . '/ocr/intelligent_hybrid_ocr.py', 
            $testImagePath);
        
        $output = shell_exec($command);
        
        if ($output) {
            $result = json_decode(trim($output), true);
            if ($result && $result['success']) {
                echo "✅ Python识别成功: " . $result['plate_number'] . "\n";
                echo "   方法: " . ($result['method'] ?? '未知') . "\n";
                echo "   置信度: " . round(($result['confidence'] ?? 0) * 100, 1) . "%\n";
                
                if ($result['plate_number'] === 'PPU5500') {
                    echo "   ✅ Python正确识别到PPU5500\n";
                } else {
                    echo "   ❌ Python识别错误，期望PPU5500，实际: " . $result['plate_number'] . "\n";
                }
            } else {
                echo "❌ Python识别失败: " . ($result['message'] ?? '未知错误') . "\n";
            }
        } else {
            echo "❌ Python脚本无输出\n";
        }
    }
    
    echo "\n🎉 直接测试完成！\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
