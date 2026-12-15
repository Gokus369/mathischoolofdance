"use client";

import { useEffect } from "react";

/** Fade-up reveal for .reveal / .frame-img elements and gentle parallax for .parallax. */
export default function Effects() {
  useEffect(() => {
    const io = new IntersectionObserver(
      entries => entries.forEach(en => {
        if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); }
      }),
      { threshold: 0.15, rootMargin: "0px 0px -6% 0px" }
    );
    document.querySelectorAll(".reveal, .frame-img").forEach(el => io.observe(el));

    const pEls = [...document.querySelectorAll<HTMLElement>(".parallax")];
    const parallax = () => {
      const vh = window.innerHeight;
      pEls.forEach(el => {
        const r = el.parentElement!.getBoundingClientRect();
        if (r.bottom < 0 || r.top > vh) return;
        const c = r.top + r.height / 2 - vh / 2;
        el.style.transform = `translateY(${-c * Number(el.dataset.speed)}px)`;
      });
    };
    parallax();
    window.addEventListener("scroll", parallax, { passive: true });
    return () => { io.disconnect(); window.removeEventListener("scroll", parallax); };
  }, []);
  return null;
}
