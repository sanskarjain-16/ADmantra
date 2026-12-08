<?php
/**
 * Template Name: About Us Page
 *
 * The template for displaying the Admantra Media About Us page.
 *
 * @package Admantra
 */

get_header(); ?>

<main class="w-full">
  <!-- ========================================================================= -->
  <!-- 1. PAGE HERO / INTRODUCTION                                               -->
  <!-- ========================================================================= -->
  <section class="relative w-full min-h-[75vh] sm:min-h-[85vh] flex items-center justify-center overflow-hidden bg-[#050508] pt-24 pb-14 sm:pt-36 sm:pb-24 border-b border-white/10">
    <!-- Fluid Silk Wave & Atmosphere Canvas -->
    <canvas id="about-hero-canvas" class="absolute inset-0 w-full h-full z-0 pointer-events-none"></canvas>

    <!-- Ambient Crimson Glow Spheres -->
    <div class="absolute inset-0 pointer-events-none z-0">
      <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[320px] sm:w-[700px] h-[260px] sm:h-[400px] bg-red-600/15 rounded-full blur-[90px] sm:blur-[140px]"></div>
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,transparent_30%,#050508_90%)]"></div>
    </div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5 sm:space-y-8">
      <!-- Section Tag -->
      <div class="fade-in-element inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/5 border border-red-500/30 backdrop-blur-md">
        <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-red-500 animate-pulse"></span>
        <span class="text-[10px] sm:text-[11px] font-mono tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-400 font-bold">About Admantra Media</span>
      </div>

      <!-- Heading -->
      <h1 class="fade-in-element text-2xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-[1.18] sm:leading-[1.15]">
        Marketing Is Changing.<br>
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-red-200 to-red-500">
          Your Growth Strategy Should Too.
        </span>
      </h1>

      <!-- Copy -->
      <p class="fade-in-element text-xs sm:text-lg lg:text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed font-normal px-1">
        The way people discover, evaluate and choose businesses is evolving. Attention is harder to earn. Competition is increasing. AI is transforming how customers search and discover brands. At Admantra Media, we combine creative thinking, marketing intelligence and emerging technology to help brands become more visible, more trusted and more competitive.
      </p>

      <!-- Highlighted Quote / Callout -->
      <div class="fade-in-element pt-1 sm:pt-4 max-w-2xl mx-auto">
        <div class="relative p-4 sm:p-7 rounded-xl sm:rounded-2xl bg-gradient-to-r from-red-950/40 via-[#0d0d14]/80 to-[#07070a]/90 border border-red-500/40 backdrop-blur-xl shadow-[0_10px_35px_rgba(239,68,68,0.18)] text-left sm:text-center">
          <div class="inline-block sm:absolute sm:-top-3 sm:left-6 px-2.5 py-0.5 rounded-full bg-red-600 text-[9px] sm:text-[10px] font-mono uppercase tracking-widest text-white font-bold mb-2 sm:mb-0">
            Guiding Philosophy
          </div>
          <p class="text-sm sm:text-xl font-bold text-white italic tracking-tight leading-snug">
            &ldquo;We don't believe in marketing for the sake of marketing. We believe in marketing with direction.&rdquo;
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 2. WHY ADMANTRA MEDIA? (2-COL MOBILE / 3-COL DESKTOP)                     -->
  <!-- ========================================================================= -->
  <section class="relative w-full py-12 sm:py-24 lg:py-28 bg-[#07070a] text-white border-b border-white/10 overflow-hidden">
    <!-- Ambient Accent Glow -->
    <div class="absolute -top-40 right-10 w-96 h-96 bg-red-600/10 rounded-full blur-[130px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10 space-y-8 sm:space-y-16">
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto space-y-2 sm:space-y-3">
        <span class="text-[11px] sm:text-xs font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-500 block">WHY ADMANTRA MEDIA?</span>
        <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white">We Think Beyond Campaigns.</h2>
        <p class="text-xs sm:text-base text-slate-400 font-normal">We believe growth happens when the right strategy meets the right execution.</p>
      </div>

      <!-- Responsive 2-Col Mobile / 3-Col Desktop Grid with Direction Cues -->
      <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6">
        <!-- Card 1 -->
        <div class="fade-in-element group relative p-3.5 sm:p-7 rounded-xl sm:rounded-2xl bg-[#0c0c14]/80 hover:bg-[#11121d] border border-white/10 hover:border-red-500/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_10px_30px_rgba(239,68,68,0.2)] flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-2.5 sm:mb-4">
              <span class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/40 flex items-center justify-center text-[10px] sm:text-xs font-mono font-bold text-red-400 group-hover:bg-red-600 group-hover:text-white transition-colors">01</span>
              <span class="material-symbols-outlined text-slate-400 group-hover:text-red-400 text-[16px] sm:text-[20px] transition-colors">visibility</span>
            </div>
            <h3 class="text-xs sm:text-lg font-bold text-white group-hover:text-red-300 transition-colors mb-1.5 sm:mb-2 leading-snug">Specialized Thinking</h3>
            <p class="text-[11px] sm:text-sm text-slate-400 leading-relaxed font-normal">We focus on vectors that directly influence authority, acquisition and visibility.</p>
          </div>
          <div class="pt-3 flex items-center gap-1 text-[10px] sm:text-xs font-mono text-red-400 font-bold group-hover:text-red-300 transition-colors">
            <span>Learn more</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="fade-in-element group relative p-3.5 sm:p-7 rounded-xl sm:rounded-2xl bg-[#0c0c14]/80 hover:bg-[#11121d] border border-white/10 hover:border-red-500/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_10px_30px_rgba(239,68,68,0.2)] flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-2.5 sm:mb-4">
              <span class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/40 flex items-center justify-center text-[10px] sm:text-xs font-mono font-bold text-red-400 group-hover:bg-red-600 group-hover:text-white transition-colors">02</span>
              <span class="material-symbols-outlined text-slate-400 group-hover:text-red-400 text-[16px] sm:text-[20px] transition-colors">psychology</span>
            </div>
            <h3 class="text-xs sm:text-lg font-bold text-white group-hover:text-red-300 transition-colors mb-1.5 sm:mb-2 leading-snug">Strategy First</h3>
            <p class="text-[11px] sm:text-sm text-slate-400 leading-relaxed font-normal">We audit your economics and audience before engineering any creative campaign.</p>
          </div>
          <div class="pt-3 flex items-center gap-1 text-[10px] sm:text-xs font-mono text-red-400 font-bold group-hover:text-red-300 transition-colors">
            <span>Learn more</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="fade-in-element group relative p-3.5 sm:p-7 rounded-xl sm:rounded-2xl bg-[#0c0c14]/80 hover:bg-[#11121d] border border-white/10 hover:border-red-500/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_10px_30px_rgba(239,68,68,0.2)] flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-2.5 sm:mb-4">
              <span class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/40 flex items-center justify-center text-[10px] sm:text-xs font-mono font-bold text-red-400 group-hover:bg-red-600 group-hover:text-white transition-colors">03</span>
              <span class="material-symbols-outlined text-slate-400 group-hover:text-red-400 text-[16px] sm:text-[20px] transition-colors">auto_awesome</span>
            </div>
            <h3 class="text-xs sm:text-lg font-bold text-white group-hover:text-red-300 transition-colors mb-1.5 sm:mb-2 leading-snug">Creative x Performance</h3>
            <p class="text-[11px] sm:text-sm text-slate-400 leading-relaxed font-normal">We merge high-end visual storytelling directly with algorithmic attribution math.</p>
          </div>
          <div class="pt-3 flex items-center gap-1 text-[10px] sm:text-xs font-mono text-red-400 font-bold group-hover:text-red-300 transition-colors">
            <span>Learn more</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="fade-in-element group relative p-3.5 sm:p-7 rounded-xl sm:rounded-2xl bg-[#0c0c14]/80 hover:bg-[#11121d] border border-white/10 hover:border-red-500/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_10px_30px_rgba(239,68,68,0.2)] flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-2.5 sm:mb-4">
              <span class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/40 flex items-center justify-center text-[10px] sm:text-xs font-mono font-bold text-red-400 group-hover:bg-red-600 group-hover:text-white transition-colors">04</span>
              <span class="material-symbols-outlined text-slate-400 group-hover:text-red-400 text-[16px] sm:text-[20px] transition-colors">smart_toy</span>
            </div>
            <h3 class="text-xs sm:text-lg font-bold text-white group-hover:text-red-300 transition-colors mb-1.5 sm:mb-2 leading-snug">AI-Ready Strategy</h3>
            <p class="text-[11px] sm:text-sm text-slate-400 leading-relaxed font-normal">We optimize brands for generative AI discovery, LLM citations and neural search.</p>
          </div>
          <div class="pt-3 flex items-center gap-1 text-[10px] sm:text-xs font-mono text-red-400 font-bold group-hover:text-red-300 transition-colors">
            <span>Learn more</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="fade-in-element group relative p-3.5 sm:p-7 rounded-xl sm:rounded-2xl bg-[#0c0c14]/80 hover:bg-[#11121d] border border-white/10 hover:border-red-500/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_10px_30px_rgba(239,68,68,0.2)] flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-2.5 sm:mb-4">
              <span class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/40 flex items-center justify-center text-[10px] sm:text-xs font-mono font-bold text-red-400 group-hover:bg-red-600 group-hover:text-white transition-colors">05</span>
              <span class="material-symbols-outlined text-slate-400 group-hover:text-red-400 text-[16px] sm:text-[20px] transition-colors">hub</span>
            </div>
            <h3 class="text-xs sm:text-lg font-bold text-white group-hover:text-red-300 transition-colors mb-1.5 sm:mb-2 leading-snug">Elite Expert Network</h3>
            <p class="text-[11px] sm:text-sm text-slate-400 leading-relaxed font-normal">Senior specialist talent deployed on-demand without agency overhead waste.</p>
          </div>
          <div class="pt-3 flex items-center gap-1 text-[10px] sm:text-xs font-mono text-red-400 font-bold group-hover:text-red-300 transition-colors">
            <span>Learn more</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="fade-in-element group relative p-3.5 sm:p-7 rounded-xl sm:rounded-2xl bg-[#0c0c14]/80 hover:bg-[#11121d] border border-white/10 hover:border-red-500/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_10px_30px_rgba(239,68,68,0.2)] flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-2.5 sm:mb-4">
              <span class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-lg bg-red-950/80 border border-red-500/40 flex items-center justify-center text-[10px] sm:text-xs font-mono font-bold text-red-400 group-hover:bg-red-600 group-hover:text-white transition-colors">06</span>
              <span class="material-symbols-outlined text-slate-400 group-hover:text-red-400 text-[16px] sm:text-[20px] transition-colors">trending_up</span>
            </div>
            <h3 class="text-xs sm:text-lg font-bold text-white group-hover:text-red-300 transition-colors mb-1.5 sm:mb-2 leading-snug">Business Impact</h3>
            <p class="text-[11px] sm:text-sm text-slate-400 leading-relaxed font-normal">Strict focus on margins, pipeline velocity and enterprise valuation growth.</p>
          </div>
          <div class="pt-3 flex items-center gap-1 text-[10px] sm:text-xs font-mono text-red-400 font-bold group-hover:text-red-300 transition-colors">
            <span>Learn more</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 3. WHO WE WORK WITH (DYNAMIC INTERACTIVE MATRIX FOR ALL DEVICES)          -->
  <!-- ========================================================================= -->
  <section class="relative w-full py-12 sm:py-24 lg:py-32 bg-[#050508] text-white border-b border-white/10 overflow-hidden">
    <!-- Ambient Dynamic Glows & Light Mesh -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[320px] sm:w-[700px] h-[300px] sm:h-[500px] bg-red-600/10 rounded-full blur-[90px] sm:blur-[140px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10 space-y-8 sm:space-y-16">
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto space-y-2 sm:space-y-3">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-500/10 border border-red-500/20 mb-1 sm:mb-2">
          <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
          <span class="text-[10px] sm:text-[11px] font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-400">WHO WE WORK WITH</span>
        </div>
        <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-tight">Ambitious Brands. Growing Businesses. Visionary People.</h2>
        <p class="text-xs sm:text-base text-slate-400 font-normal">We collaborate with businesses and individuals who understand the importance of building a strong digital presence.</p>
      </div>

      <!-- Borderless Animated Editorial Showcase (Two-Column Staggered Kinetic List) -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 lg:gap-x-16 divide-y divide-white/10 md:divide-y-0">
        
        <!-- Client 1 -->
        <div class="fade-in-element group relative py-4 sm:py-7 px-2 sm:px-4 border-b border-white/10 transition-all duration-300 hover:pl-4 sm:hover:pl-6 overflow-hidden">
          <div class="absolute left-0 bottom-0 top-0 w-1 bg-gradient-to-b from-red-500 to-red-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="flex items-start gap-3 sm:gap-4">
            <span class="font-mono text-xs text-red-500/80 font-bold tracking-wider mt-0.5 group-hover:text-red-400 transition-colors">01 /</span>
            <div class="space-y-1 flex-1">
              <h3 class="text-sm sm:text-xl font-bold text-white tracking-tight group-hover:text-red-400 transition-colors flex items-center justify-between">
                <span>Founders &amp; Entrepreneurs</span>
                <span class="material-symbols-outlined text-xs sm:text-sm text-red-400 opacity-80 group-hover:opacity-100 group-hover:translate-x-1 transition-all">arrow_forward</span>
              </h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl group-hover:text-slate-300 transition-colors">Build authority, communicate expertise and establish a recognizable personal brand.</p>
            </div>
          </div>
        </div>

        <!-- Client 2 -->
        <div class="fade-in-element group relative py-4 sm:py-7 px-2 sm:px-4 border-b border-white/10 transition-all duration-300 hover:pl-4 sm:hover:pl-6 overflow-hidden">
          <div class="absolute left-0 bottom-0 top-0 w-1 bg-gradient-to-b from-red-500 to-red-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="flex items-start gap-3 sm:gap-4">
            <span class="font-mono text-xs text-red-500/80 font-bold tracking-wider mt-0.5 group-hover:text-red-400 transition-colors">02 /</span>
            <div class="space-y-1 flex-1">
              <h3 class="text-sm sm:text-xl font-bold text-white tracking-tight group-hover:text-red-400 transition-colors flex items-center justify-between">
                <span>Real Estate Professionals</span>
                <span class="material-symbols-outlined text-xs sm:text-sm text-red-400 opacity-80 group-hover:opacity-100 group-hover:translate-x-1 transition-all">arrow_forward</span>
              </h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl group-hover:text-slate-300 transition-colors">Build trust, strengthen visibility and generate relevant property enquiries.</p>
            </div>
          </div>
        </div>

        <!-- Client 3 -->
        <div class="fade-in-element group relative py-4 sm:py-7 px-2 sm:px-4 border-b border-white/10 transition-all duration-300 hover:pl-4 sm:hover:pl-6 overflow-hidden">
          <div class="absolute left-0 bottom-0 top-0 w-1 bg-gradient-to-b from-red-500 to-red-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="flex items-start gap-3 sm:gap-4">
            <span class="font-mono text-xs text-red-500/80 font-bold tracking-wider mt-0.5 group-hover:text-red-400 transition-colors">03 /</span>
            <div class="space-y-1 flex-1">
              <h3 class="text-sm sm:text-xl font-bold text-white tracking-tight group-hover:text-red-400 transition-colors flex items-center justify-between">
                <span>Coaching &amp; Education Brands</span>
                <span class="material-symbols-outlined text-xs sm:text-sm text-red-400 opacity-80 group-hover:opacity-100 group-hover:translate-x-1 transition-all">arrow_forward</span>
              </h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl group-hover:text-slate-300 transition-colors">Create authority-driven content and acquire students through strategic marketing.</p>
            </div>
          </div>
        </div>

        <!-- Client 4 -->
        <div class="fade-in-element group relative py-4 sm:py-7 px-2 sm:px-4 border-b border-white/10 transition-all duration-300 hover:pl-4 sm:hover:pl-6 overflow-hidden">
          <div class="absolute left-0 bottom-0 top-0 w-1 bg-gradient-to-b from-red-500 to-red-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="flex items-start gap-3 sm:gap-4">
            <span class="font-mono text-xs text-red-500/80 font-bold tracking-wider mt-0.5 group-hover:text-red-400 transition-colors">04 /</span>
            <div class="space-y-1 flex-1">
              <h3 class="text-sm sm:text-xl font-bold text-white tracking-tight group-hover:text-red-400 transition-colors flex items-center justify-between">
                <span>Healthcare &amp; Clinical Services</span>
                <span class="material-symbols-outlined text-xs sm:text-sm text-red-400 opacity-80 group-hover:opacity-100 group-hover:translate-x-1 transition-all">arrow_forward</span>
              </h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl group-hover:text-slate-300 transition-colors">Improve digital discoverability and communicate services with credibility.</p>
            </div>
          </div>
        </div>

        <!-- Client 5 -->
        <div class="fade-in-element group relative py-4 sm:py-7 px-2 sm:px-4 border-b border-white/10 transition-all duration-300 hover:pl-4 sm:hover:pl-6 overflow-hidden">
          <div class="absolute left-0 bottom-0 top-0 w-1 bg-gradient-to-b from-red-500 to-red-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="flex items-start gap-3 sm:gap-4">
            <span class="font-mono text-xs text-red-500/80 font-bold tracking-wider mt-0.5 group-hover:text-red-400 transition-colors">05 /</span>
            <div class="space-y-1 flex-1">
              <h3 class="text-sm sm:text-xl font-bold text-white tracking-tight group-hover:text-red-400 transition-colors flex items-center justify-between">
                <span>Growing Businesses &amp; Startups</span>
                <span class="material-symbols-outlined text-xs sm:text-sm text-red-400 opacity-80 group-hover:opacity-100 group-hover:translate-x-1 transition-all">arrow_forward</span>
              </h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl group-hover:text-slate-300 transition-colors">Build a stronger digital foundation and develop customer acquisition systems.</p>
            </div>
          </div>
        </div>

        <!-- Client 6 -->
        <div class="fade-in-element group relative py-4 sm:py-7 px-2 sm:px-4 border-b border-white/10 transition-all duration-300 hover:pl-4 sm:hover:pl-6 overflow-hidden">
          <div class="absolute left-0 bottom-0 top-0 w-1 bg-gradient-to-b from-red-500 to-red-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="flex items-start gap-3 sm:gap-4">
            <span class="font-mono text-xs text-red-500/80 font-bold tracking-wider mt-0.5 group-hover:text-red-400 transition-colors">06 /</span>
            <div class="space-y-1 flex-1">
              <h3 class="text-sm sm:text-xl font-bold text-white tracking-tight group-hover:text-red-400 transition-colors flex items-center justify-between">
                <span>Hospitality &amp; Service Brands</span>
                <span class="material-symbols-outlined text-xs sm:text-sm text-red-400 opacity-80 group-hover:opacity-100 group-hover:translate-x-1 transition-all">arrow_forward</span>
              </h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed max-w-xl group-hover:text-slate-300 transition-colors">Improve brand visibility, audience engagement and business enquiries.</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 4. OUR PROCESS (SLEEK CONNECTED TIMELINE FOR MOBILE & DESKTOP)            -->
  <!-- ========================================================================= -->
  <section class="relative w-full py-12 sm:py-24 lg:py-32 bg-[#07070a] text-white border-b border-white/10 overflow-hidden">
    <!-- Ambient subtle background laser mesh -->
    <div class="absolute -bottom-24 right-1/4 w-96 h-96 bg-red-600/10 rounded-full blur-[140px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10 space-y-8 sm:space-y-16">
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto space-y-2 sm:space-y-3">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-500/10 border border-red-500/20 mb-1 sm:mb-2">
          <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
          <span class="text-[10px] sm:text-[11px] font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-400">OUR PROCESS</span>
        </div>
        <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white">From Understanding to Execution.</h2>
        <p class="text-xs sm:text-base text-slate-400 font-normal">Our 5-stage protocol engineered for predictable compounded growth.</p>
      </div>

      <!-- MOBILE VIEW (<1024px): Connected Vertical Timeline with Left Laser Rail -->
      <div class="lg:hidden relative space-y-4 pl-3">
        <!-- Vertical Laser Rail -->
        <div class="absolute left-6 top-3 bottom-3 w-[2px] bg-gradient-to-b from-red-500 via-rose-500/50 to-transparent pointer-events-none"></div>

        <!-- Stage 1 -->
        <div class="flex items-start gap-3.5 relative z-10">
          <div class="w-7 h-7 rounded-lg bg-red-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_12px_rgba(239,68,68,0.6)] border border-red-400 mt-0.5">
            01
          </div>
          <div class="flex-1 p-3.5 rounded-xl bg-[#0d0e17]/80 border border-white/10 space-y-1">
            <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-red-400 block">Stage 01</span>
            <h3 class="text-sm font-bold text-white">Discover</h3>
            <p class="text-xs text-slate-400 leading-relaxed">We audit your business, audience, competition and strategic positioning objectives.</p>
          </div>
        </div>

        <!-- Stage 2 -->
        <div class="flex items-start gap-3.5 relative z-10">
          <div class="w-7 h-7 rounded-lg bg-red-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_12px_rgba(239,68,68,0.6)] border border-red-400 mt-0.5">
            02
          </div>
          <div class="flex-1 p-3.5 rounded-xl bg-[#0d0e17]/80 border border-white/10 space-y-1">
            <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-red-400 block">Stage 02</span>
            <h3 class="text-sm font-bold text-white">Strategize</h3>
            <p class="text-xs text-slate-400 leading-relaxed">We identify high-leverage growth levers and engineer an airtight CAC:LTV roadmap.</p>
          </div>
        </div>

        <!-- Stage 3 -->
        <div class="flex items-start gap-3.5 relative z-10">
          <div class="w-7 h-7 rounded-lg bg-red-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_12px_rgba(239,68,68,0.6)] border border-red-400 mt-0.5">
            03
          </div>
          <div class="flex-1 p-3.5 rounded-xl bg-[#0d0e17]/80 border border-white/10 space-y-1">
            <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-red-400 block">Stage 03</span>
            <h3 class="text-sm font-bold text-white">Create</h3>
            <p class="text-xs text-slate-400 leading-relaxed">We produce world-class commercials, digital platforms and authority narratives.</p>
          </div>
        </div>

        <!-- Stage 4 -->
        <div class="flex items-start gap-3.5 relative z-10">
          <div class="w-7 h-7 rounded-lg bg-red-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_12px_rgba(239,68,68,0.6)] border border-red-400 mt-0.5">
            04
          </div>
          <div class="flex-1 p-3.5 rounded-xl bg-[#0d0e17]/80 border border-white/10 space-y-1">
            <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-red-400 block">Stage 04</span>
            <h3 class="text-sm font-bold text-white">Execute</h3>
            <p class="text-xs text-slate-400 leading-relaxed">We deploy multi-channel algorithmic campaigns with real-time attribution tracking.</p>
          </div>
        </div>

        <!-- Stage 5 -->
        <div class="flex items-start gap-3.5 relative z-10">
          <div class="w-7 h-7 rounded-lg bg-red-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_12px_rgba(239,68,68,0.6)] border border-red-400 mt-0.5">
            05
          </div>
          <div class="flex-1 p-3.5 rounded-xl bg-[#0d0e17]/80 border border-white/10 space-y-1">
            <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-red-400 block">Stage 05</span>
            <h3 class="text-sm font-bold text-white">Optimize</h3>
            <p class="text-xs text-slate-400 leading-relaxed">Continuous algorithmic tuning to widen margins and defend category authority.</p>
          </div>
        </div>
      </div>

      <!-- DESKTOP VIEW (>=1024px): Horizontal Connected Timeline -->
      <div class="hidden lg:block relative">
        <div class="absolute top-[19px] left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-white/15 to-transparent z-0"></div>

        <div class="grid grid-cols-5 gap-8 relative z-10">
          <!-- Step 1 -->
          <div class="fade-in-element group relative flex flex-col pt-2 transition-all duration-300">
            <div class="flex items-center gap-3 mb-6">
              <div class="relative w-10 h-10 rounded-full bg-[#07070a] border border-white/20 group-hover:border-red-500 flex items-center justify-center transition-all duration-300 group-hover:scale-110 shadow-lg group-hover:shadow-red-500/30">
                <span class="text-xs font-mono font-black text-red-500 tracking-tighter">01</span>
                <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-red-500 opacity-0 group-hover:opacity-100 animate-ping"></span>
              </div>
            </div>
            <div class="space-y-2">
              <h3 class="text-lg font-bold text-white tracking-tight group-hover:text-red-400 transition-colors">Discover</h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed group-hover:text-slate-300 transition-colors">We understand your business, audience, competition and objectives.</p>
            </div>
            <div class="mt-6 h-[2px] w-12 bg-white/10 group-hover:w-full group-hover:bg-gradient-to-r group-hover:from-red-500 group-hover:to-red-600 transition-all duration-500"></div>
          </div>

          <!-- Step 2 -->
          <div class="fade-in-element group relative flex flex-col pt-2 transition-all duration-300">
            <div class="flex items-center gap-3 mb-6">
              <div class="relative w-10 h-10 rounded-full bg-[#07070a] border border-white/20 group-hover:border-red-500 flex items-center justify-center transition-all duration-300 group-hover:scale-110 shadow-lg group-hover:shadow-red-500/30">
                <span class="text-xs font-mono font-black text-red-500 tracking-tighter">02</span>
                <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-red-500 opacity-0 group-hover:opacity-100 animate-ping"></span>
              </div>
            </div>
            <div class="space-y-2">
              <h3 class="text-lg font-bold text-white tracking-tight group-hover:text-red-400 transition-colors">Strategize</h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed group-hover:text-slate-300 transition-colors">We identify opportunities and create a customized growth roadmap.</p>
            </div>
            <div class="mt-6 h-[2px] w-12 bg-white/10 group-hover:w-full group-hover:bg-gradient-to-r group-hover:from-red-500 group-hover:to-red-600 transition-all duration-500"></div>
          </div>

          <!-- Step 3 -->
          <div class="fade-in-element group relative flex flex-col pt-2 transition-all duration-300">
            <div class="flex items-center gap-3 mb-6">
              <div class="relative w-10 h-10 rounded-full bg-[#07070a] border border-white/20 group-hover:border-red-500 flex items-center justify-center transition-all duration-300 group-hover:scale-110 shadow-lg group-hover:shadow-red-500/30">
                <span class="text-xs font-mono font-black text-red-500 tracking-tighter">03</span>
                <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-red-500 opacity-0 group-hover:opacity-100 animate-ping"></span>
              </div>
            </div>
            <div class="space-y-2">
              <h3 class="text-lg font-bold text-white tracking-tight group-hover:text-red-400 transition-colors">Create</h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed group-hover:text-slate-300 transition-colors">We develop content, campaigns, creative assets and digital experiences.</p>
            </div>
            <div class="mt-6 h-[2px] w-12 bg-white/10 group-hover:w-full group-hover:bg-gradient-to-r group-hover:from-red-500 group-hover:to-red-600 transition-all duration-500"></div>
          </div>

          <!-- Step 4 -->
          <div class="fade-in-element group relative flex flex-col pt-2 transition-all duration-300">
            <div class="flex items-center gap-3 mb-6">
              <div class="relative w-10 h-10 rounded-full bg-[#07070a] border border-white/20 group-hover:border-red-500 flex items-center justify-center transition-all duration-300 group-hover:scale-110 shadow-lg group-hover:shadow-red-500/30">
                <span class="text-xs font-mono font-black text-red-500 tracking-tighter">04</span>
                <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-red-500 opacity-0 group-hover:opacity-100 animate-ping"></span>
              </div>
            </div>
            <div class="space-y-2">
              <h3 class="text-lg font-bold text-white tracking-tight group-hover:text-red-400 transition-colors">Execute</h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed group-hover:text-slate-300 transition-colors">We implement the strategy through our core team and specialist partners.</p>
            </div>
            <div class="mt-6 h-[2px] w-12 bg-white/10 group-hover:w-full group-hover:bg-gradient-to-r group-hover:from-red-500 group-hover:to-red-600 transition-all duration-500"></div>
          </div>

          <!-- Step 5 -->
          <div class="fade-in-element group relative flex flex-col pt-2 transition-all duration-300">
            <div class="flex items-center gap-3 mb-6">
              <div class="relative w-10 h-10 rounded-full bg-[#07070a] border border-white/20 group-hover:border-red-500 flex items-center justify-center transition-all duration-300 group-hover:scale-110 shadow-lg group-hover:shadow-red-500/30">
                <span class="text-xs font-mono font-black text-red-500 tracking-tighter">05</span>
                <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-red-500 opacity-0 group-hover:opacity-100 animate-ping"></span>
              </div>
            </div>
            <div class="space-y-2">
              <h3 class="text-lg font-bold text-white tracking-tight group-hover:text-red-400 transition-colors">Optimize</h3>
              <p class="text-xs sm:text-sm text-slate-400 font-normal leading-relaxed group-hover:text-slate-300 transition-colors">We analyze performance, identify gaps and continuously improve.</p>
            </div>
            <div class="mt-6 h-[2px] w-12 bg-white/10 group-hover:w-full group-hover:bg-gradient-to-r group-hover:from-red-500 group-hover:to-red-600 transition-all duration-500"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- 5. CLOSING CTA BANNER                                                     -->
  <!-- ========================================================================= -->
  <section class="relative w-full py-14 sm:py-28 bg-[#050508] text-white overflow-hidden">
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
  // Reveal On Scroll Animation (IntersectionObserver)
  document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in-element').forEach(el => observer.observe(el));
  });

  // Ambient Fluid Silk Waves Canvas in Hero
  (function initAboutHeroCanvas() {
    const canvas = document.getElementById('about-hero-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let w = 0, h = 0;
    let time = 0;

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

    const ribbons = [
      { yBase: 0.38, amp: 55, freq: 0.0016, speed: 0.010, color: 'rgba(239, 68, 68, 0.18)', width: 2.0 },
      { yBase: 0.48, amp: 75, freq: 0.0012, speed: 0.008, color: 'rgba(185, 28, 28, 0.22)', width: 2.5 },
      { yBase: 0.58, amp: 65, freq: 0.0018, speed: 0.012, color: 'rgba(244, 63, 94, 0.15)', width: 1.6 }
    ];

    function render() {
      ctx.clearRect(0, 0, w, h);
      time += 0.015;

      for (let rIdx = 0; rIdx < ribbons.length; rIdx++) {
        const r = ribbons[rIdx];
        const baseY = h * r.yBase;

        ctx.beginPath();
        const step = 8;
        for (let x = 0; x <= w + step; x += step) {
          const wave = Math.sin(x * r.freq + time * r.speed * 60 + rIdx) * r.amp;
          const y = baseY + wave;
          if (x === 0) ctx.moveTo(x, y);
          else ctx.lineTo(x, y);
        }

        ctx.strokeStyle = r.color;
        ctx.lineWidth = r.width;
        ctx.stroke();
      }

      requestAnimationFrame(render);
    }

    render();
  })();
</script>

<?php get_footer(); ?>
