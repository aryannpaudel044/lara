<x-layout>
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

        <!-- ========== ADDITIONAL DETAILS SECTION ========== -->
        <div class="grid md:grid-cols-2 gap-8 mb-12">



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
{{$feedbacks}}
        <table class="py-8">
            <thead class="w-full text-center">
                <tr>
                <th class="border border-Gray-700 py-1">Sn</th>
                <th class="border border-Gray-700 py-1">Name</th>
                <th class="border border-Gray-700 py-1">Gender</th>
                <th class="border border-Gray-700 py-1">action</th></tr>
            </thead>
            <tbody>
                @foreach ($feedbacks as $a)
<tr>
                    <td class="border border-Gray-700 py-1">{{$loo->interation}}</td>
                    <td class="border border-Gray-700 py-1">{{$a->name}}</td>
                    <td class="border border-Gray-700 py-1">{{$a->gender}}</td>
                    <td class="border border-Gray-700 py-1">edit del</td>v

                </tr>
                @endforeach
            </tbody>
        </table>
        <!-- ========== BACK TO HOME ========== -->
        <div class="text-center mt-12">
            <a href="index.html" class="text-blue-600 hover:underline inline-flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> back to home
            </a>
        </div>
    </main>

</x-layout>
