<?php
/**
 * 测试Python脚本
 */

echo "<h1>🐍 Python脚本测试</h1>";

$scriptPath = __DIR__ . '/ocr/perfect_plate_ocr.py';
$pythonPath = 'python';

echo "<p>脚本路径: $scriptPath</p>";
echo "<p>Python路径: $pythonPath</p>";

if (file_exists($scriptPath)) {
    echo "<p>✅ Python脚本存在</p>";
    
    // 测试Python脚本语法
    $syntaxCheck = shell_exec("$pythonPath -m py_compile \"$scriptPath\" 2>&1");
    if (empty($syntaxCheck)) {
        echo "<p>✅ Python脚本语法正确</p>";
    } else {
        echo "<p>❌ Python脚本语法错误: $syntaxCheck</p>";
    }
    
    // 测试脚本执行
    echo "<h2>测试脚本执行</h2>";
    $testCommand = "\"$pythonPath\" \"$scriptPath\" --help 2>&1";
    echo "<p>命令: $testCommand</p>";
    
    $output = shell_exec($testCommand);
    echo "<p>输出: <pre>$output</pre></p>";
    
    // 测试依赖
    echo "<h2>测试依赖</h2>";
    $testDeps = shell_exec("$pythonPath -c \"import sys, json, os; from PIL import Image; import pytesseract; print('所有依赖可用')\" 2>&1");
    echo "<p>依赖测试: <pre>$testDeps</pre></p>";
    
} else {
    echo "<p>❌ Python脚本不存在: $scriptPath</p>";
}

echo "<h2>🔧 修复建议</h2>";
echo "<ul>";
echo "<li>如果Python脚本语法错误，请检查代码</li>";
echo "<li>如果依赖缺失，请安装PIL和pytesseract</li>";
echo "<li>如果脚本无法执行，请检查权限</li>";
echo "</ul>";
?>
