<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('owner_login_title')); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'views/includes/navbar_owner.php'; ?>

    <div class="container">
        <div class="card">
            <h2><?php echo htmlspecialchars(__('welcome_owner', ['name' => $_SESSION['owner_data']['name']])); ?></h2>
            <p><?php echo htmlspecialchars(__('owner_logged_in_msg')); ?></p>
        </div>

        <div class="search-form">
            <h3><?php echo htmlspecialchars(__('search_other_owners')); ?></h3>
            <form method="POST" action="index.php?page=owner&action=search">
                <div class="form-row">
                    <div class="form-group">
                        <label for="search_type"><?php echo htmlspecialchars(__('search_type')); ?></label>
                        <select id="search_type" name="search_type" required>
                            <option value=""><?php echo htmlspecialchars(__('select_search_type')); ?></option>
                            <option value="plate"><?php echo htmlspecialchars(__('search_by_plate')); ?></option>
                            <option value="name"><?php echo htmlspecialchars(__('search_by_name')); ?></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="search_value"><?php echo htmlspecialchars(__('search_value')); ?></label>
                        <input type="text" id="search_value" name="search_value" placeholder="<?php echo htmlspecialchars(__('search_placeholder')); ?>" required>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn"><?php echo htmlspecialchars(__('search_button')); ?></button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card">
            <h3><?php echo htmlspecialchars(__('your_owner_info')); ?></h3>
            <div class="result-info">
                <div class="info-item">
                    <span class="info-label"><?php echo htmlspecialchars(__('owner_name')); ?></span>
                    <span class="info-value"><?php echo htmlspecialchars($_SESSION['owner_data']['name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label"><?php echo htmlspecialchars(__('license_plate')); ?></span>
                    <span class="info-value"><?php echo htmlspecialchars($_SESSION['owner_data']['license_plate']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label"><?php echo htmlspecialchars(__('phone')); ?></span>
                    <span class="info-value"><?php echo htmlspecialchars($_SESSION['owner_data']['phone']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label"><?php echo htmlspecialchars(__('face_status')); ?></span>
                    <span class="status-badge <?php echo isset($_SESSION['owner_data']['face_uploaded']) && $_SESSION['owner_data']['face_uploaded'] ? 'status-yes' : 'status-no'; ?>">
                        <?php echo isset($_SESSION['owner_data']['face_uploaded']) && $_SESSION['owner_data']['face_uploaded'] ? htmlspecialchars(__('yes_recorded')) : htmlspecialchars(__('not_recorded')); ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label"><?php echo htmlspecialchars(__('registered_at')); ?></span>
                    <span class="info-value"><?php echo date('Y-m-d H:i:s', strtotime($_SESSION['owner_data']['registered_at'])); ?></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        const i18n = {
            searchPlaceholder: <?php echo json_encode(__('search_placeholder'), JSON_UNESCAPED_UNICODE); ?>,
            searchPlatePlaceholder: <?php echo json_encode(__('search_plate_placeholder'), JSON_UNESCAPED_UNICODE); ?>,
            searchNamePlaceholder: <?php echo json_encode(__('search_name_placeholder'), JSON_UNESCAPED_UNICODE); ?>
        };

        document.getElementById('search_type').addEventListener('change', function() {
            const searchValue = document.getElementById('search_value');
            if (this.value === 'plate') {
                searchValue.placeholder = i18n.searchPlatePlaceholder;
            } else if (this.value === 'name') {
                searchValue.placeholder = i18n.searchNamePlaceholder;
            } else {
                searchValue.placeholder = i18n.searchPlaceholder;
            }
        });
    </script>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
