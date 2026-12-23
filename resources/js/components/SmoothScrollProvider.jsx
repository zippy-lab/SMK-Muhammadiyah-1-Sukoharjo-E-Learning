import React, { createContext, useContext, useEffect, useRef } from 'react';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

// Register GSAP ScrollTrigger plugin
gsap.registerPlugin(ScrollTrigger);

const SmoothScrollContext = createContext(null);

export const useSmoothScroll = () => useContext(SmoothScrollContext);

/**
 * SmoothScrollProvider
 * Menginisialisasi Lenis smooth scrolling dan menyinkronkannya dengan GSAP ScrollTrigger ticker.
 * Menyediakan cleanup yang aman dan mendukung atribut `data-lenis-prevent`.
 */
export default function SmoothScrollProvider({ children }) {
  const lenisRef = useRef(null);

  useEffect(() => {
    // Hormati pengaturan prefers-reduced-motion pengguna
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
      // Tidak aktifkan smooth scroll jika pengguna meminta reduced motion
      return;
    }

    // Inisialisasi Lenis dengan konfigurasi optimal
    const lenis = new Lenis({
      lerp: 0.08,
      duration: 1.1,
      smoothWheel: true,
      wheelMultiplier: 1.0,
      touchMultiplier: 1.5,
    });
    lenisRef.current = lenis;

    // Sinkronkan event scroll Lenis ke ScrollTrigger
    const handleScroll = () => {
      ScrollTrigger.update();
    };
    lenis.on('scroll', handleScroll);

    // Jalankan Lenis RAF di dalam GSAP Ticker agar waktu & posisi selalu selaras
    const tickerCallback = (time) => {
      lenis.raf(time * 1000);
    };
    gsap.ticker.add(tickerCallback);
    gsap.ticker.lagSmoothing(0);

    // Expose lenis ke window untuk kemudahan pemanggilan refresh eksternal
    window.__LENIS__ = lenis;
    window.__SCROLL_TRIGGER__ = ScrollTrigger;

    // Cleanup wajib saat unmount
    return () => {
      gsap.ticker.remove(tickerCallback);
      lenis.off('scroll', handleScroll);
      lenis.destroy();
      lenisRef.current = null;
      delete window.__LENIS__;
    };
  }, []);

  return (
    <SmoothScrollContext.Provider value={lenisRef.current}>
      {children}
    </SmoothScrollContext.Provider>
  );
}
