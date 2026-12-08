import os
import zipfile
import re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Redesign Hero Section: 100% Pure Luxury, Zero "Game/Arcade" Tropes
old_hero_pattern = r'<section id="hero"[\s\S]*?</section>'

new_hero = '''<section id="hero" class="relative w-full overflow-hidden min-h-screen flex flex-col justify-between items-center bg-[#050508] pt-24 pb-10 sm:pb-14 select-none">
    <!-- Cinematic 4K Background & Atmospheric Vignette -->
    <div class="absolute inset-0 z-0 bg-[#050508]">
      <!-- Deep Luxury Obsidian & Volumetric Crimson Atmosphere -->
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(220,38,38,0.18)_0%,rgba(5,5,8,0.92)_65%,#050508_100%)] pointer-events-none"></div>
      <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[550px] bg-red-600/12 rounded-full blur-[160px] pointer-events-none"></div>
    </div>

    <!-- FULL-SCREEN LUXURY VOLUMETRIC FLUID SILK & OPTICAL CORE CANVAS -->
    <canvas id="luxury-hero-canvas" class="absolute inset-0 w-full h-full z-10 cursor-default"></canvas>

    <!-- TOP/CENTERPIECE: FLOATING TRADEMARK LOGO WITH CINEMATIC LIGHTING -->
    <div class="relative z-20 flex-1 flex flex-col items-center justify-center w-full px-6 pointer-events-none my-auto">
      <div class="relative flex flex-col items-center group pointer-events-auto">
        <!-- Diffuse Luxury Ruby Ambient Glow -->
        <div class="absolute -inset-16 bg-gradient-to-r from-red-600/25 via-rose-600/20 to-red-800/25 rounded-full blur-[70px] pointer-events-none opacity-80 transition-opacity duration-700"></div>
        
        <!-- Trademark Logo Image (Pristine, High-Resolution, No Game Boxes) -->
        <div class="relative z-10 transition-transform duration-700 ease-out hover:scale-105">
          <img src="assets/logo-dark-mode.png" alt="Admantra Media" class="h-14 sm:h-18 md:h-22 lg:h-24 w-auto object-contain drop-shadow-[0_15px_35px_rgba(0,0,0,0.9)]" style="filter: drop-shadow(0 0 45px rgba(239,68,68,0.45));" decoding="sync" fetchpriority="high">
        </div>

        <!-- Luxury Editorial Subtitle / Agency Positioning -->
        <div class="relative z-10 mt-6 flex items-center gap-3">
          <span class="h-[1px] w-8 sm:w-12 bg-gradient-to-r from-transparent to-red-500/60"></span>
          <p class="text-[11px] sm:text-xs md:text-sm font-medium tracking-[0.28em] uppercase text-slate-300">
            Digital Agency &bull; Production &bull; Intelligence
          </p>
          <span class="h-[1px] w-8 sm:w-12 bg-gradient-to-l from-transparent to-red-500/60"></span>
        </div>
      </div>
    </div>

    <!-- REFINED EDITORIAL SERVICES BAR (ELEGANT LUXURY ARCHITECTURE) -->
    <div class="relative z-20 w-full max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 pointer-events-auto pb-4">
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4 border-t border-white/10 pt-6">
        
        <!-- Service 01 -->
        <a href="#services" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">01</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Website Development
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 02 -->
        <a href="#services" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">02</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Ad Video Shoot & Commercials
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 03 -->
        <a href="#services" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">03</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Product & Editorial Photoshoot
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 04 -->
        <a href="#services" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">04</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Personal Branding & Authority
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 05 -->
        <a href="#services" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">05</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Performance Marketing & Demand
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 06 -->
        <a href="#services" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">06</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            AI Automation & Solutions
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

      </div>
    </div>

    <!-- BOTTOM CENTER: LUXURY CTA BUTTON -->
    <div class="relative z-20 max-w-5xl mx-auto px-6 text-center w-full pt-4 pointer-events-auto">
      <div class="flex items-center justify-center">
        <a href="#contact" class="cta-glow group relative inline-flex items-center gap-3 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white px-9 py-4 rounded-xl font-bold text-sm sm:text-base hover:-translate-y-0.5 active:scale-98 transition-all duration-300 border border-red-400/50 shadow-[0_4px_30px_rgba(239,68,68,0.5)] hover:shadow-[0_4px_45px_rgba(239,68,68,0.85)] overflow-hidden tracking-wide">
          <span class="relative z-10 flex items-center gap-2">
            <span>Contact Us</span>
            <span class="material-symbols-outlined text-[19px] group-hover:translate-x-1 transition-transform duration-300">arrow_forward</span>
          </span>
          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out pointer-events-none"></div>
        </a>
      </div>
    </div>
  </section>'''

html = re.sub(old_hero_pattern, new_hero, html)

# 2. Ultra-Luxury 3D Fluid Silk & Optical Refraction Canvas (Zero video game elements)
luxury_canvas_script = '''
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
'''

patterns_to_replace = [
    r'// ADMANTRA ULTRA-LUXURY VOLUMETRIC FLUID SILK & OPTICAL AURA ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CINEMA APERTURE & DYNAMIC MOVING HEADINGS ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CINEMA APERTURE & DYNAMIC BORDERLESS HEADINGS ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CINEMA APERTURE & HIGH-VOLTAGE HOLOGRAPHIC SERVICE HUD ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA OPTION B: 3D ANAMORPHIC CINEMA APERTURE & INTERACTIVE SERVICE HEADINGS[\s\S]*?\}\)\(\);',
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
        html = re.sub(pat, lambda m: luxury_canvas_script, html, count=1)
        replaced = True
        break

if not replaced:
    html = html.replace('</script>\n</body>', luxury_canvas_script + '\n</script>\n</body>')

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(html)
print("Updated index.html with Ultra-Luxury Premium Aesthetic!")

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

with open('admantra-theme/footer.php', 'r', encoding='utf-8') as f:
    ftr = f.read()

ftr_replaced = False
for pat in patterns_to_replace:
    if re.search(pat, ftr):
        ftr = re.sub(pat, lambda m: luxury_canvas_script, ftr, count=1)
        ftr_replaced = True
        break

if not ftr_replaced:
    ftr = ftr.replace('</script>\n</body>', luxury_canvas_script + '\n</script>\n</body>')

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
