<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WIFI PORTAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            /* Background Hitam Elegan (Bukan hitam pekat) */
            background-color: #111827;
            /* Gray-900 */
            color: #e5e7eb;
            /* Gray-200 */
            font-family: 'Inter', sans-serif;
            /* Font Corporate */
        }

        /* Glass effect yang lebih modern & halus */
        .glass-card {
            background-color: #1f2937;
            /* Gray-800 */
            border: 1px solid #374151;
            /* Gray-700 */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
        }

        /* Input form yang bersih */
        .form-input {
            background-color: #111827;
            /* Gray-900 */
            border: 1px solid #374151;
            /* Gray-700 */
            color: white;
            transition: all 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #10b981;
            /* Emerald-500 */
            ring: 2px solid #10b981;
        }

        /* Tombol Hijau Corporate */
        .btn-primary {
            background-color: #059669;
            /* Emerald-600 */
            color: white;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: #10b981;
            /* Emerald-500 */
            transform: translateY(-1px);
        }
    </style>
</head>

<body class="min-h-screen">
    @yield('content')
</body>

</html>