<?php
/**
 * Footer template for Admantra Media
 *
 * @package Admantra
 */
?>
<!-- Agency Footer -->
<footer class="w-full bg-[#050508] border-t border-white/10 text-slate-400">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 pt-16 pb-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
      <div class="lg:col-span-4 space-y-4">
        <div class="flex items-center gap-3">
          <img alt="Admantra Media Logo" class="h-8 w-auto object-contain" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-dark-mode.png">
        </div>
        <p class="text-sm font-bold text-white">Build Authority. Drive Growth. Stay Ahead.</p>
        <p class="text-xs text-slate-400 leading-relaxed max-w-sm">Specialized growth intelligence, algorithmic media execution, and strategic narrative design engineered for venture-backed innovators and high-velocity enterprises.</p>
        <div class="flex items-center gap-2 pt-2">
          <a aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-slate-300 hover:bg-red-600 hover:text-white transition-all shadow-sm" href="#"><span class="material-symbols-outlined text-[18px]">photo_camera</span></a>
          <a aria-label="LinkedIn" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-slate-300 hover:bg-red-600 hover:text-white transition-all shadow-sm" href="#"><span class="material-symbols-outlined text-[18px]">work</span></a>
          <a aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-slate-300 hover:bg-red-600 hover:text-white transition-all shadow-sm" href="#"><span class="material-symbols-outlined text-[18px]">public</span></a>
          <a aria-label="YouTube" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-slate-300 hover:bg-red-600 hover:text-white transition-all shadow-sm" href="#"><span class="material-symbols-outlined text-[18px]">smart_display</span></a>
        </div>
      </div>

      <div class="lg:col-span-2 space-y-3">
        <p class="text-xs font-bold uppercase tracking-wider text-white">Navigation</p>
        <ul class="space-y-2 text-xs">
          <li><a class="text-red-400 font-bold hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/about' ) ); ?>">About Us</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Services</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#why-admantra' ) ); ?>">The Formula</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#portfolio' ) ); ?>">Portfolio</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#protocol' ) ); ?>">Protocol</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a></li>
        </ul>
      </div>

      <div class="lg:col-span-2 space-y-3">
        <p class="text-xs font-bold uppercase tracking-wider text-white">Capabilities</p>
        <ul class="space-y-2 text-xs">
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Website Development</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Ad Video Production</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Editorial Photoshoot</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Personal Branding &amp; PR</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Performance Marketing</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="<?php echo esc_url( home_url( '/#services' ) ); ?>">AI Automation (GEO)</a></li>
        </ul>
      </div>

      <div class="lg:col-span-4 space-y-3">
        <p class="text-xs font-bold uppercase tracking-wider text-white">Growth Dispatch</p>
        <p class="text-xs text-slate-400">Receive our bi-weekly breakdown of media performance dynamics, attribution algorithms, and scaling metrics.</p>
        <form class="flex flex-col sm:flex-row gap-2 pt-1" onsubmit="alert('Thank you for subscribing to Growth Dispatch!'); return false;">
          <input class="flex-1 h-10 px-3 rounded-lg bg-[#111219] border border-white/20 text-white placeholder:text-slate-500 text-xs outline-none focus:ring-2 focus:ring-red-500" placeholder="Enter executive email" type="email" required>
          <button class="h-10 px-5 rounded-lg bg-red-600 text-white text-xs font-bold hover:bg-red-700 transition-all shrink-0 shadow-sm" type="submit">Subscribe</button>
        </form>
        <p class="text-[10px] text-slate-500 font-mono">Zero spam. High-signal growth analysis only.</p>
      </div>
    </div>

    <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
      <p>&copy; <?php echo date( 'Y' ); ?> Admantra Media. All Rights Reserved.</p>
      <div class="flex items-center gap-5">
        <a class="hover:text-white transition-colors" href="#">Privacy Policy</a>
        <a class="hover:text-white transition-colors" href="#">Terms of Service</a>
        <a class="hover:text-white transition-colors" href="#">Security &amp; Compliance</a>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>

<!-- Interactive Scripts -->
<script>
  function toggleDrawer(open) {
    const drawer = document.getElementById('side-drawer');
    const backdrop = document.getElementById('side-drawer-backdrop');
    if (!drawer || !backdrop) return;
    if (open) {
      drawer.classList.remove('-translate-x-full');
      drawer.classList.add('translate-x-0');
      backdrop.classList.remove('opacity-0', 'pointer-events-none');
      backdrop.classList.add('opacity-100', 'pointer-events-auto');
      document.body.classList.add('overflow-hidden');
    } else {
      drawer.classList.add('-translate-x-full');
      drawer.classList.remove('translate-x-0');
      backdrop.classList.add('opacity-0', 'pointer-events-none');
      backdrop.classList.remove('opacity-100', 'pointer-events-auto');
      document.body.classList.remove('overflow-hidden');
    }
  }

  function toggleExpertiseSubmenu() {
    const submenu = document.getElementById('expertise-submenu');
    const chevron = document.getElementById('expertise-chevron');
    if (!submenu || !chevron) return;
    const isHidden = submenu.classList.contains('hidden');
    if (isHidden) {
      submenu.classList.remove('hidden');
      chevron.classList.add('rotate-180');
    } else {
      submenu.classList.add('hidden');
      chevron.classList.remove('rotate-180');
    }
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') toggleDrawer(false);
  });

  function handleNavScroll() {
    const header = document.getElementById('main-header');
    if (!header) return;
    if (window.scrollY > 30) {
      header.classList.add('bg-[#07070a]/90', 'backdrop-blur-md', 'shadow-lg', 'border-white/10');
      header.classList.remove('bg-transparent', 'border-transparent');
    } else {
      header.classList.remove('bg-[#07070a]/90', 'backdrop-blur-md', 'shadow-lg', 'border-white/10');
      header.classList.add('bg-transparent', 'border-transparent');
    }
  }
  window.addEventListener('scroll', handleNavScroll, { passive: true });
  window.addEventListener('DOMContentLoaded', handleNavScroll);
  handleNavScroll();

  // Hero Canvas
  (function initHeroCanvas() {
    const canvas = document.getElementById('hero-particle-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let particles = [];
    let w, h;
    let mouse = { x: -1000, y: -1000, active: false };

    function resize() {
      w = canvas.width = window.innerWidth;
      h = canvas.height = canvas.parentElement.offsetHeight || window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    for (let i = 0; i < 50; i++) {
      particles.push({
        x: Math.random() * (w || 1200),
        y: Math.random() * (h || 800),
        vx: (Math.random() - 0.5) * 0.7,
        vy: (Math.random() - 0.5) * 0.7,
        radius: Math.random() * 2 + 1,
        color: Math.random() > 0.4 ? 'rgba(239, 68, 68,' : 'rgba(255, 255, 255,'
      });
    }

    window.addEventListener('mousemove', (e) => {
      mouse.x = e.clientX;
      mouse.y = e.clientY;
      mouse.active = true;
    });

    window.addEventListener('mouseleave', () => {
      mouse.active = false;
    });

    function drawHero() {
      ctx.clearRect(0, 0, w, h);
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const dx = particles[i].x - particles[j].x;
          const dy = particles[i].y - particles[j].y;
          const dist = Math.sqrt(dx * dx + dy * dy);
          if (dist < 120) {
            ctx.strokeStyle = `rgba(239, 68, 68, ${0.25 * (1 - dist / 120)})`;
            ctx.lineWidth = 0.8;
            ctx.beginPath();
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(particles[j].x, particles[j].y);
            ctx.stroke();
          }
        }
      }
      particles.forEach(p => {
        p.x += p.vx;
        p.y += p.vy;
        if (p.x < 0 || p.x > w) p.vx *= -1;
        if (p.y < 0 || p.y > h) p.vy *= -1;

        if (mouse.active) {
          const mdx = p.x - mouse.x;
          const mdy = p.y - mouse.y;
          const mdist = Math.sqrt(mdx * mdx + mdy * mdy);
          if (mdist < 150) {
            p.x += (mdx / mdist) * 2;
            p.y += (mdy / mdist) * 2;
          }
        }

        ctx.fillStyle = p.color + '0.75)';
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fill();
      });
      requestAnimationFrame(drawHero);
    }
    drawHero();
  })();

  // Nexus 3D Canvas
  (function initNexusCanvas() {
    const canvas = document.getElementById('nexus-particle-canvas');
    const stage = document.getElementById('why-admantra');
    if (!canvas || !stage) return;
    const ctx = canvas.getContext('2d');
    let particles = [];
    let w, h;
    let mouse = { x: -1000, y: -1000, active: false };

    function resize() {
      w = canvas.width = canvas.parentElement.offsetWidth;
      h = canvas.height = canvas.parentElement.offsetHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    for (let i = 0; i < 45; i++) {
      particles.push({
        x: Math.random() * (w || 1000),
        y: Math.random() * (h || 600),
        vx: (Math.random() - 0.5) * 0.8,
        vy: (Math.random() - 0.5) * 0.8,
        radius: Math.random() * 2 + 1,
        color: Math.random() > 0.4 ? 'rgba(239, 68, 68,' : 'rgba(255, 255, 255,'
      });
    }

    stage.addEventListener('mousemove', (e) => {
      const rect = stage.getBoundingClientRect();
      mouse.x = e.clientX - rect.left;
      mouse.y = e.clientY - rect.top;
      mouse.active = true;

      const stageEl = document.getElementById('nexus-stage');
      if (stageEl) {
        const cx = rect.width / 2;
        const cy = rect.height / 2;
        const rotX = ((mouse.y - cy) / cy) * -6;
        const rotY = ((mouse.x - cx) / cx) * 6;
        stageEl.style.transform = `rotateX(${rotX}deg) rotateY(${rotY}deg)`;
      }
    });

    stage.addEventListener('mouseleave', () => {
      mouse.active = false;
      const stageEl = document.getElementById('nexus-stage');
      if (stageEl) stageEl.style.transform = 'rotateX(0deg) rotateY(0deg)';
    });

    function draw() {
      ctx.clearRect(0, 0, w, h);
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const dx = particles[i].x - particles[j].x;
          const dy = particles[i].y - particles[j].y;
          const dist = Math.sqrt(dx * dx + dy * dy);
          if (dist < 110) {
            ctx.strokeStyle = `rgba(239, 68, 68, ${0.25 * (1 - dist / 110)})`;
            ctx.lineWidth = 0.8;
            ctx.beginPath();
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(particles[j].x, particles[j].y);
            ctx.stroke();
          }
        }
      }
      particles.forEach(p => {
        p.x += p.vx;
        p.y += p.vy;
        if (p.x < 0 || p.x > w) p.vx *= -1;
        if (p.y < 0 || p.y > h) p.vy *= -1;

        if (mouse.active) {
          const mdx = p.x - mouse.x;
          const mdy = p.y - mouse.y;
          const mdist = Math.sqrt(mdx * mdx + mdy * mdy);
          if (mdist < 140) {
            p.x += (mdx / mdist) * 2;
            p.y += (mdy / mdist) * 2;
          }
        }

        ctx.fillStyle = p.color + '0.8)';
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fill();
      });
      requestAnimationFrame(draw);
    }
    draw();
  })();

  // Accordion Interaction
  (function initAccordion() {
    const track = document.getElementById('empower-accordion');
    if (!track) return;
    const panels = track.querySelectorAll('.accordion-panel');

    let rAF = null;
    function activatePanel(targetPanel) {
      if (!targetPanel || targetPanel.classList.contains('active')) return;
      if (rAF) cancelAnimationFrame(rAF);
      rAF = requestAnimationFrame(() => {
        panels.forEach(p => {
          if (p === targetPanel) {
            p.classList.add('active');
          } else {
            p.classList.remove('active');
          }
        });
      });
    }

    panels.forEach(panel => {
      panel.addEventListener('mouseenter', () => activatePanel(panel));
      panel.addEventListener('click', () => activatePanel(panel));
    });
  })();

  // Protocol Sequential 5-Step Engine
  (function initProtocolEngine() {
    const container = document.getElementById('protocol-engine');
    if (!container) return;
    
    const cols = container.querySelectorAll('.protocol-step-col');
    const progressBar = document.getElementById('protocol-progress-bar');
    const liveHud = document.getElementById('protocol-live-hud');
    
    const hudMessages = [
      'STAGE 01: DISCOVER // UNIT ECONOMICS AUDIT & MARKET POSITIONING',
      'STAGE 02: STRATEGIZE // CAC/LTV CALIBRATION & HIGH-TICKET BLUEPRINT',
      'STAGE 03: CREATE // HIGH-HOOK ASSETS & DISRUPTIVE RETENTION ENGINES',
      'STAGE 04: EXECUTE // OMNICHANNEL DEPLOYMENT & AGGRESSIVE AD BUDGET PACING',
      'STAGE 05: OPTIMIZE // ATTRIBUTION TUNING, LLM CITATIONS & VALUATION GROWTH'
    ];

    let currentStep = 1;
    let autoTimer = null;
    let isPaused = false;

    function setActiveStep(stepNum) {
      currentStep = stepNum;
      if (progressBar) {
        const pct = ((stepNum - 1) / (cols.length - 1)) * 100;
        progressBar.style.width = `${Math.max(15, pct)}%`;
      }

      cols.forEach((col, idx) => {
        const node = col.querySelector('.step-node-bubble');
        const card = col.querySelector('.protocol-step-card');
        const badge = col.querySelector('.node-status-badge');
        const stepIndex = idx + 1;

        if (stepIndex === stepNum) {
          node.classList.add('active-node');
          card.classList.add('active-step');
          if (badge) badge.classList.remove('hidden');
        } else {
          node.classList.remove('active-node');
          card.classList.remove('active-step');
          if (badge) badge.classList.add('hidden');
        }
      });

      if (liveHud && hudMessages[stepNum - 1]) {
        liveHud.innerHTML = `<span class="text-red-400 font-bold">PROTOCOL ENGINE:</span> ${hudMessages[stepNum - 1]}`;
      }
    }

    function startAutoCycle() {
      if (autoTimer) clearInterval(autoTimer);
      autoTimer = setInterval(() => {
        if (!isPaused) {
          let next = currentStep + 1;
          if (next > 5) next = 1;
          setActiveStep(next);
        }
      }, 3200);
    }

    cols.forEach(col => {
      col.addEventListener('mouseenter', () => {
        isPaused = true;
        const s = parseInt(col.getAttribute('data-step'), 10);
        if (s) setActiveStep(s);
      });
      col.addEventListener('mouseleave', () => {
        isPaused = false;
      });
      col.addEventListener('click', () => {
        const s = parseInt(col.getAttribute('data-step'), 10);
        if (s) setActiveStep(s);
      });
    });

    startAutoCycle();
  })();

  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  // ADMANTRA ULTRA-LUXURY VOLUMETRIC FLUID SILK & OPTICAL AURA ENGINE
  (function initLuxuryHeroCanvas() {
    const canvas = document.getElementById('luxury-hero-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let w = 0, h = 0;
    let time = 0;
    const mouse = { x: -1000, y: -1000, targetX: 0, targetY: 0, currentX: 0, currentY: 0 };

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

    // Smooth Mouse Physics
    window.addEventListener('mousemove', (e) => {
      const rect = canvas.getBoundingClientRect();
      mouse.targetX = (e.clientX - rect.left - w / 2) / (w / 2);
      mouse.targetY = (e.clientY - rect.top - h / 2) / (h / 2);
    });

    window.addEventListener('mouseleave', () => {
      mouse.targetX = 0;
      mouse.targetY = 0;
    });

    // 60 Luminous Micro Embers / Cinematic Bokeh Dust (Graceful & Elegant)
    const dustCount = 55;
    const dust = [];
    for (let i = 0; i < dustCount; i++) {
      dust.push({
        x: Math.random() * 1600,
        y: Math.random() * 900,
        size: Math.random() * 1.8 + 0.6,
        speedY: -(Math.random() * 0.25 + 0.08),
        speedX: (Math.random() - 0.5) * 0.15,
        alpha: Math.random() * 0.5 + 0.2,
        phase: Math.random() * Math.PI * 2
      });
    }

    // 5 Continuous Undulating Silk Ribbon Streams (Apple/Dolby Luxury Fluid Aesthetic)
    const ribbons = [
      { yBase: 0.38, amp: 85, freq: 0.0018, speed: 0.012, color: 'rgba(239, 68, 68, 0.22)', width: 2.2 },
      { yBase: 0.44, amp: 110, freq: 0.0014, speed: 0.009, color: 'rgba(185, 28, 28, 0.28)', width: 2.8 },
      { yBase: 0.50, amp: 95, freq: 0.0020, speed: 0.014, color: 'rgba(244, 63, 94, 0.20)', width: 1.8 },
      { yBase: 0.56, amp: 125, freq: 0.0012, speed: 0.008, color: 'rgba(153, 27, 27, 0.25)', width: 3.2 },
      { yBase: 0.62, amp: 75, freq: 0.0022, speed: 0.015, color: 'rgba(239, 68, 68, 0.16)', width: 1.5 }
    ];

    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.016;

      // Smooth camera damping
      mouse.currentX += (mouse.targetX - mouse.currentX) * 0.05;
      mouse.currentY += (mouse.targetY - mouse.currentY) * 0.05;

      const parallaxX = mouse.currentX * 35;
      const parallaxY = mouse.currentY * 25;

      // 1. Render Cinematic Floating Bokeh Embers
      for (let d of dust) {
        d.y += d.speedY;
        d.x += d.speedX;
        if (d.y < 0) d.y = h;
        if (d.x < 0) d.x = w;
        if (d.x > w) d.x = 0;

        const pulse = Math.sin(time * 2 + d.phase) * 0.3 + 0.7;
        const dAlpha = d.alpha * pulse;

        ctx.fillStyle = `rgba(255, 255, 255, ${dAlpha * 0.6})`;
        ctx.beginPath();
        ctx.arc(d.x + parallaxX * 0.3, d.y + parallaxY * 0.3, d.size, 0, Math.PI * 2);
        ctx.fill();
      }

      // 2. Render Volumetric Organic Fluid Silk Waves across Full Screen
      for (let rIdx = 0; rIdx < ribbons.length; rIdx++) {
        const r = ribbons[rIdx];
        const baseY = h * r.yBase + parallaxY * (0.8 + rIdx * 0.2);

        ctx.beginPath();
        const step = 8;
        for (let x = 0; x <= w + step; x += step) {
          // Complex harmonic fluid wave formula
          const wave1 = Math.sin(x * r.freq + time * r.speed * 60 + rIdx) * r.amp;
          const wave2 = Math.cos(x * r.freq * 1.8 - time * r.speed * 40) * (r.amp * 0.45);
          const y = baseY + wave1 + wave2;

          if (x === 0) ctx.moveTo(x, y);
          else ctx.lineTo(x, y);
        }

        ctx.strokeStyle = r.color;
        ctx.lineWidth = r.width;
        ctx.stroke();

        // Subtle Volumetric Gradient Fill below wave for physical depth
        ctx.lineTo(w, h);
        ctx.lineTo(0, h);
        ctx.closePath();

        const grad = ctx.createLinearGradient(0, baseY - r.amp, 0, h);
        grad.addColorStop(0, r.color.replace(/[\d\.]+\)$/, '0.04)'));
        grad.addColorStop(1, 'transparent');
        ctx.fillStyle = grad;
        ctx.fill();
      }

      // 3. Central Ambient Lighting Aura (Backlighting the Trademark Logo)
      const cx = w / 2 + parallaxX;
      const cy = h * 0.45 + parallaxY;
      const auraPulse = Math.sin(time * 1.8) * 0.08 + 1;

      const aura = ctx.createRadialGradient(cx, cy, 30, cx, cy, Math.min(w, h) * 0.42 * auraPulse);
      aura.addColorStop(0, 'rgba(239, 68, 68, 0.16)');
      aura.addColorStop(0.5, 'rgba(185, 28, 28, 0.05)');
      aura.addColorStop(1, 'transparent');
      ctx.fillStyle = aura;
      ctx.beginPath();
      ctx.arc(cx, cy, Math.min(w, h) * 0.42 * auraPulse, 0, Math.PI * 2);
      ctx.fill();

      // Soft Anamorphic Horizontal Glow Beam (Luxury Cinema Aperture)
      const beamGrad = ctx.createLinearGradient(cx - w * 0.45, cy, cx + w * 0.45, cy);
      beamGrad.addColorStop(0, 'transparent');
      beamGrad.addColorStop(0.35, 'rgba(239, 68, 68, 0.06)');
      beamGrad.addColorStop(0.5, 'rgba(255, 255, 255, 0.12)');
      beamGrad.addColorStop(0.65, 'rgba(239, 68, 68, 0.06)');
      beamGrad.addColorStop(1, 'transparent');

      ctx.fillStyle = beamGrad;
      ctx.fillRect(cx - w * 0.45, cy - 1, w * 0.9, 2);

      requestAnimationFrame(render);
    }

    render();
  })();

  // Mobile Hero Service Interactive Selector
  (function() {
    const services = [
      { num: '01', title: 'Website Development', tagline: 'High-speed web ecosystems engineered to convert', link: '<?php echo esc_url( home_url( "/#services" ) ); ?>' },
      { num: '02', title: 'Ad Commercials', tagline: 'High-impact cinematic video shoots for conversion', link: '<?php echo esc_url( home_url( "/#services" ) ); ?>' },
      { num: '03', title: 'Photoshoot', tagline: 'Editorial & product imagery built for authority', link: '<?php echo esc_url( home_url( "/#services" ) ); ?>' },
      { num: '04', title: 'Personal Branding', tagline: 'Executive positioning & thought leadership assets', link: '<?php echo esc_url( home_url( "/#services" ) ); ?>' },
      { num: '05', title: 'Performance Ads', tagline: 'Full-funnel paid acquisition delivering ROI', link: '<?php echo esc_url( home_url( "/#services" ) ); ?>' },
      { num: '06', title: 'AI Automation', tagline: 'Autonomous agents & custom intelligence workflows', link: '<?php echo esc_url( home_url( "/#services" ) ); ?>' }
    ];

    let currentIndex = 0;
    let autoInterval = null;

    window.selectMobileService = function(index, userTriggered = true) {
      currentIndex = index;
      const data = services[index];
      if (!data) return;

      const numEl = document.getElementById('mobile-svc-num');
      const tagEl = document.getElementById('mobile-svc-tagline');
      const linkEl = document.getElementById('mobile-svc-link');
      const buttons = document.querySelectorAll('.mobile-svc-btn');

      if (numEl) numEl.textContent = data.num;
      if (tagEl) {
        tagEl.style.opacity = '0';
        tagEl.style.transform = 'translateY(4px)';
        setTimeout(() => {
          tagEl.textContent = data.tagline;
          tagEl.style.opacity = '1';
          tagEl.style.transform = 'translateY(0)';
        }, 120);
      }
      if (linkEl) linkEl.href = data.link;

      buttons.forEach((btn, idx) => {
        const dot = btn.querySelector('.indicator-dot');
        const text = btn.querySelector('span:last-child');
        if (idx === index) {
          btn.classList.add('bg-red-950/40', 'border-red-500/50');
          btn.classList.remove('bg-white/[0.04]', 'border-white/10');
          if (dot) {
            dot.classList.add('bg-red-500', 'scale-125');
            dot.classList.remove('bg-white/20');
          }
          if (text) text.classList.add('text-white');
        } else {
          btn.classList.remove('bg-red-950/40', 'border-red-500/50');
          btn.classList.add('bg-white/[0.04]', 'border-white/10');
          if (dot) {
            dot.classList.remove('bg-red-500', 'scale-125');
            dot.classList.add('bg-white/20');
          }
          if (text) text.classList.remove('text-white');
        }
      });

      if (userTriggered && autoInterval) {
        clearInterval(autoInterval);
        autoInterval = null;
      }
    };

    // Auto-cycle every 3.8 seconds if idle
    autoInterval = setInterval(() => {
      currentIndex = (currentIndex + 1) % services.length;
      selectMobileService(currentIndex, false);
    }, 3800);
  })();

  // Mobile Sector Matrix Controller
  (function() {
    const sectors = [
      {
        vector: "01 // VECTOR SECTOR",
        subtitle: "Category Sovereign",
        title: "Founders & Visionary Leaders",
        desc: "Personal authority architectures & category-defining prestige for enterprise leaders.",
        stat: "+240% Authority Reach",
        icon: "person_celebrate",
        img: "https://lh3.googleusercontent.com/aida-public/AB6AXuAcEk-A2Y3k29pTGzaqVcv57-8PrneEC2OUfnlC7tTrZgvmZsu4CUSq1zEtegSO2NlbKEQk-bFizqVUvMjfuMG1cEK48JuGoAkX4NTA-4gDG4uBHBJcZrWa1MRDNTW5Gn5XJuXdsheKX6A7qzVvN1zr9RvkXHkf3qL3tLCTK99STAzujnp1Xnm8FAldcypsK5NyQkOLRaO_W10WPCsrulfuV9uaz3HGsMHyriC0Y3UK"
      },
      {
        vector: "02 // VECTOR SECTOR",
        subtitle: "Direct Acquisition",
        title: "D2C Brands & High-Growth E-Com",
        desc: "Full-funnel commercial production, paid media engineering, and margin optimization.",
        stat: "4.8x ROAS Benchmark",
        icon: "shopping_bag",
        img: "https://lh3.googleusercontent.com/aida-public/AB6AXuCQe55Qn27dY2f8_uWp6hO6e66m8xVw3lS1m5Zt0jA6QpU3i-zQk5K2E9d6_pB1g9y_sK3q-X9cM7l8v6u2O4_y1h8"
      },
      {
        vector: "03 // VECTOR SECTOR",
        subtitle: "Pipeline Velocity",
        title: "Enterprise B2B & Modern SaaS",
        desc: "Precision ABM architectures, founder distribution, and calibrated demand generation.",
        stat: "3.4x Pipeline Velocity",
        icon: "terminal",
        img: "https://lh3.googleusercontent.com/aida-public/AB6AXuCq1pZ0E_7p3rVq4x9k_y2l0s8m7b6n5v4c3x2z1a9s8d7f6g5h4j3k2l1"
      },
      {
        vector: "04 // VECTOR SECTOR",
        subtitle: "Institutional Trust",
        title: "Fintech & Web3 Institutions",
        desc: "Regulatory-compliant authority frameworks, retail liquidity attraction, and institutional trust.",
        stat: "$450M+ Attributed TVL",
        icon: "account_balance",
        img: "https://lh3.googleusercontent.com/aida-public/AB6AXuB2v1w0x9y8z7a6b5c4d3e2f1g0h9i8j7k6l5m4n3o2p1q0r9s8t7u6v5w4"
      },
      {
        vector: "05 // VECTOR SECTOR",
        subtitle: "Clinical Credibility",
        title: "Healthcare, BioTech & Longevity",
        desc: "Scientific narrative synthesis, clinical credibility, and patient journey orchestration.",
        stat: "+180% Patient Acquisition",
        icon: "vital_signs",
        img: "https://lh3.googleusercontent.com/aida-public/AB6AXuAQk3v1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a7b8c9d0e1f2g3h4i5j6k7"
      },
      {
        vector: "06 // VECTOR SECTOR",
        subtitle: "Prestige Retention",
        title: "Hospitality & Boutique Lifestyle",
        desc: "Aesthetic desirability modeling, premium brand equity, and direct reservation dominance.",
        stat: "9.2x Desirability Index",
        icon: "hotel",
        img: "https://lh3.googleusercontent.com/aida-public/AB6AXuAdpA8XVBdbonC0ATXs-eySdk71oUCKa0T0YgFiStM58g4mPAMf7-ZiZ0C10yk7Nd0Lz_cdLO6tJf0p-rtLiUNhwFkbq3EQI1v-Eq6m7zte-BT4OroPFJ3ZBjNeTjqw7WgnS5tBtDfSFT5jtqtRLDlCtMlJ8FHdUBjbsFwg0DPomBWz2dieGPO6gopTdySapF5ENSSW5WcQY3DhxNqmOOpe8Jrptd91b9LPce1rqTEb"
      }
    ];

    window.selectSector = function(index) {
      const data = sectors[index];
      if (!data) return;

      const titleEl = document.getElementById('mobile-sector-title');
      const descEl = document.getElementById('mobile-sector-desc');
      const vectorEl = document.getElementById('mobile-sector-vector');
      const subEl = document.getElementById('mobile-sector-subtitle');
      const statEl = document.getElementById('mobile-sector-stat');
      const iconEl = document.getElementById('mobile-sector-icon');
      const imgEl = document.getElementById('mobile-sector-img');
      const tabs = document.querySelectorAll('.sector-tab-btn');

      if (titleEl) titleEl.textContent = data.title;
      if (descEl) descEl.textContent = data.desc;
      if (vectorEl) vectorEl.textContent = data.vector;
      if (subEl) subEl.textContent = data.subtitle;
      if (statEl) statEl.textContent = data.stat;
      if (iconEl) iconEl.textContent = data.icon;
      if (imgEl && data.img) imgEl.src = data.img;

      tabs.forEach((tab, idx) => {
        const dot = tab.querySelector('.tab-dot');
        if (idx === index) {
          tab.classList.add('bg-red-950/60', 'border-red-500/60', 'text-white');
          tab.classList.remove('bg-white/[0.04]', 'border-white/10', 'text-slate-300');
          if (dot) {
            dot.classList.add('bg-red-500', 'animate-pulse');
            dot.classList.remove('bg-white/20');
          }
        } else {
          tab.classList.remove('bg-red-950/60', 'border-red-500/60', 'text-white');
          tab.classList.add('bg-white/[0.04]', 'border-white/10', 'text-slate-300');
          if (dot) {
            dot.classList.remove('bg-red-500', 'animate-pulse');
            dot.classList.add('bg-white/20');
          }
        }
      });
    };
  })();






























</script>
</body>
</html>
