<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('scan_title')); ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            margin-bottom: 0;
        }
        
        .navbar-nav a.active {
            background: rgba(255,255,255,0.35) !important;
            font-weight: bold;
        }
        
        .main-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: auto;
            padding: 20px 20px 8px;
            flex: 1 0 auto;
            width: 100%;
            box-sizing: border-box;
        }
        
        .main-container > .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 32px 40px;
            text-align: center;
        }
        
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .real-text-badge {
            background: linear-gradient(45deg, #ff6b6b, #ffa500);
            color: white;
            padding: 6px 16px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(255,107,107,0.3);
        }
        
        .header p {
            margin: 12px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }

        .ocr-mode-badge {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.35);
        }
        
        .content {
            padding: 40px;
        }
        
         .camera-area {
             background: #f8f9fa;
             border: 3px dashed #dee2e6;
             border-radius: 20px;
             padding: 20px;
             text-align: center;
             margin: 20px auto;
             max-width: 500px;
             transition: all 0.3s ease;
         }
        
        .camera-area.active {
            border-color: #28a745;
            background: #f8fff9;
        }
        
        .placeholder-icon {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.6;
        }
        
         .camera-preview {
             max-width: 100%;
             max-height: 300px;
             width: auto;
             height: auto;
             border-radius: 15px;
             box-shadow: 0 5px 20px rgba(0,0,0,0.1);
         }
        
        .controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        
        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            color: #495057;
        }
        
        .scan-button {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(40,167,69,0.3);
        }
        
        .scan-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40,167,69,0.4);
        }
        
        .scan-button:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .result-area {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin: 30px 0;
            box-shadow: 0 10px 30px rgba(116,185,255,0.3);
        }
        
        .result-area h3 {
            margin: 0 0 25px 0;
            font-size: 24px;
            text-align: center;
        }
        
        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .result-item {
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }
        
        .result-label {
            display: block;
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 5px;
        }
        
        .result-value {
            font-size: 18px;
            font-weight: bold;
        }
        
        .owner-info {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 15px;
            margin-top: 20px;
            backdrop-filter: blur(10px);
        }
        
        .owner-info h4 {
            margin: 0 0 15px 0;
            font-size: 20px;
        }
        
        .owner-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        
        .owner-item {
            background: rgba(255,255,255,0.2);
            padding: 12px;
            border-radius: 8px;
        }
        
        .owner-label {
            display: block;
            font-size: 12px;
            opacity: 0.8;
            margin-bottom: 3px;
        }
        
        .owner-value {
            font-size: 16px;
            font-weight: bold;
        }
        
        .status-message {
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            font-weight: 500;
            text-align: center;
        }
        
        .status-message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .status-message.info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
         .auto-correction-details {
             background: #fff3cd;
             border: 1px solid #ffeaa7;
             border-radius: 10px;
             padding: 20px;
             margin: 20px 0;
         }
         
         .auto-correction-details h4 {
             color: #856404;
             margin-bottom: 15px;
         }
         
         .auto-correction-details h5 {
             color: #856404;
             margin: 15px 0 10px 0;
         }
         
         .correction-info {
             background: white;
             padding: 15px;
             border-radius: 8px;
             border: 1px solid #ffeaa7;
         }
         
         .correction-item {
             display: flex;
             justify-content: space-between;
             margin: 8px 0;
             padding: 5px 0;
             border-bottom: 1px solid #f8f9fa;
         }
         
         .correction-item:last-child {
             border-bottom: none;
         }
         
         .correction-label {
             font-weight: bold;
             color: #495057;
         }
         
         .correction-value {
             color: #007bff;
             font-weight: bold;
         }
         
         .similar-plates {
             margin-top: 15px;
         }
         
         .similar-plate-item {
             background: white;
             border: 1px solid #dee2e6;
             border-radius: 8px;
             padding: 12px;
             margin: 8px 0;
             cursor: pointer;
             transition: all 0.3s ease;
         }
         
         .similar-plate-item:hover {
             background: #f8f9fa;
             border-color: #007bff;
         }
         
         .similar-plate-item.selected {
             background: #e3f2fd;
             border-color: #2196f3;
         }
         
         .plate-info {
             display: flex;
             justify-content: space-between;
             align-items: center;
         }
         
         .plate-number {
             font-size: 18px;
             font-weight: bold;
             color: #007bff;
         }
         
         .plate-similarity {
             background: #28a745;
             color: white;
             padding: 4px 8px;
             border-radius: 4px;
             font-size: 12px;
         }
         
         .plate-similarity.high { background: #28a745; }
         .plate-similarity.medium { background: #ffc107; color: #212529; }
         .plate-similarity.low { background: #dc3545; }
         
         @media (max-width: 768px) {
            .header { padding: 24px 16px; }
            .header h1 { font-size: 22px; flex-direction: column; gap: 10px; }
            .content { padding: 20px; }
            .controls { flex-direction: column; gap: 15px; }
        }
    </style>
</head>
<body>
    <?php include 'views/includes/navbar.php'; ?>

    <div class="main-container">
        <div class="container">
            <div class="header">
                <h1>
                    <?php echo htmlspecialchars(__('scan_title')); ?>
                    <span class="real-text-badge"><?php echo htmlspecialchars(__('scan_badge')); ?></span>
                </h1>
                <p><?php echo htmlspecialchars(__('scan_subtitle')); ?></p>
                <div class="ocr-mode-badge" id="ocrModeBadge">
                    <?php echo !empty($serverOcrRunnable)
                        ? htmlspecialchars(__('ocr_mode_server'))
                        : htmlspecialchars(__('ocr_mode_browser')); ?>
                </div>
            </div>
            
            <div class="content">
                <div class="camera-area" id="cameraArea">
                    <div id="placeholder">
                        <div class="placeholder-icon">📷</div>
                        <h3><?php echo htmlspecialchars(__('ready_scan')); ?></h3>
                        <p><?php echo htmlspecialchars(__('ready_scan_hint')); ?></p>
                    </div>
                    
                    <video id="videoElement" class="camera-preview" style="display: none;" autoplay muted playsinline></video>
                    <canvas id="canvasElement" style="display: none;"></canvas>
                    <img id="capturedImage" class="camera-preview" style="display: none;">
                    
                    <div id="statusMessage" class="status-message" style="display: none;"></div>
                </div>
                
                <div class="controls">
                    <label class="checkbox-container">
                        <input type="checkbox" id="autoScanCheckbox" checked>
                        <span class="checkmark"></span>
                        <?php echo htmlspecialchars(__('auto_scan')); ?>
                    </label>
                    
                    <button id="startScanBtn" class="scan-button"><?php echo htmlspecialchars(__('start_scan')); ?></button>
                    <button id="rescanBtn" class="scan-button" style="display: none;"><?php echo htmlspecialchars(__('rescan')); ?></button>
                </div>
                
                <div id="resultArea" class="result-area" style="display: none;">
                    <h3><?php echo htmlspecialchars(__('recognition_success')); ?></h3>
                    <div class="result-grid">
                        <div class="result-item">
                            <span class="result-label"><?php echo htmlspecialchars(__('recognition_type')); ?>:</span>
                            <span id="recognitionType" class="result-value">-</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label"><?php echo htmlspecialchars(__('plate_number')); ?>:</span>
                            <span id="plateNumber" class="result-value">-</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label"><?php echo htmlspecialchars(__('confidence')); ?>:</span>
                            <span id="confidence" class="result-value">-</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label"><?php echo htmlspecialchars(__('recognition_method')); ?>:</span>
                            <span id="recognitionMethod" class="result-value">-</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label"><?php echo htmlspecialchars(__('response_time')); ?>:</span>
                            <span id="responseTime" class="result-value">-</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label"><?php echo htmlspecialchars(__('processing_time')); ?>:</span>
                            <span id="processingTime" class="result-value">-</span>
                        </div>
                        <div class="result-item" id="autoCorrectionItem" style="display: none;">
                            <span class="result-label"><?php echo htmlspecialchars(__('auto_correction')); ?>:</span>
                            <span id="autoCorrectionInfo" class="result-value">-</span>
                        </div>
                    </div>
                    
                    <div id="ownerInfo" class="owner-info" style="display: none;">
                        <h4><?php echo htmlspecialchars(__('owner_info')); ?></h4>
                        <div class="owner-grid">
                            <div class="owner-item">
                                <span class="owner-label"><?php echo htmlspecialchars(__('owner_name_short')); ?>:</span>
                                <span id="ownerName" class="owner-value">-</span>
                            </div>
                            <div class="owner-item">
                                <span class="owner-label"><?php echo htmlspecialchars(__('plate_number')); ?>:</span>
                                <span id="ownerPlate" class="owner-value">-</span>
                            </div>
                            <div class="owner-item">
                                <span class="owner-label"><?php echo htmlspecialchars(__('owner_phone_short')); ?>:</span>
                                <span id="ownerPhone" class="owner-value">-</span>
                            </div>
                            <div class="owner-item">
                                <span class="owner-label"><?php echo htmlspecialchars(__('owner_registered_short')); ?>:</span>
                                <span id="ownerRegistered" class="owner-value">-</span>
                            </div>
                        </div>
                    </div>
                    
                    <div id="autoCorrectionDetails" class="auto-correction-details" style="display: none;">
                        <h4><?php echo htmlspecialchars(__('auto_correction_details')); ?></h4>
                        <div id="correctionInfo"></div>
                        
                        <div id="similarPlates" class="similar-plates" style="display: none;">
                            <h5><?php echo htmlspecialchars(__('similar_plates')); ?></h5>
                            <div id="similarPlatesList"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <script>
        const SERVER_OCR_RUNNABLE = <?php echo !empty($serverOcrRunnable) ? 'true' : 'false'; ?>;
        let useBrowserOcr = !SERVER_OCR_RUNNABLE;
        let tesseractWorker = null;
        let tesseractReady = false;

        const i18n = <?php echo js_translations([
            'start_scan', 'rescan', 'scanning', 'starting', 'ready_scan',
            'scan_failed_retry', 'starting_camera', 'camera_started', 'camera_start_failed',
            'recognition_in_progress', 'recognition_too_soon', 'preparing_recognition',
            'recognizing', 'recognition_timeout', 'recognition_timeout_retry',
            'retrying_recognition', 'recognition_failed', 'network_failed',
            'found_owner', 'no_owner_found', 'recognition_failed_msg',
            'plate_recognition', 'unknown', 'corrected_similar', 'similarity_pct',
            'original_plate', 'corrected_plate', 'similarity', 'confidence_boost', 'scan_title',
            'ocr_mode_browser', 'ocr_mode_server', 'browser_ocr_loading',
            'browser_ocr_running', 'browser_ocr_failed', 'browser_ocr_ready'
        ]); ?>;

        function t(key, replace) {
            let text = i18n[key] || key;
            if (replace) {
                Object.keys(replace).forEach(k => {
                    text = text.replace(new RegExp('\\{' + k + '\\}', 'g'), replace[k]);
                });
            }
            return text;
        }

        const cameraArea = document.getElementById('cameraArea');
        const videoElement = document.getElementById('videoElement');
        const canvasElement = document.getElementById('canvasElement');
        const capturedImage = document.getElementById('capturedImage');
        const placeholder = document.getElementById('placeholder');
        const statusMessage = document.getElementById('statusMessage');
        const startScanBtn = document.getElementById('startScanBtn');
        const rescanBtn = document.getElementById('rescanBtn');
        const resultArea = document.getElementById('resultArea');
        const recognitionType = document.getElementById('recognitionType');
        const plateNumber = document.getElementById('plateNumber');
        const confidence = document.getElementById('confidence');
        const recognitionMethod = document.getElementById('recognitionMethod');
        const responseTime = document.getElementById('responseTime');
        const ownerInfo = document.getElementById('ownerInfo');
        const ownerName = document.getElementById('ownerName');
        const ownerPhone = document.getElementById('ownerPhone');
        const ownerRegistered = document.getElementById('ownerRegistered');
        const autoScanCheckbox = document.getElementById('autoScanCheckbox');
        
        let videoStream = null;
        let stabilizationTimeout = null;
        let calibrationTimeout = null;
        
        let debounceTimer = null;
        let lastRecognitionTime = 0;
        let recognitionInProgress = false;
        let continuousScanning = false;
        let scanInterval = null;
        const DEBOUNCE_DELAY = 500;
        const MIN_RECOGNITION_INTERVAL = 1000;
        const CONTINUOUS_SCAN_INTERVAL = 5000;
        
        const CAMERA_CONSTRAINTS = {
            video: {
                width: { ideal: 3840, min: 1920 },
                height: { ideal: 2160, min: 1080 },
                frameRate: { ideal: 60, min: 30 },
                facingMode: 'environment',
                aspectRatio: { ideal: 16/9 },
                focusMode: 'continuous',
                exposureMode: 'continuous',
                whiteBalanceMode: 'continuous'
            }
        };
        
        const CAMERA_CONSTRAINTS_FALLBACK = {
            video: {
                width: { ideal: 1920, min: 1280 },
                height: { ideal: 1080, min: 720 },
                frameRate: { ideal: 30, min: 15 },
                facingMode: 'environment',
                aspectRatio: { ideal: 16/9 }
            }
        };
        
        startScanBtn.addEventListener('click', async function() {
            try {
                await startCamera();
                
                if (autoScanCheckbox.checked) {
                    startAutoScanProcess();
                } else {
                    await performRecognition();
                }
            } catch (error) {
                console.error('Scan failed:', error);
                showStatus(t('scan_failed_retry'), 'error');
                updateButtonState(false, t('start_scan'));
            }
        });
        
        rescanBtn.addEventListener('click', function() {
            resetScan();
        });
        
        async function startCamera() {
            try {
                showStatus(t('starting_camera'), 'info');
                updateButtonState(true, t('starting'));
                
                let cameraResolution = '4K';
                
                try {
                    videoStream = await navigator.mediaDevices.getUserMedia(CAMERA_CONSTRAINTS);
                } catch (error) {
                    videoStream = await navigator.mediaDevices.getUserMedia(CAMERA_CONSTRAINTS_FALLBACK);
                    cameraResolution = '1080p';
                }
                
                videoElement.srcObject = videoStream;
                videoElement.style.display = 'block';
                placeholder.style.display = 'none';
                cameraArea.classList.add('active');
                
                await new Promise((resolve) => {
                    videoElement.onloadedmetadata = resolve;
                });
                
                showStatus(t('camera_started', { res: cameraResolution }), 'success');
                updateButtonState(false, t('scanning'));
                
                await new Promise(resolve => setTimeout(resolve, 2000));
                
            } catch (error) {
                throw new Error(t('camera_start_failed', { message: error.message }));
            }
        }
        
        async function performRecognition() {
            const currentTime = Date.now();
            if (recognitionInProgress) {
                showStatus(t('recognition_in_progress'), 'info');
                return;
            }
            
            if (currentTime - lastRecognitionTime < MIN_RECOGNITION_INTERVAL) {
                showStatus(t('recognition_too_soon'), 'info');
                return;
            }
            
            if (debounceTimer) {
                clearTimeout(debounceTimer);
            }
            
            showStatus(t('preparing_recognition'), 'info');
            debounceTimer = setTimeout(async () => {
                await executeRecognition();
            }, DEBOUNCE_DELAY);
        }
        
        async function executeRecognition() {
            try {
                recognitionInProgress = true;
                lastRecognitionTime = Date.now();
                
                showStatus(t('recognizing'), 'info');
                
                const startTime = Date.now();
                const imageData = captureImage();

                // Prefer browser OCR on shared hosting (or after server says so)
                let result;
                if (useBrowserOcr) {
                    result = await recognizeWithBrowserOcr(imageData);
                } else {
                    result = await sendRecognitionRequest(imageData);
                    if (!result.success && result.use_browser_ocr) {
                        useBrowserOcr = true;
                        updateOcrModeBadge(true);
                        result = await recognizeWithBrowserOcr(imageData);
                    }
                }
                
                const elapsedTime = Date.now() - startTime;
                displayResult(result, elapsedTime);
                stopCamera();
                
            } catch (error) {
                console.error('Recognition failed:', error);
                
                if (error.message.includes('timeout') || error.message.includes('超时')) {
                    showStatus(t('recognition_timeout_retry'), 'warning');
                    setTimeout(async () => {
                        if (!recognitionInProgress) {
                            showStatus(t('retrying_recognition'), 'info');
                            await executeRecognition();
                        }
                    }, 1000);
                } else {
                    showStatus(t('recognition_failed', { message: error.message }), 'error');
                    updateButtonState(false, t('rescan'));
                }
                
                throw new Error(t('recognition_failed', { message: error.message }));
            } finally {
                recognitionInProgress = false;
            }
        }
        
        function captureImage() {
            const canvas = canvasElement;
            const context = canvas.getContext('2d');
            
            canvas.width = videoElement.videoWidth || 1280;
            canvas.height = videoElement.videoHeight || 720;
            const cw = canvas.width;
            const ch = canvas.height;
            if (!videoElement.videoWidth) {
                context.drawImage(videoElement, 0, 0, cw, ch);
            } else {
                const sx = Math.floor(cw * 0.15);
                const sy = Math.floor(ch * 0.30);
                const sw = Math.floor(cw * 0.70);
                const sh = Math.floor(ch * 0.40);
                context.drawImage(videoElement, sx, sy, sw, sh, 0, 0, cw, ch);
            }
            
            const imageData = canvas.toDataURL('image/jpeg', 0.95);
            capturedImage.src = imageData;
            capturedImage.style.display = 'block';
            videoElement.style.display = 'none';
            
            return imageData;
        }

        function extractPlateCandidates(rawText) {
            if (!rawText) return [];
            const upper = String(rawText).toUpperCase();
            const cleanedFull = upper.replace(/[^A-Z0-9\s]/g, ' ');
            const patterns = [
                /\b([A-Z]{1,3}\s?[0-9]{1,4}[A-Z]?)\b/g,
                /\b([A-Z]{2,4}[0-9]{2,4})\b/g
            ];
            const found = [];
            patterns.forEach(function (re) {
                let m;
                while ((m = re.exec(cleanedFull)) !== null) {
                    const token = m[1].replace(/\s+/g, '');
                    if (token.length >= 4 && token.length <= 10) found.push(token);
                }
            });
            // unique
            return found.filter(function (v, i, a) { return a.indexOf(v) === i; });
        }

        function scoreBrowserPlate(token) {
            let score = 40;
            if (/^[A-Z]{1,3}[0-9]{1,4}$/.test(token)) score += 40;
            else if (/^[A-Z]{1,4}[0-9]{1,5}[A-Z]{0,2}$/.test(token)) score += 25;
            if (token.length >= 5 && token.length <= 7) score += 10;
            return score;
        }

        async function ensureTesseractWorker() {
            if (tesseractReady && tesseractWorker) return tesseractWorker;
            if (typeof Tesseract === 'undefined') {
                throw new Error(t('browser_ocr_failed'));
            }
            showStatus(t('browser_ocr_loading'), 'info');
            tesseractWorker = await Tesseract.createWorker('eng');
            await tesseractWorker.setParameters({
                tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 '
            });
            tesseractReady = true;
            return tesseractWorker;
        }

        async function recognizeWithBrowserOcr(imageData) {
            showStatus(t('browser_ocr_running'), 'info');
            const worker = await ensureTesseractWorker();
            const { data } = await worker.recognize(imageData);
            const raw = (data && data.text) ? data.text : '';
            const conf = data && typeof data.confidence === 'number' ? data.confidence / 100 : 0.6;
            const candidates = extractPlateCandidates(raw);

            if (!candidates.length) {
                return { success: false, message: t('browser_ocr_failed') + ' [' + raw.replace(/\s+/g, ' ').trim().slice(0, 40) + ']' };
            }

            candidates.sort(function (a, b) { return scoreBrowserPlate(b) - scoreBrowserPlate(a); });
            const best = candidates[0];

            // Ask server only for owner lookup / auto-correct
            const formData = new FormData();
            formData.append('plate_number', best);
            formData.append('confidence', String(Math.max(0.5, Math.min(0.99, conf))));
            formData.append('ocr_method', 'browser_tesseract');

            const response = await fetch('index.php?page=scan&action=recognize&_t=' + Date.now(), {
                method: 'POST',
                body: formData
            });
            if (!response.ok) {
                throw new Error(t('network_failed', { status: response.status }));
            }
            return await response.json();
        }

        function updateOcrModeBadge(browser) {
            const badge = document.getElementById('ocrModeBadge');
            if (badge) {
                badge.textContent = browser ? t('ocr_mode_browser') : t('ocr_mode_server');
            }
        }
        
        async function sendRecognitionRequest(imageData) {
            const formData = new FormData();
            formData.append('image_data', imageData);
            
            const response = await fetch('index.php?page=scan&action=recognize&_t=' + Date.now(), {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                throw new Error(t('network_failed', { status: response.status }));
            }
            
            return await response.json();
        }
        
        function displayResult(result, elapsedTime) {
            if (result.success) {
                recognitionType.textContent = t('plate_recognition');
                plateNumber.textContent = result.recognition_content || '-';
                confidence.textContent = Math.round((result.confidence || 0) * 100) + '%';
                recognitionMethod.textContent = result.method || 'real_text_recognition';
                responseTime.textContent = elapsedTime + 'ms';
                
                if (result.processing_time_ms) {
                    document.getElementById('processingTime').textContent = result.processing_time_ms + 'ms';
                } else {
                    document.getElementById('processingTime').textContent = t('unknown');
                }
                
                if (result.auto_correction) {
                    const autoCorrectionItem = document.getElementById('autoCorrectionItem');
                    const autoCorrectionInfo = document.getElementById('autoCorrectionInfo');
                    
                    if (result.auto_correction.applied) {
                        autoCorrectionItem.style.display = 'block';
                        autoCorrectionInfo.textContent = t('corrected_similar', { pct: result.auto_correction.similarity });
                        autoCorrectionInfo.style.color = '#28a745';
                        showAutoCorrectionDetails(result.auto_correction);
                    } else {
                        autoCorrectionItem.style.display = 'none';
                    }
                }
                
                if (result.owner_data) {
                    ownerInfo.style.display = 'block';
                    ownerName.textContent = result.owner_data.name || '-';
                    document.getElementById('ownerPlate').textContent = result.owner_data.license_plate || '-';
                    ownerPhone.textContent = result.owner_data.phone || '-';
                    ownerRegistered.textContent = result.owner_data.registered_at || '-';
                    showStatus(t('found_owner'), 'success');
                } else {
                    ownerInfo.style.display = 'none';
                    showStatus(t('no_owner_found'), 'info');
                }
                
                resultArea.style.display = 'block';
                rescanBtn.style.display = 'inline-block';
                startScanBtn.style.display = 'none';
                
            } else {
                showStatus(t('recognition_failed_msg', { message: result.message }), 'error');
            }
            
            updateButtonState(false, t('rescan'));
        }
        
        function showAutoCorrectionDetails(autoCorrection) {
            const detailsDiv = document.getElementById('autoCorrectionDetails');
            const correctionInfoDiv = document.getElementById('correctionInfo');
            
            if (!autoCorrection || !autoCorrection.applied) {
                detailsDiv.style.display = 'none';
                return;
            }
            
            let html = '<div class="correction-info">';
            html += '<div class="correction-item"><span class="correction-label">' + t('original_plate') + ':</span>';
            html += '<span class="correction-value">' + autoCorrection.original_plate + '</span></div>';
            html += '<div class="correction-item"><span class="correction-label">' + t('corrected_plate') + ':</span>';
            html += '<span class="correction-value">' + autoCorrection.corrected_plate + '</span></div>';
            html += '<div class="correction-item"><span class="correction-label">' + t('similarity') + ':</span>';
            html += '<span class="correction-value">' + autoCorrection.similarity + '%</span></div>';
            html += '<div class="correction-item"><span class="correction-label">' + t('confidence_boost') + ':</span>';
            html += '<span class="correction-value">+' + Math.round(autoCorrection.confidence_boost * 100) + '%</span></div>';
            html += '</div>';
            
            correctionInfoDiv.innerHTML = html;
            
            if (autoCorrection.all_similar && autoCorrection.all_similar.length > 1) {
                showSimilarPlates(autoCorrection.all_similar, autoCorrection.corrected_plate);
            } else {
                document.getElementById('similarPlates').style.display = 'none';
            }
            
            detailsDiv.style.display = 'block';
        }
        
        function showSimilarPlates(similarPlates, currentPlate) {
            const similarPlatesDiv = document.getElementById('similarPlates');
            const similarPlatesListDiv = document.getElementById('similarPlatesList');
            
            let html = '';
            similarPlates.forEach((plate) => {
                const isSelected = plate.plate === currentPlate;
                const similarityClass = plate.similarity >= 90 ? 'high' : 
                                       plate.similarity >= 80 ? 'medium' : 'low';
                
                html += '<div class="similar-plate-item' + (isSelected ? ' selected' : '') + '" ';
                html += 'onclick="selectSimilarPlate(\'' + plate.plate + '\', ' + plate.similarity + ')">';
                html += '<div class="plate-info">';
                html += '<span class="plate-number">' + plate.plate + '</span>';
                html += '<span class="plate-similarity ' + similarityClass + '">';
                html += t('similarity_pct', { pct: plate.similarity });
                html += '</span></div></div>';
            });
            
            similarPlatesListDiv.innerHTML = html;
            similarPlatesDiv.style.display = 'block';
        }
        
        function selectSimilarPlate(plateNum, similarity) {
            document.getElementById('plateNumber').textContent = plateNum;
            document.getElementById('autoCorrectionInfo').textContent = t('corrected_similar', { pct: similarity });
            
            document.querySelectorAll('.similar-plate-item').forEach(item => {
                item.classList.remove('selected');
                if (item.textContent.includes(plateNum)) {
                    item.classList.add('selected');
                }
            });
            
            queryOwnerInfo(plateNum);
        }
        
        async function queryOwnerInfo(plateNum) {
            console.log('Query owner:', plateNum);
        }
        
        function startAutoScanProcess() {
            continuousScanning = true;
            showStatus(t('starting_camera'), 'info');
            updateButtonState(true, t('starting'));
            
            stabilizationTimeout = setTimeout(() => {
                updateButtonState(true, t('scanning'));
                
                calibrationTimeout = setTimeout(() => {
                    showStatus(t('recognizing'), 'info');
                    updateButtonState(true, t('scanning'));
                    performRecognition();
                    
                    scanInterval = setInterval(() => {
                        if (continuousScanning && !recognitionInProgress) {
                            showStatus(t('recognizing'), 'info');
                            performRecognition();
                        }
                    }, CONTINUOUS_SCAN_INTERVAL);
                }, 1000);
            }, 1000);
        }
        
        function stopContinuousScanning() {
            continuousScanning = false;
            if (scanInterval) {
                clearInterval(scanInterval);
                scanInterval = null;
            }
        }
        
        function stopCamera() {
            stopContinuousScanning();
            
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
            
            if (stabilizationTimeout) {
                clearTimeout(stabilizationTimeout);
                stabilizationTimeout = null;
            }
            if (calibrationTimeout) {
                clearTimeout(calibrationTimeout);
                calibrationTimeout = null;
            }
        }
        
        function resetScan() {
            stopCamera();
            
            videoElement.style.display = 'none';
            capturedImage.style.display = 'none';
            placeholder.style.display = 'block';
            cameraArea.classList.remove('active');
            
            resultArea.style.display = 'none';
            ownerInfo.style.display = 'none';
            
            startScanBtn.style.display = 'inline-block';
            rescanBtn.style.display = 'none';
            
            showStatus(t('ready_scan'), 'info');
            updateButtonState(false, t('start_scan'));
        }
        
        function showStatus(message, type) {
            statusMessage.textContent = message;
            statusMessage.className = `status-message ${type}`;
            statusMessage.style.display = 'block';
        }
        
        function updateButtonState(disabled, text) {
            startScanBtn.disabled = disabled;
            startScanBtn.textContent = text;
            rescanBtn.disabled = disabled;
        }
        
        window.addEventListener('load', function() {
            if (useBrowserOcr) {
                showStatus(t('browser_ocr_ready'), 'success');
                updateOcrModeBadge(true);
                // Preload OCR engine in background
                ensureTesseractWorker().catch(function (e) {
                    console.warn('Tesseract preload failed', e);
                });
            } else {
                showStatus(t('scan_title'), 'success');
                updateOcrModeBadge(false);
            }
        });
        
        window.addEventListener('beforeunload', function() {
            stopCamera();
        });
    </script>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
