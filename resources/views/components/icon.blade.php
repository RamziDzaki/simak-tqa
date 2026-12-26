@props([
    'name',
    'size' => null,
    'class' => '',
    'alt' => '',
    'decorative' => true,
])

@php
    $allowed = [
        'absensi-icon', 'arrow-lihat-semua', 'arrow-right', 'attendance-icon',
        'avatar-sidebar', 'avatar-topbar', 'bell', 'book-icon',
        'calendar-agenda-clock', 'calendar-check', 'calendar-clock', 'calendar-days',
        'chevron-left', 'chevron-right', 'chevron-topbar',
        'conference-room-icon', 'conference-room', 'daftar-pertemuan',
        'dashboard-header', 'dashboard', 'door-icon', 'edit-icon', 'edit',
        'email', 'eye-closed', 'eye-icon', 'guru', 'hamburger', 'hapus',
        'kelas', 'kelola-jadwal', 'kelola-kelas',
        'kelola-user-header', 'kelola-user', 'key',
        'laporan-buku', 'laporan-dokumen', 'laporan', 'logout',
        'mapel', 'mata-pelajaran', 'people-icon', 'person', 'printer',
        'qr-view', 'santri', 'save', 'schedule-clock', 'search',
        'storage-class', 'user-filled', 'user-icon',
    ];

    abort_unless(in_array($name, $allowed, true), 500, "Ikon tidak terdaftar: {$name}");

    $path = public_path("icons/figma/{$name}.svg");
    abort_unless(is_file($path), 500, "File ikon tidak ditemukan: {$path}");

    $svg = file_get_contents($path);
    $viewBox = null;
    if (preg_match('/viewBox="([^"]+)"/', $svg, $m)) {
        $viewBox = $m[1];
    }

    $ratio = null;
    if ($viewBox) {
        $parts = preg_split('/\s+/', trim($viewBox));
        if (count($parts) === 4 && (float) $parts[3] > 0) {
            $ratio = (float) $parts[2] / (float) $parts[3];
        }
    }

    $isDecorative = filter_var($decorative, FILTER_VALIDATE_BOOLEAN);
    $altText = $isDecorative ? '' : $alt;
    $ariaHidden = $isDecorative ? 'true' : null;

    $style = '';
    if ($size !== null && $ratio !== null && abs($ratio - 1.0) > 0.01) {
        $style = "height:{$size}px;width:auto;aspect-ratio:{$ratio};object-fit:contain;";
    } elseif ($size !== null) {
        $style = "width:{$size}px;height:{$size}px;object-fit:contain;";
    }
@endphp

<img
    src="{{ asset("icons/figma/{$name}.svg") }}"
    alt="{{ $altText }}"
    @if($ariaHidden) aria-hidden="{{ $ariaHidden }}" @endif
    @class([$class])
    @if($style) style="{{ $style }}" @endif
>