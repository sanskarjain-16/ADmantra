<?php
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
if ( have_posts() ) {
    while ( have_posts() ) {
        the_post();
        if ( ! empty( get_the_content() ) ) {
            $has_custom_content = true;
            the_content();
        }
    }
}

// Fallback: If no Elementor/page content is saved yet, render the full landing page
if ( ! $has_custom_content ) :
?>
<main class="w-full">
  <section id="hero" class="relative w-full overflow-hidden min-h-[100svh] flex flex-col justify-between items-center bg-[#050508] pt-20 sm:pt-24 pb-8 sm:pb-14 select-none">
    <!-- Cinematic 4K Background & Atmospheric Vignette -->
    <div class="absolute inset-0 z-0 bg-[#050508]">
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(220,38,38,0.18)_0%,rgba(5,5,8,0.92)_65%,#050508_100%)] pointer-events-none"></div>
      <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[550px] bg-red-600/12 rounded-full blur-[160px] pointer-events-none"></div>
    </div>

    <!-- FULL-SCREEN LUXURY VOLUMETRIC FLUID SILK & OPTICAL CORE CANVAS -->
    <canvas id="luxury-hero-canvas" class="absolute inset-0 w-full h-full z-10 cursor-default"></canvas>

    <!-- TOP/CENTERPIECE: FLOATING TRADEMARK LOGO WITH CINEMATIC LIGHTING -->
    <div class="relative z-20 flex-1 flex flex-col items-center justify-center w-full px-4 sm:px-6 pointer-events-none my-auto py-6 sm:py-0">
      <div class="relative flex flex-col items-center group pointer-events-auto">
        <div class="absolute -inset-16 bg-gradient-to-r from-red-600/25 via-rose-600/20 to-red-800/25 rounded-full blur-[70px] pointer-events-none opacity-80 transition-opacity duration-700"></div>
        
        <div class="relative z-10 transition-transform duration-700 ease-out hover:scale-105">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-dark-mode.png" alt="Admantra Media" class="h-11 sm:h-18 md:h-22 lg:h-24 w-auto object-contain drop-shadow-[0_15px_35px_rgba(0,0,0,0.9)]" style="filter: drop-shadow(0 0 35px rgba(239,68,68,0.45));" decoding="sync" fetchpriority="high">
        </div>

        <div class="relative z-10 mt-4 sm:mt-6 flex items-center gap-2 sm:gap-3">
          <span class="h-[1px] w-6 sm:w-12 bg-gradient-to-r from-transparent to-red-500/60"></span>
          <p class="text-[9px] sm:text-xs md:text-sm font-medium tracking-[0.25em] sm:tracking-[0.28em] uppercase text-slate-300 text-center">
            Digital Agency &bull; Production &bull; Intelligence
          </p>
          <span class="h-[1px] w-6 sm:w-12 bg-gradient-to-l from-transparent to-red-500/60"></span>
        </div>
      </div>
    </div>

    <!-- REFINED EDITORIAL SERVICES BAR (MOBILE TOUCH-STRIP / DESKTOP 6-COL GRID) -->
    <div class="relative z-20 w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 pointer-events-auto pb-4">
      
      <!-- MOBILE VIEW (<640px): Interactive Flow Selector with Dynamic Teaser & Instant Navigation -->
      <div class="sm:hidden w-full px-1">
        <!-- Interactive Capsule Pills: Click/Tap Any Word to Switch Active State & Jump to Practice Area -->
        <div class="flex flex-wrap items-center justify-center gap-1.5 pt-2 pb-2.5">
          
          <!-- Item 01 -->
          <button type="button" onclick="selectMobileService(0)" class="mobile-svc-btn group flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/[0.04] border border-white/10 active:scale-95 transition-all text-left" data-index="0">
            <span class="w-1.5 h-1.5 rounded-full bg-red-500 indicator-dot transition-all"></span>
            <span class="text-[11px] font-semibold text-slate-200 group-hover:text-white transition-colors">Website Development</span>
          </button>

          <!-- Item 02 -->
          <button type="button" onclick="selectMobileService(1)" class="mobile-svc-btn group flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/[0.04] border border-white/10 active:scale-95 transition-all text-left" data-index="1">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 indicator-dot transition-all"></span>
            <span class="text-[11px] font-semibold text-slate-300 group-hover:text-white transition-colors">Ad Commercials</span>
          </button>

          <!-- Item 03 -->
          <button type="button" onclick="selectMobileService(2)" class="mobile-svc-btn group flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/[0.04] border border-white/10 active:scale-95 transition-all text-left" data-index="2">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 indicator-dot transition-all"></span>
            <span class="text-[11px] font-semibold text-slate-300 group-hover:text-white transition-colors">Photoshoot</span>
          </button>

          <!-- Item 04 -->
          <button type="button" onclick="selectMobileService(3)" class="mobile-svc-btn group flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/[0.04] border border-white/10 active:scale-95 transition-all text-left" data-index="3">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 indicator-dot transition-all"></span>
            <span class="text-[11px] font-semibold text-slate-300 group-hover:text-white transition-colors">Personal Branding</span>
          </button>

          <!-- Item 05 -->
          <button type="button" onclick="selectMobileService(4)" class="mobile-svc-btn group flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/[0.04] border border-white/10 active:scale-95 transition-all text-left" data-index="4">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 indicator-dot transition-all"></span>
            <span class="text-[11px] font-semibold text-slate-300 group-hover:text-white transition-colors">Performance Ads</span>
          </button>

          <!-- Item 06 -->
          <button type="button" onclick="selectMobileService(5)" class="mobile-svc-btn group flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/[0.04] border border-white/10 active:scale-95 transition-all text-left" data-index="5">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 indicator-dot transition-all"></span>
            <span class="text-[11px] font-semibold text-slate-300 group-hover:text-white transition-colors">AI Automation</span>
          </button>

        </div>

        <!-- Dynamic Live Service Preview & Direct Navigation Link -->
        <div class="mt-1 flex items-center justify-between px-3.5 py-2 rounded-xl bg-gradient-to-r from-red-950/40 via-black/60 to-red-950/20 border border-red-500/20 backdrop-blur-sm">
          <div class="flex items-center gap-2 overflow-hidden">
            <span id="mobile-svc-num" class="text-[10px] font-mono font-bold text-red-500 shrink-0">01</span>
            <p id="mobile-svc-tagline" class="text-[11px] text-slate-300 truncate">High-speed web ecosystems engineered to convert</p>
          </div>
          <a id="mobile-svc-link" href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="shrink-0 flex items-center gap-1 text-[11px] font-bold text-red-400 hover:text-white active:scale-95 transition-all pl-2">
            <span>Explore</span>
            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
          </a>
        </div>
      </div>

      <!-- DESKTOP VIEW (≥640px): 6-Column Minimal Architecture Grid -->
      <div class="hidden sm:grid grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4 border-t border-white/10 pt-6">
        
        <!-- Service 01 -->
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">01</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Website Development
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 02 -->
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">02</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Ad Video Shoot & Commercials
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 03 -->
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">03</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Product & Photoshoot
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 04 -->
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">04</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Personal Branding
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 05 -->
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">05</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            Performance Marketing
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

        <!-- Service 06 -->
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="group block py-2 px-1 transition-all duration-300 hover:-translate-y-1">
          <span class="text-[10px] font-mono font-medium text-red-500/80 group-hover:text-red-400 block tracking-wider mb-1">06</span>
          <h4 class="text-xs sm:text-[13px] font-bold text-slate-300 group-hover:text-white transition-colors tracking-tight leading-snug">
            AI Automation Solutions
          </h4>
          <div class="h-[1px] w-0 group-hover:w-full bg-gradient-to-r from-red-500 to-transparent transition-all duration-300 mt-2"></div>
        </a>

      </div>
    </div>

    <!-- BOTTOM CENTER: LUXURY CTA BUTTON -->
    <div class="relative z-20 max-w-5xl mx-auto px-6 text-center w-full pt-2 sm:pt-4 pointer-events-auto">
      <div class="flex items-center justify-center">
        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="cta-glow group relative inline-flex items-center gap-2 sm:gap-3 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white px-7 sm:px-9 py-3 sm:py-4 rounded-xl font-bold text-xs sm:text-base hover:-translate-y-0.5 active:scale-98 transition-all duration-300 border border-red-400/50 shadow-[0_4px_30px_rgba(239,68,68,0.5)] hover:shadow-[0_4px_45px_rgba(239,68,68,0.85)] overflow-hidden tracking-wide">
          <span class="relative z-10 flex items-center gap-1.5 sm:gap-2">
            <span>Contact Us</span>
            <span class="material-symbols-outlined text-[16px] sm:text-[19px] group-hover:translate-x-1 transition-transform duration-300">arrow_forward</span>
          </span>
          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out pointer-events-none"></div>
        </a>
      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 3. SERVICES SECTION: CLEAN HEADINGS WITH CINEMATIC BACKGROUNDS             -->
  <!-- ========================================================================= -->
  <!-- ========================================================================= -->
  <!-- 3. SERVICES SECTION: CLEAN HEADINGS WITH CINEMATIC BACKGROUNDS             -->
  <!-- ========================================================================= -->
  <section class="w-full py-16 sm:py-24 relative overflow-hidden bg-[#0a0a0f] border-y border-white/10 text-white" id="services">
    <div class="absolute -top-32 left-1/3 w-[500px] h-[500px] bg-red-600/10 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute -bottom-32 right-1/4 w-[500px] h-[500px] bg-rose-600/10 rounded-full blur-[140px] pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-8 sm:space-y-12">
      <!-- Header -->
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 sm:gap-6 border-b border-white/10 pb-5 sm:pb-6">
        <div class="max-w-2xl space-y-2">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-950/60 border border-red-500/30 text-red-400 text-[10px] sm:text-xs font-mono font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-red-500 animate-pulse"></span>
            <span>Practice Areas // Capabilities</span>
          </div>
          <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-tight">Engineered for Compounded Growth</h2>
          <p class="text-xs sm:text-base text-slate-400">High-leverage drivers built to compound enterprise value.</p>
        </div>
        <a class="inline-flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm font-bold text-red-400 hover:text-red-300 group transition-colors pt-1" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
          <span>Schedule capability consultation</span>
          <span class="material-symbols-outlined text-[16px] sm:text-[18px] group-hover:translate-x-1.5 transition-transform">arrow_forward</span>
        </a>
      </div>

      <!-- Clean Cards with Background Images: 2 Columns on Mobile, 3 on Desktop -->
      <div class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-6">
        
        <!-- 01: Website Development -->
        <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="group relative rounded-xl sm:rounded-2xl overflow-hidden min-h-[175px] sm:min-h-[280px] p-3 sm:p-7 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-xl hover:-translate-y-1.5 hover:shadow-[0_20px_45px_rgba(239,68,68,0.3)] block">
          <!-- Background Image with Cinematic Overlay -->
          <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80" alt="Website Development" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-35 group-hover:opacity-60" loading="lazy" decoding="async">
            <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/75 to-black/30 pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#07070a]/90 via-[#07070a]/40 to-transparent pointer-events-none"></div>
          </div>
          
          <div class="relative z-10 flex items-center justify-between">
            <span class="text-[10px] sm:text-xs font-mono font-black px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">01</span>
            <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[17px] sm:text-[24px]">code</span>
          </div>

          <div class="relative z-10 pt-3 sm:pt-10 space-y-2">
            <h3 class="text-xs sm:text-2xl lg:text-3xl font-bold sm:font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug drop-shadow-md">
              Website Development
            </h3>
            
            <!-- Navigation Direction: Click to know more -->
            <div class="pt-1 flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-red-400/90 group-hover:text-white transition-colors">
              <span>Know more</span>
              <span class="material-symbols-outlined text-[12px] sm:text-[15px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </div>
          </div>
        </a>

        <!-- 02: Ad Video Shoot & Commercials -->
        <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="group relative rounded-xl sm:rounded-2xl overflow-hidden min-h-[175px] sm:min-h-[280px] p-3 sm:p-7 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-xl hover:-translate-y-1.5 hover:shadow-[0_20px_45px_rgba(239,68,68,0.3)] block">
          <!-- Background Image with Cinematic Overlay -->
          <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <img src="https://images.unsplash.com/photo-1579632652768-6cb9dcf85912?auto=format&fit=crop&w=1200&q=80" alt="Ad Video Shoot & Commercials" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-35 group-hover:opacity-60" loading="lazy" decoding="async">
            <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/75 to-black/30 pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#07070a]/90 via-[#07070a]/40 to-transparent pointer-events-none"></div>
          </div>
          
          <div class="relative z-10 flex items-center justify-between">
            <span class="text-[10px] sm:text-xs font-mono font-black px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">02</span>
            <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[17px] sm:text-[24px]">videocam</span>
          </div>

          <div class="relative z-10 pt-3 sm:pt-10 space-y-2">
            <h3 class="text-xs sm:text-2xl lg:text-3xl font-bold sm:font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug drop-shadow-md">
              Ad Video &amp; Commercials
            </h3>

            <!-- Navigation Direction: Click to know more -->
            <div class="pt-1 flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-red-400/90 group-hover:text-white transition-colors">
              <span>Know more</span>
              <span class="material-symbols-outlined text-[12px] sm:text-[15px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </div>
          </div>
        </a>

        <!-- 03: Product & Editorial Photoshoot -->
        <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="group relative rounded-xl sm:rounded-2xl overflow-hidden min-h-[175px] sm:min-h-[280px] p-3 sm:p-7 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-xl hover:-translate-y-1.5 hover:shadow-[0_20px_45px_rgba(239,68,68,0.3)] block">
          <!-- Background Image with Cinematic Overlay -->
          <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=80" alt="Product & Editorial Photoshoot" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-35 group-hover:opacity-60" loading="lazy" decoding="async">
            <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/75 to-black/30 pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#07070a]/90 via-[#07070a]/40 to-transparent pointer-events-none"></div>
          </div>
          
          <div class="relative z-10 flex items-center justify-between">
            <span class="text-[10px] sm:text-xs font-mono font-black px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">03</span>
            <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[17px] sm:text-[24px]">photo_camera</span>
          </div>

          <div class="relative z-10 pt-3 sm:pt-10 space-y-2">
            <h3 class="text-xs sm:text-2xl lg:text-3xl font-bold sm:font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug drop-shadow-md">
              Editorial Photoshoot
            </h3>

            <!-- Navigation Direction: Click to know more -->
            <div class="pt-1 flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-red-400/90 group-hover:text-white transition-colors">
              <span>Know more</span>
              <span class="material-symbols-outlined text-[12px] sm:text-[15px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </div>
          </div>
        </a>

        <!-- 04: Personal Branding & Authority -->
        <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="group relative rounded-xl sm:rounded-2xl overflow-hidden min-h-[175px] sm:min-h-[280px] p-3 sm:p-7 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-xl hover:-translate-y-1.5 hover:shadow-[0_20px_45px_rgba(239,68,68,0.3)] block">
          <!-- Background Image with Cinematic Overlay -->
          <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=1200&q=80" alt="Personal Branding & Authority" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-35 group-hover:opacity-60" loading="lazy" decoding="async">
            <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/75 to-black/30 pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#07070a]/90 via-[#07070a]/40 to-transparent pointer-events-none"></div>
          </div>
          
          <div class="relative z-10 flex items-center justify-between">
            <span class="text-[10px] sm:text-xs font-mono font-black px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">04</span>
            <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[17px] sm:text-[24px]">stars</span>
          </div>

          <div class="relative z-10 pt-3 sm:pt-10 space-y-2">
            <h3 class="text-xs sm:text-2xl lg:text-3xl font-bold sm:font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug drop-shadow-md">
              Personal Branding
            </h3>

            <!-- Navigation Direction: Click to know more -->
            <div class="pt-1 flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-red-400/90 group-hover:text-white transition-colors">
              <span>Know more</span>
              <span class="material-symbols-outlined text-[12px] sm:text-[15px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </div>
          </div>
        </a>

        <!-- 05: Performance Marketing & Demand -->
        <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="group relative rounded-xl sm:rounded-2xl overflow-hidden min-h-[175px] sm:min-h-[280px] p-3 sm:p-7 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-xl hover:-translate-y-1.5 hover:shadow-[0_20px_45px_rgba(239,68,68,0.3)] block">
          <!-- Background Image with Cinematic Overlay -->
          <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80" alt="Performance Marketing & Demand" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-35 group-hover:opacity-60" loading="lazy" decoding="async">
            <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/75 to-black/30 pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#07070a]/90 via-[#07070a]/40 to-transparent pointer-events-none"></div>
          </div>
          
          <div class="relative z-10 flex items-center justify-between">
            <span class="text-[10px] sm:text-xs font-mono font-black px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">05</span>
            <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[17px] sm:text-[24px]">rocket_launch</span>
          </div>

          <div class="relative z-10 pt-3 sm:pt-10 space-y-2">
            <h3 class="text-xs sm:text-2xl lg:text-3xl font-bold sm:font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug drop-shadow-md">
              Performance Marketing
            </h3>

            <!-- Navigation Direction: Click to know more -->
            <div class="pt-1 flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-red-400/90 group-hover:text-white transition-colors">
              <span>Know more</span>
              <span class="material-symbols-outlined text-[12px] sm:text-[15px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </div>
          </div>
        </a>

        <!-- 06: AI Automation & ChatGPT Solutions -->
        <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="group relative rounded-xl sm:rounded-2xl overflow-hidden min-h-[175px] sm:min-h-[280px] p-3 sm:p-7 flex flex-col justify-between border border-white/10 hover:border-red-500/80 transition-all duration-500 shadow-xl hover:-translate-y-1.5 hover:shadow-[0_20px_45px_rgba(239,68,68,0.3)] block">
          <!-- Background Image with Cinematic Overlay -->
          <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <img src="https://images.unsplash.com/photo-1620712943543-bcc4688e7485?auto=format&fit=crop&w=1200&q=80" alt="AI Automation & ChatGPT Solutions" class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-110 opacity-35 group-hover:opacity-60" loading="lazy" decoding="async">
            <div class="absolute inset-0 bg-gradient-to-t from-[#07070a] via-[#07070a]/75 to-black/30 pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#07070a]/90 via-[#07070a]/40 to-transparent pointer-events-none"></div>
          </div>
          
          <div class="relative z-10 flex items-center justify-between">
            <span class="text-[10px] sm:text-xs font-mono font-black px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/50 text-red-300">06</span>
            <span class="material-symbols-outlined text-white/50 group-hover:text-red-400 transition-colors text-[17px] sm:text-[24px]">smart_toy</span>
          </div>

          <div class="relative z-10 pt-3 sm:pt-10 space-y-2">
            <h3 class="text-xs sm:text-2xl lg:text-3xl font-bold sm:font-black text-white group-hover:text-red-400 transition-colors tracking-tight leading-snug drop-shadow-md">
              AI Solutions &amp; Automation
            </h3>

            <!-- Navigation Direction: Click to know more -->
            <div class="pt-1 flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-red-400/90 group-hover:text-white transition-colors">
              <span>Know more</span>
              <span class="material-symbols-outlined text-[12px] sm:text-[15px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </div>
          </div>
        </a>

      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 4. WHY ADMANTRA: APEX NEXUS & REVENUE ENGINE MATRIX                       -->
  <!-- ========================================================================= -->
  <section class="w-full relative overflow-hidden bg-[#07070a] text-white py-24 lg:py-32 border-y border-red-500/20" id="why-admantra">
    
    <!-- Dynamic Interactive Starfield / Particle Canvas -->
    <canvas id="nexus-particle-canvas" class="absolute inset-0 w-full h-full pointer-events-none z-0 opacity-70"></canvas>

    <!-- Glowing Cyber Grid Background -->
    <div class="absolute inset-0 pointer-events-none z-0">
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(239,68,68,0.18)_0%,rgba(7,7,10,0.98)_75%)]"></div>
      <div class="absolute -top-32 left-1/3 w-[600px] h-[600px] bg-red-500/15 rounded-full blur-[140px] pointer-events-none animate-pulse"></div>
      <div class="absolute -bottom-32 right-1/3 w-[600px] h-[600px] bg-red-600/15 rounded-full blur-[140px] pointer-events-none animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <!-- DUAL HIGH-SPEED KINETIC TYPOGRAPHY STREAMS -->
    <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 pointer-events-none overflow-hidden z-0 select-none opacity-20 space-y-6">
      <div class="kinetic-stream-1 whitespace-nowrap text-5xl sm:text-7xl lg:text-8xl font-black uppercase tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-red-500/40 via-rose-600/40 to-red-700/40">
        <span class="px-6">✦ SPECIALIZED THINKING</span>
        <span class="px-6">✦ AI-READY GROWTH</span>
        <span class="px-6">✦ CREATIVE × PERFORMANCE</span>
        <span class="px-6">✦ STRATEGY FIRST</span>
        <span class="px-6">✦ ELITE PARTNER NETWORK</span>
        <span class="px-6">✦ BUSINESS IMPACT</span>
        <span class="px-6">✦ SPECIALIZED THINKING</span>
        <span class="px-6">✦ AI-READY GROWTH</span>
        <span class="px-6">✦ CREATIVE × PERFORMANCE</span>
        <span class="px-6">✦ STRATEGY FIRST</span>
        <span class="px-6">✦ ELITE PARTNER NETWORK</span>
        <span class="px-6">✦ BUSINESS IMPACT</span>
      </div>
      <div class="kinetic-stream-2 whitespace-nowrap text-5xl sm:text-7xl lg:text-8xl font-black uppercase tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-rose-500/40 via-red-500/40 to-red-800/40">
        <span class="px-6">★ BEYOND CAMPAIGNS</span>
        <span class="px-6">★ NET MARGIN ROI</span>
        <span class="px-6">★ 10X ATTRIBUTION</span>
        <span class="px-6">★ ZERO COOKIE-CUTTER</span>
        <span class="px-6">★ LLM CITATIONS</span>
        <span class="px-6">★ UNIT ECONOMICS</span>
        <span class="px-6">★ BEYOND CAMPAIGNS</span>
        <span class="px-6">★ NET MARGIN ROI</span>
        <span class="px-6">★ 10X ATTRIBUTION</span>
        <span class="px-6">★ ZERO COOKIE-CUTTER</span>
        <span class="px-6">★ LLM CITATIONS</span>
        <span class="px-6">★ UNIT ECONOMICS</span>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 space-y-14">
      
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto space-y-3">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-950/80 border border-red-500/40 text-red-300 text-xs font-mono font-bold tracking-widest uppercase shadow-[0_0_20px_rgba(239,68,68,0.35)]">
          <span class="w-2 h-2 rounded-full bg-red-400 animate-ping"></span>
          <span>THE ADMANTRA FORMULA // 0.0</span>
        </div>
        <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight">
          We Think <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-red-300 to-red-500 drop-shadow-[0_0_35px_rgba(239,68,68,0.45)]">Beyond Campaigns.</span>
        </h2>
        <p class="text-sm sm:text-base text-gray-400 max-w-xl mx-auto font-medium">
          Zero cookie-cutter fluff. 6 non-negotiable vectors of market dominance.
        </p>
      </div>

      <!-- THE HOLOGRAPHIC NEXUS STAGE -->
      <!-- MOBILE VIEW (<768px): Sleek Fluid Neural Circuit Stream (No Box Enclosures) -->
      <div class="md:hidden relative px-2 py-4">
        
        <!-- Central Animated Laser Backbone Line -->
        <div class="absolute left-6 top-8 bottom-8 w-[2px] bg-gradient-to-b from-red-500/80 via-rose-500/40 to-transparent pointer-events-none"></div>

        <div class="space-y-6 relative z-10 pl-1">
          
          <!-- Stream Item 01 -->
          <div class="flex items-start gap-3.5 group">
            <div class="relative mt-0.5 shrink-0">
              <div class="w-10 h-10 rounded-full bg-[#0a0a0f] border border-red-500/60 shadow-[0_0_15px_rgba(239,68,68,0.4)] flex items-center justify-center text-red-400">
                <span class="material-symbols-outlined text-[18px]">psychology_alt</span>
              </div>
              <span class="absolute -top-1 -right-1 text-[8px] font-mono font-bold px-1 rounded bg-red-950 border border-red-500/40 text-red-300">01</span>
            </div>
            <div class="flex-1 pb-3 border-b border-white/[0.08]">
              <div class="flex items-baseline justify-between gap-2">
                <h4 class="text-sm font-extrabold text-white group-hover:text-red-400 transition-colors tracking-tight">Specialized Thinking</h4>
                <span class="text-[9px] font-mono text-red-400/80 font-bold shrink-0">01 //</span>
              </div>
              <p class="text-[11px] text-gray-400 font-mono mt-0.5">Custom Playbooks &bull; Zero Templates</p>
            </div>
          </div>

          <!-- Stream Item 02 -->
          <div class="flex items-start gap-3.5 group">
            <div class="relative mt-0.5 shrink-0">
              <div class="w-10 h-10 rounded-full bg-[#0a0a0f] border border-red-500/60 shadow-[0_0_15px_rgba(239,68,68,0.4)] flex items-center justify-center text-red-400">
                <span class="material-symbols-outlined text-[18px]">palette</span>
              </div>
              <span class="absolute -top-1 -right-1 text-[8px] font-mono font-bold px-1 rounded bg-red-950 border border-red-500/40 text-red-300">02</span>
            </div>
            <div class="flex-1 pb-3 border-b border-white/[0.08]">
              <div class="flex items-baseline justify-between gap-2">
                <h4 class="text-sm font-extrabold text-white group-hover:text-red-400 transition-colors tracking-tight">Creative &times; Performance</h4>
                <span class="text-[9px] font-mono text-red-400/80 font-bold shrink-0">02 //</span>
              </div>
              <p class="text-[11px] text-gray-400 font-mono mt-0.5">Art Meets Math &bull; Algorithmic Hooks</p>
            </div>
          </div>

          <!-- Stream Item 03 -->
          <div class="flex items-start gap-3.5 group">
            <div class="relative mt-0.5 shrink-0">
              <div class="w-10 h-10 rounded-full bg-[#0a0a0f] border border-red-500/60 shadow-[0_0_15px_rgba(239,68,68,0.4)] flex items-center justify-center text-red-400">
                <span class="material-symbols-outlined text-[18px]">diversity_3</span>
              </div>
              <span class="absolute -top-1 -right-1 text-[8px] font-mono font-bold px-1 rounded bg-red-950 border border-red-500/40 text-red-300">03</span>
            </div>
            <div class="flex-1 pb-3 border-b border-white/[0.08]">
              <div class="flex items-baseline justify-between gap-2">
                <h4 class="text-sm font-extrabold text-white group-hover:text-red-400 transition-colors tracking-tight">Elite Expert Network</h4>
                <span class="text-[9px] font-mono text-red-400/80 font-bold shrink-0">03 //</span>
              </div>
              <p class="text-[11px] text-gray-400 font-mono mt-0.5">Senior Partners Only &bull; Zero Juniors</p>
            </div>
          </div>

          <!-- Stream Item 04 -->
          <div class="flex items-start gap-3.5 group">
            <div class="relative mt-0.5 shrink-0">
              <div class="w-10 h-10 rounded-full bg-[#0a0a0f] border border-red-500/60 shadow-[0_0_15px_rgba(239,68,68,0.4)] flex items-center justify-center text-red-400">
                <span class="material-symbols-outlined text-[18px]">chess</span>
              </div>
              <span class="absolute -top-1 -right-1 text-[8px] font-mono font-bold px-1 rounded bg-red-950 border border-red-500/40 text-red-300">04</span>
            </div>
            <div class="flex-1 pb-3 border-b border-white/[0.08]">
              <div class="flex items-baseline justify-between gap-2">
                <h4 class="text-sm font-extrabold text-white group-hover:text-red-400 transition-colors tracking-tight">Strategy First</h4>
                <span class="text-[9px] font-mono text-red-400/80 font-bold shrink-0">04 //</span>
              </div>
              <p class="text-[11px] text-gray-400 font-mono mt-0.5">Airtight Unit Economics &bull; Scaled CAC</p>
            </div>
          </div>

          <!-- Stream Item 05 -->
          <div class="flex items-start gap-3.5 group">
            <div class="relative mt-0.5 shrink-0">
              <div class="w-10 h-10 rounded-full bg-[#0a0a0f] border border-red-500/60 shadow-[0_0_15px_rgba(239,68,68,0.4)] flex items-center justify-center text-red-400">
                <span class="material-symbols-outlined text-[18px]">smart_toy</span>
              </div>
              <span class="absolute -top-1 -right-1 text-[8px] font-mono font-bold px-1 rounded bg-red-950 border border-red-500/40 text-red-300">05</span>
            </div>
            <div class="flex-1 pb-3 border-b border-white/[0.08]">
              <div class="flex items-baseline justify-between gap-2">
                <h4 class="text-sm font-extrabold text-white group-hover:text-red-400 transition-colors tracking-tight">AI-Ready Architecture</h4>
                <span class="text-[9px] font-mono text-red-400/80 font-bold shrink-0">05 //</span>
              </div>
              <p class="text-[11px] text-gray-400 font-mono mt-0.5">LLM Ingestion &bull; Semantic Citations</p>
            </div>
          </div>

          <!-- Stream Item 06 -->
          <div class="flex items-start gap-3.5 group">
            <div class="relative mt-0.5 shrink-0">
              <div class="w-10 h-10 rounded-full bg-[#0a0a0f] border border-red-500/60 shadow-[0_0_15px_rgba(239,68,68,0.4)] flex items-center justify-center text-red-400">
                <span class="material-symbols-outlined text-[18px]">monetization_on</span>
              </div>
              <span class="absolute -top-1 -right-1 text-[8px] font-mono font-bold px-1 rounded bg-red-950 border border-red-500/40 text-red-300">06</span>
            </div>
            <div class="flex-1">
              <div class="flex items-baseline justify-between gap-2">
                <h4 class="text-sm font-extrabold text-white group-hover:text-red-400 transition-colors tracking-tight">Enterprise Valuation</h4>
                <span class="text-[9px] font-mono text-red-400/80 font-bold shrink-0">06 //</span>
              </div>
              <p class="text-[11px] text-gray-400 font-mono mt-0.5">Net Margin Growth &bull; Market Dominance</p>
            </div>
          </div>

        </div>
      </div>

      <!-- DESKTOP VIEW (≥768px): 3D GYRO NEXUS STAGE -->
      <div id="nexus-stage" class="hidden md:flex relative min-h-[580px] lg:min-h-[640px] items-center justify-center" style="perspective: 1200px;">
        
        <!-- Animated Connecting Fiber Lines (SVG Background) -->
        <svg class="absolute inset-0 w-full h-full pointer-events-none z-0 hidden md:block" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="laserGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#ef4444" stop-opacity="0.8" />
              <stop offset="100%" stop-color="#b91c1c" stop-opacity="0.8" />
            </linearGradient>
          </defs>
          <line x1="50%" y1="50%" x2="20%" y2="20%" stroke="url(#laserGrad1)" stroke-width="1.5" class="laser-line-anim" />
          <line x1="50%" y1="50%" x2="20%" y2="50%" stroke="url(#laserGrad1)" stroke-width="1.5" class="laser-line-anim" style="animation-delay: -1.2s;" />
          <line x1="50%" y1="50%" x2="20%" y2="80%" stroke="url(#laserGrad1)" stroke-width="1.5" class="laser-line-anim" style="animation-delay: -2.4s;" />
          <line x1="50%" y1="50%" x2="80%" y2="20%" stroke="url(#laserGrad1)" stroke-width="1.5" class="laser-line-anim" style="animation-delay: -0.6s;" />
          <line x1="50%" y1="50%" x2="80%" y2="50%" stroke="url(#laserGrad1)" stroke-width="1.5" class="laser-line-anim" style="animation-delay: -1.8s;" />
          <line x1="50%" y1="50%" x2="80%" y2="80%" stroke="url(#laserGrad1)" stroke-width="1.5" class="laser-line-anim" style="animation-delay: -3s;" />
        </svg>

        <!-- CENTER 3D GYROSCOPE CORE -->
        <div class="relative z-10 flex flex-col items-center justify-center p-8 gyro-container select-none">
          <div class="gyro-ring gyro-ring-1 flex items-center justify-center"></div>
          <div class="gyro-ring gyro-ring-2 flex items-center justify-center"></div>
          <div class="gyro-ring gyro-ring-3 flex items-center justify-center"></div>
          
          <!-- Radar Sweep Beam -->
          <div class="absolute w-[360px] h-[360px] pointer-events-none rounded-full overflow-hidden opacity-30">
            <div class="radar-sweep-beam w-full h-full bg-[conic-gradient(from_0deg,transparent_0deg,transparent_270deg,rgba(239,68,68,0.4)_360deg)] rounded-full"></div>
          </div>

          <!-- Central Pulsating Orb -->
          <div class="relative w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-gradient-to-tr from-red-600 via-rose-600 to-red-800 p-[2px] shadow-[0_0_60px_rgba(239,68,68,0.6)] animate-pulse flex items-center justify-center cursor-pointer group">
            <div class="w-full h-full rounded-full bg-[#07070a] flex flex-col items-center justify-center text-center p-3 backdrop-blur-md group-hover:scale-105 transition-transform duration-300">
              <span class="material-symbols-outlined text-3xl sm:text-4xl text-red-300 group-hover:rotate-180 transition-transform duration-700">all_inclusive</span>
              <span class="text-[11px] sm:text-xs font-black tracking-widest text-white uppercase mt-1">ADMANTRA</span>
              <span class="text-[8px] font-mono tracking-wider text-red-400">APEX ENGINE</span>
            </div>
          </div>
        </div>

        <!-- 6 FLOATING KINETIC ENERGY NODES -->
        <div class="absolute inset-0 flex flex-col justify-between p-4 md:block pointer-events-none">
          
          <!-- Node 01: Top Left -->
          <div class="md:absolute md:top-[8%] md:left-[5%] lg:left-[10%] pointer-events-auto node-float-1 z-20">
            <div class="kinetic-node flex items-center gap-3.5 px-5 py-3.5 rounded-full bg-[#0e0a12]/85 border border-red-500/40 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.5),0_0_25px_rgba(239,68,68,0.25)] cursor-pointer group">
              <div class="w-9 h-9 rounded-full bg-red-500/20 text-red-300 border border-red-500/40 flex items-center justify-center group-hover:bg-red-400 group-hover:text-black group-hover:rotate-12 transition-all">
                <span class="material-symbols-outlined text-[20px]">psychology_alt</span>
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <span class="text-[10px] font-mono text-red-400 font-bold">01 //</span>
                  <h4 class="text-sm font-extrabold text-white tracking-wide group-hover:text-red-300 transition-colors">Specialized Thinking</h4>
                </div>
                <div class="text-[10px] font-mono text-gray-400 uppercase tracking-wider">Custom Playbooks</div>
              </div>
              <span class="w-1.5 h-1.5 rounded-full bg-red-400 group-hover:animate-ping ml-1"></span>
            </div>
          </div>

          <!-- Node 02: Middle Left -->
          <div class="md:absolute md:top-[44%] md:left-[2%] lg:left-[6%] pointer-events-auto node-float-2 z-20">
            <div class="kinetic-node flex items-center gap-3.5 px-5 py-3.5 rounded-full bg-[#0e0a12]/85 border border-red-500/40 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.5),0_0_25px_rgba(239,68,68,0.25)] cursor-pointer group">
              <div class="w-9 h-9 rounded-full bg-red-500/20 text-red-300 border border-red-500/40 flex items-center justify-center group-hover:bg-red-500 group-hover:text-black group-hover:rotate-12 transition-all">
                <span class="material-symbols-outlined text-[20px]">palette</span>
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <span class="text-[10px] font-mono text-red-400 font-bold">02 //</span>
                  <h4 class="text-sm font-extrabold text-white tracking-wide group-hover:text-red-300 transition-colors">Creative × Performance</h4>
                </div>
                <div class="text-[10px] font-mono text-gray-400 uppercase tracking-wider">Art Meets Math</div>
              </div>
              <span class="w-1.5 h-1.5 rounded-full bg-red-500 group-hover:animate-ping ml-1"></span>
            </div>
          </div>

          <!-- Node 03: Bottom Left -->
          <div class="md:absolute md:bottom-[8%] md:left-[5%] lg:left-[10%] pointer-events-auto node-float-3 z-20">
            <div class="kinetic-node flex items-center gap-3.5 px-5 py-3.5 rounded-full bg-[#0e0a12]/85 border border-red-500/40 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.5),0_0_25px_rgba(239,68,68,0.25)] cursor-pointer group">
              <div class="w-9 h-9 rounded-full bg-red-500/20 text-red-300 border border-red-500/40 flex items-center justify-center group-hover:bg-red-400 group-hover:text-black group-hover:rotate-12 transition-all">
                <span class="material-symbols-outlined text-[20px]">diversity_3</span>
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <span class="text-[10px] font-mono text-red-400 font-bold">03 //</span>
                  <h4 class="text-sm font-extrabold text-white tracking-wide group-hover:text-red-300 transition-colors">Elite Expert Network</h4>
                </div>
                <div class="text-[10px] font-mono text-gray-400 uppercase tracking-wider">Senior Partners Only</div>
              </div>
              <span class="w-1.5 h-1.5 rounded-full bg-red-400 group-hover:animate-ping ml-1"></span>
            </div>
          </div>

          <!-- Node 04: Top Right -->
          <div class="md:absolute md:top-[8%] md:right-[5%] lg:right-[10%] pointer-events-auto node-float-4 z-20">
            <div class="kinetic-node flex items-center gap-3.5 px-5 py-3.5 rounded-full bg-[#0e0a12]/85 border border-red-500/40 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.5),0_0_25px_rgba(239,68,68,0.25)] cursor-pointer group">
              <span class="w-1.5 h-1.5 rounded-full bg-red-400 group-hover:animate-ping mr-1"></span>
              <div>
                <div class="flex items-center gap-2">
                  <h4 class="text-sm font-extrabold text-white tracking-wide group-hover:text-red-300 transition-colors">Strategy First</h4>
                  <span class="text-[10px] font-mono text-red-400 font-bold">// 04</span>
                </div>
                <div class="text-[10px] font-mono text-gray-400 uppercase tracking-wider text-right">Airtight Unit Economics</div>
              </div>
              <div class="w-9 h-9 rounded-full bg-red-500/20 text-red-300 border border-red-500/40 flex items-center justify-center group-hover:bg-red-400 group-hover:text-black group-hover:rotate-12 transition-all">
                <span class="material-symbols-outlined text-[20px]">chess</span>
              </div>
            </div>
          </div>

          <!-- Node 05: Middle Right -->
          <div class="md:absolute md:top-[44%] md:right-[2%] lg:right-[6%] pointer-events-auto node-float-5 z-20">
            <div class="kinetic-node flex items-center gap-3.5 px-5 py-3.5 rounded-full bg-[#0e0a12]/85 border border-red-500/40 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.5),0_0_25px_rgba(239,68,68,0.25)] cursor-pointer group">
              <span class="w-1.5 h-1.5 rounded-full bg-red-500 group-hover:animate-ping mr-1"></span>
              <div>
                <div class="flex items-center gap-2">
                  <h4 class="text-sm font-extrabold text-white tracking-wide group-hover:text-red-300 transition-colors">AI-Ready Approach</h4>
                  <span class="text-[10px] font-mono text-red-400 font-bold">// 05</span>
                </div>
                <div class="text-[10px] font-mono text-gray-400 uppercase tracking-wider text-right">LLM Ingestion & Citations</div>
              </div>
              <div class="w-9 h-9 rounded-full bg-red-500/20 text-red-300 border border-red-500/40 flex items-center justify-center group-hover:bg-red-500 group-hover:text-black group-hover:rotate-12 transition-all">
                <span class="material-symbols-outlined text-[20px]">smart_toy</span>
              </div>
            </div>
          </div>

          <!-- Node 06: Bottom Right -->
          <div class="md:absolute md:bottom-[8%] md:right-[5%] lg:right-[10%] pointer-events-auto node-float-6 z-20">
            <div class="kinetic-node flex items-center gap-3.5 px-5 py-3.5 rounded-full bg-[#0e0a12]/85 border border-red-500/40 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.5),0_0_25px_rgba(239,68,68,0.25)] cursor-pointer group">
              <span class="w-1.5 h-1.5 rounded-full bg-red-400 group-hover:animate-ping mr-1"></span>
              <div>
                <div class="flex items-center gap-2">
                  <h4 class="text-sm font-extrabold text-white tracking-wide group-hover:text-red-300 transition-colors">Business Impact</h4>
                  <span class="text-[10px] font-mono text-red-400 font-bold">// 06</span>
                </div>
                <div class="text-[10px] font-mono text-gray-400 uppercase tracking-wider text-right">Net Margin & Valuation</div>
              </div>
              <div class="w-9 h-9 rounded-full bg-red-500/20 text-red-300 border border-red-500/40 flex items-center justify-center group-hover:bg-red-400 group-hover:text-black group-hover:rotate-12 transition-all">
                <span class="material-symbols-outlined text-[20px]">monetization_on</span>
              </div>
            </div>
          </div>

        </div>

      </div>

      <!-- Bottom Interactive Pill Status -->
      <div class="text-center pt-2">
        <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-white/5 border border-white/10 text-white/60 text-xs font-mono backdrop-blur-sm">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
          <span>INTERACTIVE PHYSICS ENGAGED</span>
          <span class="text-white/20">|</span>
          <span class="text-red-300">HOVER TO ENERGIZE</span>
        </div>
      </div>

    </div>
  </section>


  <!-- ========================================================================= -->
  <!-- 5. PORTFOLIO SHOWCASE: SECTOR MATRIX (PHOTO 4 - CLEAN HEADINGS + LINKS)   -->
  <!-- ========================================================================= -->
  <section class="w-full relative overflow-hidden py-24 lg:py-28 bg-[#0a0a0f] text-white border-y border-white/10" id="portfolio">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 space-y-12">
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto space-y-4">
        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-red-950/70 border border-red-500/30 text-red-300 text-xs font-mono font-bold uppercase tracking-widest shadow-[0_0_20px_rgba(239,68,68,0.25)]">
          <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
          <span>WHO WE EMPOWER // SECTOR MATRIX</span>
        </div>
        <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight">
          Ambitious Brands. <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 via-rose-300 to-white drop-shadow-[0_0_35px_rgba(239,68,68,0.6)]">Visionary Leaders.</span>
        </h2>
        <p class="text-sm sm:text-base text-slate-300 leading-relaxed font-normal max-w-xl mx-auto">
          Hover over each sector to inspect tailored penetration strategies and explore case study portfolios.
        </p>
      </div>

      <!-- MOBILE VIEW (<1024px): Interactive Sector Matrix Showcase (Touch-Friendly Tabs + Dynamic Hero Card) -->
      <div class="lg:hidden space-y-4">
        <!-- Interactive Horizontal Capsule Selector -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1 px-0.5 snap-x snap-mandatory">
          <button type="button" onclick="selectSector(0)" class="sector-tab-btn snap-start shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-xl bg-red-950/60 border border-red-500/60 text-white active:scale-95 transition-all text-left" data-index="0">
            <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse tab-dot"></span>
            <span class="text-xs font-bold whitespace-nowrap">Founders</span>
          </button>
          <button type="button" onclick="selectSector(1)" class="sector-tab-btn snap-start shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.04] border border-white/10 text-slate-300 hover:text-white active:scale-95 transition-all text-left" data-index="1">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 tab-dot"></span>
            <span class="text-xs font-bold whitespace-nowrap">D2C &amp; E-Com</span>
          </button>
          <button type="button" onclick="selectSector(2)" class="sector-tab-btn snap-start shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.04] border border-white/10 text-slate-300 hover:text-white active:scale-95 transition-all text-left" data-index="2">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 tab-dot"></span>
            <span class="text-xs font-bold whitespace-nowrap">B2B &amp; SaaS</span>
          </button>
          <button type="button" onclick="selectSector(3)" class="sector-tab-btn snap-start shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.04] border border-white/10 text-slate-300 hover:text-white active:scale-95 transition-all text-left" data-index="3">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 tab-dot"></span>
            <span class="text-xs font-bold whitespace-nowrap">Fintech</span>
          </button>
          <button type="button" onclick="selectSector(4)" class="sector-tab-btn snap-start shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.04] border border-white/10 text-slate-300 hover:text-white active:scale-95 transition-all text-left" data-index="4">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 tab-dot"></span>
            <span class="text-xs font-bold whitespace-nowrap">Healthcare</span>
          </button>
          <button type="button" onclick="selectSector(5)" class="sector-tab-btn snap-start shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.04] border border-white/10 text-slate-300 hover:text-white active:scale-95 transition-all text-left" data-index="5">
            <span class="w-1.5 h-1.5 rounded-full bg-white/20 tab-dot"></span>
            <span class="text-xs font-bold whitespace-nowrap">Hospitality</span>
          </button>
        </div>

        <!-- Dynamic Featured Sector Hero Card -->
        <div class="relative rounded-2xl overflow-hidden min-h-[340px] p-5 sm:p-7 flex flex-col justify-between border border-red-500/40 shadow-2xl bg-[#09090e]">
          <!-- Dynamic Background Image -->
          <img id="mobile-sector-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcEk-A2Y3k29pTGzaqVcv57-8PrneEC2OUfnlC7tTrZgvmZsu4CUSq1zEtegSO2NlbKEQk-bFizqVUvMjfuMG1cEK48JuGoAkX4NTA-4gDG4uBHBJcZrWa1MRDNTW5Gn5XJuXdsheKX6A7qzVvN1zr9RvkXHkf3qL3tLCTK99STAzujnp1Xnm8FAldcypsK5NyQkOLRaO_W10WPCsrulfuV9uaz3HGsMHyriC0Y3UK" alt="Sector Background" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500 opacity-40 pointer-events-none" loading="lazy" decoding="async">
          <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/70 to-black/30 pointer-events-none"></div>

          <!-- Top Header Info -->
          <div class="relative z-10 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
              <div id="mobile-sector-icon-box" class="w-9 h-9 rounded-xl bg-red-600 text-white border border-white/20 flex items-center justify-center shadow-lg shadow-red-600/40">
                <span id="mobile-sector-icon" class="material-symbols-outlined text-[18px]">person_celebrate</span>
              </div>
              <div>
                <span id="mobile-sector-vector" class="text-[9px] font-mono text-red-400 font-bold uppercase tracking-widest">01 // VECTOR SECTOR</span>
                <div id="mobile-sector-subtitle" class="text-[10px] font-mono text-white/60 uppercase">Category Sovereign</div>
              </div>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-white/10 border border-white/20 text-white text-[10px] font-mono">
              Active Spec
            </span>
          </div>

          <!-- Bottom Content Info -->
          <div class="relative z-10 pt-8 space-y-3">
            <div>
              <h3 id="mobile-sector-title" class="text-xl sm:text-2xl font-black text-white tracking-tight leading-snug">
                Founders &amp; Visionary Leaders
              </h3>
              <p id="mobile-sector-desc" class="text-xs text-slate-300 leading-relaxed font-normal pt-1">
                Personal authority architectures &amp; category-defining prestige for enterprise leaders.
              </p>
            </div>

            <div class="pt-2 border-t border-white/15 flex items-center justify-between gap-2">
              <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-red-500/10 border border-red-500/30 text-red-300 font-mono text-[11px] font-bold">
                <span class="material-symbols-outlined text-[14px] text-red-400">trending_up</span>
                <span id="mobile-sector-stat">+240% Authority Reach</span>
              </div>

              <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 px-3.5 py-2 rounded-xl border border-white/25 shadow-lg shadow-red-600/30 active:scale-95 transition-all">
                <span>Explore</span>
                <span class="material-symbols-outlined text-[14px]">east</span>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- DESKTOP VIEW (≥1024px): Silky Smooth Interactive Accordion Track -->
      <div class="hidden lg:flex empower-accordion-track" id="empower-accordion">
        
        <!-- Accordion Panel 01: Founders & Visionaries -->
        <div class="accordion-panel active group" data-panel-index="0">
          <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcEk-A2Y3k29pTGzaqVcv57-8PrneEC2OUfnlC7tTrZgvmZsu4CUSq1zEtegSO2NlbKEQk-bFizqVUvMjfuMG1cEK48JuGoAkX4NTA-4gDG4uBHBJcZrWa1MRDNTW5Gn5XJuXdsheKX6A7qzVvN1zr9RvkXHkf3qL3tLCTK99STAzujnp1Xnm8FAldcypsK5NyQkOLRaO_W10WPCsrulfuV9uaz3HGsMHyriC0Y3UK" alt="Executive Portrait" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 pointer-events-none" loading="lazy" decoding="async">
          <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/60 to-black/35 pointer-events-none"></div>
          <div class="absolute inset-0 bg-gradient-to-tr from-red-600/30 via-transparent to-rose-400/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

          <div class="panel-collapsed-view absolute inset-0 z-10 flex flex-col justify-between items-center p-6 pointer-events-none">
            <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-red-400 shadow-md">
              <span class="material-symbols-outlined text-[20px]">person_celebrate</span>
            </div>
            <div class="flex-1 flex items-center justify-center py-6">
              <span class="vertical-title text-xs font-mono font-bold tracking-widest uppercase text-white/80 whitespace-nowrap">
                01 // Founders &amp; Visionaries
              </span>
            </div>
            <div class="w-2 h-2 rounded-full bg-red-500"></div>
          </div>

          <div class="panel-expanded-view relative z-20 flex flex-col justify-between h-full p-6 sm:p-8">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-red-600 text-white border border-white/20 flex items-center justify-center shadow-lg shadow-red-600/40">
                  <span class="material-symbols-outlined text-[22px]">person_celebrate</span>
                </div>
                <div>
                  <span class="text-[10px] font-mono text-red-400 font-bold uppercase tracking-widest">01 // VECTOR SECTOR</span>
                  <div class="text-[11px] font-mono text-white/60 uppercase">Category Sovereign</div>
                </div>
              </div>
              <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold">
                <span>Active Spec</span>
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
              </div>
            </div>

            <div class="space-y-4 pt-10">
              <div>
                <h3 class="text-xl sm:text-3xl font-black text-white tracking-tight leading-snug drop-shadow-sm">
                  Founders &amp; Visionary Leaders
                </h3>
                <p class="text-xs sm:text-sm text-white/80 leading-relaxed font-normal pt-1 max-w-md">
                  Personal authority architectures &amp; category-defining prestige for enterprise leaders.
                </p>
              </div>

              <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-500/10 border border-red-500/30 text-red-300 font-mono text-xs font-bold">
                  <span class="material-symbols-outlined text-[16px] text-red-400">trending_up</span>
                  <span>+240% Authority Reach</span>
                </div>

                <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 px-4 py-2.5 rounded-xl border border-white/25 shadow-lg shadow-red-600/30 hover:shadow-red-500/50 hover:-translate-y-0.5 active:scale-95 transition-all duration-300 group/btn">
                  <span>Explore Case Study</span>
                  <span class="material-symbols-outlined text-[16px] group-hover/btn:translate-x-1 transition-transform">east</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Accordion Panel 02: Real Estate & Luxury Assets -->
        <div class="accordion-panel group" data-panel-index="1">
          <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCT3Gy55NZPL0KjACkxKKcndX06f1JgR8Eb_WSwazAoHlbPAoyEg_U3zTF5IoZHVv6_sjjECir4fhyxlYu6vFbWeaH9_RohFPPCCm1QwqQCZP0V1IfJYEcNk4YtyZyAtUrJ83OSWKEw69LOv8HTfJNYZ7CpqhYFzVlNUcbSpR9SCOEVIDj4ThtppIxWAFKDWcBaloybDNhdBzYHO3jlFmJdL324f8-SMPe82URvUTZm" alt="Real Estate High-Rise" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 pointer-events-none" loading="lazy" decoding="async">
          <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/60 to-black/35 pointer-events-none"></div>
          <div class="absolute inset-0 bg-gradient-to-tr from-red-600/30 via-transparent to-rose-400/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

          <div class="panel-collapsed-view absolute inset-0 z-10 flex flex-col justify-between items-center p-6 pointer-events-none">
            <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-red-400 shadow-md">
              <span class="material-symbols-outlined text-[20px]">apartment</span>
            </div>
            <div class="flex-1 flex items-center justify-center py-6">
              <span class="vertical-title text-xs font-mono font-bold tracking-widest uppercase text-white/80 whitespace-nowrap">
                02 // Real Estate &amp; Luxury Assets
              </span>
            </div>
            <div class="w-2 h-2 rounded-full bg-red-500"></div>
          </div>

          <div class="panel-expanded-view relative z-20 flex flex-col justify-between h-full p-6 sm:p-8">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-red-600 text-white border border-white/20 flex items-center justify-center shadow-lg shadow-red-600/40">
                  <span class="material-symbols-outlined text-[22px]">apartment</span>
                </div>
                <div>
                  <span class="text-[10px] font-mono text-red-400 font-bold uppercase tracking-widest">02 // VECTOR SECTOR</span>
                  <div class="text-[11px] font-mono text-white/60 uppercase">Investor Ready</div>
                </div>
              </div>
              <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold">
                <span>Active Spec</span>
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
              </div>
            </div>

            <div class="space-y-4 pt-10">
              <div>
                <h3 class="text-xl sm:text-3xl font-black text-white tracking-tight leading-snug drop-shadow-sm">
                  Real Estate &amp; Luxury Assets
                </h3>
                <p class="text-xs sm:text-sm text-white/80 leading-relaxed font-normal pt-1 max-w-md">
                  High-ticket investor ingestion &amp; global ultra-luxury asset acquisition funnels.
                </p>
              </div>

              <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-500/10 border border-red-500/30 text-red-300 font-mono text-xs font-bold">
                  <span class="material-symbols-outlined text-[16px] text-red-400">trending_up</span>
                  <span>$85M+ Ingested Pipeline</span>
                </div>

                <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 px-4 py-2.5 rounded-xl border border-white/25 shadow-lg shadow-red-600/30 hover:shadow-red-500/50 hover:-translate-y-0.5 active:scale-95 transition-all duration-300 group/btn">
                  <span>Explore Case Study</span>
                  <span class="material-symbols-outlined text-[16px] group-hover/btn:translate-x-1 transition-transform">east</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Accordion Panel 03: Coaching & High-End Education -->
        <div class="accordion-panel group" data-panel-index="2">
          <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHlp2MQfTENdZ_XKVTU6MIywKnftJcYIAF9ZLi7gc4B1Df_h3QTIuJJqMq61EtkA9eJGFbvEhc1AvfisV_8vBsUZU1ffMH6z24WmAUQy_VFk6MkF41shuQt3IgTGDZGKODScxB5ppW-4LUGJcyNSh4TW9TGU3koYcawgkNc44lGVIMakoWU6vo6y4S0hHyx2VyY3xr-ejLGRuXakvpkeOpP1eB5sr_cDHudWnETEg3" alt="Keynote Auditorium" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 pointer-events-none" loading="lazy" decoding="async">
          <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/60 to-black/35 pointer-events-none"></div>
          <div class="absolute inset-0 bg-gradient-to-tr from-red-600/30 via-transparent to-rose-400/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

          <div class="panel-collapsed-view absolute inset-0 z-10 flex flex-col justify-between items-center p-6 pointer-events-none">
            <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-red-400 shadow-md">
              <span class="material-symbols-outlined text-[20px]">school</span>
            </div>
            <div class="flex-1 flex items-center justify-center py-6">
              <span class="vertical-title text-xs font-mono font-bold tracking-widest uppercase text-white/80 whitespace-nowrap">
                03 // Education &amp; Masterminds
              </span>
            </div>
            <div class="w-2 h-2 rounded-full bg-red-500"></div>
          </div>

          <div class="panel-expanded-view relative z-20 flex flex-col justify-between h-full p-6 sm:p-8">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-red-600 text-white border border-white/20 flex items-center justify-center shadow-lg shadow-red-600/40">
                  <span class="material-symbols-outlined text-[22px]">school</span>
                </div>
                <div>
                  <span class="text-[10px] font-mono text-red-400 font-bold uppercase tracking-widest">03 // VECTOR SECTOR</span>
                  <div class="text-[11px] font-mono text-white/60 uppercase">Prestige Funnels</div>
                </div>
              </div>
              <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold">
                <span>Active Spec</span>
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
              </div>
            </div>

            <div class="space-y-4 pt-10">
              <div>
                <h3 class="text-xl sm:text-3xl font-black text-white tracking-tight leading-snug drop-shadow-sm">
                  Coaching &amp; High-End Education
                </h3>
                <p class="text-xs sm:text-sm text-white/80 leading-relaxed font-normal pt-1 max-w-md">
                  High-ticket advisory funnels, masterclass syndication, and high-trust conversion pipelines.
                </p>
              </div>

              <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-500/10 border border-red-500/30 text-red-300 font-mono text-xs font-bold">
                  <span class="material-symbols-outlined text-[16px] text-red-400">trending_up</span>
                  <span>4.8x High-Ticket ROAS</span>
                </div>

                <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 px-4 py-2.5 rounded-xl border border-white/25 shadow-lg shadow-red-600/30 hover:shadow-red-500/50 hover:-translate-y-0.5 active:scale-95 transition-all duration-300 group/btn">
                  <span>Explore Case Study</span>
                  <span class="material-symbols-outlined text-[16px] group-hover/btn:translate-x-1 transition-transform">east</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Accordion Panel 04: Clinical Healthcare & MedTech -->
        <div class="accordion-panel group" data-panel-index="3">
          <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIdt5-Snn5u4RoCA3iOpIjBGsWamTWFHupDpJoLVuRW4VJTsYwqKnR9jGCk4gCy6zVo6_SnIW7-NRUODbqKvHSi2TEuXGWHe8hDroZ_THiu_uBBpqK5UWAuljMa_KOFP4dLDH15o16FlR_eEGn0e8Xgqq0MY0KiFVKezf0rcQUQnUdgjHxdanmGZYQNCfALsUALLIL_4LzalVkGSJ4sMTpuPmrrtU1StxqXqXror3z" alt="Wellness Clinic" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 pointer-events-none" loading="lazy" decoding="async">
          <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/60 to-black/35 pointer-events-none"></div>
          <div class="absolute inset-0 bg-gradient-to-tr from-red-600/30 via-transparent to-rose-400/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

          <div class="panel-collapsed-view absolute inset-0 z-10 flex flex-col justify-between items-center p-6 pointer-events-none">
            <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-red-400 shadow-md">
              <span class="material-symbols-outlined text-[20px]">medical_services</span>
            </div>
            <div class="flex-1 flex items-center justify-center py-6">
              <span class="vertical-title text-xs font-mono font-bold tracking-widest uppercase text-white/80 whitespace-nowrap">
                04 // Clinical Healthcare
              </span>
            </div>
            <div class="w-2 h-2 rounded-full bg-red-500"></div>
          </div>

          <div class="panel-expanded-view relative z-20 flex flex-col justify-between h-full p-6 sm:p-8">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-red-600 text-white border border-white/20 flex items-center justify-center shadow-lg shadow-red-600/40">
                  <span class="material-symbols-outlined text-[22px]">medical_services</span>
                </div>
                <div>
                  <span class="text-[10px] font-mono text-red-400 font-bold uppercase tracking-widest">04 // VECTOR SECTOR</span>
                  <div class="text-[11px] font-mono text-white/60 uppercase">Trust Engineered</div>
                </div>
              </div>
              <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold">
                <span>Active Spec</span>
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
              </div>
            </div>

            <div class="space-y-4 pt-10">
              <div>
                <h3 class="text-xl sm:text-3xl font-black text-white tracking-tight leading-snug drop-shadow-sm">
                  Clinical Healthcare &amp; MedTech
                </h3>
                <p class="text-xs sm:text-sm text-white/80 leading-relaxed font-normal pt-1 max-w-md">
                  Predictable private-patient booking pipelines and medical authority positioning.
                </p>
              </div>

              <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-500/10 border border-red-500/30 text-red-300 font-mono text-xs font-bold">
                  <span class="material-symbols-outlined text-[16px] text-red-400">trending_up</span>
                  <span>-38% Acquisition CAC</span>
                </div>

                <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 px-4 py-2.5 rounded-xl border border-white/25 shadow-lg shadow-red-600/30 hover:shadow-red-500/50 hover:-translate-y-0.5 active:scale-95 transition-all duration-300 group/btn">
                  <span>Explore Case Study</span>
                  <span class="material-symbols-outlined text-[16px] group-hover/btn:translate-x-1 transition-transform">east</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Accordion Panel 05: High-Velocity Tech Startups -->
        <div class="accordion-panel group" data-panel-index="4">
          <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAh93TYX5mT5QUolxjtWYry6GqjRPh_vJFcc4J_sG2077xYrPumKtiv3lc4YvgBRjHBDkXif_RwE6dtclGNXb5rpJoFLn3_eFpeKdwFc7WrczhbaeZwM90Cs-XIn2eDEwNeJ94B-fJeLuri0mTOEZslG0friZ_gjn7qxjxnFlSQ7UvbKDM2n-8Mf0-G-8zOW_QNGQYkx5JpxDLn7zZXCSqobjpaivjg5JlonIb6l1Ky" alt="Startup Command Room" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 pointer-events-none" loading="lazy" decoding="async">
          <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/60 to-black/35 pointer-events-none"></div>
          <div class="absolute inset-0 bg-gradient-to-tr from-red-600/30 via-transparent to-rose-400/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

          <div class="panel-collapsed-view absolute inset-0 z-10 flex flex-col justify-between items-center p-6 pointer-events-none">
            <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-red-400 shadow-md">
              <span class="material-symbols-outlined text-[20px]">speed</span>
            </div>
            <div class="flex-1 flex items-center justify-center py-6">
              <span class="vertical-title text-xs font-mono font-bold tracking-widest uppercase text-white/80 whitespace-nowrap">
                05 // Tech Startups &amp; Scaleups
              </span>
            </div>
            <div class="w-2 h-2 rounded-full bg-red-500"></div>
          </div>

          <div class="panel-expanded-view relative z-20 flex flex-col justify-between h-full p-6 sm:p-8">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-red-600 text-white border border-white/20 flex items-center justify-center shadow-lg shadow-red-600/40">
                  <span class="material-symbols-outlined text-[22px]">speed</span>
                </div>
                <div>
                  <span class="text-[10px] font-mono text-red-400 font-bold uppercase tracking-widest">05 // VECTOR SECTOR</span>
                  <div class="text-[11px] font-mono text-white/60 uppercase">Hypergrowth Velocity</div>
                </div>
              </div>
              <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold">
                <span>Active Spec</span>
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
              </div>
            </div>

            <div class="space-y-4 pt-10">
              <div>
                <h3 class="text-xl sm:text-3xl font-black text-white tracking-tight leading-snug drop-shadow-sm">
                  Tech Startups &amp; Scaleups
                </h3>
                <p class="text-xs sm:text-sm text-white/80 leading-relaxed font-normal pt-1 max-w-md">
                  Aggressive product-led and sales-assisted GTM acceleration engines for venture innovators.
                </p>
              </div>

              <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-500/10 border border-red-500/30 text-red-300 font-mono text-xs font-bold">
                  <span class="material-symbols-outlined text-[16px] text-red-400">trending_up</span>
                  <span>3.6x ARR Velocity</span>
                </div>

                <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 px-4 py-2.5 rounded-xl border border-white/25 shadow-lg shadow-red-600/30 hover:shadow-red-500/50 hover:-translate-y-0.5 active:scale-95 transition-all duration-300 group/btn">
                  <span>Explore Case Study</span>
                  <span class="material-symbols-outlined text-[16px] group-hover/btn:translate-x-1 transition-transform">east</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Accordion Panel 06: Luxury Hospitality -->
        <div class="accordion-panel group" data-panel-index="5">
          <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAdpA8XVBdbonC0ATXs-eySdk71oUCKa0T0YgFiStM58g4mPAMf7-ZiZ0C10yk7Nd0Lz_cdLO6tJf0p-rtLiUNhwFkbq3EQI1v-Eq6m7zte-BT4OroPFJ3ZBjNeTjqw7WgnS5tBtDfSFT5jtqtRLDlCtMlJ8FHdUBjbsFwg0DPomBWz2dieGPO6gopTdySapF5ENSSW5WcQY3DhxNqmOOpe8Jrptd91b9LPce1rqTEb" alt="Luxury Lounge" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 pointer-events-none" loading="lazy" decoding="async">
          <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/60 to-black/35 pointer-events-none"></div>
          <div class="absolute inset-0 bg-gradient-to-tr from-red-600/30 via-transparent to-rose-400/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

          <div class="panel-collapsed-view absolute inset-0 z-10 flex flex-col justify-between items-center p-6 pointer-events-none">
            <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-red-400 shadow-md">
              <span class="material-symbols-outlined text-[20px]">hotel</span>
            </div>
            <div class="flex-1 flex items-center justify-center py-6">
              <span class="vertical-title text-xs font-mono font-bold tracking-widest uppercase text-white/80 whitespace-nowrap">
                06 // Luxury Hospitality
              </span>
            </div>
            <div class="w-2 h-2 rounded-full bg-red-500"></div>
          </div>

          <div class="panel-expanded-view relative z-20 flex flex-col justify-between h-full p-6 sm:p-8">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-red-600 text-white border border-white/20 flex items-center justify-center shadow-lg shadow-red-600/40">
                  <span class="material-symbols-outlined text-[22px]">hotel</span>
                </div>
                <div>
                  <span class="text-[10px] font-mono text-red-400 font-bold uppercase tracking-widest">06 // VECTOR SECTOR</span>
                  <div class="text-[11px] font-mono text-white/60 uppercase">Prestige Retention</div>
                </div>
              </div>
              <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold">
                <span>Active Spec</span>
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
              </div>
            </div>

            <div class="space-y-4 pt-10">
              <div>
                <h3 class="text-xl sm:text-3xl font-black text-white tracking-tight leading-snug drop-shadow-sm">
                  Hospitality &amp; Boutique Lifestyle
                </h3>
                <p class="text-xs sm:text-sm text-white/80 leading-relaxed font-normal pt-1 max-w-md">
                  Aesthetic desirability modeling, premium brand equity, and direct reservation dominance.
                </p>
              </div>

              <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-500/10 border border-red-500/30 text-red-300 font-mono text-xs font-bold">
                  <span class="material-symbols-outlined text-[16px] text-red-400">trending_up</span>
                  <span>9.2x Desirability Index</span>
                </div>

                <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 px-4 py-2.5 rounded-xl border border-white/25 shadow-lg shadow-red-600/30 hover:shadow-red-500/50 hover:-translate-y-0.5 active:scale-95 transition-all duration-300 group/btn">
                  <span>Explore Case Study</span>
                  <span class="material-symbols-outlined text-[16px] group-hover/btn:translate-x-1 transition-transform">east</span>
                </a>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Hint Status Bar -->
      <div class="text-center pt-2">
        <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-white/5 border border-white/10 text-white/60 text-xs font-mono backdrop-blur-sm">
          <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
          <span>INTERACTIVE SECTOR EXPANSION</span>
          <span class="text-white/20">|</span>
          <span class="text-red-400 font-bold">HOVER OR CLICK TO EXPAND</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 6. CORE PHILOSOPHY & THE ADMANTRA FORMULA                                 -->
  <!-- ========================================================================= -->
  <section class="relative w-full overflow-hidden bg-[#07070a] py-14 sm:py-24 lg:py-28 border-y border-white/10 text-white shadow-xs" id="philosophy">
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
        
        <!-- Left Column: Core Philosophy -->
        <div class="lg:col-span-5 flex flex-col justify-between space-y-6 sm:space-y-8">
          <div class="space-y-4 sm:space-y-6">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-950/70 border border-red-500/30 shadow-xs">
              <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
              <span class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-red-400 font-mono">Core Philosophy</span>
            </div>

            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-tight">
              <span class="block text-white/90 font-extrabold pb-1 sm:pb-2">“We don't believe in <span class="text-slate-400 font-semibold">marketing for the sake of marketing.</span></span>
              <span class="block pt-1">We believe in <span class="shimmer-text bg-gradient-to-r from-red-500 via-rose-300 to-white bg-clip-text text-transparent font-black inline-block">marketing with direction.”</span></span>
            </h2>

            <p class="text-xs sm:text-base text-slate-300 leading-relaxed font-normal">
              Most agencies chase ephemeral vanity metrics and transient algorithms. Admantra re-engineers acquisition pipelines through rigorous unit economics, authoritative category dominance, and generative intelligence.
            </p>
          </div>

          <!-- Execution Metric Readout Card -->
          <div class="bg-[#111219] border border-white/10 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-sm hover:border-red-500/40 hover:shadow-md transition-all duration-300 flex items-center justify-between gap-3 group">
            <div class="space-y-0.5 sm:space-y-1">
              <div class="flex items-center gap-1.5 sm:gap-2">
                <span class="material-symbols-outlined text-red-500 text-[18px] sm:text-[20px] group-hover:scale-110 transition-transform duration-300">verified</span>
                <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-red-400 font-mono">Execution Metric</span>
              </div>
              <span class="text-xs sm:text-sm font-bold text-white block group-hover:text-red-400 transition-colors">Outcome-Tied Attribution</span>
            </div>
            <div class="text-right shrink-0">
              <span class="text-2xl sm:text-3xl lg:text-4xl font-black text-red-500 tracking-tight">100%</span>
              <span class="block text-[8px] sm:text-[10px] uppercase font-bold text-slate-400 tracking-wider font-mono">Guaranteed Audit</span>
            </div>
          </div>
        </div>

        <!-- Right Column: System Architecture & The Admantra Formula Equation -->
        <div class="lg:col-span-7">
          <div class="bg-[#111219] border border-white/10 rounded-2xl sm:rounded-3xl p-4 sm:p-8 lg:p-9 shadow-lg space-y-4 sm:space-y-6 relative hover:border-red-500/30 transition-all duration-300">
            
            <!-- Top Header & Live Formula Status -->
            <div class="flex items-center justify-between flex-wrap gap-2 pb-4 sm:pb-5 border-b border-white/10">
              <div>
                <div class="inline-flex items-center gap-1.5 text-[10px] sm:text-xs font-bold uppercase tracking-wider text-red-400 pb-0.5 font-mono">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                  <span class="text-emerald-400 font-bold">ACTIVE</span>
                  <span class="text-white/20">|</span>
                  <span>SYSTEM ARCHITECTURE</span>
                </div>
                <h3 class="text-lg sm:text-2xl font-black text-white tracking-tight leading-snug mt-0.5">The Admantra Formula</h3>
                <p class="text-[11px] sm:text-sm text-slate-400 leading-relaxed">The proprietary equation behind compounded market dominance.</p>
              </div>
              <span class="px-2.5 py-1 rounded-full bg-red-950/70 text-red-400 border border-red-500/30 text-[9px] sm:text-xs font-bold uppercase tracking-wider font-mono shadow-xs">
                PROPRIETARY FLOW
              </span>
            </div>

            <!-- Mathematical Equation: 3 Inputs -->
            <div class="relative pt-1">
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3.5 relative z-10">
                
                <!-- Input Step 01: Creative Thinking -->
                <div class="bg-[#161722] hover:bg-[#1a1b28] border border-white/10 hover:border-red-500/60 rounded-xl sm:rounded-2xl p-3.5 sm:p-5 flex items-center sm:flex-col sm:items-start justify-between gap-3 group cursor-pointer transition-all active:scale-98">
                  <div class="flex items-center gap-3 sm:w-full sm:justify-between pb-0 sm:pb-2">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center border border-red-500/30 shrink-0 group-hover:bg-red-600 group-hover:text-white transition-all">
                      <span class="material-symbols-outlined text-[18px] sm:text-[20px]">psychology</span>
                    </div>
                    <span class="text-[9px] sm:text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-white/10 text-red-400 font-mono shrink-0">
                      01
                    </span>
                  </div>
                  <div class="flex-1 sm:flex-none">
                    <div class="text-xs sm:text-sm font-bold text-white group-hover:text-red-400 transition-colors leading-tight">Creative Thinking</div>
                    <p class="text-[10px] sm:text-xs text-slate-400 mt-0.5 sm:mt-1 leading-tight sm:leading-relaxed">Disruptive narrative hooks &amp; retention</p>
                  </div>
                </div>

                <!-- Input Step 02: Marketing Intel -->
                <div class="bg-[#161722] hover:bg-[#1a1b28] border border-white/10 hover:border-red-500/60 rounded-xl sm:rounded-2xl p-3.5 sm:p-5 flex items-center sm:flex-col sm:items-start justify-between gap-3 group cursor-pointer transition-all active:scale-98">
                  <div class="flex items-center gap-3 sm:w-full sm:justify-between pb-0 sm:pb-2">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center border border-red-500/30 shrink-0 group-hover:bg-red-600 group-hover:text-white transition-all">
                      <span class="material-symbols-outlined text-[18px] sm:text-[20px]">analytics</span>
                    </div>
                    <span class="text-[9px] sm:text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-white/10 text-red-400 font-mono shrink-0">
                      02
                    </span>
                  </div>
                  <div class="flex-1 sm:flex-none">
                    <div class="text-xs sm:text-sm font-bold text-white group-hover:text-red-400 transition-colors leading-tight">Marketing Intel</div>
                    <p class="text-[10px] sm:text-xs text-slate-400 mt-0.5 sm:mt-1 leading-tight sm:leading-relaxed">CAC &amp; LTV calibration, precision modeling</p>
                  </div>
                </div>

                <!-- Input Step 03: Emerging Tech -->
                <div class="bg-[#161722] hover:bg-[#1a1b28] border border-white/10 hover:border-red-500/60 rounded-xl sm:rounded-2xl p-3.5 sm:p-5 flex items-center sm:flex-col sm:items-start justify-between gap-3 group cursor-pointer transition-all active:scale-98">
                  <div class="flex items-center gap-3 sm:w-full sm:justify-between pb-0 sm:pb-2">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center border border-red-500/30 shrink-0 group-hover:bg-red-600 group-hover:text-white transition-all">
                      <span class="material-symbols-outlined text-[18px] sm:text-[20px]">smart_toy</span>
                    </div>
                    <span class="text-[9px] sm:text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-white/10 text-red-400 font-mono shrink-0">
                      03
                    </span>
                  </div>
                  <div class="flex-1 sm:flex-none">
                    <div class="text-xs sm:text-sm font-bold text-white group-hover:text-red-400 transition-colors leading-tight">Emerging Tech</div>
                    <p class="text-[10px] sm:text-xs text-slate-400 mt-0.5 sm:mt-1 leading-tight sm:leading-relaxed">AI search, LLM ingestion &amp; GEO dominance</p>
                  </div>
                </div>

              </div>
            </div>

            <!-- Minimal Equation Connector -->
            <div class="relative py-0.5 sm:py-1 flex items-center justify-center">
              <div class="relative z-10 flex items-center gap-2">
                <div class="h-px w-14 sm:w-28 bg-gradient-to-r from-transparent to-red-500/50"></div>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#161722] border border-red-500/50 flex items-center justify-center text-red-400 font-mono font-black text-xs sm:text-sm shadow-xs">
                  =
                </div>
                <div class="h-px w-14 sm:w-28 bg-gradient-to-l from-transparent to-red-500/50"></div>
              </div>
            </div>

            <!-- Outcome Result: Category Leadership -->
            <div class="w-full bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white rounded-xl sm:rounded-2xl p-4 sm:p-7 shadow-lg border border-red-400/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 relative overflow-hidden group">
              <div class="flex items-center gap-3 sm:gap-4 relative z-10">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/15 backdrop-blur-md flex items-center justify-center text-white border border-white/25 shadow-md shrink-0">
                  <span class="material-symbols-outlined text-[20px] sm:text-[26px]">workspace_premium</span>
                </div>
                <div>
                  <div class="flex items-center gap-2 pb-0.5">
                    <span class="text-base sm:text-lg font-black text-white tracking-tight leading-snug">Category Leadership</span>
                    <span class="text-[9px] sm:text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-white text-red-600 font-mono">Result</span>
                  </div>
                  <p class="text-[11px] sm:text-sm text-white/90 font-medium mt-0.5 leading-snug sm:leading-relaxed">Compounded authority &amp; market capture</p>
                </div>
              </div>

              <a class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-100 text-red-600 px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl font-bold text-xs shadow-md active:scale-95 transition-all group/btn shrink-0 relative z-10" href="<?php echo esc_url( home_url( '/services' ) ); ?>">
                <span class="tracking-wide">Explore Expertise</span>
                <span class="material-symbols-outlined text-[15px] sm:text-[16px] group-hover/btn:translate-x-1 transition-transform duration-300">east</span>
              </a>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 7. 5-STEP GROWTH ENGINE PROTOCOL (PHOTO 5 - RETHEMED RED/BLACK)            -->
  <!-- ========================================================================= -->
  <section class="w-full relative overflow-hidden py-24 lg:py-28 bg-[#0a0a0f] text-white border-y border-red-500/20" id="protocol">
    <!-- Ambient Red Nebulae -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
      <div class="absolute -top-32 left-1/4 w-[550px] h-[550px] bg-gradient-to-br from-red-600/15 via-rose-500/10 to-transparent rounded-full blur-[140px] animate-pulse"></div>
      <div class="absolute -bottom-32 right-1/4 w-[550px] h-[550px] bg-gradient-to-tr from-rose-600/15 via-red-700/10 to-transparent rounded-full blur-[140px] animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 space-y-14">
      
      <!-- Section Header -->
      <div class="text-center max-w-2xl mx-auto space-y-4">
        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-red-950/70 border border-red-500/30 text-red-300 text-xs font-mono font-bold uppercase tracking-widest shadow-[0_0_20px_rgba(239,68,68,0.25)]">
          <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
          <span>THE PROTOCOL // SEQUENTIAL ENGINE</span>
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-tight">
          Our 5–Step <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 via-rose-300 to-white drop-shadow-[0_0_30px_rgba(239,68,68,0.5)]">Growth Engine</span>
        </h2>
        <p class="text-sm sm:text-base text-slate-300 leading-relaxed font-normal max-w-xl mx-auto">
          A structured, iterative methodology that eliminates guesswork and scales predictable demand.
        </p>
      </div>

      <!-- Moving Pipeline Track -->
      <div class="relative pt-6 pb-2" id="protocol-engine">
        
        <!-- MOBILE VIEW (<768px): Sleek Connected Step Process Timeline (No Stacked Detached Floating Boxes) -->
        <div class="md:hidden relative space-y-3.5 pl-3">
          
          <!-- Continuous Left Connector Laser Line -->
          <div class="absolute left-6 top-4 bottom-4 w-[2px] bg-gradient-to-b from-red-500 via-rose-500/50 to-transparent pointer-events-none"></div>

          <!-- Step 1 -->
          <div class="flex items-start gap-3.5 relative z-10 group cursor-pointer" onclick="setActiveStep(1)">
            <div class="w-8 h-8 rounded-xl bg-red-600 text-white font-mono font-black text-xs flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(239,68,68,0.6)] border border-red-400 mt-0.5">
              01
            </div>
            <div class="flex-1 p-3.5 rounded-xl bg-[#111219]/90 border border-red-500/40 backdrop-blur-md shadow-md">
              <div class="flex items-center justify-between">
                <span class="text-[9px] font-mono font-bold text-red-400 uppercase tracking-wider">STAGE 01</span>
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
              </div>
              <h3 class="text-sm font-extrabold text-white tracking-tight mt-0.5">Discover</h3>
              <p class="text-xs text-slate-300 font-normal mt-0.5">Audit &amp; Positioning &bull; <span class="text-red-400 font-mono text-[10px]">Unit Economics Matrix</span></p>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="flex items-start gap-3.5 relative z-10 group cursor-pointer" onclick="setActiveStep(2)">
            <div class="w-8 h-8 rounded-xl bg-[#161722] text-slate-300 font-mono font-black text-xs flex items-center justify-center shrink-0 border border-white/20 mt-0.5 group-hover:border-red-500">
              02
            </div>
            <div class="flex-1 p-3.5 rounded-xl bg-[#111219]/90 border border-white/10 hover:border-red-500/40 backdrop-blur-md shadow-sm transition-all">
              <div class="flex items-center justify-between">
                <span class="text-[9px] font-mono font-bold text-slate-400 uppercase tracking-wider">STAGE 02</span>
              </div>
              <h3 class="text-sm font-extrabold text-white tracking-tight mt-0.5">Strategize</h3>
              <p class="text-xs text-slate-300 font-normal mt-0.5">CAC/LTV Blueprint &bull; <span class="text-red-400 font-mono text-[10px]">Precision Funnel</span></p>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="flex items-start gap-3.5 relative z-10 group cursor-pointer" onclick="setActiveStep(3)">
            <div class="w-8 h-8 rounded-xl bg-[#161722] text-slate-300 font-mono font-black text-xs flex items-center justify-center shrink-0 border border-white/20 mt-0.5 group-hover:border-red-500">
              03
            </div>
            <div class="flex-1 p-3.5 rounded-xl bg-[#111219]/90 border border-white/10 hover:border-red-500/40 backdrop-blur-md shadow-sm transition-all">
              <div class="flex items-center justify-between">
                <span class="text-[9px] font-mono font-bold text-slate-400 uppercase tracking-wider">STAGE 03</span>
              </div>
              <h3 class="text-sm font-extrabold text-white tracking-tight mt-0.5">Create</h3>
              <p class="text-xs text-slate-300 font-normal mt-0.5">High-Hook Creative Assets &bull; <span class="text-red-400 font-mono text-[10px]">Math Synthesis</span></p>
            </div>
          </div>

          <!-- Step 4 -->
          <div class="flex items-start gap-3.5 relative z-10 group cursor-pointer" onclick="setActiveStep(4)">
            <div class="w-8 h-8 rounded-xl bg-[#161722] text-slate-300 font-mono font-black text-xs flex items-center justify-center shrink-0 border border-white/20 mt-0.5 group-hover:border-red-500">
              04
            </div>
            <div class="flex-1 p-3.5 rounded-xl bg-[#111219]/90 border border-white/10 hover:border-red-500/40 backdrop-blur-md shadow-sm transition-all">
              <div class="flex items-center justify-between">
                <span class="text-[9px] font-mono font-bold text-slate-400 uppercase tracking-wider">STAGE 04</span>
              </div>
              <h3 class="text-sm font-extrabold text-white tracking-tight mt-0.5">Execute</h3>
              <p class="text-xs text-slate-300 font-normal mt-0.5">Omnichannel Scaling &bull; <span class="text-red-400 font-mono text-[10px]">Media Placement</span></p>
            </div>
          </div>

          <!-- Step 5 -->
          <div class="flex items-start gap-3.5 relative z-10 group cursor-pointer" onclick="setActiveStep(5)">
            <div class="w-8 h-8 rounded-xl bg-[#161722] text-slate-300 font-mono font-black text-xs flex items-center justify-center shrink-0 border border-white/20 mt-0.5 group-hover:border-red-500">
              05
            </div>
            <div class="flex-1 p-3.5 rounded-xl bg-[#111219]/90 border border-white/10 hover:border-red-500/40 backdrop-blur-md shadow-sm transition-all">
              <div class="flex items-center justify-between">
                <span class="text-[9px] font-mono font-bold text-slate-400 uppercase tracking-wider">STAGE 05</span>
              </div>
              <h3 class="text-sm font-extrabold text-white tracking-tight mt-0.5">Optimize</h3>
              <p class="text-xs text-slate-300 font-normal mt-0.5">Attribution Tuning &bull; <span class="text-red-400 font-mono text-[10px]">Compounded Equity</span></p>
            </div>
          </div>

        </div>

        <!-- DESKTOP VIEW (≥768px): Animated Connecting Rail with Moving Comet Beam -->
        <div class="hidden md:block absolute top-[52px] left-[7%] right-[7%] h-1.5 bg-[#181822] rounded-full overflow-hidden z-0 border border-white/10">
          <div id="protocol-progress-bar" class="absolute top-0 left-0 h-full bg-gradient-to-r from-red-500 via-rose-500 to-white transition-all duration-700 ease-out" style="width: 20%;"></div>
          <div class="laser-comet-stream"></div>
        </div>

        <!-- DESKTOP VIEW (≥768px): 5 Interactive Step Columns -->
        <div class="hidden md:grid md:grid-cols-5 gap-3.5 sm:gap-5 relative z-10">
          
          <!-- Step 1: Discover -->
          <div class="flex flex-col items-center text-center space-y-5 cursor-pointer protocol-step-col" data-step="1">
            <div class="step-node-bubble active-node relative w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-rose-700 text-white flex items-center justify-center shadow-[0_0_30px_rgba(239,68,68,0.7)] border border-red-400 group-hover:scale-110">
              <span class="text-lg font-black tracking-tight relative z-10 font-mono">01</span>
              <div class="node-status-badge absolute -top-3 px-2 py-0.5 rounded-full bg-red-500 text-white text-[9px] font-black tracking-wider uppercase z-10 shadow-[0_0_10px_#ef4444]">
                ACTIVE
              </div>
            </div>
            
            <div class="protocol-step-card active-step w-full bg-[#111219]/90 backdrop-blur-xl p-5 pb-6 rounded-2xl border border-white/15 shadow-xl flex flex-col justify-between min-h-[140px]">
              <div class="space-y-1.5">
                <div class="flex items-center justify-center gap-1.5 text-red-400 text-[11px] font-mono font-bold uppercase pb-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
                  <span>Stage 01</span>
                </div>
                <h3 class="text-base font-bold text-white tracking-tight leading-snug">Discover</h3>
                <p class="text-xs text-slate-300 leading-relaxed font-normal">Audit &amp; Positioning</p>
              </div>
              <div class="pt-2 text-[10px] font-mono text-red-400/90 border-t border-white/10 mt-2">
                Unit Economics Matrix
              </div>
            </div>
          </div>

          <!-- Step 2: Strategize -->
          <div class="flex flex-col items-center text-center space-y-5 cursor-pointer protocol-step-col" data-step="2">
            <div class="step-node-bubble relative w-16 h-16 rounded-2xl bg-[#13141f] text-slate-300 border border-white/20 flex items-center justify-center shadow-md">
              <span class="text-lg font-black tracking-tight relative z-10 font-mono">02</span>
              <div class="node-status-badge hidden absolute -top-3 px-2 py-0.5 rounded-full bg-red-500 text-white text-[9px] font-black tracking-wider uppercase z-10 shadow-[0_0_10px_#ef4444]">
                ACTIVE
              </div>
            </div>
            
            <div class="protocol-step-card w-full bg-[#111219]/90 backdrop-blur-xl p-5 pb-6 rounded-2xl border border-white/15 shadow-xl flex flex-col justify-between min-h-[140px]">
              <div class="space-y-1.5">
                <div class="flex items-center justify-center gap-1.5 text-white/50 text-[11px] font-mono font-semibold uppercase pb-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-white/20"></span>
                  <span>Stage 02</span>
                </div>
                <h3 class="text-base font-bold text-white tracking-tight leading-snug">Strategize</h3>
                <p class="text-xs text-slate-300 leading-relaxed font-normal">CAC/LTV Blueprint</p>
              </div>
              <div class="pt-2 text-[10px] font-mono text-red-400/90 border-t border-white/10 mt-2">
                Precision Acquisition Funnel
              </div>
            </div>
          </div>

          <!-- Step 3: Create -->
          <div class="flex flex-col items-center text-center space-y-5 cursor-pointer protocol-step-col" data-step="3">
            <div class="step-node-bubble relative w-16 h-16 rounded-2xl bg-[#13141f] text-slate-300 border border-white/20 flex items-center justify-center shadow-md">
              <span class="text-lg font-black tracking-tight relative z-10 font-mono">03</span>
              <div class="node-status-badge hidden absolute -top-3 px-2 py-0.5 rounded-full bg-red-500 text-white text-[9px] font-black tracking-wider uppercase z-10 shadow-[0_0_10px_#ef4444]">
                ACTIVE
              </div>
            </div>
            
            <div class="protocol-step-card w-full bg-[#111219]/90 backdrop-blur-xl p-5 pb-6 rounded-2xl border border-white/15 shadow-xl flex flex-col justify-between min-h-[140px]">
              <div class="space-y-1.5">
                <div class="flex items-center justify-center gap-1.5 text-white/50 text-[11px] font-mono font-semibold uppercase pb-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-white/20"></span>
                  <span>Stage 03</span>
                </div>
                <h3 class="text-base font-bold text-white tracking-tight leading-snug">Create</h3>
                <p class="text-xs text-slate-300 leading-relaxed font-normal">High-Hook Assets</p>
              </div>
              <div class="pt-2 text-[10px] font-mono text-red-400/90 border-t border-white/10 mt-2">
                Artistic Math Synthesis
              </div>
            </div>
          </div>

          <!-- Step 4: Execute -->
          <div class="flex flex-col items-center text-center space-y-5 cursor-pointer protocol-step-col" data-step="4">
            <div class="step-node-bubble relative w-16 h-16 rounded-2xl bg-[#13141f] text-slate-300 border border-white/20 flex items-center justify-center shadow-md">
              <span class="text-lg font-black tracking-tight relative z-10 font-mono">04</span>
              <div class="node-status-badge hidden absolute -top-3 px-2 py-0.5 rounded-full bg-red-500 text-white text-[9px] font-black tracking-wider uppercase z-10 shadow-[0_0_10px_#ef4444]">
                ACTIVE
              </div>
            </div>
            
            <div class="protocol-step-card w-full bg-[#111219]/90 backdrop-blur-xl p-5 pb-6 rounded-2xl border border-white/15 shadow-xl flex flex-col justify-between min-h-[140px]">
              <div class="space-y-1.5">
                <div class="flex items-center justify-center gap-1.5 text-white/50 text-[11px] font-mono font-semibold uppercase pb-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-white/20"></span>
                  <span>Stage 04</span>
                </div>
                <h3 class="text-base font-bold text-white tracking-tight leading-snug">Execute</h3>
                <p class="text-xs text-slate-300 leading-relaxed font-normal">Omnichannel Scale</p>
              </div>
              <div class="pt-2 text-[10px] font-mono text-red-400/90 border-t border-white/10 mt-2">
                Aggressive Media Placement
              </div>
            </div>
          </div>

          <!-- Step 5: Optimize -->
          <div class="flex flex-col items-center text-center space-y-5 cursor-pointer protocol-step-col" data-step="5">
            <div class="step-node-bubble relative w-16 h-16 rounded-2xl bg-[#13141f] text-slate-300 border border-white/20 flex items-center justify-center shadow-md">
              <span class="text-lg font-black tracking-tight relative z-10 font-mono">05</span>
              <div class="node-status-badge hidden absolute -top-3 px-2 py-0.5 rounded-full bg-red-500 text-white text-[9px] font-black tracking-wider uppercase z-10 shadow-[0_0_10px_#ef4444]">
                ACTIVE
              </div>
            </div>
            
            <div class="protocol-step-card w-full bg-[#111219]/90 backdrop-blur-xl p-5 pb-6 rounded-2xl border border-white/15 shadow-xl flex flex-col justify-between min-h-[140px]">
              <div class="space-y-1.5">
                <div class="flex items-center justify-center gap-1.5 text-white/50 text-[11px] font-mono font-semibold uppercase pb-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-white/20"></span>
                  <span>Stage 05</span>
                </div>
                <h3 class="text-base font-bold text-white tracking-tight leading-snug">Optimize</h3>
                <p class="text-xs text-slate-300 leading-relaxed font-normal">Attribution Tuning</p>
              </div>
              <div class="pt-2 text-[10px] font-mono text-red-400/90 border-t border-white/10 mt-2">
                Compounded Equity Growth
              </div>
            </div>
          </div>

        </div>

      </div>

      <!-- Live Telemetry Readout -->
      <div class="text-center pt-2">
        <div class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-[#111219] border border-red-500/30 text-white text-xs font-mono backdrop-blur-md shadow-[0_0_25px_rgba(239,68,68,0.2)]">
          <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
          <span class="text-red-400 font-bold" id="protocol-live-hud">PROTOCOL ENGINE ACTIVE // STAGE 01: AUDIT &amp; POSITIONING</span>
          <span class="text-white/20 hidden sm:inline">|</span>
          <span class="text-slate-400 hidden sm:inline">HOVER STAGES TO INSPECT</span>
        </div>
      </div>

    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 8. TRANSPARENT STRATEGY FORM & CONTACT SECTION                             -->
  <!-- ========================================================================= -->
  <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-12 sm:py-20 lg:py-24" id="contact">
    <div class="relative rounded-2xl sm:rounded-3xl bg-gradient-to-br from-[#0e0e14] via-[#141520] to-[#0a0a0e] text-white p-5 sm:p-10 lg:p-16 pb-8 sm:pb-16 shadow-2xl overflow-hidden border border-white/10 sm:border-white/15">
      <!-- Ambient Backing Image -->
      <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=80" loading="lazy" decoding="async" alt="Executive Leadership Background" class="w-full h-full object-cover object-right opacity-15 sm:opacity-20">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0e0e14] via-[#0e0e14]/90 to-transparent"></div>
      </div>
      <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-red-600/20 blur-[100px] pointer-events-none"></div>
      <div class="absolute -left-20 -top-20 w-80 h-80 rounded-full bg-rose-600/15 blur-[100px] pointer-events-none"></div>

      <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        <!-- Left: Briefing & Credentials -->
        <div class="lg:col-span-6 space-y-4 sm:space-y-6">
          <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/10 text-red-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider border border-white/15">
            <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
            <span>Direct Partner Ingestion</span>
          </div>
          <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black leading-tight tracking-tight text-white pb-0.5 sm:pb-1">
            Ready to Build Your Category-Defining Growth Engine?
          </h2>
          <p class="text-xs sm:text-base text-slate-300 leading-relaxed font-normal">
            Schedule a private 30-minute growth diagnostic session with our leadership team. We'll audit your positioning, review your digital architecture, and identify immediate high-leverage growth opportunities.
          </p>
          <div class="pt-1 sm:pt-2 grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-6 text-xs text-slate-300 font-mono">
            <div class="flex items-center gap-2 bg-white/[0.03] sm:bg-transparent p-2 sm:p-0 rounded-lg sm:rounded-none border border-white/5 sm:border-none">
              <span class="material-symbols-outlined text-[17px] text-red-400 shrink-0">verified_user</span>
              <span>Zero obligation or sales pressure</span>
            </div>
            <div class="flex items-center gap-2 bg-white/[0.03] sm:bg-transparent p-2 sm:p-0 rounded-lg sm:rounded-none border border-white/5 sm:border-none">
              <span class="material-symbols-outlined text-[17px] text-red-400 shrink-0">speed</span>
              <span>Partner response within 24 hours</span>
            </div>
          </div>
        </div>

        <!-- Right: Strategy Session Form Card -->
        <div class="lg:col-span-6">
          <div class="w-full border border-white/15 sm:border-white/20 rounded-2xl sm:rounded-3xl p-5 sm:p-8 space-y-5 transition-all duration-300 hover:border-red-500/50 bg-[#07070c]/85 sm:bg-black/40 backdrop-blur-md shadow-[0_8px_32px_rgba(0,0,0,0.5)]">
            <div class="space-y-1.5 pb-0.5">
              <div class="inline-flex items-center gap-2 px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full bg-white/[0.05] border border-white/20 text-red-300 text-[10px] sm:text-xs font-mono font-bold uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                <span>Fast-Track Growth</span>
              </div>
              <h3 class="text-lg sm:text-2xl font-bold text-white tracking-tight leading-snug">Schedule a Strategy Session</h3>
              <p class="text-xs sm:text-sm text-slate-400 sm:text-slate-300">Connect directly with our senior growth architects.</p>
            </div>
            <form class="space-y-3.5 sm:space-y-4" onsubmit="alert('Thank you! Our growth architects will contact you shortly.'); return false;">
              <!-- Full Name -->
              <div class="space-y-1">
                <label class="flex items-center gap-1.5 text-[11px] sm:text-xs font-bold uppercase tracking-wider text-red-300">
                  <span class="material-symbols-outlined text-[15px] text-red-400">person</span>
                  <span>Full Name</span>
                </label>
                <input class="w-full bg-[#12131d]/90 hover:bg-[#12131d] focus:bg-[#12131d] border border-white/20 hover:border-red-400/70 focus:border-red-400 rounded-xl px-3.5 py-3 text-sm text-white placeholder:text-white/40 outline-none focus:ring-2 focus:ring-red-400/40 transition-all" placeholder="e.g. Alexander Vance" required="" type="text">
              </div>

              <!-- Phone Number -->
              <div class="space-y-1">
                <label class="flex items-center gap-1.5 text-[11px] sm:text-xs font-bold uppercase tracking-wider text-red-300">
                  <span class="material-symbols-outlined text-[15px] text-red-400">call</span>
                  <span>Direct Phone Number</span>
                </label>
                <input class="w-full bg-[#12131d]/90 hover:bg-[#12131d] focus:bg-[#12131d] border border-white/20 hover:border-red-400/70 focus:border-red-400 rounded-xl px-3.5 py-3 text-sm text-white placeholder:text-white/40 outline-none focus:ring-2 focus:ring-red-400/40 transition-all" placeholder="+1 (555) 019-2834" type="tel" required>
              </div>

              <!-- Growth Objective -->
              <div class="space-y-1">
                <label class="flex items-center gap-1.5 text-[11px] sm:text-xs font-bold uppercase tracking-wider text-red-300">
                  <span class="material-symbols-outlined text-[15px] text-red-400">tune</span>
                  <span>Growth Objective</span>
                </label>
                <select class="w-full bg-[#12131d]/90 hover:bg-[#12131d] focus:bg-[#12131d] border border-white/20 hover:border-red-400/70 focus:border-red-400 rounded-xl px-3.5 py-3 text-sm text-white outline-none focus:ring-2 focus:ring-red-400/40 transition-all cursor-pointer">
                  <option class="bg-[#12131d] text-white/70" value="">Select Growth Objective</option>
                  <option class="bg-[#12131d] text-white" value="web">Website Development</option>
                  <option class="bg-[#12131d] text-white" value="video">Ad Video Shoot &amp; Commercials</option>
                  <option class="bg-[#12131d] text-white" value="photo">Product &amp; Editorial Photoshoot</option>
                  <option class="bg-[#12131d] text-white" value="branding">Personal Branding &amp; Authority</option>
                  <option class="bg-[#12131d] text-white" value="performance">Performance Marketing &amp; Demand</option>
                  <option class="bg-[#12131d] text-white" value="ai">AI Visibility &amp; ChatGPT Solutions</option>
                  <option class="bg-[#12131d] text-white" value="enterprise">Full Agency Enterprise Retainer</option>
                </select>
              </div>

              <button class="cta-glow w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white py-3.5 px-5 rounded-xl font-black text-sm hover:-translate-y-0.5 active:scale-95 transition-all border border-red-400/50 mt-1 shadow-[0_0_20px_rgba(239,68,68,0.4)] hover:shadow-[0_0_30px_rgba(239,68,68,0.7)] cursor-pointer" type="submit">
                <span class="font-extrabold tracking-wide">Request Diagnostic Call</span>
                <span class="material-symbols-outlined text-[18px] text-red-200">east</span>
              </button>
            </form>
            <p class="text-[10px] sm:text-[11px] text-slate-400 text-center flex items-center justify-center gap-1.5 pt-0.5 font-mono">
              <span class="material-symbols-outlined text-[13px] text-red-400">lock</span>
              <span>Zero obligation · NDA-backed · Direct partner response</span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- ========================================================================= -->
<!-- 9. AGENCY FOOTER                                                          -->
<!-- ========================================================================= -->
<footer class="w-full bg-[#050508] border-t border-white/10 text-slate-400">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 pt-16 pb-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
      <div class="lg:col-span-4 space-y-4">
        <div class="flex items-center gap-3">
          <img alt="Admantra Media Logo" class="h-8 w-auto object-contain" src="assets/logo-dark-mode.png" decoding="async">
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
          <li><a class="text-red-400 font-bold hover:underline" href="#">Home</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="about.html">About Us</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#services">Services</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#why-admantra">The Formula</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#portfolio">Portfolio</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#protocol">Protocol</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#contact">Contact</a></li>
        </ul>
      </div>

      <div class="lg:col-span-2 space-y-3">
        <p class="text-xs font-bold uppercase tracking-wider text-white">Capabilities</p>
        <ul class="space-y-2 text-xs">
          <li><a class="hover:text-red-400 transition-colors" href="#services">Website Development</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#services">Ad Video Production</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#services">Editorial Photoshoot</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#services">Personal Branding &amp; PR</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#services">Performance Marketing</a></li>
          <li><a class="hover:text-red-400 transition-colors" href="#services">AI Automation (GEO)</a></li>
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
      <p>© 2026 Admantra Media. All Rights Reserved.</p>
      <div class="flex items-center gap-5">
        <a class="hover:text-white transition-colors" href="#">Privacy Policy</a>
        <a class="hover:text-white transition-colors" href="#">Terms of Service</a>
        <a class="hover:text-white transition-colors" href="#">Security &amp; Compliance</a>
      </div>
    </div>
  </div>
</footer>

<!-- Interactive Scripts -->
<script>
  // Slide-out Drawer Toggle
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

  // Transparent-to-Solid Navbar on Scroll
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

  // Hero Interactive Particle Canvas with Cursor Interaction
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
      { num: '01', title: 'Website Development', tagline: 'High-speed web ecosystems engineered to convert', link: '#services' },
      { num: '02', title: 'Ad Commercials', tagline: 'High-impact cinematic video shoots for conversion', link: '#services' },
      { num: '03', title: 'Photoshoot', tagline: 'Editorial & product imagery built for authority', link: '#services' },
      { num: '04', title: 'Personal Branding', tagline: 'Executive positioning & thought leadership assets', link: '#services' },
      { num: '05', title: 'Performance Ads', tagline: 'Full-funnel paid acquisition delivering ROI', link: '#services' },
      { num: '06', title: 'AI Automation', tagline: 'Autonomous agents & custom intelligence workflows', link: '#services' }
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
