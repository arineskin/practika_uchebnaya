    </main>

    <footer class="site-footer">
        <div>
            <strong><?= e(APP_NAME) ?></strong>
            <p>Платформа для публикаций, обсуждений и управления материалами.</p>
        </div>
        <div class="footer-meta">
            <span><?= e((string) date('Y')) ?></span>
            <span>Editorial Platform</span>
        </div>
    </footer>
</div>

<script>
    window.APP_CONFIG = {
        basePath: <?= json_encode(url(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    };
</script>
<script src="<?= e(url('assets/js/main.js')) ?>?v=<?= e(asset_version()) ?>" defer></script>
<script src="<?= e(url('assets/js/likes.js')) ?>?v=<?= e(asset_version()) ?>" defer></script>
</body>
</html>
