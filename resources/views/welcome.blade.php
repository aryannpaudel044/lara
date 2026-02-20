<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PS3 · welcome to the future · vintage archive</title>
  <!-- Tailwind + custom retro vibes -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* custom vintage chrome & gradients to enhance tailwind utility */
    .chrome-text {
      background: linear-gradient(180deg, #f0f5ff 0%, #8a94a8 90%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      text-shadow: 0 4px 8px rgba(0,40,120,0.6), 0 0 20px rgba(0,160,255,0.4);
    }
    .ps3-glossy-ball {
      background: radial-gradient(circle at 30% 30%, #a0c8ff, #0f2b5e);
      box-shadow: 0 10px 0 #041126, 0 12px 20px black, inset 0 2px 8px rgba(255,255,255,0.5);
      transition: transform 0.2s ease, box-shadow 0.2s;
    }
    .ps3-glossy-ball:hover {
      transform: scale(1.08) rotate(2deg);
      box-shadow: 0 8px 0 #041126, 0 18px 28px black, inset 0 0 12px cyan;
    }
    .vintage-strip-custom {
      background: linear-gradient(90deg, #2d3542, #566177, #2d3542);
      border-left: 6px solid #00b4ff;
      border-right: 6px solid #b68ae0;
      box-shadow: 0 6px 0 #0f1219, inset 0 2px 10px rgba(255,255,240,0.2);
    }
    .clip-rhombus {
      clip-path: polygon(0% 0%, 100% 0, 96% 100%, 4% 100%);
      transition: all 0.25s cubic-bezier(0.2, 0.9, 0.3, 1.1);
    }
    .clip-rhombus:hover {
      clip-path: polygon(2% 2%, 98% 0%, 94% 98%, 6% 100%);
      transform: perspective(600px) rotateX(1deg) rotateY(1deg) scale(1.02);
      box-shadow: 0 20px 28px -8px cyan, 0 0 0 2px rgba(255,255,255,0.3) inset;
    }
    .game-badge {
      transition: all 0.2s ease;
      box-shadow: 0 7px 0 #0a1422, 0 10px 15px black;
    }
    .game-badge:hover {
      transform: translateY(-4px);
      box-shadow: 0 9px 0 #0a1422, 0 15px 20px black;
      background: linear-gradient(to bottom, #2f4d82, #122f4a);
    }
    .ad-hero {
      background: linear-gradient(145deg, #10141e, #1e2537);
      border: 1px solid #4e6692;
      box-shadow: 0 25px 35px -12px black, 0 0 0 2px rgba(0,255,255,0.1) inset;
    }
    .slide-ad-text {
      animation: slideFade 6s infinite alternate ease-in-out;
    }
    @keyframes slideFade {
      0% { opacity: 0.7; transform: translateX(-4px); }
      100% { opacity: 1; transform: translateX(4px); }
    }
    .ps3-mini-spin {
      display: inline-block;
      animation: subtleSpin 10s infinite linear;
    }
    @keyframes subtleSpin {
      0% { transform: rotateY(0deg); }
      25% { transform: rotateY(5deg); }
      75% { transform: rotateY(-5deg); }
      100% { transform: rotateY(0deg); }
    }
    /* blinking cursor effect for welcome */
    .cursor-blink {
      animation: blink 1.2s step-end infinite;
    }
    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0; }
    }
  </style>
</head>
<body class="bg-[#0a0c12] min-h-screen flex items-center justify-center p-5 font-sans antialiased">

  <div class="max-w-6xl w-full relative">

    <!-- MAIN CARD: WELCOME TO THE FUTURE (PS3 VINTAGE) -->
    <div class="bg-[#12161d] rounded-[3rem] rounded-br-[2.5rem] border border-white/10 p-6 md:p-8 relative overflow-hidden mb-10"
         style="background-image: radial-gradient(circle at 20% 30%, rgba(0,160,255,0.08) 0%, transparent 40%), radial-gradient(circle at 90% 70%, rgba(200,130,255,0.07) 0%, transparent 40%); box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02), 0 25px 40px -10px black;">
      
      <!-- HEADER with giant "WELCOME TO THE FUTURE" -->
      <div class="text-center mb-8 border-b-2 border-[#2f3a55] pb-6">
        <div class="flex justify-center items-center gap-2 text-4xl md:text-6xl font-black mb-2">
          <span class="chrome-text">WELCOME</span>
          <span class="text-white/80">TO</span>
          <span class="chrome-text">THE</span>
        </div>
        <div class="relative inline-block">
          <span class="chrome-text text-7xl md:text-8xl font-black tracking-tighter drop-shadow-[0_10px_10px_black]">FUTURE</span>
          <span class="absolute -top-3 -right-12 text-6xl animate-pulse">✨</span>
        </div>
        <div class="flex justify-center items-center gap-3 mt-3">
          <span class="w-16 h-1 bg-gradient-to-r from-transparent via-cyan-400 to-transparent"></span>
          <span class="text-[#aac9ff] text-xl italic">PLAYSTATION 3 · 2006</span>
          <span class="w-16 h-1 bg-gradient-to-r from-transparent via-pink-400 to-transparent"></span>
        </div>
      </div>

      <!-- PS3 Intro story: "more than a console" -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
        <!-- left: iconic image representation (glossy) -->
        <div class="lg:col-span-1 flex flex-col items-center justify-center bg-black/40 p-5 rounded-3xl border border-[#3f5290] shadow-[0_15px_20px_-10px_black]">
          <div class="text-9xl ps3-mini-spin mb-2">🎮</div>
          <div class="w-full h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent my-3"></div>
          <p class="text-[#bbd5ff] text-center text-sm tracking-wide">
            "THE FIRST TRUE ENTERTAINMENT SUPERCOMPUTER"
          </p>
          <div class="flex gap-1 mt-2">
            <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
            <span class="w-2 h-2 rounded-full bg-pink-400 animate-pulse delay-75"></span>
            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse delay-150"></span>
          </div>
        </div>

        <!-- middle & right: PS3 description / history -->
        <div class="lg:col-span-2 space-y-4 text-[#c8d6f0] text-sm md:text-base leading-relaxed">
          <p class="border-l-4 border-[#00b4ff] pl-4 italic">
            <span class="font-bold text-white">November 11, 2006 – Japan.</span> The Cell Broadband Engine™, a 3.2GHz processor co-developed with IBM, Toshiba and Sony, powers a machine that promised to reshape gaming and home entertainment. The PlayStation 3 arrived as a beast of chrome and black gloss.
          </p>
          <p>
            <span class="text-[#ff99cc]">▶ 60GB / 20GB models</span> — with built-in Wi-Fi, Blu-ray Disc™ player, HDMI 1080p, and a surprising Linux capability (Other OS). It was more than a console: it was a statement. The RSX graphics chip, co-designed with NVIDIA, delivered floating-point power that made games like <span class="text-white">Resistance: Fall of Man</span> and <span class="text-white">MotorStorm</span> look generational leaps ahead.
          </p>
          <p class="bg-black/30 p-3 rounded-2xl border border-white/5">
            🔷 <span class="font-semibold text-[#b0d0ff]">"Welcome to the future"</span> wasn't just a slogan. The PS3 introduced the PlayStation Network, free online gaming, and a vision of digital distribution years ahead of its time. By 2009, the slim model refined the legacy, but the original "fat" remains a collector's grail.
          </p>
        </div>
      </div>

      <!-- Specs & facts grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-black/30 p-3 rounded-2xl border border-[#2f4570] text-center hover:scale-105 transition">
          <div class="text-3xl mb-1">🧠</div>
          <div class="text-[#a0c0ff] text-xs uppercase">Cell BE</div>
          <div class="text-white font-bold">3.2 GHz</div>
          <div class="text-[10px] text-gray-400">1 PPE + 8 SPE</div>
        </div>
        <div class="bg-black/30 p-3 rounded-2xl border border-[#2f4570] text-center hover:scale-105 transition">
          <div class="text-3xl mb-1">🖥️</div>
          <div class="text-[#a0c0ff] text-xs uppercase">RSX GPU</div>
          <div class="text-white font-bold">550MHz</div>
          <div class="text-[10px] text-gray-400">256MB GDDR3</div>
        </div>
        <div class="bg-black/30 p-3 rounded-2xl border border-[#2f4570] text-center hover:scale-105 transition">
          <div class="text-3xl mb-1">💿</div>
          <div class="text-[#a0c0ff] text-xs uppercase">Blu-ray</div>
          <div class="text-white font-bold">1080p</div>
          <div class="text-[10px] text-gray-400">25GB / 50GB</div>
        </div>
        <div class="bg-black/30 p-3 rounded-2xl border border-[#2f4570] text-center hover:scale-105 transition">
          <div class="text-3xl mb-1">🌐</div>
          <div class="text-[#a0c0ff] text-xs uppercase">PS Network</div>
          <div class="text-white font-bold">Free online</div>
          <div class="text-[10px] text-gray-400">launch 2006</div>
        </div>
      </div>

      <!-- timeline / more story -->
      <div class="flex flex-wrap gap-3 justify-center border-y border-[#2d3d62] py-4 text-xs text-[#8fa5d5]">
        <span class="bg-black/40 px-3 py-1 rounded-full">📅 2006: JAPAN/US LAUNCH</span>
        <span class="bg-black/40 px-3 py-1 rounded-full">🎮 15+ LAUNCH TITLES</span>
        <span class="bg-black/40 px-3 py-1 rounded-full">🔵 BLU-RAY WINS FORMAT WAR</span>
        <span class="bg-black/40 px-3 py-1 rounded-full">🐧 OTHER OS (PRE-3.21)</span>
      </div>
    </div>

    <!-- SECOND HERO: "ABOUT PS3 & BEYOND" – deep dive with advertisement flavour -->
    <div class="ad-hero w-full rounded-[4rem] rounded-tr-[3rem] p-7 md:p-9 grid grid-cols-1 md:grid-cols-2 gap-8 items-center relative mt-10 overflow-hidden border border-[#4f6db0]">
      <!-- background moving shine -->
      <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -skew-y-6 translate-x-[-100%] hover:translate-x-[100%] transition-transform duration-1000 ease-in-out"></div>
      
      <!-- LEFT: detailed story & more facts -->
      <div class="relative z-10 space-y-4">
        <h3 class="text-5xl font-black flex items-center gap-2">
          <span class="chrome-text">ABOUT</span>
          <span class="text-white text-4xl">🔹</span>
          <span class="chrome-text">PS3</span>
        </h3>
        <p class="text-[#bac9f0] text-base leading-relaxed">
          The PlayStation 3 was the first console to feature a <span class="text-white">Blu-ray disc drive</span> as standard, propelling high-definition movies into the living room. Its custom <span class="text-white">Cell processor</span> was notoriously difficult to program for — but when developers mastered it, results were stunning (<span class="italic">The Last of Us, Uncharted 3</span>). 
        </p>
        <p class="text-[#bac9f0] text-base">
          Over its lifetime (2006–2017), the PS3 sold more than <span class="text-white font-bold">87 million units</span>. It introduced the world to franchises like <span class="text-[#ffb0dd]">Uncharted, The Last of Us, LittleBigPlanet</span>, and became a hub for indie games. The console also natively supported <span class="text-white">Linux</span> (until firmware 3.21), making it a beloved machine for hobbyists.
        </p>
        <div class="flex gap-2 mt-4">
          <div class="bg-cyan-900/30 px-4 py-2 rounded-full border border-cyan-500 text-cyan-200 text-sm">🎬 1080p BLU-RAY</div>
          <div class="bg-purple-900/30 px-4 py-2 rounded-full border border-purple-500 text-purple-200 text-sm">📀 SACD on early models</div>
        </div>
        <p class="text-[#a5c1ff] text-xs mt-4 tracking-widest slide-ad-text">* 60GB BC models have PS2 Emotion Engine inside</p>
      </div>

      <!-- RIGHT: many PS3 icons, badges, "more" -->
      <div class="relative z-10 flex flex-wrap items-center justify-center gap-4 md:gap-6">
        <!-- multiple ps3 representations -->
        <div class="text-7xl transition-all hover:scale-125 hover:rotate-[-8deg] ps3-mini-spin">🕹️</div>
        <div class="text-7xl transition-all hover:scale-125 hover:rotate-[12deg] ps3-mini-spin" style="animation-delay:0.4s;">💿</div>
        <div class="text-7xl transition-all hover:scale-125 hover:rotate-[-10deg] ps3-mini-spin" style="animation-delay:0.2s;">📀</div>
        <div class="text-8xl transition-all hover:scale-150 hover:rotate-[10deg] ps3-mini-spin" style="animation-delay:0.7s;">⚙️</div>
        <!-- fake mini console blocks -->
        <div class="w-20 h-14 bg-gradient-to-b from-slate-400 to-[#263244] rounded-xl border-2 border-[#72a0d0] shadow-[0_10px_0_#0e1623] hover:mt-[-6px] transition-all"></div>
        <div class="w-20 h-14 bg-gradient-to-b from-slate-400 to-[#1e2d44] rounded-xl border-2 border-[#b8a0ff] shadow-[0_10px_0_#0e1623] hover:mt-[-8px] transition-all rotate-3"></div>
        <div class="w-24 h-14 bg-gradient-to-b from-[#5f7bb0] to-[#132134] rounded-2xl border border-white/30 flex items-center justify-center text-white text-2xl shadow-[0_8px_0_black] hover:scale-105">PS3</div>
        <!-- disc stack -->
        <div class="flex -space-x-2">
          <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-400 to-blue-800 border border-white shadow-[0_6px_0_black] hover:scale-125"></div>
          <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-400 to-purple-800 border border-white shadow-[0_6px_0_black] hover:scale-125"></div>
          <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-red-800 border border-white shadow-[0_6px_0_black] hover:scale-125"></div>
        </div>
        <!-- additional badge -->
        <span class="bg-gradient-to-r from-[#2d4e8f] to-[#1d2f55] px-4 py-2 rounded-full text-white border border-white/30 shadow-[0_5px_0_black]">#PS3</span>
      </div>

      <!-- floating footer line -->
      <div class="absolute bottom-2 left-0 w-full text-center text-[#88aaff] text-xs tracking-[0.3em] opacity-70 slide-ad-text">
        ✦  CELL · RSX · BLU-RAY · 1080p · HDMI · WI-FI  ✦
      </div>
    </div>

    <!-- BOTTOM SECTION: legacy & more games -->
    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">
      <div class="bg-[#121927] p-5 rounded-3xl border border-[#4b6190] hover:border-pink-400 transition">
        <div class="text-4xl mb-2">🏆</div>
        <h4 class="text-white font-bold text-lg">ICONIC GAMES</h4>
        <ul class="text-sm text-[#b5c8ff] space-y-1 mt-2">
          <li>• The Last of Us (2009/2013)</li>
          <li>• Uncharted 2: Among Thieves</li>
          <li>• Metal Gear Solid 4</li>
          <li>• Demon's Souls</li>
          <li>• LittleBigPlanet</li>
        </ul>
      </div>
      <div class="bg-[#121927] p-5 rounded-3xl border border-[#4b6190] hover:border-cyan-400 transition">
        <div class="text-4xl mb-2">🔧</div>
        <h4 class="text-white font-bold text-lg">TECH LEGACY</h4>
        <ul class="text-sm text-[#b5c8ff] space-y-1 mt-2">
          <li>• First with Blu-ray</li>
          <li>• HDMI 1.3a (Deep Color)</li>
          <li>• 1080p output</li>
          <li>• Linux / Yellow Dog support</li>
          <li>• Fold@home participant</li>
        </ul>
      </div>
      <div class="bg-[#121927] p-5 rounded-3xl border border-[#4b6190] hover:border-purple-400 transition">
        <div class="text-4xl mb-2">📡</div>
        <h4 class="text-white font-bold text-lg">PLAYSTATION NETWORK</h4>
        <ul class="text-sm text-[#b5c8ff] space-y-1 mt-2">
          <li>• Free online multiplayer</li>
          <li>• PlayStation Store (2006)</li>
          <li>• In-game XMB (later)</li>
          <li>• Remote Play with PSP</li>
          <li>• 87 million users by 2017</li>
        </ul>
      </div>
    </div>

    <!-- final vintage footer -->
    <div class="mt-8 text-center text-[#5f73a5] text-xs border-t border-[#273454] pt-5 flex justify-between items-center">
      <span class="uppercase tracking-widest">✦ THE FUTURE IS RETRO ✦</span>
      <span class="bg-black/40 px-4 py-1 rounded-full text-[#99bbff]">PS3 · 2006–2017</span>
      <span class="uppercase tracking-widest">✦  WELCOME TO THE FUTURE  ✦</span>
    </div>

    <!-- tiny vintage watermark -->
    <div class="fixed bottom-3 right-5 text-white/10 text-[0.6rem] tracking-widest select-none pointer-events-none">〄 PLAYSTATION 3 2006 〄</div>
  </div>
</body>
</html>