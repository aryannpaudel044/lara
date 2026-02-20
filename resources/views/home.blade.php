<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PS3 · vintage launch · moving hover + ad hero</title>
  <!-- Tailwind + custom vintage flavour + more motion -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* existing vintage styles + new moving hover effects */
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
      transition: border-color 0.3s, box-shadow 0.3s;
    }
    .vintage-strip-custom:hover {
      border-left-color: #ff66b2;
      border-right-color: #66e0ff;
      box-shadow: 0 8px 0 #0f1219, 0 0 25px #00b4ff;
    }
    /* main console rhombus block with extra moving hover */
    .clip-rhombus {
      clip-path: polygon(0% 0%, 100% 0, 96% 100%, 4% 100%);
      transition: all 0.25s cubic-bezier(0.2, 0.9, 0.3, 1.1);
    }
    .clip-rhombus:hover {
      clip-path: polygon(2% 2%, 98% 0%, 94% 98%, 6% 100%);
      transform: perspective(600px) rotateX(1deg) rotateY(1deg) scale(1.02);
      box-shadow: 0 20px 28px -8px cyan, 0 0 0 2px rgba(255,255,255,0.3) inset;
    }
    .retro-3d-button {
      box-shadow: 0 8px 0 #0b1a2f, 0 10px 18px black;
      transition: all 0.15s ease;
    }
    .retro-3d-button:active {
      transform: translateY(6px);
      box-shadow: 0 2px 0 #0b1a2f, 0 5px 12px black;
    }
    /* dualshock / floating orbs hover */
    .hover-float {
      transition: transform 0.2s ease, filter 0.3s;
    }
    .hover-float:hover {
      transform: translateY(-6px) scale(1.1);
      filter: drop-shadow(0 0 12px #7ab0ff);
    }
    /* game badge extra bounce */
    .game-badge {
      transition: all 0.2s ease;
      box-shadow: 0 7px 0 #0a1422, 0 10px 15px black;
    }
    .game-badge:hover {
      transform: translateY(-4px);
      box-shadow: 0 9px 0 #0a1422, 0 15px 20px black;
      background: linear-gradient(to bottom, #2f4d82, #122f4a);
    }
    /* new hero advertisement card with sliding overlay effect */
    .ad-hero {
      background: linear-gradient(145deg, #10141e, #1e2537);
      border: 1px solid #4e6692;
      box-shadow: 0 25px 35px -12px black, 0 0 0 2px rgba(0,255,255,0.1) inset;
      transition: box-shadow 0.3s, border-color 0.2s;
    }
    .ad-hero:hover {
      border-color: #ffb3ff;
      box-shadow: 0 30px 45px -10px #001848, 0 0 28px #7f00ff;
    }
    /* marquee slide for vintage ad copy */
    .slide-ad-text {
      animation: slideFade 6s infinite alternate ease-in-out;
    }
    @keyframes slideFade {
      0% { opacity: 0.6; transform: translateX(-6px); }
      100% { opacity: 1; transform: translateX(6px); }
    }
    /* mini ps3 spin + float */
    .ps3-mini-spin {
      display: inline-block;
      animation: subtleSpin 10s infinite linear;
    }
    @keyframes subtleSpin {
      0% { transform: rotateY(0deg); }
      25% { transform: rotateY(6deg); }
      75% { transform: rotateY(-6deg); }
      100% { transform: rotateY(0deg); }
    }
    /* extra moving elements */
    .moving-console {
      transition: transform 0.3s;
    }
    .moving-console:hover {
      transform: scale(1.02) rotate(1deg) translateY(-6px);
    }
  </style>
</head>
<body class="bg-[#0a0c12] min-h-screen flex items-center justify-center p-5 font-sans antialiased">

  <!-- main wrapper card -->
  <div class="max-w-6xl w-full relative">

    <!-- MAIN VINTAGE CARD (first section) - with extra hover motion on whole card? subtle -->
    <div class="bg-[#12161d] rounded-[3rem] rounded-br-[2.5rem] border border-white/10 p-6 md:p-8 relative overflow-hidden mb-10 transition-all duration-300 hover:border-white/20 hover:shadow-[0_0_35px_#0055ff55]"
         style="background-image: radial-gradient(circle at 20% 30%, rgba(0,160,255,0.08) 0%, transparent 40%), radial-gradient(circle at 90% 70%, rgba(200,130,255,0.07) 0%, transparent 40%); box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02), 0 25px 40px -10px black;">
      
      <!-- Header: PS3 badge + wordmark + vintage year tag (with hover) -->
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#2f3744] pb-5 mb-8">
        <!-- left logo group -->
        <div class="flex items-center gap-3">
          <!-- glossy ps3 ball with moving hover (scale + rotate) -->
          <div class="ps3-glossy-ball w-16 h-16 rounded-full flex items-center justify-center text-white font-black text-3xl tracking-tighter border border-white/30 shadow-lg cursor-default">
            <span class="drop-shadow-[0_4px_4px_black]">PS3</span>
          </div>
          <!-- chrome wordmark with subtle shake on hover -->
          <span class="chrome-text text-4xl md:text-5xl font-semibold tracking-tight drop-shadow-[0_6px_6px_black] transition-transform hover:scale-[1.02] hover:-translate-y-0.5 duration-200">PLAYSTATION</span>
        </div>
        <!-- vintage year badge  with lift -->
        <div class="bg-[#20252e] border border-[#5e6e8a] py-2 px-5 rounded-full text-2xl font-medium text-[#bcd0ff] shadow-[inset_0_-3px_0_#0c1018,0_6px_0_#090c10] tracking-widest hover:-translate-y-1 hover:shadow-[0_8px_0_#090c10] transition-all">
          2006
        </div>
      </div>

      <!-- retro strip / slogan with moving border & glow -->
      <div class="vintage-strip-custom w-full py-3 px-6 rounded-full mb-10 text-center transition-all">
        <h2 class="text-white/90 text-xl md:text-2xl tracking-[0.25em] font-light drop-shadow-[0_2px_4px_black] animate-pulse">
         <a href="/welcome"> ⟣  WELCOME TO THE FUTURE  ⟢</a>
        </h2>
      </div>

      <!-- MAIN GRID: console + specs (two columns) -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        
        <!-- LEFT: console hero with rhombus clip-path, 3D effect, extra moving hover (scale/rotate) -->
        <div class="clip-rhombus bg-gradient-to-br from-[#1b3045] to-[#0c1a2b] p-6 rounded-[3rem] border border-[#6f8db0] retro-3d-button moving-console">
          <div class="flex flex-col items-center">
            <!-- big chrome console representation (text/unicode art) with moving 3d tilt on hover -->
            <div class="text-8xl md:text-9xl leading-none mb-2 drop-shadow-[0_20px_12px_#000] select-none transition-all duration-300 hover:[transform:perspective(600px)_rotateX(6deg)_rotateY(-8deg)_scale(1.05)]">
              <span class="inline-block bg-gradient-to-b from-gray-300 to-[#5b687c] bg-clip-text text-transparent ps3-mini-spin">
                🕹️
              </span>
            </div>
            <!-- disc slot look with light animation on hover -->
            <div class="w-44 h-9 bg-[#1a1f2b] rounded-full border-2 border-[#7c8ba5] shadow-[inset_0_4px_6px_black] mb-3 transition-all hover:border-[#b0e0ff] hover:shadow-[0_0_16px_cyan]"></div>
            <!-- chrome line: 60GB (hover glow) -->
            <p class="text-[#b9d0f0] tracking-widest text-sm border border-white/10 px-4 py-1 rounded-full bg-black/30 backdrop-blur-sm shadow-inner hover:bg-black/50 hover:text-white transition">
              60GB  ·  CELL  ·  RSX
            </p>
            <!-- glossy dualshock style under with floating hover -->
            <div class="flex gap-3 mt-4">
              <span class="w-10 h-10 rounded-full bg-gradient-to-b from-gray-400 to-[#3f4b5d] shadow-[0_5px_0_#0f1a24,0_8px_12px_black] border border-gray-300 hover-float"></span>
              <span class="w-10 h-10 rounded-full bg-gradient-to-b from-[#c0d0f0] to-[#466690] shadow-[0_5px_0_#0f1a24,0_8px_12px_black] border border-gray-300 hover-float"></span>
            </div>
          </div>
        </div>

        <!-- RIGHT: tech specs in vintage terminal / retro card, now with moving hover (lift) -->
        <div class="bg-black/40 backdrop-blur-sm p-7 rounded-[3rem] border border-[#4e6188] shadow-[inset_0_0_30px_#000000,0_12px_20px_-5px_black] transition-all duration-300 hover:scale-[1.01] hover:border-[#87b9ff] hover:shadow-[0_0_30px_#0044ff88]">
          <div class="border-b border-[#6b7da0] pb-2 mb-5 flex items-center gap-2">
            <span class="text-2xl filter drop-shadow-[0_0_8px_cyan] transition-transform hover:rotate-12">⌘</span>
            <span class="text-[#b0c8ff] uppercase tracking-[0.3em] text-sm hover:tracking-widest transition-all">cell architecture</span>
          </div>
          <!-- spec list with decorative bullets -->
          <ul class="space-y-4 text-[#c4d2f0]">
            <li class="flex items-start gap-3 group">
              <span class="text-[#00ccff] text-xl leading-5 group-hover:translate-x-1 transition">▸</span>
              <span class="font-light"><span class="text-white/60">CPU:</span> Cell BE (3.2GHz) · 1PPE + 8SPE</span>
            </li>
            <li class="flex items-start gap-3 group">
              <span class="text-[#00ccff] text-xl leading-5 group-hover:translate-x-1 transition">▸</span>
              <span class="font-light"><span class="text-white/60">GPU:</span> RSX @ 550MHz · 256MB GDDR3</span>
            </li>
            <li class="flex items-start gap-3 group">
              <span class="text-[#00ccff] text-xl leading-5 group-hover:translate-x-1 transition">▸</span>
              <span class="font-light"><span class="text-white/60">RAM:</span> 256MB XDR main + 256MB GDDR3</span>
            </li>
            <li class="flex items-start gap-3 group">
              <span class="text-[#00ccff] text-xl leading-5 group-hover:translate-x-1 transition">▸</span>
              <span class="font-light"><span class="text-white/60">storage:</span> 60GB HDD · linux ready*</span>
            </li>
          </ul>
          <!-- small footnote with sliding effect on hover -->
          <div class="mt-6 text-[10px] tracking-widest text-[#6b7faa] border-t border-[#30405f] pt-4 flex justify-between slide-ad-text">
            <span>*OTHER OS install · 1080p · hdmi</span>
            <span class="text-[#b0d0ff]">● SPIDER-MAN 3 ●</span>
          </div>
        </div>
      </div>

      <!-- bottom row: launch games / media row with vintage stickers (hover bounce already) -->
      <div class="flex flex-wrap items-center justify-center gap-5 mt-8 border-t border-[#313e58] pt-8">
        <div class="game-badge px-5 py-2 bg-gradient-to-b from-[#26416b] to-[#10223b] rounded-full border border-[#8fa9e0] text-white/80 text-sm tracking-widest uppercase transition flex items-center gap-1">⚡ Resistance</div>
        <div class="game-badge px-5 py-2 bg-gradient-to-b from-[#26416b] to-[#10223b] rounded-full border border-[#8fa9e0] text-white/80 text-sm tracking-widest uppercase transition flex items-center gap-1">🎮 MotorStorm</div>
        <div class="game-badge px-5 py-2 bg-gradient-to-b from-[#26416b] to-[#10223b] rounded-full border border-[#8fa9e0] text-white/80 text-sm tracking-widest uppercase transition flex items-center gap-1">🌀 Genji</div>
        <div class="game-badge px-5 py-2 bg-gradient-to-b from-[#26416b] to-[#10223b] rounded-full border border-[#8fa9e0] text-white/80 text-sm tracking-widest uppercase transition flex items-center gap-1">🎬 Blu-ray</div>
      </div>

      <!-- additional vintage footer: bluetooth / wifi badge with hover float -->
      <div class="flex justify-between text-[10px] text-[#68799f] mt-8 border-t border-[#2b3345] pt-5 px-2">
        <span class="uppercase tracking-[0.4em] bg-black/30 px-3 py-1 rounded-full transition hover:bg-black/50 hover:text-[#aac9ff]">⚡ wi-fi · bluetooth 2.0</span>
        <span class="uppercase tracking-[0.2em] bg-black/30 px-3 py-1 rounded-full flex items-center gap-1 hover:bg-black/50 transition">💿 <span class="text-white/50">slim coming 2009</span></span>
      </div>

      <!-- fake glowing power led (keeps pulsing) -->
      <div class="absolute top-6 right-8 w-3 h-3 rounded-full bg-green-400 shadow-[0_0_15px_#00ff80,0_0_30px_#00b8ff] animate-pulse"></div>
    </div>

    <!-- ++++++++++ NEW HERO SECTION: ADVERTISEMENT + MANY PS3 ++++++++++ -->
    <div class="ad-hero w-full rounded-[4rem] rounded-tr-[3rem] p-7 md:p-9 grid grid-cols-1 md:grid-cols-2 gap-8 items-center relative mt-10 overflow-hidden">
      <!-- background moving shine effect -->
      <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -skew-y-6 translate-x-[-100%] hover:translate-x-[100%] transition-transform duration-1000 ease-in-out"></div>
      
      <!-- left side: advertisement copy with moving text and emojis -->
      <div class="relative z-10">
        <div class="flex items-center gap-3 text-4xl md:text-5xl mb-4 animate-bounce">
          <span class="ps3-mini-spin inline-block">📺</span>
          <span class="text-5xl drop-shadow-[0_0_12px_white]">🎮</span>
          <span class="text-6xl ps3-mini-spin" style="animation-duration: 7s;">📀</span>
        </div>
        <h3 class="text-5xl font-black tracking-tight text-white drop-shadow-[0_8px_8px_black]">
          <span class="chrome-text block text-6xl mb-2">THE BEAST IS HERE</span>
        </h3>
        <!-- moving lines (slide) -->
        <p class="text-[#b0d5ff] text-2xl font-light mb-4 slide-ad-text">BLU-RAY · 1080p · ONLINE · FREE NETWORK</p>
        <div class="flex flex-wrap gap-3 mt-5">
          <span class="bg-white/10 px-6 py-3 rounded-full border border-[#0af] text-white text-xl shadow-[0_7px_0_#0a1422] hover:translate-y-[-3px] transition-all">🎬 SPIDER-MAN 3</span>
          <span class="bg-white/10 px-6 py-3 rounded-full border border-[#f0f] text-white text-xl shadow-[0_7px_0_#0a1422] hover:translate-y-[-3px] transition-all">🏎️ motorstorm</span>
        </div>
        <!-- additional vintage text -->
        <p class="text-[#7599dd] text-sm mt-7 tracking-widest border-l-4 border-[#ff88ff] pl-5">
          * 4 USB · CARD READER · WI-FI · 60GB BC
        </p>
      </div>

      <!-- right side: many ps3 representation (multiple units, unicode & divs) -->
      <div class="relative z-10 flex flex-wrap items-center justify-center gap-4 md:gap-7">
        <!-- multiple playstation 3 "icons" with different rotations and hovers -->
        <div class="text-7xl transition-all hover:scale-125 hover:rotate-[-8deg] hover:drop-shadow-[0_0_25px_cyan] ps3-mini-spin" style="animation-delay:0s;">🕹️</div>
        <div class="text-7xl transition-all hover:scale-125 hover:rotate-[12deg] hover:drop-shadow-[0_0_25px_magenta] ps3-mini-spin" style="animation-delay:0.5s;">💿</div>
        <div class="text-7xl transition-all hover:scale-125 hover:rotate-[-10deg] hover:drop-shadow-[0_0_25px_yellow] ps3-mini-spin" style="animation-delay:0.2s;">📀</div>
        <div class="text-8xl transition-all hover:scale-150 hover:rotate-[16deg] hover:drop-shadow-[0_0_35px_red] ps3-mini-spin" style="animation-delay:0.7s;">⚙️</div>
        <!-- additional fake console blocks with ps3 vibe -->
        <div class="w-20 h-14 bg-gradient-to-b from-slate-400 to-[#263244] rounded-xl border-2 border-[#72a0d0] shadow-[0_10px_0_#0e1623] hover:mt-[-6px] transition-all"></div>
        <div class="w-20 h-14 bg-gradient-to-b from-slate-400 to-[#1e2d44] rounded-xl border-2 border-[#b8a0ff] shadow-[0_10px_0_#0e1623] hover:mt-[-8px] transition-all rotate-3"></div>
        <div class="w-24 h-14 bg-gradient-to-b from-[#5f7bb0] to-[#132134] rounded-2xl border border-white/30 flex items-center justify-center text-white text-2xl shadow-[0_8px_0_black] hover:scale-105 transition-all">PS3</div>
        <div class="text-6xl hover:scale-150 transition-all ps3-mini-spin" style="animation-duration:5s;">🎮</div>
        <!-- disc stack effect -->
        <div class="flex -space-x-2">
          <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-400 to-blue-800 border border-white shadow-[0_6px_0_black] hover:scale-125 transition"></div>
          <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-400 to-purple-800 border border-white shadow-[0_6px_0_black] hover:scale-125 transition"></div>
          <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-red-800 border border-white shadow-[0_6px_0_black] hover:scale-125 transition"></div>
        </div>
      </div>
      
      <!-- extra vintage ad text running line -->
      <div class="absolute bottom-2 left-0 w-full text-center text-[#77aaff] text-xs tracking-[0.4em] opacity-60 slide-ad-text">
        ✦  PLAYSTATION 3  ✦  NOW  ✦  AVAILABLE  ✦
      </div>
    </div>

    <!-- tiny vintage watermark (fixed) stays at bottom right of page -->
    <div class="fixed bottom-3 right-5 text-white/10 text-[0.6rem] tracking-widest select-none pointer-events-none">〄 PS3 VINTAGE 2006 〄</div>
  </div>
</body>
</html>