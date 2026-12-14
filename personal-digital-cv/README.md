# Personal Digital CV & Portfolio — Syahrul Gunawan

Website **Personal Digital CV / Portfolio** bertema *Corporate-Tech Deep Navy & Glassmorphism* untuk menampilkan profil profesional, riwayat pengalaman kerja, pendidikan, kompetensi teknis, proyek, sertifikasi, dan kontak secara responsif dan interaktif.

## Teknologi yang Digunakan

- **HTML5 Semantik**: Struktur dokumen bersih (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`), meta tag SEO, Open Graph, serta aksesibilitas keyboard & ARIA.
- **CSS3 Native (Mobile-First)**: Palet Deep Navy (`#0A192F` / `#0F172A`), Electric Cyan (`#38BDF8`), Soft Gold (`#D4AF37`), efek *glassmorphism* ringan, tipografi *Plus Jakarta Sans* & *JetBrains Mono*, serta dukungan `prefers-reduced-motion`.
- **JavaScript Modern (ES6+)**:
  - Sticky navbar dengan *active scroll spy* (`IntersectionObserver`) dan *scroll progress bar*.
  - Menu hamburger responsif dengan dukungan tombol `Escape`.
  - Animasi *fade-in / slide-up* halus berbasis `IntersectionObserver`.
  - Filter interaktif untuk kategori **Skills** dan **Projects**.
  - Modal detail proyek yang aksesibel (`role="dialog"`).
  - Tombol salin email (*copy-to-clipboard*) dengan notifikasi toast interaktif.

## Struktur Direktori

```text
personal-digital-cv/
├── index.html                   # Struktur utama halaman CV & Portfolio
├── style.css                    # Stylesheet responsif Deep Navy & Glassmorphism
├── script.js                    # Interaktivitas ES6+ & data modal proyek
├── README.md                    # Dokumentasi proyek
├── assets/
│   ├── favicon.svg              # Ikon tab browser & emblem RF/Software
│   ├── profile.jpeg             # Foto profil formal
│   ├── CV-Syahrul-Gunawan.pdf   # File CV PDF
│   ├── profile-placeholder.svg  # Avatar SVG cadangan
│   └── docs/                    # Foto dokumentasi magang & proyek
│       ├── doc-placeholder.svg  # Placeholder otomatis jika foto proyek belum diisi
│       ├── rohde-inatronics-2026.jpg             # Dokumentasi Rohde & Schwarz: INATRONICS 2026
│       ├── rohde-automotive-safety-seminar.jpg   # Dokumentasi Rohde & Schwarz: Automotive Safety Seminar
│       ├── rohde-idth.jpg                        # Dokumentasi Rohde & Schwarz: Indonesia Digital Test House
│       ├── project-instrument-1.jpg / project-instrument-2.jpg
│       ├── project-aiot-1.jpg   / project-aiot-2.jpg
│       ├── project-antenna-1.jpg / project-antenna-2.jpg
│       └── project-web-1.jpg    / project-web-2.jpg
```

## Checklist Sebelum Push ke GitHub & Deploy ke Vercel

Cari komentar `TODO` di `index.html` dan `script.js`, lalu lengkapi:

1. **Foto Dokumentasi Magang (Rohde & Schwarz) & Proyek**: Simpan foto asli ke folder `assets/docs/` sesuai nama file di atas (atau sesuaikan path-nya di `index.html` & `script.js`). Jika foto belum ada, sistem otomatis menampilkan `doc-placeholder.svg`.
2. **Link GitHub & Repository Proyek**:
   - Lengkapi URL profil GitHub di bagian Hero & Contact (`index.html`).
   - Lengkapi `repoUrl` masing-masing proyek pada objek `PROJECT_DETAILS` di `script.js`.

## Cara Menjalankan Secara Lokal

Cukup buka `index.html` di browser, atau jalankan server statis sederhana:

```bash
npx serve .
```

## Deployment ke Vercel

1. Push seluruh isi folder ini ke repository **GitHub** (atur ke **Public**).
2. Login ke [vercel.com](https://vercel.com), pilih **Add New → Project**, lalu impor repository GitHub tersebut.
3. Biarkan pengaturan default untuk situs statis (tanpa build command khusus), lalu klik **Deploy**.
