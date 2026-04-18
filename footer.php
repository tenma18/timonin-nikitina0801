<?php
// includes/footer.php
?>
</main>

<footer class="site-footer">
    <div class="pentagram">⛧</div>
    <p class="footer-text">© <?php echo date('Y'); ?> Журнал "<?php echo SITE_NAME; ?>". Все права защищены тёмными силами.</p>
    <p class="footer-text">✧ Призраки в вашем устройстве — наша забота ✧</p>
</footer>

<script>
    // Мистический эффект для заголовка
    const title = document.querySelector('.site-title h1');
    if(title) {
        setInterval(() => {
            if(Math.random() > 0.7) {
                title.style.textShadow = '0 0 30px #ff0000, 3px 3px 0 #4a1a1a';
                setTimeout(() => {
                    title.style.textShadow = '3px 3px 0 #4a1a1a, -2px -2px 0 #2a0a0a, 0 0 20px #8b0000';
                }, 200);
            }
        }, 3000);
    }
</script>

</body>
</html>