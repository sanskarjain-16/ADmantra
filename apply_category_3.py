import os
import zipfile
import re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Category 3 Hero Section
old_hero_pattern = r'<section id="hero"[\s\S]*?</section>'

new_hero = '''<section id="hero" class="relative w-full overflow-hidden min-h-screen flex flex-col justify-between items-center bg-[#07070a] pt-24 pb-8 sm:pb-12 select-none">
    <!-- 4K Cinematic Background -->
    <div class="absolute inset-0 z-0 bg-[#07070a] bg-cover bg-center" style="background-image: url('assets/hero-command-center.jpg');">
      <img alt="" role="presentation" class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none opacity-40 scale-100 transition-transform duration-1000 ease-out" src="assets/hero-command-center.jpg" style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; filter: contrast(1.25) brightness(0.7) saturate(1.15);" fetchpriority="high" decoding="sync" onerror="this.style.display='none'">
      <!-- Dark Obsidian & Subtle Crimson Atmosphere -->
      <div class="absolute inset-0 bg-gradient-to-b from-[#07070a]/90 via-[#07070a]/40 to-[#07070a] pointer-events-none"></div>
      <div class="absolute inset-0 bg-radial-gradient pointer-events-none" style="background: radial-gradient(circle at 50% 50%, rgba(239,68,68,0.22) 0%, transparent 75%);"></div>
    </div>

    <!-- FULL-SCREEN 3D EXPONENTIAL GROWTH MATRIX CANVAS -->
    <canvas id="growth-matrix-canvas" class="absolute inset-0 w-full h-full z-10 cursor-grab active:cursor-grabbing"></canvas>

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

# 2. Category 3 Canvas Script: 3D Exponential Growth Matrix & Scaling Vectors
matrix_script = '''
  // ADMANTRA CATEGORY 3: FULL-SCREEN 3D EXPONENTIAL GROWTH MATRIX SCRIPT
  (function initGrowthMatrix() {
    const canvas = document.getElementById('growth-matrix-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let w = 0, h = 0;
    let time = 0;
    const mouse = { x: -1000, y: -1000, isDown: false, prevX: 0, prevY: 0, active: false };
    const camera = { rotX: 0.28, rotY: 0, targetRotX: 0.28, targetRotY: 0 };
    const pulses = [];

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
        camera.targetRotX = Math.max(-0.2, Math.min(0.6, camera.targetRotX));
        mouse.prevX = e.clientX;
        mouse.prevY = e.clientY;
      } else {
        const nx = (mouse.x - w / 2) / (w / 2);
        const ny = (mouse.y - h / 2) / (h / 2);
        camera.targetRotY = nx * 0.35;
        camera.targetRotX = 0.28 - ny * 0.25;
      }
    });

    canvas.parentElement.addEventListener('mouseleave', () => {
      mouse.active = false;
      mouse.isDown = false;
      camera.targetRotY = 0;
      camera.targetRotX = 0.28;
    });

    canvas.addEventListener('click', (e) => {
      const rect = canvas.getBoundingClientRect();
      pulses.push({
        x: e.clientX - rect.left,
        y: e.clientY - rect.top,
        r: 10,
        maxR: Math.max(w, h) * 0.95,
        alpha: 1,
        speed: 26
      });
    });

    // 3D Perspective Projection
    const fov = 460;
    function project(p, cx, cy) {
      const cosX = Math.cos(camera.rotX), sinX = Math.sin(camera.rotX);
      const y1 = p.y * cosX - p.z * sinX;
      const z1 = p.y * sinX + p.z * cosX;

      const cosY = Math.cos(camera.rotY), sinY = Math.sin(camera.rotY);
      const x2 = p.x * cosY + z1 * sinY;
      const z2 = -p.x * sinY + z1 * cosY;

      const dist = z2 + 780;
      const scale = fov / Math.max(70, dist);

      return {
        x: cx + x2 * scale,
        y: cy + y1 * scale,
        scale: scale,
        dist: dist
      };
    }

    // Grid Dimensions
    const cols = 26;
    const rows = 24;
    const spacingX = 65;
    const spacingZ = 65;

    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.02;

      camera.rotX += (camera.targetRotX - camera.rotX) * 0.07;
      camera.rotY += (camera.targetRotY - camera.rotY) * 0.07;

      const cx = w / 2;
      const cy = h * 0.52;

      // 1. Shockwaves
      for (let i = pulses.length - 1; i >= 0; i--) {
        const pl = pulses[i];
        pl.r += pl.speed;
        pl.alpha = Math.max(0, 1 - pl.r / pl.maxR);
        if (pl.alpha <= 0.01) {
          pulses.splice(i, 1);
          continue;
        }
        ctx.strokeStyle = `rgba(239, 68, 68, ${pl.alpha * 0.8})`;
        ctx.lineWidth = 2.5;
        ctx.beginPath();
        ctx.arc(pl.x, pl.y, pl.r, 0, Math.PI * 2);
        ctx.stroke();
      }

      // 2. Generate 3D Exponential Matrix Terrain
      const grid = [];
      for (let r = 0; r < rows; r++) {
        const rowArr = [];
        for (let c = 0; c < cols; c++) {
          const worldX = (c - cols / 2) * spacingX;
          const worldZ = (r - rows / 2) * spacingZ;

          // Exponential curve: center climbs toward viewer & horizon
          const distFromCenter = Math.hypot(worldX, worldZ) / 400;
          const exponentialLift = Math.exp(-distFromCenter * 0.6) * 120;
          const dynamicWave = Math.sin(c * 0.45 - time * 2.2 + r * 0.3) * 25;
          const worldY = 140 - exponentialLift + dynamicWave;

          const proj = project({ x: worldX, y: worldY, z: worldZ }, cx, cy);

          if (mouse.active) {
            const mDist = Math.hypot(proj.x - mouse.x, proj.y - mouse.y);
            if (mDist < 220) {
              const pull = (1 - mDist / 220) * 40;
              proj.y -= pull;
            }
          }

          rowArr.push(proj);
        }
        grid.push(rowArr);
      }

      // 3. Draw Grid Lines (Latitudinal & Longitudinal ROAS Vectors)
      // Columns (Vectors reaching forward to horizon)
      for (let c = 0; c < cols; c++) {
        ctx.beginPath();
        for (let r = 0; r < rows; r++) {
          const p = grid[r][c];
          if (r === 0) ctx.moveTo(p.x, p.y);
          else ctx.lineTo(p.x, p.y);
        }
        const cAlpha = Math.max(0.1, 0.45 - Math.abs(c - cols / 2) / (cols / 2) * 0.35);
        ctx.strokeStyle = (c === Math.floor(cols / 2)) ? 'rgba(239, 68, 68, 0.9)' : `rgba(239, 68, 68, ${cAlpha})`;
        ctx.lineWidth = (c === Math.floor(cols / 2)) ? 2.5 : 1;
        ctx.stroke();
      }

      // Rows (Transverse market tiers)
      for (let r = 0; r < rows; r++) {
        ctx.beginPath();
        for (let c = 0; c < cols; c++) {
          const p = grid[r][c];
          if (c === 0) ctx.moveTo(p.x, p.y);
          else ctx.lineTo(p.x, p.y);
        }
        const depthRatio = r / rows;
        const rAlpha = depthRatio * 0.55;
        ctx.strokeStyle = `rgba(185, 28, 28, ${rAlpha})`;
        ctx.lineWidth = 0.8;
        ctx.stroke();
      }

      // 4. Luminous ROAS Scaling Vectors & Ascending Data Spikes
      for (let c = 3; c < cols - 3; c += 4) {
        const pulseRow = Math.floor((time * 8 + c) % rows);
        const p = grid[pulseRow][c];
        if (p && p.scale > 0) {
          // Vertical Holographic Light Beam
          const beamHeight = 55 * p.scale;
          ctx.strokeStyle = 'rgba(255, 255, 255, 0.85)';
          ctx.lineWidth = 1.6;
          ctx.beginPath();
          ctx.moveTo(p.x, p.y);
          ctx.lineTo(p.x, p.y - beamHeight);
          ctx.stroke();

          // Ruby Head Node
          ctx.fillStyle = '#ef4444';
          ctx.beginPath();
          ctx.arc(p.x, p.y - beamHeight, 4 * p.scale, 0, Math.PI * 2);
          ctx.fill();
        }
      }

      // 5. Central Suspended Admantra Core Crest
      const centerScale = Math.min(1.2, Math.max(0.75, w / 1200));
      ctx.save();
      ctx.translate(cx, cy - 30);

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
        html = re.sub(pat, matrix_script, html, count=1)
        replaced = True
        break

if not replaced:
    html = html.replace('</script>\n</body>', matrix_script + '\n</script>\n</body>')

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(html)
print("Updated index.html with Category 3: 3D Exponential Growth Matrix & Scaling Vectors!")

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
        ftr = re.sub(pat, matrix_script, ftr, count=1)
        ftr_replaced = True
        break

if not ftr_replaced:
    ftr = ftr.replace('</script>\n</body>', matrix_script + '\n</script>\n</body>')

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
