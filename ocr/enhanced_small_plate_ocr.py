#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os
import re
import traceback
import time
import math

# 添加调试输出
print("🔍 增强OCR脚本启动 - 支持小尺寸车牌识别", file=sys.stderr)

try:
    from PIL import Image, ImageEnhance, ImageFilter, ImageOps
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
    """自动配置Tesseract路径"""
    print("🔍 开始配置Tesseract路径", file=sys.stderr)
    
    try:
        # 可能的Tesseract路径
        possible_paths = [
            r'C:\Program Files\Tesseract-OCR\tesseract.exe',
            r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
            '/usr/bin/tesseract',
            '/usr/local/bin/tesseract',
            'tesseract'
        ]
        
        for i, path in enumerate(possible_paths):
            print(f"🔍 尝试路径 {i+1}: {path}", file=sys.stderr)
            try:
                pytesseract.pytesseract.tesseract_cmd = path
                version = pytesseract.get_tesseract_version()
                print(f"✅ 找到Tesseract: {path} (版本: {version})", file=sys.stderr)
                return True
            except Exception as e:
                print(f"❌ 路径 {path} 失败: {e}", file=sys.stderr)
                continue
        
        print("❌ 未找到可用的Tesseract路径", file=sys.stderr)
        return False
        
    except Exception as e:
        print(f"❌ Tesseract配置异常: {e}", file=sys.stderr)
        print(f"❌ 异常详情: {traceback.format_exc()}", file=sys.stderr)
        return False

def detect_license_plate_regions(image):
    """检测图像中可能的车牌区域"""
    print("🔍 开始检测车牌区域", file=sys.stderr)
    
    width, height = image.size
    print(f"📐 图像尺寸: {width}x{height}", file=sys.stderr)
    
    # 定义可能的车牌区域（基于车牌比例和位置）
    regions = []
    
    # 1. 全图检测
    regions.append({
        'name': 'full_image',
        'bbox': (0, 0, width, height),
        'scale': 1.0,
        'priority': 1
    })
    
    # 2. 中心区域检测（车牌通常在图像中心）
    center_x, center_y = width // 2, height // 2
    center_size = min(width, height) // 2
    regions.append({
        'name': 'center_region',
        'bbox': (center_x - center_size//2, center_y - center_size//2, 
                center_x + center_size//2, center_y + center_size//2),
        'scale': 1.0,
        'priority': 2
    })
    
    # 3. 下半部分检测（车牌通常在图像下半部分）
    regions.append({
        'name': 'lower_half',
        'bbox': (0, height//2, width, height),
        'scale': 1.0,
        'priority': 3
    })
    
    # 4. 多尺度检测
    scales = [1.5, 2.0, 2.5, 3.0]
    for scale in scales:
        # 计算放大后的尺寸
        new_width = int(width * scale)
        new_height = int(height * scale)
        
        # 如果放大后尺寸合理，添加到检测区域
        if new_width <= 4000 and new_height <= 4000:
            regions.append({
                'name': f'scaled_{scale}x',
                'bbox': (0, 0, width, height),
                'scale': scale,
                'priority': 4
            })
    
    print(f"🎯 检测到 {len(regions)} 个候选区域", file=sys.stderr)
    return regions

def enhance_image_for_small_plates(image, scale_factor=2.0):
    """为小尺寸车牌优化图像"""
    print(f"🔧 图像增强 - 缩放因子: {scale_factor}", file=sys.stderr)
    
    # 1. 放大图像
    if scale_factor > 1.0:
        width, height = image.size
        new_size = (int(width * scale_factor), int(height * scale_factor))
        image = image.resize(new_size, Image.LANCZOS)
        print(f"📏 图像放大: {width}x{height} -> {new_size[0]}x{new_size[1]}", file=sys.stderr)
    
    # 2. 转换为灰度
    if image.mode != 'L':
        image = image.convert('L')
    
    # 3. 增强对比度
    enhancer = ImageEnhance.Contrast(image)
    image = enhancer.enhance(2.0)
    
    # 4. 增强锐度
    enhancer = ImageEnhance.Sharpness(image)
    image = enhancer.enhance(2.0)
    
    # 5. 降噪处理
    image = image.filter(ImageFilter.MedianFilter(size=3))
    
    # 6. 边缘增强
    image = image.filter(ImageFilter.EDGE_ENHANCE_MORE)
    
    return image

def preprocess_for_small_plates(image):
    """为小尺寸车牌创建多种预处理版本"""
    print("🔧 创建多种预处理版本", file=sys.stderr)
    
    processed_images = []
    
    # 1. 原始图像
    processed_images.append(('original', image))
    
    # 2. 不同缩放因子的增强图像
    scales = [1.5, 2.0, 2.5, 3.0]
    for scale in scales:
        try:
            enhanced = enhance_image_for_small_plates(image, scale)
            processed_images.append((f'enhanced_{scale}x', enhanced))
        except Exception as e:
            print(f"⚠️ 缩放 {scale}x 失败: {e}", file=sys.stderr)
            continue
    
    # 3. 二值化处理
    try:
        binary = image.convert('L').point(lambda x: 0 if x < 128 else 255, '1').convert('L')
        processed_images.append(('binary', binary))
    except Exception as e:
        print(f"⚠️ 二值化失败: {e}", file=sys.stderr)
    
    # 4. 反色处理
    try:
        inverted = ImageOps.invert(image.convert('L'))
        processed_images.append(('inverted', inverted))
    except Exception as e:
        print(f"⚠️ 反色失败: {e}", file=sys.stderr)
    
    print(f"✅ 创建了 {len(processed_images)} 个预处理版本", file=sys.stderr)
    return processed_images

def recognize_with_multiple_configs(image, configs):
    """使用多种Tesseract配置进行识别"""
    results = []
    
    for config in configs:
        try:
            # OCR识别
            text = pytesseract.image_to_string(image, config=config, lang='eng')
            
            # 获取置信度
            try:
                data = pytesseract.image_to_data(image, config=config, lang='eng', output_type=pytesseract.Output.DICT)
                confidences = [int(conf) for conf in data['conf'] if int(conf) > 0]
                confidence = sum(confidences) / len(confidences) if confidences else 0
            except:
                confidence = 50
            
            # 清理文字
            cleaned = clean_plate_text(text)
            
            if cleaned and len(cleaned) >= 3:
                results.append({
                    'text': cleaned,
                    'confidence': confidence / 100.0,
                    'config': config,
                    'raw_text': text.strip()
                })
                print(f"  ✅ 识别: '{cleaned}' (置信度: {confidence:.1f}%, 配置: {config[:20]})", file=sys.stderr)
        
        except Exception as e:
            print(f"  ❌ 配置 {config[:20]} 失败: {e}", file=sys.stderr)
            continue
    
    return results

def clean_plate_text(text):
    """清理车牌文字"""
    if not text:
        return ""
    
    # 移除所有非字母数字字符
    cleaned = re.sub(r'[^A-Za-z0-9]', '', text)
    
    # 常见的OCR错误修正
    cleaned = cleaned.replace('O', '0').replace('I', '1').replace('S', '5').replace('B', '8')
    cleaned = cleaned.replace('G', '6').replace('T', '7').replace('Z', '2')
    
    # 过滤掉过短或过长的结果
    if 3 <= len(cleaned) <= 10:
        return cleaned.upper()
    
    return ""

def recognize_license_plate(image_path):
    """识别车牌号码 - 增强版，支持小尺寸车牌"""
    start_time = time.time()
    print(f"🚀 开始增强OCR识别: {image_path}", file=sys.stderr)
    
    if not configure_tesseract():
        return {
            'success': False,
            'message': 'Tesseract配置失败'
        }
    
    try:
        # 打开图像
        image = Image.open(image_path)
        print(f"📷 原始图像尺寸: {image.size}", file=sys.stderr)
        
        # 检测可能的车牌区域
        regions = detect_license_plate_regions(image)
        
        # Tesseract配置 - 针对小尺寸车牌优化
        configs = [
            '--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 6 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 13 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 8 --oem 3 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 7 --oem 3 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'
        ]
        
        all_results = []
        best_result = None
        best_confidence = 0
        
        # 对每个区域进行识别
        for region in regions:
            print(f"🎯 处理区域: {region['name']}", file=sys.stderr)
            
            # 提取区域
            if region['bbox'] != (0, 0, image.size[0], image.size[1]):
                region_image = image.crop(region['bbox'])
            else:
                region_image = image.copy()
            
            # 应用缩放
            if region['scale'] > 1.0:
                width, height = region_image.size
                new_size = (int(width * region['scale']), int(height * region['scale']))
                region_image = region_image.resize(new_size, Image.LANCZOS)
                print(f"📏 区域缩放: {region['scale']}x", file=sys.stderr)
            
            # 创建多种预处理版本
            processed_images = preprocess_for_small_plates(region_image)
            
            # 对每个预处理版本进行识别
            for method_name, processed_img in processed_images:
                print(f"🔍 尝试方法: {method_name}", file=sys.stderr)
                
                results = recognize_with_multiple_configs(processed_img, configs)
                
                for result in results:
                    result['region'] = region['name']
                    result['method'] = method_name
                    result['scale'] = region['scale']
                    all_results.append(result)
                    
                    # 更新最佳结果
                    if result['confidence'] > best_confidence:
                        best_confidence = result['confidence']
                        best_result = result
        
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        
        print(f"⏱️ 处理时间: {processing_time:.1f}ms", file=sys.stderr)
        print(f"📊 总共尝试: {len(all_results)} 次识别", file=sys.stderr)
        
        if best_result:
            print(f"🎉 最佳结果: '{best_result['text']}' (置信度: {best_result['confidence']:.2f})", file=sys.stderr)
            return {
                'success': True,
                'plate_number': best_result['text'],
                'confidence': best_result['confidence'],
                'method': f"enhanced_ocr_{best_result['method']}_{best_result['region']}",
                'original_text': best_result['text'],
                'processing_time_ms': round(processing_time),
                'all_results': all_results,
                'best_result_details': {
                    'region': best_result['region'],
                    'method': best_result['method'],
                    'scale': best_result['scale'],
                    'config': best_result['config']
                }
            }
        else:
            return {
                'success': False,
                'message': '无法识别车牌号码',
                'processing_time_ms': round(processing_time),
                'all_results': all_results
            }
    
    except Exception as e:
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        print(f"💥 识别异常: {e}", file=sys.stderr)
        print(f"💥 异常详情: {traceback.format_exc()}", file=sys.stderr)
        
        return {
            'success': False,
            'message': f'识别过程中发生错误: {str(e)}',
            'processing_time_ms': round(processing_time)
        }

def main():
    try:
        print("🚀 开始增强OCR识别主程序", file=sys.stderr)
        
        if len(sys.argv) != 2:
            error_msg = 'Usage: python enhanced_small_plate_ocr.py <image_path>'
            print(f"❌ 参数错误: {error_msg}", file=sys.stderr)
            print(json.dumps({
                'success': False,
                'message': error_msg
            }))
            sys.exit(1)
        
        image_path = sys.argv[1]
        print(f"📁 图像路径: {image_path}", file=sys.stderr)
        
        if not os.path.exists(image_path):
            error_msg = f'图像文件不存在: {image_path}'
            print(f"❌ 文件错误: {error_msg}", file=sys.stderr)
            print(json.dumps({
                'success': False,
                'message': error_msg
            }))
            sys.exit(1)
        
        print(f"✅ 图像文件存在，大小: {os.path.getsize(image_path)} bytes", file=sys.stderr)
        
        # 配置Tesseract
        print("🔧 开始配置Tesseract", file=sys.stderr)
        if not configure_tesseract():
            error_msg = 'Tesseract配置失败'
            print(f"❌ 配置失败: {error_msg}", file=sys.stderr)
            print(json.dumps({
                'success': False,
                'message': error_msg
            }))
            sys.exit(1)
        
        print("✅ Tesseract配置成功", file=sys.stderr)
        
        # 执行识别
        print("🎯 开始执行增强车牌识别", file=sys.stderr)
        result = recognize_license_plate(image_path)
        
        print(f"🎉 识别完成，结果: {result}", file=sys.stderr)
        
        # 输出JSON结果
        print(json.dumps(result, ensure_ascii=False))
        
    except Exception as e:
        error_msg = f'增强OCR脚本执行异常: {str(e)}'
        print(f"💥 脚本异常: {error_msg}", file=sys.stderr)
        print(f"💥 异常详情: {traceback.format_exc()}", file=sys.stderr)
        
        print(json.dumps({
            'success': False,
            'message': error_msg,
            'traceback': traceback.format_exc()
        }))
        sys.exit(1)

if __name__ == '__main__':
    main()
