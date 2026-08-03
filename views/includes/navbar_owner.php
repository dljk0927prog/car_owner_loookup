<nav class="navbar">
    <div class="container">
        <a href="#" class="navbar-brand"><?php echo htmlspecialchars(__('nav_owner_query')); ?></a>
        <ul class="navbar-nav">
            <li><a href="index.php?page=manual"><?php echo htmlspecialchars(__('nav_manual')); ?></a></li>
            <li><?php echo lang_switcher_html(); ?></li>
            <li><a href="index.php?page=owner&action=logout"><?php echo htmlspecialchars(__('logout')); ?></a></li>
        </ul>
    </div>
</nav>
