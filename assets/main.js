(() => {
  const yearEl = document.getElementById("year");
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  // Pointer / device orientation -> CSS vars for parallax (moon/ship)
  const root = document.documentElement;
  const setVars = (x01, y01) => {
    const x = Math.min(1, Math.max(0, x01));
    const y = Math.min(1, Math.max(0, y01));
    root.style.setProperty("--px", String(x));
    root.style.setProperty("--py", String(y));
  };
  setVars(0.5, 0.5);

  window.addEventListener(
    "pointermove",
    (e) => {
      const w = window.innerWidth || 1;
      const h = window.innerHeight || 1;
      setVars(e.clientX / w, e.clientY / h);
    },
    { passive: true }
  );

  window.addEventListener(
    "touchmove",
    (e) => {
      const t = e.touches && e.touches[0];
      if (!t) return;
      const w = window.innerWidth || 1;
      const h = window.innerHeight || 1;
      setVars(t.clientX / w, t.clientY / h);
    },
    { passive: true }
  );

  // Mobile: gently follow device tilt when available.
  window.addEventListener(
    "deviceorientation",
    (e) => {
      if (typeof e.gamma !== "number" || typeof e.beta !== "number") return;
      // gamma: left-right (-90..90), beta: front-back (-180..180)
      const x = (e.gamma + 30) / 60; // map roughly to 0..1
      const y = (e.beta + 20) / 60;
      setVars(x, y);
    },
    { passive: true }
  );

  const toggle = document.querySelector(".navToggle");
  const mobile = document.getElementById("navMobile");
  if (!(toggle instanceof HTMLButtonElement) || !(mobile instanceof HTMLElement)) return;

  const setOpen = (open) => {
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    mobile.hidden = !open;
  };

  setOpen(false);

  toggle.addEventListener("click", () => {
    const isOpen = toggle.getAttribute("aria-expanded") === "true";
    setOpen(!isOpen);
  });

  mobile.addEventListener("click", (e) => {
    const t = e.target;
    if (t instanceof HTMLAnchorElement) setOpen(false);
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") setOpen(false);
  });
})();

