<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aryan Paudel · fullstack portfolio</title>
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
        .project-card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 30px -12px rgba(37,99,235,0.2); }
        .skill-tag {
            transition: all 0.2s;
            background: white;
            border: 1px solid #e2e8f0;
            color: #1e293b;
        }
        .skill-tag:hover {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
            transform: translateY(-2px);
        }
        .skill-category {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border: 1px solid #eef2f6;
        }
    </style>
</head>
<body class="text-slate-800 antialiased">
    <x-navbar/>

    <!-- NAVIGATION -->


    <main class="max-w-6xl mx-auto px-6 md:px-8">


        <!-- HERO SECTION (same) -->
        <section class="py-12 md:py-16 flex flex-col md:flex-row justify-between items-center gap-10" id="top">
            <div class="flex-1">
                <div class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full pr-5 pl-2 py-1 shadow-sm mb-6">
                    <span class="bg-blue-600 text-white p-1 rounded-full text-xs"><i class="fas fa-code"></i></span>
                    <span class="text-sm font-medium">fullstack · 7+ projects · Laravel</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                    <span class="gradient-text">Aryan Paudel</span><br>
                    builds digital & scalable solutions
                </h1>
                <p class="text-lg text-slate-600 mt-5 max-w-xl">
                    Full‑stack developer with expertise in Laravel, clean UX and robust APIs. 7+ real-world projects, certified, and ready to help your next idea.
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
            <!-- photo -->
            <div class="flex-1 flex flex-col items-center gap-4">
                <img src="https://ui-avatars.com/api/?name=Aryan+Paudel&size=180&background=2563eb&color=fff&rounded=true" alt="Aryan" class="w-44 h-44 rounded-full border-4 border-white shadow-xl object-cover">
                <div class="bg-white rounded-3xl shadow-2xl p-6 border border-slate-100 w-64 text-center">
                    <i class="fas fa-circle-check text-4xl text-green-500 mb-3"></i>
                    <p class="font-semibold">ready to collaborate</p>
                    <p class="text-xs text-slate-400 mt-2">&lt; fullstack developer · Laravel /&gt;</p>
                </div>
            </div>
        </section>

        <!-- ========== UPDATED SKILLS SECTION WITH LARAVEL ========== -->
        <section id="skills" class="py-14 scroll-mt-20">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full">⚙️ technical skills</h2>
                <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-semibold">Laravel · 30+ technologies</span>
            </div>

            <!-- Skill categories grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">

                <!-- Backend / PHP (now first and highlighted) -->
                <div class="skill-category rounded-3xl p-6 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-red-100 rounded-2xl flex items-center justify-center"><i class="fab fa-laravel text-2xl text-red-600"></i></div>
                        <h3 class="text-xl font-bold">backend · PHP</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-laravel text-red-600 mr-1"></i> Laravel 10/11</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-code mr-1"></i> PHP 8.2+</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-bolt mr-1"></i> Livewire</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-database mr-1"></i> Eloquent</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-blade mr-1"></i> Blade</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-lock mr-1"></i> Laravel Sanctum</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-tasks mr-1"></i> Laravel Cashier</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-envelope mr-1"></i> Laravel Mail</span>
                    </div>
                    <!-- proficiency level -->
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-xs text-slate-500">proficiency</span>
                        <div class="flex gap-1">
                            <div class="w-6 h-2 bg-red-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-red-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-red-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-red-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-red-600 rounded-full"></div>
                        </div>
                        <span class="text-xs font-semibold text-red-600">expert</span>
                    </div>
                </div>

                <!-- Frontend -->
                <div class="skill-category rounded-3xl p-6 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fab fa-react text-2xl text-blue-600"></i></div>
                        <h3 class="text-xl font-bold">frontend</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-react text-blue-500 mr-1"></i> React 18+</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-vuejs text-green-600 mr-1"></i> Vue 3</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-js text-yellow-500 mr-1"></i> TypeScript</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-nextjs mr-1"></i> Next.js 14</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-code mr-1"></i> Tailwind</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-alpinejs mr-1"></i> Alpine.js</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-paint-brush mr-1"></i> Framer Motion</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-mobile-alt mr-1"></i> responsive</span>
                    </div>
                    <!-- proficiency level -->
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-xs text-slate-500">proficiency</span>
                        <div class="flex gap-1">
                            <div class="w-6 h-2 bg-blue-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-blue-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-blue-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-blue-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-slate-200 rounded-full"></div>
                        </div>
                        <span class="text-xs font-semibold text-blue-600">advanced</span>
                    </div>
                </div>

                <!-- Other Backend (Node.js ecosystem) -->
                <div class="skill-category rounded-3xl p-6 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-green-100 rounded-2xl flex items-center justify-center"><i class="fas fa-server text-2xl text-green-600"></i></div>
                        <h3 class="text-xl font-bold">backend · JS</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-node text-green-700 mr-1"></i> Node.js</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-code-branch mr-1"></i> Express</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-database mr-1"></i> NestJS</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-python text-blue-500 mr-1"></i> FastAPI</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-graphql text-pink-600 mr-1"></i> GraphQL</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-plug mr-1"></i> RESTful</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-microchip mr-1"></i> WebSockets</span>
                    </div>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-xs text-slate-500">proficiency</span>
                        <div class="flex gap-1">
                            <div class="w-6 h-2 bg-green-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-green-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-green-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-green-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-green-300 rounded-full"></div>
                        </div>
                        <span class="text-xs font-semibold text-green-600">advanced</span>
                    </div>
                </div>

                <!-- Database & Cloud -->
                <div class="skill-category rounded-3xl p-6 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-purple-100 rounded-2xl flex items-center justify-center"><i class="fas fa-cloud text-2xl text-purple-600"></i></div>
                        <h3 class="text-xl font-bold">database & cloud</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-database mr-1"></i> MySQL</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-database mr-1"></i> PostgreSQL</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-leaf mr-1"></i> MongoDB</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-fire mr-1"></i> Firebase</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-database mr-1"></i> Prisma</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-database mr-1"></i> TypeORM</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-aws text-orange-500 mr-1"></i> AWS</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-cloud mr-1"></i> Vercel</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-cloud-upload-alt mr-1"></i> Redis</span>
                    </div>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-xs text-slate-500">proficiency</span>
                        <div class="flex gap-1">
                            <div class="w-6 h-2 bg-purple-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-purple-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-purple-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-purple-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-purple-300 rounded-full"></div>
                        </div>
                        <span class="text-xs font-semibold text-purple-600">intermediate+</span>
                    </div>
                </div>

                <!-- DevOps & Tools -->
                <div class="skill-category rounded-3xl p-6 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-amber-100 rounded-2xl flex items-center justify-center"><i class="fas fa-tools text-2xl text-amber-600"></i></div>
                        <h3 class="text-xl font-bold">devops & tools</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-docker text-blue-500 mr-1"></i> Docker</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fab fa-git-alt mr-1"></i> Git/GitHub</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-code-branch mr-1"></i> CI/CD</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-terminal mr-1"></i> Linux</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-cloud mr-1"></i> Forge/Vapor</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-chart-line mr-1"></i> monitoring</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-vial mr-1"></i> PHPUnit</span>
                    </div>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-xs text-slate-500">proficiency</span>
                        <div class="flex gap-1">
                            <div class="w-6 h-2 bg-amber-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-amber-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-amber-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-amber-300 rounded-full"></div>
                            <div class="w-6 h-2 bg-slate-200 rounded-full"></div>
                        </div>
                        <span class="text-xs font-semibold text-amber-600">intermediate</span>
                    </div>
                </div>

                <!-- Laravel Ecosystem (Special) -->
                <div class="skill-category rounded-3xl p-6 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-orange-100 rounded-2xl flex items-center justify-center"><i class="fab fa-laravel text-2xl text-orange-600"></i></div>
                        <h3 class="text-xl font-bold">laravel ecosystem</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-puzzle-piece mr-1"></i> Laravel Nova</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-columns mr-1"></i> Filament</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-clock mr-1"></i> Laravel Horizon</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-tasks mr-1"></i> Laravel Scout</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-bolt mr-1"></i> Laravel Octane</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-envelope mr-1"></i> Laravel Notifications</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-credit-card mr-1"></i> Laravel Cashier</span>
                    </div>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-xs text-slate-500">proficiency</span>
                        <div class="flex gap-1">
                            <div class="w-6 h-2 bg-orange-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-orange-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-orange-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-orange-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-orange-300 rounded-full"></div>
                        </div>
                        <span class="text-xs font-semibold text-orange-600">advanced</span>
                    </div>
                </div>

                <!-- Soft Skills -->
                <div class="skill-category rounded-3xl p-6 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-teal-100 rounded-2xl flex items-center justify-center"><i class="fas fa-users text-2xl text-teal-600"></i></div>
                        <h3 class="text-xl font-bold">professional</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-comments mr-1"></i> communication</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-clock mr-1"></i> agile/scrum</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-lightbulb mr-1"></i> problem solving</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-users-cog mr-1"></i> team leadership</span>
                        <span class="skill-tag px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-project-diagram mr-1"></i> project planning</span>
                    </div>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-xs text-slate-500">proficiency</span>
                        <div class="flex gap-1">
                            <div class="w-6 h-2 bg-teal-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-teal-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-teal-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-teal-600 rounded-full"></div>
                            <div class="w-6 h-2 bg-teal-400 rounded-full"></div>
                        </div>
                        <span class="text-xs font-semibold text-teal-600">expert</span>
                    </div>
                </div>
            </div>

            <!-- skill stats / extra -->
            <div class="mt-10 grid grid-cols-2 md:grid-cols-5 gap-4 text-center">
                <div class="bg-white p-4 rounded-2xl border"><span class="block text-2xl font-bold text-red-600">5+</span> <span class="text-sm text-slate-600">Laravel projects</span></div>
                <div class="bg-white p-4 rounded-2xl border"><span class="block text-2xl font-bold text-blue-600">7+</span> <span class="text-sm text-slate-600">years coding</span></div>
                <div class="bg-white p-4 rounded-2xl border"><span class="block text-2xl font-bold text-blue-600">30+</span> <span class="text-sm text-slate-600">technologies</span></div>
                <div class="bg-white p-4 rounded-2xl border"><span class="block text-2xl font-bold text-blue-600">15+</span> <span class="text-sm text-slate-600">repos</span></div>
                <div class="bg-white p-4 rounded-2xl border"><span class="block text-2xl font-bold text-blue-600">5</span> <span class="text-sm text-slate-600">certifications</span></div>
            </div>
        </section>

        <!-- PROJECTS SECTION (quick cards - updated with Laravel projects) -->
        <section id="projects" class="py-14 scroll-mt-20">
            <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full mb-10">⚡ 7 fullstack projects</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                <!-- sample project card - Laravel focused -->
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition">
                    <i class="fas fa-mountain text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Abida Trekking</h3>
                    <p class="text-slate-600 text-sm mt-1">Laravel, MySQL, Livewire – adventure travel platform</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Livewire</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MySQL</span></div>
                </div>
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition">
                    <i class="fas fa-shopping-bag text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Labubu Shop</h3>
                    <p class="text-slate-600 text-sm mt-1">Laravel, Filament, Stripe – e-commerce platform</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Filament</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Stripe</span></div>
                </div>
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md project-card-hover transition">
                    <i class="fas fa-hiking text-3xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-bold">Real Nepal</h3>
                    <p class="text-slate-600 text-sm mt-1">Laravel, Vue, MySQL – travel itineraries</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Laravel</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Vue</span><span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MySQL</span></div>
                </div>
            </div>
            <div class="text-center mt-8">
                <a href="#" class="text-blue-600 font-medium hover:underline">view all 7 projects →</a>
            </div>
        </section>

        <!-- CERTIFIED SECTION -->
        <section id="certified" class="py-14 scroll-mt-20">
            <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full">📜 certifications</h2>
            <div class="flex flex-wrap gap-4 mt-10">
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-laravel text-2xl text-red-500"></i> <span class="font-medium">Laravel Certified Developer</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-aws text-2xl text-orange-400"></i> <span class="font-medium">AWS Developer – Associate</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-meta text-2xl text-blue-600"></i> <span class="font-medium">Meta Backend Specialization</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fas fa-database text-2xl text-green-600"></i> <span class="font-medium">MySQL certified dev</span></div>
                <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3"><i class="fab fa-google text-2xl text-blue-500"></i> <span class="font-medium">Google UX + frontend</span></div>
            </div>
        </section>

        <!-- CONTACT SECTION - UPDATED -->
        <section id="contact" class="py-14 scroll-mt-20">
            <div class="bg-white rounded-4xl p-8 md:p-10 shadow-xl border border-slate-100">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div>
                        <h3 class="text-2xl font-bold gradient-text">Aryan Paudel</h3>
                        <p class="text-slate-500 mt-2 max-w-md">Fullstack developer · Laravel · 7 projects · 5 certifications · ready to build.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-5 sm:items-center">
                        <a href="tel:9827371142" class="flex items-center gap-2 bg-slate-100 px-6 py-3 rounded-full hover:bg-blue-100 transition"><i class="fas fa-phone-alt text-blue-600"></i> 9827371142</a>
                        <a href="mailto:aryanpaudel44@gmail.com" class="flex items-center gap-2 bg-slate-100 px-6 py-3 rounded-full hover:bg-blue-100 transition"><i class="fas fa-envelope text-blue-600"></i> aryanpaudel44@gmail.com</a>
                    </div>
                </div>
                <hr class="my-8 border-slate-200">
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <div class="flex gap-6 text-2xl text-slate-500">
                        <a href="#" class="hover:text-blue-600"><i class="fab fa-github"></i></a>
                        <a href="#" class="hover:text-blue-600"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="hover:text-blue-600"><i class="fab fa-x-twitter"></i></a>
                    </div>
                    <p class="text-sm text-slate-400">© 2026 Aryan Paudel — built with Laravel & Tailwind</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="text-center text-slate-400 text-sm py-6 border-t border-slate-200 max-w-6xl mx-auto">
        <span>📞 9827371142  |  ✉️ aryanpaudel44@gmail.com  |  ⚡ Laravel expert available for freelance</span>
    </footer>
</body>
</html>
