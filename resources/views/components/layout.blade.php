<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aryan Paudel · Yuhuhuhuhu</title>
<link rel="icon" type="image/png" href="/images/favicon.png" sizes="96x96" />
    <!-- Tailwind + Font Awesome -->
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #f8fafc; }
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap');
        .gradient-text {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .contact-card {
            transition: all 0.3s ease;
            background: white;
            border: 1px solid #eef2f6;
        }
        .contact-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 25px 35px -12px rgba(37,99,235,0.15);
            border-color: #2563eb;
        }
        .feedback-btn {
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            box-shadow: 0 10px 20px -8px rgba(37,99,235,0.4);
        }
        .feedback-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -8px rgba(37,99,235,0.5);
        }
    </style>
</head>
<body class="text-slate-800 antialiased">
<x-navbar/>

    <main>
        {{$slot}}
    </main>

    <!-- FOOTER -->
    <footer class="text-center text-slate-400 text-sm py-6 border-t border-slate-200 max-w-6xl mx-auto">
        <span>📞 9827371142  |  ✉️ aryanpaudel44@gmail.com  |  💬 available 24/7 for urgent queries</span>
    </footer>

    <!-- simple mobile menu script -->
    <script>
        document.getElementById('menu-btn')?.addEventListener('click', function() {
            alert('mobile menu would open here - implement as needed');
        });
    </script>
</body>
</html>
