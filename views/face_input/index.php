<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('face_input_title')); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'views/includes/navbar.php'; ?>

    <div class="container">
        <div class="card">
            <h2><?php echo htmlspecialchars(__('face_input_title')); ?></h2>
            <p><?php echo __('face_input_for', ['name' => htmlspecialchars($this->carOwner->name)]); ?></p>
        </div>

        <div class="card">
            <div class="face-input-container">
                <div class="camera-area">
                    <div class="camera-preview" id="cameraPreview">
                        <div class="camera-placeholder" id="cameraPlaceholder">
                            <div class="camera-icon">📷</div>
                            <h4><?php echo htmlspecialchars(__('ready_face')); ?></h4>
                            <p><?php echo htmlspecialchars(__('click_start_camera')); ?></p>
                        </div>
                        
                        <div class="camera-video" id="cameraVideo" style="display: none;">
                            <video id="videoElement" autoplay muted playsinline></video>
                            <canvas id="canvasElement" style="display: none;"></canvas>
                            
                            <div class="face-detection-frame" id="faceFrame">
                                <div class="face-corners">
                                    <div class="corner top-left"></div>
                                    <div class="corner top-right"></div>
                                    <div class="corner bottom-left"></div>
                                    <div class="corner bottom-right"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="camera-controls">
                        <button class="btn btn-primary" id="startCamera">
                            <span class="btn-icon">📷</span>
                            <?php echo htmlspecialchars(__('start_camera')); ?>
                        </button>
                        <button class="btn btn-secondary" id="stopCamera" style="display: none;">
                            <?php echo htmlspecialchars(__('stop_camera')); ?>
                        </button>
                        <button class="btn" id="captureFace" style="display: none;">
                            <span class="btn-icon">📸</span>
                            <?php echo htmlspecialchars(__('capture_face')); ?>
                        </button>
                    </div>
                </div>
                
                <div class="face-info">
                    <div class="info-item">
                        <span class="info-label"><?php echo htmlspecialchars(__('owner_name')); ?>：</span>
                        <span class="info-value"><?php echo htmlspecialchars($this->carOwner->name); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo htmlspecialchars(__('license_plate')); ?>：</span>
                        <span class="info-value"><?php echo htmlspecialchars($this->carOwner->license_plate); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo htmlspecialchars(__('input_status')); ?>：</span>
                        <span class="info-value" id="inputStatus"><?php echo htmlspecialchars(__('status_ready')); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php?page=dashboard" class="btn btn-secondary"><?php echo htmlspecialchars(__('back_dashboard')); ?></a>
        </div>
    </div>

    <script>
        const i18n = <?php echo js_translations([
            'status_starting_camera', 'status_camera_on', 'status_camera_failed',
            'status_camera_stopped', 'status_capturing', 'status_face_success',
            'status_face_failed', 'status_face_retry', 'camera_permission',
            'face_success_alert', 'unknown_error'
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

        let stream = null;
        let isRecording = false;

        document.getElementById('startCamera').addEventListener('click', startCamera);
        document.getElementById('stopCamera').addEventListener('click', stopCamera);
        document.getElementById('captureFace').addEventListener('click', captureFace);

        async function startCamera() {
            try {
                document.getElementById('inputStatus').textContent = t('status_starting_camera');
                
                stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }
                });
                
                const videoElement = document.getElementById('videoElement');
                videoElement.srcObject = stream;
                
                document.getElementById('cameraPlaceholder').style.display = 'none';
                document.getElementById('cameraVideo').style.display = 'block';
                
                videoElement.onloadedmetadata = () => {
                    document.getElementById('startCamera').style.display = 'none';
                    document.getElementById('stopCamera').style.display = 'inline-block';
                    document.getElementById('captureFace').style.display = 'inline-block';
                    document.getElementById('inputStatus').textContent = t('status_camera_on');
                };
            } catch (error) {
                console.error('Camera start failed:', error);
                document.getElementById('inputStatus').textContent = t('status_camera_failed');
                alert(t('camera_permission'));
            }
        }

        function stopCamera() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            
            document.getElementById('startCamera').style.display = 'inline-block';
            document.getElementById('stopCamera').style.display = 'none';
            document.getElementById('captureFace').style.display = 'none';
            document.getElementById('inputStatus').textContent = t('status_camera_stopped');
            document.getElementById('cameraVideo').style.display = 'none';
            document.getElementById('cameraPlaceholder').style.display = 'block';
            document.getElementById('videoElement').srcObject = null;
        }

        function captureFace() {
            if (isRecording) return;
            
            isRecording = true;
            document.getElementById('inputStatus').textContent = t('status_capturing');
            document.getElementById('captureFace').disabled = true;
            
            const videoElement = document.getElementById('videoElement');
            const canvasElement = document.getElementById('canvasElement');
            const context = canvasElement.getContext('2d');
            
            canvasElement.width = videoElement.videoWidth;
            canvasElement.height = videoElement.videoHeight;
            context.drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);
            
            const faceData = canvasElement.toDataURL('image/jpeg', 0.8);
            setTimeout(() => saveFaceData(faceData), 2000);
        }

        function saveFaceData(faceData) {
            const formData = new FormData();
            formData.append('owner_id', '<?php echo htmlspecialchars($this->carOwner->id); ?>');
            formData.append('face_data', faceData);

            fetch('index.php?page=face_input&action=save', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                isRecording = false;
                document.getElementById('captureFace').disabled = false;
                
                if (data.success) {
                    document.getElementById('inputStatus').textContent = t('status_face_success');
                    alert(t('face_success_alert'));
                    window.location.href = 'index.php?page=dashboard';
                } else {
                    const msg = data.message || t('unknown_error');
                    document.getElementById('inputStatus').textContent = t('status_face_failed', { message: msg });
                    alert(t('status_face_failed', { message: msg }));
                }
            })
            .catch(error => {
                isRecording = false;
                document.getElementById('captureFace').disabled = false;
                console.error('Error:', error);
                document.getElementById('inputStatus').textContent = t('status_face_retry');
                alert(t('status_face_retry'));
            });
        }
    </script>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
