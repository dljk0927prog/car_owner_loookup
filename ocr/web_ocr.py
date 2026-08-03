#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import sys
import json
import os
import re
import traceback

# 添加调试输出
print("🔍 OCR脚本启动", file=sys.stderr)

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
            r'C:\Program Files\Tesseract-OCR\tesseract.exe',  # Windows默认
            r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',  # Windows 32位
            '/usr/bin/tesseract',  # Linux
            '/usr/local/bin/tesseract',  # macOS
            'tesseract'  # 系统PATH中
        ]
        
        for i, path in enumerate(possible_paths):
            print(f"🔍 尝试路径 {i+1}: {path}", file=sys.stderr)
            try:
                pytesseract.pytesseract.tesseract_cmd = path
                # 测试路径是否有效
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

def preprocess_image(image_path):
    """图像预处理，提高识别准确率"""
    try:
        image = Image.open(image_path)
        
        # 转换为RGB
        if image.mode != 'RGB':
            image = image.convert('RGB')
        
        # 多种预处理方法
        processed_images = []
        
        # 1. 原始图像
        processed_images.append(('original', image))
        
        # 2. 灰度图
        gray = image.convert('L')
        processed_images.append(('gray', gray))
        
        # 3. 高对比度
        enhancer = ImageEnhance.Contrast(gray)
        high_contrast = enhancer.enhance(2.0)
        processed_images.append(('contrast', high_contrast))
        
        # 4. 锐化
        sharp = gray.filter(ImageFilter.SHARPEN)
        processed_images.append(('sharp', sharp))
        
        # 5. 二值化
        binary = gray.point(lambda x: 255 if x > 128 else 0, mode='1')
        processed_images.append(('binary', binary.convert('L')))
        
        # 6. 反色
        inverted = ImageOps.invert(gray)
        processed_images.append(('inverted', inverted))
        
        return processed_images
        
    except Exception as e:
        print(f"❌ 图像预处理失败: {e}", file=sys.stderr)
        return [('original', Image.open(image_path))]

def clean_plate_text(text):
    """清理车牌文字"""
    if not text:
        return ""
    
    # 移除特殊字符，只保留字母数字
    cleaned = re.sub(r'[^A-Za-z0-9]', '', text)
    
    # 常见错误字符替换
    replacements = {
        'O': '0', 'o': '0',
        'I': '1', 'l': '1', '|': '1',
        'S': '5', 's': '5',
        'B': '8', 'b': '8',
        'G': '6', 'g': '6',
        'Z': '2', 'z': '2'
    }
    
    for old, new in replacements.items():
        cleaned = cleaned.replace(old, new)
    
    return cleaned.upper()

def recognize_license_plate(image_path):
    """车牌识别主函数"""
    try:
        import pytesseract
        import time
        
        start_time = time.time()
        
        print(f"🎯 开始识别车牌: {image_path}", file=sys.stderr)
        
        # 预处理图像
        processed_images = preprocess_image(image_path)
        print(f"📊 预处理完成，共{len(processed_images)}种方法", file=sys.stderr)
        
        # OCR配置
        configs = [
            '--psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 6 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 8',
            '--psm 7'
        ]
        
        best_result = None
        best_confidence = 0
        all_results = []
        
        # 尝试不同的预处理方法
        for method_name, img in processed_images:
            print(f"🔍 尝试方法: {method_name}", file=sys.stderr)
            
            for config in configs:
                try:
                    # OCR识别
                    text = pytesseract.image_to_string(img, config=config, lang='eng')
                    
                    # 获取置信度
                    try:
                        data = pytesseract.image_to_data(img, config=config, lang='eng', output_type=pytesseract.Output.DICT)
                        confidences = [int(conf) for conf in data['conf'] if int(conf) > 0]
                        confidence = sum(confidences) / len(confidences) if confidences else 0
                    except:
                        confidence = 50
                    
                    # 清理文字
                    cleaned = clean_plate_text(text)
                    
                    if cleaned and len(cleaned) >= 3:
                        result = {
                            'text': cleaned,
                            'confidence': confidence / 100.0,
                            'method': f'{method_name}_{config[:10]}',
                            'raw_text': text.strip()
                        }
                        
                        all_results.append(result)
                        print(f"  ✅ 识别: '{cleaned}' (置信度: {confidence:.1f}%)", file=sys.stderr)
                        
                        # 选择最佳结果
                        if confidence > best_confidence:
                            best_confidence = confidence
                            best_result = result
                        
                        # 高置信度提前退出
                        if confidence >= 70:
                            break
                
                except Exception as e:
                    print(f"  ❌ 识别失败: {e}", file=sys.stderr)
                    continue
        
        end_time = time.time()
        processing_time = (end_time - start_time) * 1000
        
        if best_result:
            print(f"🎯 最佳结果: '{best_result['text']}' (置信度: {best_result['confidence']*100:.1f}%)", file=sys.stderr)
            return {
                'success': True,
                'plate_number': best_result['text'],
                'confidence': best_result['confidence'],
                'method': best_result['method'],
                'processing_time_ms': round(processing_time)
            }
        else:
            print(f"❌ 识别失败", file=sys.stderr)
            return {
                'success': False,
                'message': '无法识别车牌号码',
                'processing_time_ms': round(processing_time)
            }
            
    except Exception as e:
        print(f"💥 识别过程出错: {e}", file=sys.stderr)
        return {
            'success': False,
            'message': f'识别失败: {str(e)}'
        }

def main():
    try:
        print("🚀 开始OCR识别主程序", file=sys.stderr)
        
        if len(sys.argv) != 2:
            error_msg = 'Usage: python web_ocr.py <image_path>'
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
        print("🎯 开始执行车牌识别", file=sys.stderr)
        result = recognize_license_plate(image_path)
        
        print(f"🎉 识别完成，结果: {result}", file=sys.stderr)
        
        # 输出JSON结果
        print(json.dumps(result, ensure_ascii=False))
        
    except Exception as e:
        error_msg = f'OCR脚本执行异常: {str(e)}'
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