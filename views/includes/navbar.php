<nav class="navbar">
    <div class="container">
        <a href="index.php?page=scan" class="navbar-brand"><?php echo htmlspecialchars(__('nav_brand')); ?></a>
        <ul class="navbar-nav">
            <li><a href="index.php?page=scan" <?php echo ($_GET['page'] ?? '') === 'scan' ? 'class="active"' : ''; ?>><?php echo htmlspecialchars(__('nav_scan')); ?></a></li>
            <li><a href="index.php?page=dashboard"><?php echo htmlspecialchars(__('nav_owners')); ?></a></li>
            <li><a href="index.php?page=carowner_input"><?php echo htmlspecialchars(__('nav_add_owner')); ?></a></li>
            <li><a href="index.php?page=face_input"><?php echo htmlspecialchars(__('nav_face_input')); ?></a></li>
            <li><a href="index.php?page=manual" <?php echo ($_GET['page'] ?? '') === 'manual' ? 'class="active"' : ''; ?>><?php echo htmlspecialchars(__('nav_manual')); ?></a></li>
            <li><?php echo lang_switcher_html(); ?></li>
            <li><a href="index.php?page=login&action=logout"><?php echo htmlspecialchars(__('nav_logout')); ?></a></li>
        </ul>
    </div>
</nav>
