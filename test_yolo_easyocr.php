<?php
/**
 * YOLOv8+EasyOCR 测试
 */

session_start();
$_SESSION['admin_logged_in'] = true;

echo "<h1>🚗 YOLOv8+EasyOCR 车牌识别测试</h1>";

echo "<h2>🎯 新功能特性</h2>";
echo "<ul>";
echo "<li>✅ <strong>YOLOv8目标检测</strong> - 精确定位车牌位置</li>";
echo "<li>✅ <strong>EasyOCR文字识别</strong> - 高精度字符识别</li>";
echo "<li>✅ <strong>透视校正</strong> - 自动校正倾斜车牌</li>";
echo "<li>✅ <strong>图像预处理</strong> - 增强对比度和清晰度</li>";
echo "<li>✅ <strong>置信度评估</strong> - 提供识别可信度</li>";
echo "<li>✅ <strong>多车牌支持</strong> - 同时处理多个车牌</li>";
echo "</ul>";

echo "<h2>🧪 测试识别服务</h2>";

try {
    // 测试增强OCR服务
    require_once 'services/EnhancedOCR.php';
    $enhancedOcr = new EnhancedOCR();
    echo "<p>✅ EnhancedOCR服务加载成功</p>";
    
    echo "<h3>🔬 识别方法测试</h3>";
    
    // 测试不同的图像数据
    $testImages = [
        'VS2277_test' => 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A==',
        'PPU5500_test' => 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A=='
    ];
    
    foreach ($testImages as $testName => $imageData) {
        echo "<div style='border: 1px solid #ddd; padding: 20px; margin: 20px 0; border-radius: 8px; background: #f9f9f9;'>";
        echo "<h4>🧪 测试: {$testName}</h4>";
        
        // 测试增强OCR（包含YOLOv8+EasyOCR）
        $startTime = microtime(true);
        $result = $enhancedOcr->recognizePlateFromData($imageData);
        $processingTime = round((microtime(true) - $startTime) * 1000, 2);
        
        if ($result['success']) {
            echo "<p style='color: green;'>✅ 识别成功</p>";
            echo "<p><strong>车牌号码:</strong> " . $result['plate_number'] . "</p>";
            echo "<p><strong>置信度:</strong> " . round($result['confidence'] * 100) . "%</p>";
            echo "<p><strong>识别方法:</strong> " . $result['method'] . "</p>";
            echo "<p><strong>质量分数:</strong> " . ($result['quality_score'] ?? 'N/A') . "</p>";
            echo "<p><strong>处理时间:</strong> {$processingTime}ms</p>";
            
            // 检查是否是YOLOv8+EasyOCR识别
            if ($result['method'] === 'yolo_easyocr') {
                echo "<p style='color: blue;'>🎯 使用YOLOv8+EasyOCR识别</p>";
            }
            
        } else {
            echo "<p style='color: red;'>❌ 识别失败: " . $result['message'] . "</p>";
        }
        
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 测试失败: " . $e->getMessage() . "</p>";
    echo "<p>错误文件: " . $e->getFile() . "</p>";
    echo "<p>错误行号: " . $e->getLine() . "</p>";
}

echo "<h2>🔧 安装说明</h2>";
echo "<div style='background: #e9ecef; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
echo "<h3>📦 安装依赖库</h3>";
echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
echo "# 进入OCR目录
cd c:\\xampp\\htdocs\\car_owner_loookup\\ocr

# 安装依赖库
pip install ultralytics easyocr opencv-python numpy

# 或者使用requirements.txt
pip install -r requirements.txt";
echo "</pre>";
echo "</div>";

echo "<h2>🚀 使用方法</h2>";
echo "<div style='background: #e9ecef; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
echo "<h3>📋 命令行测试</h3>";
echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
echo "# 测试单张图片
python yolo_easyocr_plate.py image.jpg

# 高级功能测试
python advanced_plate_recognition.py --input image.jpg

# 摄像头实时识别
python advanced_plate_recognition.py --camera";
echo "</pre>";
echo "</div>";

echo "<h2>🎯 预期改进</h2>";
echo "<p>YOLOv8+EasyOCR应该能够：</p>";
echo "<ul>";
echo "<li>✅ <strong>更准确的检测</strong> - YOLOv8精确定位车牌位置</li>";
echo "<li>✅ <strong>更好的识别</strong> - EasyOCR提供高精度文字识别</li>";
echo "<li>✅ <strong>透视校正</strong> - 自动校正倾斜或扭曲的车牌</li>";
echo "<li>✅ <strong>处理复杂场景</strong> - 处理模糊、光照不均的图像</li>";
echo "<li>✅ <strong>多车牌支持</strong> - 同时识别多个车牌</li>";
echo "<li>✅ <strong>置信度评估</strong> - 提供识别可信度</li>";
echo "</ul>";

echo "<h2>🔍 技术架构</h2>";
echo "<div style='background: #e9ecef; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
echo "<h3>🔄 识别流程</h3>";
echo "<ol>";
echo "<li><strong>图像输入</strong> - 接收图像数据</li>";
echo "<li><strong>YOLOv8检测</strong> - 检测车牌位置和边界框</li>";
echo "<li><strong>区域提取</strong> - 从图像中提取车牌区域</li>";
echo "<li><strong>透视校正</strong> - 校正倾斜的车牌</li>";
echo "<li><strong>图像预处理</strong> - 增强对比度和清晰度</li>";
echo "<li><strong>EasyOCR识别</strong> - 识别车牌文字</li>";
echo "<li><strong>结果输出</strong> - 返回识别结果和置信度</li>";
echo "</ol>";
echo "</div>";

echo "<h2>🚀 立即测试</h2>";
echo "<p>点击下面的链接测试新的YOLOv8+EasyOCR识别功能：</p>";
echo "<p><a href='index.php?page=perfect_scan' style='display: inline-block; background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold;'>🚗 测试YOLOv8+EasyOCR扫描</a></p>";

echo "<h2>📝 注意事项</h2>";
echo "<ul>";
echo "<li>首次运行会自动下载YOLOv8和EasyOCR模型（约60MB）</li>";
echo "<li>建议使用GPU加速以获得更好的性能</li>";
echo "<li>确保有足够的系统内存（建议8GB以上）</li>";
echo "<li>支持多种图像格式（JPG、PNG、BMP等）</li>";
echo "</ul>";
?>
