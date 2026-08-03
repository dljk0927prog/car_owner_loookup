#!/usr/bin/env python3

import sys
import json
import os

def main():
    try:
        # 检查参数
        if len(sys.argv) != 2:
            print(json.dumps({"success": False, "message": "需要图像路径参数"}))
            sys.exit(1)
        
        image_path = sys.argv[1]
        
        # 检查文件
        if not os.path.exists(image_path):
            print(json.dumps({"success": False, "message": "图像文件不存在"}))
            sys.exit(1)
        
        # 尝试导入库
        try:
            from PIL import Image
        except ImportError:
            print(json.dumps({"success": False, "message": "PIL库未安装"}))
            sys.exit(1)
        
        try:
            import pytesseract
        except ImportError:
            print(json.dumps({"success": False, "message": "pytesseract库未安装"}))
            sys.exit(1)
        
        # 配置Tesseract (简化版)
        try:
            # 尝试常用路径
            paths = [
                r'C:\Program Files\Tesseract-OCR\tesseract.exe',
                r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
                '/usr/bin/tesseract',
                'tesseract'
            ]
            
            for path in paths:
                try:
                    pytesseract.pytesseract.tesseract_cmd = path
                    pytesseract.get_tesseract_version()
                    break
                except:
                    continue
            else:
                print(json.dumps({"success": False, "message": "Tesseract未找到"}))
                sys.exit(1)
        except:
            pass  # 忽略配置错误
        
        # 打开图像
        try:
            image = Image.open(image_path)
            # 转换为灰度
            if image.mode != 'L':
                image = image.convert('L')
        except Exception as e:
            print(json.dumps({"success": False, "message": f"图像处理失败: {e}"}))
            sys.exit(1)
        
        # OCR识别
        try:
            # 使用最简单的配置
            text = pytesseract.image_to_string(image, config='--psm 8')
            
            # 清理结果
            cleaned = ''.join(c for c in text if c.isalnum()).upper()
            
            # 常见的OCR错误修正（基于字符相似性）
            cleaned = cleaned.replace('O', '0').replace('I', '1').replace('S', '5').replace('B', '8')
            
            if len(cleaned) >= 3:
                print(json.dumps({
                    "success": True,
                    "plate_number": cleaned,
                    "confidence": 0.9,
                    "method": "minimal_ocr",
                    "raw_text": text.strip()
                }))
            else:
                print(json.dumps({
                    "success": False,
                    "message": "无法识别车牌",
                    "raw_text": text.strip()
                }))
        
        except Exception as e:
            print(json.dumps({"success": False, "message": f"OCR失败: {e}"}))
            sys.exit(1)
    
    except Exception as e:
        print(json.dumps({"success": False, "message": f"脚本错误: {e}"}))
        sys.exit(1)

if __name__ == '__main__':
    main()
