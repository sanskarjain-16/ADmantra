import os
import zipfile
import re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Category 4 Hero Section
old_hero_pattern = r'<section id="hero"[\s\S]*?</section>'

new_hero = '''<section id="hero" class="relative w-full overflow-hidden min-h-screen flex flex-col justify-between items-center bg-[#07070a] pt-24 pb-8 sm:pb-12 select-none">
    <!-- 4K Cinematic Background -->
    <div class="absolute inset-0 z-0 bg-[#07070a] bg-cover bg-center" style="background-image: url('assets/hero-command-center.jpg');">
      <img alt="" role="presentation" class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none opacity-40 scale-100 transition-transform duration-1000 ease-out" src="assets/hero-command-center.jpg" style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; filter: contrast(1.25) brightness(0.7) saturate(1.15);" fetchpriority="high" decoding="sync" onerror="this.style.display='none'">
      <!-- Dark Obsidian & Subtle Crimson Atmosphere -->
      <div class="absolute inset-0 bg-gradient-to-b from-[#07070a]/90 via-[#07070a]/40 to-[#07070a] pointer-events-none"></div>
      <div class="absolute inset-0 bg-radial-gradient pointer-events-none" style="background: radial-gradient(circle at 50% 50%, rgba(239,68,68,0.25) 0%, transparent 75%);"></div>
    </div>

    <!-- FULL-SCREEN 3D QUANTUM ACCELERATOR & PARTICLE VORTEX CANVAS -->
    <canvas id="quantum-vortex-canvas" class="absolute inset-0 w-full h-full z-10 cursor-grab active:cursor-grabbing"></canvas>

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

# 2. Category 4 Canvas Script: 3D Quantum Accelerator & Particle Vortex
vortex_script = '''
  // ADMANTRA CATEGORY 4: FULL-SCREEN 3D QUANTUM ACCELERATOR & PARTICLE VORTEX SCRIPT
  (function initQuantumVortex() {
    const canvas = document.getElementById('quantum-vortex-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let w = 0, h = 0;
    let time = 0;
    const mouse = { x: -1000, y: -1000, isDown: false, prevX: 0, prevY: 0, active: false };
    const camera = { rotX: 0.22, rotY: 0, targetRotX: 0.22, targetRotY: 0 };
    const shockwaves = [];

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
        camera.targetRotX = Math.max(-0.4, Math.min(0.6, camera.targetRotX));
        mouse.prevX = e.clientX;
        mouse.prevY = e.clientY;
      } else {
        const nx = (mouse.x - w / 2) / (w / 2);
        const ny = (mouse.y - h / 2) / (h / 2);
        camera.targetRotY = nx * 0.4;
        camera.targetRotX = 0.22 - ny * 0.25;
      }
    });

    canvas.parentElement.addEventListener('mouseleave', () => {
      mouse.active = false;
      mouse.isDown = false;
      camera.targetRotY = 0;
      camera.targetRotX = 0.22;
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

    // 3D Perspective Projection
    const fov = 480;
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

    // 1,200 High-Speed Volumetric Quantum Particles
    const particleCount = 1200;
    const particles = [];
    for (let i = 0; i < particleCount; i++) {
      const ringRadius = Math.pow(Math.random(), 0.65) * 850 + 60;
      const theta = Math.random() * Math.PI * 2;
      particles.push({
        radius: ringRadius,
        theta: theta,
        y: (Math.random() - 0.5) * 220,
        speed: (Math.random() * 0.015 + 0.006) * (ringRadius > 350 ? 0.6 : 1.2),
        size: Math.random() * 2.2 + 0.8,
        isWhite: Math.random() < 0.2,
        phase: Math.random() * Math.PI * 2
      });
    }

    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.02;

      camera.rotX += (camera.targetRotX - camera.rotX) * 0.07;
      camera.rotY += (camera.targetRotY - camera.rotY) * 0.07;

      const cx = w / 2;
      const cy = h * 0.48;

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

      // 2. Render Quantum Particles
      for (let i = 0; i < particleCount; i++) {
        const p = particles[i];
        p.theta += p.speed;

        // Spiral undulating wave
        const waveY = p.y + Math.sin(time * 3 + p.phase) * 25;
        const worldX = Math.cos(p.theta) * p.radius;
        const worldZ = Math.sin(p.theta) * p.radius;

        const proj = project({ x: worldX, y: waveY, z: worldZ }, cx, cy);
        if (proj.scale <= 0) continue;

        // Mouse Gravitational Deflection
        if (mouse.active) {
          const mDist = Math.hypot(proj.x - mouse.x, proj.y - mouse.y);
          if (mDist < 220) {
            const pull = (1 - mDist / 220) * 35;
            proj.x += ((mouse.x - proj.x) / mDist) * pull;
            proj.y += ((mouse.y - proj.y) / mDist) * pull;
          }
        }

        const depthAlpha = Math.min(1, Math.max(0.12, (1200 - proj.dist) / 700));
        const color = p.isWhite ? `rgba(255, 255, 255, ${depthAlpha * 0.9})` : `rgba(239, 68, 68, ${depthAlpha * 0.75})`;

        ctx.fillStyle = color;
        ctx.beginPath();
        ctx.arc(proj.x, proj.y, p.size * proj.scale, 0, Math.PI * 2);
        ctx.fill();

        // High-Speed Motion Blur Trails on inner particles
        if (p.radius < 320 && i % 4 === 0) {
          const prevTheta = p.theta - p.speed * 2.5;
          const prevProj = project({
            x: Math.cos(prevTheta) * p.radius,
            y: waveY,
            z: Math.sin(prevTheta) * p.radius
          }, cx, cy);

          ctx.strokeStyle = `rgba(239, 68, 68, ${depthAlpha * 0.4})`;
          ctx.lineWidth = 1 * proj.scale;
          ctx.beginPath();
          ctx.moveTo(prevProj.x, prevProj.y);
          ctx.lineTo(proj.x, proj.y);
          ctx.stroke();
        }
      }

      // 3. Central Suspended Admantra Core Crest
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
        html = re.sub(pat, vortex_script, html, count=1)
        replaced = True
        break

if not replaced:
    html = html.replace('</script>\n</body>', vortex_script + '\n</script>\n</body>')

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(html)
print("Updated index.html with Category 4: 3D Quantum Accelerator & Particle Vortex!")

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
        ftr = re.sub(pat, vortex_script, ftr, count=1)
        ftr_replaced = True
        break

if not ftr_replaced:
    ftr = ftr.replace('</script>\n</body>', vortex_script + '\n</script>\n</body>')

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
