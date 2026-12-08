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
      <div class="absolute inset-0 bg-radial-gradient pointer-events-none" style="background: radial-gradient(circle at 50% 48%, rgba(239,68,68,0.28) 0%, rgba(7,7,10,0.95) 75%);"></div>
    </div>

    <!-- FULL-SCREEN 3D GLOBAL MEDIA COMMAND SPHERE CANVAS -->
    <canvas id="logo-sphere-canvas" class="absolute inset-0 w-full h-full z-10 cursor-grab active:cursor-grabbing"></canvas>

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

# 2. 3D Global Media Command Sphere & Logo Script
sphere_script = '''
  // ADMANTRA OPTION C: 3D GLOBAL MEDIA COMMAND SPHERE & TRADEMARK LOGO ENGINE
  (function initLogoCommandSphere() {
    const canvas = document.getElementById('logo-sphere-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let w = 0, h = 0;
    let time = 0;
    const mouse = { x: -1000, y: -1000, isDown: false, prevX: 0, prevY: 0, active: false };
    const camera = { rotX: 0.15, rotY: 0, targetRotX: 0.15, targetRotY: 0 };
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
        camera.targetRotX = Math.max(-0.4, Math.min(0.5, camera.targetRotX));
        mouse.prevX = e.clientX;
        mouse.prevY = e.clientY;
      } else {
        const nx = (mouse.x - w / 2) / (w / 2);
        const ny = (mouse.y - h / 2) / (h / 2);
        camera.targetRotY = nx * 0.35;
        camera.targetRotX = 0.15 - ny * 0.22;
      }
    });

    canvas.parentElement.addEventListener('mouseleave', () => {
      mouse.active = false;
      mouse.isDown = false;
      camera.targetRotY = 0;
      camera.targetRotX = 0.15;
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
    const fov = 500;
    function project(p, cx, cy) {
      const cosX = Math.cos(camera.rotX), sinX = Math.sin(camera.rotX);
      const y1 = p.y * cosX - p.z * sinX;
      const z1 = p.y * sinX + p.z * cosX;

      const cosY = Math.cos(camera.rotY), sinY = Math.sin(camera.rotY);
      const x2 = p.x * cosY + z1 * sinY;
      const z2 = -p.x * sinY + z1 * cosY;

      const dist = z2 + 820;
      const scale = fov / Math.max(80, dist);

      return {
        x: cx + x2 * scale,
        y: cy + y1 * scale,
        scale: scale,
        dist: dist,
        rawZ: z2
      };
    }

    // Generate 3D Geodesic Global Sphere Points
    const sphereRadius = 480;
    const spherePoints = [];
    const latLines = 14;
    const lonLines = 24;

    for (let lat = -latLines / 2; lat <= latLines / 2; lat++) {
      const phi = (lat / (latLines / 2)) * (Math.PI / 2) * 0.9;
      const cosPhi = Math.cos(phi);
      const sinPhi = Math.sin(phi);

      for (let lon = 0; lon < lonLines; lon++) {
        const theta = (lon / lonLines) * Math.PI * 2;
        spherePoints.push({
          x: Math.cos(theta) * cosPhi * sphereRadius,
          y: sinPhi * sphereRadius,
          z: Math.sin(theta) * cosPhi * sphereRadius,
          lat: lat,
          lon: lon
        });
      }
    }

    // 6 Orbiting Agency Capability Satellites
    const satellites = [
      { id: '01', title: 'CINEMATIC ADS', plane: 0, angle: 0, speed: 0.012 },
      { id: '02', title: 'AI AUTOMATION', plane: 1, angle: Math.PI / 3, speed: 0.011 },
      { id: '03', title: 'WEB PLATFORMS', plane: 2, angle: Math.PI * 0.8, speed: 0.013 },
      { id: '04', title: 'PERFORMANCE', plane: 0, angle: Math.PI, speed: 0.0115 },
      { id: '05', title: 'PHOTOSHOOT', plane: 1, angle: Math.PI * 1.4, speed: 0.0125 },
      { id: '06', title: 'AUTHORITY', plane: 2, angle: Math.PI * 1.8, speed: 0.0105 }
    ];

    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.018;

      camera.rotX += (camera.targetRotX - camera.rotX) * 0.07;
      camera.rotY += (camera.targetRotY - camera.rotY) * 0.07;

      const cx = w / 2;
      const cy = h * 0.46;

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

      // 2. Render 3D Global Media Sphere Mesh
      // Rotate sphere points globally with time
      const sphereRotY = time * 0.35;
      const cosS = Math.cos(sphereRotY), sinS = Math.sin(sphereRotY);

      const projectedSphere = [];
      for (let p of spherePoints) {
        // Rotate around sphere Y axis
        const rx = p.x * cosS - p.z * sinS;
        const rz = p.x * sinS + p.z * cosS;

        const proj = project({ x: rx, y: p.y, z: rz }, cx, cy);
        projectedSphere.push({
          proj: proj,
          rawZ: proj.rawZ,
          lat: p.lat,
          lon: p.lon
        });
      }

      // Draw Sphere Longitudinal Rings
      for (let lon = 0; lon < lonLines; lon++) {
        ctx.beginPath();
        for (let lat = -latLines / 2; lat <= latLines / 2; lat++) {
          const pt = projectedSphere.find(p => p.lon === lon && p.lat === lat);
          if (!pt || pt.proj.scale <= 0) continue;
          if (lat === -latLines / 2) ctx.moveTo(pt.proj.x, pt.proj.y);
          else ctx.lineTo(pt.proj.x, pt.proj.y);
        }
        ctx.strokeStyle = 'rgba(239, 68, 68, 0.12)';
        ctx.lineWidth = 0.8;
        ctx.stroke();
      }

      // Draw Sphere Latitudinal Rings
      for (let lat = -latLines / 2; lat <= latLines / 2; lat++) {
        ctx.beginPath();
        for (let lon = 0; lon <= lonLines; lon++) {
          const pt = projectedSphere.find(p => p.lon === (lon % lonLines) && p.lat === lat);
          if (!pt || pt.proj.scale <= 0) continue;
          if (lon === 0) ctx.moveTo(pt.proj.x, pt.proj.y);
          else ctx.lineTo(pt.proj.x, pt.proj.y);
        }
        const isEquator = lat === 0;
        ctx.strokeStyle = isEquator ? 'rgba(239, 68, 68, 0.45)' : 'rgba(185, 28, 28, 0.12)';
        ctx.lineWidth = isEquator ? 1.5 : 0.7;
        ctx.stroke();
      }

      // 3. Render Interconnected Constellation Nodes on Sphere
      for (let pt of projectedSphere) {
        if (pt.proj.scale <= 0) continue;
        const depthAlpha = Math.min(1, Math.max(0.08, (1100 - pt.proj.dist) / 600));

        // Node
        ctx.fillStyle = pt.rawZ < 0 ? `rgba(239, 68, 68, ${depthAlpha * 0.8})` : `rgba(239, 68, 68, ${depthAlpha * 0.25})`;
        ctx.beginPath();
        ctx.arc(pt.proj.x, pt.proj.y, (pt.lat === 0 ? 3 : 1.8) * pt.proj.scale, 0, Math.PI * 2);
        ctx.fill();
      }

      // 4. Render 3 Inclined Orbital Rings (Gyroscopic Atomic Media Planes)
      const orbitPlanes = [
        { tiltZ: 0, tiltX: 0, r: 520, color: 'rgba(239, 68, 68, 0.35)' },
        { tiltZ: 0.55, tiltX: 0.35, r: 540, color: 'rgba(244, 63, 94, 0.28)' },
        { tiltZ: -0.55, tiltX: -0.35, r: 530, color: 'rgba(220, 38, 38, 0.28)' }
      ];

      for (let pl of orbitPlanes) {
        ctx.beginPath();
        const segs = 60;
        for (let j = 0; j <= segs; j++) {
          const theta = (j / segs) * Math.PI * 2;
          let ox = Math.cos(theta) * pl.r;
          let oy = 0;
          let oz = Math.sin(theta) * pl.r;

          // Apply plane inclination
          const cosZ = Math.cos(pl.tiltZ), sinZ = Math.sin(pl.tiltZ);
          const nx = ox * cosZ - oy * sinZ;
          const ny = ox * sinZ + oy * cosZ;

          const proj = project({ x: nx, y: ny, z: oz }, cx, cy);
          if (j === 0) ctx.moveTo(proj.x, proj.y);
          else ctx.lineTo(proj.x, proj.y);
        }
        ctx.strokeStyle = pl.color;
        ctx.lineWidth = 1.2;
        ctx.stroke();
      }

      // 5. Render Orbiting Agency Satellites
      for (let sat of satellites) {
        sat.angle += sat.speed;
        const pl = orbitPlanes[sat.plane];

        const ox = Math.cos(sat.angle) * pl.r;
        const oy = 0;
        const oz = Math.sin(sat.angle) * pl.r;

        const cosZ = Math.cos(pl.tiltZ), sinZ = Math.sin(pl.tiltZ);
        const nx = ox * cosZ - oy * sinZ;
        const ny = ox * sinZ + oy * cosZ;

        const proj = project({ x: nx, y: ny, z: oz }, cx, cy);
        if (proj.scale <= 0) continue;

        // Laser Conduit connecting Satellite to Center Logo
        const beamGrad = ctx.createLinearGradient(cx, cy, proj.x, proj.y);
        beamGrad.addColorStop(0, 'rgba(239, 68, 68, 0.6)');
        beamGrad.addColorStop(0.5, 'rgba(239, 68, 68, 0.15)');
        beamGrad.addColorStop(1, 'rgba(239, 68, 68, 0.5)');

        ctx.strokeStyle = beamGrad;
        ctx.lineWidth = 1 * proj.scale;
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.lineTo(proj.x, proj.y);
        ctx.stroke();

        // Satellite Bead
        ctx.fillStyle = '#ffffff';
        ctx.beginPath();
        ctx.arc(proj.x, proj.y, 4 * proj.scale, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#ef4444';
        ctx.beginPath();
        ctx.arc(proj.x, proj.y, 8 * proj.scale, 0, Math.PI * 2);
        ctx.fill();

        // Label Tag
        ctx.fillStyle = 'rgba(255, 255, 255, 0.85)';
        ctx.font = `bold ${Math.max(7.5, Math.floor(9 * proj.scale))}px monospace`;
        ctx.textAlign = 'center';
        ctx.fillText(`${sat.id} // ${sat.title}`, proj.x, proj.y - 12 * proj.scale);
      }

      // 6. CENTERPIECE: THE ADMANTRA TRADEMARK LOGO IN 3D
      ctx.save();
      ctx.translate(cx, cy);

      const tiltX = (camera.rotY) * 20;
      const tiltY = (camera.rotX - 0.15) * 20;

      const logoBaseScale = Math.min(1.2, Math.max(0.72, w / 1150));
      const breathingPulse = Math.sin(time * 2.2) * 0.035 + 1;
      const totalScale = logoBaseScale * breathingPulse;

      // Volumetric Core Radial Aura
      const coreAura = ctx.createRadialGradient(tiltX, tiltY, 15 * totalScale, tiltX, tiltY, 260 * totalScale);
      coreAura.addColorStop(0, 'rgba(239, 68, 68, 0.6)');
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

      // Rotating Outer Gimbal Brackets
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

      ctx.fillStyle = 'rgba(7, 7, 10, 0.85)';
      ctx.strokeStyle = 'rgba(239, 68, 68, 0.55)';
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
        ctx.shadowBlur = 32 * totalScale;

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
    r'// ADMANTRA OPTION C: 3D GLOBAL MEDIA COMMAND SPHERE & TRADEMARK LOGO ENGINE[\s\S]*?\}\)\(\);',
    r'// ADMANTRA OPTION B: 3D ANAMORPHIC CINEMA APERTURE & LOGO MATRIX SCRIPT[\s\S]*?\}\)\(\);',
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
        html = re.sub(pat, sphere_script, html, count=1)
        replaced = True
        break

if not replaced:
    html = html.replace('</script>\n</body>', sphere_script + '\n</script>\n</body>')

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(html)
print("Updated index.html with Option C: 3D Global Media Command Sphere & Logo!")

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

wp_sphere_script = sphere_script.replace("logoImg.src = 'assets/logo-dark-mode.png';", "logoImg.src = '<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-dark-mode.png';")

with open('admantra-theme/footer.php', 'r', encoding='utf-8') as f:
    ftr = f.read()

ftr_replaced = False
for pat in patterns_to_replace:
    if re.search(pat, ftr):
        ftr = re.sub(pat, wp_sphere_script, ftr, count=1)
        ftr_replaced = True
        break

if not ftr_replaced:
    ftr = ftr.replace('</script>\n</body>', wp_sphere_script + '\n</script>\n</body>')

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
