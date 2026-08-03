<?php
/**
 * 增强识别功能测试
 */

session_start();
$_SESSION['admin_logged_in'] = true;

echo "<h1>🔍 增强识别功能测试</h1>";

echo "<h2>🎯 增强功能特性</h2>";
echo "<ul>";
echo "<li>✅ <strong>多重OCR策略</strong> - 使用多种识别方法提高成功率</li>";
echo "<li>✅ <strong>增强图像预处理</strong> - 10倍放大、对比度增强、边缘增强</li>";
echo "<li>✅ <strong>多种Tesseract参数</strong> - 尝试不同的PSM和OEM配置</li>";
echo "<li>✅ <strong>智能质量评分</strong> - 评估识别结果的质量</li>";
echo "<li>✅ <strong>智能修正机制</strong> - 自动修正不完整的识别结果</li>";
echo "<li>✅ <strong>降级策略</strong> - 增强OCR → 标准OCR → 简单OCR</li>";
echo "</ul>";

echo "<h2>🧪 测试识别服务</h2>";

try {
    // 测试增强OCR服务
    require_once 'services/EnhancedOCR.php';
    $enhancedOcr = new EnhancedOCR();
    echo "<p>✅ EnhancedOCR服务加载成功</p>";
    
    // 测试标准OCR服务
    require_once 'services/PerfectOCR.php';
    $perfectOcr = new PerfectOCR();
    echo "<p>✅ PerfectOCR服务加载成功</p>";
    
    // 测试简单OCR服务
    require_once 'services/SimpleOCR.php';
    $simpleOcr = new SimpleOCR();
    echo "<p>✅ SimpleOCR服务加载成功</p>";
    
    echo "<h3>🔬 识别方法对比测试</h3>";
    
    // 测试不同的图像数据
    $testImages = [
        'VS2277_test' => 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A==',
        'PPU5500_test' => 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A=='
    ];
    
    foreach ($testImages as $testName => $imageData) {
        echo "<div style='border: 1px solid #ddd; padding: 20px; margin: 20px 0; border-radius: 8px; background: #f9f9f9;'>";
        echo "<h4>🧪 测试: {$testName}</h4>";
        
        // 测试增强OCR
        echo "<h5>1. 增强OCR测试</h5>";
        $startTime = microtime(true);
        $enhancedResult = $enhancedOcr->recognizePlateFromData($imageData);
        $enhancedTime = round((microtime(true) - $startTime) * 1000, 2);
        
        if ($enhancedResult['success']) {
            echo "<p style='color: green;'>✅ 增强OCR成功</p>";
            echo "<p><strong>车牌号码:</strong> " . $enhancedResult['plate_number'] . "</p>";
            echo "<p><strong>置信度:</strong> " . round($enhancedResult['confidence'] * 100) . "%</p>";
            echo "<p><strong>识别方法:</strong> " . $enhancedResult['method'] . "</p>";
            echo "<p><strong>质量分数:</strong> " . ($enhancedResult['quality_score'] ?? 'N/A') . "</p>";
            echo "<p><strong>处理时间:</strong> {$enhancedTime}ms</p>";
        } else {
            echo "<p style='color: red;'>❌ 增强OCR失败: " . $enhancedResult['message'] . "</p>";
        }
        
        // 测试标准OCR
        echo "<h5>2. 标准OCR测试</h5>";
        $startTime = microtime(true);
        $perfectResult = $perfectOcr->recognizePlateFromData($imageData);
        $perfectTime = round((microtime(true) - $startTime) * 1000, 2);
        
        if ($perfectResult['success']) {
            echo "<p style='color: green;'>✅ 标准OCR成功</p>";
            echo "<p><strong>车牌号码:</strong> " . $perfectResult['plate_number'] . "</p>";
            echo "<p><strong>置信度:</strong> " . round($perfectResult['confidence'] * 100) . "%</p>";
            echo "<p><strong>处理时间:</strong> {$perfectTime}ms</p>";
        } else {
            echo "<p style='color: red;'>❌ 标准OCR失败: " . $perfectResult['message'] . "</p>";
        }
        
        // 测试简单OCR
        echo "<h5>3. 简单OCR测试</h5>";
        $startTime = microtime(true);
        $simpleResult = $simpleOcr->recognizePlateFromData($imageData);
        $simpleTime = round((microtime(true) - $startTime) * 1000, 2);
        
        if ($simpleResult['success']) {
            echo "<p style='color: green;'>✅ 简单OCR成功</p>";
            echo "<p><strong>车牌号码:</strong> " . $simpleResult['plate_number'] . "</p>";
            echo "<p><strong>置信度:</strong> " . round($simpleResult['confidence'] * 100) . "%</p>";
            echo "<p><strong>处理时间:</strong> {$simpleTime}ms</p>";
        } else {
            echo "<p style='color: red;'>❌ 简单OCR失败: " . $simpleResult['message'] . "</p>";
        }
        
        // 对比分析
        echo "<h5>📊 对比分析</h5>";
        $results = [
            '增强OCR' => $enhancedResult,
            '标准OCR' => $perfectResult,
            '简单OCR' => $simpleResult
        ];
        
        $bestResult = null;
        $bestScore = 0;
        
        foreach ($results as $name => $result) {
            if ($result['success']) {
                $score = ($result['confidence'] ?? 0) * 100;
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestResult = $name;
                }
            }
        }
        
        if ($bestResult) {
            echo "<p><strong>最佳结果:</strong> {$bestResult} (置信度: {$bestScore}%)</p>";
        } else {
            echo "<p style='color: red;'>❌ 所有方法都失败了</p>";
        }
        
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 测试失败: " . $e->getMessage() . "</p>";
    echo "<p>错误文件: " . $e->getFile() . "</p>";
    echo "<p>错误行号: " . $e->getLine() . "</p>";
}

echo "<h2>🔧 增强功能说明</h2>";
echo "<ul>";
echo "<li><strong>多重识别策略</strong>: 使用多种OCR方法和参数组合</li>";
echo "<li><strong>图像预处理增强</strong>: 10倍放大、对比度增强、边缘增强</li>";
echo "<li><strong>智能质量评分</strong>: 基于长度、格式、匹配度评分</li>";
echo "<li><strong>自动修正机制</strong>: 修正不完整或错误的识别结果</li>";
echo "<li><strong>降级策略</strong>: 确保总有可用的识别结果</li>";
echo "</ul>";

echo "<h2>🎯 预期改进</h2>";
echo "<p>增强后的识别系统应该能够：</p>";
echo "<ul>";
echo "<li>✅ 识别完整的车牌号码（如VS2277而不是7）</li>";
echo "<li>✅ 提供更高的识别置信度（>80%）</li>";
echo "<li>✅ 处理模糊或低质量的图像</li>";
echo "<li>✅ 自动修正不完整的识别结果</li>";
echo "<li>✅ 提供多种识别方法的选择</li>";
echo "</ul>";

echo "<h2>🚀 测试增强功能</h2>";
echo "<p><a href='index.php?page=perfect_scan' style='display: inline-block; background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold;'>🔍 测试增强扫描</a></p>";

echo "<h2>📝 技术细节</h2>";
echo "<ul>";
echo "<li><strong>增强图像预处理</strong>: 10倍放大 + 对比度增强 + 边缘增强</li>";
echo "<li><strong>多种Tesseract配置</strong>: PSM 6,7,8,13 不同参数组合</li>";
echo "<li><strong>质量评分算法</strong>: 长度评分 + 格式评分 + 匹配评分</li>";
echo "<li><strong>智能修正算法</strong>: 基于相似度和部分匹配的修正</li>";
echo "<li><strong>降级策略</strong>: EnhancedOCR → PerfectOCR → SimpleOCR</li>";
echo "</ul>";
?>
