# qr-scanner (vendored)

Library pemindai QR untuk halaman absensi santri guru. Disimpan lokal agar
tidak bergantung pada CDN dan tetap berfungsi saat koneksi terbatas.

- Paket: `qr-scanner`
- Versi: `1.4.2`
- Berkas yang dipakai: `qr-scanner.legacy.min.js`
- Lisensi: MIT (lihat `LICENSE`)
- Sumber npm: `https://registry.npmjs.org/qr-scanner/-/qr-scanner-1.4.2.tgz`
- Integritas npm: `sha512-kV1yQUe2FENvn...URsHreAOSPOUw==`
- Npm shasum tarball: `bc4fb88022a8c9be95c49527a1c8fb8724b47dc4`

Checksum SHA-256 berkas:

```text
2221F18D95B340C6A1DAE741B67AC3C6D76BF411621B897979A4FD1F6B01EFAE  qr-scanner.legacy.min.js
F9E6B44D80D0EB44442C7E66AF8A756709A61E4D9ADF0A54B8951A92ECE734E2  LICENSE
```

Build `legacy` dipilih karena merupakan satu berkas UMD mandiri (worker
di dalamnya), sehingga tidak memerlukan berkas worker terpisah atau path
khusus saat dimuat dari halaman Blade.
