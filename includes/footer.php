        </div>
    </main>
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Todos los derechos reservados.</p>
            <p>Sistema de Gestion de Eventos y Artistas</p>
        </div>
    </footer>
    
    <?php 
    $chatbot_path = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/user/') !== false) 
        ? '../includes/chatbot.php' 
        : 'includes/chatbot.php';
    if (file_exists($chatbot_path)) {
        include_once $chatbot_path;
    }
    ?>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="<?php echo SITE_URL; ?>assets/js/main.js"></script>
</body>
</html>
