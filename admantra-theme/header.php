<?php
/**
 * Header template for Admantra Media
 *
 * @package Admantra
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://lh3.googleusercontent.com">
  <link rel="dns-prefetch" href="https://lh3.googleusercontent.com">
  <link rel="preconnect" href="https://images.unsplash.com">
  <link rel="dns-prefetch" href="https://images.unsplash.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#dc2626",
            "primary-container": "#ef4444",
            "secondary": "#991b1b",
            "secondary-container": "#b91c1c",
            "surface": "#07070a",
            "background": "#07070a",
            "on-surface": "#ffffff",
            "on-background": "#ffffff",
            "on-surface-variant": "#a1a1aa",
            "outline-variant": "rgba(255, 255, 255, 0.12)",
            "surface-container-lowest": "#050508",
            "surface-container-low": "#0b0c10",
            "surface-container": "#111217",
            "surface-container-high": "#1a1b23",
            "surface-container-highest": "#242530"
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            body: ['"Plus Jakarta Sans"', 'sans-serif']
          }
        }
      }
    }
  </script>
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#07070a] text-white font-sans antialiased selection:bg-red-600 selection:text-white' ); ?>>
<?php wp_body_open(); ?>

<!-- Navigation Header (Minimal Obsidian & Crimson Layout with Slide-Out Drawer) -->
<header id="main-header" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-[#07070a]/60 backdrop-blur-md border-b border-white/5">
  <div class="relative h-16 sm:h-20 max-w-7xl mx-auto px-3 sm:px-6 lg:px-12 flex items-center justify-between">
    <!-- Left: Menu Button -->
    <div class="flex items-center justify-start z-10">
      <button id="menu-toggle-btn" onclick="toggleDrawer(true)" class="flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-xl text-white bg-white/10 hover:bg-white/15 border border-white/15 backdrop-blur-md transition-all duration-200 active:scale-95 focus:outline-none" aria-label="Open Navigation Menu">
        <span class="material-symbols-outlined text-[18px] sm:text-[22px]">menu</span>
        <span class="text-xs sm:text-sm font-semibold tracking-wide hidden sm:inline">Menu</span>
      </button>
    </div>

    <!-- Center: Brand Logo (Guaranteed Absolute Center on All Devices) -->
    <div class="absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 flex items-center justify-center pointer-events-auto z-10">
      <a class="flex items-center gap-2.5 sm:gap-3 group transition-transform duration-300 hover:scale-105" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <img alt="Admantra Media Logo" class="h-6 sm:h-9 md:h-10 w-auto object-contain transition-transform duration-300 max-w-[120px] sm:max-w-none" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-dark-mode.png">
      </a>
    </div>

    <!-- Right: CTA Button -->
    <div class="flex items-center justify-end z-10">
      <a class="cta-glow inline-flex items-center gap-1 sm:gap-2 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white px-2.5 sm:px-5 py-1.5 sm:py-2.5 rounded-xl font-bold text-[11px] sm:text-sm shadow-lg hover:shadow-red-600/40 hover:-translate-y-0.5 active:scale-95 transition-all group shrink-0 border border-red-500/50" href="<?php echo esc_url( home_url( '/contact.html' ) ); ?>">
        <span class="hidden sm:inline">Let's Grow Together</span>
        <span class="sm:hidden text-[10px]">Connect</span>
        <span class="material-symbols-outlined text-[13px] sm:text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
      </a>
    </div>
  </div>
</header>

<!-- Slide-Out Side Navigation Drawer & Backdrop Overlay -->
<div id="side-drawer-backdrop" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[100] opacity-0 pointer-events-none transition-opacity duration-300" onclick="toggleDrawer(false)"></div>

<aside id="side-drawer" class="fixed top-0 bottom-0 left-0 w-80 sm:w-96 max-w-[88vw] bg-[#09090e] border-r border-white/10 text-white z-[110] shadow-2xl flex flex-col justify-between -translate-x-full transition-transform duration-300 ease-in-out" aria-label="Side Navigation Drawer">
  <!-- Drawer Header -->
  <div class="h-20 px-6 border-b border-white/10 flex items-center justify-between shrink-0 bg-[#06060a]/70">
    <div class="flex items-center gap-2.5">
      <img alt="Admantra Media Logo" class="h-8 w-auto object-contain" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-dark-mode.png">
    </div>
    <button onclick="toggleDrawer(false)" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 transition-colors focus:outline-none" aria-label="Close menu">
      <span class="material-symbols-outlined text-[24px]">close</span>
    </button>
  </div>

  <!-- Drawer Links -->
  <nav class="flex-1 overflow-y-auto px-5 py-5 space-y-2 text-sm font-semibold custom-scrollbar">
    <!-- 1. Home -->
    <a onclick="toggleDrawer(false)" href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl text-white hover:text-red-400 hover:bg-white/5 transition-all group">
      <span class="flex items-center gap-3">
        <span class="material-symbols-outlined text-[20px] text-red-500">home</span>
        <span>Home</span>
      </span>
      <span class="material-symbols-outlined text-[16px] text-white/30 group-hover:text-red-400 group-hover:translate-x-0.5 transition-all">chevron_right</span>
    </a>

    <!-- 2. About -->
    <a onclick="toggleDrawer(false)" href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl text-white hover:text-red-400 hover:bg-white/5 transition-all group">
      <span class="flex items-center gap-3">
        <span class="material-symbols-outlined text-[20px] text-red-500">info</span>
        <span>About</span>
      </span>
      <span class="material-symbols-outlined text-[16px] text-white/30 group-hover:text-red-400 group-hover:translate-x-0.5 transition-all">chevron_right</span>
    </a>

    <!-- 3. Services -->
    <a onclick="toggleDrawer(false)" href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl text-white hover:text-red-400 hover:bg-white/5 transition-all group">
      <span class="flex items-center gap-3">
        <span class="material-symbols-outlined text-[20px] text-red-500">bolt</span>
        <span>Services</span>
      </span>
      <span class="material-symbols-outlined text-[16px] text-white/30 group-hover:text-red-400 group-hover:translate-x-0.5 transition-all">chevron_right</span>
    </a>

    <!-- 4. Portfolio -->
    <a onclick="toggleDrawer(false)" href="<?php echo esc_url( home_url( '/portfolio' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl text-white hover:text-red-400 hover:bg-white/5 transition-all group">
      <span class="flex items-center gap-3">
        <span class="material-symbols-outlined text-[20px] text-red-500">diamond</span>
        <span>Portfolio</span>
      </span>
      <span class="material-symbols-outlined text-[16px] text-white/30 group-hover:text-red-400 group-hover:translate-x-0.5 transition-all">chevron_right</span>
    </a>

    <!-- 5. Contact -->
    <a onclick="toggleDrawer(false)" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="flex items-center justify-between px-4 py-3 rounded-xl text-white hover:text-red-400 hover:bg-white/5 transition-all group">
      <span class="flex items-center gap-3">
        <span class="material-symbols-outlined text-[20px] text-red-500">mail</span>
        <span>Contact</span>
      </span>
      <span class="material-symbols-outlined text-[16px] text-white/30 group-hover:text-red-400 group-hover:translate-x-0.5 transition-all">chevron_right</span>
    </a>
  </nav>

  <!-- Drawer Footer CTA -->
  <div class="p-5 border-t border-white/10 bg-[#06060a]/90 space-y-3 shrink-0">
    <div class="flex items-center justify-between text-xs text-slate-400 font-mono">
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>Partner Ingestion Open</span>
      <span class="text-red-400 font-semibold">2026</span>
    </div>
    <a onclick="toggleDrawer(false)" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="flex items-center justify-center gap-2 w-full py-3.5 px-4 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-red-600 via-rose-600 to-red-700 hover:from-red-500 hover:to-rose-500 shadow-lg shadow-red-600/30 active:scale-[0.98] transition-all">
      <span>Contact / Let's Grow Together</span>
      <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
    </a>
  </div>
</aside>
