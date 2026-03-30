<x-layout>
    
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
