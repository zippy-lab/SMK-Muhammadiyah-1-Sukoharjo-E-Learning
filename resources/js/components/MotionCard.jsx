import React from 'react';
import { motion } from 'motion/react';

/**
 * MotionCard Component
 * Wrapper animasi scroll entrance, hover, dan tap menggunakan Motion.
 * Terpisah dari GSAP untuk mencegah konflik animasi.
 */
export default function MotionCard({
  children,
  className = '',
  delay = 0,
  hoverable = true,
  onClick,
  ...props
}) {
  const prefersReducedMotion =
    typeof window !== 'undefined' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const animationProps = prefersReducedMotion
    ? {}
    : {
        initial: { opacity: 0, y: 24, scale: 0.98 },
        whileInView: { opacity: 1, y: 0, scale: 1 },
        viewport: { once: true, amount: 0.15 },
        transition: { duration: 0.45, delay, ease: [0.22, 1, 0.36, 1] },
        ...(hoverable
          ? {
              whileHover: {
                y: -4,
                scale: 1.01,
                transition: { type: 'spring', stiffness: 380, damping: 24 },
              },
              whileTap: { scale: 0.99 },
            }
          : {}),
      };

  return (
    <motion.div
      className={className}
      onClick={onClick}
      {...animationProps}
      {...props}
    >
      {children}
    </motion.div>
  );
}
