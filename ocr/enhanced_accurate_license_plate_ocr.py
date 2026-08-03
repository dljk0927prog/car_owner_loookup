#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import codecs
import os
from PIL import Image, ImageEnhance, ImageOps, ImageFilter
import re

# 设置输出编码
sys.stdout = codecs.getwriter('utf-8')(sys.stdout.detach())
sys.stderr = codecs.getwriter('utf-8')(sys.stderr.detach())

def configure_tesseract():
    """配置Tesseract路径"""
    try:
        import pytesseract
        
        # 设置Tesseract路径（Windows）
        tesseract_path = r'C:\Program Files\Tesseract-OCR\tesseract.exe'
        pytesseract.pytesseract.tesseract_cmd = tesseract_path
        
        print(f"✅ 已配置Tesseract路径: {tesseract_path}", file=sys.stderr)
        return True
        
    except ImportError:
        print("❌ pytesseract未安装", file=sys.stderr)
        return False
    except Exception as e:
        print(f"❌ 配置失败: {e}", file=sys.stderr)
        return False

def enhanced_preprocessing(image):
    """增强的图像预处理 - 针对1080p高清图像优化"""
    try:
        processed_images = []
        
        # 转换为RGB模式
        if image.mode != 'RGB':
            image = image.convert('RGB')
        
        # 方法1: 原始图像
        processed_images.append(('original', image))
        
        # 方法2: 灰度图
        gray = image.convert('L')
        processed_images.append(('gray', gray))
        
        # 方法3: 高对比度增强（针对1080p优化）
        enhancer = ImageEnhance.Contrast(gray)
        high_contrast = enhancer.enhance(2.5)
        processed_images.append(('high_contrast', high_contrast))
        
        # 方法4: 锐化处理（提高清晰度）
        sharpened = gray.filter(ImageFilter.SHARPEN)
        sharpened = sharpened.filter(ImageFilter.SHARPEN)  # 双重锐化
        processed_images.append(('sharpened', sharpened))
        
        # 方法5: 自适应二值化
        binary = gray.point(lambda x: 255 if x > 150 else 0, mode='1')
        processed_images.append(('binary', binary.convert('L')))
        
        # 方法6: 反色处理
        inverted = ImageOps.invert(gray)
        processed_images.append(('inverted', inverted))
        
        # 方法7: 去噪+增强
        denoised = gray.filter(ImageFilter.MedianFilter(size=3))
        enhancer = ImageEnhance.Contrast(denoised)
        denoised_enhanced = enhancer.enhance(2.0)
        processed_images.append(('denoised_enhanced', denoised_enhanced))
        
        # 方法8: 边缘增强
        edge_enhanced = gray.filter(ImageFilter.EDGE_ENHANCE_MORE)
        processed_images.append(('edge_enhanced', edge_enhanced))
        
        return processed_images
        
    except Exception as e:
        print(f"❌ 图像预处理失败: {e}", file=sys.stderr)
        return [('original', image)]

def enhanced_accurate_ocr(image_path):
    """增强准确率的车牌OCR识别 - 针对1080p优化"""
    try:
        import pytesseract
        import time
        
        start_time = time.time()
        
        # 配置Tesseract路径
        tesseract_path = r'C:\Program Files\Tesseract-OCR\tesseract.exe'
        pytesseract.pytesseract.tesseract_cmd = tesseract_path
        
        print(f"🎯 增强准确率OCR识别: {image_path}", file=sys.stderr)
        
        # 加载图像
        image = Image.open(image_path)
        print(f"📊 图像信息: {image.size}, 模式: {image.mode}", file=sys.stderr)
        
        # 增强预处理
        processed_images = enhanced_preprocessing(image)
        print(f"📊 增强预处理完成，共{len(processed_images)}种方法", file=sys.stderr)
        
        # 增强OCR配置（更多配置提高准确率）
        enhanced_configs = [
            '--psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',  # 单行+字符限制
            '--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',  # 单词+字符限制
            '--psm 6 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',  # 单块+字符限制
            '--psm 7 --oem 3 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',  # LSTM引擎
            '--psm 8 --oem 3 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',  # LSTM引擎
        ]
        
        best_result = None
        best_confidence = 0
        all_results = []
        
        # 优先级排序（针对1080p优化）
        priority_methods = ['sharpened', 'high_contrast', 'inverted', 'denoised_enhanced', 'gray', 'edge_enhanced', 'binary', 'original']
        
        for method_name in priority_methods:
            # 找到对应的处理图像
            processed_img = None
            for name, img in processed_images:
                if name == method_name:
                    processed_img = img
                    break
            
            if not processed_img:
                continue
                
            print(f"🔍 尝试方法: {method_name}", file=sys.stderr)
            
            for config in enhanced_configs:
                try:
                    print(f"  🔍 配置: {config}", file=sys.stderr)
                    
                    # 执行OCR识别
                    text = pytesseract.image_to_string(processed_img, config=config, lang='eng')
                    
                    # 获取置信度数据
                    try:
                        data = pytesseract.image_to_data(processed_img, config=config, lang='eng', output_type=pytesseract.Output.DICT)
                        confidences = [int(conf) for conf in data['conf'] if int(conf) > 0]
                        avg_confidence = sum(confidences) / len(confidences) if confidences else 0
                    except:
                        avg_confidence = 50
                    
                    # 清理文字
                    cleaned_text = clean_license_plate_text(text)
                    
                    if cleaned_text and len(cleaned_text) >= 3:
                        result_info = {
                            'text': cleaned_text,
                            'confidence': avg_confidence / 100.0,
                            'method': f'enhanced_{method_name}_{config.replace("--", "").replace(" ", "_").replace("-c", "c")}',
                            'raw_text': text.strip()
                        }
                        
                        all_results.append(result_info)
                        
                        print(f"  ✅ 识别结果: '{cleaned_text}' (置信度: {avg_confidence:.1f}%)", file=sys.stderr)
                        
                        # 更新最佳结果（优先选择高置信度）
                        if avg_confidence > best_confidence:
                            best_confidence = avg_confidence
                            best_result = result_info
                        
                        # 如果置信度足够高，可以提前退出
                        if avg_confidence >= 60:
                            print(f"🎯 找到高置信度结果: '{cleaned_text}' ({avg_confidence:.1f}%)", file=sys.stderr)
                            break
                    
                except Exception as e:
                    print(f"  ❌ OCR失败: {e}", file=sys.stderr)
                    continue
            
            # 如果已经找到高置信度结果，可以退出
            if best_result and best_confidence >= 60:
                break
        
        # 如果没有找到任何结果，尝试最宽松的配置
        if not best_result:
            print("🔄 尝试最宽松的识别...", file=sys.stderr)
            try:
                text = pytesseract.image_to_string(image, lang='eng')
                cleaned_text = clean_license_plate_text(text)
                
                if cleaned_text:
                    best_result = {
                        'text': cleaned_text,
                        'confidence': 0.3,
                        'method': 'enhanced_loose',
                        'raw_text': text.strip()
                    }
                    print(f"  ✅ 宽松识别: '{cleaned_text}'", file=sys.stderr)
            except Exception as e:
                print(f"  ❌ 宽松识别失败: {e}", file=sys.stderr)
        
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        
        # 返回结果
        if best_result:
            print(f"🎯 最佳识别结果: '{best_result['text']}' (置信度: {best_result['confidence']*100:.1f}%, 耗时: {processing_time:.0f}ms)", file=sys.stderr)
            return {
                'success': True,
                'plate_number': best_result['text'],
                'confidence': best_result['confidence'],
                'method': f'enhanced_accurate_{best_result["method"]}',
                'original_text': best_result['raw_text'],
                'corrected': False,
                'analysis_reason': f'增强准确率OCR识别，使用{best_result["method"]}方法',
                'processing_time_ms': round(processing_time),
                'all_results': all_results[:5]
            }
        else:
            print(f"❌ 识别失败 (耗时: {processing_time:.0f}ms)", file=sys.stderr)
            return {
                'success': False,
                'message': '无法从图像中识别出车牌号码，请确保图像清晰且包含车牌',
                'processing_time_ms': round(processing_time)
            }
            
    except Exception as e:
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        print(f"💥 OCR识别失败: {e} (耗时: {processing_time:.0f}ms)", file=sys.stderr)
        return {
            'success': False,
            'message': f'OCR识别过程中发生错误: {str(e)}',
            'processing_time_ms': round(processing_time)
        }

def clean_license_plate_text(text):
    """专门针对车牌的文字清理"""
    if not text:
        return ""
    
    # 移除所有非字母数字字符，只保留字母、数字和空格
    cleaned = re.sub(r'[^A-Za-z0-9\s]', '', text)
    
    # 移除多余空格
    cleaned = re.sub(r'\s+', ' ', cleaned).strip()
    
    # 车牌格式验证和清理
    if cleaned:
        # 移除明显的错误字符替换
        cleaned = cleaned.replace('O', '0').replace('I', '1').replace('S', '5').replace('B', '8')
        
        # 确保至少包含字母和数字
        has_letter = any(c.isalpha() for c in cleaned)
        has_digit = any(c.isdigit() for c in cleaned)
        
        # 车牌应该同时包含字母和数字，长度在3-10之间
        if has_letter and has_digit and 3 <= len(cleaned) <= 10:
            return cleaned.upper()
        elif len(cleaned) >= 3 and len(cleaned) <= 10:
            # 如果只有字母或只有数字，但长度合理，也返回
            return cleaned.upper()
    
    return ""

def main():
    if len(sys.argv) != 2:
        print(json.dumps({
            'success': False,
            'message': 'Usage: python enhanced_accurate_license_plate_ocr.py <image_path>'
        }))
        sys.exit(1)
    
    image_path = sys.argv[1]
    
    if not os.path.exists(image_path):
        print(json.dumps({
            'success': False,
            'message': f'Image file not found: {image_path}'
        }))
        sys.exit(1)
    
    # 配置Tesseract
    if not configure_tesseract():
        print(json.dumps({
            'success': False,
            'message': '无法配置Tesseract，请检查pytesseract安装'
        }))
        sys.exit(1)
    
    # 执行增强准确率OCR识别
    result = enhanced_accurate_ocr(image_path)
    
    # 输出JSON结果到stdout
    print(json.dumps(result, ensure_ascii=False, indent=2))

if __name__ == '__main__':
    main()
