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
    <x-navbar />

    <main class="max-w-6xl mx-auto px-6 md:px-8 py-12">

        <!-- ========== LET'S TALK HERO ========== -->
        <section class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full pr-6 pl-2 py-1 shadow-sm mb-6">
                <span class="bg-blue-600 text-white p-1 rounded-full text-xs"><i class="fas fa-comment-dots"></i></span>
                <span class="text-sm font-medium">available for freelance · immediate reply</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <span class="gradient-text">let's connect & collaborate</span>
            </h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Have a project in mind? Want to discuss an opportunity? Reach out through any of the channels below.
            </p>
        </section>

        <!-- ========== ALL CONTACT DETAILS (from user info) ========== -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7 mb-12">

            <!-- Phone Card -->
            <div class="contact-card rounded-3xl p-8 shadow-md text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-3xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-phone-alt text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">call me</h3>
                <p class="text-slate-600 mb-4">available 9am–8pm (IST)</p>
                <a href="tel:9827371142" class="text-2xl font-semibold text-blue-600 hover:underline">9827371142</a>
                <p class="text-xs text-slate-400 mt-3">+91 9827371142 (WhatsApp capable)</p>
            </div>

            <!-- Email Card -->
            <div class="contact-card rounded-3xl p-8 shadow-md text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-3xl flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-envelope text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">email me</h3>
                <p class="text-slate-600 mb-4">reply within 4–6 hours</p>
                <a href="mailto:aryanpaudel44@gmail.com" class="text-xl font-semibold text-purple-600 hover:underline break-all">aryanpaudel44@gmail.com</a>
                <p class="text-xs text-slate-400 mt-3">or use the feedback button below</p>
            </div>

            <!-- WhatsApp Card -->
            <div class="contact-card rounded-3xl p-8 shadow-md text-center">
                <div class="w-16 h-16 bg-green-100 rounded-3xl flex items-center justify-center mx-auto mb-5">
                    <i class="fab fa-whatsapp text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">whatsapp</h3>
                <p class="text-slate-600 mb-4">fastest response</p>
                <a href="https://wa.me/919827371142" target="_blank" class="text-2xl font-semibold text-green-600 hover:underline">9827371142</a>
                <p class="text-xs text-slate-400 mt-3">click to open WhatsApp</p>
            </div>
        </div>

        <!-- ========== ADDITIONAL DETAILS SECTION ========== -->
        <div class="grid md:grid-cols-2 gap-8 mb-12">

            <!-- Location & Timezone -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-md">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-map-pin text-2xl text-amber-600"></i>
                    </div>
                    <h3 class="text-xl font-bold">location & timezone</h3>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-map-marker-alt text-blue-500 w-5"></i>
                        <span>Kathmandu, Nepal (remote worldwide)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-globe text-blue-500 w-5"></i>
                        <span>Timezone: GMT+5:45 (NPT)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-clock text-blue-500 w-5"></i>
                        <span>Working hours: flexible, usually 9am–8pm local</span>
                    </div>
                </div>
            </div>

            <!-- Social & Professional Links -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-md">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-share-alt text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold">connect online</h3>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <a href="#" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-blue-50 transition">
                        <i class="fab fa-github text-2xl text-slate-700"></i>
                        <span class="font-medium">github/aryanpd</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-blue-50 transition">
                        <i class="fab fa-linkedin text-2xl text-blue-700"></i>
                        <span class="font-medium">linkedin/in/aryan</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-blue-50 transition">
                        <i class="fab fa-x-twitter text-2xl text-slate-700"></i>
                        <span class="font-medium">@aryan_paudel</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-blue-50 transition">
                        <i class="fab fa-discord text-2xl text-indigo-600"></i>
                        <span class="font-medium">aryan.dev</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- ========== AVAILABILITY & RATES ========== -->
        <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-3xl p-8 text-white shadow-xl mb-12">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h3 class="text-2xl font-bold mb-2">📅 current availability</h3>
                    <p class="text-white/90 text-lg">✅ open for freelance & full‑time opportunities</p>
                    <p class="text-white/80 mt-2">starting from March 2026 · flexible engagement (hourly/fixed)</p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-5 text-center">
                    <span class="text-sm uppercase tracking-wider">response time</span>
                    <p class="text-3xl font-bold">< 2 hours</p>
                </div>
            </div>
        </div>

        <!-- ========== FEEDBACK BUTTON (using <a> tag for routing) ========== -->
        <div class="text-center mb-16">
            <p class="text-slate-600 mb-6">prefer a structured message? use our feedback form</p>

            <!-- FEEDBACK BUTTON - routes to another page (feedback.html) -->
            <a href="/contact/feedback" class="feedback-btn inline-flex items-center gap-4 text-white px-10 py-5 rounded-full text-xl font-semibold shadow-lg">
                <i class="fas fa-star text-yellow-300 text-2xl"></i>
                leave feedback / send message
                <i class="fas fa-arrow-right text-white text-xl"></i>
            </a>

            <p class="text-sm text-slate-400 mt-4">clicking will redirect to feedback page (feedback.html)</p>
            <!-- note: this is an <a> tag, perfect for routing to another page -->
        </div>

        <!-- ========== QUICK CONTACT SUMMARY ========== -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-md">
            <div class="grid md:grid-cols-3 gap-6 text-center">
                <div>
                    <i class="fas fa-phone-alt text-blue-600 text-2xl mb-2"></i>
                    <p class="font-semibold">phone</p>
                    <p class="text-slate-600">9827371142</p>
                </div>
                <div>
                    <i class="fas fa-envelope text-blue-600 text-2xl mb-2"></i>
                    <p class="font-semibold">email</p>
                    <p class="text-slate-600">aryanpaudel44@gmail.com</p>
                </div>
                <div>
                    <i class="fab fa-whatsapp text-green-600 text-2xl mb-2"></i>
                    <p class="font-semibold">whatsapp</p>
                    <p class="text-slate-600">9827371142</p>
                </div>
            </div>
            <hr class="my-6 border-slate-200">
            <div class="text-center text-sm text-slate-500">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>all details verified · reply guaranteed within 24h
            </div>
        </div>

        <!-- ========== BACK TO HOME ========== -->
        <div class="text-center mt-12">
            <a href="index.html" class="text-blue-600 hover:underline inline-flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> back to home
            </a>
        </div>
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
