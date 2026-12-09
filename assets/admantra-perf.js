/**
 * ADmantra Performance & Adaptive Animation Lifecycle Helper
 * Preserves visual identity while adapting particle density, DPR, and frame lifecycle.
 */
(function (window) {
  'use strict';

  function detectPerformanceProfile() {
    var reducedMotion = false;
    try {
      reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    } catch (e) {}

    if (reducedMotion) {
      return {
        tier: 'lightweight',
        reducedMotion: true,
        dprCap: 1,
        heroParticles: 18,
        nexusParticles: 16,
        luxuryDust: 20,
        luxuryRibbons: 3,
        enableMouseTracking: false,
        frameIntervalMs: 33 // ~30fps
      };
    }

    var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    var saveData = !!(conn && conn.saveData);
    var effectiveType = conn && conn.effectiveType ? conn.effectiveType : '';
    var slowNet = effectiveType === 'slow-2g' || effectiveType === '2g';

    var mem = typeof navigator.deviceMemory === 'number' ? navigator.deviceMemory : null;
    var cores = typeof navigator.hardwareConcurrency === 'number' ? navigator.hardwareConcurrency : null;

    if (saveData || slowNet || (mem !== null && mem <= 2) || (cores !== null && cores <= 2)) {
      return {
        tier: 'lightweight',
        reducedMotion: false,
        dprCap: 1,
        heroParticles: 22,
        nexusParticles: 20,
        luxuryDust: 24,
        luxuryRibbons: 3,
        enableMouseTracking: false,
        frameIntervalMs: 33 // ~30fps
      };
    }

    if ((mem !== null && mem <= 4) || (cores !== null && cores <= 4) || effectiveType === '3g') {
      return {
        tier: 'balanced',
        reducedMotion: false,
        dprCap: 1.5,
        heroParticles: 34,
        nexusParticles: 32,
        luxuryDust: 38,
        luxuryRibbons: 4,
        enableMouseTracking: true,
        frameIntervalMs: 0 // native rAF
      };
    }

    return {
      tier: 'premium',
      reducedMotion: false,
      dprCap: 2,
      heroParticles: 50,
      nexusParticles: 45,
      luxuryDust: 55,
      luxuryRibbons: 5,
      enableMouseTracking: true,
      frameIntervalMs: 0 // native rAF
    };
  }

  function getCappedDpr(profile) {
    var dpr = window.devicePixelRatio || 1;
    return Math.min(dpr, (profile && profile.dprCap) || 2);
  }

  function debounce(fn, wait) {
    var timer = null;
    return function () {
      var args = arguments;
      var ctx = this;
      if (timer) clearTimeout(timer);
      timer = setTimeout(function () {
        fn.apply(ctx, args);
      }, wait || 150);
    };
  }

  /**
   * Manages IntersectionObserver + document.visibilitychange for a Canvas.
   * Ensures only one animation loop runs and pauses when offscreen or hidden.
   */
  function attachCanvasLifecycle(canvas, startFn, stopFn) {
    if (!canvas) return;
    var isVisible = true;
    var isTabActive = !document.hidden;

    function sync() {
      if (isVisible && isTabActive) {
        startFn();
      } else {
        stopFn();
      }
    }

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        for (var i = 0; i < entries.length; i++) {
          if (entries[i].target === canvas) {
            isVisible = entries[i].isIntersecting;
            sync();
          }
        }
      }, { rootMargin: '100px 0px' });
      observer.observe(canvas);
    }

    document.addEventListener('visibilitychange', function () {
      isTabActive = !document.hidden;
      sync();
    });

    sync();
  }

  var detectedProfile = detectPerformanceProfile();
  if (detectedProfile.tier === 'lightweight') {
    document.documentElement.classList.add('low-power');
  }

  window.AdmantraPerf = {
    profile: detectedProfile,
    getCappedDpr: getCappedDpr,
    debounce: debounce,
    attachCanvasLifecycle: attachCanvasLifecycle
  };
})(window);
