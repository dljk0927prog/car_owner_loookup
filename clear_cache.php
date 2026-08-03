<?php
// 清理PHP缓存脚本
echo "清理PHP缓存...\n";

// 清理opcache
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "✅ Opcache已清理\n";
} else {
    echo "⚠️ Opcache未启用\n";
}

// 清理realpath缓存
clearstatcache(true);
echo "✅ Realpath缓存已清理\n";

echo "\n缓存清理完成！请刷新浏览器重试。\n";
?>

