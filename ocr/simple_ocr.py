#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os

# 设置输出编码
sys.stdout.reconfigure(encoding='utf-8')
sys.stderr.reconfigure(encoding='utf-8')

def main():
    """简化的OCR脚本，用于测试"""
    try:
        print("🔍 简化OCR脚本启动", file=sys.stderr)
        
        # 检查参数
        if len(sys.argv) != 2:
            result = {
                'success': False,
                'message': 'Usage: python simple_ocr.py <image_path>'
            }
            print(json.dumps(result))
            sys.exit(1)
        
        image_path = sys.argv[1]
        print(f"📁 图像路径: {image_path}", file=sys.stderr)
        
        # 检查文件是否存在
        if not os.path.exists(image_path):
            result = {
                'success': False,
                'message': f'图像文件不存在: {image_path}'
            }
            print(json.dumps(result))
            sys.exit(1)
        
        print(f"✅ 图像文件存在，大小: {os.path.getsize(image_path)} bytes", file=sys.stderr)
        
        # 尝试导入库
        try:
            from PIL import Image
            print("✅ PIL导入成功", file=sys.stderr)
        except ImportError as e:
            result = {
                'success': False,
                'message': f'PIL库未安装: {e}'
            }
            print(json.dumps(result))
            sys.exit(1)
        
        try:
            import pytesseract
            print("✅ pytesseract导入成功", file=sys.stderr)
        except ImportError as e:
            result = {
                'success': False,
                'message': f'pytesseract库未安装: {e}'
            }
            print(json.dumps(result))
            sys.exit(1)
        
        # 尝试配置Tesseract
        try:
            # Windows路径
            possible_paths = [
                r'C:\Program Files\Tesseract-OCR\tesseract.exe',
                r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
                '/usr/bin/tesseract',
                '/usr/local/bin/tesseract',
                'tesseract'
            ]
            
            tesseract_found = False
            for path in possible_paths:
                try:
                    pytesseract.pytesseract.tesseract_cmd = path
                    version = pytesseract.get_tesseract_version()
                    print(f"✅ 找到Tesseract: {path} (版本: {version})", file=sys.stderr)
                    tesseract_found = True
                    break
                except:
                    continue
            
            if not tesseract_found:
                result = {
                    'success': False,
                    'message': '未找到Tesseract OCR引擎'
                }
                print(json.dumps(result))
                sys.exit(1)
                
        except Exception as e:
            result = {
                'success': False,
                'message': f'Tesseract配置失败: {e}'
            }
            print(json.dumps(result))
            sys.exit(1)
        
        # 尝试打开图像
        try:
            image = Image.open(image_path)
            print(f"✅ 图像打开成功: {image.size}, 模式: {image.mode}", file=sys.stderr)
        except Exception as e:
            result = {
                'success': False,
                'message': f'图像打开失败: {e}'
            }
            print(json.dumps(result))
            sys.exit(1)
        
        # 尝试OCR识别
        try:
            # 转换为灰度
            if image.mode != 'L':
                image = image.convert('L')
            
            # 简单OCR配置
            config = '--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'
            
            # 执行OCR
            text = pytesseract.image_to_string(image, config=config)
            
            # 清理结果
            cleaned_text = ''.join(c for c in text if c.isalnum()).upper()
            
            print(f"🔍 原始识别: '{text.strip()}'", file=sys.stderr)
            print(f"🔍 清理后: '{cleaned_text}'", file=sys.stderr)
            
            if cleaned_text and len(cleaned_text) >= 3:
                result = {
                    'success': True,
                    'plate_number': cleaned_text,
                    'confidence': 0.8,
                    'method': 'simple_ocr',
                    'raw_text': text.strip()
                }
            else:
                result = {
                    'success': False,
                    'message': '未能识别出有效的车牌号码',
                    'raw_text': text.strip()
                }
            
            print(json.dumps(result, ensure_ascii=False))
            
        except Exception as e:
            result = {
                'success': False,
                'message': f'OCR识别失败: {e}'
            }
            print(json.dumps(result))
            sys.exit(1)
            
    except Exception as e:
        result = {
            'success': False,
            'message': f'脚本执行异常: {e}'
        }
        print(json.dumps(result))
        sys.exit(1)

if __name__ == '__main__':
    main()
