"use client";

import { useEffect, useState } from "react";

const LINKS = [
  { href: "#about", label: "About" },
  { href: "#founder", label: "Founder" },
  { href: "#courses", label: "Courses" },
  { href: "#gallery", label: "Gallery" },
  { href: "#contact", label: "Contact" },
];

export default function Nav() {
  const [open, setOpen] = useState(false);
  const [solid, setSolid] = useState(false);

  useEffect(() => {
    const onScroll = () => {
      const seq = document.getElementById("sequence");
      const limit = seq ? seq.offsetHeight - window.innerHeight - 10 : 0;
      setSolid(window.scrollY > limit);
    };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
    return () => {
      window.removeEventListener("scroll", onScroll);
      window.removeEventListener("resize", onScroll);
    };
  }, []);

  return (
    <nav id="nav" className={[solid && "solid", open && "open"].filter(Boolean).join(" ")} aria-label="Main">
      <a href="#top" className="brand" aria-label="Mathi School of Dance, back to top">
        <b>Mathi</b>
        <small>School of Dance</small>
      </a>
      <button className="burger" aria-label="Menu" aria-expanded={open} onClick={() => setOpen(o => !o)}>
        <span></span>
        <span></span>
        <span></span>
      </button>
      <ul className="nav-links">
        {LINKS.map(l => (
          <li key={l.href}>
            <a href={l.href} onClick={() => setOpen(false)}>{l.label}</a>
          </li>
        ))}
        <li>
          <a href="#register" className="btn" onClick={() => setOpen(false)}>Join a Class</a>
        </li>
      </ul>
    </nav>
  );
}
