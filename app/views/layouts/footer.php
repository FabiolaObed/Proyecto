</div> <!-- Cierra el div.content -->
    </div> <!-- Cierra el div.wrapper -->
    
    <!-- Scripts (jQuery, Bootstrap JS, Scripts de la Tesis) -->
    <script src="<?php echo BASE_URL; ?>assets/js/jquery.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
    
    <!-- Lógica de Notificaciones en Tiempo Real (Polling) -->
    <?php if (App\Core\Session::isLoggedIn()): ?>
        <script>
            const BASE_URL_JS = '<?php echo BASE_URL; ?>';
            const ROL_ID = <?php echo (int)App\Core\Session::getRoleId(); ?>;

            if (ROL_ID === 1 || ROL_ID === 3) {
                function checkRopAlerts() {
                    fetch(BASE_URL_JS + 'dashboard/getAlertasJson', {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(response => response.json())
                    .then(data => {
                        const badge = document.getElementById('rop-badge');
                        if (badge) {
                            if (data.count > 0) {
                                badge.textContent = data.count;
                                badge.style.display = 'inline';
                            } else {
                                badge.style.display = 'none';
                            }
                        }
                    })
                    .catch(error => console.error('Error fetching alerts:', error));
                }
                
                setInterval(checkRopAlerts, 10000); 
                checkRopAlerts();
            }
        </script>
    <?php endif; ?>

</body>
</html>