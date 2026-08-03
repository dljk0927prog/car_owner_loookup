<?php
/**
 * 测试系统设置是否正确
 */

echo "=== 测试系统组件 ===\n\n";

// 测试1: 检查文件是否存在
echo "1. 检查核心文件...\n";
$files = [
    'controllers/RealTextScanController.php',
    'services/OptimizedRecognitionService.php',
    'services/RealTextOCR.php',
    'models/CarOwner.php',
    'config/database.php',
    'ocr/optimized_license_plate_ocr.py'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $size = filesize($file);
        echo "  ✅ $file ($size bytes)\n";
    } else {
        echo "  ❌ $file (不存在)\n";
    }
}

echo "\n2. 测试类加载...\n";

// 测试2: 尝试加载OptimizedRecognitionService
try {
    require_once 'services/OptimizedRecognitionService.php';
    echo "  ✅ OptimizedRecognitionService 加载成功\n";
    
    // 测试3: 尝试加载RealTextOCR
    require_once 'services/RealTextOCR.php';
    echo "  ✅ RealTextOCR 加载成功\n";
    
    // 测试4: 尝试实例化
    $service = new OptimizedRecognitionService();
    echo "  ✅ OptimizedRecognitionService 实例化成功\n";
    
} catch (Exception $e) {
    echo "  ❌ 错误: " . $e->getMessage() . "\n";
}

echo "\n3. 测试Python环境...\n";
exec('python --version 2>&1', $output, $return_code);
if ($return_code === 0) {
    echo "  ✅ Python: " . implode(' ', $output) . "\n";
} else {
    echo "  ❌ Python 未安装或未在PATH中\n";
}

exec('tesseract --version 2>&1', $output2, $return_code2);
if ($return_code2 === 0) {
    echo "  ✅ Tesseract: " . $output2[0] . "\n";
} else {
    echo "  ❌ Tesseract 未安装或未在PATH中\n";
}

echo "\n=== 测试完成 ===\n";
echo "\n如果所有项都显示 ✅，说明系统配置正确！\n";
echo "现在请访问: http://localhost/car_owner_loookup/index.php?page=scan\n";
?>





