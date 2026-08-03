#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os
import time

# Python环境诊断工具
print("🔍 Python环境诊断工具启动", file=sys.stderr)

def check_python_environment():
    """检查Python环境"""
    print("🐍 检查Python环境", file=sys.stderr)
    
    try:
        import sys
        print(f"✅ Python版本: {sys.version}", file=sys.stderr)
        
        # 检查必要的库
        libraries = {
            'PIL': 'Pillow',
            'pytesseract': 'pytesseract',
            'cv2': 'opencv-python'
        }
        
        for lib, name in libraries.items():
            try:
                __import__(lib)
                print(f"✅ {name} 库可用", file=sys.stderr)
            except ImportError:
                print(f"❌ {name} 库不可用", file=sys.stderr)
                return False
        
        return True
        
    except Exception as e:
        print(f"❌ Python环境检查失败: {e}", file=sys.stderr)
        return False

def check_tesseract():
    """检查Tesseract OCR"""
    print("🔍 检查Tesseract OCR", file=sys.stderr)
    
    try:
        import pytesseract
        
        # 尝试配置Tesseract
        paths = [
            r'C:\Program Files\Tesseract-OCR\tesseract.exe',
            r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
            '/usr/bin/tesseract',
            'tesseract'
        ]
        
        for path in paths:
            try:
                pytesseract.pytesseract.tesseract_cmd = path
                version = pytesseract.get_tesseract_version()
                print(f"✅ Tesseract版本: {version}", file=sys.stderr)
                print(f"✅ Tesseract路径: {path}", file=sys.stderr)
                return True
            except:
                continue
        
        print("❌ Tesseract配置失败", file=sys.stderr)
        return False
        
    except Exception as e:
        print(f"❌ Tesseract检查失败: {e}", file=sys.stderr)
        return False

def test_ocr_functionality():
    """测试OCR功能"""
    print("🧪 测试OCR功能", file=sys.stderr)
    
    try:
        from PIL import Image
        import pytesseract
        
        # 创建一个简单的测试图像
        from PIL import ImageDraw, ImageFont
        
        # 创建白色背景图像
        img = Image.new('RGB', (200, 50), color='white')
        draw = ImageDraw.Draw(img)
        
        # 尝试使用默认字体
        try:
            font = ImageFont.load_default()
        except:
            font = None
        
        # 绘制测试文本
        text = "TEST123"
        draw.text((10, 15), text, fill='black', font=font)
        
        # 保存测试图像
        test_image_path = 'test_ocr_temp.jpg'
        img.save(test_image_path)
        
        print(f"📷 创建测试图像: {test_image_path}", file=sys.stderr)
        
        # 执行OCR测试
        start_time = time.time()
        
        # 使用简单配置
        config = '--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'
        result = pytesseract.image_to_string(img, config=config, lang='eng')
        
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        
        print(f"⚡ OCR测试完成，耗时: {processing_time:.1f}ms", file=sys.stderr)
        print(f"📝 识别结果: '{result.strip()}'", file=sys.stderr)
        
        # 清理测试文件
        if os.path.exists(test_image_path):
            os.remove(test_image_path)
        
        return {
            'success': True,
            'result': result.strip(),
            'processing_time_ms': round(processing_time)
        }
        
    except Exception as e:
        print(f"❌ OCR功能测试失败: {e}", file=sys.stderr)
        return {
            'success': False,
            'error': str(e)
        }

def main():
    try:
        print("🔍 开始Python环境诊断", file=sys.stderr)
        
        # 检查Python环境
        python_ok = check_python_environment()
        
        # 检查Tesseract
        tesseract_ok = check_tesseract()
        
        # 测试OCR功能
        ocr_test = test_ocr_functionality()
        
        # 输出诊断结果
        result = {
            'python_environment': python_ok,
            'tesseract_available': tesseract_ok,
            'ocr_functionality': ocr_test,
            'overall_status': python_ok and tesseract_ok and ocr_test['success']
        }
        
        print(f"📊 诊断结果: {result}", file=sys.stderr)
        
        # 输出JSON结果
        print(json.dumps(result, ensure_ascii=False))
        
    except Exception as e:
        print(json.dumps({
            'success': False,
            'error': f'诊断工具异常: {str(e)}'
        }))
        sys.exit(1)

if __name__ == '__main__':
    main()
