<x-layout>
    <!-- Main Homepage Content (place between your <X-Layout> nav and footer) -->
<main class="max-w-6xl mx-auto px-6 md:px-8 py-12">

    <!-- Hero Section -->
    <section class="flex flex-col md:flex-row justify-between items-center gap-10 mb-20">
        <div class="flex-1">
            <div class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full pr-5 pl-2 py-1 shadow-sm mb-6">
                <span class="bg-blue-600 text-white p-1 rounded-full text-xs"><i class="fas fa-code"></i></span>
                <span class="text-sm font-medium">fullstack · 7+ projects</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Aryan Paudel</span><br>
                builds digital & scalable solutions
            </h1>
            <p class="text-lg text-slate-600 mt-5 max-w-xl">
                Full‑stack developer with a passion for clean UX and robust APIs. 7+ real-world projects, certified, and ready to help your next idea.
            </p>
            <div class="flex flex-wrap gap-4 mt-7">
                <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm">
                    <i class="fas fa-phone-alt text-blue-600"></i><span>9827371142</span>
                </div>
                <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm">
                    <i class="fas fa-envelope text-blue-600"></i><span>aryanpaudel44@gmail.com</span>
                </div>
                <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-full px-5 py-2.5 shadow-sm">
                    <i class="fab fa-whatsapp text-green-600"></i><span>9827371142</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-4 mt-8">
                <a href="#projects" class="bg-slate-800 hover:bg-blue-700 text-white px-7 py-3.5 rounded-full font-medium transition inline-flex items-center gap-2 shadow-md">
                    <i class="fas fa-arrow-down"></i> See work
                </a>
                <a href="#contact" class="border border-slate-300 hover:border-blue-500 hover:text-blue-600 bg-white px-7 py-3.5 rounded-full font-medium transition inline-flex items-center gap-2">
                    <i class="fas fa-comment"></i> Contact me
                </a>
            </div>
        </div>
        <div class="flex-1 flex flex-col items-center gap-4">
            <img src="https://ui-avatars.com/api/?name=Aryan+Paudel&size=180&background=2563eb&color=fff&rounded=true" alt="Aryan" class="w-44 h-44 rounded-full border-4 border-white shadow-xl object-cover">
            <div class="bg-white rounded-3xl shadow-2xl p-6 border border-slate-100 w-64 text-center">
                <i class="fas fa-circle-check text-4xl text-green-500 mb-3"></i>
                <p class="font-semibold">ready to collaborate</p>
                <p class="text-xs text-slate-400 mt-2">&lt; fullstack developer /&gt;</p>
            </div>
        </div>
    </section>

    <!-- Projects Section (6+ projects) -->
    <section id="projects" class="scroll-mt-20 mb-20">
        <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full mb-10">⚡ 7 fullstack projects</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            <!-- Project 1 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md hover:shadow-lg transition hover:-translate-y-1">
                <i class="fas fa-cart-shopping text-3xl text-blue-600 mb-4"></i>
                <h3 class="text-xl font-bold">UrbanCart</h3>
                <p class="text-slate-600 text-sm mt-1">Full‑stack e‑commerce with Next.js, Stripe, Sanity CMS, and auth.</p>
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Next.js</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Stripe</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Prisma</span>
                </div>
            </div>
            <!-- Project 2 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md hover:shadow-lg transition hover:-translate-y-1">
                <i class="fas fa-chart-line text-3xl text-blue-600 mb-4"></i>
                <h3 class="text-xl font-bold">Flowboard</h3>
                <p class="text-slate-600 text-sm mt-1">Analytics dashboard — realtime metrics, websocket, Node + React.</p>
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">React</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Express</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Socket.io</span>
                </div>
            </div>
            <!-- Project 3 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md hover:shadow-lg transition hover:-translate-y-1">
                <i class="fas fa-video text-3xl text-blue-600 mb-4"></i>
                <h3 class="text-xl font-bold">MeetSpace</h3>
                <p class="text-slate-600 text-sm mt-1">Video meeting app with chat, screen share (WebRTC).</p>
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">WebRTC</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Vue</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Node</span>
                </div>
            </div>
            <!-- Project 4 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md hover:shadow-lg transition hover:-translate-y-1">
                <i class="fas fa-robot text-3xl text-blue-600 mb-4"></i>
                <h3 class="text-xl font-bold">Supportly AI</h3>
                <p class="text-slate-600 text-sm mt-1">AI chatbot (OpenAI + fine-tuning) React + FastAPI.</p>
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">React</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">FastAPI</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">OpenAI</span>
                </div>
            </div>
            <!-- Project 5 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md hover:shadow-lg transition hover:-translate-y-1">
                <i class="fas fa-calendar-check text-3xl text-blue-600 mb-4"></i>
                <h3 class="text-xl font-bold">TaskFlow</h3>
                <p class="text-slate-600 text-sm mt-1">Team task manager with drag‑drop, GraphQL subscriptions.</p>
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">GraphQL</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Apollo</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">NestJS</span>
                </div>
            </div>
            <!-- Project 6 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md hover:shadow-lg transition hover:-translate-y-1">
                <i class="fas fa-newspaper text-3xl text-blue-600 mb-4"></i>
                <h3 class="text-xl font-bold">DevBlog</h3>
                <p class="text-slate-600 text-sm mt-1">Markdown-based dev blog platform (MDX, comments).</p>
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Next.js</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">MDX</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Firebase</span>
                </div>
            </div>
            <!-- Project 7 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-md hover:shadow-lg transition hover:-translate-y-1 md:col-span-2 lg:col-span-1">
                <i class="fas fa-cloud-sun text-3xl text-blue-600 mb-4"></i>
                <h3 class="text-xl font-bold">WeatherPulse</h3>
                <p class="text-slate-600 text-sm mt-1">Real‑time weather dashboard with maps, 7‑day forecast.</p>
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Vanilla JS</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Chart.js</span>
                    <span class="bg-slate-100 px-3 py-1 rounded-full text-xs">Leaflet</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section (overview) -->
    <section id="skills" class="scroll-mt-20 mb-20">
        <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full mb-10">⚙️ technical skills</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl p-5 text-center shadow-sm border">
                <i class="fab fa-react text-3xl text-blue-500 mb-2"></i>
                <p class="font-semibold">React/Next.js</p>
            </div>
            <div class="bg-white rounded-2xl p-5 text-center shadow-sm border">
                <i class="fab fa-node-js text-3xl text-green-600 mb-2"></i>
                <p class="font-semibold">Node.js/Express</p>
            </div>
            <div class="bg-white rounded-2xl p-5 text-center shadow-sm border">
                <i class="fas fa-database text-3xl text-purple-600 mb-2"></i>
                <p class="font-semibold">MongoDB/PostgreSQL</p>
            </div>
            <div class="bg-white rounded-2xl p-5 text-center shadow-sm border">
                <i class="fab fa-python text-3xl text-yellow-600 mb-2"></i>
                <p class="font-semibold">Python/FastAPI</p>
            </div>
        </div>
        <div class="text-center mt-6">
            <a href="skills.html" class="text-blue-600 font-medium hover:underline">view all skills →</a>
        </div>
    </section>

    <!-- Certifications Section (overview) -->
    <section id="certified" class="scroll-mt-20 mb-20">
        <h2 class="text-3xl md:text-4xl font-bold relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-0 after:w-16 after:h-1 after:bg-blue-600 after:rounded-full mb-10">📜 certifications</h2>
        <div class="flex flex-wrap gap-4">
            <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3">
                <i class="fab fa-aws text-2xl text-orange-400"></i> <span>AWS Developer – Associate</span>
            </div>
            <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3">
                <i class="fab fa-meta text-2xl text-blue-600"></i> <span>Meta Backend Specialization</span>
            </div>
            <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3">
                <i class="fas fa-database text-2xl text-green-600"></i> <span>MongoDB Certified Dev</span>
            </div>
            <div class="bg-white border border-slate-200 rounded-full py-3 px-7 shadow-sm flex items-center gap-3">
                <i class="fab fa-google text-2xl text-blue-500"></i> <span>Google UX + frontend</span>
            </div>
        </div>
        <div class="text-center mt-6">
            <a href="certifications.html" class="text-blue-600 font-medium hover:underline">view all certifications →</a>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="scroll-mt-20">
        <div class="bg-white rounded-4xl p-8 md:p-10 shadow-xl border border-slate-100">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h3 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Aryan Paudel</h3>
                    <p class="text-slate-500 mt-2 max-w-md">Fullstack developer · 7 projects · 5 certifications · ready to build.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-5 sm:items-center">
                    <a href="tel:9827371142" class="flex items-center gap-2 bg-slate-100 px-6 py-3 rounded-full hover:bg-blue-100 transition">
                        <i class="fas fa-phone-alt text-blue-600"></i> 9827371142
                    </a>
                    <a href="mailto:aryanpaudel44@gmail.com" class="flex items-center gap-2 bg-slate-100 px-6 py-3 rounded-full hover:bg-blue-100 transition">
                        <i class="fas fa-envelope text-blue-600"></i> aryanpaudel44@gmail.com
                    </a>
                </div>
            </div>
            <hr class="my-8 border-slate-200">
            <div class="flex flex-wrap justify-between items-center gap-4">
                <div class="flex gap-6 text-2xl text-slate-500">
                    <a href="#" class="hover:text-blue-600"><i class="fab fa-github"></i></a>
                    <a href="#" class="hover:text-blue-600"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="hover:text-blue-600"><i class="fab fa-x-twitter"></i></a>
                </div>
                <p class="text-sm text-slate-400">© 2026 Aryan Paudel — built with Tailwind</p>
            </div>
        </div>
    </section>

</main>
</x-layout>
