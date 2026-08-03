<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('add_owner_title')); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'views/includes/navbar.php'; ?>

    <div class="container">
        <div class="card">
            <h2><?php echo htmlspecialchars(__('add_owner_title')); ?></h2>
            <p><?php echo htmlspecialchars(__('add_owner_subtitle')); ?></p>
        </div>

        <div class="card">
            <form id="ownerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name"><?php echo htmlspecialchars(__('owner_name_label')); ?></label>
                        <input type="text" id="name" name="name" required placeholder="<?php echo htmlspecialchars(__('owner_name_ph')); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="license_plate"><?php echo htmlspecialchars(__('plate_label')); ?></label>
                        <input type="text" id="license_plate" name="license_plate" required placeholder="<?php echo htmlspecialchars(__('plate_ph')); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone"><?php echo htmlspecialchars(__('phone_label')); ?></label>
                        <input type="tel" id="phone" name="phone" required placeholder="<?php echo htmlspecialchars(__('phone_ph')); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="password"><?php echo htmlspecialchars(__('login_password_label')); ?></label>
                        <input type="password" id="password" name="password" required placeholder="<?php echo htmlspecialchars(__('password_ph')); ?>" minlength="6">
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password"><?php echo htmlspecialchars(__('confirm_password_label')); ?></label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="<?php echo htmlspecialchars(__('confirm_password_ph')); ?>" minlength="6">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="resetBtn"><?php echo htmlspecialchars(__('reset')); ?></button>
                    <button type="submit" class="btn" id="submitBtn">
                        <span class="btn-icon">💾</span>
                        <?php echo htmlspecialchars(__('save_owner')); ?>
                    </button>
                </div>
            </form>
            
            <div class="success-actions" id="successActions" style="display: none;">
                <div class="success-message">
                    <div class="success-icon">✅</div>
                    <h3><?php echo htmlspecialchars(__('owner_saved')); ?></h3>
                    <p id="successInfo"></p>
                </div>
                <div class="success-buttons">
                    <button type="button" class="btn btn-primary" id="faceInputBtn">
                        <span class="btn-icon">📷</span>
                        <?php echo htmlspecialchars(__('enroll_face')); ?>
                    </button>
                    <button type="button" class="btn btn-secondary" id="addMoreBtn">
                        <span class="btn-icon">➕</span>
                        <?php echo htmlspecialchars(__('continue_add')); ?>
                    </button>
                    <a href="index.php?page=dashboard" class="btn btn-secondary">
                        <span class="btn-icon">📋</span>
                        <?php echo htmlspecialchars(__('back_dashboard')); ?>
                    </a>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php?page=dashboard" class="btn btn-secondary"><?php echo htmlspecialchars(__('back_dashboard')); ?></a>
        </div>
    </div>

    <script>
        const i18n = <?php echo js_translations([
            'password_mismatch', 'invalid_plate', 'invalid_phone', 'confirm_reset',
            'save_owner', 'saving', 'add_failed', 'add_retry', 'unknown_error',
            'success_name', 'success_plate', 'success_phone', 'success_id'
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

        document.getElementById('ownerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                alert(t('password_mismatch'));
                return;
            }

            const licensePlate = document.getElementById('license_plate').value;
            if (!validateLicensePlate(licensePlate)) {
                alert(t('invalid_plate'));
                return;
            }

            const phone = document.getElementById('phone').value;
            const phonePatterns = [
                /^1[3-9]\d{9}$/, /^0[1-9]\d{8,9}$/, /^\+60[1-9]\d{8,9}$/, /^\+86[1-9]\d{9}$/,
                /^\+1[2-9]\d{9}$/, /^\+44[1-9]\d{9}$/, /^\+81[1-9]\d{9,10}$/, /^\+82[1-9]\d{8,9}$/,
                /^\+65[6-9]\d{7}$/, /^\+852[5-9]\d{7}$/, /^\+853[6]\d{7}$/, /^\+886[9]\d{8}$/, /^\d{10,15}$/
            ];
            
            if (!phonePatterns.some(pattern => pattern.test(phone))) {
                alert(t('invalid_phone'));
                return;
            }

            submitForm();
        });

        document.getElementById('resetBtn').addEventListener('click', function() {
            if (confirm(t('confirm_reset'))) {
                resetForm();
                document.getElementById('ownerForm').style.display = 'block';
                document.getElementById('successActions').style.display = 'none';
            }
        });

        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            if (this.value && password !== this.value) {
                this.style.borderColor = '#dc3545';
                this.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.1)';
            } else {
                this.style.borderColor = '#e1e5e9';
                this.style.boxShadow = 'none';
            }
        });

        function validateLicensePlate(plateNumber) {
            const patterns = [
                /^[\u4e00-\u9fff]{1}[A-Z]{1}[A-Z0-9]{4}[A-Z0-9挂学警港澳]{1}$/,
                /^[\u4e00-\u9fff]{1}[A-Z]{1}[A-Z0-9]{4}$/,
                /^[A-Z]{1,6}[0-9]{1,6}$/, /^[A-Z]{1,4}[0-9]{1,4}[A-Z]{0,3}$/,
                /^[0-9]{1,6}[A-Z]{1,6}$/, /^[A-Z0-9]{3,10}$/, /^[A-Z]{2,6}$/,
                /^[A-Z0-9]{2,8}$/, /^[0-9]{2,8}$/, /^[A-Z]{1}[0-9]{1,5}$/, /^[0-9]{1,5}[A-Z]{1}$/
            ];
            return patterns.some(pattern => pattern.test(plateNumber));
        }

        document.getElementById('license_plate').addEventListener('input', function() {
            const value = this.value.toUpperCase();
            this.value = value;
            if (value.length > 0 && value.length <= 8) {
                this.style.borderColor = '#28a745';
                this.style.boxShadow = '0 0 0 3px rgba(40, 167, 69, 0.1)';
            } else if (value.length > 8) {
                this.style.borderColor = '#dc3545';
                this.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.1)';
            } else {
                this.style.borderColor = '#e1e5e9';
                this.style.boxShadow = 'none';
            }
        });

        document.getElementById('phone').addEventListener('input', function() {
            let value = this.value;
            if (value.startsWith('+')) {
                value = '+' + value.substring(1).replace(/\D/g, '');
            } else {
                value = value.replace(/\D/g, '');
            }
            this.value = value;
            
            const phonePatterns = [
                /^1[3-9]\d{9}$/, /^0[1-9]\d{8,9}$/, /^\+60[1-9]\d{8,9}$/, /^\+86[1-9]\d{9}$/,
                /^\+1[2-9]\d{9}$/, /^\+44[1-9]\d{9}$/, /^\+81[1-9]\d{9,10}$/, /^\+82[1-9]\d{8,9}$/,
                /^\+65[6-9]\d{7}$/, /^\+852[5-9]\d{7}$/, /^\+853[6]\d{7}$/, /^\+886[9]\d{8}$/, /^\d{10,15}$/
            ];
            
            const isValidPhone = value.length > 0 && phonePatterns.some(pattern => pattern.test(value));
            if (isValidPhone) {
                this.style.borderColor = '#28a745';
                this.style.boxShadow = '0 0 0 3px rgba(40, 167, 69, 0.1)';
            } else if (value.length > 0) {
                this.style.borderColor = '#dc3545';
                this.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.1)';
            } else {
                this.style.borderColor = '#e1e5e9';
                this.style.boxShadow = 'none';
            }
        });

        let savedOwnerData = null;

        function submitForm() {
            const formData = new FormData(document.getElementById('ownerForm'));
            const submitBtn = document.getElementById('submitBtn');
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading"></span> ' + t('saving');
            
            fetch('index.php?page=carowner_input&action=save', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                
                if (data.success) {
                    savedOwnerData = {
                        id: data.owner_id,
                        name: data.owner_name,
                        license_plate: document.getElementById('license_plate').value,
                        phone: document.getElementById('phone').value
                    };
                    showSuccessActions(data);
                    document.getElementById('ownerForm').style.display = 'none';
                } else {
                    alert(t('add_failed', { message: data.message || t('unknown_error') }));
                    submitBtn.innerHTML = '<span class="btn-icon">💾</span>' + t('save_owner');
                }
            })
            .catch(error => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span class="btn-icon">💾</span>' + t('save_owner');
                console.error('Error:', error);
                alert(t('add_retry'));
            });
        }

        function showSuccessActions(data) {
            const successActions = document.getElementById('successActions');
            document.getElementById('successInfo').innerHTML = `
                ${t('success_name')}：<strong>${data.owner_name}</strong><br>
                ${t('success_plate')}：<strong>${document.getElementById('license_plate').value}</strong><br>
                ${t('success_phone')}：<strong>${document.getElementById('phone').value}</strong><br>
                ${t('success_id')}：<strong>${data.owner_id}</strong>
            `;
            successActions.style.display = 'block';
            
            document.getElementById('faceInputBtn').onclick = function() {
                window.location.href = `index.php?page=face_input&owner_id=${data.owner_id}&owner_name=${encodeURIComponent(data.owner_name)}`;
            };
            
            document.getElementById('addMoreBtn').onclick = function() {
                resetForm();
                successActions.style.display = 'none';
                document.getElementById('ownerForm').style.display = 'block';
            };
        }

        function resetForm() {
            document.getElementById('ownerForm').reset();
            document.querySelectorAll('input').forEach(input => {
                input.style.borderColor = '#e1e5e9';
                input.style.boxShadow = 'none';
            });
            savedOwnerData = null;
        }
    </script>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
