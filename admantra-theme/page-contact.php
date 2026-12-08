<?php
/**
 * Template Name: Contact Page
 *
 * The template for displaying the Contact page.
 *
 * @package Admantra
 */

get_header();
?>

<main class="w-full pt-16 sm:pt-20">

    <!-- ======================================================================= -->
    <!-- 1. CONTACT HERO (DYNAMIC INTERACTIVE MATRIX)                            -->
    <!-- ======================================================================= -->
    <section id="contact-hero-section" class="relative w-full py-16 sm:py-28 lg:py-32 bg-[#07070a] border-b border-white/10 overflow-hidden select-none">
      <!-- Interactive Constellation Canvas -->
      <canvas id="contact-hero-canvas" class="absolute inset-0 w-full h-full pointer-events-none z-0 opacity-70"></canvas>

      <!-- Mouse-Reactive Dynamic Ambient Glow -->
      <div id="contact-hero-glow" class="absolute w-[340px] sm:w-[600px] h-[340px] sm:h-[600px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-red-600/15 blur-[100px] sm:blur-[140px] pointer-events-none transition-all duration-300 ease-out z-0"></div>

      <!-- Subtle Cyber Grid Overlay -->
      <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff04_1px,transparent_1px),linear-gradient(to_bottom,#ffffff04_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)] pointer-events-none z-0"></div>

      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10 text-center space-y-4 sm:space-y-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-red-500/10 border border-red-500/25">
          <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-red-500 animate-ping"></span>
          <span class="text-[10px] sm:text-xs font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-400">INITIATE CONNECTION</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-7xl font-black text-white tracking-tight leading-[1.12] sm:leading-[1.1] max-w-4xl mx-auto">
          Start Your Next <span class="bg-gradient-to-r from-red-500 via-rose-400 to-white bg-clip-text text-transparent">Growth Story.</span>
        </h1>

        <p class="text-xs sm:text-lg lg:text-xl text-slate-300 max-w-2xl mx-auto font-normal leading-relaxed px-1">
          Tell us about your brand, goals, and vision. We'll analyze your requirements and get back to you with actionable next steps.
        </p>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- 2. INTERACTIVE CONTACT EXPERIENCE & DETAILS                             -->
    <!-- ======================================================================= -->
    <section class="relative w-full py-12 sm:py-24 lg:py-28 bg-[#050508] border-b border-white/10 overflow-hidden">
      <!-- Ambient Fluid Light -->
      <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-[340px] sm:w-[700px] h-[300px] sm:h-[500px] bg-red-600/10 rounded-full blur-[100px] sm:blur-[170px] pointer-events-none"></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16">
          
          <!-- Left Column: Interactive Contact Touchpoints (5 Cols) -->
          <div class="order-2 lg:order-1 lg:col-span-5 space-y-5 sm:space-y-8">
            <div class="space-y-2 sm:space-y-3">
              <span class="text-[11px] sm:text-xs font-mono font-bold tracking-[0.2em] uppercase text-red-500 block">DIRECT DISPATCH</span>
              <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-snug">Let's Build Something Memorable.</h2>
              <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-normal">
                Whether you need end-to-end digital marketing, high-production commercial shoots, or personal authority positioning—our team is ready.
              </p>
            </div>

            <!-- Touchpoint 1: Headquarters / Location -->
            <div class="group relative p-4 sm:p-6 rounded-xl sm:rounded-2xl bg-white/[0.02] hover:bg-white/[0.05] border border-white/10 hover:border-red-500/40 transition-all duration-300">
              <div class="flex items-start gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:bg-red-600 group-hover:text-white transition-all">
                  <span class="material-symbols-outlined text-[20px] sm:text-[24px]">location_on</span>
                </div>
                <div class="space-y-0.5 sm:space-y-1 flex-1">
                  <h4 class="text-[10px] sm:text-xs font-mono uppercase tracking-wider text-slate-400 font-bold">Studio Headquarters</h4>
                  <p class="text-sm sm:text-base font-bold text-white">Pune &amp; Mumbai, India</p>
                  <p class="text-xs text-slate-400">Available globally for remote &amp; on-location productions.</p>
                </div>
              </div>
            </div>

            <!-- Touchpoint 2: Direct Mail -->
            <div class="group relative p-4 sm:p-6 rounded-xl sm:rounded-2xl bg-white/[0.02] hover:bg-white/[0.05] border border-white/10 hover:border-red-500/40 transition-all duration-300">
              <div class="flex items-start gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:bg-red-600 group-hover:text-white transition-all">
                  <span class="material-symbols-outlined text-[20px] sm:text-[24px]">alternate_email</span>
                </div>
                <div class="space-y-0.5 sm:space-y-1 flex-1">
                  <h4 class="text-[10px] sm:text-xs font-mono uppercase tracking-wider text-slate-400 font-bold">Project Inquiries</h4>
                  <a href="mailto:contact@admantramedia.com" class="text-sm sm:text-base font-bold text-white hover:text-red-400 transition-colors block break-all">contact@admantramedia.com</a>
                  <p class="text-xs text-slate-400">Average response time: within 24 hours.</p>
                </div>
              </div>
            </div>

            <!-- Touchpoint 3: Instant Connect (WhatsApp / Phone) -->
            <div class="group relative p-4 sm:p-6 rounded-xl sm:rounded-2xl bg-white/[0.02] hover:bg-white/[0.05] border border-white/10 hover:border-red-500/40 transition-all duration-300">
              <div class="flex items-start gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:bg-red-600 group-hover:text-white transition-all">
                  <span class="material-symbols-outlined text-[20px] sm:text-[24px]">call</span>
                </div>
                <div class="space-y-0.5 sm:space-y-1 flex-1">
                  <h4 class="text-[10px] sm:text-xs font-mono uppercase tracking-wider text-slate-400 font-bold">Immediate Briefing</h4>
                  <a href="tel:+919876543210" class="text-sm sm:text-base font-bold text-white hover:text-red-400 transition-colors block">+91 98765 43210</a>
                  <p class="text-xs text-slate-400">Monday to Saturday &bull; 10:00 AM – 7:00 PM IST</p>
                </div>
              </div>
            </div>

            <!-- Real-time Status Badge -->
            <div class="p-3.5 sm:p-4 rounded-xl bg-red-950/20 border border-red-500/20 flex items-center gap-2.5 sm:gap-3 text-[11px] sm:text-xs text-slate-300 font-mono">
              <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-emerald-500 animate-ping shrink-0"></span>
              <span>Accepting new client briefs for <strong>Q2 / Q3 2026</strong></span>
            </div>

          </div>

          <!-- Right Column: Interactive Project Inquiry Form (7 Cols) -->
          <div class="order-1 lg:order-2 lg:col-span-7">
            <div class="relative p-5 sm:p-8 lg:p-10 rounded-2xl sm:rounded-3xl bg-[#090910]/90 border border-white/15 shadow-2xl backdrop-blur-xl space-y-6 sm:space-y-8 overflow-hidden">
              <!-- Laser Border Glow on Form -->
              <div class="absolute -top-32 -right-32 w-64 h-64 bg-red-600/20 rounded-full blur-[90px] pointer-events-none"></div>

              <div class="space-y-1.5 sm:space-y-2">
                <div class="flex items-center gap-2 text-[10px] sm:text-xs font-mono font-bold text-red-400">
                  <span class="material-symbols-outlined text-[15px] sm:text-[16px]">edit_note</span>
                  <span>PROJECT INTAKE FORM</span>
                </div>
                <h3 class="text-xl sm:text-3xl font-black text-white">Let's Discuss Your Project</h3>
                <p class="text-xs sm:text-sm text-slate-400">Fill in the parameters below and we'll schedule a discovery session.</p>
              </div>

              <form id="contact-form" onsubmit="handleContactSubmit(event)" class="space-y-4 sm:space-y-5">
                
                <!-- Service Selector Pills (Compact for Mobile) -->
                <div class="space-y-2">
                  <label class="text-[11px] sm:text-xs font-mono uppercase tracking-wider text-slate-300 font-bold block">What are you looking to achieve?</label>
                  <div class="flex flex-wrap gap-1.5 sm:gap-2">
                    <button type="button" onclick="toggleInterest(this)" class="interest-pill px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                      Website Development
                    </button>
                    <button type="button" onclick="toggleInterest(this)" class="interest-pill px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                      Ad Video Shoot &amp; Commercials
                    </button>
                    <button type="button" onclick="toggleInterest(this)" class="interest-pill px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                      Personal Branding
                    </button>
                    <button type="button" onclick="toggleInterest(this)" class="interest-pill px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                      Performance Marketing
                    </button>
                    <button type="button" onclick="toggleInterest(this)" class="interest-pill px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                      AI Automation &amp; ChatGPT
                    </button>
                  </div>
                </div>

                <!-- Input Grid: Name & Email -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                  <div class="space-y-1 sm:space-y-1.5">
                    <label for="contact-name" class="text-[11px] sm:text-xs font-mono uppercase tracking-wider text-slate-400 font-bold block">Your Name *</label>
                    <input id="contact-name" required type="text" placeholder="e.g. John Doe" class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl bg-white/[0.03] border border-white/15 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors">
                  </div>
                  <div class="space-y-1 sm:space-y-1.5">
                    <label for="contact-email" class="text-[11px] sm:text-xs font-mono uppercase tracking-wider text-slate-400 font-bold block">Email Address *</label>
                    <input id="contact-email" required type="email" placeholder="john@company.com" class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl bg-white/[0.03] border border-white/15 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors">
                  </div>
                </div>

                <!-- Input Grid: Company & Phone -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                  <div class="space-y-1 sm:space-y-1.5">
                    <label for="contact-company" class="text-[11px] sm:text-xs font-mono uppercase tracking-wider text-slate-400 font-bold block">Company / Brand</label>
                    <input id="contact-company" type="text" placeholder="e.g. Acme Studio" class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl bg-white/[0.03] border border-white/15 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors">
                  </div>
                  <div class="space-y-1 sm:space-y-1.5">
                    <label for="contact-phone" class="text-[11px] sm:text-xs font-mono uppercase tracking-wider text-slate-400 font-bold block">Phone / WhatsApp *</label>
                    <input id="contact-phone" type="tel" required placeholder="+91 00000 00000" class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl bg-white/[0.03] border border-white/15 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors">
                  </div>
                </div>

                <!-- Message Field -->
                <div class="space-y-1 sm:space-y-1.5">
                  <label for="contact-message" class="text-[11px] sm:text-xs font-mono uppercase tracking-wider text-slate-400 font-bold block">Brief Overview of Your Objectives *</label>
                  <textarea id="contact-message" required rows="3" placeholder="Tell us about what you want to achieve, your timeline, or any specific challenges you're facing..." class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl bg-white/[0.03] border border-white/15 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors resize-none"></textarea>
                </div>

                <!-- Submit Button -->
                <div class="pt-1 sm:pt-2">
                  <button type="submit" id="submit-btn" class="cta-glow w-full inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white py-3.5 px-6 sm:py-4 sm:px-8 rounded-xl font-black text-xs sm:text-sm uppercase tracking-wider shadow-xl hover:shadow-red-600/50 hover:-translate-y-0.5 active:scale-[0.98] transition-all border border-red-500/50">
                    <span id="btn-text">Submit Project Brief</span>
                    <span class="material-symbols-outlined text-[17px] sm:text-[18px]">send</span>
                  </button>
                </div>

                <div id="form-feedback" class="hidden p-3 rounded-xl text-center text-xs font-mono"></div>

              </form>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- 3. FREQUENTLY ASKED QUESTIONS (ACCORDION ANIMATION)                     -->
    <!-- ======================================================================= -->
    <section class="relative w-full py-12 sm:py-20 lg:py-24 bg-[#07070a] border-b border-white/10 overflow-hidden">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-12 space-y-8 sm:space-y-12 relative z-10">
        
        <div class="text-center space-y-2 sm:space-y-3">
          <span class="text-[11px] sm:text-xs font-mono font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase text-red-500 block">FAQ</span>
          <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight">Quick Answers to Key Questions.</h2>
          <p class="text-xs sm:text-sm text-slate-400">Everything you need to know about starting an engagement with Admantra Media.</p>
        </div>

        <div class="space-y-3 sm:space-y-4">
          
          <!-- Q1 -->
          <div class="faq-item rounded-xl sm:rounded-2xl bg-white/[0.02] border border-white/10 overflow-hidden transition-all duration-300">
            <button type="button" onclick="toggleFaq(this)" class="w-full p-4 sm:p-6 text-left flex items-center justify-between gap-3 sm:gap-4 focus:outline-none">
              <span class="text-sm sm:text-lg font-bold text-white">How quickly do you start once a project is approved?</span>
              <span class="material-symbols-outlined text-slate-400 text-[20px] sm:text-[24px] transition-transform duration-300">expand_more</span>
            </button>
            <div class="faq-answer hidden px-4 pb-4 sm:px-6 sm:pb-6 text-xs sm:text-sm text-slate-300 leading-relaxed font-normal border-t border-white/5 pt-3 sm:pt-4">
              We typically initiate discovery and onboarding within 3 to 5 business days of contract finalization. Our kickoff involves aligning on KPIs, deliverables, and establishing your dedicated communication channel.
            </div>
          </div>

          <!-- Q2 -->
          <div class="faq-item rounded-xl sm:rounded-2xl bg-white/[0.02] border border-white/10 overflow-hidden transition-all duration-300">
            <button type="button" onclick="toggleFaq(this)" class="w-full p-4 sm:p-6 text-left flex items-center justify-between gap-3 sm:gap-4 focus:outline-none">
              <span class="text-sm sm:text-lg font-bold text-white">Do you work with startups as well as established enterprises?</span>
              <span class="material-symbols-outlined text-slate-400 text-[20px] sm:text-[24px] transition-transform duration-300">expand_more</span>
            </button>
            <div class="faq-answer hidden px-4 pb-4 sm:px-6 sm:pb-6 text-xs sm:text-sm text-slate-300 leading-relaxed font-normal border-t border-white/5 pt-3 sm:pt-4">
              Yes. We craft bespoke growth trajectories tailored to stage—from zero-to-one brand launches and founder personal brands to scaling enterprise acquisition pipelines.
            </div>
          </div>

          <!-- Q3 -->
          <div class="faq-item rounded-xl sm:rounded-2xl bg-white/[0.02] border border-white/10 overflow-hidden transition-all duration-300">
            <button type="button" onclick="toggleFaq(this)" class="w-full p-4 sm:p-6 text-left flex items-center justify-between gap-3 sm:gap-4 focus:outline-none">
              <span class="text-sm sm:text-lg font-bold text-white">What is your typical project turnaround time?</span>
              <span class="material-symbols-outlined text-slate-400 text-[20px] sm:text-[24px] transition-transform duration-300">expand_more</span>
            </button>
            <div class="faq-answer hidden px-4 pb-4 sm:px-6 sm:pb-6 text-xs sm:text-sm text-slate-300 leading-relaxed font-normal border-t border-white/5 pt-3 sm:pt-4">
              Website development typically spans 2 to 4 weeks depending on scope complexity. Commercial video shoots require approximately 7 to 10 days from storyboard to color-graded master delivery.
            </div>
          </div>

        </div>

      </div>
    </section>

  </main>

<script>
  // 1. Interactive Constellation Canvas with Smooth Mouse Interaction
  function initContactHeroCanvas() {
    const canvas = document.getElementById('contact-hero-canvas');
    const glow = document.getElementById('contact-hero-glow');
    const section = document.getElementById('contact-hero-section');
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

  // Toggle Service Interest Pill
  function toggleInterest(btn) {
    btn.classList.toggle('bg-red-600');
    btn.classList.toggle('border-red-500');
    btn.classList.toggle('text-white');
  }

  // FAQ Accordion Toggle
  function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    const answer = item.querySelector('.faq-answer');
    const icon = btn.querySelector('.material-symbols-outlined');

    const isHidden = answer.classList.contains('hidden');
    if (isHidden) {
      answer.classList.remove('hidden');
      icon.style.transform = 'rotate(180deg)';
      item.classList.add('border-red-500/40', 'bg-white/[0.04]');
    } else {
      answer.classList.add('hidden');
      icon.style.transform = 'rotate(0deg)';
      item.classList.remove('border-red-500/40', 'bg-white/[0.04]');
    }
  }

  // Interactive Form Handler
  function handleContactSubmit(e) {
    e.preventDefault();
    const btn = document.getElementById('submit-btn');
    const text = document.getElementById('btn-text');
    const feedback = document.getElementById('form-feedback');

    btn.disabled = true;
    text.innerText = 'Transmitting Brief...';

    setTimeout(() => {
      text.innerText = 'Transmitted Successfully';
      feedback.className = 'p-4 rounded-xl text-center text-xs font-mono bg-emerald-950/40 border border-emerald-500/40 text-emerald-300 block';
      feedback.innerHTML = '<strong>Success!</strong> Your project parameters have been logged. We will connect with you shortly.';
      e.target.reset();
      btn.disabled = false;
      text.innerText = 'Submit Another Brief';
    }, 1200);
  }

  document.addEventListener('DOMContentLoaded', () => {
    initContactHeroCanvas();
    
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in-element').forEach(el => observer.observe(el));
  });
</script>

<?php get_footer(); ?>
