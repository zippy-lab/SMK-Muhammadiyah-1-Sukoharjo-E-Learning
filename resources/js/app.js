import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { motion, AnimatePresence } from 'motion/react';

import SmoothScrollProvider, { useSmoothScroll } from './components/SmoothScrollProvider';
import AnimatedHeading from './components/AnimatedHeading';
import MotionCard from './components/MotionCard';

// Daftarkan ScrollTrigger plugin secara global
gsap.registerPlugin(ScrollTrigger);

// Ekspos ke global window untuk kemudahan pemakaian di seluruh view Blade & React script
window.Lenis = Lenis;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.Motion = { motion, AnimatePresence };
window.SmoothScrollProvider = SmoothScrollProvider;
window.useSmoothScroll = useSmoothScroll;
window.AnimatedHeading = AnimatedHeading;
window.MotionCard = MotionCard;

/**
 * Inisialisasi otomatis Lenis + GSAP ScrollTrigger secara global
 * jika halaman tidak menggunakan SmoothScrollProvider React secara eksplisit.
 */
function initGlobalSmoothScroll() {
  // Cek prefers-reduced-motion
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return null;
  }

  // Hindari inisialisasi ganda
  if (window.__GLOBAL_LENIS__) {
    return window.__GLOBAL_LENIS__;
  }

  const lenis = new Lenis({
    lerp: 0.12,
    duration: 0.8,
    smoothWheel: true,
    wheelMultiplier: 1.1,
    touchMultiplier: 1.5,
  });

  window.__GLOBAL_LENIS__ = lenis;

  // Sinkronkan event scroll ke ScrollTrigger
  lenis.on('scroll', () => {
    ScrollTrigger.update();
  });

  // Ticker GSAP yang terintegrasi
  const onTicker = (time) => {
    lenis.raf(time * 1000);
  };
  gsap.ticker.add(onTicker);
  gsap.ticker.lagSmoothing(0);

  // Helper untuk refresh trigger saat konten dinamis berganti
  window.refreshScrollAnimations = () => {
    ScrollTrigger.refresh();
  };

  // Otomatis proteksi semua elemen modal dan rich text editor agar tidak terganggu Lenis
  const attachLenisPrevent = () => {
    const scrollableElements = document.querySelectorAll(
      '[role="dialog"], .modal, [class*="fixed inset-0"], [contenteditable="true"], .overflow-y-auto, [data-editor]'
    );
    scrollableElements.forEach((el) => {
      if (!el.hasAttribute('data-lenis-prevent')) {
        el.setAttribute('data-lenis-prevent', 'true');
      }
    });
  };

  // Jalankan saat load dan observasi perubahan DOM untuk modal dinamis
  attachLenisPrevent();
  const observer = new MutationObserver(() => {
    attachLenisPrevent();
  });
  observer.observe(document.body, { childList: true, subtree: true });

  return lenis;
}

// Inisialisasi setelah DOM siap
if (typeof window !== 'undefined') {
  document.addEventListener('DOMContentLoaded', () => {
    initGlobalSmoothScroll();
  });
}

export {
  SmoothScrollProvider,
  useSmoothScroll,
  AnimatedHeading,
  MotionCard,
  initGlobalSmoothScroll,
};
