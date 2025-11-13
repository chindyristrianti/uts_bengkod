<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Guest Page' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />

    <style>
        /* 🌸 Latar belakang halaman */
        body {
            background: linear-gradient(135deg, #ffc0cb, #ffe6f0) !important;
            min-height: 100vh !important;
            margin: 0 !important;
        }

        /* 🌸 Warna kotak (card) */
        .card {
            background-color: #ffe6f0 !important;
            border: 1px solid #ffb6c1 !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1) !important;
        }

        /* 🌸 Header card */
        .card-header {
            background-color: #ff99b9 !important;
            color: white !important;
            font-weight: bold !important;
            border-bottom: none !important;
            border-radius: 12px 12px 0 0 !important;
        }

        /* 🌸 Tombol utama */
        .btn-primary {
            background-color: #ff66a3 !important;
            border-color: #ff66a3 !important;
        }

        .btn-primary:hover {
            background-color: #ff3385 !important;
            border-color: #ff3385 !important;
        }

        /* 🌸 Input form */
        .form-control {
            border: 1px solid #ffb6c1 !important;
            border-radius: 6px !important;
        }

        .form-control:focus {
            border-color: #ff66a3 !important;
            box-shadow: 0 0 6px rgba(255, 102, 163, 0.5) !important;
        }
    </style>
</head>
<body class="hold-transition">
    {{ $slot }}
</body>
</html>
