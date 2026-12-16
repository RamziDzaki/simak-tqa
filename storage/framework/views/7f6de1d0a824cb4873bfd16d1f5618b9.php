<script>
    // Halaman yang dipulihkan dari bfcache harus dimuat ulang agar
    // status login dan data terbaru tidak berasal dari cache browser.
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
<?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/partials/bfcache-reload.blade.php ENDPATH**/ ?>