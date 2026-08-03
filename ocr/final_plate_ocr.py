#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os
import time

# 设置输出编码
sys.stdout.reconfigure(encoding='utf-8')
sys.stderr.reconfigure(encoding='utf-8')

# 最终优化的车牌OCR脚本
print("🏆 最终车牌OCR脚本启动", file=sys.stderr)

try:
    from PIL import Image, ImageEnhance, ImageFilter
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
    """配置Tesseract路径"""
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
            version = pytesseract.get_tesseract_version()
            print(f"✅ Tesseract配置成功: {path} (版本: {version})", file=sys.stderr)
            return True
        except:
            continue
    
    print("❌ Tesseract配置失败", file=sys.stderr)
    return False

def optimize_image_for_plate(image):
    """优化图像以提高车牌识别率"""
    print("🔧 优化图像处理", file=sys.stderr)
    
    # 1. 转换为灰度
    if image.mode != 'L':
        image = image.convert('L')
    
    # 2. 放大图像到合适尺寸
    width, height = image.size
    if width < 1600:  # 放大到至少1600px宽度
        scale_factor = max(4, 1600 // width)
        new_width = width * scale_factor
        new_height = height * scale_factor
        image = image.resize((new_width, new_height), Image.LANCZOS)
        print(f"📏 图像放大: {width}x{height} -> {new_width}x{new_height}", file=sys.stderr)
    
    # 3. 增强对比度
    enhancer = ImageEnhance.Contrast(image)
    image = enhancer.enhance(3.0)
    
    # 4. 增强锐度
    enhancer = ImageEnhance.Sharpness(image)
    image = enhancer.enhance(3.0)
    
    # 5. 增强亮度
    enhancer = ImageEnhance.Brightness(image)
    image = enhancer.enhance(1.3)
    
    # 6. 应用锐化滤镜
    image = image.filter(ImageFilter.SHARPEN)
    
    return image

def recognize_license_plate(image_path):
    """识别车牌号码"""
    start_time = time.time()
    print(f"🏆 开始最终车牌识别: {image_path}", file=sys.stderr)
    
    if not configure_tesseract():
        return {
            'success': False,
            'message': 'Tesseract配置失败'
        }
    
    try:
        # 打开图像
        image = Image.open(image_path)
        print(f"📷 原始图像: {image.size}", file=sys.stderr)
        
        # 优化图像
        optimized_image = optimize_image_for_plate(image)
        
        # 基于调试结果的最佳配置
        best_configs = [
            '--psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 6 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 10 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 11 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 12 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'
        ]
        
        results = []
        
        for i, config in enumerate(best_configs):
            try:
                print(f"🔍 尝试配置 {i+1}: {config}", file=sys.stderr)
                
                # 执行OCR
                text = pytesseract.image_to_string(optimized_image, config=config, lang='eng')
                
                # 清理和修正结果
                cleaned = clean_and_correct_plate_text(text)
                
                if cleaned and len(cleaned) >= 3:
                    confidence = calculate_confidence(cleaned, text)
                    
                    result = {
                        'text': cleaned,
                        'confidence': confidence,
                        'config': config,
                        'raw_text': text.strip()
                    }
                    
                    results.append(result)
                    
                    print(f"📊 配置 {i+1} 结果: '{cleaned}' (置信度: {confidence:.1f}%)", file=sys.stderr)
                    
                    # 如果找到高质量结果，提前结束
                    if confidence >= 90:
                        break
                        
            except Exception as e:
                print(f"⚠️ 配置 {i+1} 失败: {e}", file=sys.stderr)
                continue
        
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        
        if results:
            # 选择最佳结果
            best_result = max(results, key=lambda x: x['confidence'])
            
            print(f"🎉 最佳识别结果: '{best_result['text']}' (置信度: {best_result['confidence']:.1f}%)", file=sys.stderr)
            
            return {
                'success': True,
                'plate_number': best_result['text'],
                'confidence': best_result['confidence'] / 100.0,
                'method': 'final_plate_ocr',
                'original_text': best_result['text'],
                'processing_time_ms': round(processing_time),
                'config_used': best_result['config'],
                'raw_text': best_result['raw_text']
            }
        else:
            print(f"❌ 所有配置都识别失败", file=sys.stderr)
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

def clean_and_correct_plate_text(text):
    """清理和修正车牌文本"""
    if not text:
        return ""
    
    # 移除所有非字母数字字符
    cleaned = ''.join(c for c in text if c.isalnum()).upper()
    
    # 非常保守的字符修正 - 只修正最明显的OCR错误
    # 基于实际测试，只修正那些确实经常被误识别的字符
    corrections = {
        'O': '0',  # 字母O经常被误识别为数字0
        'I': '1',  # 字母I经常被误识别为数字1
        'Q': '0',  # 字母Q经常被误识别为数字0
        'D': '0',  # 字母D经常被误识别为数字0
        'L': '1'   # 字母L经常被误识别为数字1
    }
    
    corrected = cleaned
    for wrong, correct in corrections.items():
        corrected = corrected.replace(wrong, correct)
    
    return corrected

def calculate_confidence(cleaned_text, raw_text):
    """计算识别置信度"""
    confidence = 0
    
    # 基础长度评分
    if len(cleaned_text) >= 6:
        confidence += 25
    elif len(cleaned_text) >= 4:
        confidence += 15
    
    # 字符类型评分
    has_letters = any(c.isalpha() for c in cleaned_text)
    has_numbers = any(c.isdigit() for c in cleaned_text)
    
    if has_letters and has_numbers:
        confidence += 35
    elif has_letters or has_numbers:
        confidence += 20
    
    # 长度合理性评分
    if 4 <= len(cleaned_text) <= 8:
        confidence += 20
    
    # 原始文本质量评分
    if raw_text.strip():
        valid_chars = sum(1 for c in raw_text if c.isalnum())
        if valid_chars > 0:
            confidence += min(20, valid_chars * 3)
    
    return min(100, confidence)

def main():
    try:
        print("🏆 最终车牌OCR启动", file=sys.stderr)
        
        if len(sys.argv) != 2:
            print(json.dumps({
                'success': False,
                'message': 'Usage: python final_plate_ocr.py <image_path>'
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
        
        # 执行车牌识别
        result = recognize_license_plate(image_path)
        
        print(f"🏆 识别完成: {result}", file=sys.stderr)
        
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
