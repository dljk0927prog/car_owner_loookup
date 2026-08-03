# 🐍 服务器Python环境配置指南

## 🎯 目标
让您的PHP系统在服务器上成功调用Python OCR脚本

---

## 📋 服务器环境检查

### 1. 检查Python安装
```bash
# 检查Python版本
python --version
python3 --version

# 应该显示类似: Python 3.8.10 或更高版本
```

### 2. 检查Python库
```bash
# 检查必需的库
python3 -c "import pytesseract; print('pytesseract: OK')"
python3 -c "import PIL; print('Pillow: OK')"
python3 -c "import cv2; print('OpenCV: OK')"

# 如果显示错误，需要安装
```

### 3. 检查Tesseract OCR
```bash
# 检查Tesseract
tesseract --version

# 应该显示: tesseract 4.1.1 或更高版本
```

---

## 🚀 安装步骤

### Linux服务器 (Ubuntu/CentOS)

#### 步骤1: 安装Python和依赖
```bash
# Ubuntu/Debian
sudo apt update
sudo apt install python3 python3-pip

# CentOS/RHEL
sudo yum install python3 python3-pip
```

#### 步骤2: 安装Tesseract OCR
```bash
# Ubuntu/Debian
sudo apt install tesseract-ocr tesseract-ocr-eng

# CentOS/RHEL
sudo yum install tesseract tesseract-langpack-eng
```

#### 步骤3: 安装Python库
```bash
# 安装OCR相关库
pip3 install pytesseract opencv-python Pillow

# 如果权限不足，使用用户安装
pip3 install --user pytesseract opencv-python Pillow
```

### Windows服务器 (IIS/Apache)

#### 步骤1: 安装Python
1. 下载Python: https://www.python.org/downloads/
2. 安装时勾选 "Add Python to PATH"
3. 验证: `python --version`

#### 步骤2: 安装Tesseract OCR
1. 下载: https://github.com/UB-Mannheim/tesseract/wiki
2. 安装到默认路径: `C:\Program Files\Tesseract-OCR\`
3. 验证: `tesseract --version`

#### 步骤3: 安装Python库
```cmd
# 打开命令提示符
pip install pytesseract opencv-python Pillow
```

---

## 🔧 PHP配置修改

### 1. 修改SmartPythonOCR.php

在 `services/SmartPythonOCR.php` 的第28-41行，添加更多Python路径：

```php
private function detectPythonCommand() {
    // 可能的Python命令列表 (服务器环境优化)
    $pythonCommands = [
        'python3',                                    // Linux默认
        'python',                                     // Windows默认
        '/usr/bin/python3',                          // Linux标准路径
        '/usr/local/bin/python3',                    // Linux自定义安装
        '/usr/bin/python',                           // Linux备用
        '/usr/local/bin/python',                     // Linux备用
        'C:\\Python39\\python.exe',                  // Windows Python 3.9
        'C:\\Python38\\python.exe',                  // Windows Python 3.8
        'C:\\Python37\\python.exe',                  // Windows Python 3.7
        'C:\\Program Files\\Python39\\python.exe',   // Windows标准安装
        'C:\\Program Files\\Python38\\python.exe',   // Windows标准安装
        'C:\\Program Files\\Python37\\python.exe',   // Windows标准安装
        'C:\\Program Files (x86)\\Python39\\python.exe', // Windows 32位
        'C:\\Program Files (x86)\\Python38\\python.exe', // Windows 32位
        'C:\\Program Files (x86)\\Python37\\python.exe'  // Windows 32位
    ];
    
    // 其余代码保持不变...
}
```

### 2. 检查exec函数权限

确保PHP可以执行系统命令：

```php
// 在 index.php 第一行添加测试
if (!function_exists('exec')) {
    die('exec函数被禁用，请联系服务器管理员');
}

if (!function_exists('proc_open')) {
    die('proc_open函数被禁用，请联系服务器管理员');
}
```

---

## 🧪 测试Python集成

### 1. 创建测试脚本

创建文件 `test_python.php`：

```php
<?php
echo "<h2>Python环境测试</h2>";

// 测试1: 检查Python命令
echo "<h3>1. Python命令检测</h3>";
$pythonCommands = ['python3', 'python', '/usr/bin/python3', '/usr/bin/python'];

foreach ($pythonCommands as $cmd) {
    $output = shell_exec("$cmd --version 2>&1");
    if ($output && strpos($output, 'Python') !== false) {
        echo "✅ 找到Python: $cmd - " . trim($output) . "<br>";
        $workingPython = $cmd;
        break;
    } else {
        echo "❌ $cmd 不可用<br>";
    }
}

// 测试2: 检查Python库
if (isset($workingPython)) {
    echo "<h3>2. Python库检查</h3>";
    
    $libraries = ['pytesseract', 'PIL', 'cv2'];
    foreach ($libraries as $lib) {
        $output = shell_exec("$workingPython -c \"import $lib; print('OK')\" 2>&1");
        if (strpos($output, 'OK') !== false) {
            echo "✅ $lib 已安装<br>";
        } else {
            echo "❌ $lib 未安装: $output<br>";
        }
    }
}

// 测试3: 检查Tesseract
echo "<h3>3. Tesseract OCR检查</h3>";
$tesseractOutput = shell_exec('tesseract --version 2>&1');
if ($tesseractOutput && strpos($tesseractOutput, 'tesseract') !== false) {
    echo "✅ Tesseract已安装: " . explode("\n", $tesseractOutput)[0] . "<br>";
} else {
    echo "❌ Tesseract未安装<br>";
}

// 测试4: 实际OCR测试
echo "<h3>4. OCR功能测试</h3>";
$testImage = 'test_ppu5500.jpg'; // 使用您现有的测试图片
if (file_exists($testImage)) {
    $command = "$workingPython ocr/web_ocr.py \"$testImage\" 2>&1";
    echo "执行命令: $command<br>";
    $result = shell_exec($command);
    echo "OCR结果: <pre>$result</pre>";
} else {
    echo "❌ 测试图片不存在: $testImage<br>";
}
?>
```

### 2. 运行测试

1. 上传 `test_python.php` 到服务器
2. 访问: `http://your-server.com/car_owner_loookup/test_python.php`
3. 查看所有测试项的结果

---

## 🔍 常见问题解决

### 问题1: "python: command not found"

**解决方案**:
```bash
# Linux: 安装Python
sudo apt install python3 python3-pip

# Windows: 重新安装Python并勾选"Add to PATH"
```

### 问题2: "ModuleNotFoundError: No module named 'pytesseract'"

**解决方案**:
```bash
# 安装Python库
pip3 install pytesseract opencv-python Pillow

# 或使用用户安装
pip3 install --user pytesseract opencv-python Pillow
```

### 问题3: "tesseract: command not found"

**解决方案**:
```bash
# Linux
sudo apt install tesseract-ocr

# Windows: 下载并安装Tesseract
# https://github.com/UB-Mannheim/tesseract/wiki
```

### 问题4: "Permission denied"

**解决方案**:
```bash
# 检查文件权限
chmod +x ocr/web_ocr.py

# 检查目录权限
chmod 755 ocr/
chmod 755 temp_images/

# 检查Web服务器用户权限
chown www-data:www-data ocr/
chown www-data:www-data temp_images/
```

### 问题5: PHP exec函数被禁用

**解决方案**:
```php
// 检查php.ini
// 找到 disable_functions 行
// 移除 exec 和 proc_open

// 或者使用shell_exec替代
$output = shell_exec($command);
```

---

## 🎯 验证步骤

### 1. 基础环境检查
```bash
# 1. 检查Python
python3 --version
# 应该显示: Python 3.x.x

# 2. 检查库
python3 -c "import pytesseract, PIL, cv2; print('所有库OK')"
# 应该显示: 所有库OK

# 3. 检查Tesseract
tesseract --version
# 应该显示: tesseract 4.x.x
```

### 2. PHP集成测试
```bash
# 运行测试脚本
php test_python.php
# 或通过浏览器访问
```

### 3. 系统功能测试
```bash
# 1. 访问系统诊断工具
http://your-server.com/car_owner_loookup/系统诊断工具.php

# 2. 检查Python/OCR环境部分
# 应该显示: ✅ 正常

# 3. 测试实际识别功能
# 进入扫描页面，拍摄测试车牌
```

---

## 📊 性能优化建议

### 1. Python路径优化
```php
// 在SmartPythonOCR.php中缓存Python路径
private static $cachedPythonPath = null;

private function detectPythonCommand() {
    if (self::$cachedPythonPath) {
        return self::$cachedPythonPath;
    }
    
    // 检测逻辑...
    self::$cachedPythonPath = $foundPath;
    return $foundPath;
}
```

### 2. 图像处理优化
```python
# 在web_ocr.py中优化图像大小
def resize_image(image, max_size=(800, 600)):
    """调整图像大小以提高处理速度"""
    image.thumbnail(max_size, Image.Resampling.LANCZOS)
    return image
```

### 3. 缓存机制
```php
// 添加识别结果缓存
private function getCachedResult($imageHash) {
    $cacheFile = "cache/ocr_{$imageHash}.json";
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
        return json_decode(file_get_contents($cacheFile), true);
    }
    return null;
}
```

---

## 🚀 部署检查清单

- [ ] Python 3.7+ 已安装
- [ ] pytesseract 库已安装
- [ ] Pillow 库已安装
- [ ] opencv-python 库已安装 (可选)
- [ ] Tesseract OCR 已安装
- [ ] PHP exec/proc_open 函数可用
- [ ] ocr/ 目录有执行权限
- [ ] temp_images/ 目录有写权限
- [ ] 测试脚本运行正常
- [ ] 系统诊断工具显示绿色
- [ ] 实际识别功能正常

---

## 📞 技术支持

如果遇到问题：

1. **运行测试脚本**: `test_python.php`
2. **查看系统诊断**: `系统诊断工具.php`
3. **检查错误日志**: `/var/log/apache2/error.log`
4. **启用PHP调试**: 在index.php第一行添加 `error_reporting(E_ALL);`

---

**文档版本**: v1.0  
**最后更新**: 2025-10-10  
**适用系统**: 车牌识别系统 v2.0
