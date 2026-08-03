#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os
import time

# 设置输出编码
sys.stdout.reconfigure(encoding='utf-8')
sys.stderr.reconfigure(encoding='utf-8')

# 超快速OCR脚本 - 优化识别速度
print("⚡ 超快速OCR脚本启动", file=sys.stderr)

try:
    from PIL import Image
    print("✅ PIL导入成功", file=sys.stderr)
except ImportError as e:
    print(f"❌ PIL导入失败: {e}", file=sys.stderr)
    sys.exit(1)

try:
    import pytesseract
    print("✅ pytesseract导入成功", file=sys.stderr)
except ImportError as e:
    print(f"❌ pytesseract导入失败: {e}", file=sys.stderr)
    sys.exit(1)

def configure_tesseract():
    """快速配置Tesseract路径"""
    try:
        # 只尝试最常用的路径
        paths = [
            r'C:\Program Files\Tesseract-OCR\tesseract.exe',
            '/usr/bin/tesseract',
            'tesseract'
        ]
        
        for path in paths:
            try:
                pytesseract.pytesseract.tesseract_cmd = path
                pytesseract.get_tesseract_version()
                print(f"✅ Tesseract路径: {path}", file=sys.stderr)
                return True
            except:
                continue
        
        return False
    except:
        return False

def fast_preprocess(image):
    """快速图像预处理 - 只做必要的处理"""
    print("⚡ 快速预处理", file=sys.stderr)
    
    # 1. 转换为灰度
    if image.mode != 'L':
        image = image.convert('L')
    
    # 2. 简单放大 (只做一次2x放大)
    width, height = image.size
    if width < 800:  # 只对小图像放大
        image = image.resize((width * 2, height * 2), Image.LANCZOS)
        print(f"📏 图像放大: {width}x{height} -> {width*2}x{height*2}", file=sys.stderr)
    
    # 3. 增强对比度
    from PIL import ImageEnhance
    enhancer = ImageEnhance.Contrast(image)
    image = enhancer.enhance(1.5)  # 降低对比度增强，提高速度
    
    return image

def fast_recognize(image_path):
    """超快速识别 - 最小化处理时间"""
    start_time = time.time()
    print(f"⚡ 开始超快速识别: {image_path}", file=sys.stderr)
    
    if not configure_tesseract():
        return {
            'success': False,
            'message': 'Tesseract配置失败'
        }
    
    try:
        # 打开图像
        image = Image.open(image_path)
        print(f"📷 原始图像: {image.size}", file=sys.stderr)
        
        # 快速预处理
        processed_image = fast_preprocess(image)
        
        # 使用最快的Tesseract配置
        fast_configs = [
            '--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'
        ]
        
        best_result = None
        best_confidence = 0
        
        # 只尝试2种最快配置
        for config in fast_configs:
            try:
                text = pytesseract.image_to_string(processed_image, config=config, lang='eng')
                
                # 快速清理
                cleaned = ''.join(c for c in text if c.isalnum()).upper()
                cleaned = cleaned.replace('O', '0').replace('I', '1').replace('S', '5').replace('B', '8')
                
                if cleaned and len(cleaned) >= 3:
                    # 简单置信度计算
                    confidence = min(90, len(cleaned) * 15)  # 简化置信度计算
                    
                    result = {
                        'text': cleaned,
                        'confidence': confidence / 100.0,
                        'config': config,
                        'raw_text': text.strip()
                    }
                    
                    print(f"⚡ 识别: '{cleaned}' (置信度: {confidence:.1f}%)", file=sys.stderr)
                    
                    if confidence > best_confidence:
                        best_confidence = confidence
                        best_result = result
                    
                    # 如果置信度足够高，立即返回
                    if confidence >= 70:
                        break
            
            except Exception as e:
                print(f"⚠️ 配置失败: {e}", file=sys.stderr)
                continue
        
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        
        print(f"⚡ 处理时间: {processing_time:.1f}ms", file=sys.stderr)
        
        if best_result:
            return {
                'success': True,
                'plate_number': best_result['text'],
                'confidence': best_result['confidence'],
                'method': 'ultra_fast_ocr',
                'original_text': best_result['text'],
                'processing_time_ms': round(processing_time),
                'config_used': best_result['config']
            }
        else:
            return {
                'success': False,
                'message': '无法识别车牌号码',
                'processing_time_ms': round(processing_time)
            }
    
    except Exception as e:
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        print(f"💥 识别异常: {e}", file=sys.stderr)
        
        return {
            'success': False,
            'message': f'识别失败: {str(e)}',
            'processing_time_ms': round(processing_time)
        }

def main():
    try:
        print("⚡ 超快速OCR启动", file=sys.stderr)
        
        if len(sys.argv) != 2:
            print(json.dumps({
                'success': False,
                'message': 'Usage: python ultra_fast_ocr.py <image_path>'
            }))
            sys.exit(1)
        
        image_path = sys.argv[1]
        
        if not os.path.exists(image_path):
            print(json.dumps({
                'success': False,
                'message': f'图像文件不存在: {image_path}'
            }))
            sys.exit(1)
        
        print(f"📁 图像路径: {image_path}", file=sys.stderr)
        
        # 执行超快速识别
        result = fast_recognize(image_path)
        
        print(f"⚡ 识别完成: {result}", file=sys.stderr)
        
        # 输出结果
        print(json.dumps(result, ensure_ascii=False))
        
    except Exception as e:
        print(json.dumps({
            'success': False,
            'message': f'脚本异常: {str(e)}'
        }))
        sys.exit(1)

if __name__ == '__main__':
    main()
