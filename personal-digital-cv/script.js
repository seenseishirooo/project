"use strict";

/**
 * Data detail proyek untuk modal interaktif.
 * TODO: Ganti properti `repoUrl` dengan link repository GitHub masing-masing proyek.
 */
const PROJECT_DETAILS = {
  "instrument-interface": {
    category: "Industry Internship • PT Rohde & Schwarz Indonesia",
    title: "Instrument-to-PC Interface Application",
    description:
      "Aplikasi desktop antarmuka yang dikembangkan selama program magang sebagai Application Engineer untuk menghubungkan instrumen pengukuran langsung ke komputer sehingga proses akuisisi data dan pengujian menjadi lebih cepat dan konsisten.",
    highlights: [
      "Mengotomatisasi pengambilan data hasil pengukuran dari instrumen ke komputer.",
      "Mengurangi langkah manual teknisi saat pengujian perangkat di laboratorium maupun di lapangan.",
      "Dirancang untuk mendukung efisiensi kerja pada studi kasus teknis lintas sektor."
    ],
    tags: ["Python", "Desktop GUI", "Instrument Integration", "Measurement Automation"],
    docs: [
      {
        src: "assets/docs/project-instrument-1.jpg",
        title: "R&S LCX Series Dashboard",
        caption: "Aplikasi desktop antarmuka untuk koneksi IP instrumen LCX Meter, pengaturan Freq/Volt/Ls/Cs/Rs, serta logging data otomatis."
      },
      {
        src: "assets/docs/project-instrument-2.jpg",
        title: "R&S NPA701 Real-Time Monitor",
        caption: "Integrasi langsung instrumen R&S NPA701 ke PC melalui LAN untuk pemantauan real-time Voltage, Current, Active Power, dan ekspor CSV."
      }
    ],
    repoUrl: "" // TODO: ISI LINK_GITHUB_REPO
  },
  "aiot-weather": {
    category: "Academic & Applied Project • AIoT",
    title: "AIoT Smart Weather System",
    description:
      "Sistem pemantauan cuaca cerdas yang menggabungkan sensor Internet of Things (IoT) dengan pemrosesan Artificial Intelligence untuk memantau dan menganalisis parameter cuaca secara real-time.",
    highlights: [
      "Integrasi akuisisi data sensor lingkungan berbasis mikrokontroler/IoT.",
      "Penerapan konsep Artificial Intelligence Fundamentals untuk interpretasi data cuaca.",
      "Menyajikan informasi telemetri secara terstruktur untuk pemantauan kondisi lingkungan."
    ],
    tags: ["IoT Sensors", "AI Fundamentals", "Python", "Telemetry"],
    docs: [
      {
        src: "assets/docs/project-aiot-1.jpg",
        title: "SkySense Dashboard (AIoT Weather Station)",
        caption: "Dashboard pemantauan cuaca real-time menampilkan suhu, kelembapan, tekanan udara, tren 24 jam, dan notifikasi Telegram."
      },
      {
        src: "assets/docs/project-aiot-2.jpg",
        title: "Presentasi Prototipe Hardware & Sistem",
        caption: "Demonstrasi rangkaian sensor, skema koneksi pin, dan integrasi SkySense Dashboard bersama tim proyek."
      }
    ],
    repoUrl: "" // TODO: ISI LINK_GITHUB_REPO
  },
  "telecom-antenna": {
    category: "Telecommunication & RF • Politeknik Negeri Semarang",
    title: "Telecommunication Python Applications & Antenna Project",
    description:
      "Serangkaian aplikasi berbasis Python untuk membantu simulasi dan analisis parameter telekomunikasi, dipadukan dengan proyek perancangan serta evaluasi sistem antena.",
    highlights: [
      "Membangun skrip Python untuk perhitungan dan visualisasi parameter sistem telekomunikasi.",
      "Merancang dan menguji karakteristik antena sesuai kebutuhan propagasi frekuensi.",
      "Menggabungkan pemahaman Radio Frequency (RF) dengan otomasi komputasi."
    ],
    tags: ["Python", "Radio Frequency (RF)", "Antenna Design", "Telecom Simulation"],
    docs: [
      {
        src: "assets/docs/project-antenna-1.jpg",
        title: "Aplikasi Python Simulasi Telekomunikasi",
        caption: "Output perhitungan dan plotting parameter sistem telekomunikasi berbasis Python."
      },
      {
        src: "assets/docs/project-antenna-2.jpg",
        title: "Hasil Perancangan & Uji Antena",
        caption: "Dokumentasi fisik/simulasi antena beserta evaluasi parameter frekuensi kerja dan VSWR."
      }
    ],
    repoUrl: "" // TODO: ISI LINK_GITHUB_REPO
  },
  "web-laravel": {
    category: "Full-Stack Web • Event & Analytics Apps",
    title: "Web Applications (Laravel & Full-Stack)",
    description:
      "Pengembangan aplikasi web interaktif dan dashboard analitik menggunakan framework Laravel (MVC) serta teknologi Front-End modern (HTML5, CSS3, JavaScript).",
    highlights: [
      "Implementasi arsitektur Model-View-Controller (MVC) berbasis Laravel pada aplikasi web.",
      "Pengembangan antarmuka Front-End interaktif dan responsif dengan animasi real-time.",
      "Integrasi pengolahan dan visualisasi dataset skala besar pada dashboard analitik."
    ],
    tags: ["Laravel", "HTML5", "CSS3", "JavaScript", "Full-Stack"],
    docs: [
      {
        src: "assets/docs/project-web-1.jpg",
        title: "R&S Spinner Wheels (Interactive Web App)",
        caption: "Aplikasi web interaktif bertema Deep Navy untuk pengundian peserta (Shuffle & Spin) dengan animasi roda putar real-time."
      },
      {
        src: "assets/docs/project-web-2.jpg",
        title: "GraduateIQ — Laravel Academic Analytics Dashboard",
        caption: "Dashboard web berbasis Laravel untuk ringkasan penelitian, eksplorasi 100.000 baris dataset, dan evaluasi model Machine Learning."
      }
    ],
    repoUrl: "" // TODO: ISI LINK_GITHUB_REPO
  }
};

const TELEMETRY_CHANNELS = {
  hero: "CH-00 // PROFILE",
  about: "CH-01 // ABOUT",
  experience: "CH-02 // EXP-LOG",
  education: "CH-03 // ACADEMIC",
  skills: "CH-04 // STACK",
  projects: "CH-05 // PROJECTS",
  certificates: "CH-06 // CERTS",
  contact: "CH-07 // UPLINK"
};

document.addEventListener("DOMContentLoaded", () => {
  initMobileNav();
  initScrollSpy();
  initScrollProgress();
  initRevealObserver();
  initCategoryFilter("[data-skill-filter]", "[data-skill-category]", "skillFilter");
  initCategoryFilter("[data-project-filter]", "[data-project-category]", "projectFilter");
  initProjectModal();
  initCopyEmail();
  initTodoLinks();
  initFooterYear();
  initTabSyncAnimation();
  initCardCircuitGlow();
  initScrollKineticEffects();
  initLightbox();
  initTechBackdrop();
});

/* ==================== 1. MOBILE NAVIGATION ==================== */
function initMobileNav() {
  const toggleBtn = document.getElementById("navToggle");
  const navMenu = document.getElementById("navMenu");
  if (!toggleBtn || !navMenu) return;

  const navLinks = navMenu.querySelectorAll(".nav-link");

  const setMenuState = (isOpen) => {
    navMenu.classList.toggle("is-open", isOpen);
    toggleBtn.setAttribute("aria-expanded", String(isOpen));
    toggleBtn.setAttribute("aria-label", isOpen ? "Tutup menu navigasi" : "Buka menu navigasi");
  };

  toggleBtn.addEventListener("click", () => {
    const isExpanded = toggleBtn.getAttribute("aria-expanded") === "true";
    setMenuState(!isExpanded);
  });

  navLinks.forEach((link) => {
    link.addEventListener("click", () => setMenuState(false));
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && navMenu.classList.contains("is-open")) {
      setMenuState(false);
      toggleBtn.focus();
    }
  });

  document.addEventListener("click", (event) => {
    if (
      navMenu.classList.contains("is-open") &&
      !navMenu.contains(event.target) &&
      !toggleBtn.contains(event.target)
    ) {
      setMenuState(false);
    }
  });
}

/* ==================== 2. ACTIVE SCROLL SPY & TELEMETRY ==================== */
function initScrollSpy() {
  const navLinks = Array.from(document.querySelectorAll(".nav-link[data-nav]"));
  const sections = Array.from(document.querySelectorAll("main > section[id]"));
  const channelEl = document.getElementById("telemetryChannel");
  const signalBars = Array.from(document.querySelectorAll("#scrollTelemetry .rf-bar"));

  if (!sections.length) return;

  const updateTelemetryHud = (sectionId) => {
    if (channelEl && TELEMETRY_CHANNELS[sectionId]) {
      channelEl.textContent = TELEMETRY_CHANNELS[sectionId];
    }

    const activeIdx = sections.findIndex((sec) => sec.id === sectionId);
    const activeBars = activeIdx <= 0 ? 3 : Math.min(4, 2 + Math.ceil((activeIdx / (sections.length - 1)) * 2));
    signalBars.forEach((bar, index) => {
      bar.style.opacity = index < activeBars ? "1" : "0.35";
      bar.style.backgroundColor = index === 3 && activeBars === 4 ? "var(--accent-gold)" : "var(--accent-cyan)";
    });
  };

  const setActiveLink = (sectionId) => {
    navLinks.forEach((link) => {
      const isMatch = link.dataset.nav === sectionId;
      link.classList.toggle("is-active", isMatch);
      if (isMatch) {
        link.setAttribute("aria-current", "page");
      } else {
        link.removeAttribute("aria-current");
      }
    });
    updateTelemetryHud(sectionId);
  };

  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        const visible = entries
          .filter((entry) => entry.isIntersecting)
          .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

        if (visible.length > 0) {
          setActiveLink(visible[0].target.id);
        }
      },
      {
        rootMargin: "-25% 0px -55% 0px",
        threshold: [0.1, 0.35, 0.6]
      }
    );

    sections.forEach((section) => observer.observe(section));
  }
}

/* ==================== 3. SCROLL PROGRESS BAR ==================== */
function initScrollProgress() {
  const bar = document.getElementById("scrollProgressBar");
  if (!bar) return;

  const updateProgress = () => {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const percent = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
    bar.style.width = `${percent.toFixed(1)}%`;
  };

  window.addEventListener("scroll", updateProgress, { passive: true });
  updateProgress();
}

/* ==================== 4. INTERSECTION OBSERVER REVEAL ==================== */
function initRevealObserver() {
  const targets = document.querySelectorAll("[data-reveal]");
  if (!targets.length) return;

  // Beri jeda berjenjang otomatis untuk kartu yang berada di grid/timeline yang sama
  targets.forEach((el) => {
    const parent = el.parentElement;
    if (!parent) return;
    const siblings = Array.from(parent.children).filter((child) => child.hasAttribute("data-reveal"));
    const idx = siblings.indexOf(el);
    if (idx > 0) {
      el.style.setProperty("--stagger-index", String(Math.min(idx, 5)));
    }
  });

  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (prefersReducedMotion || !("IntersectionObserver" in window)) {
    targets.forEach((el) => el.classList.add("is-visible"));
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
        } else if (
          entry.boundingClientRect.top > window.innerHeight * 1.02 ||
          entry.boundingClientRect.bottom < -30
        ) {
          // Reset hanya ketika benar-benar keluar viewport agar animasi aktif lagi saat di-scroll ulang
          entry.target.classList.remove("is-visible");
        }
      });
    },
    {
      threshold: 0.1,
      rootMargin: "0px 0px -30px 0px"
    }
  );

  targets.forEach((el) => observer.observe(el));
}

/* ==================== 5. CATEGORY FILTER TAB ANIMATION ==================== */
function initCategoryFilter(buttonSelector, itemSelector, dataKey) {
  const buttons = document.querySelectorAll(buttonSelector);
  const items = document.querySelectorAll(itemSelector);
  if (!buttons.length || !items.length) return;

  const itemAttr = dataKey === "skillFilter" ? "skillCategory" : "projectCategory";
  const telemetryPill = document.getElementById("scrollTelemetry");

  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const selected = btn.dataset[dataKey];

      buttons.forEach((b) => {
        const isCurrent = b === btn;
        b.classList.toggle("is-active", isCurrent);
        b.setAttribute("aria-pressed", String(isCurrent));
      });

      let visibleIndex = 0;
      items.forEach((item) => {
        const matches = selected === "all" || item.dataset[itemAttr] === selected;
        item.classList.toggle("is-hidden", !matches);
        item.classList.remove("is-tab-entering");

        if (matches) {
          // Paksa reflow singkat agar animasi masuk aktif ulang saat berganti tab
          void item.offsetWidth;
          item.style.setProperty("--tab-stagger", String(visibleIndex));
          item.classList.add("is-tab-entering");
          visibleIndex += 1;
        }
      });

      if (telemetryPill) {
        telemetryPill.classList.remove("is-syncing");
        void telemetryPill.offsetWidth;
        telemetryPill.classList.add("is-syncing");
        window.setTimeout(() => telemetryPill.classList.remove("is-syncing"), 700);
      }
    });
  });
}

/* ==================== 6. PROJECT DETAIL MODAL ==================== */
function initProjectModal() {
  const modal = document.getElementById("projectModal");
  const closeTriggers = document.querySelectorAll("[data-modal-close]");
  const detailButtons = document.querySelectorAll("[data-project-detail]");

  if (!modal || !detailButtons.length) return;

  const modalCategory = document.getElementById("modalCategory");
  const modalTitle = document.getElementById("modalTitle");
  const modalDescription = document.getElementById("modalDescription");
  const modalHighlights = document.getElementById("modalHighlights");
  const modalTags = document.getElementById("modalTags");
  const modalDocsSection = document.getElementById("modalDocsSection");
  const modalDocsGrid = document.getElementById("modalDocsGrid");
  const modalRepoLink = document.getElementById("modalRepoLink");
  const modalCloseBtn = document.getElementById("modalCloseBtn");

  let lastTrigger = null;

  const closeModal = () => {
    modal.hidden = true;
    document.body.style.overflow = "";
    if (lastTrigger) {
      lastTrigger.focus();
      lastTrigger = null;
    }
  };

  const openModal = (projectKey, triggerEl) => {
    const data = PROJECT_DETAILS[projectKey];
    if (!data) return;

    lastTrigger = triggerEl;
    modalCategory.textContent = data.category;
    modalTitle.textContent = data.title;
    modalDescription.textContent = data.description;

    modalHighlights.innerHTML = "";
    data.highlights.forEach((point) => {
      const li = document.createElement("li");
      li.textContent = point;
      modalHighlights.appendChild(li);
    });

    modalTags.innerHTML = "";
    data.tags.forEach((tagText) => {
      const span = document.createElement("span");
      span.className = "tag mono";
      span.textContent = tagText;
      modalTags.appendChild(span);
    });

    if (modalDocsGrid && modalDocsSection) {
      modalDocsGrid.innerHTML = "";
      const docs = Array.isArray(data.docs) ? data.docs : [];
      modalDocsSection.hidden = docs.length === 0;

      docs.forEach((doc, idx) => {
        const cardBtn = document.createElement("button");
        cardBtn.type = "button";
        cardBtn.className = "modal-doc-card";
        cardBtn.setAttribute("aria-label", `Perbesar ${doc.title}`);

        const img = document.createElement("img");
        img.src = doc.src;
        img.alt = doc.title;
        img.loading = "lazy";
        img.onerror = () => {
          img.onerror = null;
          img.src = "assets/docs/doc-placeholder.svg";
        };

        const body = document.createElement("div");
        body.className = "modal-doc-card__body";

        const titleEl = document.createElement("span");
        titleEl.className = "modal-doc-card__title";
        titleEl.textContent = doc.title;

        const captionEl = document.createElement("span");
        captionEl.className = "modal-doc-card__caption";
        captionEl.textContent = doc.caption;

        body.appendChild(titleEl);
        body.appendChild(captionEl);
        cardBtn.appendChild(img);
        cardBtn.appendChild(body);

        cardBtn.addEventListener("click", () => {
          openLightboxGallery(docs, idx, cardBtn);
        });

        modalDocsGrid.appendChild(cardBtn);
      });
    }

    if (data.repoUrl) {
      modalRepoLink.href = data.repoUrl;
      modalRepoLink.target = "_blank";
      modalRepoLink.rel = "noopener noreferrer";
      modalRepoLink.removeAttribute("data-todo-link");
    } else {
      modalRepoLink.href = "#contact";
      modalRepoLink.removeAttribute("target");
      modalRepoLink.removeAttribute("rel");
      modalRepoLink.setAttribute("data-todo-link", `Repo ${data.title}`);
    }

    modal.hidden = false;
    document.body.style.overflow = "hidden";
    modalCloseBtn.focus();
  };

  detailButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      openModal(btn.dataset.projectDetail, btn);
    });
  });

  closeTriggers.forEach((el) => {
    el.addEventListener("click", closeModal);
  });

  document.addEventListener("keydown", (event) => {
    const lightbox = document.getElementById("lightboxModal");
    if (event.key === "Escape" && !modal.hidden && (!lightbox || lightbox.hidden)) {
      closeModal();
    }
  });
}

/* ==================== 7. COPY EMAIL & TOAST ==================== */
let toastTimer = null;

function showToast(message) {
  const toast = document.getElementById("toast");
  const toastMsg = document.getElementById("toastMessage");
  if (!toast || !toastMsg) return;

  toastMsg.textContent = message;
  toast.hidden = false;

  if (toastTimer) {
    clearTimeout(toastTimer);
  }

  toastTimer = window.setTimeout(() => {
    toast.hidden = true;
  }, 3200);
}

function initCopyEmail() {
  const copyBtn = document.getElementById("copyEmailBtn");
  if (!copyBtn) return;

  copyBtn.addEventListener("click", async () => {
    const email = copyBtn.dataset.email || "syahrulg1011@gmail.com";

    try {
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(email);
      } else {
        const tempInput = document.createElement("input");
        tempInput.value = email;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);
      }
      showToast(`Email ${email} berhasil disalin ke clipboard.`);
    } catch {
      showToast(`Salin manual email: ${email}`);
    }
  });
}

/* ==================== 8. TODO LINK NOTIFICATION ==================== */
function initTodoLinks() {
  document.addEventListener("click", (event) => {
    const todoLink = event.target.closest("[data-todo-link]");
    if (!todoLink) return;

    event.preventDefault();
    const label = todoLink.dataset.todoLink || "Tautan";
    showToast(`${label} belum diisi. Lengkapi komentar TODO di index.html / script.js.`);
  });
}

/* ==================== 9. FOOTER YEAR ==================== */
function initFooterYear() {
  const yearEl = document.getElementById("currentYear");
  if (yearEl) {
    yearEl.textContent = String(new Date().getFullYear());
  }
}

/* ==================== 10. TAB-OPEN & RETURN RF SYNC ANIMATION ==================== */
function initTabSyncAnimation() {
  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (prefersReducedMotion) return;

  const header = document.getElementById("top");
  const profileInner = document.getElementById("profileFrameInner");
  const telemetryPill = document.getElementById("scrollTelemetry");
  const syncLabel = document.getElementById("heroSyncLabel");
  const defaultLabel = syncLabel ? syncLabel.textContent : "";

  let labelTimer = null;

  const triggerSyncPulse = (isTabReturn = false) => {
    [header, profileInner, telemetryPill].forEach((el) => {
      if (!el) return;
      el.classList.remove("is-syncing");
      void el.offsetWidth;
      el.classList.add("is-syncing");
      window.setTimeout(() => el.classList.remove("is-syncing"), 1150);
    });

    if (syncLabel && defaultLabel) {
      syncLabel.textContent = isTabReturn
        ? "RF LINK RE-SYNCED • 2.4 / 5 GHz"
        : "SIGNAL LOCKED • TELECOM & DEV";
      if (labelTimer) clearTimeout(labelTimer);
      labelTimer = window.setTimeout(() => {
        syncLabel.textContent = defaultLabel;
      }, 1700);
    }
  };

  triggerSyncPulse(false);

  document.addEventListener("visibilitychange", () => {
    if (document.visibilityState === "visible") {
      triggerSyncPulse(true);
    }
  });
}

/* ==================== 11. INTERACTIVE CARD CIRCUIT SPOTLIGHT ==================== */
function initCardCircuitGlow() {
  if (!window.matchMedia("(pointer: fine)").matches) return;

  const cards = document.querySelectorAll(
    ".about-main, .highlight-card, .timeline-card, .edu-card, .skill-card, .project-card, .cert-card, .contact-wrapper"
  );

  cards.forEach((card) => {
    card.addEventListener(
      "pointermove",
      (event) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty("--mouse-x", `${event.clientX - rect.left}px`);
        card.style.setProperty("--mouse-y", `${event.clientY - rect.top}px`);
      },
      { passive: true }
    );
  });
}

/* ==================== 12. IT & TELECOM NETWORK BACKGROUND CANVAS ==================== */
function initTechBackdrop() {
  const canvas = document.getElementById("techBgCanvas");
  if (!canvas) return;

  const ctx = canvas.getContext("2d");
  if (!ctx) return;

  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const TECH_TOKENS = ["0", "1", "RF", "IoT", "TX", "RX", "ACK", "SYN", "5G", "0xA4", "API", "SNR"];

  let width = 0;
  let height = 0;
  let dpr = 1;
  let rafId = null;
  let nodes = [];
  let streams = [];
  let packets = [];
  let wavePhase = 0;
  let scrollBoost = 0;
  let lastScrollY = window.scrollY;

  const pointer = { x: -9999, y: -9999, active: false };

  const setupScene = () => {
    width = window.innerWidth;
    height = window.innerHeight;
    dpr = Math.min(window.devicePixelRatio || 1, 2);

    canvas.width = Math.floor(width * dpr);
    canvas.height = Math.floor(height * dpr);
    canvas.style.width = `${width}px`;
    canvas.style.height = `${height}px`;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const nodeCount = width < 640 ? 18 : width < 1024 ? 28 : 38;
    const streamCount = width < 640 ? 22 : width < 1024 ? 36 : 52;

    nodes = Array.from({ length: nodeCount }, (_, idx) => ({
      x: Math.random() * width,
      y: Math.random() * height,
      vx: (Math.random() - 0.5) * 0.34,
      vy: (Math.random() - 0.5) * 0.28 + 0.08,
      radius: Math.random() * 1.4 + 1.4,
      gold: idx % 5 === 0
    }));

    streams = Array.from({ length: streamCount }, (_, idx) => ({
      x: Math.random() * width,
      y: Math.random() * height,
      vy: Math.random() * 0.55 + 0.3,
      vx: (Math.random() - 0.5) * 0.16,
      token: TECH_TOKENS[idx % TECH_TOKENS.length],
      size: Math.random() > 0.7 ? 11 : 10,
      alpha: Math.random() * 0.16 + 0.07,
      gold: idx % 6 === 0
    }));

    packets = Array.from({ length: width < 640 ? 6 : 12 }, () => ({
      from: Math.floor(Math.random() * nodeCount),
      to: Math.floor(Math.random() * nodeCount),
      progress: Math.random(),
      speed: Math.random() * 0.012 + 0.008
    }));
  };

  const drawCarrierWave = () => {
    const baseY = height - 34;
    const amplitude = 8 + Math.min(18, scrollBoost * 1.4);

    ctx.beginPath();
    for (let x = 0; x <= width; x += 12) {
      const y =
        baseY +
        Math.sin(x * 0.012 + wavePhase) * amplitude * 0.6 +
        Math.cos(x * 0.028 - wavePhase * 1.3) * amplitude * 0.4;
      if (x === 0) ctx.moveTo(x, y);
      else ctx.lineTo(x, y);
    }
    ctx.strokeStyle = "rgba(56, 189, 248, 0.12)";
    ctx.lineWidth = 1.25;
    ctx.stroke();
  };

  const renderFrame = (animate = true) => {
    ctx.clearRect(0, 0, width, height);

    const speedFactor = 1 + Math.min(2.8, scrollBoost * 0.15);
    const linkDist = width < 640 ? 120 : 155;

    // 1. Drifting IT / Telecom telemetry tokens (pengganti efek salju bertema IT)
    ctx.textBaseline = "middle";
    streams.forEach((item) => {
      if (animate) {
        item.y += item.vy * speedFactor;
        item.x += item.vx;
        if (item.y > height + 20) {
          item.y = -20;
          item.x = Math.random() * width;
        }
        if (item.x < -30) item.x = width + 20;
        if (item.x > width + 30) item.x = -20;
      }

      ctx.font = `500 ${item.size}px "JetBrains Mono", monospace`;
      ctx.fillStyle = item.gold
        ? `rgba(212, 175, 55, ${item.alpha})`
        : `rgba(56, 189, 248, ${item.alpha})`;
      ctx.fillText(item.token, item.x, item.y);
    });

    // 2. Network nodes & topology edges
    nodes.forEach((node) => {
      if (animate) {
        node.x += node.vx;
        node.y += node.vy + scrollBoost * 0.025;
        if (node.x < 0 || node.x > width) node.vx *= -1;
        if (node.y < 0) node.y = height;
        if (node.y > height) node.y = 0;
      }
    });

    for (let i = 0; i < nodes.length; i += 1) {
      const a = nodes[i];

      for (let j = i + 1; j < nodes.length; j += 1) {
        const b = nodes[j];
        const dx = a.x - b.x;
        const dy = a.y - b.y;
        const dist = Math.hypot(dx, dy);

        if (dist < linkDist) {
          const alpha = (1 - dist / linkDist) * 0.17;
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.strokeStyle = `rgba(56, 189, 248, ${alpha.toFixed(3)})`;
          ctx.lineWidth = 1;
          ctx.stroke();
        }
      }

      if (pointer.active) {
        const pdx = a.x - pointer.x;
        const pdy = a.y - pointer.y;
        const pDist = Math.hypot(pdx, pdy);
        if (pDist < linkDist * 1.15) {
          const pAlpha = (1 - pDist / (linkDist * 1.15)) * 0.34;
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(pointer.x, pointer.y);
          ctx.strokeStyle = `rgba(212, 175, 55, ${pAlpha.toFixed(3)})`;
          ctx.lineWidth = 1;
          ctx.stroke();
        }
      }

      ctx.beginPath();
      ctx.arc(a.x, a.y, a.radius, 0, Math.PI * 2);
      ctx.fillStyle = a.gold ? "rgba(212, 175, 55, 0.45)" : "rgba(56, 189, 248, 0.42)";
      ctx.fill();
    }

    // 3. Traveling data packets between nodes
    if (animate && nodes.length > 1) {
      packets.forEach((pkt) => {
        pkt.progress += pkt.speed * speedFactor;
        if (pkt.progress >= 1) {
          pkt.from = pkt.to;
          pkt.to = Math.floor(Math.random() * nodes.length);
          if (pkt.to === pkt.from) pkt.to = (pkt.from + 1) % nodes.length;
          pkt.progress = 0;
        }

        const nA = nodes[pkt.from];
        const nB = nodes[pkt.to];
        if (!nA || !nB) return;

        const dist = Math.hypot(nA.x - nB.x, nA.y - nB.y);
        if (dist < linkDist * 1.35) {
          const px = nA.x + (nB.x - nA.x) * pkt.progress;
          const py = nA.y + (nB.y - nA.y) * pkt.progress;
          ctx.beginPath();
          ctx.arc(px, py, 2.1, 0, Math.PI * 2);
          ctx.fillStyle = "rgba(212, 175, 55, 0.72)";
          ctx.fill();
        }
      });
    }

    // 4. Bottom RF carrier oscilloscope wave
    drawCarrierWave();

    if (animate) {
      wavePhase += 0.025 + scrollBoost * 0.008;
      scrollBoost *= 0.92;
    }
  };

  const loop = () => {
    renderFrame(true);
    rafId = window.requestAnimationFrame(loop);
  };

  setupScene();

  if (prefersReducedMotion) {
    renderFrame(false);
    window.addEventListener("resize", () => {
      setupScene();
      renderFrame(false);
    });
    return;
  }

  window.addEventListener(
    "scroll",
    () => {
      const delta = Math.abs(window.scrollY - lastScrollY);
      lastScrollY = window.scrollY;
      scrollBoost = Math.min(18, scrollBoost + delta * 0.14);
    },
    { passive: true }
  );

  if (window.matchMedia("(pointer: fine)").matches) {
    window.addEventListener(
      "pointermove",
      (event) => {
        pointer.x = event.clientX;
        pointer.y = event.clientY;
        pointer.active = true;
      },
      { passive: true }
    );

    window.addEventListener("pointerleave", () => {
      pointer.active = false;
    });
  }

  window.addEventListener("resize", setupScene);

  document.addEventListener("visibilitychange", () => {
    if (document.hidden && rafId !== null) {
      window.cancelAnimationFrame(rafId);
      rafId = null;
    } else if (!document.hidden && rafId === null) {
      rafId = window.requestAnimationFrame(loop);
    }
  });

  rafId = window.requestAnimationFrame(loop);
}

/* ==================== 13. KINETIC SCROLL PARALLAX & TIMELINE BEAM ==================== */
function initScrollKineticEffects() {
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const root = document.documentElement;
  const timeline = document.querySelector(".timeline");
  const timelineProgress = document.getElementById("timelineProgress");
  const projectPreviews = Array.from(document.querySelectorAll(".project-svg"));

  let currentScroll = window.scrollY;
  let targetScroll = window.scrollY;
  let ticking = false;

  const updateScrollPhysics = () => {
    currentScroll += (targetScroll - currentScroll) * 0.14;
    const vh = window.innerHeight || 800;

    // 1. Hero & Ambient Glow Parallax
    const heroProgress = Math.min(1.4, currentScroll / vh);
    root.style.setProperty("--hero-visual-shift", `${(heroProgress * -26).toFixed(2)}px`);
    root.style.setProperty("--hero-content-shift", `${(heroProgress * 14).toFixed(2)}px`);
    root.style.setProperty("--glow-cyan-shift", `${(currentScroll * 0.08).toFixed(2)}px`);
    root.style.setProperty("--glow-gold-shift", `${(currentScroll * -0.06).toFixed(2)}px`);

    // 2. Experience Timeline Vertical Progress Beam
    if (timeline && timelineProgress) {
      const rect = timeline.getBoundingClientRect();
      const totalSpan = rect.height + vh * 0.35;
      const traveled = vh * 0.65 - rect.top;
      const pct = Math.max(0, Math.min(100, (traveled / Math.max(1, totalSpan)) * 100));
      timelineProgress.style.height = `${pct.toFixed(1)}%`;
    }

    // 3. Project Preview Window Parallax
    projectPreviews.forEach((preview) => {
      const card = preview.closest(".project-card");
      if (!card || card.classList.contains("is-hidden")) return;
      const rect = card.getBoundingClientRect();
      const centerOffset = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
      const shift = Math.max(-12, Math.min(12, centerOffset * -16));
      preview.style.setProperty("--preview-shift", `${shift.toFixed(2)}px`);
    });

    if (Math.abs(targetScroll - currentScroll) > 0.4) {
      window.requestAnimationFrame(updateScrollPhysics);
    } else {
      ticking = false;
    }
  };

  window.addEventListener(
    "scroll",
    () => {
      targetScroll = window.scrollY;
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(updateScrollPhysics);
      }
    },
    { passive: true }
  );

  updateScrollPhysics();
}

/* ==================== 14. LIGHTBOX VIEWER FOR DOCUMENTATION ==================== */
let openLightboxGallery = () => {};

function initLightbox() {
  const lightbox = document.getElementById("lightboxModal");
  const imgEl = document.getElementById("lightboxImage");
  const titleEl = document.getElementById("lightboxTitle");
  const captionEl = document.getElementById("lightboxCaption");
  const counterEl = document.getElementById("lightboxCounter");
  const prevBtn = document.getElementById("lightboxPrevBtn");
  const nextBtn = document.getElementById("lightboxNextBtn");
  const closeBtn = document.getElementById("lightboxCloseBtn");
  const closeTriggers = document.querySelectorAll("[data-lightbox-close]");

  if (!lightbox || !imgEl || !titleEl || !captionEl || !counterEl) return;

  let activeItems = [];
  let activeIndex = 0;
  let lastFocusedEl = null;

  const renderSlide = () => {
    const item = activeItems[activeIndex];
    if (!item) return;

    imgEl.onerror = () => {
      imgEl.onerror = null;
      imgEl.src = "assets/docs/doc-placeholder.svg";
    };
    imgEl.src = item.src;
    imgEl.alt = item.title;
    titleEl.textContent = item.title;
    captionEl.textContent = item.caption;
    counterEl.textContent = `${activeIndex + 1} / ${activeItems.length}`;

    const hasMultiple = activeItems.length > 1;
    if (prevBtn) prevBtn.disabled = !hasMultiple;
    if (nextBtn) nextBtn.disabled = !hasMultiple;
  };

  const closeLightbox = () => {
    lightbox.hidden = true;
    const projectModal = document.getElementById("projectModal");
    if (!projectModal || projectModal.hidden) {
      document.body.style.overflow = "";
    }
    if (lastFocusedEl) {
      lastFocusedEl.focus();
      lastFocusedEl = null;
    }
  };

  openLightboxGallery = (items, startIndex = 0, triggerEl = null) => {
    if (!Array.isArray(items) || !items.length) return;
    activeItems = items;
    activeIndex = Math.max(0, Math.min(startIndex, items.length - 1));
    lastFocusedEl = triggerEl;
    renderSlide();
    lightbox.hidden = false;
    document.body.style.overflow = "hidden";
    if (closeBtn) closeBtn.focus();
  };

  const stepSlide = (delta) => {
    if (activeItems.length <= 1) return;
    activeIndex = (activeIndex + delta + activeItems.length) % activeItems.length;
    renderSlide();
  };

  if (prevBtn) prevBtn.addEventListener("click", () => stepSlide(-1));
  if (nextBtn) nextBtn.addEventListener("click", () => stepSlide(1));
  closeTriggers.forEach((el) => el.addEventListener("click", closeLightbox));

  document.addEventListener("keydown", (event) => {
    if (lightbox.hidden) return;
    if (event.key === "Escape") closeLightbox();
    else if (event.key === "ArrowLeft") stepSlide(-1);
    else if (event.key === "ArrowRight") stepSlide(1);
  });

  // Hubungkan tombol dokumentasi statis (contoh: galeri magang Rohde & Schwarz)
  const groupedButtons = Array.from(document.querySelectorAll("[data-lightbox-group]"));
  const groups = new Map();

  groupedButtons.forEach((btn) => {
    const groupKey = btn.dataset.lightboxGroup;
    if (!groups.has(groupKey)) groups.set(groupKey, []);
    groups.get(groupKey).push({
      src: btn.dataset.lightboxSrc || "assets/docs/doc-placeholder.svg",
      title: btn.dataset.lightboxTitle || "Dokumentasi",
      caption: btn.dataset.lightboxCaption || ""
    });
  });

  groupedButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const groupKey = btn.dataset.lightboxGroup;
      const idx = Number.parseInt(btn.dataset.lightboxIndex || "0", 10) || 0;
      openLightboxGallery(groups.get(groupKey) || [], idx, btn);
    });
  });
}
