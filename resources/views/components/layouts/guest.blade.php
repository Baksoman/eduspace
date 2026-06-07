<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'EduSpace' }}</title>
    <meta name="description" content="EduSpace — Platform pembelajaran online modern">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Lebar scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        /* Background track */
        ::-webkit-scrollbar-track {
            background: #5A3F2E;
            border-radius: 10px;
        }

        /* Handle scrollbar */
        ::-webkit-scrollbar-thumb {
            background: #666;
            border-radius: 10px;
        }

        /* Saat hover */
        ::-webkit-scrollbar-thumb:hover {
            background: #888;
        }
    </style>
</head>

<body class="neo-bg"
    style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:2rem 1rem; overflow-x:hidden;">
    {{ $slot }}
</body>

</html>
