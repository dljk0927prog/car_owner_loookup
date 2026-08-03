#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import os
import json

def test_environment():
    """测试Python环境"""
    print("=== Python环境测试 ===", file=sys.stderr)
    
    # 1. 测试Python版本
    print(f"Python版本: {sys.version}", file=sys.stderr)
    
    # 2. 测试必需库
    required_modules = ['pytesseract', 'PIL']
    for module in required_modules:
        try:
            __import__(module)
            print(f"✅ {module} 已安装", file=sys.stderr)
        except ImportError as e:
            print(f"❌ {module} 未安装: {e}", file=sys.stderr)
            return False
    
    # 3. 测试Tesseract
    try:
        import pytesseract
        version = pytesseract.get_tesseract_version()
        print(f"✅ Tesseract版本: {version}", file=sys.stderr)
    except Exception as e:
        print(f"❌ Tesseract错误: {e}", file=sys.stderr)
        return False
    
    return True

def test_image_processing():
    """测试图像处理"""
    print("=== 图像处理测试 ===", file=sys.stderr)
    
    try:
        from PIL import Image
        
        # 创建测试图像
        img = Image.new('RGB', (100, 50), color='white')
        print("✅ PIL图像创建成功", file=sys.stderr)
        
        return True
    except Exception as e:
        print(f"❌ 图像处理错误: {e}", file=sys.stderr)
        return False

def test_tesseract_paths():
    """测试Tesseract路径"""
    print("=== Tesseract路径测试 ===", file=sys.stderr)
    
    possible_paths = [
        r'C:\Program Files\Tesseract-OCR\tesseract.exe',
        r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
        '/usr/bin/tesseract',
        '/usr/local/bin/tesseract',
        'tesseract'
    ]
    
    import pytesseract
    
    for path in possible_paths:
        try:
            pytesseract.pytesseract.tesseract_cmd = path
            version = pytesseract.get_tesseract_version()
            print(f"✅ 找到Tesseract: {path} (版本: {version})", file=sys.stderr)
            return True
        except Exception as e:
            print(f"❌ 路径 {path} 失败: {e}", file=sys.stderr)
            continue
    
    print("❌ 所有Tesseract路径都失败", file=sys.stderr)
    return False

def main():
    """主测试函数"""
    print("🔍 开始Python环境诊断...", file=sys.stderr)
    
    # 输出JSON结果
    result = {
        'success': False,
        'python_version': sys.version,
        'modules': {},
        'tesseract_found': False,
        'tesseract_path': None,
        'errors': []
    }
    
    # 测试模块
    modules = ['pytesseract', 'PIL', 'cv2']
    for module in modules:
        try:
            __import__(module)
            result['modules'][module] = True
        except ImportError:
            result['modules'][module] = False
            result['errors'].append(f"{module} 未安装")
    
    # 测试Tesseract
    try:
        import pytesseract
        possible_paths = [
            r'C:\Program Files\Tesseract-OCR\tesseract.exe',
            r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
            '/usr/bin/tesseract',
            '/usr/local/bin/tesseract',
            'tesseract'
        ]
        
        for path in possible_paths:
            try:
                pytesseract.pytesseract.tesseract_cmd = path
                version = pytesseract.get_tesseract_version()
                result['tesseract_found'] = True
                result['tesseract_path'] = path
                result['tesseract_version'] = str(version)
                break
            except:
                continue
                
    except Exception as e:
        result['errors'].append(f"Tesseract测试失败: {e}")
    
    # 设置成功标志
    result['success'] = (
        result['modules'].get('pytesseract', False) and
        result['modules'].get('PIL', False) and
        result['tesseract_found']
    )
    
    # 输出结果
    print(json.dumps(result, ensure_ascii=False, indent=2))

if __name__ == '__main__':
    main()
