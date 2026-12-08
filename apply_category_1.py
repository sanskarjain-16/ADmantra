import os
import zipfile
import re

with open('index.html', 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Replace Hero Section with Category 1: 3D Global Media Neural Super-Grid
old_hero_pattern = r'<section id="hero"[\s\S]*?</section>'

new_hero = '''<section id="hero" class="relative w-full overflow-hidden min-h-screen flex flex-col justify-between items-center bg-[#07070a] pt-24 pb-8 sm:pb-12 select-none">
    <!-- 4K Cinematic Background -->
    <div class="absolute inset-0 z-0 bg-[#07070a] bg-cover bg-center" style="background-image: url('assets/hero-command-center.jpg');">
      <img alt="" role="presentation" class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none opacity-40 scale-100 transition-transform duration-1000 ease-out" src="assets/hero-command-center.jpg" style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; filter: contrast(1.25) brightness(0.7) saturate(1.15);" fetchpriority="high" decoding="sync" onerror="this.style.display='none'">
      <!-- Dark Obsidian & Subtle Crimson Atmosphere -->
      <div class="absolute inset-0 bg-gradient-to-b from-[#07070a]/90 via-[#07070a]/40 to-[#07070a] pointer-events-none"></div>
      <div class="absolute inset-0 bg-radial-gradient pointer-events-none" style="background: radial-gradient(circle at 50% 50%, rgba(239,68,68,0.2) 0%, transparent 75%);"></div>
    </div>

    <!-- FULL-SCREEN 3D GLOBAL MEDIA NEURAL SUPER-GRID CANVAS -->
    <canvas id="neural-grid-canvas" class="absolute inset-0 w-full h-full z-10 cursor-grab active:cursor-grabbing"></canvas>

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

# 2. Category 1: Full-Screen 3D Global Media Neural Super-Grid Script
grid_script = '''
  // ADMANTRA CATEGORY 1: FULL-SCREEN 3D GLOBAL MEDIA NEURAL SUPER-GRID SCRIPT
  (function initNeuralSuperGrid() {
    const canvas = document.getElementById('neural-grid-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let w = 0, h = 0;
    let time = 0;
    const mouse = { x: -1000, y: -1000, isDown: false, prevX: 0, prevY: 0, active: false };
    const camera = { rotX: 0.12, rotY: 0, targetRotX: 0.12, targetRotY: 0 };
    const shockwaves = [];

    function resize() {
      w = canvas.width = window.innerWidth;
      h = canvas.height = canvas.parentElement.offsetHeight || window.innerHeight;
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
        camera.targetRotX = Math.max(-0.5, Math.min(0.5, camera.targetRotX));
        mouse.prevX = e.clientX;
        mouse.prevY = e.clientY;
      } else {
        const nx = (mouse.x - w / 2) / (w / 2);
        const ny = (mouse.y - h / 2) / (h / 2);
        camera.targetRotY = nx * 0.38;
        camera.targetRotX = 0.12 - ny * 0.28;
      }
    });

    canvas.parentElement.addEventListener('mouseleave', () => {
      mouse.active = false;
      mouse.isDown = false;
      camera.targetRotY = 0;
      camera.targetRotX = 0.12;
    });

    // Click: Full-Screen Electric Network Pulse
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

    // Generate 3D Neural Super-Grid Nodes across full spatial volume
    const nodes = [];
    const nodeCount = 140;
    const boundsX = 1400;
    const boundsY = 850;
    const boundsZ = 900;

    for (let i = 0; i < nodeCount; i++) {
      nodes.push({
        baseX: (Math.random() - 0.5) * boundsX,
        baseY: (Math.random() - 0.5) * boundsY,
        baseZ: (Math.random() - 0.5) * boundsZ,
        x: 0, y: 0, z: 0,
        vx: (Math.random() - 0.5) * 0.8,
        vy: (Math.random() - 0.5) * 0.8,
        vz: (Math.random() - 0.5) * 0.8,
        size: Math.random() * 2.8 + 1.4,
        isMajorHub: (i % 9 === 0), // Key Agency Data Hubs
        hubType: ['AI_LLM', '4K_MEDIA', 'WEBGL_3D', 'ROAS_SCALE', 'STUDIO_8K'][i % 5],
        phase: Math.random() * Math.PI * 2
      });
    }

    // High-Speed Data Photons traveling along connections
    const photons = [];
    for (let p = 0; p < 45; p++) {
      photons.push({
        n1: Math.floor(Math.random() * nodeCount),
        n2: Math.floor(Math.random() * nodeCount),
        t: Math.random(),
        speed: Math.random() * 0.015 + 0.008
      });
    }

    // 3D Perspective Projection
    const fov = 480;
    function project(p, cx, cy) {
      // Rotate around X (pitch)
      const cosX = Math.cos(camera.rotX), sinX = Math.sin(camera.rotX);
      const y1 = p.y * cosX - p.z * sinX;
      const z1 = p.y * sinX + p.z * cosX;

      // Rotate around Y (yaw)
      const cosY = Math.cos(camera.rotY), sinY = Math.sin(camera.rotY);
      const x2 = p.x * cosY + z1 * sinY;
      const z2 = -p.x * sinY + z1 * cosY;

      const dist = z2 + 820;
      const scale = fov / Math.max(100, dist);

      return {
        x: cx + x2 * scale,
        y: cy + y1 * scale,
        scale: scale,
        depth: dist,
        rawZ: z2
      };
    }

    // Render Loop
    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.018;

      camera.rotX += (camera.targetRotX - camera.rotX) * 0.07;
      camera.rotY += (camera.targetRotY - camera.rotY) * 0.07;

      const cx = w / 2;
      const cy = h * 0.48;

      // 1. Process & Draw Shockwaves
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

      // 2. Update Node Positions with Organic Sway & Interactive Cursor Attraction
      const projectedNodes = [];

      for (let i = 0; i < nodes.length; i++) {
        const n = nodes[i];
        n.x = n.baseX + Math.sin(time + n.phase) * 35;
        n.y = n.baseY + Math.cos(time * 0.8 + n.phase) * 30;
        n.z = n.baseZ + Math.sin(time * 1.2 + n.phase) * 40;

        const proj = project(n, cx, cy);

        // Mouse Gravitational Pull
        if (mouse.active) {
          const mDist = Math.hypot(proj.x - mouse.x, proj.y - mouse.y);
          if (mDist < 260) {
            const pull = (1 - mDist / 260) * 45;
            proj.x += ((mouse.x - proj.x) / mDist) * pull;
            proj.y += ((mouse.y - proj.y) / mDist) * pull;
          }
        }

        projectedNodes.push({
          node: n,
          proj: proj
        });
      }

      // 3. Draw 3D Neural Synapse Connections (Laser lines spanning the full screen)
      const maxDist = 240;
      for (let i = 0; i < projectedNodes.length; i++) {
        const p1 = projectedNodes[i];
        for (let j = i + 1; j < projectedNodes.length; j++) {
          const p2 = projectedNodes[j];

          // 3D Euclidean distance between nodes
          const dx = p1.node.x - p2.node.x;
          const dy = p1.node.y - p2.node.y;
          const dz = p1.node.z - p2.node.z;
          const dist3D = Math.hypot(dx, dy, dz);

          if (dist3D < maxDist) {
            const alpha = (1 - dist3D / maxDist) * 0.45 * Math.min(p1.proj.scale, p2.proj.scale);
            const isHubConnection = p1.node.isMajorHub || p2.node.isMajorHub;

            ctx.strokeStyle = isHubConnection ? `rgba(239, 68, 68, ${alpha * 1.6})` : `rgba(185, 28, 28, ${alpha})`;
            ctx.lineWidth = isHubConnection ? 1.2 : 0.6;
            ctx.beginPath();
            ctx.moveTo(p1.proj.x, p1.proj.y);
            ctx.lineTo(p2.proj.x, p2.proj.y);
            ctx.stroke();
          }
        }
      }

      // 4. Render High-Speed Data Photons along connections
      for (let p of photons) {
        p.t += p.speed;
        if (p.t > 1) {
          p.t = 0;
          p.n1 = Math.floor(Math.random() * nodeCount);
          p.n2 = (p.n1 + Math.floor(Math.random() * 8) + 1) % nodeCount;
        }

        const p1 = projectedNodes[p.n1];
        const p2 = projectedNodes[p.n2];
        if (!p1 || !p2) continue;

        const pkX = p1.proj.x + (p2.proj.x - p1.proj.x) * p.t;
        const pkY = p1.proj.y + (p2.proj.y - p1.proj.y) * p.t;
        const scaleAvg = (p1.proj.scale + p2.proj.scale) / 2;

        ctx.fillStyle = '#ffffff';
        ctx.beginPath();
        ctx.arc(pkX, pkY, 2.5 * scaleAvg, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = 'rgba(239, 68, 68, 0.6)';
        ctx.beginPath();
        ctx.arc(pkX, pkY, 6 * scaleAvg, 0, Math.PI * 2);
        ctx.fill();
      }

      // 5. Render All Neural Grid Nodes
      for (let i = 0; i < projectedNodes.length; i++) {
        const item = projectedNodes[i];
        const n = item.node;
        const proj = item.proj;

        if (proj.scale <= 0) continue;

        const nodeRadius = (n.isMajorHub ? 5.5 : n.size) * proj.scale;
        const depthAlpha = Math.min(1, Math.max(0.15, (1200 - proj.depth) / 800));

        // Node Glow
        if (n.isMajorHub) {
          const halo = ctx.createRadialGradient(proj.x, proj.y, 0, proj.x, proj.y, nodeRadius * 3.5);
          halo.addColorStop(0, 'rgba(239, 68, 68, 0.8)');
          halo.addColorStop(0.5, 'rgba(185, 28, 28, 0.25)');
          halo.addColorStop(1, 'transparent');
          ctx.fillStyle = halo;
          ctx.beginPath();
          ctx.arc(proj.x, proj.y, nodeRadius * 3.5, 0, Math.PI * 2);
          ctx.fill();
        }

        // Node Core
        ctx.fillStyle = n.isMajorHub ? '#ffffff' : `rgba(239, 68, 68, ${depthAlpha * 0.85})`;
        ctx.beginPath();
        ctx.arc(proj.x, proj.y, nodeRadius, 0, Math.PI * 2);
        ctx.fill();

        // Major Hub Pulse Rings & Micro-Labels
        if (n.isMajorHub) {
          const pulseR = nodeRadius * (1.6 + Math.sin(time * 3 + n.phase) * 0.4);
          ctx.strokeStyle = 'rgba(239, 68, 68, 0.55)';
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.arc(proj.x, proj.y, pulseR, 0, Math.PI * 2);
          ctx.stroke();

          // High-Tech Micro Hub Tag
          ctx.fillStyle = 'rgba(255, 255, 255, 0.8)';
          ctx.font = `bold ${Math.max(7, Math.floor(8 * proj.scale))}px monospace`;
          ctx.textAlign = 'center';
          ctx.fillText(n.hubType, proj.x, proj.y - nodeRadius - 6);
        }
      }

      // 6. Central Suspended Admantra Core Crest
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

# Replace whatever script was in index.html
patterns_to_replace = [
    r'// ADMANTRA DIRECTION 3: FULL-SCREEN 3D CINEMA APERTURE IRIS & ANAMORPHIC LIGHT ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA CATEGORY 1: FULL-SCREEN 3D GLOBAL MEDIA NEURAL SUPER-GRID SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA DIRECTION 2: FULL-SCREEN VOLUMETRIC CRIMSON OCEAN & GRAVITY WAVES[\s\S]*?\}\)\(\);',
    r'// ADMANTRA DIRECTION 1: 3D KINETIC OBSIDIAN GLASS MONOLITH & FERROFLUID CORE[\s\S]*?\}\)\(\);',
    r'// MOTIONSITES INTERACTIVE 3D PARALLAX SCRIPT[\s\S]*?\}\)\(\);',
    r'// ADMANTRA OPTION 2B: 3D OBSIDIAN MIRROR RUNWAY SCRIPT[\s\S]*?\}\)\(\);'
]

replaced = False
for pat in patterns_to_replace:
    if re.search(pat, html):
        html = re.sub(pat, grid_script, html, count=1)
        replaced = True
        break

if not replaced:
    html = html.replace('</script>\n</body>', grid_script + '\n</script>\n</body>')

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(html)
print("Updated index.html with Category 1: 3D Global Media Neural Super-Grid!")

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

# Update footer.php with grid script
with open('admantra-theme/footer.php', 'r', encoding='utf-8') as f:
    ftr = f.read()

ftr_replaced = False
for pat in patterns_to_replace:
    if re.search(pat, ftr):
        ftr = re.sub(pat, grid_script, ftr, count=1)
        ftr_replaced = True
        break

if not ftr_replaced:
    ftr = ftr.replace('</script>\n</body>', grid_script + '\n</script>\n</body>')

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
