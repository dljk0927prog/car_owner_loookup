/**
 * 增强的车牌识别扫描脚本
 * 支持远距离、小尺寸和移动车辆识别
 */

class EnhancedPlateScanner {
    constructor() {
        this.video = null;
        this.canvas = null;
        this.ctx = null;
        this.stream = null;
        this.isScanning = false;
        this.autoScanEnabled = false;
        this.scanInterval = null;
        this.imageQueue = [];
        this.maxQueueSize = 5;
        this.stabilizationFrames = 0;
        this.maxStabilizationFrames = 10;
        
        // 相机配置
        this.cameraConstraints = {
            video: {
                width: { ideal: 1920, min: 1280 },
                height: { ideal: 1080, min: 720 },
                frameRate: { ideal: 60, min: 30 }, // 提高帧率用于运动检测
                facingMode: 'environment',
                aspectRatio: { ideal: 16/9 }
            }
        };
        
        this.initializeElements();
        this.setupEventListeners();
    }
    
    initializeElements() {
        this.video = document.getElementById('camera-video');
        this.canvas = document.getElementById('capture-canvas');
        this.ctx = this.canvas.getContext('2d');
        this.autoScanCheckbox = document.getElementById('auto-scan');
        this.scanButton = document.getElementById('scan-button');
        this.resultArea = document.getElementById('result-area');
        this.statusDisplay = document.getElementById('status-display');
    }
    
    setupEventListeners() {
        // 自动扫描复选框
        this.autoScanCheckbox.addEventListener('change', (e) => {
            this.autoScanEnabled = e.target.checked;
            if (this.autoScanEnabled) {
                this.startContinuousScanning();
            } else {
                this.stopContinuousScanning();
            }
        });
        
        // 手动扫描按钮
        this.scanButton.addEventListener('click', () => {
            if (!this.autoScanEnabled) {
                this.performSingleScan();
            }
        });
        
        // 页面加载完成后启动相机
        window.addEventListener('load', () => {
            this.initializeCamera();
        });
    }
    
    async initializeCamera() {
        try {
            this.showStatus('正在启动相机...', 'info');
            
            // 请求高分辨率相机
            this.stream = await navigator.mediaDevices.getUserMedia(this.cameraConstraints);
            this.video.srcObject = this.stream;
            
            this.video.addEventListener('loadedmetadata', () => {
                this.setupCanvas();
                this.showStatus('相机已启动，准备扫描', 'success');
                this.updateButtonState(true);
                
                // 开始连续拍摄用于运动检测
                if (this.autoScanEnabled) {
                    this.startContinuousScanning();
                }
            });
            
        } catch (error) {
            console.error('相机启动失败:', error);
            this.showStatus('相机启动失败: ' + error.message, 'error');
            this.updateButtonState(false);
        }
    }
    
    setupCanvas() {
        // 设置画布尺寸与视频匹配
        this.canvas.width = this.video.videoWidth;
        this.canvas.height = this.video.videoHeight;
        
        console.log(`画布尺寸: ${this.canvas.width}x${this.canvas.height}`);
    }
    
    startContinuousScanning() {
        if (!this.video || !this.stream) {
            this.showStatus('相机未启动', 'error');
            return;
        }
        
        this.isScanning = true;
        this.stabilizationFrames = 0;
        this.imageQueue = [];
        
        this.showStatus('开始连续扫描模式', 'info');
        
        // 开始连续拍摄
        this.scanInterval = setInterval(() => {
            this.captureAndAnalyze();
        }, 100); // 每100ms拍摄一次
        
        console.log('开始连续扫描模式');
    }
    
    stopContinuousScanning() {
        if (this.scanInterval) {
            clearInterval(this.scanInterval);
            this.scanInterval = null;
        }
        
        this.isScanning = false;
        this.imageQueue = [];
        
        this.showStatus('连续扫描已停止', 'info');
        console.log('连续扫描已停止');
    }
    
    async captureAndAnalyze() {
        if (!this.video || this.video.readyState !== 4) {
            return;
        }
        
        try {
            // 捕获当前帧
            this.ctx.drawImage(this.video, 0, 0, this.canvas.width, this.canvas.height);
            
            // 分析图像质量
            const imageQuality = this.analyzeImageQuality();
            
            if (imageQuality.isGood) {
                this.stabilizationFrames++;
                
                // 添加到队列
                const imageData = this.canvas.toDataURL('image/jpeg', 0.9);
                this.addToQueue(imageData, imageQuality);
                
                // 如果图像稳定且队列有足够数据，进行识别
                if (this.stabilizationFrames >= this.maxStabilizationFrames && 
                    this.imageQueue.length >= 3) {
                    
                    this.performRecognition();
                    this.stabilizationFrames = 0; // 重置计数器
                }
            } else {
                this.stabilizationFrames = Math.max(0, this.stabilizationFrames - 1);
            }
            
        } catch (error) {
            console.error('图像捕获失败:', error);
        }
    }
    
    analyzeImageQuality() {
        const imageData = this.ctx.getImageData(0, 0, this.canvas.width, this.canvas.height);
        const data = imageData.data;
        
        let totalBrightness = 0;
        let totalContrast = 0;
        let edgeCount = 0;
        
        // 分析图像特征
        for (let i = 0; i < data.length; i += 4) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];
            
            // 计算亮度
            const brightness = (r + g + b) / 3;
            totalBrightness += brightness;
            
            // 计算对比度（简化版）
            if (i > 0) {
                const prevBrightness = (data[i-4] + data[i-3] + data[i-2]) / 3;
                totalContrast += Math.abs(brightness - prevBrightness);
            }
        }
        
        const avgBrightness = totalBrightness / (data.length / 4);
        const avgContrast = totalContrast / (data.length / 4);
        
        // 边缘检测（简化版）
        for (let y = 1; y < this.canvas.height - 1; y++) {
            for (let x = 1; x < this.canvas.width - 1; x++) {
                const idx = (y * this.canvas.width + x) * 4;
                const currentBrightness = (data[idx] + data[idx + 1] + data[idx + 2]) / 3;
                const rightBrightness = (data[idx + 4] + data[idx + 5] + data[idx + 6]) / 3;
                const downBrightness = (data[idx + this.canvas.width * 4] + 
                                      data[idx + this.canvas.width * 4 + 1] + 
                                      data[idx + this.canvas.width * 4 + 2]) / 3;
                
                const edgeStrength = Math.abs(currentBrightness - rightBrightness) + 
                                   Math.abs(currentBrightness - downBrightness);
                
                if (edgeStrength > 50) {
                    edgeCount++;
                }
            }
        }
        
        // 质量评估
        const isGood = avgBrightness > 50 && avgBrightness < 200 && 
                      avgContrast > 10 && edgeCount > 1000;
        
        return {
            isGood,
            brightness: avgBrightness,
            contrast: avgContrast,
            edges: edgeCount,
            score: (avgBrightness / 255) * 0.3 + (avgContrast / 100) * 0.4 + (edgeCount / 10000) * 0.3
        };
    }
    
    addToQueue(imageData, quality) {
        this.imageQueue.push({
            data: imageData,
            quality: quality,
            timestamp: Date.now()
        });
        
        // 保持队列大小
        if (this.imageQueue.length > this.maxQueueSize) {
            this.imageQueue.shift();
        }
    }
    
    async performRecognition() {
        if (this.imageQueue.length === 0) {
            return;
        }
        
        // 选择最佳质量的图像
        const bestImage = this.imageQueue.reduce((best, current) => 
            current.quality.score > best.quality.score ? current : best
        );
        
        this.showStatus('正在识别车牌...', 'info');
        
        try {
            const result = await this.sendRecognitionRequest(bestImage.data);
            this.displayResult(result);
            
            // 清空队列，准备下一轮
            this.imageQueue = [];
            
        } catch (error) {
            console.error('识别失败:', error);
            this.showStatus('识别失败: ' + error.message, 'error');
        }
    }
    
    async performSingleScan() {
        if (!this.video || this.video.readyState !== 4) {
            this.showStatus('相机未准备好', 'error');
            return;
        }
        
        this.showStatus('正在拍摄图像...', 'info');
        
        try {
            // 捕获图像
            this.ctx.drawImage(this.video, 0, 0, this.canvas.width, this.canvas.height);
            const imageData = this.canvas.toDataURL('image/jpeg', 0.9);
            
            // 分析图像质量
            const quality = this.analyzeImageQuality();
            console.log('图像质量:', quality);
            
            this.showStatus('正在识别车牌...', 'info');
            
            // 发送识别请求
            const result = await this.sendRecognitionRequest(imageData);
            this.displayResult(result);
            
        } catch (error) {
            console.error('扫描失败:', error);
            this.showStatus('扫描失败: ' + error.message, 'error');
        }
    }
    
    async sendRecognitionRequest(imageData) {
        const formData = new FormData();
        formData.append('image_data', imageData);
        
        const response = await fetch('index.php?page=scan&action=recognize', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error(`HTTP错误: ${response.status}`);
        }
        
        const result = await response.json();
        return result;
    }
    
    displayResult(result) {
        if (result.success) {
            this.showStatus(`识别成功: ${result.recognition_content}`, 'success');
            
            // 显示详细结果
            this.resultArea.innerHTML = `
                <div class="result-grid">
                    <div class="result-item">
                        <span class="result-label">车牌号码</span>
                        <span class="result-value">${result.recognition_content}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">置信度</span>
                        <span class="result-value">${(result.confidence * 100).toFixed(1)}%</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">识别方法</span>
                        <span class="result-value">${result.method || '未知'}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">处理时间</span>
                        <span class="result-value">${result.processing_time_ms || 'N/A'}ms</span>
                    </div>
                </div>
                ${result.owner_data ? this.formatOwnerInfo(result.owner_data) : ''}
            `;
            
            this.resultArea.style.display = 'block';
        } else {
            this.showStatus(`识别失败: ${result.message}`, 'error');
            this.resultArea.innerHTML = `
                <div class="error-message">
                    <p>识别失败: ${result.message}</p>
                    <p>请尝试调整相机角度或距离</p>
                </div>
            `;
            this.resultArea.style.display = 'block';
        }
    }
    
    formatOwnerInfo(ownerData) {
        return `
            <div class="owner-info">
                <h4>车主信息</h4>
                <div class="owner-details">
                    <p><strong>姓名:</strong> ${ownerData.name}</p>
                    <p><strong>车牌:</strong> ${ownerData.license_plate}</p>
                    <p><strong>电话:</strong> ${ownerData.phone}</p>
                    <p><strong>注册时间:</strong> ${ownerData.registered_at}</p>
                </div>
            </div>
        `;
    }
    
    showStatus(message, type = 'info') {
        this.statusDisplay.textContent = message;
        this.statusDisplay.className = `status-message status-${type}`;
        
        console.log(`状态: ${message}`);
    }
    
    updateButtonState(enabled) {
        this.scanButton.disabled = !enabled;
        this.autoScanCheckbox.disabled = !enabled;
    }
    
    // 停止相机
    stopCamera() {
        if (this.stream) {
            this.stream.getTracks().forEach(track => track.stop());
            this.stream = null;
        }
        
        if (this.scanInterval) {
            clearInterval(this.scanInterval);
            this.scanInterval = null;
        }
        
        this.isScanning = false;
        this.updateButtonState(false);
        this.showStatus('相机已停止', 'info');
    }
    
    // 重置扫描
    resetScan() {
        this.stopContinuousScanning();
        this.resultArea.style.display = 'none';
        this.showStatus('准备扫描', 'info');
    }
}

// 初始化扫描器
let plateScanner;

document.addEventListener('DOMContentLoaded', () => {
    plateScanner = new EnhancedPlateScanner();
});

// 页面卸载时清理资源
window.addEventListener('beforeunload', () => {
    if (plateScanner) {
        plateScanner.stopCamera();
    }
});
