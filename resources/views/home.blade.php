<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reva Aurellia Azzah — Portfolio</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    ::-webkit-scrollbar { display: none; }
    * { scrollbar-width: none; }
    :root {
      --pink: #F2B8C6; --pink-dark: #e8a5b6; --pink-text: #5a2d3c;
      --black: #2C1A0E; --black-tab: #1a0e07; --black-text: #e8d0b8;
      --cream: #F0EDE6; --cream-tab: #dedad2; --cream-text: #3a3830;
      --olive: #C8C4A0; --olive-tab: #b5b18f; --olive-text: #4a4730;
      --bg: url('bg portofolio1.jpg') center/cover no-repeat fixed;
      --font-serif: 'DM Serif Display', Georgia, serif;
      --font-sans: 'DM Sans', sans-serif;
    }
    html, body { height: 100%; overflow: hidden; background: var(--bg); font-family: var(--font-sans); }
    #app { display: flex; flex-direction: column; height: 100vh; overflow: hidden; }

    .site-header {
      flex-shrink: 0; height: 52px;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 5vw;
      background: #3f070c;
      border-bottom: 1px solid rgba(0,0,0,0.08);
      z-index: 999;
    }
    .site-logo { font-family: var(--font-serif); font-size: 1rem; color: #F0EDE6; }
    .site-nav { display: flex; gap: 6px; }
    .nav-btn {
      padding: 5px 14px; border-radius: 20px;
      border: 1px solid rgba(90,45,60,0.18);
      background: transparent; color: var(--pink-text);
      font-family: var(--font-sans); font-size: 11px; font-weight: 500;
      cursor: pointer; letter-spacing: 0.04em;
    }
    .nav-btn.active { background: rgba(90,45,60,0.14); border-color: rgba(90,45,60,0.32); }

    .stack-area { flex: 1; position: relative; overflow: hidden; }

    /* Semua folder position absolute, bottom-anchored */
    .folder {
      position: absolute;
      left: 5vw; right: 5vw;
      top: 80px;
      border-radius: 14px 14px 0 0;
      box-shadow: 0 -4px 20px rgba(0,0,0,0.15);
      transition: top 0.5s cubic-bezier(0.77,0,0.18,1),
                  bottom 0.5s cubic-bezier(0.77,0,0.18,1),
                  height 0.5s cubic-bezier(0.77,0,0.18,1);
    }

    .folder-tab {
      position: absolute;
      top: -26px; left: 0;
      height: 26px; width: 110px;
      border-radius: 8px 8px 0 0;
      display: flex; align-items: center; padding: 0 14px;
      font-size: 10.5px; font-weight: 600;
      letter-spacing: 0.07em; text-transform: lowercase;
      cursor: pointer; user-select: none;
      font-family: var(--font-sans);
    }

    .folder-body {
      position: relative;
      top: 0; left: 0; right: 0; bottom: 0;
      height: calc(100vh - 80px);
      border-radius: 14px 14px 0 0;
      overflow-y: hidden; overflow-x: hidden;
      display: flex;
      flex-direction: column;
    }

    .folder-body::before {
      content: '';
      position: absolute;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      opacity: 0.045;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='turbulence' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
      background-size: 200px 200px;
      background-repeat: repeat;
    }

    .folder-inner { 
      position: relative; 
      height: 100%;  
      z-index: 1;
      padding: 2rem 6vw 5rem; 
      overflow-y: auto;
      flex: 1;
    }

    /* Z-INDEX: about paling atas, contact paling bawah */
    #f-about    { z-index: 40; }
    #f-skills   { z-index: 30; }
    #f-project { z-index: 20; }
    #f-contact  { z-index: 10; }

    #f-about .folder-tab    { background: var(--pink-dark);  color: var(--pink-text);  left: 250px;  }
    #f-about .folder-body { 
                            background-color: var(--pink); 
                            background-image: url('{{ asset("images/bg-about.png") }}');
                            background-size: cover;
                            background-position: center;
                          }
    #f-about .folder-inner {
                            background-image: url('{{ asset("images/bg-about.png") }}');
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            max-height: 100%;
                            padding-bottom: 0;
                            height: auto !important;
                            min-height: 0;
                          }
    #f-skills .folder-tab   { background: var(--black-tab);  color: var(--black-text); left: 400px; }
    #f-skills .folder-body  {
                            background: var(--black); 
                            color: var(--black-text);
                            background-image: url('{{ asset("images/bg-skill.png") }}');
                            background-size: cover;
                            background-position: center;
                          }
    #f-project .folder-tab { background: var(--cream-tab);  color: var(--cream-text); left: 550px; }
    #f-project .folder-body{ background: var(--cream);      color: var(--cream-text); }
    #f-contact .folder-tab  { background: var(--olive-tab); color: var(--olive-text); left: 700px; }
    #f-contact .folder-body { 
      background: var(--olive); 
      color: #2a2710;
      background-image: url('{{ asset("images/bg-contact1.jpg") }}');
      background-size: cover;
      background-position: center;
    }
    /* Content */
    .section-eyebrow { font-size: 10px; letter-spacing: 0.16em; text-transform: uppercase; opacity: 0.5; font-weight: 500; margin-bottom: 8px; }
    .section-title { font-family: var(--font-serif); font-size: clamp(2rem,5vw,3.6rem); line-height: 1.05; letter-spacing: -0.02em; margin-bottom: 1.5rem; }
    .about-text .section-title {
      font-size: clamp(1.8rem, 3.5vw, 3rem);
      white-space: nowrap;
    }
    .about-bio { 
      font-size: .95rem; 
      line-height: 1.85; 
      opacity: 1; 
      margin-bottom: 1rem; 
      max-width: 650px;
      text-align: justify;
      background-image: url('{{ asset("images/bg-bio1.jpg") }}');
      background-size: cover;
      background-position: center;
      padding: 1.5rem;
      border-radius: 8px;
    }
    .about-bio strong { opacity:1; font-weight:500; }

    .org-section {
      margin-top: 2.5rem;
      padding: 0 1rem;
    }
    .org-title {
      font-family: var(--font-serif);
      font-size: clamp(1.1rem, 2vw, 1.6rem);
      color: var(--olive-text);
      margin-bottom: 1.5rem;
      line-height: 1.05;
    }

    .cv-section {
      margin-top: 2.5rem;
    }
    .cv-title {
      font-family: var(--font-serif);
      font-size: clamp(1.1rem, 2vw, 1.6rem);
      font-weight: 700;
      color: var(--olive-text);
      margin-bottom: 1rem;
      line-height: 1.05;
    }
    .cv-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 22px;
      background: var(--olive-text);
      color: var(--olive);
      border: none;
      border-radius: 24px;
      font-family: var(--font-sans);
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      text-decoration: none;
      transition: opacity 0.2s;
    }
    .cv-btn:hover { opacity: 0.85; }

    .org-carousel-wrap {
      background: #ffffff;
      border-radius: 14px;
      padding: 1rem 0;
      overflow: hidden;
    }
    .org-track-area {
      position: relative;
      height: 400px;
      width: 100%;
      max-width: 980px;
      margin: 0 auto;
      overflow: hidden;
    }
    #org-track {
      display: flex;
      align-items: center;
      gap: 28px;
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      transition: transform 0.8s cubic-bezier(0.45,0,0.2,1);
    }
    .org-card {
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      border: 1px solid rgba(74,71,48,0.1);
      border-radius: 12px;
      padding: 10px;
      background: #ffffff;
      transition: width 0.8s cubic-bezier(0.45,0,0.2,1), opacity 0.8s, box-shadow 0.8s;
      width: 150px;
      opacity: 0.55;
    }
    .org-photo {
      width: 100%;
      aspect-ratio: 3/4;
      background: #e8e4d8;
      border-radius: 8px;
      object-fit: cover;
      display: block;
    }
    .org-role {
      margin: 0;
      font-weight: 500;
      color: #3a3830;
      text-align: center;
      line-height: 1.3;
      font-size: 10px;
      transition: font-size 0.8s;
    }
    .org-event {
      margin: 0;
      color: #3a3830;
      opacity: 0.6;
      text-align: center;
      line-height: 1.3;
      font-size: 9px;
      transition: font-size 0.8s;
    }

    .org-card { cursor: pointer; }

    .org-modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.6);
      z-index: 1000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 70px 2rem 2rem;
    }
    .org-modal-overlay.active { display: flex; }

    .org-modal-wrap {
      position: relative;
      width: 320px;
    }

    .org-modal {
      background: #ffffff;
      border-radius: 16px;
      width: 320px;
      max-height: 85vh;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
    }

    .org-modal-photo-wrap {
      position: relative;
      width: 320px;
      height: 426.67px;
      background: #e8e4d8;
      overflow: hidden;
      flex-shrink: 0;
    }
    .org-modal-photo-track {
      display: flex;
      height: 100%;
      transition: transform 0.4s cubic-bezier(0.45,0,0.2,1);
    }
    .org-modal-photo-track img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      flex-shrink: 0;
    }

    .org-modal-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255,255,255,0.85);
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 18px;
      color: #3a3830;
      z-index: 2;
    }
    .org-modal-nav:hover { background: #ffffff; }
    .org-modal-nav.prev { left: 12px; }
    .org-modal-nav.next { right: 12px; }

    .org-modal-dots {
      position: absolute;
      bottom: 12px;
      left: 0; right: 0;
      display: flex;
      justify-content: center;
      gap: 6px;
      z-index: 2;
    }
    .org-modal-dot {
      width: 6px; height: 6px;
      border-radius: 50%;
      background: rgba(255,255,255,0.5);
      transition: background 0.2s;
    }
    .org-modal-dot.active { background: #ffffff; }

    .org-modal-info {
      padding: 1.25rem 1.5rem 1.5rem;
      flex-shrink: 0;
    }
    .org-modal-role {
      font-family: var(--font-serif);
      font-size: 1.3rem;
      color: #3a3830;
      margin-bottom: 4px;
    }
    .org-modal-event {
      font-size: 13px;
      color: #3a3830;
      opacity: 0.6;
      margin-bottom: 12px;
    }
    .org-modal-desc {
      font-size: 13px;
      color: #3a3830;
      opacity: 0.8;
      line-height: 1.6;
    }
    .org-modal-close {
      position: absolute;
      top: -16px;
      right: -16px;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: rgba(0,0,0,0.7);
      color: #fff;
      border: none;
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1001;
    }

    .about-subtitle {
      font-family: var(--font-serif);
      font-size: clamp(1.1rem, 2vw, 1.6rem);
      font-weight: 700;
      opacity: 0.7;
      margin-top: -0.5rem;
      margin-bottom: 1rem;
      white-space: nowrap; 
    }

    .about-layout {
      display: flex;
      gap: 3rem;
      align-items: flex-start;
      position: relative;
    }
    
    .about-text { flex: 1; min-width: 0;}
    .about-photo {
      flex-shrink: 0;
      width: 500px;
      max-width: 40%;
      margin-left: 200px;
      position: absolute;
      top: -60px;
      right: 0;
    }
    .about-photo img {
      width: 100%;
      display: block;
      border-radius: 8px;
      object-fit: contain; 
    }
    @media (max-width: 768px) {
      .about-layout { flex-direction: column; }
      .about-photo { width: 100%; max-width: 320px; }
    }

    .skills-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(180px,1fr)); gap: 1.8rem; margin-top: 1.5rem; }
    .skill-group-title { font-size:10px; letter-spacing:.16em; text-transform:uppercase; color:var(--black-text); opacity:.45; margin-bottom:10px; font-weight:500; }
    .skill-tags { display:flex; flex-wrap:wrap; gap:6px; }
    .skill-tag { padding:4px 10px; border:1px solid rgba(232,208,184,.2); border-radius:20px; font-size:12px; color:var(--black-text); opacity:.8; }

    .filter-row { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:2rem; }
    .filter-btn { padding:5px 14px; border-radius:20px; border:1px solid rgba(58,56,48,.22); background:transparent; color:var(--cream-text); font-size:12px; font-family:var(--font-sans); cursor:pointer; }
    .filter-btn.active,.filter-btn:hover { background:rgba(58,56,48,.1); }
    .project-card { background:rgba(255,255,255,.5); border:1px solid rgba(58,56,48,.1); border-radius:12px; overflow:hidden; display:flex; flex-direction:column; transition:transform .25s; }
    .project-card:hover { transform:translateY(-3px); }
    .card-img { width:100%; overflow:hidden; flex-shrink:0; }
    .card-img img { width:100%; height:100%; object-fit:cover; display:block; }
    .landscape-img { aspect-ratio:16/9; background:rgba(58,56,48,.08); }
    .portrait-img { aspect-ratio:390/844; background:rgba(58,56,48,.08); }
    .card-body { padding:.85rem; display:flex; flex-direction:column; flex:1; }
    .card-cat { display:inline-block; font-size:10px; letter-spacing:.1em; text-transform:uppercase; background:rgba(58,56,48,.08); color:var(--cream-text); padding:3px 8px; border-radius:20px; margin-bottom:6px; font-weight:500; }
    .card-title { font-family:var(--font-serif); font-size:.9rem; color:var(--cream-text); margin-bottom:4px; line-height:1.3; }
    .card-desc { font-size:11px; color:var(--cream-text); opacity:.6; line-height:1.5; margin-bottom:8px; }
    .card-tools { display:flex; flex-wrap:wrap; gap:4px; margin-bottom:8px; }
    .tool-chip { font-size:9px; padding:2px 6px; border:1px solid rgba(58,56,48,.15); border-radius:20px; color:var(--cream-text); opacity:.5; }
    .card-footer { margin-top:auto; padding-top:8px; border-top:1px solid rgba(58,56,48,.07); }
    .card-btn { display:inline-block; font-size:11px; font-weight:500; color:#F0EDE6; background:#7a5c48; text-decoration:none; padding:5px 13px; border-radius:20px; transition:opacity .2s; }
    .card-btn:hover { opacity:.85; }
    .landscape-row { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:1.2rem; }
    .portrait-row { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }

    .contact-grid { display:grid; grid-template-columns:1fr 1.3fr; gap:3.5rem; margin-top:1.5rem; }
    .contact-info p { font-size:.9rem; opacity:.7; line-height:1.8; margin-bottom:1.5rem; }
    .social-list { display:flex; flex-direction:column; gap:10px; }
    .social-item { display:flex; align-items:center; gap:10px; font-size:14px; color:var(--olive-text); text-decoration:none; opacity:.75; }
    .social-item:hover { opacity:1; }
    .social-icon { width:32px; height:32px; border:1px solid rgba(74,71,48,.25); border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:14px; flex-shrink:0; }
    .contact-form { display:flex; flex-direction:column; gap:12px; }
    .form-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .form-group { display:flex; flex-direction:column; gap:5px; }
    .form-group label { font-size:10px; letter-spacing:.12em; text-transform:uppercase; opacity:.5; font-weight:500; }
    .form-group input,.form-group textarea { background:rgba(74,71,48,.07); border:1px solid rgba(74,71,48,.18); border-radius:8px; padding:10px 14px; color:#2a2710 !important; font-family:var(--font-sans); font-size:14px; font-weight:700 !important; outline:none; resize:vertical; }
    .form-group input:focus,.form-group textarea:focus { border-color:rgba(74,71,48,.5); }
    .form-group input::placeholder,.form-group textarea::placeholder { opacity:.6; color:#2a2710; font-weight:700; }    .btn-send { align-self:flex-start; padding:10px 22px; background:var(--olive-text); color:var(--olive); border:none; border-radius:24px; font-family:var(--font-sans); font-size:13px; font-weight:500; cursor:pointer; }

    @media (max-width:640px) {
      .contact-grid { grid-template-columns:1fr; gap:2rem; }
      .form-row { grid-template-columns:1fr; }
    }

    .marquee-wrapper { 
                      overflow: hidden;
                      padding: 12px 0;
                      margin: 0 -6vw; 
                      }
    .marquee-track {
      display: flex;
      gap: 12px;
      width: max-content;
    }
    .marquee-track.scroll-left  { animation: scrollLeft  30s linear infinite; }
    .marquee-track.scroll-right { animation: scrollRight 30s linear infinite; }
    @keyframes scrollLeft  { 0% { transform: translateX(0); }    100% { transform: translateX(-50%); } }
    @keyframes scrollRight { 0% { transform: translateX(-50%); } 100% { transform: translateX(0); } }
    .tool-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 180px;
      height: 180px;
      border-radius: 16px;
      background: rgba(255,255,255,0.12);
      border: 1px solid rgba(255,255,255,0.2);
      flex-shrink: 0;
      padding: 10px;
    }
    .tool-icon-img {
      width: 120px;
      height: 120px;
      object-fit: contain;
      border-radius: 6px;
      mix-blend-mode: multiply;
    }
    .tool-icon-placeholder {
      width: 120px;
      height: 120px;
      border-radius: 6px;
      background: rgba(255,255,255,0.15);
    }
    .tool-name {
      font-size: 13px;
      font-weight: 500;
      color: rgba(255,255,255,0.9);
      text-align: center;
      line-height: 1.2;
      font-family: var(--font-sans);
    }

  </style>
</head>
<body>
<div id="app">
  <header class="site-header">
    <div class="site-logo">Welcome to Reva's Portfolio!</div>
    <nav class="site-nav"></nav>
  </header>

  <div class="stack-area" id="stackArea">

    @include('partials.folder-contact')
    @include('partials.folder-project')
    @include('partials.folder-skills')
    @include('partials.folder-about')

  </div>
</div>

<script>
  /*
    SISTEM TUMPUKAN FOLDER:
    Pakai `bottom` bukan `top` supaya lebih mudah dikontrol dari bawah layar.

    Tampilan awal:
    - contact  → bottom: 0,           height: FULL (paling belakang, paling tinggi)
    - projects → bottom: 0,           height: FULL - PEEK*1
    - skills   → bottom: 0,           height: FULL - PEEK*2
    - about    → bottom: 0,           height: FULL - PEEK*3  (paling pendek, paling depan)

    Semua folder bottom=0 (nempel di bawah), tapi height berbeda.
    Yang depan lebih pendek → atasnya lebih rendah → folder belakang muncul dari atas folder depan.
  */

  const PEEK = 40; // px folder belakang yang keliatan di atas folder depannya

  // Urutan z-index: about paling atas
  const FOLDERS = [
    { id: 'f-about',    zIndex: 40 },
    { id: 'f-skills',   zIndex: 30 },
    { id: 'f-project', zIndex: 20 },
    { id: 'f-contact',  zIndex: 10 },
  ];

  let openId = null;

  function stackH() {
    return document.getElementById('stackArea').clientHeight;
  }

 function render() {
  const h = stackH();

  FOLDERS.forEach((f, i) => {
    const el = document.getElementById(f.id);
    el.style.zIndex = f.zIndex;
    el.style.bottom = 'auto'; // selalu auto, kita pakai top saja

    if (!openId) {
      const heights = [
        Math.round(h * 0.65),
        Math.round(h * 0.75),
        Math.round(h * 0.85),
        Math.round(h * 0.95),
      ];
      const height = Math.min(heights[i], h);
      el.style.top    = (h - height) + 'px';
      el.style.height = height + 'px';
      el.querySelector('.folder-body').style.overflowY = 'hidden';

    } else {
      const activeIdx = FOLDERS.findIndex(x => x.id === openId);
      const thisIdx   = i;

      if (f.id === openId) {
      el.style.top = '28px';

      if (f.id === 'f-about') {
        requestAnimationFrame(() => {
          const innerEl = el.querySelector('.folder-inner');
          const contentHeight = innerEl.scrollHeight + 60;
          const maxAllowed = h - 28;
          el.style.height = Math.min(contentHeight, maxAllowed) + 'px';
        }
      );
  } else {
    el.style.height = (h - 28) + 'px';
  }

  el.querySelector('.folder-inner').style.overflowY = 'auto';
      } else if (thisIdx < activeIdx) {
        // folder lebih depan (about saat skill dibuka) → muncul sedikit di bawah
        el.style.top    = (h - 60) + 'px';
        el.style.height = '60px';
        el.querySelector('.folder-body').style.overflowY = 'hidden';
      } else {
        // folder lebih belakang → cuma tab keliatan di atas folder aktif
        el.style.top    = '28px';
        el.style.height = '28px';
        el.querySelector('.folder-body').style.overflowY = 'hidden';
      }
    }
  });

  document.querySelectorAll('.nav-btn').forEach(b => {
    b.classList.toggle('active', b.dataset.target === openId);
  });
}

  function toggle(targetId) {
    openId = (openId === targetId) ? null : targetId;
    render();
    setTimeout(adjustAboutHeight, 50);
  }

  document.querySelectorAll('.folder-tab, .nav-btn').forEach(el => {
    el.addEventListener('click', () => toggle(el.dataset.target));
  });

  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const f = btn.dataset.filter;
      document.querySelectorAll('.project-card').forEach(c => {
        c.style.display = (f === 'all' || c.dataset.category === f) ? '' : 'none';
      });
    });
  });

  function adjustAboutHeight() {
  if (openId !== 'f-about') return;
  
  const el = document.getElementById('f-about');
  const innerEl = el.querySelector('.folder-inner');
  const h = stackH();
  
  const contentHeight = innerEl.scrollHeight + 60;
  const maxAllowed = h - 28;
  el.style.height = Math.min(contentHeight, maxAllowed) + 'px';
}

  window.addEventListener('resize', render);
  render();
</script>
<script>
  // Grain canvas overlay
  const canvas = document.createElement('canvas');
  canvas.width = 256; canvas.height = 256;
  const ctx = canvas.getContext('2d');
  const imageData = ctx.createImageData(256, 256);
  for (let i = 0; i < imageData.data.length; i += 4) {
    const v = Math.random() * 255;
    imageData.data[i] = v;
    imageData.data[i+1] = v;
    imageData.data[i+2] = v;
    imageData.data[i+3] = 18; // opacity grain (0-255), naik turunin ini
  }
  ctx.putImageData(imageData, 0, 0);
  const grainUrl = canvas.toDataURL();

  document.querySelectorAll('.folder-body').forEach(el => {
  const grainLayer = document.createElement('div');
  grainLayer.style.position = 'absolute';
  grainLayer.style.inset = '0';
  grainLayer.style.pointerEvents = 'none';
  grainLayer.style.zIndex = '0';
  grainLayer.style.backgroundImage = `url(${grainUrl})`;
  grainLayer.style.backgroundRepeat = 'repeat';
  grainLayer.style.backgroundSize = '256px 256px';
  el.appendChild(grainLayer);
  });
</script>
<script>
  const orgItems = [
    { role: "Ketua Pelaksana", event: "Scibi Class UPNVJT", desc: "Scibi Class merupakan Kelas Mentoring Essay, KTI, dan BMC yang berlangsung selama 2 kali pertemuan. Pertemuan pertama yaitu Webinar dan yang kedua adalah Mentoring Session. Pemateri dipilih berdasarkan keahhlian, ada dari Universitas Airlangga dan UPN Veteran Jawa Timur. Kegiatan ini berhasil mendatangkan 100 lebih peserta dari mahasiswa UPNVJT.", photos: ["sc1.png","sc2.png","sc3.png","sc4.png","sc5.png"] },
    { role: "Pemateri", event: "Syntax Pemandu Fasilkom", desc: "Terpilih menjadi pemateri dalam kegiatan pengembangan mahasiswa baru yaitu LKMM-TD Fakultas Ilmu Komputer di UPNVJT. Pada kesempatan tersebut saya membawakan materi tentang Sponsorship dan Negosiasi. Dipercaya membawakan materi tersebut karena pengalaman dan keahlian yang saya miliki.", photos: ["pp1.png","pp2.png","pp3.png","pp4.png"] },
    { role: "Staff Ahli Ilmiah", event: "Penalaran & Kreativitas UPNVJT", desc: "Pada periode pertama kepengurusan, saya diamanahi menjadi badan inti yaitu Staff Ahli Ilmiah di Bidang Penelitian dan Pengembangan. Banyak sekali kegiatan yang telah saya ikuti selama 1 periode. Serta, saya juga wajib menyelesaikan program kerja usulan bidang yaitu Scibi Class untuk menjadi Ketua Pelaksana.", photos: ["pnk-cover.png","pnk1.png","pnk5.png","pnk2.png","pnk3.png","pnk4.png"] },
    { role: "Koordinator Acara", event: "Bina Desa Jilid III UPNVJT", desc: "Bina Desa Jilid III merupakan kegiatan sosial dari UKM P&K yang bertujuan untuk memberikan kontribusi positif kepada masyarakat desa. Kegiatan berlangsung selama 3 hari 2 malam di Kecamatan Jambon, Sidoarjo. Sebagai Koordinator Acara, saya berhasil menyelesaikan 5 kegiatan utama dan memenuhi KPI yang diharapkan yaitu kehadiran peserta tidak kurang dari 10 dan pemenuhan TTD partisipan pada banner. Kegiatan sukses tak kurang suatu apapun.", photos: ["bd-cover.png","bd1.png","bd2.png","bd3.png","bd4.png","bd5.png","bd6.png","bd7.png"] },
    { role: "Koordinator Acara", event: "Ospek DIMENSI UPNVJT", desc: "DIMENSI atau Studi Mengenal Sistem Informasi merupakan kegiatan orientasi mahasiswa baru Sistem Informasi UPNVJT yang pertama. Ada 3 tahap yaitu DIMENSI, EDISI, dan PENSI. Pada tahap pertama ini, sebagai divisi acara kami berhasil memperkenalkan aturan-aturan serta segala kebijakan terkait lingkungan Sistem Informasi. Kegiatan berlangsung selama 3 hari.", photos: ["d1.png","d2.png","d3.png","d4.png"] },
    { role: "Liaison Officer (LO)", event: "FKMBMIK FASILKOM UPNVJT", desc: "FKBMIK merupakan kegiatan tahunan Fakultas Ilmu Komputer. Kegiatan ini bertujuan untuk menyambung silaturrahmi Fakultas Ilmu Komputer antara 3 UPN di Indonesia yaitu UPNVJT, UPNVJ, dan UPNVY. Kali ini, tuan rumahnya yaitu UPNVJT dan saya diamanahi menjadi LO untuk mengarahkan tamu-tamu khususnya UPNVJ dan UPNVY. Mengenalkan lingkungan kampus serta daerah Surabaya khususnya monumen bersejarah dan tempat wisata.", photos: ["fkbmik1.png","fkbmik2.png","fkbmik3.png"] } 
  ];

  const ORG_SIDE_W = 150;
  const ORG_CENTER_W = 220;
  const ORG_GAP = 28;
  const orgTrack = document.getElementById('org-track');
  const orgLoop = [...orgItems, ...orgItems, ...orgItems];
  const orgBaseStart = orgItems.length;
  let orgCenterPos = orgBaseStart + 2;

  function buildOrgCard(item) {
    const card = document.createElement('div');
    card.className = 'org-card';

    const photo = document.createElement('img');
    photo.className = 'org-photo';
    photo.src = '{{ asset("images/") }}/' + item.photos[0];
    photo.alt = '';

    const role = document.createElement('p');
    role.className = 'org-role';
    role.textContent = item.role;

    const event = document.createElement('p');
    event.className = 'org-event';
    event.textContent = item.event;

    card.appendChild(photo);
    card.appendChild(role);
    card.appendChild(event);

    card.addEventListener('click', () => openOrgModal(item));

    return card;
  }

  function renderOrgTrack() {
    orgTrack.innerHTML = '';
    orgLoop.forEach(item => orgTrack.appendChild(buildOrgCard(item)));
  }

  function applyOrgStates() {
    const cards = orgTrack.children;
    for (let i = 0; i < cards.length; i++) {
      const isCenter = i === orgCenterPos;
      const card = cards[i];
      card.style.width = (isCenter ? ORG_CENTER_W : ORG_SIDE_W) + 'px';
      card.style.opacity = isCenter ? '1' : '0.55';
      card.style.boxShadow = isCenter ? '0 8px 22px rgba(74,71,48,0.22)' : 'none';
      card.style.zIndex = isCenter ? '2' : '1';
      card.querySelector('.org-role').style.fontSize = isCenter ? '15px' : '12px';
      card.querySelector('.org-event').style.fontSize = isCenter ? '13px' : '11px';
    }
  }

  function positionOrgTrack(animate) {
    orgTrack.style.transition = animate ? 'transform 0.8s cubic-bezier(0.45,0,0.2,1)' : 'none';
    let widthBefore = 0;
    for (let i = 0; i < orgCenterPos; i++) {
      widthBefore += ORG_SIDE_W + ORG_GAP;
    }
    const containerW = orgTrack.parentElement.offsetWidth;
    const targetX = (containerW / 2) - widthBefore - (ORG_CENTER_W / 2);
    orgTrack.style.transform = `translateX(${targetX}px)`;
  }

  renderOrgTrack();
  applyOrgStates();
  positionOrgTrack(false);

  function orgTick() {
    if (orgModalOverlay.classList.contains('active')) return;
    orgCenterPos++;
    applyOrgStates();
    positionOrgTrack(true);

    if (orgCenterPos >= orgBaseStart + orgItems.length) {
      setTimeout(() => {
        orgCenterPos -= orgItems.length;
        positionOrgTrack(false);
        applyOrgStates();
      }, 820);
    }
  }

  setInterval(orgTick, 3000);
  window.addEventListener('resize', () => positionOrgTrack(false));

  const orgModalOverlay = document.getElementById('orgModalOverlay');
  const orgModalTrack = document.getElementById('orgModalTrack');
  const orgModalDots = document.getElementById('orgModalDots');
  const orgModalRole = document.getElementById('orgModalRole');
  const orgModalEvent = document.getElementById('orgModalEvent');
  const orgModalDesc = document.getElementById('orgModalDesc');
  const orgModalPrev = document.getElementById('orgModalPrev');
  const orgModalNext = document.getElementById('orgModalNext');
  const orgModalClose = document.getElementById('orgModalClose');

  let modalPhotoIndex = 0;
  let modalPhotosCount = 0;

  function openOrgModal(item) {
    orgModalRole.textContent = item.role;
    orgModalEvent.textContent = item.event;
    orgModalDesc.textContent = item.desc;

    orgModalTrack.innerHTML = '';
    item.photos.forEach(p => {
      const img = document.createElement('img');
      img.src = '{{ asset("images/") }}/' + p;
      img.alt = '';
      orgModalTrack.appendChild(img);
    });

    orgModalDots.innerHTML = '';
    item.photos.forEach((p, i) => {
      const dot = document.createElement('div');
      dot.className = 'org-modal-dot' + (i === 0 ? ' active' : '');
      orgModalDots.appendChild(dot);
    });

    modalPhotoIndex = 0;
    modalPhotosCount = item.photos.length;
    updateModalPhoto(false);

    orgModalOverlay.classList.add('active');
  }

  function updateModalPhoto(animate) {
    orgModalTrack.style.transition = animate ? 'transform 0.4s cubic-bezier(0.45,0,0.2,1)' : 'none';
    orgModalTrack.style.transform = `translateX(${-modalPhotoIndex * 100}%)`;
    const dots = orgModalDots.children;
    for (let i = 0; i < dots.length; i++) {
      dots[i].classList.toggle('active', i === modalPhotoIndex);
    }
  }

  orgModalPrev.addEventListener('click', () => {
    modalPhotoIndex = (modalPhotoIndex - 1 + modalPhotosCount) % modalPhotosCount;
    updateModalPhoto(true);
  });
  orgModalNext.addEventListener('click', () => {
    modalPhotoIndex = (modalPhotoIndex + 1) % modalPhotosCount;
    updateModalPhoto(true);
  });
  orgModalClose.addEventListener('click', () => {
    orgModalOverlay.classList.remove('active');
  });
  orgModalOverlay.addEventListener('click', (e) => {
    if (e.target === orgModalOverlay) orgModalOverlay.classList.remove('active');
  });
</script>
<script>
  window.addEventListener('load', () => {
    if (typeof render === 'function') render();
  });
</script>
<script>
  window.addEventListener('load', () => {
    adjustAboutHeight();
  });
</script>
</body>
</html>