<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('dashboard_title')); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'views/includes/navbar.php'; ?>

    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div>
                    <h2 style="margin: 0;"><?php echo htmlspecialchars(__('registered_owners')); ?></h2>
                    <p style="margin: 10px 0 0 0;"><?php echo __('owners_count', ['count' => $carOwners->rowCount()]); ?></p>
                </div>
                <a href="index.php?page=carowner_input" class="btn">
                    <span class="btn-icon">➕</span>
                    <?php echo htmlspecialchars(__('add_new_owner')); ?>
                </a>
            </div>
            <div class="dashboard-tip">
                <span class="tip-icon">💡</span>
                <span class="tip-text"><?php echo htmlspecialchars(__('dblclick_tip')); ?></span>
            </div>
        </div>

        <div class="card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><?php echo htmlspecialchars(__('col_id')); ?></th>
                            <th><?php echo htmlspecialchars(__('col_face')); ?></th>
                            <th><?php echo htmlspecialchars(__('col_name')); ?></th>
                            <th><?php echo htmlspecialchars(__('col_plate')); ?></th>
                            <th><?php echo htmlspecialchars(__('col_phone')); ?></th>
                            <th><?php echo htmlspecialchars(__('col_registered')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $carOwners->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr class="table-row" data-id="<?php echo htmlspecialchars($row['id']); ?>" data-name="<?php echo htmlspecialchars($row['name']); ?>" data-plate="<?php echo htmlspecialchars($row['license_plate']); ?>" data-phone="<?php echo htmlspecialchars($row['phone']); ?>" data-face="<?php echo isset($row['face_uploaded']) && $row['face_uploaded'] ? '1' : '0'; ?>">
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo isset($row['face_uploaded']) && $row['face_uploaded'] ? 'status-yes' : 'status-no'; ?>">
                                        <?php echo isset($row['face_uploaded']) && $row['face_uploaded'] ? htmlspecialchars(__('yes_recorded')) : htmlspecialchars(__('not_recorded')); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['license_plate']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo date('Y-m-d H:i:s', strtotime($row['registered_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalOverlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3><?php echo htmlspecialchars(__('modal_title')); ?></h3>
                <button class="modal-close" id="modalClose">&times;</button>
            </div>
            
            <div class="modal-body">
                <form id="editForm">
                    <input type="hidden" id="editId" name="id">
                    
                    <div class="form-group">
                        <label for="editName"><?php echo htmlspecialchars(__('owner_name')); ?></label>
                        <input type="text" id="editName" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="editPlate"><?php echo htmlspecialchars(__('license_plate')); ?></label>
                        <input type="text" id="editPlate" name="license_plate" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="editPhone"><?php echo htmlspecialchars(__('phone')); ?></label>
                        <input type="text" id="editPhone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label><?php echo htmlspecialchars(__('face_enrollment_status')); ?></label>
                        <div class="face-status-container">
                            <div class="face-status-display" id="faceStatusDisplay">
                                <span class="face-status-text" id="faceStatusText"><?php echo htmlspecialchars(__('not_recorded')); ?></span>
                                <span class="face-status-badge" id="faceStatusBadge"></span>
                            </div>
                            <div class="face-action-buttons" id="faceActionButtons"></div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <button class="btn btn-secondary" id="cancelBtn"><?php echo htmlspecialchars(__('cancel')); ?></button>
                <button class="btn btn-danger" id="deleteBtn"><?php echo htmlspecialchars(__('delete')); ?></button>
                <button class="btn" id="saveBtn"><?php echo htmlspecialchars(__('save')); ?></button>
            </div>
        </div>
    </div>

    <script>
        const i18n = <?php echo js_translations([
            'yes_recorded', 'not_recorded', 'remove_face', 'enroll_face',
            'update_success', 'update_failed', 'update_retry', 'unknown_error',
            'confirm_delete_owner', 'delete_success', 'delete_failed', 'delete_retry',
            'confirm_remove_face', 'remove_face_success', 'remove_face_failed', 'remove_face_retry'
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

        let currentRow = null;

        document.querySelectorAll('.table-row').forEach(row => {
            row.addEventListener('dblclick', function() {
                currentRow = this;
                openModal(this);
            });
        });

        function openModal(row) {
            document.getElementById('editId').value = row.dataset.id;
            document.getElementById('editName').value = row.dataset.name;
            document.getElementById('editPlate').value = row.dataset.plate;
            document.getElementById('editPhone').value = row.dataset.phone;
            updateFaceStatus(row.dataset.face);
            document.getElementById('modalOverlay').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('modalOverlay').style.display = 'none';
            currentRow = null;
        }

        document.getElementById('modalClose').addEventListener('click', closeModal);
        document.getElementById('cancelBtn').addEventListener('click', closeModal);
        document.getElementById('modalOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        function updateFaceStatus(faceStatus) {
            const faceStatusText = document.getElementById('faceStatusText');
            const faceStatusBadge = document.getElementById('faceStatusBadge');
            const faceActionButtons = document.getElementById('faceActionButtons');

            if (faceStatus === '1') {
                faceStatusText.textContent = t('yes_recorded');
                faceStatusBadge.textContent = '✓';
                faceStatusBadge.className = 'face-status-badge status-recorded';
                faceActionButtons.innerHTML = `
                    <button type="button" class="btn btn-warning" id="removeFaceBtn">
                        <span class="btn-icon">🗑️</span>
                        ${t('remove_face')}
                    </button>
                `;
                document.getElementById('removeFaceBtn').addEventListener('click', removeFaceRecognition);
            } else {
                faceStatusText.textContent = t('not_recorded');
                faceStatusBadge.textContent = '✗';
                faceStatusBadge.className = 'face-status-badge status-not-recorded';
                faceActionButtons.innerHTML = `
                    <button type="button" class="btn btn-primary" id="addFaceBtn">
                        <span class="btn-icon">📷</span>
                        ${t('enroll_face')}
                    </button>
                `;
                document.getElementById('addFaceBtn').addEventListener('click', addFaceRecognition);
            }
        }

        document.getElementById('saveBtn').addEventListener('click', function() {
            if (!currentRow) return;
            const formData = new FormData(document.getElementById('editForm'));
            
            fetch('index.php?page=dashboard&action=update', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateTableRow(currentRow, {
                        name: formData.get('name'),
                        plate: formData.get('license_plate'),
                        phone: formData.get('phone'),
                        face: currentRow.dataset.face
                    });
                    alert(t('update_success'));
                    closeModal();
                } else {
                    alert(t('update_failed', { message: data.message || t('unknown_error') }));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(t('update_retry'));
            });
        });

        document.getElementById('deleteBtn').addEventListener('click', function() {
            if (!currentRow) return;
            const ownerId = document.getElementById('editId').value;
            const ownerName = document.getElementById('editName').value;

            if (confirm(t('confirm_delete_owner', { name: ownerName }))) {
                const formData = new FormData();
                formData.append('id', ownerId);

                fetch('index.php?page=dashboard&action=delete', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        currentRow.remove();
                        alert(t('delete_success'));
                        closeModal();
                    } else {
                        alert(t('delete_failed', { message: data.message || t('unknown_error') }));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert(t('delete_retry'));
                });
            }
        });

        function addFaceRecognition() {
            const ownerId = document.getElementById('editId').value;
            const ownerName = document.getElementById('editName').value;
            window.location.href = `index.php?page=face_input&owner_id=${ownerId}&owner_name=${encodeURIComponent(ownerName)}`;
        }

        function removeFaceRecognition() {
            const ownerId = document.getElementById('editId').value;
            const ownerName = document.getElementById('editName').value;

            if (confirm(t('confirm_remove_face', { name: ownerName }))) {
                const formData = new FormData();
                formData.append('id', ownerId);

                fetch('index.php?page=dashboard&action=remove_face', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(t('remove_face_success'));
                        updateFaceRecognitionStatus(ownerId, '0');
                        closeModal();
                    } else {
                        alert(t('remove_face_failed', { message: data.message || t('unknown_error') }));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert(t('remove_face_retry'));
                });
            }
        }

        function updateFaceRecognitionStatus(ownerId, faceStatus) {
            updateFaceStatus(faceStatus);
            if (currentRow) {
                currentRow.dataset.face = faceStatus;
                const faceBadge = currentRow.cells[1].querySelector('.status-badge');
                faceBadge.textContent = faceStatus === '1' ? t('yes_recorded') : t('not_recorded');
                faceBadge.className = 'status-badge ' + (faceStatus === '1' ? 'status-yes' : 'status-no');
            }
        }

        function updateTableRow(row, data) {
            row.dataset.name = data.name;
            row.dataset.plate = data.plate;
            row.dataset.phone = data.phone;
            row.dataset.face = data.face;
            const cells = row.cells;
            cells[2].textContent = data.name;
            cells[3].textContent = data.plate;
            cells[4].textContent = data.phone;
            const faceBadge = cells[1].querySelector('.status-badge');
            faceBadge.textContent = data.face === '1' ? t('yes_recorded') : t('not_recorded');
            faceBadge.className = 'status-badge ' + (data.face === '1' ? 'status-yes' : 'status-no');
        }
    </script>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
