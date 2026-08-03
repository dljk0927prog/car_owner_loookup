#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Improved license plate OCR.
Fixes: full-frame garbage reads (e.g. VS2277 -> C0SSVSE34CCF) and fake 100% confidence.
"""

import sys
import json
import os
import re
import time
from PIL import Image, ImageEnhance, ImageFilter, ImageOps
import pytesseract

sys.stdout.reconfigure(encoding='utf-8')
sys.stderr.reconfigure(encoding='utf-8')

# Malaysian / common plate patterns (letters then digits, optional trailing letters)
PLATE_PATTERNS = [
    re.compile(r'\b([A-Z]{1,3}\s?[0-9]{1,4}[A-Z]?)\b'),   # VS2277, ABC1234, W1234A
    re.compile(r'\b([A-Z]{2,4}[0-9]{2,4})\b'),              # compact
    re.compile(r'\b([0-9]{1,4}[A-Z]{1,3})\b'),              # digit-first variants
]

# Soft max length for a single plate token
MAX_PLATE_LEN = 10
MIN_PLATE_LEN = 4


def configure_tesseract():
    tesseract_paths = [
        r'C:\Program Files\Tesseract-OCR\tesseract.exe',
        r'C:\Program Files (x86)\Tesseract-OCR\tesseract.exe',
        'tesseract',
        '/usr/bin/tesseract',
        '/usr/local/bin/tesseract',
    ]
    for path in tesseract_paths:
        try:
            pytesseract.pytesseract.tesseract_cmd = path
            version = pytesseract.get_tesseract_version()
            print(f"Tesseract OK: {path} ({version})", file=sys.stderr)
            return True
        except Exception:
            continue
    print("Tesseract config failed", file=sys.stderr)
    return False


def get_roi_crops(image):
    """Crop regions where plates usually appear (avoid whole-frame noise)."""
    w, h = image.size
    crops = []

    # Center box (~60% width/height) — primary
    cw, ch = int(w * 0.65), int(h * 0.45)
    cx, cy = w // 2, int(h * 0.55)
    left = max(0, cx - cw // 2)
    top = max(0, cy - ch // 2)
    right = min(w, left + cw)
    bottom = min(h, top + ch)
    crops.append(('center', image.crop((left, top, right, bottom))))

    # Lower-middle (bumper / grille area)
    lw, lh = int(w * 0.7), int(h * 0.35)
    lx = max(0, (w - lw) // 2)
    ly = max(0, int(h * 0.50))
    crops.append(('lower', image.crop((lx, ly, min(w, lx + lw), min(h, ly + lh)))))

    # Tight center for close-up plates
    tw, th = int(w * 0.45), int(h * 0.28)
    tx = max(0, (w - tw) // 2)
    ty = max(0, int(h * 0.40))
    crops.append(('tight', image.crop((tx, ty, min(w, tx + tw), min(h, ty + th)))))

    # Full image last (fallback only)
    crops.append(('full', image))

    return crops


def preprocess(image):
    """Prepare a crop for OCR without destroying plate characters."""
    if image.mode != 'RGB':
        image = image.convert('RGB')

    gray = image.convert('L')

    # Upscale small crops so characters are readable
    w, h = gray.size
    min_side = min(w, h)
    if min_side < 200:
        scale = max(3, 400 // max(min_side, 1))
    elif min_side < 400:
        scale = 2
    else:
        scale = 1

    if scale > 1:
        gray = gray.resize((w * scale, h * scale), Image.LANCZOS)

    # Mild enhance — avoid over-processing
    gray = ImageEnhance.Contrast(gray).enhance(1.6)
    gray = ImageEnhance.Sharpness(gray).enhance(1.4)
    gray = ImageOps.autocontrast(gray, cutoff=2)

    return gray


def normalize_candidate(text):
    """Keep alnum only, uppercase. Do NOT blindly remap O/I."""
    if not text:
        return ''
    return ''.join(c for c in text.upper() if c.isalnum())


def extract_plate_candidates(raw_text):
    """Pull plate-like tokens from OCR text instead of joining everything."""
    if not raw_text:
        return []

    upper = raw_text.upper()
    candidates = []

    for pattern in PLATE_PATTERNS:
        for match in pattern.finditer(upper):
            token = normalize_candidate(match.group(1))
            if MIN_PLATE_LEN <= len(token) <= MAX_PLATE_LEN:
                candidates.append(token)

    # Also consider individual whitespace-separated tokens
    for part in re.split(r'[\s\|\,\.\-_/\\]+', upper):
        token = normalize_candidate(part)
        if MIN_PLATE_LEN <= len(token) <= MAX_PLATE_LEN:
            candidates.append(token)

    # Deduplicate preserving order
    seen = set()
    unique = []
    for c in candidates:
        if c not in seen:
            seen.add(c)
            unique.append(c)
    return unique


def looks_like_plate(token):
    """Heuristic: real plates mix letters+digits and are not too long."""
    if not token or len(token) < MIN_PLATE_LEN or len(token) > MAX_PLATE_LEN:
        return False
    letters = sum(c.isalpha() for c in token)
    digits = sum(c.isdigit() for c in token)
    if letters == 0 or digits == 0:
        return False
    # Prefer letter-prefix then digits (VS2277, ABC123)
    if re.match(r'^[A-Z]{1,4}[0-9]{1,5}[A-Z]{0,2}$', token):
        return True
    if re.match(r'^[0-9]{1,4}[A-Z]{1,4}$', token):
        return True
    return letters >= 1 and digits >= 1 and len(token) <= 8


def score_candidate(token, tess_conf, region_name):
    """Combine format quality with Tesseract confidence."""
    score = float(tess_conf) if tess_conf is not None else 40.0

    if looks_like_plate(token):
        score += 25
    else:
        score -= 30

    # Malaysian-style: 1-3 letters + 1-4 digits
    if re.match(r'^[A-Z]{1,3}[0-9]{1,4}$', token):
        score += 20

    # Prefer shorter realistic lengths (5-7)
    if 5 <= len(token) <= 7:
        score += 10
    elif len(token) > 9:
        score -= 25

    # Prefer center/lower crops over full frame
    region_bonus = {'center': 12, 'lower': 10, 'tight': 8, 'full': 0}
    score += region_bonus.get(region_name, 0)

    return max(0.0, min(100.0, score))


OCR_CONFIGS = [
    '--oem 3 --psm 7 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
    '--oem 3 --psm 8 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
    '--oem 3 --psm 6 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
    '--oem 3 --psm 11 -c tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
]


def ocr_region(processed, region_name):
    """Run OCR on one processed crop; return scored plate candidates."""
    results = []

    for config in OCR_CONFIGS:
        try:
            # Word-level data for real confidence
            data = pytesseract.image_to_data(
                processed, config=config, lang='eng',
                output_type=pytesseract.Output.DICT
            )

            words = []
            confs = []
            n = len(data['text'])
            for i in range(n):
                word = (data['text'][i] or '').strip()
                try:
                    conf = float(data['conf'][i])
                except (ValueError, TypeError):
                    conf = -1
                if word and conf >= 0:
                    words.append(word)
                    confs.append(conf)

            raw_joined = ' '.join(words)
            if not raw_joined:
                # Fallback string OCR
                raw_joined = pytesseract.image_to_string(processed, config=config, lang='eng').strip()
                confs = [50.0]

            avg_conf = sum(confs) / len(confs) if confs else 40.0
            candidates = extract_plate_candidates(raw_joined)

            # If no pattern match, try normalized full string only if plate-like length
            if not candidates:
                full = normalize_candidate(raw_joined)
                if MIN_PLATE_LEN <= len(full) <= MAX_PLATE_LEN and looks_like_plate(full):
                    candidates = [full]

            for token in candidates:
                score = score_candidate(token, avg_conf, region_name)
                results.append({
                    'text': token,
                    'confidence': score,
                    'tess_conf': avg_conf,
                    'region': region_name,
                    'config': config,
                    'raw_text': raw_joined[:80],
                })
                print(
                    f"  [{region_name}] '{token}' score={score:.1f} tess={avg_conf:.1f}",
                    file=sys.stderr
                )

        except Exception as e:
            print(f"  OCR error [{region_name}]: {e}", file=sys.stderr)
            continue

    return results


def recognize_license_plate(image_path):
    start_time = time.time()
    print(f"Start plate OCR: {image_path}", file=sys.stderr)

    if not configure_tesseract():
        return {'success': False, 'message': 'Tesseract configuration failed'}

    try:
        image = Image.open(image_path)
        print(f"Image size: {image.size}", file=sys.stderr)

        all_results = []
        for region_name, crop in get_roi_crops(image):
            print(f"Region: {region_name} size={crop.size}", file=sys.stderr)
            processed = preprocess(crop)
            all_results.extend(ocr_region(processed, region_name))

        processing_time = (time.time() - start_time) * 1000

        # Keep only plate-like candidates
        valid = [r for r in all_results if looks_like_plate(r['text'])]
        pool = valid if valid else [
            r for r in all_results
            if MIN_PLATE_LEN <= len(r['text']) <= MAX_PLATE_LEN
        ]

        if not pool:
            print("No plate-like candidates", file=sys.stderr)
            return {
                'success': False,
                'message': 'Could not recognize a valid license plate',
                'processing_time_ms': round(processing_time),
                'method': 'smart_plate_ocr',
            }

        # Best by score; break ties by shorter (more typical) plate
        best = max(pool, key=lambda x: (x['confidence'], -len(x['text'])))

        # Reject garbage: long nonsense with low format quality
        if not looks_like_plate(best['text']) and best['confidence'] < 55:
            return {
                'success': False,
                'message': f"Low-confidence result rejected: {best['text']}",
                'processing_time_ms': round(processing_time),
                'method': 'smart_plate_ocr',
            }

        conf_01 = round(best['confidence'] / 100.0, 3)
        print(
            f"Best: '{best['text']}' conf={best['confidence']:.1f}% region={best['region']}",
            file=sys.stderr
        )

        return {
            'success': True,
            'plate_number': best['text'],
            'confidence': conf_01,
            'method': 'smart_plate_ocr',
            'original_text': best['text'],
            'processing_time_ms': round(processing_time),
            'config_used': best['config'],
            'raw_text': best.get('raw_text', ''),
            'region_used': best['region'],
            'all_results': [
                {'text': r['text'], 'confidence': r['confidence'], 'region': r['region']}
                for r in sorted(pool, key=lambda x: -x['confidence'])[:8]
            ],
        }

    except Exception as e:
        processing_time = (time.time() - start_time) * 1000
        print(f"OCR exception: {e}", file=sys.stderr)
        return {
            'success': False,
            'message': f'Recognition failed: {e}',
            'processing_time_ms': round(processing_time),
            'method': 'smart_plate_ocr',
        }


def main():
    if len(sys.argv) != 2:
        print(json.dumps({'success': False, 'message': 'Usage: python smart_plate_ocr.py <image_path>'}))
        sys.exit(1)

    image_path = sys.argv[1]
    if not os.path.exists(image_path):
        print(json.dumps({'success': False, 'message': f'Image not found: {image_path}'}))
        sys.exit(1)

    result = recognize_license_plate(image_path)
    print(json.dumps(result, ensure_ascii=False))


if __name__ == '__main__':
    main()
