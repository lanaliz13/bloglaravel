<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Reset básico */
        body, html {
            margin: 0;
            padding: 0;
            min-height: 100vh; /* ocupa a altura total da tela */
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff0f6; /* rosa claro */
            color: #4a4a4a;
        }

        /* Navbar */
        .navbar {
            padding: 1rem 2rem;
            background-color: #ff6fa3;
            color: white;
            font-weight: bold;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        /* Conteúdo principal flexível */
        main.container {
            flex: 1; /* ocupa todo o espaço disponível */
            margin-top: 20px;
        }

        /* Footer grudado no final */
        .footer {
            padding: 20px 0;
            text-align: center;
            background-color: #ff85b3;
            color: white;
            margin-top: auto; /* empurra o footer para o final */
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar">
        Mini Blog 🌸
    </nav>

    {{-- Conteúdo --}}
    <main class="container">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        &copy; 2025 Mini Blog - feito com 💖 em Laravel
    </footer>

</body>
</html>
