<?php
// Admin Footer minimalis
?>
            </div> <!-- .admin-content -->
        </main> <!-- .admin-main -->
    </div> <!-- .admin-wrapper -->
    
    <!-- Scripts -->
    <script src="../assets/js/admin.js"></script>
    
    <!-- Auto-hide alerts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            }, 5000);
        });
    });
    </script>
    
    </body>
    </html>