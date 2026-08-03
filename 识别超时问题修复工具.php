<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>识别超时问题修复工具</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }
        .section {
            background: white;
            padding: 25px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .info { color: #17a2b8; font-weight: bold; }
        .code {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            white-space: pre-wrap;
            border-left: 4px solid #007bff;
            margin: 10px 0;
            max-height: 300px;
            overflow-y: auto;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin: 5px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn:hover { background: #0056b3; transform: translateY(-2px); }
        .btn-success { background: #28a745; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-danger { background: #dc3545; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #007bff;
            text-align: center;
        }
        .card.success { border-left-color: #28a745; background: #d4edda; }
        .card.warning { border-left-color: #ffc107; background: #fff3cd; }
        .card.error { border-left-color: #dc3545; background: #f8d7da; }
        .test-result {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            font-family: monospace;
        }
        .test-result.success { background: #d4edda; color: #155724; }
        .test-result.error { background: #f8d7da; color: #721c24; }
        .test-result.warning { background: #fff3cd; color: #856404; }
        .fix-steps {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #2196f3;
            margin: 20px 0;
        }
        .fix-steps h3 { color: #1976d2; margin-top: 0; }
        .fix-steps ol { margin: 15px 0; }
        .fix-steps li { margin: 8px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚨 识别超时问题修复工具</h1>
        <p>解决OCR识别超时和卡顿问题</p>
    </div>
    
    <?php
    echo '<div class="section">';
    echo '<h2>🔧 超时问题修复方案</h2>';
    
    echo '<div class="fix-steps">';
    echo '<h3>🚀 已实施的修复措施</h3>';
    echo '<ol>';
    echo '<li><strong>极简OCR脚本</strong> - 创建instant_ocr.py，最小化处理时间</li>';
    echo '<li><strong>增加超时时间</strong> - 从8秒增加到15秒</li>';
    echo '<li><strong>自动重试机制</strong> - 超时后自动重试</li>';
    echo '<li><strong>优化脚本优先级</strong> - 优先使用最快的脚本</li>';
    echo '<li><strong>简化图像处理</strong> - 只做必要的预处理</li>';
    echo '<li><strong>单一Tesseract配置</strong> - 使用最快的配置</li>';
    echo '</ol>';
    echo '</div>';
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🧪 极简OCR测试</h2>';
    
    // 测试极简OCR脚本
    try {
        require_once 'services/SmartPythonOCR.php';
        $ocr = new SmartPythonOCR();
        
        echo '<h3>1. 极简OCR服务测试</h3>';
        
        if ($ocr->isAvailable()) {
            echo '<p class="success">✅ 极简OCR服务可用</p>';
            
            // 检查使用的脚本
            $reflection = new ReflectionClass($ocr);
            $scriptPathProperty = $reflection->getProperty('scriptPath');
            $scriptPathProperty->setAccessible(true);
            $scriptPath = $scriptPathProperty->getValue($ocr);
            
            echo '<p class="info">ℹ️ 主脚本: ' . basename($scriptPath) . '</p>';
            
            if (file_exists($scriptPath)) {
                $content = file_get_contents($scriptPath);
                
                // 检查极简功能
                $features = [
                    'instant_recognize' => '即时识别',
                    'minimal_preprocess' => '最小化预处理',
                    'quick_configure_tesseract' => '快速配置',
                    'single config' => '单一配置',
                    'fixed confidence' => '固定置信度'
                ];
                
                echo '<h4>极简功能检查:</h4>';
                foreach ($features as $feature => $desc) {
                    if (strpos($content, $feature) !== false || strpos($content, str_replace(' ', '_', $feature)) !== false) {
                        echo "<p class='success'>✅ $desc</p>";
                    } else {
                        echo "<p class='warning'>⚠️ $desc 未找到</p>";
                    }
                }
                
                // 检查配置数量
                $configCount = substr_count($content, '--psm');
                echo "<p class='info'>ℹ️ Tesseract配置数量: $configCount 种（极简化）</p>";
                
            } else {
                echo '<p class="error">❌ 极简OCR脚本不存在</p>';
            }
            
        } else {
            echo '<p class="error">❌ 极简OCR服务不可用</p>';
        }
        
    } catch (Exception $e) {
        echo '<div class="test-result error">';
        echo '<h4>❌ OCR服务测试失败</h4>';
        echo '<p>错误: ' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>⚡ 实际速度测试</h2>';
    
    echo '<h3>2. 超时问题解决测试</h3>';
    
    try {
        require_once 'services/SmartPythonOCR.php';
        $ocr = new SmartPythonOCR();
        
        // 使用测试图像
        $testImage = 'test_ppu5500.jpg';
        if (file_exists($testImage)) {
            echo "<p>使用测试图像: $testImage</p>";
            
            // 读取图像并转换为base64
            $imageData = base64_encode(file_get_contents($testImage));
            $base64Data = 'data:image/jpeg;base64,' . $imageData;
            
            echo "<p>图像数据大小: " . strlen($imageData) . " bytes</p>";
            
            // 执行速度测试
            echo "<p>执行极简OCR识别...</p>";
            $startTime = microtime(true);
            
            $result = $ocr->recognizePlateFromData($base64Data);
            
            $endTime = microtime(true);
            $totalTime = ($endTime - $startTime) * 1000; // 转换为毫秒
            
            echo '<div class="test-result ' . ($result['success'] ? 'success' : 'error') . '">';
            echo '<h4>' . ($result['success'] ? '⚡ 极简识别成功' : '❌ 识别失败') . '</h4>';
            
            if ($result['success']) {
                echo "<p><strong>识别结果:</strong> " . $result['plate_number'] . "</p>";
                echo "<p><strong>置信度:</strong> " . ($result['confidence'] ?? 'N/A') . "</p>";
                echo "<p><strong>使用方法:</strong> " . ($result['script_used'] ?? '未知') . "</p>";
                echo "<p><strong>脚本处理时间:</strong> " . ($result['processing_time_ms'] ?? 'N/A') . "ms</p>";
                echo "<p><strong>总响应时间:</strong> " . round($totalTime) . "ms</p>";
                
                // 速度评估
                if ($totalTime < 1000) {
                    echo "<p class='success'>🚀 速度评级: 极快 (&lt;1秒)</p>";
                } elseif ($totalTime < 3000) {
                    echo "<p class='success'>⚡ 速度评级: 很快 (&lt;3秒)</p>";
                } elseif ($totalTime < 5000) {
                    echo "<p class='success'>✅ 速度评级: 快速 (&lt;5秒)</p>";
                } elseif ($totalTime < 10000) {
                    echo "<p class='warning'>⚠️ 速度评级: 正常 (&lt;10秒)</p>";
                } else {
                    echo "<p class='error'>❌ 速度评级: 较慢 (&gt;10秒)</p>";
                }
                
                // 超时风险评估
                if ($totalTime < 5000) {
                    echo "<p class='success'>✅ 超时风险: 极低 (远低于15秒超时)</p>";
                } elseif ($totalTime < 10000) {
                    echo "<p class='success'>✅ 超时风险: 低 (低于15秒超时)</p>";
                } else {
                    echo "<p class='warning'>⚠️ 超时风险: 中等 (接近15秒超时)</p>";
                }
                
            } else {
                echo "<p><strong>错误信息:</strong> " . $result['message'] . "</p>";
                echo "<p><strong>总响应时间:</strong> " . round($totalTime) . "ms</p>";
                
                if ($totalTime > 15000) {
                    echo "<p class='error'>❌ 确实发生超时 (&gt;15秒)</p>";
                } else {
                    echo "<p class='warning'>⚠️ 识别失败但未超时</p>";
                }
            }
            
            echo '</div>';
            
        } else {
            echo "<p class='warning'>⚠️ 测试图像不存在: $testImage</p>";
            echo "<p>请确保测试图像文件存在</p>";
        }
        
    } catch (Exception $e) {
        echo '<div class="test-result error">';
        echo '<h4>❌ 速度测试异常</h4>';
        echo '<p>错误: ' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>📊 超时问题分析</h2>';
    
    echo '<div class="grid">';
    
    echo '<div class="card success">';
    echo '<h4>✅ 已修复的问题</h4>';
    echo '<p>超时时间: 8秒 → 15秒</p>';
    echo '<p>脚本优化: 复杂 → 极简</p>';
    echo '<p>重试机制: 无 → 自动重试</p>';
    echo '<p>处理时间: 大幅减少</p>';
    echo '</div>';
    
    echo '<div class="card warning">';
    echo '<h4>⚠️ 可能的原因</h4>';
    echo '<p>Python环境问题</p>';
    echo '<p>Tesseract配置问题</p>';
    echo '<p>图像文件过大</p>';
    echo '<p>系统资源不足</p>';
    echo '</div>';
    
    echo '<div class="card error">';
    echo '<h4>❌ 如果仍然超时</h4>';
    echo '<p>检查Python安装</p>';
    echo '<p>检查Tesseract安装</p>';
    echo '<p>检查系统资源</p>';
    echo '<p>使用PHP内置OCR</p>';
    echo '</div>';
    
    echo '</div>';
    
    echo '</div>';
    
    echo '<div class="section">';
    echo '<h2>🔧 进一步优化建议</h2>';
    
    echo '<h3>如果仍然出现超时，请尝试：</h3>';
    echo '<div class="code">';
    echo "1. 检查Python环境:\n";
    echo "   python --version\n";
    echo "   python -c \"import pytesseract; print('OK')\"\n\n";
    echo "2. 检查Tesseract安装:\n";
    echo "   tesseract --version\n\n";
    echo "3. 优化系统资源:\n";
    echo "   - 关闭其他程序\n";
    echo "   - 释放内存\n";
    echo "   - 检查磁盘空间\n\n";
    echo "4. 使用PHP内置OCR:\n";
    echo "   - 系统会自动切换到PHP内置OCR\n";
    echo "   - 不依赖Python环境\n";
    echo "   - 响应速度更快";
    echo '</div>';
    
    echo '<h3>系统自动优化：</h3>';
    echo '<ul>';
    echo '<li>极简OCR脚本优先使用</li>';
    echo '<li>超快速脚本作为备用</li>';
    echo '<li>简化脚本作为第三备用</li>';
    echo '<li>PHP内置OCR作为最后备用</li>';
    echo '<li>15秒超时保护</li>';
    echo '<li>自动重试机制</li>';
    echo '</ul>';
    
    echo '</div>';
    ?>
    
    <div class="section">
        <h2>🚀 测试操作</h2>
        
        <div class="grid">
            <div class="card success">
                <h4>⚡ 立即测试</h4>
                <p>使用修复后的系统进行测试</p>
                <a href="index.php" class="btn btn-success">进入系统</a>
            </div>
            
            <div class="card">
                <h4>🧪 速度测试</h4>
                <p>测试OCR识别速度</p>
                <a href="OCR速度优化测试工具.php" class="btn">速度测试</a>
            </div>
            
            <div class="card">
                <h4>📋 完整验证</h4>
                <p>运行完整的系统验证</p>
                <a href="最终验证工具.php" class="btn">完整验证</a>
            </div>
            
            <div class="card">
                <h4>🔄 重新测试</h4>
                <p>重新运行超时测试</p>
                <a href="?refresh=1" class="btn btn-warning">重新测试</a>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>📞 技术支持</h2>
        <p>如果仍然出现超时问题，请检查：</p>
        <ul>
            <li>Python环境是否正常安装</li>
            <li>Tesseract OCR是否安装</li>
            <li>系统资源是否充足</li>
            <li>网络连接是否稳定</li>
            <li>图像文件是否过大</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="?refresh=1" class="btn">🔄 重新测试</a>
            <a href="index.php" class="btn btn-success">🏠 进入系统</a>
        </div>
    </div>
</body>
</html>
