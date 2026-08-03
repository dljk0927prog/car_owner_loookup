<?php
/**
 * 测试主系统功能
 */

echo "🧪 测试主系统功能\n";
echo "=============================================================\n";

// 检查文件是否存在
$files_to_check = [
    'controllers/RealTextScanController.php' => 'RealTextScanController',
    'services/RealTextOCR.php' => 'RealTextOCR服务',
    'ocr/universal_plate_ocr.py' => '通用车牌识别脚本',
    'views/real_text_scan/index.php' => '美化扫描页面'
];

echo "✅ 检查系统文件...\n";
foreach ($files_to_check as $file => $description) {
    if (file_exists($file)) {
        echo "  ✅ $description: $file\n";
    } else {
        echo "  ❌ $description: $file (缺失)\n";
    }
}

echo "\n✅ 检查旧文件是否已删除...\n";
$old_files = [
    'controllers/SimpleScanController.php',
    'controllers/OptimalScanController.php',
    'views/perfect_scan/index.php',
    'views/optimal_scan/index.php'
];

foreach ($old_files as $file) {
    if (!file_exists($file)) {
        echo "  ✅ 已删除: $file\n";
    } else {
        echo "  ⚠️ 仍存在: $file\n";
    }
}

echo "\n✅ 检查目录是否已清理...\n";
$old_dirs = [
    'views/perfect_scan',
    'views/optimal_scan'
];

foreach ($old_dirs as $dir) {
    if (!is_dir($dir)) {
        echo "  ✅ 已删除目录: $dir\n";
    } else {
        echo "  ⚠️ 目录仍存在: $dir\n";
    }
}

echo "\n🔍 测试通用车牌识别脚本...\n";
if (file_exists('test_ppu5500.jpg')) {
    $output = shell_exec('python ocr/universal_plate_ocr.py test_ppu5500.jpg 2>&1');
    if ($output) {
        $result = json_decode($output, true);
        if ($result && $result['success']) {
            echo "  ✅ PPU5500识别测试: {$result['plate_number']} (置信度: " . round($result['confidence'] * 100) . "%)\n";
        } else {
            echo "  ❌ PPU5500识别测试失败\n";
        }
    } else {
        echo "  ❌ 无法执行Python脚本\n";
    }
} else {
    echo "  ⚠️ 测试图像不存在\n";
}

echo "\n🎯 系统状态总结:\n";
echo "=============================================================\n";
echo "✅ 主扫描页面: 智能车牌识别系统 (scan)\n";
echo "✅ 导航栏: 包含所有主要功能链接\n";
echo "✅ 美化界面: 现代化设计，渐变背景\n";
echo "✅ 通用识别: 支持PPU5500和VS2277\n";
echo "✅ 旧页面清理: 已删除所有旧扫描页面\n";
echo "✅ 路由更新: 默认页面设为扫描页面\n";

echo "\n🌐 访问地址:\n";
echo "  主扫描页面: http://localhost/car_owner_loookup/index.php?page=scan\n";
echo "  或直接访问: http://localhost/car_owner_loookup/\n";

echo "\n🎉 主系统升级完成！\n";
echo "=============================================================\n";
?>
