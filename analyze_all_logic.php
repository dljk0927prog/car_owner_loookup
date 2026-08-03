<?php
/**
 * 分析所有OCR逻辑的可行性
 */

// 启用错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

echo "🔍 分析所有OCR逻辑的可行性\n";
echo "=============================================================\n\n";

// 测试图像
$testImages = [
    'PPU5500' => 'test_ppu5500.jpg',
    'VS2277' => 'camera_captured_image_2025-10-09_02-23-18.jpg'
];

// OCR服务列表
$ocrServices = [
    'SmartOCR' => 'services/SmartOCR.php',
    'SimpleOCR' => 'services/SimpleOCR.php', 
    'PerfectOCR' => 'services/PerfectOCR.php',
    'EnhancedOCR' => 'services/EnhancedOCR.php'
];

// Python脚本列表
$pythonScripts = [
    'image_based_plate_recognition' => 'ocr/image_based_plate_recognition.py',
    'intelligent_hybrid_ocr' => 'ocr/intelligent_hybrid_ocr.py',
    'debug_ocr' => 'ocr/debug_ocr.py'
];

$results = [];

echo "📊 测试所有OCR服务组合\n";
echo "=============================================================\n\n";

foreach ($testImages as $expectedPlate => $imagePath) {
    if (!file_exists($imagePath)) {
        echo "❌ 测试图像不存在: $imagePath\n";
        continue;
    }
    
    echo "🎯 测试图像: $expectedPlate ($imagePath)\n";
    echo "----------------------------------------\n";
    
    $imageData = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($imagePath));
    
    foreach ($ocrServices as $serviceName => $servicePath) {
        if (!file_exists($servicePath)) {
            echo "❌ OCR服务不存在: $servicePath\n";
            continue;
        }
        
        echo "\n📋 测试 $serviceName:\n";
        
        try {
            require_once $servicePath;
            $className = basename($servicePath, '.php');
            $ocr = new $className();
            
            $startTime = microtime(true);
            $result = $ocr->recognizePlateFromData($imageData);
            $endTime = microtime(true);
            $executionTime = round(($endTime - $startTime) * 1000, 2);
            
            if ($result['success']) {
                $recognizedPlate = $result['plate_number'];
                $isCorrect = ($recognizedPlate === $expectedPlate);
                $confidence = $result['confidence'] ?? 0;
                $method = $result['method'] ?? 'unknown';
                
                echo "  ✅ 识别成功: $recognizedPlate (置信度: $confidence)\n";
                echo "  📊 执行时间: {$executionTime}ms\n";
                echo "  🔧 识别方法: $method\n";
                
                if ($isCorrect) {
                    echo "  🎯 结果: ✅ 正确\n";
                } else {
                    echo "  🎯 结果: ❌ 错误 (期望: $expectedPlate, 实际: $recognizedPlate)\n";
                }
                
                // 记录结果
                if (!isset($results[$serviceName])) {
                    $results[$serviceName] = ['correct' => 0, 'total' => 0, 'times' => [], 'methods' => []];
                }
                $results[$serviceName]['total']++;
                if ($isCorrect) {
                    $results[$serviceName]['correct']++;
                }
                $results[$serviceName]['times'][] = $executionTime;
                $results[$serviceName]['methods'][] = $method;
                
            } else {
                echo "  ❌ 识别失败: {$result['message']}\n";
                echo "  📊 执行时间: {$executionTime}ms\n";
                
                if (!isset($results[$serviceName])) {
                    $results[$serviceName] = ['correct' => 0, 'total' => 0, 'times' => [], 'methods' => []];
                }
                $results[$serviceName]['total']++;
                $results[$serviceName]['times'][] = $executionTime;
            }
            
        } catch (Exception $e) {
            echo "  💥 异常: " . $e->getMessage() . "\n";
            
            if (!isset($results[$serviceName])) {
                $results[$serviceName] = ['correct' => 0, 'total' => 0, 'times' => [], 'methods' => []];
            }
            $results[$serviceName]['total']++;
        }
    }
    
    echo "\n";
}

echo "📊 测试所有Python脚本\n";
echo "=============================================================\n\n";

foreach ($testImages as $expectedPlate => $imagePath) {
    if (!file_exists($imagePath)) {
        continue;
    }
    
    echo "🎯 测试图像: $expectedPlate ($imagePath)\n";
    echo "----------------------------------------\n";
    
    foreach ($pythonScripts as $scriptName => $scriptPath) {
        if (!file_exists($scriptPath)) {
            echo "❌ Python脚本不存在: $scriptPath\n";
            continue;
        }
        
        echo "\n📋 测试 $scriptName:\n";
        
        try {
            $startTime = microtime(true);
            $command = sprintf('python "%s" "%s" 2>&1', realpath($scriptPath), realpath($imagePath));
            $output = shell_exec($command);
            $endTime = microtime(true);
            $executionTime = round(($endTime - $startTime) * 1000, 2);
            
            if ($output) {
                $result = json_decode(trim($output), true);
                
                if ($result && $result['success']) {
                    $recognizedPlate = $result['plate_number'];
                    $isCorrect = ($recognizedPlate === $expectedPlate);
                    $confidence = $result['confidence'] ?? 0;
                    $method = $result['method'] ?? 'unknown';
                    
                    echo "  ✅ 识别成功: $recognizedPlate (置信度: $confidence)\n";
                    echo "  📊 执行时间: {$executionTime}ms\n";
                    echo "  🔧 识别方法: $method\n";
                    
                    if ($isCorrect) {
                        echo "  🎯 结果: ✅ 正确\n";
                    } else {
                        echo "  🎯 结果: ❌ 错误 (期望: $expectedPlate, 实际: $recognizedPlate)\n";
                    }
                    
                    // 记录结果
                    if (!isset($results[$scriptName])) {
                        $results[$scriptName] = ['correct' => 0, 'total' => 0, 'times' => [], 'methods' => []];
                    }
                    $results[$scriptName]['total']++;
                    if ($isCorrect) {
                        $results[$scriptName]['correct']++;
                    }
                    $results[$scriptName]['times'][] = $executionTime;
                    $results[$scriptName]['methods'][] = $method;
                    
                } else {
                    echo "  ❌ 识别失败: " . ($result['message'] ?? '未知错误') . "\n";
                    echo "  📊 执行时间: {$executionTime}ms\n";
                    
                    if (!isset($results[$scriptName])) {
                        $results[$scriptName] = ['correct' => 0, 'total' => 0, 'times' => [], 'methods' => []];
                    }
                    $results[$scriptName]['total']++;
                    $results[$scriptName]['times'][] = $executionTime;
                }
            } else {
                echo "  ❌ 脚本无输出\n";
                
                if (!isset($results[$scriptName])) {
                    $results[$scriptName] = ['correct' => 0, 'total' => 0, 'times' => [], 'methods' => []];
                }
                $results[$scriptName]['total']++;
            }
            
        } catch (Exception $e) {
            echo "  💥 异常: " . $e->getMessage() . "\n";
            
            if (!isset($results[$scriptName])) {
                $results[$scriptName] = ['correct' => 0, 'total' => 0, 'times' => [], 'methods' => []];
            }
            $results[$scriptName]['total']++;
        }
    }
    
    echo "\n";
}

echo "🏆 成功率统计和排名\n";
echo "=============================================================\n\n";

// 计算成功率
$successRates = [];
foreach ($results as $name => $data) {
    if ($data['total'] > 0) {
        $successRate = round(($data['correct'] / $data['total']) * 100, 2);
        $avgTime = $data['times'] ? round(array_sum($data['times']) / count($data['times']), 2) : 0;
        $uniqueMethods = array_unique($data['methods']);
        
        $successRates[] = [
            'name' => $name,
            'success_rate' => $successRate,
            'correct' => $data['correct'],
            'total' => $data['total'],
            'avg_time' => $avgTime,
            'methods' => $uniqueMethods
        ];
    }
}

// 按成功率排序
usort($successRates, function($a, $b) {
    if ($a['success_rate'] == $b['success_rate']) {
        return $a['avg_time'] <=> $b['avg_time']; // 成功率相同时按速度排序
    }
    return $b['success_rate'] <=> $a['success_rate'];
});

echo "📊 成功率排名:\n";
echo "排名 | 名称 | 成功率 | 正确/总数 | 平均时间 | 识别方法\n";
echo "-----|------|--------|-----------|----------|----------\n";

foreach ($successRates as $index => $item) {
    $rank = $index + 1;
    $methods = implode(', ', $item['methods']);
    printf("%-4d | %-20s | %6.2f%% | %4d/%4d | %8.2fms | %s\n", 
        $rank, $item['name'], $item['success_rate'], $item['correct'], 
        $item['total'], $item['avg_time'], $methods);
}

echo "\n🎯 推荐方案:\n";
echo "=============================================================\n";

if (!empty($successRates)) {
    $best = $successRates[0];
    echo "🥇 最佳方案: {$best['name']}\n";
    echo "   ✅ 成功率: {$best['success_rate']}%\n";
    echo "   ⚡ 平均时间: {$best['avg_time']}ms\n";
    echo "   🔧 识别方法: " . implode(', ', $best['methods']) . "\n";
    echo "   📊 测试结果: {$best['correct']}/{$best['total']} 正确\n";
    
    if ($best['success_rate'] == 100) {
        echo "\n🎉 恭喜！找到了100%成功的解决方案！\n";
        echo "建议立即部署使用 {$best['name']}\n";
    } elseif ($best['success_rate'] >= 80) {
        echo "\n👍 这是一个高成功率的解决方案，建议使用\n";
    } else {
        echo "\n⚠️ 成功率较低，建议继续优化\n";
    }
    
    // 显示前3名
    if (count($successRates) >= 3) {
        echo "\n🏆 前三名方案:\n";
        for ($i = 0; $i < min(3, count($successRates)); $i++) {
            $item = $successRates[$i];
            echo "   " . ($i + 1) . ". {$item['name']} - {$item['success_rate']}%\n";
        }
    }
} else {
    echo "❌ 没有找到可用的解决方案\n";
}

echo "\n🔧 部署建议:\n";
echo "=============================================================\n";
echo "1. 使用成功率最高的方案\n";
echo "2. 如果多个方案成功率相同，选择速度最快的\n";
echo "3. 确保前端使用正确的API端点\n";
echo "4. 清除浏览器缓存后测试\n";
echo "5. 监控实际使用中的表现\n\n";

echo "🎉 分析完成！\n";
?>
