<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aryan Paudel · fullstack dev</title>
    <!-- Tailwind + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap');
        .gradient-text {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .project-card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 30px -12px rgba(37,99,235,0.2); }
        /* smooth scroll */
        html { scroll-behavior: smooth; }
        /* project page card */
        .project-page-card {
            background: white;
            border-radius: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15);
            border: 1px solid #f0f3f8;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <x-navbar/>

    <!-- NAVIGATION (same across pages) -->


    <main class="max-w-6xl mx-auto px-6 md:px-8">
        x-s

        <!-- HERO with photo (as before) -->
        <section class="py-12 md:py-16 flex flex-col md:flex-row justify-between items-center gap-10" id="top">
            <div class="flex-1">
                <div class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full pr-5 pl-2 py-1 shadow-sm mb-6">
                    <span class="bg-blue-600 text-white p-1 rounded-full text-xs"><i class="fas fa-code"></i></span>
                    <span class="text-sm font-medium">fullstack · 6+ projects · Laravel</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                    <span class="gradient-text">Aryan Paudel</span><br>
                    builds digital & scalable solutions
                </h1>
                <p class="text-lg text-slate-600 mt-5 max-w-xl">
                    Full‑stack developer with a passion for clean UX and robust APIs. 6+ real-world projects, certified, and ready to help your next idea.
                </p>
                <!-- contact pills -->
                <div class="flex flex-wrap gap-4 mt-7">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm"><i class="fas fa-phone-alt text-blue-600"></i><span>9827371142</span></div>
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm"><i class="fas fa-envelope text-blue-600"></i><span>aryanpaudel44@gmail.com</span></div>
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm"><i class="fab fa-whatsapp text-green-600"></i><span>9827371142</span></div>
                </div>
                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="#projects" class="bg-slate-800 hover:bg-blue-700 text-white px-7 py-3.5 rounded-full font-medium transition inline-flex items-center gap-2 shadow-md"><i class="fas fa-arrow-down"></i> See work</a>
                    <a href="#contact" class="border border-slate-300 hover:border-blue-500 hover:text-blue-600 bg-white px-7 py-3.5 rounded-full font-medium transition"><i class="fas fa-comment mr-2"></i>Contact</a>
                </div>
            </div>
            <!-- photo (placeholder) -->
            <div class="flex-1 flex flex-col items-center gap-4">
                <img src="https://ui-avatars.com/api/?name=Aryan+Paudel&size=180&background=2563eb&color=fff&rounded=true" alt="Aryan" class="w-44 h-44 rounded-full border-4 border-white shadow-xl object-cover">
                <div class="bg-white rounded-3xl shadow-2xl p-6 border border-slate-100 w-64 text-center">
                    <i class="fas fa-circle-check text-4xl text-green-500 mb-3"></i>
                    <p class="font-semibold">ready to collaborate</p>
                    <p class="text-xs text-slate-400 mt-2">&lt; fullstack developer /&gt;</p>
                </div>
            </div>
        </section>

        <!-- ========== PROJECTS SECTION ========== -->
        <section id="projects" class="py-14 scroll-mt-20">
            <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full">⚡ 7 full-stack projects</h2>

            <!-- grid of clickable project cards (each opens a details card below) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 mt-12">
                <!-- project cards with anchor links to project detail sections -->
                <a href="#project1" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-mountain text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Abida Trekking</h3>
                    <p class="text-slate-600 text-sm mt-1">Premier trekking and adventure travel company website with booking system.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">PHP</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MySQL</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project2" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-flag text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Abida Treks Nepal</h3>
                    <p class="text-slate-600 text-sm mt-1">Travel platform with competitive pricing, safety features, and easy booking.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Livewire</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Alpine.js</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project3" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-hiking text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Real Nepal</h3>
                    <p class="text-slate-600 text-sm mt-1">Tailor-made travel itineraries with personalized service and adventure packages.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Vue.js</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MySQL</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project4" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-shopping-bag text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Labubu Shop</h3>
                    <p class="text-slate-600 text-sm mt-1">E-commerce platform for Labubu figures, plush toys, blind boxes and limited-edition products.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Filament</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Stripe</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project5" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-gift text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Labubu Collection</h3>
                    <p class="text-slate-600 text-sm mt-1">Product showcase with featured items, offers system, and contact integration.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Blade</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">JavaScript</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project6" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-blog text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Adventure Blog</h3>
                    <p class="text-slate-600 text-sm mt-1">Blog platform with articles about trekking, travel stories, and wilderness experiences.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Markdown</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MySQL</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <!-- 7th project card -->
                <a href="#project7" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800 md:col-span-2 lg:col-span-1">
                    <i class="fas fa-store text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Labubu E-commerce</h3>
                    <p class="text-slate-600 text-sm mt-1">Complete shopping solution with featured products, offers timer, and contact management.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Cashier</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Alpine.js</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
            </div>
        </section>

        <!-- ========== PROJECT DETAIL PAGES (embedded via anchor) ========== -->
        <!-- each project has its own card with full description, tech, features, links -->

        <!-- Project 1 detail -->
        <div id="project1" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-mountain text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Abida Trekking · adventure travel</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700 text-lg">Abida is a premier trekking and adventure travel company website dedicated to providing unforgettable outdoor experiences. Built with Laravel, it features tour packages, expert guides, and booking functionality.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 🏔️ trek packages, 👨‍🏫 guide profiles, 📅 booking system, 📱 responsive design, 📸 gallery.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">Laravel 10</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">PHP 8.2</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">MySQL</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">Blade</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">Tailwind</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">Livewire</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5 border">
                    <h4 class="font-bold text-lg mb-2">🔗 links</h4>
                    <a href="#" class="flex items-center gap-2 text-blue-600 mb-2"><i class="fab fa-github"></i> github.com/aryan/abida</a>
                    <a href="#" class="flex items-center gap-2 text-blue-600 mb-4"><i class="fas fa-link"></i> live demo → abida.com</a>
                    <p class="text-sm text-slate-500 mt-3"><i class="far fa-clock"></i> completed 2025 · 3 months dev</p>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600"><i class="fas fa-arrow-up"></i> back to projects</a>
        </div>

        <!-- Project 2 detail -->
        <div id="project2" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-flag text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Abida Treks Nepal · travel platform</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Travel platform with competitive pricing, safety features including first aid kits and oxygen meters, and easy booking registration. Built with Laravel and Livewire for dynamic interfaces.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 💰 competitive pricing, 🛡️ safety protocols, 📝 fast booking, 24/7 expert support, 📊 admin dashboard.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Livewire</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Alpine.js</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">PostgreSQL</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/abida-treks</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live app</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600"><i class="fas fa-arrow-up"></i> back</a>
        </div>

        <!-- Project 3 -->
        <div id="project3" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-hiking text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Real Nepal · travel experiences</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Experience the real Nepal with Abida Pvt Ltd. Founded by experienced tour professionals, this platform delivers unique travel experiences in the Himalayas with focus on safety and self-discovery.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 🏞️ tailor-made itineraries, 🧘 self-discovery focus, ⛰️ Himalayan expeditions, 👥 expert guides.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Vue.js</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">REST API</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">MySQL</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/real-nepal</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live demo</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- Project 4 -->
        <div id="project4" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-shopping-bag text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Labubu Shop · e-commerce</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Labubu is a unique toy brand offering a wide range of high-quality toys and games. This e-commerce platform features Labubu figures, plush toys, blind boxes, accessories, and limited-edition products.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 🧸 product catalog, 🎁 blind box system, 💳 secure checkout, 📦 inventory management, 📱 mobile optimized.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Filament</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Stripe</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Redis</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">MySQL</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/labubu-shop</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live demo</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- Project 5 -->
        <div id="project5" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-gift text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Labubu Collection · product showcase</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Discover the World of Labubu with featured products, limited-time offers, and contact integration. Includes Labubu cute potato, Labubu the hero, and Labubu cocacola editions.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> ⏰ offer timers, 📧 contact forms, 📞 phone integration, 🖼️ product gallery, 📱 responsive design.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Blade</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">JavaScript</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">MySQL</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/labubu-collection</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live demo</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- Project 6 -->
        <div id="project6" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-blog text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Adventure Blog · travel stories</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Blog platform featuring adventure stories, trekking experiences, and wilderness tales. "Every trail walked is a story written in dust and breath" — a space for those who seek the raw edge of the wild.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> ✍️ rich text editor, 🏷️ categories, 💬 comments, 🔍 search, 📱 responsive, 🌙 dark mode.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Markdown</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">MySQL</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Alpine.js</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/adventure-blog</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- Project 7 -->
        <div id="project7" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-store text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Labubu E-commerce · full solution</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Complete e-commerce solution for Labubu USA, the official destination for exclusive Labubu figures. Includes product management, offers system, and comprehensive contact management with email and phone integration.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 🛍️ full catalog, ⏱️ countdown offers, 📞 contact info, 📧 email integration, 📊 admin panel, 📈 analytics.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Cashier</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Vite</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Alpine.js</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/labubu-usa</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> demo</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- CERTIFIED SECTION (unchanged) -->
        <section id="certified" class="py-14 scroll-mt-20">
            <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full">📜 certified</h2>
            <div class="flex flex-wrap gap-4 mt-10">
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-aws text-2xl text-orange-400"></i> <span class="font-medium">AWS Developer – Associate</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-meta text-2xl text-blue-600"></i> <span class="font-medium">Meta Backend Specialization</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fas fa-database text-2xl text-green-600"></i> <span class="font-medium">MongoDB certified developer</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-google text-2xl text-blue-500"></i> <span class="font-medium">Google UX + frontend</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fas fa-shield-alt text-2xl text-purple-500"></i> <span class="font-medium">Meta Frontend Developer</span></div>
            </div>
        </section>

        <!-- HELP / SERVICES SECTION - UPDATED WITH LARAVEL -->
        <section id="help" class="py-14 scroll-mt-20">
            <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full">🤝 i can help u</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mt-12">
                <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-3xl p-6 text-center hover:bg-white transition"><i class="fas fa-laptop-code text-3xl text-blue-600 mb-3"></i><h4 class="font-bold">Laravel apps</h4><p class="text-xs text-slate-500 mt-1">from CMS to e‑commerce</p></div>
                <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-3xl p-6 text-center hover:bg-white transition"><i class="fas fa-mobile-alt text-3xl text-blue-600 mb-3"></i><h4 class="font-bold">responsive UI</h4><p class="text-xs text-slate-500 mt-1">mobile‑first, tailwind</p></div>
                <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-3xl p-6 text-center hover:bg-white transition"><i class="fas fa-cloud text-3xl text-blue-600 mb-3"></i><h4 class="font-bold">APIs & cloud</h4><p class="text-xs text-slate-500 mt-1">REST, GraphQL, AWS</p></div>
                <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-3xl p-6 text-center hover:bg-white transition"><i class="fas fa-database text-3xl text-blue-600 mb-3"></i><h4 class="font-bold">database design</h4><p class="text-xs text-slate-500 mt-1">SQL / NoSQL, optimize</p></div>
            </div>
            <div class="mt-10 bg-blue-50 p-5 rounded-2xl border border-blue-200 flex flex-wrap items-center justify-between">
                <span class="font-medium flex items-center gap-2"><i class="fas fa-headset text-blue-600"></i> need a Laravel developer? — let's talk</span>
                <span class="flex items-center gap-4 text-sm"><i class="fas fa-phone text-blue-600"></i> 9827371142 <span class="w-px h-4 bg-slate-300"></span> <i class="fas fa-envelope text-blue-600"></i> aryanpaudel44@gmail.com</span>
            </div>
        </section>

        <!-- CONTACT SECTION - UPDATED WITH LARAVEL -->
        <section id="contact" class="py-14 scroll-mt-20">
            <div class="bg-white rounded-4xl<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aryan Paudel · fullstack dev</title>
    <!-- Tailwind + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap');
        .gradient-text {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .project-card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 30px -12px rgba(37,99,235,0.2); }
        /* smooth scroll */
        html { scroll-behavior: smooth; }
        /* project page card */
        .project-page-card {
            background: white;
            border-radius: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15);
            border: 1px solid #f0f3f8;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <x-navbar/>

    <!-- NAVIGATION (same across pages) -->


    <main class="max-w-6xl mx-auto px-6 md:px-8">
        x-s

        <!-- HERO with photo (as before) -->
        <section class="py-12 md:py-16 flex flex-col md:flex-row justify-between items-center gap-10" id="top">
            <div class="flex-1">
                <div class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full pr-5 pl-2 py-1 shadow-sm mb-6">
                    <span class="bg-blue-600 text-white p-1 rounded-full text-xs"><i class="fas fa-code"></i></span>
                    <span class="text-sm font-medium">fullstack · 6+ projects · Laravel</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                    <span class="gradient-text">Aryan Paudel</span><br>
                    builds digital & scalable solutions
                </h1>
                <p class="text-lg text-slate-600 mt-5 max-w-xl">
                    Full‑stack developer with a passion for clean UX and robust APIs. 6+ real-world projects, certified, and ready to help your next idea.
                </p>
                <!-- contact pills -->
                <div class="flex flex-wrap gap-4 mt-7">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm"><i class="fas fa-phone-alt text-blue-600"></i><span>9827371142</span></div>
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm"><i class="fas fa-envelope text-blue-600"></i><span>aryanpaudel44@gmail.com</span></div>
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm"><i class="fab fa-whatsapp text-green-600"></i><span>9827371142</span></div>
                </div>
                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="#projects" class="bg-slate-800 hover:bg-blue-700 text-white px-7 py-3.5 rounded-full font-medium transition inline-flex items-center gap-2 shadow-md"><i class="fas fa-arrow-down"></i> See work</a>
                    <a href="#contact" class="border border-slate-300 hover:border-blue-500 hover:text-blue-600 bg-white px-7 py-3.5 rounded-full font-medium transition"><i class="fas fa-comment mr-2"></i>Contact</a>
                </div>
            </div>
            <!-- photo (placeholder) -->
            <div class="flex-1 flex flex-col items-center gap-4">
                <img src="https://ui-avatars.com/api/?name=Aryan+Paudel&size=180&background=2563eb&color=fff&rounded=true" alt="Aryan" class="w-44 h-44 rounded-full border-4 border-white shadow-xl object-cover">
                <div class="bg-white rounded-3xl shadow-2xl p-6 border border-slate-100 w-64 text-center">
                    <i class="fas fa-circle-check text-4xl text-green-500 mb-3"></i>
                    <p class="font-semibold">ready to collaborate</p>
                    <p class="text-xs text-slate-400 mt-2">&lt; fullstack developer /&gt;</p>
                </div>
            </div>
        </section>

        <!-- ========== PROJECTS SECTION ========== -->
        <section id="projects" class="py-14 scroll-mt-20">
            <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full">⚡ 7 full-stack projects</h2>

            <!-- grid of clickable project cards (each opens a details card below) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 mt-12">
                <!-- project cards with anchor links to project detail sections -->
                <a href="#project1" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-mountain text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Abida Trekking</h3>
                    <p class="text-slate-600 text-sm mt-1">Premier trekking and adventure travel company website with booking system.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">PHP</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MySQL</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project2" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-flag text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Abida Treks Nepal</h3>
                    <p class="text-slate-600 text-sm mt-1">Travel platform with competitive pricing, safety features, and easy booking.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Livewire</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Alpine.js</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project3" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-hiking text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Real Nepal</h3>
                    <p class="text-slate-600 text-sm mt-1">Tailor-made travel itineraries with personalized service and adventure packages.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Vue.js</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MySQL</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project4" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-shopping-bag text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Labubu Shop</h3>
                    <p class="text-slate-600 text-sm mt-1">E-commerce platform for Labubu figures, plush toys, blind boxes and limited-edition products.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Filament</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Stripe</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project5" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-gift text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Labubu Collection</h3>
                    <p class="text-slate-600 text-sm mt-1">Product showcase with featured items, offers system, and contact integration.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Blade</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">JavaScript</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <a href="#project6" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800">
                    <i class="fas fa-blog text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Adventure Blog</h3>
                    <p class="text-slate-600 text-sm mt-1">Blog platform with articles about trekking, travel stories, and wilderness experiences.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Markdown</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MySQL</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
                <!-- 7th project card -->
                <a href="#project7" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition no-underline text-slate-800 md:col-span-2 lg:col-span-1">
                    <i class="fas fa-store text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Labubu E-commerce</h3>
                    <p class="text-slate-600 text-sm mt-1">Complete shopping solution with featured products, offers timer, and contact management.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Cashier</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Alpine.js</span></div>
                    <span class="inline-block mt-4 text-blue-600 text-sm font-medium">view details →</span>
                </a>
            </div>
        </section>

        <!-- ========== PROJECT DETAIL PAGES (embedded via anchor) ========== -->
        <!-- each project has its own card with full description, tech, features, links -->

        <!-- Project 1 detail -->
        <div id="project1" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-mountain text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Abida Trekking · adventure travel</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700 text-lg">Abida is a premier trekking and adventure travel company website dedicated to providing unforgettable outdoor experiences. Built with Laravel, it features tour packages, expert guides, and booking functionality.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 🏔️ trek packages, 👨‍🏫 guide profiles, 📅 booking system, 📱 responsive design, 📸 gallery.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">Laravel 10</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">PHP 8.2</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">MySQL</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">Blade</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">Tailwind</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm font-medium">Livewire</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5 border">
                    <h4 class="font-bold text-lg mb-2">🔗 links</h4>
                    <a href="#" class="flex items-center gap-2 text-blue-600 mb-2"><i class="fab fa-github"></i> github.com/aryan/abida</a>
                    <a href="#" class="flex items-center gap-2 text-blue-600 mb-4"><i class="fas fa-link"></i> live demo → abida.com</a>
                    <p class="text-sm text-slate-500 mt-3"><i class="far fa-clock"></i> completed 2025 · 3 months dev</p>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600"><i class="fas fa-arrow-up"></i> back to projects</a>
        </div>

        <!-- Project 2 detail -->
        <div id="project2" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-flag text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Abida Treks Nepal · travel platform</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Travel platform with competitive pricing, safety features including first aid kits and oxygen meters, and easy booking registration. Built with Laravel and Livewire for dynamic interfaces.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 💰 competitive pricing, 🛡️ safety protocols, 📝 fast booking, 24/7 expert support, 📊 admin dashboard.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Livewire</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Alpine.js</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">PostgreSQL</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/abida-treks</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live app</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600"><i class="fas fa-arrow-up"></i> back</a>
        </div>

        <!-- Project 3 -->
        <div id="project3" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-hiking text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Real Nepal · travel experiences</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Experience the real Nepal with Abida Pvt Ltd. Founded by experienced tour professionals, this platform delivers unique travel experiences in the Himalayas with focus on safety and self-discovery.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 🏞️ tailor-made itineraries, 🧘 self-discovery focus, ⛰️ Himalayan expeditions, 👥 expert guides.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Vue.js</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">REST API</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">MySQL</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/real-nepal</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live demo</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- Project 4 -->
        <div id="project4" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-shopping-bag text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Labubu Shop · e-commerce</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Labubu is a unique toy brand offering a wide range of high-quality toys and games. This e-commerce platform features Labubu figures, plush toys, blind boxes, accessories, and limited-edition products.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 🧸 product catalog, 🎁 blind box system, 💳 secure checkout, 📦 inventory management, 📱 mobile optimized.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Filament</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Stripe</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Redis</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">MySQL</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/labubu-shop</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live demo</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- Project 5 -->
        <div id="project5" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-gift text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Labubu Collection · product showcase</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Discover the World of Labubu with featured products, limited-time offers, and contact integration. Includes Labubu cute potato, Labubu the hero, and Labubu cocacola editions.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> ⏰ offer timers, 📧 contact forms, 📞 phone integration, 🖼️ product gallery, 📱 responsive design.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Blade</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">JavaScript</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">MySQL</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/labubu-collection</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live demo</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- Project 6 -->
        <div id="project6" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-blog text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Adventure Blog · travel stories</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Blog platform featuring adventure stories, trekking experiences, and wilderness tales. "Every trail walked is a story written in dust and breath" — a space for those who seek the raw edge of the wild.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> ✍️ rich text editor, 🏷️ categories, 💬 comments, 🔍 search, 📱 responsive, 🌙 dark mode.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Markdown</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">MySQL</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Alpine.js</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/adventure-blog</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> live</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- Project 7 -->
        <div id="project7" class="scroll-mt-24 project-page-card p-8 my-8">
            <div class="flex items-center gap-4 mb-4">
                <i class="fas fa-store text-4xl text-blue-600"></i>
                <h3 class="text-3xl font-bold">Labubu E-commerce · full solution</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <p class="text-slate-700">Complete e-commerce solution for Labubu USA, the official destination for exclusive Labubu figures. Includes product management, offers system, and comprehensive contact management with email and phone integration.</p>
                    <div class="mt-5"><span class="font-semibold">Features:</span> 🛍️ full catalog, ⏱️ countdown offers, 📞 contact info, 📧 email integration, 📊 admin panel, 📈 analytics.</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Laravel</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Cashier</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Vite</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Alpine.js</span>
                        <span class="bg-blue-100 text-blue-800 px-4 py-1.5 rounded-full text-sm">Tailwind</span>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-2xl p-5">
                    <h4 class="font-bold mb-2">🔗 links</h4>
                    <a href="#" class="flex gap-2 text-blue-600"><i class="fab fa-github"></i> github/labubu-usa</a>
                    <a href="#" class="flex gap-2 text-blue-600 mt-2"><i class="fas fa-link"></i> demo</a>
                </div>
            </div>
            <a href="#projects" class="inline-block mt-6 text-blue-600">← back</a>
        </div>

        <!-- CERTIFIED SECTION (unchanged) -->
        <section id="certified" class="py-14 scroll-mt-20">
            <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full">📜 certified</h2>
            <div class="flex flex-wrap gap-4 mt-10">
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-aws text-2xl text-orange-400"></i> <span class="font-medium">AWS Developer – Associate</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-meta text-2xl text-blue-600"></i> <span class="font-medium">Meta Backend Specialization</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fas fa-database text-2xl text-green-600"></i> <span class="font-medium">MongoDB certified developer</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-google text-2xl text-blue-500"></i> <span class="font-medium">Google UX + frontend</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fas fa-shield-alt text-2xl text-purple-500"></i> <span class="font-medium">Meta Frontend Developer</span></div>
            </div>
        </section>

        <!-- HELP / SERVICES SECTION - UPDATED WITH LARAVEL -->
        <section id="help" class="py-14 scroll-mt-20">
            <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full">🤝 i can help u</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mt-12">
                <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-3xl p-6 text-center hover:bg-white transition"><i class="fas fa-laptop-code text-3xl text-blue-600 mb-3"></i><h4 class="font-bold">Laravel apps</h4><p class="text-xs text-slate-500 mt-1">from CMS to e‑commerce</p></div>
                <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-3xl p-6 text-center hover:bg-white transition"><i class="fas fa-mobile-alt text-3xl text-blue-600 mb-3"></i><h4 class="font-bold">responsive UI</h4><p class="text-xs text-slate-500 mt-1">mobile‑first, tailwind</p></div>
                <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-3xl p-6 text-center hover:bg-white transition"><i class="fas fa-cloud text-3xl text-blue-600 mb-3"></i><h4 class="font-bold">APIs & cloud</h4><p class="text-xs text-slate-500 mt-1">REST, GraphQL, AWS</p></div>
                <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-3xl p-6 text-center hover:bg-white transition"><i class="fas fa-database text-3xl text-blue-600 mb-3"></i><h4 class="font-bold">database design</h4><p class="text-xs text-slate-500 mt-1">SQL / NoSQL, optimize</p></div>
            </div>
            <div class="mt-10 bg-blue-50 p-5 rounded-2xl border border-blue-200 flex flex-wrap items-center justify-between">
                <span class="font-medium flex items-center gap-2"><i class="fas fa-headset text-blue-600"></i> need a Laravel developer? — let's talk</span>
                <span class="flex items-center gap-4 text-sm"><i class="fas fa-phone text-blue-600"></i> 9827371142 <span class="w-px h-4 bg-slate-300"></span> <i class="fas fa-envelope text-blue-600"></i> aryanpaudel44@gmail.com</span>
            </div>
        </section>

        <!-- CONTACT SECTION - UPDATED WITH LARAVEL -->
        <section id="contact" class="py-14 scroll-mt-20">
            <div class="bg-white rounded-4xl
