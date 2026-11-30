```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Absensi - SIMAK TQA</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="d-flex align-items-center justify-content-center vh-100 bg-light">

    <div class="card shadow-sm p-4 text-center" style="max-width: 400px; width: 90%;">

        @if($status === 'success')
            <i class="fa-solid fa-circle-check text-success" style="font-size: 4rem;"></i>
        @elseif($status === 'info')
            <i class="fa-solid fa-circle-info text-info" style="font-size: 4rem;"></i>
        @else
            <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 4rem;"></i>
        @endif

        <h4 class="mt-3">{{ $message }}</h4>

        <p class="text-muted small mt-2 mb-0">
            SIMAK TQA - Sistem Informasi Manajemen
        </p>

    </div>

</body>
</html>
```