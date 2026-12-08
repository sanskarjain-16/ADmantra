import os
import zipfile
import re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Update Hero Section
old_hero_pattern = r'<section id="hero"[\s\S]*?</section>'

new_hero = '''<section id="hero" class="relative w-full overflow-hidden min-h-screen flex flex-col justify-between items-center bg-[#07070a] pt-20 pb-8 sm:pb-12 select-none">
    <!-- 4K Cinematic Background Overlay -->
    <div class="absolute inset-0 z-0 bg-[#07070a] bg-cover bg-center" style="background-image: url('assets/hero-command-center.jpg');">
      <img alt="" role="presentation" class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none opacity-30 scale-100 transition-transform duration-1000 ease-out" src="assets/hero-command-center.jpg" style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; filter: contrast(1.25) brightness(0.65) saturate(1.2);" fetchpriority="high" decoding="sync" onerror="this.style.display='none'">
      <!-- Dark Obsidian & Subtle Crimson Atmosphere -->
      <div class="absolute inset-0 bg-gradient-to-b from-[#07070a]/90 via-[#07070a]/50 to-[#07070a] pointer-events-none"></div>
      <div class="absolute inset-0 bg-radial-gradient pointer-events-none" style="background: radial-gradient(circle at 50% 48%, rgba(239,68,68,0.28) 0%, rgba(7,7,10,0.92) 75%);"></div>
    </div>

    <!-- FULL-SCREEN 3D ADMANTRA LOGO NEXUS & AGENCY ECOSYSTEM CANVAS -->
    <canvas id="admantra-logo-canvas" class="absolute inset-0 w-full h-full z-10 cursor-grab active:cursor-grabbing"></canvas>

    <!-- INVISIBLE FLEX SPACER (Keeps Center Perfectly Centered) -->
    <div class="relative z-20 w-full flex-1 pointer-events-none"></div>

    <!-- BOTTOM CENTER: CONTACT US CTA BUTTON -->
    <div class="relative z-20 max-w-5xl mx-auto px-6 text-center w-full pb-4 sm:pb-8 pointer-events-auto">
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

# 2. Trademark Logo Centerpiece Animation Script
logo_script = '''
  // ADMANTRA TRADEMARK LOGO 3D NEXUS & AGENCY ECOSYSTEM ENGINE
  (function initAdmantraLogoNexus() {
    const canvas = document.getElementById('admantra-logo-canvas');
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

    // Mouse & Touch Controls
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
        camera.targetRotY += dx * 0.006;
        camera.targetRotX += dy * 0.006;
        camera.targetRotX = Math.max(-0.35, Math.min(0.4, camera.targetRotX));
        mouse.prevX = e.clientX;
        mouse.prevY = e.clientY;
      } else {
        const nx = (mouse.x - w / 2) / (w / 2);
        const ny = (mouse.y - h / 2) / (h / 2);
        camera.targetRotY = nx * 0.32;
        camera.targetRotX = 0.12 - ny * 0.22;
      }
    });

    canvas.parentElement.addEventListener('mouseleave', () => {
      mouse.active = false;
      mouse.isDown = false;
      camera.targetRotY = 0;
      camera.targetRotX = 0.12;
    });

    // Click: High-Energy Ruby Wave Pulse through Logo
    canvas.addEventListener('click', (e) => {
      const rect = canvas.getBoundingClientRect();
      shockwaves.push({
        x: e.clientX - rect.left,
        y: e.clientY - rect.top,
        r: 10,
        maxR: Math.max(w, h) * 0.95,
        alpha: 1,
        speed: 24
      });
    });

    // 6 Orbiting Agency Capability Nodes (Admantra's Core Vectors)
    const agencyNodes = [
      { id: '01', title: 'CINEMATIC ADS', sub: '4K Commercials', radius: 440, angle: 0, speed: 0.006, color: '#ef4444' },
      { id: '02', title: 'AI AUTOMATION', sub: 'ChatGPT & LLMs', radius: 460, angle: Math.PI / 3, speed: 0.0055, color: '#f43f5e' },
      { id: '03', title: 'WEB PLATFORMS', sub: 'WebGL & Interactive', radius: 430, angle: (Math.PI * 2) / 3, speed: 0.0062, color: '#ef4444' },
      { id: '04', title: 'PERFORMANCE', sub: 'ROAS & Demand', radius: 470, angle: Math.PI, speed: 0.0058, color: '#dc2626' },
      { id: '05', title: 'PHOTOSHOOT', sub: 'Editorial & Brand', radius: 440, angle: (Math.PI * 4) / 3, speed: 0.0064, color: '#ef4444' },
      { id: '06', title: 'AUTHORITY', sub: 'High-Ticket Scaling', radius: 450, angle: (Math.PI * 5) / 3, speed: 0.0052, color: '#f87171' }
    ];

    // Ambient 3D Starfield / Luminous Dust
    const stars = [];
    for (let i = 0; i < 90; i++) {
      stars.push({
        x: (Math.random() - 0.5) * 1600,
        y: (Math.random() - 0.5) * 900,
        z: (Math.random() - 0.5) * 800,
        size: Math.random() * 2 + 0.8,
        pulseSpeed: Math.random() * 0.03 + 0.015,
        phase: Math.random() * Math.PI * 2
      });
    }

    // High-Speed Data Photons traveling between Logo & Orbiting Nodes
    const photons = [];
    for (let p = 0; p < 24; p++) {
      photons.push({
        nodeIdx: p % 6,
        progress: Math.random(),
        speed: Math.random() * 0.012 + 0.008,
        direction: Math.random() > 0.5 ? 1 : -1 // Inward or Outward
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

    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.02;

      camera.rotX += (camera.targetRotX - camera.rotX) * 0.065;
      camera.rotY += (camera.targetRotY - camera.rotY) * 0.065;

      const cx = w / 2;
      const cy = h * 0.46; // Perfectly aligned above the CTA button

      // 1. Render Expanding Shockwaves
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

        ctx.strokeStyle = `rgba(255, 255, 255, ${sw.alpha * 0.5})`;
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.arc(sw.x, sw.y, sw.r * 0.98, 0, Math.PI * 2);
        ctx.stroke();
      }

      // 2. Render Ambient 3D Cinematic Stars / Bokeh Dust
      for (let s of stars) {
        const proj = project(s, cx, cy);
        if (proj.scale <= 0) continue;

        const pulse = Math.sin(time * 2 + s.phase) * 0.3 + 0.7;
        const sAlpha = pulse * Math.min(1, Math.max(0.15, (1100 - proj.dist) / 600));

        ctx.fillStyle = `rgba(255, 255, 255, ${sAlpha * 0.65})`;
        ctx.beginPath();
        ctx.arc(proj.x, proj.y, s.size * proj.scale, 0, Math.PI * 2);
        ctx.fill();
      }

      // 3. Render Full-Screen 3D Orbital Rings around the Logo
      const ringRadii = [320, 450, 580];
      for (let i = 0; i < ringRadii.length; i++) {
        const rR = ringRadii[i];
        const segments = 60;
        ctx.beginPath();

        for (let j = 0; j <= segments; j++) {
          const theta = (j / segments) * Math.PI * 2;
          const worldX = Math.cos(theta) * rR;
          const worldZ = Math.sin(theta) * rR;
          const waveY = Math.sin(theta * 3 + time * 1.5 + i) * 18;

          const proj = project({ x: worldX, y: waveY, z: worldZ }, cx, cy);
          if (j === 0) ctx.moveTo(proj.x, proj.y);
          else ctx.lineTo(proj.x, proj.y);
        }

        ctx.strokeStyle = (i === 1) ? 'rgba(239, 68, 68, 0.35)' : 'rgba(185, 28, 28, 0.18)';
        ctx.lineWidth = (i === 1) ? 1.5 : 0.8;
        ctx.stroke();
      }

      // 4. Calculate 3D Projected Positions of 6 Agency Nodes
      const projectedAgencyNodes = [];
      const nodeResponsiveScale = Math.min(1, Math.max(0.65, w / 1100));

      for (let i = 0; i < agencyNodes.length; i++) {
        const node = agencyNodes[i];
        node.angle += node.speed;

        const dynamicR = node.radius * nodeResponsiveScale;
        const worldX = Math.cos(node.angle) * dynamicR;
        const worldZ = Math.sin(node.angle) * dynamicR;
        const worldY = Math.sin(node.angle * 2 + time * 2) * 45;

        const proj = project({ x: worldX, y: worldY, z: worldZ }, cx, cy);

        // Mouse Gravitational Pull
        if (mouse.active) {
          const mDist = Math.hypot(proj.x - mouse.x, proj.y - mouse.y);
          if (mDist < 200) {
            const pull = (1 - mDist / 200) * 35;
            proj.x += ((mouse.x - proj.x) / mDist) * pull;
            proj.y += ((mouse.y - proj.y) / mDist) * pull;
          }
        }

        projectedAgencyNodes.push({
          node: node,
          proj: proj
        });
      }

      // 5. Laser Conduits Connecting Logo Center to Orbiting Agency Nodes
      for (let item of projectedAgencyNodes) {
        const p = item.proj;
        const n = item.node;

        // Beam gradient from Logo Center (cx, cy) to Node (p.x, p.y)
        const beamGrad = ctx.createLinearGradient(cx, cy, p.x, p.y);
        beamGrad.addColorStop(0, 'rgba(239, 68, 68, 0.7)');
        beamGrad.addColorStop(0.5, 'rgba(239, 68, 68, 0.25)');
        beamGrad.addColorStop(1, 'rgba(239, 68, 68, 0.6)');

        ctx.strokeStyle = beamGrad;
        ctx.lineWidth = 1.2 * p.scale;
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
      }

      // 6. High-Speed Glowing Photons Traveling on Conduits
      for (let pt of photons) {
        pt.progress += pt.speed;
        if (pt.progress > 1) pt.progress = 0;

        const targetNode = projectedAgencyNodes[pt.nodeIdx];
        if (!targetNode) continue;

        const effectiveT = pt.direction === 1 ? pt.progress : (1 - pt.progress);
        const pkX = cx + (targetNode.proj.x - cx) * effectiveT;
        const pkY = cy + (targetNode.proj.y - cy) * effectiveT;
        const pkScale = 1 + (targetNode.proj.scale - 1) * effectiveT;

        // Photon Core
        ctx.fillStyle = '#ffffff';
        ctx.beginPath();
        ctx.arc(pkX, pkY, 2.5 * pkScale, 0, Math.PI * 2);
        ctx.fill();

        // Photon Glow
        ctx.fillStyle = 'rgba(239, 68, 68, 0.65)';
        ctx.beginPath();
        ctx.arc(pkX, pkY, 6 * pkScale, 0, Math.PI * 2);
        ctx.fill();
      }

      // 7. Render Orbiting Agency Nodes (Glass Badges with Micro-Typography)
      for (let item of projectedAgencyNodes) {
        const p = item.proj;
        const n = item.node;

        if (p.scale <= 0) continue;

        const badgeScale = p.scale * nodeResponsiveScale;
        const badgeW = 145 * badgeScale;
        const badgeH = 46 * badgeScale;
        const cornerR = 8 * badgeScale;

        // Node Glow Halo
        const halo = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, badgeW * 0.7);
        halo.addColorStop(0, 'rgba(239, 68, 68, 0.35)');
        halo.addColorStop(1, 'transparent');
        ctx.fillStyle = halo;
        ctx.beginPath();
        ctx.arc(p.x, p.y, badgeW * 0.7, 0, Math.PI * 2);
        ctx.fill();

        // Node Glass Pill Body
        ctx.save();
        ctx.translate(p.x - badgeW / 2, p.y - badgeH / 2);

        // Fill Glass
        ctx.fillStyle = 'rgba(10, 10, 15, 0.82)';
        ctx.strokeStyle = 'rgba(239, 68, 68, 0.45)';
        ctx.lineWidth = 1;

        ctx.beginPath();
        ctx.roundRect(0, 0, badgeW, badgeH, cornerR);
        ctx.fill();
        ctx.stroke();

        // Top Highlight Rim
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.35)';
        ctx.lineWidth = 0.8;
        ctx.beginPath();
        ctx.moveTo(cornerR, 0);
        ctx.lineTo(badgeW - cornerR, 0);
        ctx.stroke();

        // Text Labels inside Badge
        ctx.textAlign = 'left';

        // Index Tag (e.g. 01 // )
        ctx.fillStyle = '#ef4444';
        ctx.font = `bold ${Math.max(8, Math.floor(9 * badgeScale))}px monospace`;
        ctx.fillText(n.id + ' //', 10 * badgeScale, 18 * badgeScale);

        // Title (e.g. CINEMATIC ADS)
        ctx.fillStyle = '#ffffff';
        ctx.font = `900 ${Math.max(9, Math.floor(10.5 * badgeScale))}px system-ui, sans-serif`;
        ctx.fillText(n.title, 34 * badgeScale, 18 * badgeScale);

        // Subtitle (e.g. 4K Commercials)
        ctx.fillStyle = 'rgba(203, 213, 225, 0.85)';
        ctx.font = `500 ${Math.max(7, Math.floor(8.5 * badgeScale))}px system-ui, sans-serif`;
        ctx.fillText(n.sub, 10 * badgeScale, 34 * badgeScale);

        ctx.restore();
      }

      // 8. CENTERPIECE: THE ADMANTRA TRADEMARK LOGO IN VOLUMETRIC 3D
      ctx.save();
      ctx.translate(cx, cy);

      // Mouse Parallax Offset
      const tiltX = (camera.rotY) * 25;
      const tiltY = (camera.rotX - 0.12) * 25;

      const logoBaseScale = Math.min(1.15, Math.max(0.68, w / 1150));
      const breathingPulse = Math.sin(time * 2) * 0.03 + 1;
      const totalScale = logoBaseScale * breathingPulse;

      // Volumetric Core Radial Glow
      const coreAura = ctx.createRadialGradient(tiltX, tiltY, 20 * totalScale, tiltX, tiltY, 240 * totalScale);
      coreAura.addColorStop(0, 'rgba(239, 68, 68, 0.55)');
      coreAura.addColorStop(0.4, 'rgba(185, 28, 28, 0.22)');
      coreAura.addColorStop(1, 'transparent');
      ctx.fillStyle = coreAura;
      ctx.beginPath();
      ctx.arc(tiltX, tiltY, 240 * totalScale, 0, Math.PI * 2);
      ctx.fill();

      // Precision HUD Reticle Rings around Logo
      const reticleR = 150 * totalScale;
      ctx.strokeStyle = 'rgba(239, 68, 68, 0.45)';
      ctx.lineWidth = 1.2;
      ctx.beginPath();
      ctx.arc(tiltX, tiltY, reticleR, 0, Math.PI * 2);
      ctx.stroke();

      // Rotating Outer Gimbal Brackets
      const rotAngle = time * 0.35;
      ctx.save();
      ctx.translate(tiltX, tiltY);
      ctx.rotate(rotAngle);
      ctx.strokeStyle = 'rgba(239, 68, 68, 0.65)';
      ctx.lineWidth = 2;
      const bSize = reticleR * 1.08;
      const arcLen = 0.35;
      // 4 rotating brackets
      for (let k = 0; k < 4; k++) {
        ctx.beginPath();
        ctx.arc(0, 0, bSize, k * Math.PI / 2 - arcLen, k * Math.PI / 2 + arcLen);
        ctx.stroke();
      }
      ctx.restore();

      // 3D Glass Pedestal Monolith behind Logo
      const pedestalW = 340 * totalScale;
      const pedestalH = 155 * totalScale;
      const pedCorner = 18 * totalScale;

      ctx.save();
      ctx.translate(tiltX - pedestalW / 2, tiltY - pedestalH / 2);

      // Glass Monolith Fill
      ctx.fillStyle = 'rgba(7, 7, 10, 0.72)';
      ctx.strokeStyle = 'rgba(239, 68, 68, 0.5)';
      ctx.lineWidth = 1.5;
      ctx.beginPath();
      ctx.roundRect(0, 0, pedestalW, pedestalH, pedCorner);
      ctx.fill();
      ctx.stroke();

      // Glass Top Edge Specular Sheen
      const sheenGrad = ctx.createLinearGradient(0, 0, pedestalW, 0);
      sheenGrad.addColorStop(0, 'rgba(255, 255, 255, 0)');
      sheenGrad.addColorStop(0.5, 'rgba(255, 255, 255, 0.6)');
      sheenGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');
      ctx.strokeStyle = sheenGrad;
      ctx.lineWidth = 1.2;
      ctx.beginPath();
      ctx.moveTo(pedCorner, 0);
      ctx.lineTo(pedestalW - pedCorner, 0);
      ctx.stroke();

      // High-Tech Corner Crosshairs on Glass
      ctx.strokeStyle = '#ef4444';
      ctx.lineWidth = 1.6;
      const chLen = 8 * totalScale;
      // Top-left
      ctx.beginPath(); ctx.moveTo(8, 8); ctx.lineTo(8 + chLen, 8); ctx.moveTo(8, 8); ctx.lineTo(8, 8 + chLen); ctx.stroke();
      // Top-right
      ctx.beginPath(); ctx.moveTo(pedestalW - 8, 8); ctx.lineTo(pedestalW - 8 - chLen, 8); ctx.moveTo(pedestalW - 8, 8); ctx.lineTo(pedestalW - 8, 8 + chLen); ctx.stroke();
      // Bottom-left
      ctx.beginPath(); ctx.moveTo(8, pedestalH - 8); ctx.lineTo(8 + chLen, pedestalH - 8); ctx.moveTo(8, pedestalH - 8); ctx.lineTo(8, pedestalH - 8 - chLen); ctx.stroke();
      // Bottom-right
      ctx.beginPath(); ctx.moveTo(pedestalW - 8, pedestalH - 8); ctx.lineTo(pedestalW - 8 - chLen, pedestalH - 8); ctx.moveTo(pedestalW - 8, pedestalH - 8); ctx.lineTo(pedestalW - 8, pedestalH - 8 - chLen); ctx.stroke();

      ctx.restore();

      // DRAW THE TRADEMARK LOGO
      if (logoLoaded && logoImg.width > 0) {
        const logoTargetW = 280 * totalScale;
        const logoTargetH = (logoImg.height / logoImg.width) * logoTargetW;

        ctx.save();
        ctx.shadowColor = '#ef4444';
        ctx.shadowBlur = 30 * totalScale;

        // Draw Centered Logo
        ctx.drawImage(
          logoImg,
          tiltX - logoTargetW / 2,
          tiltY - logoTargetH / 2,
          logoTargetW,
          logoTargetH
        );

        // Specular Shimmer Streak Passing Across Logo
        const shimmerX = ((time * 0.8) % 3 - 1) * logoTargetW;
        const shimmerGrad = ctx.createLinearGradient(tiltX + shimmerX - 35, tiltY, tiltX + shimmerX + 35, tiltY);
        shimmerGrad.addColorStop(0, 'rgba(255, 255, 255, 0)');
        shimmerGrad.addColorStop(0.5, 'rgba(255, 255, 255, 0.45)');
        shimmerGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');

        ctx.globalCompositeOperation = 'source-atop';
        ctx.fillStyle = shimmerGrad;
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
    r'// ADMANTRA TRADEMARK LOGO 3D NEXUS & AGENCY ECOSYSTEM ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 3: FULL-SCREEN 3D EXPONENTIAL GROWTH MATRIX SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 2: FULL-SCREEN 3D CINEMATIC FILM & VIDEO WAVEFORM RIVER SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 1: FULL-SCREEN 3D GLOBAL MEDIA NEURAL SUPER-GRID SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 4: FULL-SCREEN 3D QUANTUM ACCELERATOR & PARTICLE VORTEX SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA DIRECTION 3: FULL-SCREEN 3D CINEMA APERTURE IRIS & ANAMORPHIC LIGHT ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA DIRECTION 2: FULL-SCREEN VOLUMETRIC CRIMSON OCEAN & GRAVITY WAVES[\s\S]*?\}\)\(\);',
    r'// ADMANTRA DIRECTION 1: 3D KINETIC OBSIDIAN GLASS MONOLITH & FERROFLUID CORE[\s\S]*?\}\)\(\);',
    r'// MOTIONSITES INTERACTIVE 3D PARALLAX SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA OPTION 2B: 3D OBSIDIAN MIRROR RUNWAY SCRIPT[\s\S]*?\}\)\(\);'
]

replaced = False
for pat in patterns_to_replace:
    if re.search(pat, html):
        html = re.sub(pat, logo_script, html, count=1)
        replaced = True
        break

if not replaced:
    html = html.replace('</script>\n</body>', logo_script + '\n</script>\n</body>')

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(html)
print("Updated index.html with Trademark Logo 3D Nexus!")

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

# Update footer.php
with open('admantra-theme/footer.php', 'r', encoding='utf-8') as f:
    ftr = f.read()

ftr_replaced = False
for pat in patterns_to_replace:
    if re.search(pat, ftr):
        ftr = re.sub(pat, logo_script, ftr, count=1)
        ftr_replaced = True
        break

if not ftr_replaced:
    ftr = ftr.replace('</script>\n</body>', logo_script + '\n</script>\n</body>')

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
