<!-- ========================================================================= -->
<!-- SMK MUTUHARJO ANIMATION ENGINE: LENIS + GSAP + SCROLLTRIGGER + MOTION     -->
<!-- ========================================================================= -->
<link rel="icon" type="image/png" href="/images/logo-smk-mutuharjo.png?v=2">
<link rel="shortcut icon" type="image/png" href="/images/logo-smk-mutuharjo.png?v=2">
<style>
  html, body {
    overflow-x: clip;
    max-width: 100%;
  }
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }
</style>
<!-- GSAP & ScrollTrigger UMD -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<!-- Lenis Smooth Scroll UMD -->
<script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

<script>
(function() {
  // 1. Inisialisasi GSAP ScrollTrigger
  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
  }

  // 2. Proteksi prefers-reduced-motion
  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) return;

  // 3. Singleton Lenis Smooth Scroll (dapat dinonaktifkan pada halaman panel admin via window.__DISABLE_LENIS__)
  if (!window.__DISABLE_LENIS__ && !window.__GLOBAL_LENIS__ && typeof Lenis !== 'undefined') {
    var lenis = new Lenis({
      lerp: 0.12,
      duration: 0.8,
      smoothWheel: true,
      wheelMultiplier: 1.1,
      touchMultiplier: 1.5,
    });
    window.__GLOBAL_LENIS__ = lenis;

    // Sinkronkan ke ScrollTrigger
    lenis.on('scroll', function() {
      if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.update();
    });

    if (typeof gsap !== 'undefined') {
      var tickerFn = function(time) {
        lenis.raf(time * 1000);
      };
      gsap.ticker.add(tickerFn);
      gsap.ticker.lagSmoothing(0);
    }

    // Helper global untuk navigasi / pergantian tab
    window.resetLenisScroll = function() {
      if (window.__GLOBAL_LENIS__) {
        window.__GLOBAL_LENIS__.scrollTo(0, { immediate: true });
      }
      if (typeof ScrollTrigger !== 'undefined') {
        ScrollTrigger.refresh();
      }
    };
  }

  // 4. Proteksi otomatis data-lenis-prevent pada semua modal, dropdown, dan rich text editor
  function applyLenisPrevent() {
    var selectors = [
      '[role="dialog"]',
      '.modal',
      '[class*="fixed inset-0"]',
      '[contenteditable="true"]',
      '.overflow-y-auto',
      '[data-editor]',
      'aside'
    ];
    var elements = document.querySelectorAll(selectors.join(', '));
    for (var i = 0; i < elements.length; i++) {
      if (!elements[i].hasAttribute('data-lenis-prevent')) {
        elements[i].setAttribute('data-lenis-prevent', 'true');
      }
    }
  }

  var resizeTimer = null;
  function scheduleLenisResize() {
    if (!window.__GLOBAL_LENIS__) return;
    if (resizeTimer) clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
      if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.resize === 'function') {
        window.__GLOBAL_LENIS__.resize();
      }
      if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
    }, 120);
  }

  function startObserver() {
    applyLenisPrevent();
    scheduleLenisResize();
    if (typeof MutationObserver !== 'undefined' && document.body) {
      var observer = new MutationObserver(function() {
        applyLenisPrevent();
        scheduleLenisResize();
      });
      observer.observe(document.body, { childList: true, subtree: true });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startObserver);
  } else {
    startObserver();
  }
})();
</script>

<script type="text/babel">
// =========================================================================
// REUSABLE ANIMATED HEADING (GSAP per kata) & MOTION CARD FOR REACT BABEL
// =========================================================================
window.AnimatedHeading = function AnimatedHeading({ text = '', as = 'h2', className = '', delay = 0, ...props }) {
  const Comp = as;
  const headingRef = React.useRef(null);

  React.useEffect(() => {
    if (!headingRef.current || !text) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const words = headingRef.current.querySelectorAll('.word-inner');
    if (words.length === 0) return;

    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
      gsap.fromTo(
        words,
        { yPercent: 110, opacity: 0, rotateZ: 2 },
        {
          yPercent: 0,
          opacity: 1,
          rotateZ: 0,
          duration: 0.7,
          delay: delay,
          ease: 'power3.out',
          stagger: 0.05,
          scrollTrigger: {
            trigger: headingRef.current,
            start: 'top 92%',
            toggleActions: 'play none none none',
            once: true,
          }
        }
      );
    } else {
      words.forEach(w => { w.style.opacity = '1'; w.style.transform = 'none'; });
    }
  }, [text, delay]);

  const words = text ? text.split(' ') : [];

  const isInline = as === 'span';
  const defaultDisplay = isInline ? 'inline-block' : 'block w-full';

  return (
    <Comp ref={headingRef} className={`${defaultDisplay} leading-tight select-text ${className}`} {...props}>
      {words.map((w, i) => (
        <span key={`${w}-${i}`} className="inline-block overflow-hidden align-top mr-[0.28em] pb-[0.08em]">
          <span className="word-inner inline-block will-change-transform">{w}</span>
        </span>
      ))}
    </Comp>
  );
};

window.MotionCard = function MotionCard({ children, className = '', delay = 0, hoverable = true, onClick, ...props }) {
  const cardRef = React.useRef(null);

  React.useEffect(() => {
    if (!cardRef.current) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
      gsap.fromTo(
        cardRef.current,
        { opacity: 0, y: 30 },
        {
          opacity: 1,
          y: 0,
          duration: 0.6,
          delay: delay,
          ease: 'power2.out',
          scrollTrigger: {
            trigger: cardRef.current,
            start: 'top 92%',
            toggleActions: 'play none none none',
            once: true,
          }
        }
      );
    } else {
      cardRef.current.style.opacity = '1';
    }
  }, [delay]);

  return (
    <div
      ref={cardRef}
      className={`${className} ${
        hoverable
          ? 'transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-lg active:scale-[0.99]'
          : ''
      }`}
      onClick={onClick}
      {...props}
    >
      {children}
    </div>
  );
};
</script>
