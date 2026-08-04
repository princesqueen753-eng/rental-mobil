<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #0d6efd;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, .15);
        }

        .content {
            flex: 1;
            padding: 25px;
        }

        .navbar-brand {
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="d-flex">

        <div class="sidebar">

            <h4 class="text-white text-center py-3">
                Rental Mobil
            </h4>

            <a href="{{ route('dashboard') }}">
                <i class="fa fa-house"></i>
                Dashboard
            </a>

            <a href="{{ route('kategori.index') }}">
                <i class="fa fa-car"></i>
                Kategori Mobil
            </a>

            <a href="{{ route('mobil.index') }}">
                <i class="fa fa-car-side"></i>
                Data Mobil
            </a>

            <a href="{{ route('pemilik.index') }}">
                <i class="fa fa-user-tie"></i>
                Pemilik Mobil
            </a>

            <a href="{{ route('pelanggan.index') }}">
                <i class="fa fa-users"></i>
                Pelanggan
            </a>


            <a href="{{ route('penyewaan.index') }}">
                <i class="fa fa-key"></i>
                Penyewaan
            </a>

            <a href="{{ route('pengembalian.index') }}">
                <i class="fa fa-rotate-left"></i>
                Pengembalian
            </a>

            <a href="{{ route('laporan.index') }}">
                <i class="fa fa-chart-column"></i>
                Laporan
            </a>

        </div>

        <div class="content">

            <nav class="navbar bg-white shadow-sm rounded mb-4">

                <div class="container-fluid">

                    <span class="navbar-brand">
                        Sistem Informasi Rental Mobil
                    </span>

                </div>

            </nav>

            @yield('content')

        </div>

    </div>

</body>

</html>