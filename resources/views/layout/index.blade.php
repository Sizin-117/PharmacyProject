<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pharmacy Project')</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">


    <script src="{{ asset('js/vue/vue.global.js') }}"></script>

    <style>
        body {
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #212529;
        }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 20px;
        }

        .sidebar .nav-link:hover {
            background: #343a40;
            color: #fff;
        }

        .sidebar .nav-link.active {
            background: #0d6efd;
            color: #fff;
        }

        .content {
            margin-left: 250px;
            padding: 25px;
        }

        .brand {
            color: white;
            font-size: 1.3rem;
            font-weight: bold;
            padding: 20px;
            border-bottom: 1px solid #495057;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">
        Pharmacy
    </div>

    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('Medications.Get.Index') }}">
                Medicamentos
            </a>
        </li>
    </ul>
</div>

<div class="content">

    <nav class="navbar navbar-expand-lg bg-light rounded shadow-sm mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                @yield('header', 'Medicamentos')
            </span>
        </div>
    </nav>

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>