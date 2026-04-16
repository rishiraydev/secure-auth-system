    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        // Setup Toastr options
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000",
        };

        <?php if(isset($_SESSION['message'])): ?>
            let messageType = '<?php echo $_SESSION['message_type'] ?? 'info'; ?>';
            let messageText = '<?php echo addslashes($_SESSION['message']); ?>';
            
            if(messageType === 'success') {
                toastr.success(messageText);
            } else if(messageType === 'error') {
                toastr.error(messageText);
            } else if(messageType === 'warning') {
                toastr.warning(messageText);
            } else {
                toastr.info(messageText);
            }
            
            <?php 
                unset($_SESSION['message']); 
                unset($_SESSION['message_type']);
            ?>
        <?php endif; ?>
    </script>
</body>
</html>
