<script>
    // Halaman yang dipulihkan dari bfcache harus dimuat ulang agar
    // status login dan data terbaru tidak berasal dari cache browser.
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
