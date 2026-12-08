import os
import zipfile
import re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Update Hero Section with Flanking Left & Right Service Glass Cards
old_hero_pattern = r'<section id="hero"[\s\S]*?</section>'

new_hero = '''<section id="hero" class="relative w-full overflow-hidden min-h-screen flex flex-col justify-between items-center bg-[#07070a] pt-20 pb-8 sm:pb-10 select-none">
    <!-- 4K Cinematic Background Overlay -->
    <div class="absolute inset-0 z-0 bg-[#07070a] bg-cover bg-center" style="background-image: url('assets/hero-command-center.jpg');">
      <img alt="" role="presentation" class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none opacity-30 scale-100 transition-transform duration-1000 ease-out" src="assets/hero-command-center.jpg" style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; filter: contrast(1.25) brightness(0.65) saturate(1.2);" fetchpriority="high" decoding="sync" onerror="this.style.display='none'">
      <!-- Dark Obsidian & Subtle Crimson Atmosphere -->
      <div class="absolute inset-0 bg-gradient-to-b from-[#07070a]/90 via-[#07070a]/50 to-[#07070a] pointer-events-none"></div>
      <div class="absolute inset-0 bg-radial-gradient pointer-events-none" style="background: radial-gradient(circle at 50% 48%, rgba(239,68,68,0.32) 0%, rgba(7,7,10,0.95) 75%);"></div>
    </div>

    <!-- FULL-SCREEN 3D ANAMORPHIC CINEMA APERTURE & LOGO MATRIX CANVAS -->
    <canvas id="logo-aperture-canvas" class="absolute inset-0 w-full h-full z-10 cursor-grab active:cursor-grabbing"></canvas>

    <!-- FLANKING SERVICE HUD CARDS (LEFT & RIGHT) -->
    <div class="relative z-20 w-full max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10 flex-1 flex items-center justify-between pointer-events-none my-auto">
      
      <!-- LEFT COLUMN: 3 Core Agency Services -->
      <div class="hidden md:flex flex-col gap-4 lg:gap-5 w-64 lg:w-72 pointer-events-auto">
        
        <!-- Service Card 01 -->
        <a href="#services" class="group relative block p-3.5 lg:p-4 rounded-xl bg-[#0a0a0f]/80 backdrop-blur-md border border-white/10 hover:border-red-500/60 transition-all duration-300 shadow-[0_4px_24px_rgba(0,0,0,0.6)] hover:shadow-[0_0_25px_rgba(239,68,68,0.35)] hover:-translate-x-1">
          <div class="flex items-center gap-2.5 mb-1.5">
            <span class="text-[10px] font-mono font-bold text-red-500 tracking-wider">01 //</span>
            <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
            <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">Web Engine</span>
          </div>
          <h3 class="text-sm lg:text-base font-black text-white group-hover:text-red-400 transition-colors leading-tight">Website Development</h3>
          <p class="text-[11px] text-slate-400 mt-1 line-clamp-1">Bespoke 3D & WebGL platforms</p>
          <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 group-hover:h-3/4 bg-red-500 transition-all duration-300 rounded-r"></div>
        </a>

        <!-- Service Card 02 -->
        <a href="#services" class="group relative block p-3.5 lg:p-4 rounded-xl bg-[#0a0a0f]/80 backdrop-blur-md border border-white/10 hover:border-red-500/60 transition-all duration-300 shadow-[0_4px_24px_rgba(0,0,0,0.6)] hover:shadow-[0_0_25px_rgba(239,68,68,0.35)] hover:-translate-x-1">
          <div class="flex items-center gap-2.5 mb-1.5">
            <span class="text-[10px] font-mono font-bold text-red-500 tracking-wider">02 //</span>
            <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
            <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">Cinema 4K</span>
          </div>
          <h3 class="text-sm lg:text-base font-black text-white group-hover:text-red-400 transition-colors leading-tight">Ad Video Shoot & Commercials</h3>
          <p class="text-[11px] text-slate-400 mt-1 line-clamp-1">High-retention commercial filmmaking</p>
          <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 group-hover:h-3/4 bg-red-500 transition-all duration-300 rounded-r"></div>
        </a>

        <!-- Service Card 03 -->
        <a href="#services" class="group relative block p-3.5 lg:p-4 rounded-xl bg-[#0a0a0f]/80 backdrop-blur-md border border-white/10 hover:border-red-500/60 transition-all duration-300 shadow-[0_4px_24px_rgba(0,0,0,0.6)] hover:shadow-[0_0_25px_rgba(239,68,68,0.35)] hover:-translate-x-1">
          <div class="flex items-center gap-2.5 mb-1.5">
            <span class="text-[10px] font-mono font-bold text-red-500 tracking-wider">03 //</span>
            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
            <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">Studio RAW</span>
          </div>
          <h3 class="text-sm lg:text-base font-black text-white group-hover:text-red-400 transition-colors leading-tight">Product & Editorial Photoshoot</h3>
          <p class="text-[11px] text-slate-400 mt-1 line-clamp-1">Luxury editorial & hero product visuals</p>
          <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 group-hover:h-3/4 bg-red-500 transition-all duration-300 rounded-r"></div>
        </a>

      </div>

      <!-- CENTER SPACER (Keeps Trademark Logo Completely Unobstructed) -->
      <div class="flex-1 min-w-[260px] lg:min-w-[440px] pointer-events-none"></div>

      <!-- RIGHT COLUMN: 3 Core Agency Services -->
      <div class="hidden md:flex flex-col gap-4 lg:gap-5 w-64 lg:w-72 pointer-events-auto text-right">
        
        <!-- Service Card 04 -->
        <a href="#services" class="group relative block p-3.5 lg:p-4 rounded-xl bg-[#0a0a0f]/80 backdrop-blur-md border border-white/10 hover:border-red-500/60 transition-all duration-300 shadow-[0_4px_24px_rgba(0,0,0,0.6)] hover:shadow-[0_0_25px_rgba(239,68,68,0.35)] hover:translate-x-1">
          <div class="flex items-center justify-end gap-2.5 mb-1.5">
            <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">Category Kingpin</span>
            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
            <span class="text-[10px] font-mono font-bold text-red-500 tracking-wider">// 04</span>
          </div>
          <h3 class="text-sm lg:text-base font-black text-white group-hover:text-red-400 transition-colors leading-tight">Personal Branding & Authority</h3>
          <p class="text-[11px] text-slate-400 mt-1 line-clamp-1">Monopolize high-ticket trust</p>
          <div class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-0 group-hover:h-3/4 bg-red-500 transition-all duration-300 rounded-l"></div>
        </a>

        <!-- Service Card 05 -->
        <a href="#services" class="group relative block p-3.5 lg:p-4 rounded-xl bg-[#0a0a0f]/80 backdrop-blur-md border border-white/10 hover:border-red-500/60 transition-all duration-300 shadow-[0_4px_24px_rgba(0,0,0,0.6)] hover:shadow-[0_0_25px_rgba(239,68,68,0.35)] hover:translate-x-1">
          <div class="flex items-center justify-end gap-2.5 mb-1.5">
            <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">10X ROAS</span>
            <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
            <span class="text-[10px] font-mono font-bold text-red-500 tracking-wider">// 05</span>
          </div>
          <h3 class="text-sm lg:text-base font-black text-white group-hover:text-red-400 transition-colors leading-tight">Performance Marketing & Demand</h3>
          <p class="text-[11px] text-slate-400 mt-1 line-clamp-1">Algorithmic customer acquisition</p>
          <div class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-0 group-hover:h-3/4 bg-red-500 transition-all duration-300 rounded-l"></div>
        </a>

        <!-- Service Card 06 -->
        <a href="#services" class="group relative block p-3.5 lg:p-4 rounded-xl bg-[#0a0a0f]/80 backdrop-blur-md border border-white/10 hover:border-red-500/60 transition-all duration-300 shadow-[0_4px_24px_rgba(0,0,0,0.6)] hover:shadow-[0_0_25px_rgba(239,68,68,0.35)] hover:translate-x-1">
          <div class="flex items-center justify-end gap-2.5 mb-1.5">
            <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">24/7 AI Pipeline</span>
            <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
            <span class="text-[10px] font-mono font-bold text-red-500 tracking-wider">// 06</span>
          </div>
          <h3 class="text-sm lg:text-base font-black text-white group-hover:text-red-400 transition-colors leading-tight">AI Automation & Solutions</h3>
          <p class="text-[11px] text-slate-400 mt-1 line-clamp-1">Autonomous workflows & custom LLMs</p>
          <div class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-0 group-hover:h-3/4 bg-red-500 transition-all duration-300 rounded-l"></div>
        </a>

      </div>

    </div>

    <!-- MOBILE CHIPS (Visible only on small screens < 768px) -->
    <div class="relative z-20 md:hidden w-full px-4 overflow-x-auto no-scrollbar py-2 pointer-events-auto">
      <div class="flex items-center gap-2.5 whitespace-nowrap justify-start">
        <a href="#services" class="px-3 py-1.5 rounded-lg bg-[#0a0a0f]/80 backdrop-blur-md border border-red-500/30 text-xs font-bold text-slate-200">
          <span class="text-red-500 font-mono">01 //</span> Website Development
        </a>
        <a href="#services" class="px-3 py-1.5 rounded-lg bg-[#0a0a0f]/80 backdrop-blur-md border border-red-500/30 text-xs font-bold text-slate-200">
          <span class="text-red-500 font-mono">02 //</span> Commercials
        </a>
        <a href="#services" class="px-3 py-1.5 rounded-lg bg-[#0a0a0f]/80 backdrop-blur-md border border-red-500/30 text-xs font-bold text-slate-200">
          <span class="text-red-500 font-mono">03 //</span> Photoshoot
        </a>
        <a href="#services" class="px-3 py-1.5 rounded-lg bg-[#0a0a0f]/80 backdrop-blur-md border border-red-500/30 text-xs font-bold text-slate-200">
          <span class="text-red-500 font-mono">04 //</span> Personal Branding
        </a>
        <a href="#services" class="px-3 py-1.5 rounded-lg bg-[#0a0a0f]/80 backdrop-blur-md border border-red-500/30 text-xs font-bold text-slate-200">
          <span class="text-red-500 font-mono">05 //</span> Performance Marketing
        </a>
        <a href="#services" class="px-3 py-1.5 rounded-lg bg-[#0a0a0f]/80 backdrop-blur-md border border-red-500/30 text-xs font-bold text-slate-200">
          <span class="text-red-500 font-mono">06 //</span> AI Automation
        </a>
      </div>
    </div>

    <!-- BOTTOM CENTER: CONTACT US CTA BUTTON -->
    <div class="relative z-20 max-w-5xl mx-auto px-6 text-center w-full pt-2 pb-4 sm:pb-6 pointer-events-auto">
      <div class="flex items-center justify-center">
        <a href="#contact" class="cta-glow group relative inline-flex items-center gap-3 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white px-10 py-4 sm:py-5 rounded-2xl font-black text-base sm:text-lg hover:-translate-y-1 active:scale-95 transition-all duration-300 border border-red-400/60 shadow-[0_0_35px_rgba(239,68,68,0.65)] hover:shadow-[0_0_65px_rgba(239,68,68,0.95)] overflow-hidden">
          <span class="relative z-10 flex items-center gap-2.5">
            <span class="tracking-wide">Contact Us</span>
            <span class="material-symbols-outlined text-[22px] group-hover:translate-x-1.5 transition-transform duration-300">trending_up</span>
          </span>
          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out pointer-events-none"></div>
        </a>
      </div>
    </div>
  </section>'''

html = re.sub(old_hero_pattern, new_hero, html)

# 2. Cinema Aperture with Dynamic Laser Beams connecting Center to Left & Right Cards
aperture_with_conduits_script = '''
  // ADMANTRA OPTION B (ENHANCED): 3D ANAMORPHIC CINEMA APERTURE & FLANKING SERVICE HUD
  (function initLogoApertureMatrixEnhanced() {
    const canvas = document.getElementById('logo-aperture-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let w = 0, h = 0;
    let time = 0;
    const mouse = { x: -1000, y: -1000, isDown: false, prevX: 0, prevY: 0, active: false };
    const camera = { rotX: 0.12, rotY: 0, targetRotX: 0.12, targetRotY: 0 };
    const shockwaves = [];

    // Load Trademark Logo Image
    const logoImg = new Image();
    let logoLoaded = false;
    logoImg.src = 'assets/logo-dark-mode.png';
    logoImg.onload = () => {
      logoLoaded = true;
    };

    function resize() {
      const dpr = window.devicePixelRatio || 1;
      w = canvas.parentElement.offsetWidth || window.innerWidth;
      h = canvas.parentElement.offsetHeight || window.innerHeight;
      canvas.width = w * dpr;
      canvas.height = h * dpr;
      ctx.scale(dpr, dpr);
    }
    resize();
    window.addEventListener('resize', resize);

    // Mouse Listeners
    canvas.addEventListener('mousedown', (e) => {
      mouse.isDown = true;
      mouse.prevX = e.clientX;
      mouse.prevY = e.clientY;
    });

    window.addEventListener('mouseup', () => {
      mouse.isDown = false;
    });

    canvas.parentElement.addEventListener('mousemove', (e) => {
      const rect = canvas.getBoundingClientRect();
      mouse.x = e.clientX - rect.left;
      mouse.y = e.clientY - rect.top;
      mouse.active = true;

      if (mouse.isDown) {
        const dx = e.clientX - mouse.prevX;
        const dy = e.clientY - mouse.prevY;
        camera.targetRotY += dx * 0.005;
        camera.targetRotX += dy * 0.005;
        camera.targetRotX = Math.max(-0.35, Math.min(0.4, camera.targetRotX));
        mouse.prevX = e.clientX;
        mouse.prevY = e.clientY;
      } else {
        const nx = (mouse.x - w / 2) / (w / 2);
        const ny = (mouse.y - h / 2) / (h / 2);
        camera.targetRotY = nx * 0.35;
        camera.targetRotX = 0.12 - ny * 0.22;
      }
    });

    canvas.parentElement.addEventListener('mouseleave', () => {
      mouse.active = false;
      mouse.isDown = false;
      camera.targetRotY = 0;
      camera.targetRotX = 0.12;
    });

    canvas.addEventListener('click', (e) => {
      const rect = canvas.getBoundingClientRect();
      shockwaves.push({
        x: e.clientX - rect.left,
        y: e.clientY - rect.top,
        r: 10,
        maxR: Math.max(w, h) * 0.95,
        alpha: 1,
        speed: 25
      });
    });

    // 3D Volumetric Dust Particles
    const dustCount = 85;
    const dust = [];
    for (let i = 0; i < dustCount; i++) {
      dust.push({
        x: (Math.random() - 0.5) * 1600,
        y: (Math.random() - 0.5) * 900,
        z: (Math.random() - 0.5) * 800,
        size: Math.random() * 2 + 0.8,
        speedY: -(Math.random() * 0.35 + 0.15),
        alpha: Math.random() * 0.6 + 0.4
      });
    }

    // 3D Perspective Projection
    const fov = 500;
    function project(p, cx, cy) {
      const cosX = Math.cos(camera.rotX), sinX = Math.sin(camera.rotX);
      const y1 = p.y * cosX - p.z * sinX;
      const z1 = p.y * sinX + p.z * cosX;

      const cosY = Math.cos(camera.rotY), sinY = Math.sin(camera.rotY);
      const x2 = p.x * cosY + z1 * sinY;
      const z2 = -p.x * sinY + z1 * cosY;

      const dist = z2 + 800;
      const scale = fov / Math.max(80, dist);

      return {
        x: cx + x2 * scale,
        y: cy + y1 * scale,
        scale: scale,
        dist: dist
      };
    }

    // Photons traveling along conduits to left & right card targets
    const photons = [];
    for (let i = 0; i < 18; i++) {
      photons.push({
        side: i % 2 === 0 ? 'left' : 'right',
        row: i % 3,
        t: Math.random(),
        speed: Math.random() * 0.015 + 0.008
      });
    }

    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.02;

      camera.rotX += (camera.targetRotX - camera.rotX) * 0.07;
      camera.rotY += (camera.targetRotY - camera.rotY) * 0.07;

      const cx = w / 2;
      const cy = h * 0.47;

      // 1. Shockwaves
      for (let i = shockwaves.length - 1; i >= 0; i--) {
        const sw = shockwaves[i];
        sw.r += sw.speed;
        sw.alpha = Math.max(0, 1 - sw.r / sw.maxR);
        if (sw.alpha <= 0.01) {
          shockwaves.splice(i, 1);
          continue;
        }
        ctx.strokeStyle = `rgba(239, 68, 68, ${sw.alpha * 0.8})`;
        ctx.lineWidth = 2.5;
        ctx.beginPath();
        ctx.arc(sw.x, sw.y, sw.r, 0, Math.PI * 2);
        ctx.stroke();
      }

      // 2. Full-Screen 3D Cyber Grid Floor & Ceiling
      const gridCols = 22;
      const spacing = 80;
      const floorY = 280;
      const ceilY = -280;

      for (let f = 0; f < 2; f++) {
        const yLevel = f === 0 ? floorY : ceilY;
        ctx.beginPath();
        for (let c = -gridCols / 2; c <= gridCols / 2; c++) {
          const p1 = project({ x: c * spacing, y: yLevel, z: -400 }, cx, cy);
          const p2 = project({ x: c * spacing, y: yLevel, z: 600 }, cx, cy);
          ctx.moveTo(p1.x, p1.y);
          ctx.lineTo(p2.x, p2.y);
        }
        for (let z = -400; z <= 600; z += 100) {
          const p1 = project({ x: (-gridCols / 2) * spacing, y: yLevel, z: z }, cx, cy);
          const p2 = project({ x: (gridCols / 2) * spacing, y: yLevel, z: z }, cx, cy);
          ctx.moveTo(p1.x, p1.y);
          ctx.lineTo(p2.x, p2.y);
        }
        ctx.strokeStyle = 'rgba(239, 68, 68, 0.12)';
        ctx.lineWidth = 0.8;
        ctx.stroke();
      }

      // 3. Volumetric Anamorphic Projector Laser Beams (Shooting outward from Logo across screen)
      const numBeams = 16;
      for (let i = 0; i < numBeams; i++) {
        const angle = (i / numBeams) * Math.PI * 2 + time * 0.15;
        const beamLen = Math.max(w, h) * 0.85;
        const targetX = cx + Math.cos(angle) * beamLen;
        const targetY = cy + Math.sin(angle) * beamLen;

        const beamGrad = ctx.createLinearGradient(cx, cy, targetX, targetY);
        const bAlpha = 0.22 + Math.sin(time * 2 + i) * 0.1;
        beamGrad.addColorStop(0, `rgba(239, 68, 68, ${bAlpha})`);
        beamGrad.addColorStop(0.35, `rgba(239, 68, 68, ${bAlpha * 0.4})`);
        beamGrad.addColorStop(1, 'transparent');

        ctx.strokeStyle = beamGrad;
        ctx.lineWidth = (i % 2 === 0 ? 3.5 : 1.5);
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.lineTo(targetX, targetY);
        ctx.stroke();
      }

      // 4. Conduits from Logo Center to Left & Right Flanking Service Card Zones
      if (w > 768) {
        const leftTargetX = Math.max(60, cx - Math.min(560, w * 0.38));
        const rightTargetX = Math.min(w - 60, cx + Math.min(560, w * 0.38));
        const cardYOffsets = [-95, 0, 95];

        for (let side of ['left', 'right']) {
          const tX = side === 'left' ? leftTargetX : rightTargetX;
          for (let row = 0; row < 3; row++) {
            const tY = cy + cardYOffsets[row];
            const conduitGrad = ctx.createLinearGradient(cx, cy, tX, tY);
            conduitGrad.addColorStop(0, 'rgba(239, 68, 68, 0.55)');
            conduitGrad.addColorStop(0.5, 'rgba(239, 68, 68, 0.18)');
            conduitGrad.addColorStop(1, 'rgba(239, 68, 68, 0.45)');

            ctx.strokeStyle = conduitGrad;
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.lineTo(tX, tY);
            ctx.stroke();
          }
        }

        // Photons on Conduits
        for (let pt of photons) {
          pt.t += pt.speed;
          if (pt.t > 1) pt.t = 0;

          const tX = pt.side === 'left' ? leftTargetX : rightTargetX;
          const tY = cy + cardYOffsets[pt.row];
          const pkX = cx + (tX - cx) * pt.t;
          const pkY = cy + (tY - cy) * pt.t;

          ctx.fillStyle = '#ffffff';
          ctx.beginPath();
          ctx.arc(pkX, pkY, 2.2, 0, Math.PI * 2);
          ctx.fill();

          ctx.fillStyle = 'rgba(239, 68, 68, 0.65)';
          ctx.beginPath();
          ctx.arc(pkX, pkY, 5.5, 0, Math.PI * 2);
          ctx.fill();
        }
      }

      // 5. Floating 3D Dust Motes in Light Beams
      for (let d of dust) {
        d.y += d.speedY;
        if (d.y < -450) d.y = 450;

        const proj = project(d, cx, cy);
        if (proj.scale <= 0) continue;

        const pAlpha = d.alpha * Math.min(1, Math.max(0.1, (1100 - proj.dist) / 600));
        ctx.fillStyle = `rgba(255, 255, 255, ${pAlpha * 0.65})`;
        ctx.beginPath();
        ctx.arc(proj.x, proj.y, d.size * proj.scale, 0, Math.PI * 2);
        ctx.fill();
      }

      // 6. Multi-Layer 3D Mechanical Cinema Iris Aperture Blades around Logo
      const irisRadii = [180, 240, 310];
      for (let idx = 0; idx < irisRadii.length; idx++) {
        const r = irisRadii[idx];
        const rotDir = idx % 2 === 0 ? 1 : -1;
        const bladeCount = 8;
        const rotOffset = time * 0.4 * rotDir;

        ctx.strokeStyle = (idx === 0 ? 'rgba(239, 68, 68, 0.65)' : 'rgba(239, 68, 68, 0.25)');
        ctx.lineWidth = (idx === 0 ? 1.8 : 1);

        for (let b = 0; b < bladeCount; b++) {
          const th1 = (b / bladeCount) * Math.PI * 2 + rotOffset;
          const th2 = th1 + 0.45;

          const p1 = project({ x: Math.cos(th1) * r, y: Math.sin(th1) * r, z: idx * 40 }, cx, cy);
          const p2 = project({ x: Math.cos(th2) * (r * 1.15), y: Math.sin(th2) * (r * 1.15), z: idx * 40 }, cx, cy);

          ctx.beginPath();
          ctx.moveTo(p1.x, p1.y);
          ctx.lineTo(p2.x, p2.y);
          ctx.stroke();
        }
      }

      // 7. CENTERPIECE: THE ADMANTRA TRADEMARK LOGO
      ctx.save();
      ctx.translate(cx, cy);

      const tiltX = (camera.rotY) * 22;
      const tiltY = (camera.rotX - 0.12) * 22;

      const logoBaseScale = Math.min(1.18, Math.max(0.7, w / 1200));
      const breathingPulse = Math.sin(time * 2.2) * 0.035 + 1;
      const totalScale = logoBaseScale * breathingPulse;

      // Volumetric Core Radial Aura
      const coreAura = ctx.createRadialGradient(tiltX, tiltY, 15 * totalScale, tiltX, tiltY, 260 * totalScale);
      coreAura.addColorStop(0, 'rgba(239, 68, 68, 0.65)');
      coreAura.addColorStop(0.35, 'rgba(185, 28, 28, 0.25)');
      coreAura.addColorStop(1, 'transparent');
      ctx.fillStyle = coreAura;
      ctx.beginPath();
      ctx.arc(tiltX, tiltY, 260 * totalScale, 0, Math.PI * 2);
      ctx.fill();

      // Precision Reticle Ring
      const reticleR = 160 * totalScale;
      ctx.strokeStyle = 'rgba(239, 68, 68, 0.45)';
      ctx.lineWidth = 1.2;
      ctx.beginPath();
      ctx.arc(tiltX, tiltY, reticleR, 0, Math.PI * 2);
      ctx.stroke();

      // Rotating Gimbal Reticles
      ctx.save();
      ctx.translate(tiltX, tiltY);
      ctx.rotate(time * 0.4);
      ctx.strokeStyle = 'rgba(239, 68, 68, 0.75)';
      ctx.lineWidth = 2;
      const bSize = reticleR * 1.08;
      const arcLen = 0.38;
      for (let k = 0; k < 4; k++) {
        ctx.beginPath();
        ctx.arc(0, 0, bSize, k * Math.PI / 2 - arcLen, k * Math.PI / 2 + arcLen);
        ctx.stroke();
      }
      ctx.restore();

      // Glass Pedestal Monolith
      const pedestalW = 350 * totalScale;
      const pedestalH = 160 * totalScale;
      const pedCorner = 18 * totalScale;

      ctx.save();
      ctx.translate(tiltX - pedestalW / 2, tiltY - pedestalH / 2);

      ctx.fillStyle = 'rgba(7, 7, 10, 0.88)';
      ctx.strokeStyle = 'rgba(239, 68, 68, 0.6)';
      ctx.lineWidth = 1.6;
      ctx.beginPath();
      ctx.roundRect(0, 0, pedestalW, pedestalH, pedCorner);
      ctx.fill();
      ctx.stroke();

      // Top Specular Highlight
      const sheenGrad = ctx.createLinearGradient(0, 0, pedestalW, 0);
      sheenGrad.addColorStop(0, 'rgba(255, 255, 255, 0)');
      sheenGrad.addColorStop(0.5, 'rgba(255, 255, 255, 0.75)');
      sheenGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');
      ctx.strokeStyle = sheenGrad;
      ctx.lineWidth = 1.4;
      ctx.beginPath();
      ctx.moveTo(pedCorner, 0);
      ctx.lineTo(pedestalW - pedCorner, 0);
      ctx.stroke();

      // Corner Crosshairs
      ctx.strokeStyle = '#ef4444';
      ctx.lineWidth = 1.6;
      const chLen = 9 * totalScale;
      ctx.beginPath(); ctx.moveTo(8, 8); ctx.lineTo(8 + chLen, 8); ctx.moveTo(8, 8); ctx.lineTo(8, 8 + chLen); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(pedestalW - 8, 8); ctx.lineTo(pedestalW - 8 - chLen, 8); ctx.moveTo(pedestalW - 8, 8); ctx.lineTo(pedestalW - 8, 8 + chLen); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(8, pedestalH - 8); ctx.lineTo(8 + chLen, pedestalH - 8); ctx.moveTo(8, pedestalH - 8); ctx.lineTo(8, pedestalH - 8 - chLen); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(pedestalW - 8, pedestalH - 8); ctx.lineTo(pedestalW - 8 - chLen, pedestalH - 8); ctx.moveTo(pedestalW - 8, pedestalH - 8); ctx.lineTo(pedestalW - 8, pedestalH - 8 - chLen); ctx.stroke();

      ctx.restore();

      // DRAW TRADEMARK LOGO
      if (logoLoaded && logoImg.width > 0) {
        const logoTargetW = 290 * totalScale;
        const logoTargetH = (logoImg.height / logoImg.width) * logoTargetW;

        ctx.save();
        ctx.shadowColor = '#ef4444';
        ctx.shadowBlur = 35 * totalScale;

        ctx.drawImage(
          logoImg,
          tiltX - logoTargetW / 2,
          tiltY - logoTargetH / 2,
          logoTargetW,
          logoTargetH
        );

        // Specular Glare Passing Across Logo
        const glareX = ((time * 0.75) % 3 - 1) * logoTargetW;
        const glareGrad = ctx.createLinearGradient(tiltX + glareX - 40, tiltY, tiltX + glareX + 40, tiltY);
        glareGrad.addColorStop(0, 'rgba(255, 255, 255, 0)');
        glareGrad.addColorStop(0.5, 'rgba(255, 255, 255, 0.5)');
        glareGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');

        ctx.globalCompositeOperation = 'source-atop';
        ctx.fillStyle = glareGrad;
        ctx.fillRect(tiltX - logoTargetW / 2, tiltY - logoTargetH / 2, logoTargetW, logoTargetH);

        ctx.restore();
      }

      ctx.restore();

      requestAnimationFrame(render);
    }

    render();
  })();
'''

patterns_to_replace = [
    r'// ADMANTRA OPTION B \(ENHANCED\): 3D ANAMORPHIC CINEMA APERTURE & FLANKING SERVICE HUD[\s\S]*?\}\)\(\);',
    r'// ADMANTRA OPTION B: 3D ANAMORPHIC CINEMA APERTURE & LOGO MATRIX SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA OPTION C: 3D GLOBAL MEDIA COMMAND SPHERE & TRADEMARK LOGO ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA OPTION A: 3D HOLOGRAPHIC CYLINDER CAROUSEL & TRADEMARK LOGO ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA TRADEMARK LOGO 3D NEXUS & AGENCY ECOSYSTEM ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 3: FULL-SCREEN 3D EXPONENTIAL GROWTH MATRIX SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 2: FULL-SCREEN 3D CINEMATIC FILM & VIDEO WAVEFORM RIVER SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 1: FULL-SCREEN 3D GLOBAL MEDIA NEURAL SUPER-GRID SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 4: FULL-SCREEN 3D QUANTUM ACCELERATOR & PARTICLE VORTEX SCRIPT[\s\S]*?\}\)\(\);'
]

replaced = False
for pat in patterns_to_replace:
    if re.search(pat, html):
        html = re.sub(pat, aperture_with_conduits_script, html, count=1)
        replaced = True
        break

if not replaced:
    html = html.replace('</script>\n</body>', aperture_with_conduits_script + '\n</script>\n</body>')

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(html)
print("Updated index.html with Enhanced Option B & Flanking Service HUD Cards!")

# Synchronize front-page.php
main_match = re.search(r'(<main[\s\S]*?</main>)', html)
if main_match:
    main_content = main_match.group(1)
    wp_main = main_content.replace('src="assets/', 'src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/')
    wp_main = wp_main.replace("url('assets/", "url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/")
    wp_main = wp_main.replace('href="#contact"', 'href="<?php echo esc_url( home_url( \'/#contact\' ) ); ?>"')
    wp_main = wp_main.replace('href="#services"', 'href="<?php echo esc_url( home_url( \'/#services\' ) ); ?>"')
    wp_main = wp_main.replace('href="#specializations"', 'href="<?php echo esc_url( home_url( \'/#services\' ) ); ?>"')
    wp_main = wp_main.replace('href="#why-admantra"', 'href="<?php echo esc_url( home_url( \'/#why-admantra\' ) ); ?>"')
    wp_main = wp_main.replace('href="#portfolio"', 'href="<?php echo esc_url( home_url( \'/#portfolio\' ) ); ?>"')
    wp_main = wp_main.replace('href="#protocol"', 'href="<?php echo esc_url( home_url( \'/#protocol\' ) ); ?>"')

    front_page_php = f'''<?php
/**
 * The template for displaying the front page.
 *
 * If the page is edited with Elementor or has content, it renders the content.
 * Otherwise, it falls back to the complete high-converting Admantra Media landing page.
 *
 * @package Admantra
 */

get_header();

// Check if this page has content edited via Elementor or standard editor
$has_custom_content = false;
if ( have_posts() ) {{
    while ( have_posts() ) {{
        the_post();
        if ( ! empty( get_the_content() ) ) {{
            $has_custom_content = true;
            the_content();
        }}
    }}
}}

// Fallback: If no Elementor/page content is saved yet, render the full landing page
if ( ! $has_custom_content ) :
?>
{wp_main}
<?php
endif;

get_footer();
'''
    with open('admantra-theme/front-page.php', 'w', encoding='utf-8') as f:
        f.write(front_page_php)
    print("Updated admantra-theme/front-page.php!")

wp_aperture_script = aperture_with_conduits_script.replace("logoImg.src = 'assets/logo-dark-mode.png';", "logoImg.src = '<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-dark-mode.png';")

with open('admantra-theme/footer.php', 'r', encoding='utf-8') as f:
    ftr = f.read()

ftr_replaced = False
for pat in patterns_to_replace:
    if re.search(pat, ftr):
        ftr = re.sub(pat, wp_aperture_script, ftr, count=1)
        ftr_replaced = True
        break

if not ftr_replaced:
    ftr = ftr.replace('</script>\n</body>', wp_aperture_script + '\n</script>\n</body>')

with open('admantra-theme/footer.php', 'w', encoding='utf-8') as f:
    f.write(ftr)
print("Updated admantra-theme/footer.php!")

# Re-create zip
zip_path = 'admantra-theme.zip'
if os.path.exists(zip_path):
    os.remove(zip_path)

with zipfile.ZipFile(zip_path, 'w', zipfile.ZIP_DEFLATED) as z:
    for root, dirs, files in os.walk('admantra-theme'):
        for file in files:
            full_path = os.path.join(root, file)
            rel_path = os.path.relpath(full_path, '.')
            z.write(full_path, rel_path)

print("Updated admantra-theme.zip successfully!")
