<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel - SanitRiver' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f5f9;
        }
        .sidebar-admin {
            width: 260px;
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #e5e7eb;
        }
        .nav-admin .nav-link {
            color: #4b5563;
            font-weight: 500;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 6px;
            transition: all 0.2s;
        }
        .nav-admin .nav-link:hover,
        .nav-admin .nav-link.active {
            background-color: #e6f4f1;
            color: #00685F;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        {{-- Sidebar --}}
        @include('components.layouts.partials.admin-sidebar')

        {{-- Konten Utama --}}
        <div class="flex-grow-1 p-4 p-md-5">
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/htmx.org@2.0.4"></script>
</body>
</html>