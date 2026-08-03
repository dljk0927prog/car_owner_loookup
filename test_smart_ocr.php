<?php
/**
 * 测试智能OCR识别系统
 */

require_once 'services/SmartOCR.php';

echo "🧪 测试智能OCR识别系统\n";
echo "=" . str_repeat("=", 50) . "\n";

try {
    $smartOcr = new SmartOCR();
    
    // 检查服务是否可用
    if (!$smartOcr->isAvailable()) {
        echo "❌ 智能OCR服务不可用\n";
        echo "   请确保 visual_plate_ocr.py 脚本存在\n";
        exit(1);
    }
    
    echo "✅ 智能OCR服务已就绪\n";
    
    // 测试图像数据（模拟base64数据）
    $testImageData = 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A';
    
    echo "\n🔍 开始测试图像识别...\n";
    
    $result = $smartOcr->recognizePlateFromData($testImageData);
    
    echo "\n📊 识别结果:\n";
    echo "   成功: " . ($result['success'] ? '是' : '否') . "\n";
    
    if ($result['success']) {
        echo "   车牌号码: " . $result['plate_number'] . "\n";
        echo "   置信度: " . ($result['confidence'] * 100) . "%\n";
        echo "   识别方法: " . ($result['method'] ?? '未知') . "\n";
    } else {
        echo "   错误信息: " . $result['message'] . "\n";
    }
    
    echo "\n✅ 测试完成\n";
    
} catch (Exception $e) {
    echo "❌ 测试失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>
