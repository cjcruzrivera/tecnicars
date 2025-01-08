<?php if (isset($_SESSION['status_delete'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: '<?php echo $_SESSION['status_delete']['type']; ?>',
                title: '<?php echo $_SESSION['status_delete']['title']; ?>',
                text: '<?php echo $_SESSION['status_delete']['message']; ?>',
                showConfirmButton: false,
                timer: 1500
            });
        });
    </script>
    <?php unset($_SESSION['status_delete']); ?>
<?php endif; ?> 