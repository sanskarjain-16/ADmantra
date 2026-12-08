<?php
/**
 * Template Name: Services Page
 *
 * The template for displaying the Services page.
 *
 * @package Admantra
 */

get_header();
?>

<main class="w-full pt-16 sm:pt-20">

    <!-- ======================================================================= -->
    <!-- 1. PAGE HERO (INTERACTIVE MINIMAL ANIMATION)                            -->
    <!-- ======================================================================= -->
    <section id="services-hero-section" class="relative w-full py-16 sm:py-28 lg:py-32 bg-[#07070a] border-b border-white/10 overflow-hidden select-none">
      <!-- Interactive Starfield & Laser Constellation Canvas -->
      <canvas id="services-hero-canvas" class="absolute inset-0 w-full h-full pointer-events-none z-0 opacity-70"></canvas>

      <!-- Mouse-Reactive Dynamic Ambient Glow -->
      <div id="services-hero-glow" class="absolute w-[340px] sm:w-[600px] h-[340px] sm:h-[600px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-red-600/15 blur-[100px] sm:blur-[140px] pointer-events-none transition-all duration-300 ease-out z-0"></div>

      <!-- Subtle Cyber Grid Overlay -->
      <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff04_1px,transparent_1px),linear-gradient(to_bottom,#ffffff04_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)] pointer-events-none z-0"></div>

      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10 text-center space-y-4 sm:space-y-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-red-500/10 border border-red-500/25">
          <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-red-500 animate-ping"></span>
          <span class="text-[10px] sm:text-xs font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-400">OUR SERVICES</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-7xl font-black text-white tracking-tight leading-[1.12] sm:leading-[1.1] max-w-4xl mx-auto">
          Strategic Capabilities. <span class="bg-gradient-to-r from-red-500 via-rose-400 to-white bg-clip-text text-transparent">Built for Measurable Growth.</span>
        </h1>

        <p class="text-xs sm:text-lg lg:text-xl text-slate-300 max-w-3xl mx-auto font-normal leading-relaxed px-1">
          From high-converting digital platforms and commercial production to personal branding, performance acquisition, and AI systems.
        </p>

        <!-- Quick Jump Word Pills on Mobile -->
        <div class="pt-2 flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 text-[10px] sm:text-xs font-mono">
          <a href="#service-01" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 transition-colors">Web Dev</a>
          <a href="#service-02" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 transition-colors">Video Shoot</a>
          <a href="#service-03" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 transition-colors">Photoshoot</a>
          <a href="#service-04" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 transition-colors">Personal Brand</a>
          <a href="#service-05" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 transition-colors">Performance</a>
          <a href="#service-06" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 transition-colors">AI &amp; GEO</a>
        </div>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- 2. CORE SERVICES (CINEMATIC VISUAL SHOWCASE - RESPONSIVE 2-COL MOBILE)  -->
    <!-- ======================================================================= -->
    <section class="relative w-full py-12 sm:py-24 lg:py-28 bg-[#050508] border-b border-white/10 overflow-hidden">
      <!-- Ambient Fluid Light -->
      <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[340px] sm:w-[800px] h-[300px] sm:h-[500px] bg-red-600/10 rounded-full blur-[100px] sm:blur-[160px] pointer-events-none"></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-8 sm:space-y-16 relative z-10">
        
        <div class="text-center max-w-3xl mx-auto space-y-2 sm:space-y-3">
          <span class="text-[11px] sm:text-xs font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-500 block">CORE SERVICES</span>
          <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-tight">Engineered for Compounded Growth.</h2>
          <p class="text-xs sm:text-base text-slate-400">High-impact capabilities designed with clear deliverables, strategic execution, and measurable outcomes.</p>
        </div>

        <!-- Responsive Grid: 2-Column on Mobile (<1024px) / 3-Column on Desktop (>=1024px) -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 lg:gap-8">

          <!-- 01: Website Development -->
          <div id="service-01" class="group relative rounded-xl sm:rounded-2xl overflow-hidden p-3.5 sm:p-7 lg:p-8 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-2xl hover:-translate-y-1.5 hover:shadow-[0_25px_50px_rgba(220,38,38,0.25)] bg-[#090a10]">
            <!-- Background Image with Cinematic Darkness Overlay -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
              <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80" alt="Website Development" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-25 sm:opacity-30 group-hover:opacity-45" loading="lazy" decoding="async">
              <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/85 to-[#07070a]/40 pointer-events-none"></div>
            </div>

            <!-- Top Row: Badge & Category Icon -->
            <div class="relative z-10 flex items-center justify-between mb-3 sm:mb-6">
              <span class="text-[10px] sm:text-xs font-mono font-black text-white px-2 py-0.5 sm:px-3 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">01</span>
              <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[20px] sm:text-[28px]">code</span>
            </div>

            <!-- Middle Content: Titles & Deliverables -->
            <div class="relative z-10 space-y-2 sm:space-y-4 flex-1">
              <div class="space-y-1 sm:space-y-1.5">
                <h3 class="text-sm sm:text-2xl lg:text-3xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug">Website Development</h3>
                <p class="text-[11px] sm:text-sm text-slate-300 leading-relaxed font-normal">
                  Create digital experiences designed around your brand and business objectives.
                </p>
              </div>

              <!-- Deliverables Tags (Compact for Mobile) -->
              <div class="pt-2 sm:pt-3 border-t border-white/10 space-y-1 sm:space-y-2">
                <span class="text-[9px] sm:text-[10px] font-mono uppercase tracking-wider text-red-400 font-bold block">Deliverables:</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-[10px] sm:text-xs text-slate-300">
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Business Websites</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Landing Pages</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>E-commerce Platforms</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>UI/UX Architecture</span></div>
                  <div class="hidden sm:flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Website Redesign</span></div>
                  <div class="hidden sm:flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Conversion Growth</span></div>
                </div>
              </div>
            </div>

            <!-- Bottom CTA Trigger -->
            <div class="relative z-10 pt-3 sm:pt-6 mt-3 sm:mt-4 border-t border-white/10">
              <a href="index.html#contact" class="w-full inline-flex items-center justify-between py-2 sm:py-2.5 px-2.5 sm:px-4 rounded-lg sm:rounded-xl bg-white/5 hover:bg-red-600 text-white font-bold text-[10px] sm:text-xs uppercase tracking-wider border border-white/10 hover:border-red-500 transition-all duration-300 group/btn">
                <span>Start Project</span>
                <span class="material-symbols-outlined text-[14px] sm:text-[16px] group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
              </a>
            </div>
          </div>

          <!-- 02: Ad Video Shoot & Commercials -->
          <div id="service-02" class="group relative rounded-xl sm:rounded-2xl overflow-hidden p-3.5 sm:p-7 lg:p-8 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-2xl hover:-translate-y-1.5 hover:shadow-[0_25px_50px_rgba(220,38,38,0.25)] bg-[#090a10]">
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
              <img src="https://images.unsplash.com/photo-1579632652768-6cb9dcf85912?auto=format&fit=crop&w=1200&q=80" alt="Ad Video Shoot & Commercials" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-25 sm:opacity-30 group-hover:opacity-45" loading="lazy" decoding="async">
              <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/85 to-[#07070a]/40 pointer-events-none"></div>
            </div>

            <div class="relative z-10 flex items-center justify-between mb-3 sm:mb-6">
              <span class="text-[10px] sm:text-xs font-mono font-black text-white px-2 py-0.5 sm:px-3 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">02</span>
              <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[20px] sm:text-[28px]">videocam</span>
            </div>

            <div class="relative z-10 space-y-2 sm:space-y-4 flex-1">
              <div class="space-y-1 sm:space-y-1.5">
                <h3 class="text-sm sm:text-2xl lg:text-3xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug">Ad Video Shoot &amp; Ads</h3>
                <p class="text-[11px] sm:text-sm text-slate-300 leading-relaxed font-normal">
                  Professional video production and short-form content for brands and leaders.
                </p>
              </div>

              <div class="pt-2 sm:pt-3 border-t border-white/10 space-y-1 sm:space-y-2">
                <span class="text-[9px] sm:text-[10px] font-mono uppercase tracking-wider text-red-400 font-bold block">Deliverables:</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-[10px] sm:text-xs text-slate-300">
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Brand Commercials</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Corporate Videos</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Reels &amp; Viral Shorts</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Product Commercials</span></div>
                  <div class="hidden sm:flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Interview &amp; Podcast</span></div>
                  <div class="hidden sm:flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Color Grading &amp; Sound</span></div>
                </div>
              </div>
            </div>

            <div class="relative z-10 pt-3 sm:pt-6 mt-3 sm:mt-4 border-t border-white/10">
              <a href="index.html#contact" class="w-full inline-flex items-center justify-between py-2 sm:py-2.5 px-2.5 sm:px-4 rounded-lg sm:rounded-xl bg-white/5 hover:bg-red-600 text-white font-bold text-[10px] sm:text-xs uppercase tracking-wider border border-white/10 hover:border-red-500 transition-all duration-300 group/btn">
                <span>Plan Shoot</span>
                <span class="material-symbols-outlined text-[14px] sm:text-[16px] group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
              </a>
            </div>
          </div>

          <!-- 03: Product & Editorial Photoshoot -->
          <div id="service-03" class="group relative rounded-xl sm:rounded-2xl overflow-hidden p-3.5 sm:p-7 lg:p-8 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-2xl hover:-translate-y-1.5 hover:shadow-[0_25px_50px_rgba(220,38,38,0.25)] bg-[#090a10]">
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
              <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=80" alt="Product & Editorial Photoshoot" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-25 sm:opacity-30 group-hover:opacity-45" loading="lazy" decoding="async">
              <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/85 to-[#07070a]/40 pointer-events-none"></div>
            </div>

            <div class="relative z-10 flex items-center justify-between mb-3 sm:mb-6">
              <span class="text-[10px] sm:text-xs font-mono font-black text-white px-2 py-0.5 sm:px-3 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">03</span>
              <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[20px] sm:text-[28px]">photo_camera</span>
            </div>

            <div class="relative z-10 space-y-2 sm:space-y-4 flex-1">
              <div class="space-y-1 sm:space-y-1.5">
                <h3 class="text-sm sm:text-2xl lg:text-3xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug">Product &amp; Editorial Photoshoot</h3>
                <p class="text-[11px] sm:text-sm text-slate-300 leading-relaxed font-normal">
                  High-impact commercial photography designed to elevate visual identity.
                </p>
              </div>

              <div class="pt-2 sm:pt-3 border-t border-white/10 space-y-1 sm:space-y-2">
                <span class="text-[9px] sm:text-[10px] font-mono uppercase tracking-wider text-red-400 font-bold block">Deliverables:</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-[10px] sm:text-xs text-slate-300">
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Product Photography</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Editorial &amp; Brand</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Campaign Visuals</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Creative Direction</span></div>
                  <div class="hidden sm:flex items-center gap-1.5 col-span-2"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>E-commerce Catalog Imagery</span></div>
                </div>
              </div>
            </div>

            <div class="relative z-10 pt-3 sm:pt-6 mt-3 sm:mt-4 border-t border-white/10">
              <a href="index.html#contact" class="w-full inline-flex items-center justify-between py-2 sm:py-2.5 px-2.5 sm:px-4 rounded-lg sm:rounded-xl bg-white/5 hover:bg-red-600 text-white font-bold text-[10px] sm:text-xs uppercase tracking-wider border border-white/10 hover:border-red-500 transition-all duration-300 group/btn">
                <span>Book Shoot</span>
                <span class="material-symbols-outlined text-[14px] sm:text-[16px] group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
              </a>
            </div>
          </div>

          <!-- 04: Personal Branding & Authority -->
          <div id="service-04" class="group relative rounded-xl sm:rounded-2xl overflow-hidden p-3.5 sm:p-7 lg:p-8 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-2xl hover:-translate-y-1.5 hover:shadow-[0_25px_50px_rgba(220,38,38,0.25)] bg-[#090a10]">
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
              <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=1200&q=80" alt="Personal Branding & Authority" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-25 sm:opacity-30 group-hover:opacity-45" loading="lazy" decoding="async">
              <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/85 to-[#07070a]/40 pointer-events-none"></div>
            </div>

            <div class="relative z-10 flex items-center justify-between mb-3 sm:mb-6">
              <span class="text-[10px] sm:text-xs font-mono font-black text-white px-2 py-0.5 sm:px-3 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">04</span>
              <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[20px] sm:text-[28px]">stars</span>
            </div>

            <div class="relative z-10 space-y-2 sm:space-y-4 flex-1">
              <div class="space-y-1 sm:space-y-1.5">
                <span class="text-[9px] sm:text-xs font-mono text-red-400 font-bold block">Become the Brand Remembered.</span>
                <h3 class="text-sm sm:text-2xl lg:text-3xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug">Personal Branding</h3>
                <p class="text-[11px] sm:text-sm text-slate-300 leading-relaxed font-normal">
                  We help founders and consultants turn expertise into a commanding authority brand.
                </p>
              </div>

              <div class="pt-2 sm:pt-3 border-t border-white/10 space-y-1 sm:space-y-2">
                <span class="text-[9px] sm:text-[10px] font-mono uppercase tracking-wider text-red-400 font-bold block">Deliverables:</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-[10px] sm:text-xs text-slate-300">
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Brand Strategy</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Executive PR</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>LinkedIn Authority</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Thought Leadership</span></div>
                  <div class="hidden sm:flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Instagram Growth</span></div>
                  <div class="hidden sm:flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Video Storytelling</span></div>
                </div>
              </div>
            </div>

            <div class="relative z-10 pt-3 sm:pt-6 mt-3 sm:mt-4 border-t border-white/10">
              <a href="index.html#contact" class="w-full inline-flex items-center justify-between py-2 sm:py-2.5 px-2.5 sm:px-4 rounded-lg sm:rounded-xl bg-white/5 hover:bg-red-600 text-white font-bold text-[10px] sm:text-xs uppercase tracking-wider border border-white/10 hover:border-red-500 transition-all duration-300 group/btn">
                <span>Build Brand</span>
                <span class="material-symbols-outlined text-[14px] sm:text-[16px] group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
              </a>
            </div>
          </div>

          <!-- 05: Performance Marketing & Demand -->
          <div id="service-05" class="group relative rounded-xl sm:rounded-2xl overflow-hidden p-3.5 sm:p-7 lg:p-8 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-2xl hover:-translate-y-1.5 hover:shadow-[0_25px_50px_rgba(220,38,38,0.25)] bg-[#090a10]">
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
              <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80" alt="Performance Marketing & Demand" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-25 sm:opacity-30 group-hover:opacity-45" loading="lazy" decoding="async">
              <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/85 to-[#07070a]/40 pointer-events-none"></div>
            </div>

            <div class="relative z-10 flex items-center justify-between mb-3 sm:mb-6">
              <span class="text-[10px] sm:text-xs font-mono font-black text-white px-2 py-0.5 sm:px-3 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">05</span>
              <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[20px] sm:text-[28px]">rocket_launch</span>
            </div>

            <div class="relative z-10 space-y-2 sm:space-y-4 flex-1">
              <div class="space-y-1 sm:space-y-1.5">
                <span class="text-[9px] sm:text-xs font-mono text-red-400 font-bold block">Turn Attention Into Capital.</span>
                <h3 class="text-sm sm:text-2xl lg:text-3xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug">Performance Marketing</h3>
                <p class="text-[11px] sm:text-sm text-slate-300 leading-relaxed font-normal">
                  Algorithmic paid acquisition designed to lower CAC and scale qualified pipeline.
                </p>
              </div>

              <div class="pt-2 sm:pt-3 border-t border-white/10 space-y-1 sm:space-y-2">
                <span class="text-[9px] sm:text-[10px] font-mono uppercase tracking-wider text-red-400 font-bold block">Deliverables:</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-[10px] sm:text-xs text-slate-300">
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Meta Advertising</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Google Search &amp; PMax</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>YouTube Ads</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Lead Funnels</span></div>
                  <div class="hidden sm:flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Dynamic Retargeting</span></div>
                  <div class="hidden sm:flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>Conversion Optimization</span></div>
                </div>
              </div>
            </div>

            <div class="relative z-10 pt-3 sm:pt-6 mt-3 sm:mt-4 border-t border-white/10">
              <a href="index.html#contact" class="w-full inline-flex items-center justify-between py-2 sm:py-2.5 px-2.5 sm:px-4 rounded-lg sm:rounded-xl bg-white/5 hover:bg-red-600 text-white font-bold text-[10px] sm:text-xs uppercase tracking-wider border border-white/10 hover:border-red-500 transition-all duration-300 group/btn">
                <span>Scale Growth</span>
                <span class="material-symbols-outlined text-[14px] sm:text-[16px] group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
              </a>
            </div>
          </div>

          <!-- 06: AI Automation & ChatGPT Solutions -->
          <div id="service-06" class="group relative rounded-xl sm:rounded-2xl overflow-hidden p-3.5 sm:p-7 lg:p-8 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-2xl hover:-translate-y-1.5 hover:shadow-[0_25px_50px_rgba(220,38,38,0.25)] bg-[#090a10]">
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
              <img src="https://images.unsplash.com/photo-1620712943543-bcc4688e7485?auto=format&fit=crop&w=1200&q=80" alt="AI Automation & ChatGPT Solutions" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-25 sm:opacity-30 group-hover:opacity-45" loading="lazy" decoding="async">
              <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/85 to-[#07070a]/40 pointer-events-none"></div>
            </div>

            <div class="relative z-10 flex items-center justify-between mb-3 sm:mb-6">
              <span class="text-[10px] sm:text-xs font-mono font-black text-white px-2 py-0.5 sm:px-3 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">06</span>
              <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[20px] sm:text-[28px]">smart_toy</span>
            </div>

            <div class="relative z-10 space-y-2 sm:space-y-4 flex-1">
              <div class="space-y-1 sm:space-y-1.5">
                <span class="text-[9px] sm:text-xs font-mono text-red-400 font-bold block">Ready for the Generative Era.</span>
                <h3 class="text-sm sm:text-2xl lg:text-3xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug">AI &amp; GEO Solutions</h3>
                <p class="text-[11px] sm:text-sm text-slate-300 leading-relaxed font-normal">
                  Optimize your brand for ChatGPT, Gemini, Perplexity and automated lead workflows.
                </p>
              </div>

              <div class="pt-2 sm:pt-3 border-t border-white/10 space-y-1 sm:space-y-2">
                <span class="text-[9px] sm:text-[10px] font-mono uppercase tracking-wider text-red-400 font-bold block">Deliverables:</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-[10px] sm:text-xs text-slate-300">
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>ChatGPT Authority Profile</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>GEO &amp; AEO Strategy</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>WhatsApp AI Bots</span></div>
                  <div class="flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span><span>CRM Workflow Automation</span></div>
                </div>
              </div>
            </div>

            <div class="relative z-10 pt-3 sm:pt-6 mt-3 sm:mt-4 border-t border-white/10">
              <a href="index.html#contact" class="w-full inline-flex items-center justify-between py-2 sm:py-2.5 px-2.5 sm:px-4 rounded-lg sm:rounded-xl bg-white/5 hover:bg-red-600 text-white font-bold text-[10px] sm:text-xs uppercase tracking-wider border border-white/10 hover:border-red-500 transition-all duration-300 group/btn">
                <span>Explore AI</span>
                <span class="material-symbols-outlined text-[14px] sm:text-[16px] group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
              </a>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- 3. SUPPORTING CAPABILITIES (COMPACT RESPONSIVE 2-COL STRIP)              -->
    <!-- ======================================================================= -->
    <section class="relative w-full py-12 sm:py-20 lg:py-24 bg-[#07070a] border-b border-white/10 overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-8 sm:space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2 sm:space-y-3">
          <span class="text-[11px] sm:text-xs font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-500 block">SUPPORTING CAPABILITIES</span>
          <h2 class="text-2xl sm:text-4xl font-black tracking-tight text-white">Everything That Supports Your Growth.</h2>
          <p class="text-xs sm:text-sm text-slate-400">Integrated foundation systems that compound your primary marketing vectors.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
          <!-- Card 1: SEO & Organic Growth -->
          <div class="fade-in-element p-5 sm:p-8 rounded-xl sm:rounded-2xl bg-[#0c0c14] border border-white/10 hover:border-red-500/40 transition-all space-y-3 sm:space-y-4">
            <div class="flex items-center gap-2.5 sm:gap-3">
              <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-red-500 animate-pulse"></span>
              <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight">SEO &amp; Organic Growth</h3>
            </div>
            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-normal">
              Technical SEO, On-Page SEO, Local SEO, Keyword Strategy, Content SEO, Link Authority Architecture, and Google Business Profile Dominance.
            </p>
          </div>

          <!-- Card 2: Creative & Brand Communication -->
          <div class="fade-in-element p-5 sm:p-8 rounded-xl sm:rounded-2xl bg-[#0c0c14] border border-white/10 hover:border-red-500/40 transition-all space-y-3 sm:space-y-4">
            <div class="flex items-center gap-2.5 sm:gap-3">
              <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-red-500 animate-pulse"></span>
              <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight">Creative &amp; Brand Communication</h3>
            </div>
            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-normal">
              Graphic Design, Advertising Creatives, Social Media Design Systems, Brand Identity Guidelines, Campaign Storyboarding, and Content Design.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- 4. CLOSING CTA BANNER                                                   -->
    <!-- ======================================================================= -->
    <section class="relative w-full py-14 sm:py-24 lg:py-28 bg-[#050508] text-white overflow-hidden">
      <!-- Ambient Ruby Radial Spotlight -->
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(220,38,38,0.22)_0%,rgba(5,5,8,0.95)_70%)] pointer-events-none"></div>

      <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-4 sm:space-y-6">
        <h2 class="fade-in-element text-2xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight">
          Your Next Growth Chapter Starts Here.
        </h2>
        <p class="fade-in-element text-xs sm:text-base lg:text-lg text-slate-300 max-w-2xl mx-auto font-normal">
          Let's build a strategy that moves your business forward.
        </p>

        <div class="fade-in-element pt-2 sm:pt-4">
          <a href="index.html#contact" class="cta-glow inline-flex items-center gap-2 sm:gap-3 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white px-6 sm:px-9 py-3.5 sm:py-5 rounded-xl sm:rounded-2xl font-black text-sm sm:text-lg shadow-xl hover:shadow-red-600/50 hover:-translate-y-1 active:scale-95 transition-all group border border-red-400/60">
            <span>Let's Grow Together</span>
            <span class="material-symbols-outlined text-[17px] sm:text-[20px] group-hover:translate-x-1.5 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
    </section>
  </main>

<!-- Modal Container for Services -->
<div id="service-modal" class="fixed inset-0 z-[150] bg-black/85 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-300 flex items-center justify-center p-4 sm:p-6" onclick="closeServiceModalOnBackdrop(event)">
  <div class="relative w-full max-w-2xl max-h-[90vh] bg-[#0c0c14] border border-white/15 rounded-2xl shadow-2xl overflow-y-auto custom-scrollbar p-6 sm:p-8 space-y-6">
    <button onclick="closeServiceModal()" class="absolute top-5 right-5 p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 transition-colors focus:outline-none" aria-label="Close Service Details">
      <span class="material-symbols-outlined text-[24px]">close</span>
    </button>
    <div id="service-modal-body" class="space-y-6"></div>
  </div>
</div>

<script>
  const servicesData = {
    'service-01': {
      num: '01',
      title: 'Website Development',
      summary: 'Create digital experiences designed around your brand and business objectives.',
      whatWeCover: ['Business Websites', 'Landing Pages', 'E-commerce Websites', 'UI/UX Design', 'Website Redesign', 'Conversion-Focused Development'],
      ctaText: 'Start Your Website Project'
    },
    'service-02': {
      num: '02',
      title: 'Ad Video Shoot & Commercials',
      summary: 'Professional video production and short-form content for businesses and personal brands.',
      whatWeCover: ['Brand Videos', 'Corporate Videos', 'Reels & Shorts', 'Product Videos', 'Interview & Podcast Production', 'Video Editing'],
      ctaText: 'Plan Your Video Shoot'
    },
    'service-03': {
      num: '03',
      title: 'Product & Editorial Photoshoot',
      summary: 'High-impact commercial and brand photography designed to elevate visual identity and product appeal.',
      whatWeCover: ['Product Photography', 'Editorial & Brand Shoots', 'Campaign Visual Assets', 'Creative Direction', 'Social Media & E-commerce Imagery'],
      ctaText: 'Book a Photoshoot'
    },
    'service-04': {
      num: '04',
      title: 'Personal Branding & Authority',
      headline: 'Become the Brand People Remember.',
      summary: 'We help entrepreneurs, founders, consultants, educators and industry experts transform their knowledge, experience and personality into a powerful digital identity.',
      whatWeCover: ['Personal Brand Strategy', 'Founder & CEO Branding', 'LinkedIn Personal Branding', 'Instagram Personal Branding', 'Content Strategy & Planning', 'Thought Leadership', 'Video Content Strategy', 'Personal Brand Management'],
      ctaText: 'Build Your Personal Brand'
    },
    'service-05': {
      num: '05',
      title: 'Performance Marketing & Demand',
      headline: 'Turn Attention Into Business Opportunities.',
      summary: 'We develop performance-focused campaigns that help businesses reach potential customers, generate qualified enquiries and improve customer acquisition.',
      whatWeCover: ['Meta Advertising', 'Google Advertising', 'YouTube Advertising', 'Lead Generation Campaigns', 'E-commerce Advertising', 'Retargeting Campaigns', 'Landing Page Strategy', 'Conversion Optimization', 'Campaign Analytics'],
      ctaText: 'Grow Your Business'
    },
    'service-06': {
      num: '06',
      title: 'AI Automation & ChatGPT Solutions',
      headline: 'Make Your Business Ready for the AI Era.',
      summary: 'We help businesses strengthen their digital information ecosystem, improve visibility across AI discovery platforms, and reduce repetitive work through intelligent workflows.',
      whatWeCover: ['ChatGPT Business Profile & Hub Assistance', 'AI Visibility Audits', 'Generative Engine Optimization (GEO) & Answer Engine Optimization (AEO)', 'AI Search Content Optimization & Brand Mention Monitoring', 'WhatsApp Automation & AI Chatbots', 'CRM Integration, n8n Workflows & Automated Follow-Ups'],
      note: 'Platform registration, advertising access and business eligibility are subject to platform requirements.',
      ctaText: 'Explore AI Solutions'
    }
  };

  function openServiceModal(id) {
    const data = servicesData[id];
    if (!data) return;

    const body = document.getElementById('service-modal-body');
    body.innerHTML = `
      <div class="space-y-3">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-500/10 border border-red-500/30 text-red-400 font-mono text-xs font-bold">
          <span>SERVICE ${data.num}</span>
        </div>
        ${data.headline ? `<p class="text-xs font-mono text-red-400 font-bold">${data.headline}</p>` : ''}
        <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">${data.title}</h2>
        <p class="text-sm sm:text-base text-slate-300 leading-relaxed font-normal">${data.summary}</p>
      </div>

      <div class="space-y-3 pt-2">
        <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-400">What We Cover:</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
          ${data.whatWeCover.map(item => `
            <div class="flex items-center gap-2.5 p-3 rounded-lg bg-white/[0.03] border border-white/10">
              <span class="w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>
              <span class="text-xs sm:text-sm text-slate-200 font-medium">${item}</span>
            </div>
          `).join('')}
        </div>
      </div>

      ${data.note ? `
        <div class="p-3.5 rounded-xl bg-red-950/20 border border-red-500/20 text-xs text-red-300 font-mono">
          <strong>Note:</strong> ${data.note}
        </div>
      ` : ''}

      <div class="pt-4 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <span class="text-xs text-slate-400 font-mono">Strategic Growth Scope</span>
        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-red-600 to-rose-600 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-wider shadow-lg hover:shadow-red-600/40 transition-all">
          <span>${data.ctaText}</span>
          <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
        </a>
      </div>
    `;

    const modal = document.getElementById('service-modal');
    modal.classList.remove('opacity-0', 'pointer-events-none');
    document.body.style.overflow = 'hidden';
  }

  function closeServiceModal() {
    const modal = document.getElementById('service-modal');
    modal.classList.add('opacity-0', 'pointer-events-none');
    document.body.style.overflow = '';
  }

  function closeServiceModalOnBackdrop(e) {
    if (e.target.id === 'service-modal') {
      closeServiceModal();
    }
  }

  // 1. Services Hero Dynamic Interactive Canvas with Mouse Reactivity
  function initServicesHeroCanvas() {
    const canvas = document.getElementById('services-hero-canvas');
    const glow = document.getElementById('services-hero-glow');
    const section = document.getElementById('services-hero-section');
    if (!canvas || !section) return;

    const ctx = canvas.getContext('2d');
    let particles = [];
    let width, height;
    let mouse = { x: null, y: null, targetX: null, targetY: null, radius: 150 };

    function resize() {
      width = section.offsetWidth;
      height = section.offsetHeight;
      canvas.width = width;
      canvas.height = height;
      if (!mouse.x) {
        mouse.x = width / 2;
        mouse.y = height / 2;
        if (glow) {
          glow.style.left = mouse.x + 'px';
          glow.style.top = mouse.y + 'px';
        }
      }
      initParticles();
    }

    function initParticles() {
      particles = [];
      const count = Math.min(Math.floor((width * height) / 10000), 65);
      for (let i = 0; i < count; i++) {
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          radius: Math.random() * 2 + 0.8,
          vx: (Math.random() - 0.5) * 0.4,
          vy: (Math.random() - 0.5) * 0.4,
          alpha: Math.random() * 0.6 + 0.25,
          color: Math.random() > 0.4 ? 'rgba(239, 68, 68, ' : 'rgba(255, 255, 255, '
        });
      }
    }

    section.addEventListener('mousemove', (e) => {
      const rect = section.getBoundingClientRect();
      mouse.targetX = e.clientX - rect.left;
      mouse.targetY = e.clientY - rect.top;
    });

    section.addEventListener('mouseleave', () => {
      mouse.targetX = width / 2;
      mouse.targetY = height / 2;
    });

    function render() {
      ctx.clearRect(0, 0, width, height);

      if (mouse.targetX !== null) {
        mouse.x += (mouse.targetX - mouse.x) * 0.08;
        mouse.y += (mouse.targetY - mouse.y) * 0.08;
        if (glow) {
          glow.style.left = mouse.x + 'px';
          glow.style.top = mouse.y + 'px';
        }
      }

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0) p.x = width;
        if (p.x > width) p.x = 0;
        if (p.y < 0) p.y = height;
        if (p.y > height) p.y = 0;

        const dxMouse = mouse.x - p.x;
        const dyMouse = mouse.y - p.y;
        const distMouse = Math.sqrt(dxMouse * dxMouse + dyMouse * dyMouse);
        if (distMouse < mouse.radius) {
          const force = (mouse.radius - distMouse) / mouse.radius;
          p.x -= (dxMouse / distMouse) * force * 1.5;
          p.y -= (dyMouse / distMouse) * force * 1.5;
        }

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fillStyle = p.color + p.alpha + ')';
        ctx.shadowBlur = 10;
        ctx.shadowColor = 'rgba(239, 68, 68, 0.5)';
        ctx.fill();

        for (let j = i + 1; j < particles.length; j++) {
          const p2 = particles[j];
          const dx = p.x - p2.x;
          const dy = p.y - p2.y;
          const dist = Math.sqrt(dx * dx + dy * dy);

          if (dist < 120) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(p2.x, p2.y);
            ctx.strokeStyle = `rgba(239, 68, 68, ${0.15 * (1 - dist / 120)})`;
            ctx.lineWidth = 0.8;
            ctx.stroke();
          }
        }
      }

      requestAnimationFrame(render);
    }

    window.addEventListener('resize', resize);
    resize();
    render();
  }

  document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in-element').forEach(el => observer.observe(el));
    initServicesHeroCanvas();
  });
</script>

<?php get_footer(); ?>
