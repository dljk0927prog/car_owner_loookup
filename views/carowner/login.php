<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('owner_login_title')); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-form" style="position: relative;">
            <?php echo lang_switcher_html('lang-switcher-top'); ?>
            <h2><?php echo htmlspecialchars(__('owner_login_title')); ?></h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="index.php?page=owner&action=login">
                <div class="form-group">
                    <label for="name"><?php echo htmlspecialchars(__('owner_name')); ?></label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="password"><?php echo htmlspecialchars(__('password')); ?></label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn"><?php echo htmlspecialchars(__('owner_login_button')); ?></button>
            </form>
            
            <div style="margin-top: 30px; text-align: center;">
                <p style="color: #666; margin-bottom: 15px;"><?php echo htmlspecialchars(__('admin_login_entry')); ?></p>
                <a href="index.php?page=login" class="btn btn-secondary"><?php echo htmlspecialchars(__('admin_login')); ?></a>
                <p style="margin-top: 16px;">
                    <a href="index.php?page=manual" style="color:#667eea;font-weight:600;text-decoration:none;"><?php echo htmlspecialchars(__('nav_manual')); ?> →</a>
                </p>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
