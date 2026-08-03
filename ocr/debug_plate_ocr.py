#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os
import time

# 设置输出编码
sys.stdout.reconfigure(encoding='utf-8')
sys.stderr.reconfigure(encoding='utf-8')

# 调试车牌OCR脚本 - 详细分析识别过程
print("🔍 调试车牌OCR脚本启动", file=sys.stderr)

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

def debug_image_processing(image_path):
    """调试图像处理过程"""
    print(f"🔍 开始调试图像处理: {image_path}", file=sys.stderr)
    
    # 打开原始图像
    image = Image.open(image_path)
    print(f"📷 原始图像: {image.size}, 模式: {image.mode}", file=sys.stderr)
    
    # 保存原始图像用于调试
    debug_dir = "debug"
    if not os.path.exists(debug_dir):
        os.makedirs(debug_dir)
    
    # 1. 转换为灰度
    if image.mode != 'L':
        gray_image = image.convert('L')
        gray_image.save(f"{debug_dir}/01_grayscale.jpg")
        print("💾 保存灰度图像: debug/01_grayscale.jpg", file=sys.stderr)
    else:
        gray_image = image
    
    # 2. 放大图像
    width, height = gray_image.size
    scale_factor = max(4, 1600 // width)  # 放大到至少1600px宽度
    new_width = width * scale_factor
    new_height = height * scale_factor
    resized_image = gray_image.resize((new_width, new_height), Image.LANCZOS)
    resized_image.save(f"{debug_dir}/02_resized.jpg")
    print(f"💾 保存放大图像: debug/02_resized.jpg ({new_width}x{new_height})", file=sys.stderr)
    
    # 3. 增强对比度
    enhancer = ImageEnhance.Contrast(resized_image)
    contrast_image = enhancer.enhance(3.0)
    contrast_image.save(f"{debug_dir}/03_contrast.jpg")
    print("💾 保存对比度增强图像: debug/03_contrast.jpg", file=sys.stderr)
    
    # 4. 增强锐度
    enhancer = ImageEnhance.Sharpness(contrast_image)
    sharp_image = enhancer.enhance(3.0)
    sharp_image.save(f"{debug_dir}/04_sharp.jpg")
    print("💾 保存锐度增强图像: debug/04_sharp.jpg", file=sys.stderr)
    
    # 5. 增强亮度
    enhancer = ImageEnhance.Brightness(sharp_image)
    bright_image = enhancer.enhance(1.3)
    bright_image.save(f"{debug_dir}/05_bright.jpg")
    print("💾 保存亮度增强图像: debug/05_bright.jpg", file=sys.stderr)
    
    # 6. 应用锐化滤镜
    final_image = bright_image.filter(ImageFilter.SHARPEN)
    final_image.save(f"{debug_dir}/06_final.jpg")
    print("💾 保存最终处理图像: debug/06_final.jpg", file=sys.stderr)
    
    return final_image

def test_all_ocr_configs(image):
    """测试所有OCR配置"""
    print("🧪 测试所有OCR配置", file=sys.stderr)
    
    # 扩展的OCR配置列表
    configs = [
        ('--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '单行文本+字符限制'),
        ('--psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '单个文本行+字符限制'),
        ('--psm 13 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789', '原始行+字符限制'),
        ('--psm 8', '单行文本'),
        ('--psm 7', '单个文本行'),
        ('--psm 13', '原始行'),
        ('--psm 6', '统一文本块'),
        ('--psm 10', '单个字符'),
        ('--psm 11', '稀疏文本'),
        ('--psm 12', '稀疏文本+OSD')
    ]
    
    results = []
    
    for config, description in configs:
        try:
            print(f"🔍 测试配置: {description}", file=sys.stderr)
            print(f"   命令: {config}", file=sys.stderr)
            
            # 执行OCR
            text = pytesseract.image_to_string(image, config=config, lang='eng')
            
            # 清理结果
            cleaned = ''.join(c for c in text if c.isalnum()).upper()
            
            # 常见错误修正
            corrections = {
                'O': '0', 'I': '1', 'S': '5', 'B': '8', 'G': '6', 'Z': '2', 'T': '7'
            }
            for wrong, correct in corrections.items():
                cleaned = cleaned.replace(wrong, correct)
            
            result = {
                'config': config,
                'description': description,
                'raw_text': text.strip(),
                'cleaned_text': cleaned,
                'length': len(cleaned),
                'success': len(cleaned) >= 3
            }
            
            results.append(result)
            
            print(f"   原始: '{text.strip()}'", file=sys.stderr)
            print(f"   清理: '{cleaned}' (长度: {len(cleaned)})", file=sys.stderr)
            
            if result['success']:
                print(f"   ✅ 成功!", file=sys.stderr)
            else:
                print(f"   ❌ 失败", file=sys.stderr)
                
        except Exception as e:
            print(f"   💥 异常: {e}", file=sys.stderr)
            results.append({
                'config': config,
                'description': description,
                'error': str(e),
                'success': False
            })
    
    return results

def main():
    try:
        print("🔍 调试车牌OCR启动", file=sys.stderr)
        
        if len(sys.argv) != 2:
            print(json.dumps({
                'success': False,
                'message': 'Usage: python debug_plate_ocr.py <image_path>'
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
        
        # 配置Tesseract
        if not configure_tesseract():
            print(json.dumps({
                'success': False,
                'message': 'Tesseract配置失败'
            }))
            sys.exit(1)
        
        # 调试图像处理
        processed_image = debug_image_processing(image_path)
        
        # 测试所有OCR配置
        results = test_all_ocr_configs(processed_image)
        
        # 分析结果
        successful_results = [r for r in results if r.get('success', False)]
        
        if successful_results:
            # 选择最佳结果
            best_result = max(successful_results, key=lambda x: len(x['cleaned_text']))
            
            print(f"🎉 最佳识别结果: '{best_result['cleaned_text']}'", file=sys.stderr)
            print(f"   使用配置: {best_result['description']}", file=sys.stderr)
            
            final_result = {
                'success': True,
                'plate_number': best_result['cleaned_text'],
                'confidence': 0.9,
                'method': 'debug_plate_ocr',
                'original_text': best_result['cleaned_text'],
                'processing_time_ms': 1000,
                'config_used': best_result['config'],
                'all_results': results
            }
        else:
            print("❌ 所有配置都识别失败", file=sys.stderr)
            final_result = {
                'success': False,
                'message': '无法识别车牌号码',
                'all_results': results
            }
        
        # 输出结果
        print(json.dumps(final_result, ensure_ascii=False))
        
    except Exception as e:
        print(json.dumps({
            'success': False,
            'message': f'脚本异常: {str(e)}'
        }))
        sys.exit(1)

if __name__ == '__main__':
    main()
