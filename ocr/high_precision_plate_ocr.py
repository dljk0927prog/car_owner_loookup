#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os
import time
from PIL import Image, ImageEnhance, ImageFilter
import pytesseract

sys.stdout.reconfigure(encoding='utf-8')
sys.stderr.reconfigure(encoding='utf-8')

print("🎯 高精度车牌OCR脚本启动", file=sys.stderr)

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

def advanced_image_preprocessing(image):
    """高级图像预处理 - 多步骤优化"""
    print("🔧 高级图像预处理", file=sys.stderr)
    
    # 1. 转换为灰度
    if image.mode != 'L':
        image = image.convert('L')
    
    # 2. 智能尺寸调整
    width, height = image.size
    print(f"📷 原始图像尺寸: {width}x{height}", file=sys.stderr)
    
    # 根据原始尺寸智能调整
    if width < 800:
        scale_factor = 6  # 小图像大幅放大
    elif width < 1200:
        scale_factor = 4  # 中等图像适度放大
    else:
        scale_factor = 2  # 大图像轻微放大
    
    new_width = width * scale_factor
    new_height = height * scale_factor
    image = image.resize((new_width, new_height), Image.LANCZOS)
    print(f"📏 图像放大: {width}x{height} -> {new_width}x{new_height} (倍数: {scale_factor})", file=sys.stderr)
    
    # 3. 自适应对比度增强
    enhancer = ImageEnhance.Contrast(image)
    image = enhancer.enhance(2.2)  # 降低对比度增强，避免过度处理
    
    # 4. 适度锐度增强
    enhancer = ImageEnhance.Sharpness(image)
    image = enhancer.enhance(2.0)  # 降低锐度增强
    
    # 5. 亮度微调
    enhancer = ImageEnhance.Brightness(image)
    image = enhancer.enhance(1.1)  # 轻微亮度调整
    
    # 6. 降噪处理
    image = image.filter(ImageFilter.MedianFilter(size=3))
    
    # 7. 边缘增强
    image = image.filter(ImageFilter.UnsharpMask(radius=1, percent=120, threshold=2))
    
    return image

def comprehensive_ocr_recognition(image):
    """综合OCR识别 - 使用多种配置"""
    print("🔍 开始综合OCR识别", file=sys.stderr)
    
    # 多种OCR配置，按优先级排序
    ocr_configs = [
        # 高优先级配置
        ('--psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '单行文本+字符限制'),
        ('--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '单行文本+字符限制'),
        ('--psm 6 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '统一文本块+字符限制'),
        
        # 中等优先级配置
        ('--psm 7', '单行文本'),
        ('--psm 8', '单行文本'),
        ('--psm 6', '统一文本块'),
        
        # 备用配置
        ('--psm 13 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '原始行+字符限制'),
        ('--psm 10 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '单个字符+字符限制'),
        ('--psm 11 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '稀疏文本+字符限制'),
        ('--psm 12 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '稀疏文本+OSD+字符限制'),
    ]
    
    results = []
    
    for i, (config, description) in enumerate(ocr_configs):
        print(f"🔍 尝试配置 {i+1}: {description}", file=sys.stderr)
        try:
            text = pytesseract.image_to_string(image, config=config, lang='eng')
            cleaned = clean_and_correct_plate_text(text)
            
            if cleaned and len(cleaned) >= 3:
                confidence = calculate_confidence(cleaned, text)
                result = {
                    'text': cleaned,
                    'confidence': confidence,
                    'config': config,
                    'description': description,
                    'raw_text': text.strip()
                }
                results.append(result)
                print(f"📊 配置 {i+1} 结果: '{cleaned}' (置信度: {confidence:.1f}%)", file=sys.stderr)
                
                # 如果置信度很高，可以提前返回
                if confidence >= 95:
                    print(f"🎉 高置信度结果，提前返回", file=sys.stderr)
                    break
            else:
                print(f"⚠️ 配置 {i+1} 结果无效: '{text.strip()}'", file=sys.stderr)
                
        except Exception as e:
            print(f"❌ 配置 {i+1} 失败: {e}", file=sys.stderr)
            continue
    
    return results

def clean_and_correct_plate_text(text):
    """智能清理和修正车牌文本 - 保守修正策略"""
    if not text:
        return ""
    
    # 移除所有非字母数字字符
    cleaned = ''.join(c for c in text if c.isalnum()).upper()
    
    # 保守的字符修正 - 只修正最明显的OCR错误
    corrections = {
        # 只修正最明显的OCR错误
        'O': '0',  # 字母O -> 数字0 (最常见)
        'I': '1',  # 字母I -> 数字1 (最常见)
        'Q': '0',  # 字母Q -> 数字0 (常见)
        'D': '0',  # 字母D -> 数字0 (常见)
        'L': '1',  # 字母L -> 数字1 (常见)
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
        confidence += 30
    elif len(cleaned_text) >= 4:
        confidence += 20
    elif len(cleaned_text) >= 3:
        confidence += 10
    
    # 字符类型分布评分
    num_alpha = sum(c.isalpha() for c in cleaned_text)
    num_digit = sum(c.isdigit() for c in cleaned_text)
    
    if num_alpha > 0 and num_digit > 0:
        confidence += 25  # 混合类型加分
    elif num_alpha == 0 or num_digit == 0:
        confidence -= 15  # 纯字母或纯数字减分
    
    # 原始文本质量评分
    if raw_text and len(raw_text) > 0:
        # 检查原始文本是否包含合理的字符
        valid_chars = sum(1 for c in raw_text if c.isalnum())
        if valid_chars >= len(cleaned_text):
            confidence += 20
        else:
            confidence -= 10
    
    # 车牌格式合理性评分
    if len(cleaned_text) >= 6:
        # 检查是否像车牌格式（通常前2-3个是字母，后面是数字）
        if num_alpha >= 2 and num_digit >= 3:
            confidence += 25
    
    return max(0, min(100, confidence))

def recognize_license_plate(image_path):
    """识别车牌号码 - 主函数"""
    start_time = time.time()
    print(f"🎯 开始高精度车牌识别: {image_path}", file=sys.stderr)
    
    if not configure_tesseract():
        return {
            'success': False,
            'message': 'Tesseract配置失败'
        }
    
    try:
        # 打开图像
        image = Image.open(image_path)
        print(f"📷 原始图像: {image.size}", file=sys.stderr)
        
        # 高级图像预处理
        processed_image = advanced_image_preprocessing(image)
        
        # 综合OCR识别
        results = comprehensive_ocr_recognition(processed_image)
        
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        
        if results:
            # 选择最佳结果
            best_result = max(results, key=lambda x: x['confidence'])
            
            print(f"🎉 最佳识别结果: '{best_result['text']}' (置信度: {best_result['confidence']:.1f}%)", file=sys.stderr)
            print(f"⚡ 处理时间: {processing_time:.1f}ms", file=sys.stderr)
            
            return {
                'success': True,
                'plate_number': best_result['text'],
                'confidence': best_result['confidence'] / 100.0,
                'method': 'high_precision_plate_ocr',
                'original_text': best_result['text'],
                'processing_time_ms': round(processing_time),
                'config_used': best_result['config'],
                'raw_text': best_result['raw_text'],
                'all_results': results  # 包含所有尝试的结果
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

def main():
    print("🎯 高精度车牌OCR启动", file=sys.stderr)
    
    if len(sys.argv) != 2:
        print(json.dumps({'success': False, 'message': 'Usage: python high_precision_plate_ocr.py <image_path>'}))
        sys.exit(1)
    
    image_path = sys.argv[1]
    
    if not os.path.exists(image_path):
        print(json.dumps({'success': False, 'message': f'图像文件不存在: {image_path}'}))
        sys.exit(1)
    
    result = recognize_license_plate(image_path)
    print(f"🎯 识别完成: {result}", file=sys.stderr)
    print(json.dumps(result, ensure_ascii=False))

if __name__ == '__main__':
    main()
