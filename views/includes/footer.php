<?php
/**
 * Site-wide footer — plain PHP/HTML/CSS (shared hosting / ifastnet compatible).
 */
$footerYear = 2026;
$footerOwner = 'Desmond Liew';
?>
<style>
.site-footer {
    display: block;
    width: 100%;
    box-sizing: border-box;
    text-align: center;
    padding: 22px 16px 28px;
    margin-top: 28px;
    clear: both;
    position: relative;
    z-index: 1;
}
.site-footer::before {
    content: "";
    display: block;
    width: 72px;
    height: 1px;
    margin: 0 auto 14px;
    background: rgba(255, 255, 255, 0.35);
}
.site-footer p {
    margin: 0;
    padding: 0;
    font-family: Georgia, "Times New Roman", Times, serif;
    font-size: 12px;
    line-height: 1.6;
    letter-spacing: 0.04em;
    color: rgba(255, 255, 255, 0.88);
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
}
.site-footer--on-light::before {
    background: rgba(102, 126, 234, 0.35);
}
.site-footer--on-light p {
    color: #6c757d;
    text-shadow: none;
}
@media (max-width: 480px) {
    .site-footer {
        padding: 18px 12px 22px;
        margin-top: 20px;
    }
    .site-footer p {
        font-size: 11px;
        letter-spacing: 0.02em;
    }
}
</style>
<footer class="site-footer<?php echo !empty($footerOnLight) ? ' site-footer--on-light' : ''; ?>" role="contentinfo">
    <p>Copyright &copy; <?php echo (int)$footerYear; ?> <?php echo htmlspecialchars($footerOwner, ENT_QUOTES, 'UTF-8'); ?>. All Rights Reserved.</p>
</footer>
