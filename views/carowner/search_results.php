<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('search_results')); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'views/includes/navbar_owner.php'; ?>

    <div class="container">
        <div class="card">
            <h2><?php echo htmlspecialchars(__('search_results')); ?></h2>
            <p><?php echo htmlspecialchars(__('search_type_label')); ?>：<strong><?php echo $_POST['search_type'] === 'plate' ? htmlspecialchars(__('search_by_plate')) : htmlspecialchars(__('search_by_name')); ?></strong></p>
            <p><?php echo htmlspecialchars(__('search_content_label')); ?>：<strong><?php echo htmlspecialchars($_POST['search_value']); ?></strong></p>
        </div>

        <?php if (empty($results)): ?>
            <div class="card">
                <div style="text-align: center; padding: 40px; color: #666;">
                    <h3><?php echo htmlspecialchars(__('no_results')); ?></h3>
                    <p><?php echo htmlspecialchars(__('no_results_hint')); ?></p>
                    <a href="javascript:history.back()" class="btn"><?php echo htmlspecialchars(__('back_to_search')); ?></a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($results as $owner): ?>
                <div class="result-card">
                    <h4><?php echo htmlspecialchars(__('owner_info')); ?></h4>
                    <div class="result-info">
                        <div class="info-item">
                            <span class="info-label"><?php echo htmlspecialchars(__('owner_name')); ?></span>
                            <span class="info-value"><?php echo htmlspecialchars($owner['name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><?php echo htmlspecialchars(__('license_plate')); ?></span>
                            <span class="info-value"><?php echo htmlspecialchars($owner['license_plate']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><?php echo htmlspecialchars(__('phone')); ?></span>
                            <span class="info-value"><?php echo htmlspecialchars($owner['phone']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><?php echo htmlspecialchars(__('face_status')); ?></span>
                            <span class="status-badge <?php echo isset($owner['face_uploaded']) && $owner['face_uploaded'] ? 'status-yes' : 'status-no'; ?>">
                                <?php echo isset($owner['face_uploaded']) && $owner['face_uploaded'] ? htmlspecialchars(__('yes_recorded')) : htmlspecialchars(__('not_recorded')); ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><?php echo htmlspecialchars(__('registered_at')); ?></span>
                            <span class="info-value"><?php echo date('Y-m-d H:i:s', strtotime($owner['registered_at'])); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 30px;">
            <a href="javascript:history.back()" class="btn btn-secondary"><?php echo htmlspecialchars(__('back_to_search')); ?></a>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
