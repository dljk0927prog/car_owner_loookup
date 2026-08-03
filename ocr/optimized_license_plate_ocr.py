#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
优化的车牌识别系统
平衡速度和准确度 - 3-5秒内完成识别
"""

import sys
import json
import os
import time
from PIL import Image, ImageEnhance, ImageFilter
import re

# 设置输出编码
import codecs
sys.stdout = codecs.getwriter('utf-8')(sys.stdout.detach())
sys.stderr = codecs.getwriter('utf-8')(sys.stderr.detach())

class OptimizedLicensePlateOCR:
    """优化的车牌识别类"""
    
    def __init__(self):
        # 配置Tesseract
        try:
            import pytesseract
            tesseract_path = r'C:\Program Files\Tesseract-OCR\tesseract.exe'
            pytesseract.pytesseract.tesseract_cmd = tesseract_path
            self.pytesseract = pytesseract
            print(f"✅ Tesseract已配置: {tesseract_path}", file=sys.stderr)
        except ImportError:
            print("❌ pytesseract未安装", file=sys.stderr)
            self.pytesseract = None
        
        # 优化的配置 - 只使用最有效的3个配置
        self.configs = [
            '--psm 8 --oem 3 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 7 --oem 3 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            '--psm 6 --oem 3 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
        ]
    
    def recognize_from_file(self, image_path):
        """从文件识别车牌"""
        start_time = time.time()
        
        try:
            if not self.pytesseract:
                return {
                    'success': False,
                    'message': 'pytesseract未安装'
                }
            
            print(f"🚀 开始识别: {image_path}", file=sys.stderr)
            
            # 加载图像
            image = Image.open(image_path)
            print(f"📊 图像尺寸: {image.size}, 模式: {image.mode}", file=sys.stderr)
            
            # 优化的预处理 - 只使用最有效的5种方法
            processed_images = self.optimized_preprocess(image)
            print(f"✨ 预处理完成，共{len(processed_images)}种方法", file=sys.stderr)
            
            best_result = None
            best_confidence = 0
            
            # 对每种预处理方法尝试最有效的配置
            for method_name, processed_img in processed_images:
                for config in self.configs:
                    try:
                        # 执行OCR
                        data = self.pytesseract.image_to_data(
                            processed_img, 
                            config=config, 
                            lang='eng',
                            output_type=self.pytesseract.Output.DICT
                        )
                        
                        # 提取文本
                        text_parts = []
                        confidences = []
                        for i, conf in enumerate(data['conf']):
                            if int(conf) > 30:  # 置信度阈值
                                text_parts.append(data['text'][i])
                                confidences.append(int(conf))
                        
                        if text_parts:
                            text = ''.join(text_parts).strip().upper()
                            text = self.clean_text(text)
                            
                            if text and len(text) >= 3:
                                avg_confidence = sum(confidences) / len(confidences) if confidences else 0
                                
                                print(f"  ✅ {method_name}: '{text}' (置信度: {avg_confidence:.1f}%)", file=sys.stderr)
                                
                                # 更新最佳结果
                                if avg_confidence > best_confidence:
                                    best_confidence = avg_confidence
                                    best_result = {
                                        'text': text,
                                        'confidence': avg_confidence / 100.0,
                                        'method': f'optimized_{method_name}'
                                    }
                                
                                # 如果找到高置信度结果，提前返回
                                if avg_confidence >= 60:
                                    print(f"🎯 高置信度结果，提前返回", file=sys.stderr)
                                    break
                    
                    except Exception as e:
                        print(f"  ❌ OCR失败: {e}", file=sys.stderr)
                        continue
                
                # 如果已经找到好结果，退出
                if best_result and best_confidence >= 60:
                    break
            
            end_time = time.time()
            processing_time = (end_time - start_time) * 1000
            
            if best_result:
                print(f"🎉 识别成功: '{best_result['text']}' (耗时: {processing_time:.0f}ms)", file=sys.stderr)
                return {
                    'success': True,
                    'plate_number': best_result['text'],
                    'confidence': best_result['confidence'],
                    'method': best_result['method'],
                    'original_text': best_result['text'],
                    'processing_time_ms': round(processing_time)
                }
            else:
                print(f"❌ 识别失败 (耗时: {processing_time:.0f}ms)", file=sys.stderr)
                return {
                    'success': False,
                    'message': '无法识别车牌，请确保图像清晰',
                    'processing_time_ms': round(processing_time)
                }
        
        except Exception as e:
            end_time = time.time()
            processing_time = (end_time - start_time) * 1000
            print(f"💥 识别异常: {e} (耗时: {processing_time:.0f}ms)", file=sys.stderr)
            return {
                'success': False,
                'message': f'识别过程发生错误: {str(e)}',
                'processing_time_ms': round(processing_time)
            }
    
    def optimized_preprocess(self, image):
        """优化的预处理 - 只使用最有效的5种方法"""
        processed = []
        
        # 转换为RGB
        if image.mode != 'RGB':
            image = image.convert('RGB')
        
        # 方法1: 高分辨率放大 + 灰度 + 高对比度
        gray = image.convert('L')
        enlarged = gray.resize((gray.width * 5, gray.height * 5), Image.LANCZOS)
        enhanced = ImageEnhance.Contrast(enlarged).enhance(3.5)
        enhanced = enhanced.filter(ImageFilter.SHARPEN)
        processed.append(('enlarged_enhanced', enhanced))
        
        # 方法2: 超高分辨率 + 边缘增强
        xlarge = image.resize((image.width * 6, image.height * 6), Image.LANCZOS)
        xlarge_gray = xlarge.convert('L')
        edge_enhanced = xlarge_gray.filter(ImageFilter.EDGE_ENHANCE_MORE)
        edge_enhanced = ImageEnhance.Contrast(edge_enhanced).enhance(2.5)
        processed.append(('xlarge_edge', edge_enhanced))
        
        # 方法3: 二值化
        binary = gray.point(lambda x: 255 if x > 128 else 0, mode='1').convert('L')
        binary_large = binary.resize((binary.width * 4, binary.height * 4), Image.LANCZOS)
        processed.append(('binary_large', binary_large))
        
        # 方法4: 去噪 + 锐化
        denoised = gray.filter(ImageFilter.MedianFilter(size=3))
        denoised = ImageEnhance.Contrast(denoised).enhance(2.8)
        denoised = denoised.filter(ImageFilter.SHARPEN)
        denoised_large = denoised.resize((denoised.width * 5, denoised.height * 5), Image.LANCZOS)
        processed.append(('denoised_sharp', denoised_large))
        
        # 方法5: 反色处理
        from PIL import ImageOps
        inverted = ImageOps.invert(gray)
        inverted_large = inverted.resize((inverted.width * 4, inverted.height * 4), Image.LANCZOS)
        processed.append(('inverted_large', inverted_large))
        
        return processed
    
    def clean_text(self, text):
        """清理识别文本"""
        if not text:
            return ""
        
        # 移除所有非字母数字字符
        cleaned = re.sub(r'[^A-Za-z0-9]', '', text)
        cleaned = cleaned.upper()
        
        # 智能字符修正（常见OCR错误）
        corrections = {
            'O': '0', 'I': '1', 'S': '5', 'B': '8',
            'Q': '0', 'D': '0', 'Z': '2'
        }
        
        # 只在合理的位置进行修正
        result = list(cleaned)
        if len(result) == 7:  # 马来西亚标准车牌格式 XXX9999
            # 前3位应该是字母
            for i in range(3):
                if result[i].isdigit():
                    # 数字转字母
                    digit_to_letter = {'0': 'O', '1': 'I', '2': 'Z', '5': 'S', '8': 'B'}
                    result[i] = digit_to_letter.get(result[i], result[i])
            
            # 后4位应该是数字
            for i in range(3, 7):
                if result[i].isalpha():
                    result[i] = corrections.get(result[i], result[i])
            
            return ''.join(result)
        
        return cleaned

def main():
    if len(sys.argv) != 2:
        print(json.dumps({
            'success': False,
            'message': 'Usage: python optimized_license_plate_ocr.py <image_path>'
        }))
        sys.exit(1)
    
    image_path = sys.argv[1]
    
    if not os.path.exists(image_path):
        print(json.dumps({
            'success': False,
            'message': f'Image file not found: {image_path}'
        }))
        sys.exit(1)
    
    # 执行识别
    ocr = OptimizedLicensePlateOCR()
    result = ocr.recognize_from_file(image_path)
    
    # 输出JSON结果
    print(json.dumps(result, ensure_ascii=False, indent=2))

if __name__ == '__main__':
    main()

