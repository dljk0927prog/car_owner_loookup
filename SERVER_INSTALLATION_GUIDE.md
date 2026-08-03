# 🔧 服务器安装指南

## 问题描述

上传到服务器后出现错误：`"python: command not found"`

这是因为服务器环境没有安装Python或Python不在系统PATH中。

## 🚀 解决方案

### 方案1: 安装Python（推荐）

#### Linux (Ubuntu/Debian)
```bash
# 更新包列表
sudo apt-get update

# 安装Python3
sudo apt-get install python3 python3-pip

# 安装Tesseract OCR
sudo apt-get install tesseract-ocr

# 安装Python依赖
pip3 install pytesseract pillow
```

#### Linux (CentOS/RHEL)
```bash
# 安装Python3
sudo yum install python3 python3-pip

# 安装Tesseract OCR
sudo yum install tesseract

# 安装Python依赖
pip3 install pytesseract pillow
```

#### Windows服务器
1. 下载Python: https://www.python.org/downloads/
2. 安装时勾选"Add Python to PATH"
3. 下载Tesseract: https://github.com/UB-Mannheim/tesseract/wiki
4. 安装Python依赖:
   ```cmd
   pip install pytesseract pillow
   ```

### 方案2: 使用智能Python检测（已实现）

我已经创建了 `SmartPythonOCR.php` 服务，它会自动检测可用的Python命令：

- 自动尝试 `python3`, `python`, 完整路径等
- 提供详细的错误信息
- 自动选择最佳Python命令

## 🔍 环境检测

运行环境检测脚本：
```bash
php server_environment_check.php
```

这将检查：
- Python安装状态
- Tesseract OCR安装状态
- 文件权限
- 目录结构

## 📊 当前系统状态

### 已实现的功能
- ✅ 智能Python命令检测
- ✅ 自动环境适配
- ✅ 详细错误报告
- ✅ 1080p高清支持
- ✅ 防抖功能
- ✅ 自动修正功能

### 错误处理
- ✅ 自动检测Python命令
- ✅ 提供安装建议
- ✅ 详细的调试信息
- ✅ 环境检测脚本

## 🎯 使用说明

1. **本地开发**：系统应该正常工作
2. **服务器部署**：
   - 运行 `php server_environment_check.php` 检测环境
   - 根据检测结果安装缺失的组件
   - 系统会自动使用最佳的Python命令

## 💡 故障排除

### 错误：`python: command not found`
**原因**：服务器没有安装Python或Python不在PATH中

**解决方案**：
1. 安装Python（见上面的安装指南）
2. 确保Python在PATH中
3. 重启Web服务器

### 错误：`pytesseract: No module named 'pytesseract'`
**原因**：缺少Python依赖

**解决方案**：
```bash
pip3 install pytesseract pillow
```

### 错误：`tesseract: command not found`
**原因**：没有安装Tesseract OCR引擎

**解决方案**：
```bash
# Linux
sudo apt-get install tesseract-ocr

# Windows
# 下载并安装Tesseract
```

## 🔧 手动修复

如果自动检测失败，可以手动指定Python路径：

1. 找到Python安装路径
2. 修改 `services/SmartPythonOCR.php` 中的 `$pythonCommands` 数组
3. 添加正确的Python路径

## 📞 技术支持

如果问题仍然存在：

1. 运行 `php server_environment_check.php` 获取详细信息
2. 检查服务器错误日志
3. 确认文件权限正确
4. 验证所有依赖已安装

## 🎉 系统优势

- **智能适配**：自动检测最佳Python命令
- **错误友好**：提供详细的错误信息和解决方案
- **跨平台**：支持Linux、Windows等系统
- **自动修复**：智能环境检测和适配

系统现在可以自动处理服务器环境差异，大大提高了部署的成功率！
