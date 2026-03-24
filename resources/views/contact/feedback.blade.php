<x-layout>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aryan Paudel · let's talk</title>
    <!-- Tailwind + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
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
    <main class="max-w-6xl mx-auto px-6 md:px-8 py-12">
        <div class="container mx-auto py-10">
            {{-- Header with back link --}}
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-2xl font-semibold">Send us your feedback</h1>
                <a href="/contact/touch" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50 transition">
                    Go back
                </a>
            </div>

            {{-- Form --}}
            <form action="/contact/store" method="POST" class="space-y-6">
                @csrf

                {{-- Name field --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Your name</label>
                    <input type="text" name="name" id="name" required
                           class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Description field --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <input type="text" name="description" id="description" required
                           class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Gender fieldset --}}
                <fieldset>
                    <legend class="block text-sm font-medium text-gray-700 mb-2">Gender</legend>
                    <div class="flex flex-wrap gap-4">
                        <label class="inline-flex items-center">
                            <input type="radio" name="gender" value="male" class="mr-2">
                            Male
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="gender" value="female" class="mr-2">
                            Female
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="gender" value="alien" class="mr-2">
                            Non‑planeter
                        </label>
                    </div>
                </fieldset>

                {{-- Submit button --}}
                <div>
                    <button type="submit"
                            class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-md transition">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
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

</x-layout>
