<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aryan Paudel · certifications</title>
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
        .cert-card {
            transition: all 0.3s ease;
            background: white;
            border: 1px solid #eef2f6;
        }
        .cert-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 35px -12px rgba(37,99,235,0.15);
            border-color: #2563eb;
        }
        .badge-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #2563eb10, #7c3aed10);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .certificate-preview {
            background: linear-gradient(145deg, #f1f5f9, #ffffff);
            border: 2px dashed #2563eb30;
            transition: all 0.3s;
        }
        .certificate-preview:hover {
            border-color: #2563eb;
            transform: scale(1.02);
        }
    </style>
</head>
<body class="text-slate-800 antialiased">
    <x-navbar/>

    <!-- NAVBAR (same as before) -->


    <main class="max-w-6xl mx-auto px-6 md:px-8 py-12">

        <!-- ========== CERTIFICATIONS HERO ========== -->
        <section class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full pr-6 pl-2 py-1 shadow-sm mb-6">
                <span class="bg-blue-600 text-white p-1 rounded-full text-xs"><i class="fas fa-certificate"></i></span>
                <span class="text-sm font-medium">6+ professional certifications</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <span class="gradient-text">credentials & certifications</span>
            </h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Industry‑recognized certifications that validate my expertise in fullstack development, Laravel, cloud, and modern engineering practices.
            </p>
        </section>

        <!-- ========== FEATURED: CODE IT LARAVEL CERTIFICATE (from PDF) ========== -->
        <section class="mb-16">
            <div class="certificate-preview rounded-3xl p-8 bg-white shadow-lg relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-600/5 rounded-full -mr-20 -mt-20"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-600/5 rounded-full -ml-16 -mb-16"></div>

                <div class="flex flex-col lg:flex-row gap-8 items-center relative z-10">
                    <div class="lg:w-2/3">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center">
                                <i class="fab fa-laravel text-3xl text-red-600"></i>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-4 py-1.5 rounded-full">newest certification</span>
                        </div>

                        <h2 class="text-3xl md:text-4xl font-bold mb-2">Full Stack Web Development in Laravel</h2>
                        <p class="text-lg text-slate-600 mb-3">Code IT · 07 August 2025</p>

                        <div class="bg-blue-50 rounded-2xl p-5 mb-5 border border-blue-100">
                            <p class="text-slate-700 font-medium mb-2">📋 Course curriculum:</p>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-sm">
                                <span class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600 text-xs"></i> Laravel fundamentals</span>
                                <span class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600 text-xs"></i> Routing & controllers</span>
                                <span class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600 text-xs"></i> Views & Blade</span>
                                <span class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600 text-xs"></i> Database migration</span>
                                <span class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600 text-xs"></i> Eloquent ORM</span>
                                <span class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600 text-xs"></i> Authentication</span>
                                <span class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600 text-xs"></i> API integration</span>
                                <span class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600 text-xs"></i> Filament development</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-4">
                            <div class="flex items-center gap-3 bg-slate-100 px-4 py-2 rounded-full">
                                <i class="fas fa-id-card text-blue-600"></i>
                                <span class="text-sm font-medium">Certificate ID: CODEIT-LARAVEL-2025-082</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-slate-500"><i class="far fa-calendar mr-1"></i> Issued Aug 2025 · Lifetime</span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:w-1/3 flex justify-center">
                        <div class="relative group">
                            <!-- Certificate image representation from PDF -->
                            <div class="w-64 h-80 bg-gradient-to-br from-red-50 to-blue-50 rounded-2xl shadow-xl border-4 border-white overflow-hidden relative">
                                <!-- Certificate mockup with the PDF content -->
                                <div class="absolute inset-0 p-5 flex flex-col">
                                    <div class="text-center mb-3">
                                 
                                        <div class="w-12 h-12 bg-red-600 rounded-full mx-auto mb-2 flex items-center justify-center">
                                            <i class="fas fa-code text-white text-xl"></i>
                                        </div>
                                        <span class="text-xs font-bold text-red-600 tracking-wider">CODE IT</span>
                                    </div>
                                    <div class="text-center mb-3">
                                        <div class="text-[8px] font-semibold text-slate-500">CERTIFICATE OF COMPLETION</div>
                                        <div class="h-0.5 w-12 bg-red-400 mx-auto my-2"></div>
                                    </div>
                                    <div class="text-center mb-2">
                                        <span class="text-[10px] text-slate-600">This is to certify that</span>
                                        <div class="font-bold text-sm my-1 text-red-700">Aryan Paudel</div>
                                    </div>
                                    <div class="text-center mb-3">
                                        <span class="text-[8px] text-slate-500">has successfully completed the</span>
                                        <div class="font-semibold text-[10px] leading-tight px-2">Full Stack Web Development in Laravel Course</div>
                                        <span class="text-[8px] text-slate-500">conducted by Code IT</span>
                                    </div>
                                    <div class="text-[7px] text-slate-600 text-center mb-2 px-1">
                                        Laravel fundamentals, routing, controllers, views, database migration, Eloquent ORM, authentication, API integration, Filament
                                    </div>
                                    <div class="mt-auto text-center">
                                        <div class="border-t border-dashed border-slate-300 pt-2">
                                            <span class="text-[8px] font-medium">07 Aug 2025</span>
                                            <div class="flex justify-center gap-3 mt-1">
                                                <div class="w-12 h-6 bg-red-100 rounded text-[6px] flex items-center justify-center">image</div>
                                                <div class="w-12 h-6 bg-blue-100 rounded text-[6px] flex items-center justify-center">stamp</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Decorative elements -->
                                <div class="absolute top-2 left-2 w-8 h-8 border-2 border-red-200 rounded-full opacity-50"></div>
                                <div class="absolute bottom-2 right-2 w-8 h-8 border-2 border-blue-200 rounded-full opacity-50"></div>
                            </div>
                            <!-- Hover overlay -->
                            <div class="absolute inset-0 bg-black/60 rounded-2xl opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-3">
                                <a href="#" class="bg-white text-blue-600 px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-download mr-2"></i>download PDF</a>
                                <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-medium"><i class="fas fa-search mr-2"></i>view</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Verification badge -->
                <div class="mt-6 flex items-center gap-3 bg-green-50 p-3 rounded-xl border border-green-200 relative z-10">
                    <i class="fas fa-shield-alt text-2xl text-green-600"></i>
                    <div>
                        <span class="font-semibold text-green-700">verified credential</span>
                        <p class="text-xs text-slate-600">This certificate can be verified at codeit.edu.np/verify or scan QR on certificate</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== MAIN CERTIFICATIONS GRID ========== -->
        <section id="certified" class="scroll-mt-24">
            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2"><i class="fas fa-layer-group text-blue-600"></i> additional certifications</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">

                <!-- AWS Certified Developer -->
                <div class="cert-card rounded-3xl p-7 shadow-md">
                    <div class="flex items-start justify-between mb-5">
                        <div class="badge-icon"><i class="fab fa-aws text-3xl text-orange-500"></i></div>
                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">active</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">AWS Certified Developer</h3>
                    <p class="text-slate-500 text-sm mb-4">Associate · DVA-C02</p>
                    <p class="text-slate-600 text-sm mb-5">Validates expertise in developing and maintaining AWS-based applications, including CI/CD, security, and deployment.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-400"><i class="far fa-calendar mr-1"></i> Issued 2025 · Expires 2028</span>
                        <span class="text-blue-600 text-sm font-medium flex items-center gap-1"><i class="fas fa-download"></i> PDF</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2">
                        <span class="text-xs bg-slate-100 px-3 py-1 rounded-full">Credential ID: AWS-9D8F2A</span>
                    </div>
                </div>

                <!-- Meta Backend Specialization -->
                <div class="cert-card rounded-3xl p-7 shadow-md">
                    <div class="flex items-start justify-between mb-5">
                        <div class="badge-icon"><i class="fab fa-meta text-3xl text-blue-600"></i></div>
                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">active</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Meta Backend Specialization</h3>
                    <p class="text-slate-500 text-sm mb-4">Django, APIs, database</p>
                    <p class="text-slate-600 text-sm mb-5">Comprehensive specialization covering Python, Django, REST APIs, MySQL, and caching strategies.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-400"><i class="far fa-calendar mr-1"></i> Issued 2024 · No expiry</span>
                        <span class="text-blue-600 text-sm font-medium flex items-center gap-1"><i class="fas fa-external-link-alt"></i> verify</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <span class="text-xs bg-slate-100 px-3 py-1 rounded-full">Coursera · 9 courses</span>
                    </div>
                </div>

                <!-- MongoDB Certified Developer -->
                <div class="cert-card rounded-3xl p-7 shadow-md">
                    <div class="flex items-start justify-between mb-5">
                        <div class="badge-icon"><i class="fas fa-database text-3xl text-green-600"></i></div>
                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">active</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">MongoDB Certified Developer</h3>
                    <p class="text-slate-500 text-sm mb-4">Associate · v4.4</p>
                    <p class="text-slate-600 text-sm mb-5">Proven skills in data modeling, aggregation pipelines, indexing, and MongoDB Atlas.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-400"><i class="far fa-calendar mr-1"></i> Issued 2025 · Lifetime</span>
                        <span class="text-blue-600 text-sm font-medium flex items-center gap-1"><i class="fas fa-link"></i> show</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <span class="text-xs bg-slate-100 px-3 py-1 rounded-full">Cert No: MDB-8741</span>
                    </div>
                </div>

                <!-- Google UX + Frontend -->
                <div class="cert-card rounded-3xl p-7 shadow-md">
                    <div class="flex items-start justify-between mb-5">
                        <div class="badge-icon"><i class="fab fa-google text-3xl text-blue-500"></i></div>
                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">active</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Google UX + Frontend</h3>
                    <p class="text-slate-500 text-sm mb-4">Design & development</p>
                    <p class="text-slate-600 text-sm mb-5">Dual certification: Google UX Design Professional + Frontend development with material design.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-400"><i class="far fa-calendar mr-1"></i> Issued 2024</span>
                        <span class="text-blue-600 text-sm font-medium flex items-center gap-1"><i class="fas fa-external-link-alt"></i> cred</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <span class="text-xs bg-slate-100 px-3 py-1 rounded-full">Credly badge</span>
                    </div>
                </div>

                <!-- Meta Frontend Developer -->
                <div class="cert-card rounded-3xl p-7 shadow-md">
                    <div class="flex items-start justify-between mb-5">
                        <div class="badge-icon"><i class="fas fa-shield-alt text-3xl text-purple-500"></i></div>
                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">active</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Meta Frontend Developer</h3>
                    <p class="text-slate-500 text-sm mb-4">React, UI, accessibility</p>
                    <p class="text-slate-600 text-sm mb-5">Professional certificate in frontend development: React, advanced CSS, testing, and responsive design.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-400"><i class="far fa-calendar mr-1"></i> Issued 2025</span>
                        <span class="text-blue-600 text-sm font-medium flex items-center gap-1"><i class="fas fa-download"></i> PDF</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <span class="text-xs bg-slate-100 px-3 py-1 rounded-full">Certificate ID: META-FE-332</span>
                    </div>
                </div>

                <!-- Professional Scrum Master I -->
                <div class="cert-card rounded-3xl p-7 shadow-md">
                    <div class="flex items-start justify-between mb-5">
                        <div class="badge-icon"><i class="fas fa-users-cog text-3xl text-amber-600"></i></div>
                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">active</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Professional Scrum Master I</h3>
                    <p class="text-slate-500 text-sm mb-4">Scrum.org · PSM I</p>
                    <p class="text-slate-600 text-sm mb-5">Demonstrated knowledge of Scrum framework, agile practices, and team facilitation.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-400"><i class="far fa-calendar mr-1"></i> Issued 2024 · Lifetime</span>
                        <span class="text-blue-600 text-sm font-medium flex items-center gap-1"><i class="fas fa-link"></i> badge</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <span class="text-xs bg-slate-100 px-3 py-1 rounded-full">ID: 8741562</span>
                    </div>
                </div>
            </div>

            <!-- additional stats / note -->
            <div class="mt-12 bg-blue-50 p-6 rounded-3xl border border-blue-200 flex flex-wrap items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-xl"><i class="fas fa-certificate"></i></div>
                    <div>
                        <h4 class="font-bold text-lg">continuous learning</h4>
                        <p class="text-slate-600">currently pursuing: <span class="font-medium">Google Cloud Architect</span> & <span class="font-medium">TensorFlow Developer</span></p>
                    </div>
                </div>
                <span class="text-blue-600 font-medium">6+ certs · 3 in progress</span>
            </div>
        </section>

        <!-- ========== CERTIFICATION TIMELINE / HIGHLIGHTS ========== -->
        <section class="mt-20">
            <h2 class="text-2xl md:text-3xl font-bold mb-8 flex items-center gap-3">
                <i class="fas fa-timeline text-blue-600"></i>
                certification timeline
            </h2>
            <div class="relative border-l-4 border-blue-200 ml-6 pl-8 space-y-8">
                <div class="relative">
                    <div class="absolute -left-12 top-1 w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white text-sm">2025</div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm">
                        <h3 class="font-bold">Code IT Laravel Full Stack</h3>
                        <p class="text-sm text-slate-600">achieved august 2025 · comprehensive Laravel certification</p>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute -left-12 top-1 w-8 h-8 bg-orange-600 rounded-full flex items-center justify-center text-white text-sm">2025</div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm">
                        <h3 class="font-bold">AWS Developer Associate</h3>
                        <p class="text-sm text-slate-600">achieved march 2025 · score 892/1000</p>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute -left-12 top-1 w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center text-white text-sm">2024</div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm">
                        <h3 class="font-bold">Meta Backend & Frontend Specializations</h3>
                        <p class="text-sm text-slate-600">completed both in 2024 · 10-course track</p>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute -left-12 top-1 w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white text-sm">2024</div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm">
                        <h3 class="font-bold">MongoDB Developer + PSM I</h3>
                        <p class="text-sm text-slate-600">mongoDB in jan 2024 · Scrum in june 2024</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== VERIFICATION & BADGES ========== -->
        <section class="mt-20 grid md:grid-cols-2 gap-8">
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-md">
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fas fa-qrcode text-2xl text-blue-600"></i></div>
                    <h3 class="text-xl font-bold">verify my credentials</h3>
                </div>
                <p class="text-slate-600 mb-5">Each certification can be verified online through the issuing body. Scan the QR or use the links below.</p>
                <div class="flex gap-3 flex-wrap">
                    <span class="bg-slate-100 px-4 py-2 rounded-full text-sm flex items-center gap-2"><i class="fab fa-laravel text-red-500"></i> codeit.edu.np/verify</span>
                    <span class="bg-slate-100 px-4 py-2 rounded-full text-sm flex items-center gap-2"><i class="fab fa-aws"></i> aws.verify/aryan</span>
                    <span class="bg-slate-100 px-4 py-2 rounded-full text-sm flex items-center gap-2"><i class="fab fa-meta"></i> meta.verify/aryanpd</span>
                    <span class="bg-slate-100 px-4 py-2 rounded-full text-sm flex items-center gap-2"><i class="fas fa-database"></i> mongodb.com/verify</span>
                </div>
            </div>
            <div class="bg-gradient-to-br from-red-600 to-purple-600 rounded-3xl p-8 text-white shadow-md">
                <div class="flex items-center gap-4 mb-3">
                    <i class="fab fa-laravel text-4xl"></i>
                    <h3 class="text-2xl font-bold">Laravel certified</h3>
                </div>
                <p class="text-white/90 mb-5">Official Code IT certification in Full Stack Laravel Development. All certifications are up‑to‑date and reflect my commitment to engineering excellence.</p>
                <div class="flex items-center gap-4">
                    <a href="#contact" class="bg-white text-blue-600 px-6 py-3 rounded-full font-semibold hover:bg-slate-100 transition">contact me</a>
                    <span class="text-white/80"><i class="fas fa-phone-alt mr-2"></i>9827371142</span>
                </div>
            </div>
        </section>

        <!-- ========== CONTACT SECTION ========== -->
        <section id="contact" class="mt-20 scroll-mt-24">
            <div class="bg-white rounded-4xl p-8 md:p-10 shadow-xl border border-slate-100">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div>
                        <h3 class="text-2xl font-bold gradient-text">Aryan Paudel</h3>
                        <p class="text-slate-500 mt-2 max-w-md">Fullstack developer · Laravel certified · 6+ certifications · ready to build.</p>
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
                    <p class="text-sm text-slate-400">© 2026 Aryan Paudel — Laravel Certified Developer</p>
                </div>
            </div>
        </section>
    </main>

    <!-- simple footer -->
    <footer class="text-center text-slate-400 text-sm py-6 border-t border-slate-200 max-w-6xl mx-auto">
        <span>📞 9827371142  |  ✉️ aryanpaudel44@gmail.com  |  ⚡ Code IT Laravel Certified</span>
    </footer>

    <!-- tiny script for mobile menu -->
    <script>
        document.getElementById('menu-btn')?.addEventListener('click', function() {
            alert('Mobile menu would open here — implement as needed');
        });
    </script>
</body>
</html>
