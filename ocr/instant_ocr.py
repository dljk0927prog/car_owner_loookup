#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os
import time

# 设置输出编码
sys.stdout.reconfigure(encoding='utf-8')
sys.stderr.reconfigure(encoding='utf-8')

# 极简OCR脚本 - 解决超时问题
print("🚀 极简OCR脚本启动", file=sys.stderr)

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

def quick_configure_tesseract():
    """快速配置Tesseract - 最小化时间"""
    # 尝试多个Tesseract路径
    tesseract_paths = [
        r'C:\Program Files\Tesseract-OCR\tesseract.exe',
        r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
        'tesseract',
        '/usr/bin/tesseract',
        '/usr/local/bin/tesseract'
    ]
    
    for path in tesseract_paths:
        try:
            pytesseract.pytesseract.tesseract_cmd = path
            pytesseract.get_tesseract_version()
            print(f"✅ Tesseract配置成功: {path}", file=sys.stderr)
            return True
        except:
            continue
    
    print("❌ Tesseract配置失败", file=sys.stderr)
    return False

def minimal_preprocess(image):
    """最小化图像预处理 - 只做必要处理"""
    print("⚡ 最小化预处理", file=sys.stderr)
    
    # 1. 转换为灰度
    if image.mode != 'L':
        image = image.convert('L')
    
    # 2. 放大图像以提高识别率
    width, height = image.size
    if width < 800:  # 对较小图像放大
        scale_factor = max(2, 800 // width)
        new_width = width * scale_factor
        new_height = height * scale_factor
        image = image.resize((new_width, new_height), Image.LANCZOS)
        print(f"📏 图像放大: {width}x{height} -> {new_width}x{new_height}", file=sys.stderr)
    
    # 3. 增强对比度
    from PIL import ImageEnhance
    enhancer = ImageEnhance.Contrast(image)
    image = enhancer.enhance(2.0)  # 增强对比度
    
    # 4. 增强锐度
    enhancer = ImageEnhance.Sharpness(image)
    image = enhancer.enhance(2.0)  # 增强锐度
    
    return image

def instant_recognize(image_path):
    """即时识别 - 最小化处理时间"""
    start_time = time.time()
    print(f"🚀 开始即时识别: {image_path}", file=sys.stderr)
    
    if not quick_configure_tesseract():
        return {
            'success': False,
            'message': 'Tesseract配置失败'
        }
    
    try:
        # 打开图像
        image = Image.open(image_path)
        print(f"📷 图像尺寸: {image.size}", file=sys.stderr)
        
        # 最小化预处理
        processed_image = minimal_preprocess(image)
        
        # 尝试多个OCR配置以提高准确率
        configs = [
            '--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 13 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 8',
            '--psm 7'
        ]
        
        best_result = None
        best_confidence = 0
        
        for config in configs:
            try:
                # 执行OCR
                text = pytesseract.image_to_string(processed_image, config=config, lang='eng')
                
                # 快速清理
                cleaned = ''.join(c for c in text if c.isalnum()).upper()
                # 非常保守的字符修正 - 只修正最明显的OCR错误
                cleaned = cleaned.replace('O', '0').replace('I', '1').replace('Q', '0').replace('D', '0').replace('L', '1')
                
                if cleaned and len(cleaned) >= 3:
                    # 简单置信度评估
                    confidence = min(95, len(cleaned) * 15)
                    
                    if confidence > best_confidence:
                        best_confidence = confidence
                        best_result = {
                            'text': cleaned,
                            'confidence': confidence,
                            'config': config,
                            'raw_text': text.strip()
                        }
                    
                    # 如果找到合理结果，提前结束
                    if confidence >= 80:
                        break
                        
            except Exception as e:
                print(f"⚠️ 配置 {config} 失败: {e}", file=sys.stderr)
                continue
        
        if best_result:
            cleaned = best_result['text']
            text = best_result['raw_text']
            
            end_time = time.time()
            processing_time = (end_time - start_time) * 1000
            
            print(f"⚡ 处理时间: {processing_time:.1f}ms", file=sys.stderr)
            print(f"✅ 识别成功: '{cleaned}'", file=sys.stderr)
            return {
                'success': True,
                'plate_number': cleaned,
                'confidence': best_result['confidence'] / 100.0,
                'method': 'instant_ocr',
                'original_text': cleaned,
                'processing_time_ms': round(processing_time),
                'config_used': best_result['config']
            }
        
        # 如果没有找到任何结果
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        
        print(f"⚠️ 所有配置都识别失败", file=sys.stderr)
        return {
            'success': False,
            'message': '无法识别车牌号码',
            'processing_time_ms': round(processing_time),
            'raw_text': ''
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
        print("🚀 极简OCR启动", file=sys.stderr)
        
        if len(sys.argv) != 2:
            print(json.dumps({
                'success': False,
                'message': 'Usage: python instant_ocr.py <image_path>'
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
        
        # 执行即时识别
        result = instant_recognize(image_path)
        
        print(f"🎉 识别完成: {result}", file=sys.stderr)
        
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
