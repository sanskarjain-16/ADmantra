<?php
/**
 * Template Name: Portfolio Page
 *
 * The template for displaying the Portfolio & Case Studies page.
 *
 * @package Admantra
 */

get_header();
?>

<main class="w-full pt-16 sm:pt-20">

    <!-- ======================================================================= -->
    <!-- 1. PAGE HERO (INTERACTIVE MINIMAL ANIMATION)                            -->
    <!-- ======================================================================= -->
    <section id="portfolio-hero-section" class="relative w-full py-16 sm:py-28 lg:py-32 bg-[#07070a] border-b border-white/10 overflow-hidden select-none">
      <!-- Interactive Starfield & Laser Constellation Canvas -->
      <canvas id="hero-interactive-canvas" class="absolute inset-0 w-full h-full pointer-events-none z-0 opacity-70"></canvas>

      <!-- Mouse-Reactive Dynamic Ambient Glow -->
      <div id="hero-interactive-glow" class="absolute w-[340px] sm:w-[600px] h-[340px] sm:h-[600px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-red-600/15 blur-[100px] sm:blur-[140px] pointer-events-none transition-all duration-300 ease-out z-0"></div>

      <!-- Subtle Cyber Grid Overlay -->
      <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff04_1px,transparent_1px),linear-gradient(to_bottom,#ffffff04_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)] pointer-events-none z-0"></div>

      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10 text-center space-y-4 sm:space-y-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-red-500/10 border border-red-500/25">
          <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-red-500 animate-ping"></span>
          <span class="text-[10px] sm:text-xs font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-400">OUR WORK</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-7xl font-black text-white tracking-tight leading-[1.12] sm:leading-[1.1] max-w-4xl mx-auto">
          Real Projects. Strategic Execution. <span class="bg-gradient-to-r from-red-500 via-rose-400 to-white bg-clip-text text-transparent">Meaningful Work.</span>
        </h1>

        <p class="text-xs sm:text-lg lg:text-xl text-slate-300 max-w-2xl mx-auto font-normal leading-relaxed px-1">
          We work with businesses and professionals across different industries to solve their digital marketing and brand-building challenges.
        </p>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- 2. FILTER TABS & PROJECT SHOWCASE (BORDERLESS KINETIC MATRIX)          -->
    <!-- ======================================================================= -->
    <section class="relative w-full py-10 sm:py-20 lg:py-24 bg-[#050508] border-b border-white/10 overflow-hidden">
    <!-- Dynamic Interactive Ambient Starfield / Cyber Canvas -->
    <canvas id="portfolio-particle-canvas" class="absolute inset-0 w-full h-full pointer-events-none z-0 opacity-60"></canvas>
    
    <!-- Ambient Fluid Laser Mesh Glow -->
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[340px] sm:w-[750px] h-[300px] sm:h-[500px] bg-red-600/10 rounded-full blur-[100px] sm:blur-[160px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 space-y-8 sm:space-y-14 relative z-10">

        <!-- 2. Interactive Filter Tabs (Horizontal Swipeable Pill Strip on Mobile) -->
        <div class="flex items-center justify-start lg:justify-center overflow-x-auto pb-2 gap-2 sm:gap-3 custom-scrollbar no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
          <button type="button" onclick="filterProjects('all', this)" class="filter-btn active shrink-0 whitespace-nowrap px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-sm font-bold border border-white/15 bg-white/5 text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-300">
            All Work
          </button>
          <button type="button" onclick="filterProjects('personal-branding', this)" class="filter-btn shrink-0 whitespace-nowrap px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-sm font-bold border border-white/15 bg-white/5 text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-300">
            Personal Branding
          </button>
          <button type="button" onclick="filterProjects('performance-marketing', this)" class="filter-btn shrink-0 whitespace-nowrap px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-sm font-bold border border-white/15 bg-white/5 text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-300">
            Performance &amp; SEO
          </button>
          <button type="button" onclick="filterProjects('real-estate', this)" class="filter-btn shrink-0 whitespace-nowrap px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-sm font-bold border border-white/15 bg-white/5 text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-300">
            Real Estate &amp; Hospitality
          </button>
          <button type="button" onclick="filterProjects('education', this)" class="filter-btn shrink-0 whitespace-nowrap px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-sm font-bold border border-white/15 bg-white/5 text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-300">
            Education &amp; Content
          </button>
        </div>

        <!-- 3. Featured Case Studies Showcase (Clean Connected Mobile Rows - No Rigid Box Clutter) -->
        <div id="portfolio-grid" class="space-y-4 sm:space-y-6">

          <!-- CASE STUDY 01: SERVICE ON WHEEL -->
          <div class="project-card fade-in-element group relative py-5 sm:py-9 px-4 sm:px-10 border-b border-white/10 transition-all duration-400 hover:pl-6 sm:hover:pl-12 overflow-hidden bg-white/[0.015] hover:bg-white/[0.03] rounded-xl sm:rounded-none" data-category="performance-marketing">
            <div class="absolute left-0 bottom-0 top-0 w-1 sm:w-1.5 bg-gradient-to-b from-red-500 via-rose-500 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5 sm:gap-8">
              <!-- Left: Meta & Titles & Project Scope -->
              <div class="space-y-2.5 sm:space-y-4 max-w-3xl flex-1">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                  <span class="text-[10px] sm:text-xs font-mono font-bold text-red-500 tracking-wider">CASE STUDY 01 //</span>
                  <span class="text-[10px] sm:text-xs font-mono text-red-400/90 tracking-wide uppercase">Home Services · Marketing · SEO</span>
                </div>
                <h3 class="text-xl sm:text-4xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight">SERVICE ON WHEEL</h3>
                <p class="text-xs sm:text-base text-slate-300 leading-relaxed font-normal">
                  Worked on digital visibility, local SEO, creative campaigns and performance marketing for a household services platform.
                </p>

                <!-- Full Capabilities Delivered -->
                <div class="space-y-2 pt-2.5 sm:pt-3 border-t border-white/10">
                  <span class="text-[10px] sm:text-[11px] font-mono uppercase tracking-wider text-slate-400 font-bold block">Capabilities Delivered:</span>
                  <div class="flex flex-wrap gap-1.5 sm:gap-2">
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>SEO Strategy</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Local Search</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Social Campaigns</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Meta Advertising</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Brand Strategy</span>
                  </div>
                </div>
              </div>

              <!-- Right: Direct Project Action CTA -->
              <div class="shrink-0 flex items-center pt-1 sm:pt-2">
                <a href="index.html#contact" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3.5 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider shadow-lg hover:shadow-red-600/40 hover:-translate-y-0.5 active:scale-95 transition-all">
                  <span>Start Similar Project</span>
                  <span class="material-symbols-outlined text-[15px] sm:text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>

          <!-- CASE STUDY 02: DR. AMOL MOURYA -->
          <div class="project-card fade-in-element group relative py-5 sm:py-9 px-4 sm:px-10 border-b border-white/10 transition-all duration-400 hover:pl-6 sm:hover:pl-12 overflow-hidden bg-white/[0.015] hover:bg-white/[0.03] rounded-xl sm:rounded-none" data-category="personal-branding education real-estate">
            <div class="absolute left-0 bottom-0 top-0 w-1 sm:w-1.5 bg-gradient-to-b from-red-500 via-rose-500 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5 sm:gap-8">
              <div class="space-y-2.5 sm:space-y-4 max-w-3xl flex-1">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                  <span class="text-[10px] sm:text-xs font-mono font-bold text-red-500 tracking-wider">CASE STUDY 02 //</span>
                  <span class="text-[10px] sm:text-xs font-mono text-red-400/90 tracking-wide uppercase">Personal Branding · Real Estate Education</span>
                </div>
                <h3 class="text-xl sm:text-4xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight">DR. AMOL MOURYA</h3>
                <p class="text-xs sm:text-base text-slate-300 leading-relaxed font-normal">
                  Developed digital communication and content strategy for a real estate educator focused on property knowledge and investment education.
                </p>

                <div class="space-y-2 pt-2.5 sm:pt-3 border-t border-white/10">
                  <span class="text-[10px] sm:text-[11px] font-mono uppercase tracking-wider text-slate-400 font-bold block">Capabilities Delivered:</span>
                  <div class="flex flex-wrap gap-1.5 sm:gap-2">
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Brand Positioning</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>YouTube Strategy</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Instagram Growth</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Educational Content</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Video Scripts</span>
                  </div>
                </div>
              </div>

              <div class="shrink-0 flex items-center pt-1 sm:pt-2">
                <a href="index.html#contact" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3.5 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider shadow-lg hover:shadow-red-600/40 hover:-translate-y-0.5 active:scale-95 transition-all">
                  <span>Start Similar Project</span>
                  <span class="material-symbols-outlined text-[15px] sm:text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>

          <!-- CASE STUDY 03: TINY HUMANS WITH MOKSHI -->
          <div class="project-card fade-in-element group relative py-5 sm:py-9 px-4 sm:px-10 border-b border-white/10 transition-all duration-400 hover:pl-6 sm:hover:pl-12 overflow-hidden bg-white/[0.015] hover:bg-white/[0.03] rounded-xl sm:rounded-none" data-category="personal-branding education">
            <div class="absolute left-0 bottom-0 top-0 w-1 sm:w-1.5 bg-gradient-to-b from-red-500 via-rose-500 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5 sm:gap-8">
              <div class="space-y-2.5 sm:space-y-4 max-w-3xl flex-1">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                  <span class="text-[10px] sm:text-xs font-mono font-bold text-red-500 tracking-wider">CASE STUDY 03 //</span>
                  <span class="text-[10px] sm:text-xs font-mono text-red-400/90 tracking-wide uppercase">Personal Branding · Parenting · Narrative</span>
                </div>
                <h3 class="text-xl sm:text-4xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight">TINY HUMANS WITH MOKSHI</h3>
                <p class="text-xs sm:text-base text-slate-300 leading-relaxed font-normal">
                  Built a digital identity around parenting, childhood and family engagement.
                </p>

                <div class="space-y-2 pt-2.5 sm:pt-3 border-t border-white/10">
                  <span class="text-[10px] sm:text-[11px] font-mono uppercase tracking-wider text-slate-400 font-bold block">Capabilities Delivered:</span>
                  <div class="flex flex-wrap gap-1.5 sm:gap-2">
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Brand Strategy</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Instagram Positioning</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Reel Scripts</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Content Calendars</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Carousel Architecture</span>
                  </div>
                </div>
              </div>

              <div class="shrink-0 flex items-center pt-1 sm:pt-2">
                <a href="index.html#contact" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3.5 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider shadow-lg hover:shadow-red-600/40 hover:-translate-y-0.5 active:scale-95 transition-all">
                  <span>Start Similar Project</span>
                  <span class="material-symbols-outlined text-[15px] sm:text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>

          <!-- CASE STUDY 04: RAJGARH TIGER RESORT -->
          <div class="project-card fade-in-element group relative py-5 sm:py-9 px-4 sm:px-10 border-b border-white/10 transition-all duration-400 hover:pl-6 sm:hover:pl-12 overflow-hidden bg-white/[0.015] hover:bg-white/[0.03] rounded-xl sm:rounded-none" data-category="real-estate">
            <div class="absolute left-0 bottom-0 top-0 w-1 sm:w-1.5 bg-gradient-to-b from-red-500 via-rose-500 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5 sm:gap-8">
              <div class="space-y-2.5 sm:space-y-4 max-w-3xl flex-1">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                  <span class="text-[10px] sm:text-xs font-mono font-bold text-red-500 tracking-wider">CASE STUDY 04 //</span>
                  <span class="text-[10px] sm:text-xs font-mono text-red-400/90 tracking-wide uppercase">Real Estate · Hospitality · Launch</span>
                </div>
                <h3 class="text-xl sm:text-4xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight">RAJGARH TIGER RESORT</h3>
                <p class="text-xs sm:text-base text-slate-300 leading-relaxed font-normal">
                  Created promotional communication and digital marketing concepts for a resort and villa plot project.
                </p>

                <div class="space-y-2 pt-2.5 sm:pt-3 border-t border-white/10">
                  <span class="text-[10px] sm:text-[11px] font-mono uppercase tracking-wider text-slate-400 font-bold block">Capabilities Delivered:</span>
                  <div class="flex flex-wrap gap-1.5 sm:gap-2">
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Marketing Creatives</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Campaign Concepts</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Social Media</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Commercial Scripts</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Promotional Strategy</span>
                  </div>
                </div>
              </div>

              <div class="shrink-0 flex items-center pt-1 sm:pt-2">
                <a href="index.html#contact" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3.5 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider shadow-lg hover:shadow-red-600/40 hover:-translate-y-0.5 active:scale-95 transition-all">
                  <span>Start Similar Project</span>
                  <span class="material-symbols-outlined text-[15px] sm:text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>

          <!-- CASE STUDY 05: VIDE ACADEMY -->
          <div class="project-card fade-in-element group relative py-5 sm:py-9 px-4 sm:px-10 border-b border-white/10 transition-all duration-400 hover:pl-6 sm:hover:pl-12 overflow-hidden bg-white/[0.015] hover:bg-white/[0.03] rounded-xl sm:rounded-none" data-category="education">
            <div class="absolute left-0 bottom-0 top-0 w-1 sm:w-1.5 bg-gradient-to-b from-red-500 via-rose-500 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5 sm:gap-8">
              <div class="space-y-2.5 sm:space-y-4 max-w-3xl flex-1">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                  <span class="text-[10px] sm:text-xs font-mono font-bold text-red-500 tracking-wider">CASE STUDY 05 //</span>
                  <span class="text-[10px] sm:text-xs font-mono text-red-400/90 tracking-wide uppercase">Education · Brand Strategy · Digital Launch</span>
                </div>
                <h3 class="text-xl sm:text-4xl font-black text-white group-hover:text-red-400 transition-colors tracking-tight">VIDE ACADEMY</h3>
                <p class="text-xs sm:text-base text-slate-300 leading-relaxed font-normal">
                  Built the digital positioning and marketing foundation for a digital marketing and video editing institute.
                </p>

                <div class="space-y-2 pt-2.5 sm:pt-3 border-t border-white/10">
                  <span class="text-[10px] sm:text-[11px] font-mono uppercase tracking-wider text-slate-400 font-bold block">Capabilities Delivered:</span>
                  <div class="flex flex-wrap gap-1.5 sm:gap-2">
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Brand Positioning</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Website Architecture</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Course Communication</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Creative Direction</span>
                    <span class="px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg bg-white/5 border border-white/10 text-[10px] sm:text-xs text-slate-200 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Marketing Strategy</span>
                  </div>
                </div>
              </div>

              <div class="shrink-0 flex items-center pt-1 sm:pt-2">
                <a href="index.html#contact" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3.5 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider shadow-lg hover:shadow-red-600/40 hover:-translate-y-0.5 active:scale-95 transition-all">
                  <span>Start Similar Project</span>
                  <span class="material-symbols-outlined text-[15px] sm:text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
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

<script>
  // 1. Hero Dynamic Interactive Canvas with Mouse Reactivity
  function initHeroInteractiveCanvas() {
    const canvas = document.getElementById('hero-interactive-canvas');
    const glow = document.getElementById('hero-interactive-glow');
    const section = document.getElementById('portfolio-hero-section');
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

  // Dynamic Ambient Cyber Particle Canvas
  function initParticleCanvas() {
    const canvas = document.getElementById('portfolio-particle-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let particles = [];
    let width, height;
    let animationFrameId;

    function resize() {
      width = canvas.parentElement.offsetWidth;
      height = canvas.parentElement.offsetHeight;
      canvas.width = width;
      canvas.height = height;
      createParticles();
    }

    function createParticles() {
      particles = [];
      const count = Math.min(Math.floor((width * height) / 12000), 75);
      for (let i = 0; i < count; i++) {
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          radius: Math.random() * 1.8 + 0.6,
          vx: (Math.random() - 0.5) * 0.45,
          vy: (Math.random() - 0.5) * 0.45,
          alpha: Math.random() * 0.55 + 0.25,
          color: Math.random() > 0.4 ? 'rgba(239, 68, 68, ' : 'rgba(244, 63, 94, '
        });
      }
    }

    function animate() {
      ctx.clearRect(0, 0, width, height);

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0) p.x = width;
        if (p.x > width) p.x = 0;
        if (p.y < 0) p.y = height;
        if (p.y > height) p.y = 0;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fillStyle = p.color + p.alpha + ')';
        ctx.shadowBlur = 8;
        ctx.shadowColor = 'rgba(239, 68, 68, 0.4)';
        ctx.fill();

        for (let j = i + 1; j < particles.length; j++) {
          const p2 = particles[j];
          const dx = p.x - p2.x;
          const dy = p.y - p2.y;
          const dist = Math.sqrt(dx * dx + dy * dy);

          if (dist < 110) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(p2.x, p2.y);
            ctx.strokeStyle = `rgba(220, 38, 38, ${0.18 * (1 - dist / 110)})`;
            ctx.lineWidth = 0.75;
            ctx.stroke();
          }
        }
      }

      animationFrameId = requestAnimationFrame(animate);
    }

    window.addEventListener('resize', resize);
    resize();
    animate();
  }

  // Filter Projects Logic
  function filterProjects(category, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const cards = document.querySelectorAll('.project-card');
    cards.forEach(card => {
      const cat = card.getAttribute('data-category');
      if (category === 'all' || cat.includes(category)) {
        card.style.display = 'block';
        setTimeout(() => {
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, 50);
      } else {
        card.style.opacity = '0';
        card.style.transform = 'translateY(16px)';
        setTimeout(() => {
          card.style.display = 'none';
        }, 200);
      }
    });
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
    
    // Start particle canvases
    initHeroInteractiveCanvas();
    initParticleCanvas();
  });
</script>

<?php get_footer(); ?>
