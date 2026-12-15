"use client";

import { useEffect, useState } from "react";

export type Shot = { src: string; alt: string; cap: string; cls: string; delay?: string };

export default function Gallery({ shots }: { shots: Shot[] }) {
  const [open, setOpen] = useState<Shot | null>(null);

  useEffect(() => {
    const onKey = (e: KeyboardEvent) => { if (e.key === "Escape") setOpen(null); };
    document.addEventListener("keydown", onKey);
    return () => document.removeEventListener("keydown", onKey);
  }, []);

  return (
    <>
      <div className="gallery">
        {shots.map(s => (
          <figure key={s.src} className={`g ${s.cls} reveal ${s.delay ?? ""}`} data-cap={s.cap} onClick={() => setOpen(s)}>
            <img src={s.src} alt={s.alt} loading="lazy" decoding="async" width={1920} height={1080} />
          </figure>
        ))}
      </div>
      <div id="lightbox" className={open ? "open" : ""} onClick={() => setOpen(null)} role="dialog" aria-modal="true" aria-hidden={!open}>
        {open && <img src={open.src} alt={open.alt} />}
      </div>
    </>
  );
}
