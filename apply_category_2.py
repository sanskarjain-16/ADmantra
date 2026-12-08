import os
import zipfile
import re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Category 2 Hero Section
old_hero_pattern = r'<section id="hero"[\s\S]*?</section>'

new_hero = '''<section id="hero" class="relative w-full overflow-hidden min-h-screen flex flex-col justify-between items-center bg-[#07070a] pt-24 pb-8 sm:pb-12 select-none">
    <!-- 4K Cinematic Background -->
    <div class="absolute inset-0 z-0 bg-[#07070a] bg-cover bg-center" style="background-image: url('assets/hero-command-center.jpg');">
      <img alt="" role="presentation" class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none opacity-40 scale-100 transition-transform duration-1000 ease-out" src="assets/hero-command-center.jpg" style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; filter: contrast(1.25) brightness(0.7) saturate(1.15);" fetchpriority="high" decoding="sync" onerror="this.style.display='none'">
      <!-- Dark Obsidian & Subtle Crimson Atmosphere -->
      <div class="absolute inset-0 bg-gradient-to-b from-[#07070a]/90 via-[#07070a]/40 to-[#07070a] pointer-events-none"></div>
      <div class="absolute inset-0 bg-radial-gradient pointer-events-none" style="background: radial-gradient(circle at 50% 50%, rgba(239,68,68,0.22) 0%, transparent 75%);"></div>
    </div>

    <!-- FULL-SCREEN 3D CINEMATIC FILM & VIDEO WAVEFORM RIVER CANVAS -->
    <canvas id="film-waveform-canvas" class="absolute inset-0 w-full h-full z-10 cursor-grab active:cursor-grabbing"></canvas>

    <!-- INVISIBLE FLEX SPACER (Zero Text Clutter in Center) -->
    <div class="relative z-20 w-full flex-1 pointer-events-none"></div>

    <!-- BOTTOM CENTER: CONTACT US CTA BUTTON -->
    <div class="relative z-20 max-w-5xl mx-auto px-6 text-center w-full pb-6 sm:pb-10 pointer-events-auto">
      <div class="flex items-center justify-center pt-1 pb-3">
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

# 2. Category 2 Canvas Script: 3D Cinematic Film & Video Waveform River
river_script = '''
  // ADMANTRA CATEGORY 2: FULL-SCREEN 3D CINEMATIC FILM & VIDEO WAVEFORM RIVER SCRIPT
  (function initFilmWaveformRiver() {
    const canvas = document.getElementById('film-waveform-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let w = 0, h = 0;
    let time = 0;
    const mouse = { x: -1000, y: -1000, isDown: false, prevX: 0, prevY: 0, active: false };
    const camera = { rotX: 0.18, rotY: 0, targetRotX: 0.18, targetRotY: 0 };
    const ripples = [];

    function resize() {
      w = canvas.width = window.innerWidth;
      h = canvas.height = canvas.parentElement.offsetHeight || window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize);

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
        camera.targetRotX = Math.max(-0.4, Math.min(0.5, camera.targetRotX));
        mouse.prevX = e.clientX;
        mouse.prevY = e.clientY;
      } else {
        const nx = (mouse.x - w / 2) / (w / 2);
        const ny = (mouse.y - h / 2) / (h / 2);
        camera.targetRotY = nx * 0.32;
        camera.targetRotX = 0.18 - ny * 0.22;
      }
    });

    canvas.parentElement.addEventListener('mouseleave', () => {
      mouse.active = false;
      mouse.isDown = false;
      camera.targetRotY = 0;
      camera.targetRotX = 0.18;
    });

    canvas.addEventListener('click', (e) => {
      const rect = canvas.getBoundingClientRect();
      ripples.push({
        x: e.clientX - rect.left,
        y: e.clientY - rect.top,
        r: 10,
        maxR: Math.max(w, h) * 0.9,
        alpha: 1,
        speed: 22
      });
    });

    // 3D Floating Cinematic Dust / Bokeh Particles across entire screen
    const dustCount = 85;
    const dust = [];
    for (let i = 0; i < dustCount; i++) {
      dust.push({
        x: (Math.random() - 0.5) * 1600,
        y: (Math.random() - 0.5) * 900,
        z: (Math.random() - 0.5) * 800,
        size: Math.random() * 2.5 + 1,
        speedY: -(Math.random() * 0.4 + 0.2),
        alpha: Math.random() * 0.7 + 0.3,
        pulseSpeed: Math.random() * 0.03 + 0.02
      });
    }

    const fov = 520;
    function project(p, cx, cy) {
      const cosX = Math.cos(camera.rotX), sinX = Math.sin(camera.rotX);
      const y1 = p.y * cosX - p.z * sinX;
      const z1 = p.y * sinX + p.z * cosX;

      const cosY = Math.cos(camera.rotY), sinY = Math.sin(camera.rotY);
      const x2 = p.x * cosY + z1 * sinY;
      const z2 = -p.x * sinY + z1 * cosY;

      const dist = z2 + 750;
      const scale = fov / Math.max(80, dist);

      return {
        x: cx + x2 * scale,
        y: cy + y1 * scale,
        scale: scale,
        dist: dist
      };
    }

    // Ribbons parameters: 9 continuous undulating 3D film ribbons
    const ribbonCount = 9;
    const pointsPerRibbon = 55;

    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.022;

      camera.rotX += (camera.targetRotX - camera.rotX) * 0.07;
      camera.rotY += (camera.targetRotY - camera.rotY) * 0.07;

      const cx = w / 2;
      const cy = h * 0.48;

      // 1. Draw Shockwave Ripples
      for (let i = ripples.length - 1; i >= 0; i--) {
        const rp = ripples[i];
        rp.r += rp.speed;
        rp.alpha = Math.max(0, 1 - rp.r / rp.maxR);
        if (rp.alpha <= 0.01) {
          ripples.splice(i, 1);
          continue;
        }
        ctx.strokeStyle = `rgba(239, 68, 68, ${rp.alpha * 0.75})`;
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.arc(rp.x, rp.y, rp.r, 0, Math.PI * 2);
        ctx.stroke();
      }

      // 2. Render 3D Cinematic Film Ribbon River
      for (let r = 0; r < ribbonCount; r++) {
        const rOffset = (r - ribbonCount / 2) * 90;
        const colorRatio = r / (ribbonCount - 1);
        const projectedPoints = [];

        for (let i = 0; i < pointsPerRibbon; i++) {
          const progress = i / (pointsPerRibbon - 1);
          const worldX = (progress - 0.5) * 1600;
          
          // Harmonic wave motion: film reel undulating across screen
          const wave1 = Math.sin(progress * 8 - time * 2.2 + r * 0.55) * 75;
          const wave2 = Math.cos(progress * 4 + time * 1.5 + r * 0.4) * 45;
          const worldY = wave1 + wave2 + (rOffset * 0.6);
          const worldZ = (progress - 0.5) * 600 + rOffset * 1.4;

          const proj = project({ x: worldX, y: worldY, z: worldZ }, cx, cy);

          // Mouse distortion
          if (mouse.active) {
            const mDist = Math.hypot(proj.x - mouse.x, proj.y - mouse.y);
            if (mDist < 200) {
              const push = (1 - mDist / 200) * 35;
              proj.y += push;
            }
          }

          projectedPoints.push(proj);
        }

        // Draw Ribbon Path
        ctx.beginPath();
        for (let i = 0; i < projectedPoints.length; i++) {
          const p = projectedPoints[i];
          if (i === 0) ctx.moveTo(p.x, p.y);
          else ctx.lineTo(p.x, p.y);
        }

        const alpha = 0.35 + Math.sin(time + r) * 0.15;
        const strokeColor = r % 2 === 0 ? `rgba(239, 68, 68, ${alpha})` : `rgba(185, 28, 28, ${alpha * 0.8})`;
        ctx.strokeStyle = strokeColor;
        ctx.lineWidth = (r === Math.floor(ribbonCount / 2)) ? 2.5 : 1.4;
        ctx.stroke();

        // Draw 3D Film Cadence Markers (16:9 Cinema Aspect Tickmarks along the main ribbon)
        if (r === Math.floor(ribbonCount / 2) || r === 2 || r === 6) {
          for (let i = 2; i < projectedPoints.length - 2; i += 4) {
            const p = projectedPoints[i];
            const pNext = projectedPoints[i + 1];
            if (!p || !pNext) continue;

            const angle = Math.atan2(pNext.y - p.y, pNext.x - p.x);
            const tickLen = 14 * p.scale;

            ctx.strokeStyle = 'rgba(255, 255, 255, 0.7)';
            ctx.lineWidth = 1.2 * p.scale;
            ctx.beginPath();
            ctx.moveTo(p.x - Math.sin(angle) * tickLen, p.y + Math.cos(angle) * tickLen);
            ctx.lineTo(p.x + Math.sin(angle) * tickLen, p.y - Math.cos(angle) * tickLen);
            ctx.stroke();

            // Luminous Audio Frequency Bead
            ctx.fillStyle = '#ef4444';
            ctx.beginPath();
            ctx.arc(p.x, p.y, 3.2 * p.scale, 0, Math.PI * 2);
            ctx.fill();
          }
        }
      }

      // 3. Floating Volumetric Dust / Film Grain Particles
      for (let d of dust) {
        d.y += d.speedY;
        if (d.y < -450) d.y = 450;

        const proj = project(d, cx, cy);
        if (proj.scale <= 0) continue;

        const pAlpha = d.alpha * Math.min(1, Math.max(0.1, (1100 - proj.dist) / 600));
        ctx.fillStyle = `rgba(255, 255, 255, ${pAlpha * 0.75})`;
        ctx.beginPath();
        ctx.arc(proj.x, proj.y, d.size * proj.scale, 0, Math.PI * 2);
        ctx.fill();
      }

      // 4. Central Suspended Admantra Core Crest
      const centerScale = Math.min(1.2, Math.max(0.75, w / 1200));
      ctx.save();
      ctx.translate(cx, cy);

      // Rotating Gimbal Reticle Brackets
      ctx.strokeStyle = 'rgba(239, 68, 68, 0.55)';
      ctx.lineWidth = 1.4;
      const bSize = 65 * centerScale;
      const corner = 16 * centerScale;

      ctx.beginPath(); ctx.moveTo(-bSize, -bSize + corner); ctx.lineTo(-bSize, -bSize); ctx.lineTo(-bSize + corner, -bSize); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(bSize, -bSize + corner); ctx.lineTo(bSize, -bSize); ctx.lineTo(bSize - corner, -bSize); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(-bSize, bSize - corner); ctx.lineTo(-bSize, bSize); ctx.lineTo(-bSize + corner, bSize); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(bSize, bSize - corner); ctx.lineTo(bSize, bSize); ctx.lineTo(bSize - corner, bSize); ctx.stroke();

      // Brand Geometric 'A' Crest
      ctx.fillStyle = '#ffffff';
      ctx.shadowColor = '#ef4444';
      ctx.shadowBlur = 25 * centerScale;

      ctx.beginPath();
      ctx.moveTo(0, -20 * centerScale);
      ctx.lineTo(16 * centerScale, 16 * centerScale);
      ctx.lineTo(8 * centerScale, 16 * centerScale);
      ctx.lineTo(0, -2 * centerScale);
      ctx.lineTo(-8 * centerScale, 16 * centerScale);
      ctx.lineTo(-16 * centerScale, 16 * centerScale);
      ctx.closePath();
      ctx.fill();

      // Red Accent Bar
      ctx.strokeStyle = '#ef4444';
      ctx.lineWidth = 2.4 * centerScale;
      ctx.beginPath();
      ctx.moveTo(-11 * centerScale, 8 * centerScale);
      ctx.lineTo(11 * centerScale, 8 * centerScale);
      ctx.stroke();

      ctx.restore();

      requestAnimationFrame(render);
    }

    render();
  })();
'''

patterns_to_replace = [
    r'// ADMANTRA CATEGORY 1: FULL-SCREEN 3D GLOBAL MEDIA NEURAL SUPER-GRID SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 2: FULL-SCREEN 3D CINEMATIC FILM & VIDEO WAVEFORM RIVER SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 3: FULL-SCREEN 3D EXPONENTIAL GROWTH MATRIX SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA DIRECTION 3: FULL-SCREEN 3D CINEMA APERTURE IRIS & ANAMORPHIC LIGHT ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA DIRECTION 2: FULL-SCREEN VOLUMETRIC CRIMSON OCEAN & GRAVITY WAVES[\s\S]*?\}\)\(\);',
    r'// ADMANTRA DIRECTION 1: 3D KINETIC OBSIDIAN GLASS MONOLITH & FERROFLUID CORE[\s\S]*?\}\)\(\);',
    r'// MOTIONSITES INTERACTIVE 3D PARALLAX SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA OPTION 2B: 3D OBSIDIAN MIRROR RUNWAY SCRIPT[\s\S]*?\}\)\(\);'
]

replaced = False
for pat in patterns_to_replace:
    if re.search(pat, html):
        html = re.sub(pat, river_script, html, count=1)
        replaced = True
        break

if not replaced:
    html = html.replace('</script>\n</body>', river_script + '\n</script>\n</body>')

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(html)
print("Updated index.html with Category 2: 3D Cinematic Film & Video Waveform River!")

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
        ftr = re.sub(pat, river_script, ftr, count=1)
        ftr_replaced = True
        break

if not ftr_replaced:
    ftr = ftr.replace('</script>\n</body>', river_script + '\n</script>\n</body>')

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
