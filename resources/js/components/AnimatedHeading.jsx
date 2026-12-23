import React, { useRef, useEffect } from 'react';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * AnimatedHeading Component
 * Menganimasikan teks judul per kata menggunakan GSAP + ScrollTrigger.
 * Mendukung tag 'h1', 'h2', 'h3' dan prefers-reduced-motion.
 */
export default function AnimatedHeading({
  text = '',
  as = 'h2',
  className = '',
  delay = 0,
  ...props
}) {
  const containerRef = useRef(null);
  const Component = as;

  useEffect(() => {
    if (!containerRef.current || !text) return;

    // Pengecekan prefers-reduced-motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    // Gunakan gsap.context untuk isolasi dan pembersihan memori otomatis
    const ctx = gsap.context(() => {
      const words = containerRef.current.querySelectorAll('.word-inner');
      if (words.length === 0) return;

      gsap.from(words, {
        yPercent: 110,
        opacity: 0,
        rotateZ: 1.5,
        duration: 0.7,
        delay: delay,
        ease: 'power3.out',
        stagger: 0.06,
        scrollTrigger: {
          trigger: containerRef.current,
          start: 'top 88%',
          toggleActions: 'play none none none',
          once: true,
        },
      });
    }, containerRef);

    return () => {
      ctx.revert();
    };
  }, [text, delay]);

  const words = text ? text.split(' ') : [];

  const isInline = as === 'span';
  const defaultDisplay = isInline ? 'inline-block' : 'block';

  return (
    <Component
      ref={containerRef}
      className={`${defaultDisplay} leading-tight select-text ${className}`}
      {...props}
    >
      {words.map((word, idx) => (
        <span
          key={`${word}-${idx}`}
          className="inline-block overflow-hidden align-top mr-[0.28em] pb-[0.08em]"
        >
          <span className="word-inner inline-block will-change-transform">
            {word}
          </span>
        </span>
      ))}
    </Component>
  );
}
