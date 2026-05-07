<?php require 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Nitte University — Alumni Network</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    /* ── CSS Variables ──────────────────────────────────────────── */
    :root {
      --navy:   #0d1b2a;
      --blue:   #1a4f8a;
      --sky:    #3b82f6;
      --teal:   #0ea5e9;
      --gold:   #f0a500;
      --cream:  #f8f5ef;
      --white:  #ffffff;
      --gray50: #f9fafb;
      --gray100:#f0f4f8;
      --gray300:#cbd5e1;
      --gray500:#64748b;
      --gray700:#334155;
      --shadow-sm: 0 2px 8px rgba(13,27,42,0.08);
      --shadow-md: 0 8px 30px rgba(13,27,42,0.12);
      --shadow-lg: 0 20px 60px rgba(13,27,42,0.16);
      --radius:  12px;
      --nav-h:   70px;
      --transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
    }

    /* ── Reset & Base ───────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--cream);
      color: var(--navy);
      line-height: 1.6;
    }
    img { display: block; max-width: 100%; }
    a { text-decoration: none; color: inherit; }
    button { font-family: inherit; cursor: pointer; border: none; background: none; }

    /* ── Utility ─────────────────────────────────────────────────── */
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .section-label {
      display: inline-block;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--teal);
      margin-bottom: 12px;
    }
    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 4vw, 2.8rem);
      font-weight: 700;
      color: var(--navy);
      line-height: 1.2;
    }
    .section-sub {
      font-size: 1.05rem;
      color: var(--gray500);
      max-width: 560px;
      margin-top: 12px;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 28px;
      border-radius: 50px;
      font-size: 0.9rem;
      font-weight: 600;
      transition: var(--transition);
    }
    .btn-primary {
      background: var(--sky);
      color: var(--white);
      box-shadow: 0 4px 20px rgba(59,130,246,0.35);
    }
    .btn-primary:hover { background: var(--blue); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(59,130,246,0.4); }
    .btn-outline {
      border: 2px solid rgba(255,255,255,0.5);
      color: var(--white);
    }
    .btn-outline:hover { background: rgba(255,255,255,0.1); border-color: var(--white); }
    .btn-gold { background: var(--gold); color: var(--navy); }
    .btn-gold:hover { background: #d48f00; transform: translateY(-2px); }

    /* ── Top Banner ──────────────────────────────────────────────── */
    .top-banner {
      background: var(--navy);
      color: rgba(255,255,255,0.7);
      text-align: center;
      font-size: 0.8rem;
      padding: 8px 16px;
      letter-spacing: 0.04em;
    }
    .top-banner span { color: var(--gold); font-weight: 600; }

    /* ── Navbar ──────────────────────────────────────────────────── */
    nav {
      position: sticky;
      top: 0;
      z-index: 1000;
      height: var(--nav-h);
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--gray100);
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }
    .nav-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 100%;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .logo-icon {
      width: 40px; height: 40px;
      background: linear-gradient(135deg, var(--blue), var(--teal));
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Playfair Display', serif;
      font-size: 1.2rem; font-weight: 900;
      color: var(--white);
    }
    .logo-text { line-height: 1.1; }
    .logo-text strong {
      display: block;
      font-family: 'Playfair Display', serif;
      font-size: 1rem; font-weight: 700;
      color: var(--navy);
    }
    .logo-text span { font-size: 0.72rem; color: var(--gray500); }

    .nav-links {
      display: flex;
      list-style: none;
      gap: 4px;
    }
    .nav-links a {
      padding: 8px 16px;
      border-radius: 8px;
      font-size: 0.88rem;
      font-weight: 500;
      color: var(--gray700);
      transition: var(--transition);
    }
    .nav-links a:hover, .nav-links a.active {
      color: var(--blue);
      background: rgba(59,130,246,0.08);
    }

    .nav-actions { display: flex; align-items: center; gap: 10px; }
    .nav-login {
      font-size: 0.85rem; font-weight: 500;
      color: var(--blue); padding: 8px 16px;
      border: 1.5px solid var(--sky);
      border-radius: 8px; transition: var(--transition);
    }
    .nav-login:hover { background: var(--sky); color: var(--white); }
    .nav-register {
      font-size: 0.85rem; font-weight: 600;
      color: var(--white);
      background: var(--blue);
      padding: 8px 18px;
      border-radius: 8px; transition: var(--transition);
    }
    .nav-register:hover { background: var(--navy); transform: translateY(-1px); }

    /* Hamburger */
    .hamburger {
      display: none; flex-direction: column; gap: 5px; padding: 4px;
    }
    .hamburger span {
      display: block; width: 22px; height: 2px;
      background: var(--navy); border-radius: 2px; transition: var(--transition);
    }
    .hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
    .hamburger.open span:nth-child(2) { opacity: 0; }
    .hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px,-5px); }

    /* Mobile nav overlay */
    .mobile-menu {
      display: none;
      position: fixed;
      top: var(--nav-h);
      left: 0; right: 0;
      background: var(--white);
      border-bottom: 1px solid var(--gray100);
      padding: 16px 24px 24px;
      box-shadow: var(--shadow-md);
      z-index: 999;
      flex-direction: column; gap: 8px;
    }
    .mobile-menu.open { display: flex; }
    .mobile-menu a {
      display: block; padding: 12px 16px;
      border-radius: 8px; font-weight: 500;
      color: var(--gray700); transition: var(--transition);
    }
    .mobile-menu a:hover { background: var(--gray100); color: var(--blue); }
    .mobile-menu-actions {
      display: flex; gap: 10px; margin-top: 8px;
    }
    .mobile-menu-actions a { flex: 1; text-align: center; }

    /* ── Hero Section ────────────────────────────────────────────── */
    #home {
      min-height: calc(100vh - var(--nav-h) - 36px);
      background: linear-gradient(135deg, var(--navy) 0%, #0f2f56 60%, #163a6b 100%);
      position: relative; overflow: hidden;
      display: flex; align-items: center;
    }
    .hero-grid {
      /* decorative grid lines */
      position: absolute; inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
      background-size: 60px 60px;
    }
    .hero-glow {
      position: absolute;
      width: 700px; height: 700px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(59,130,246,0.18) 0%, transparent 70%);
      top: -200px; right: -200px;
    }
    .hero-glow2 {
      position: absolute;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(14,165,233,0.12) 0%, transparent 70%);
      bottom: -150px; left: -100px;
    }
    .hero-content {
      position: relative; z-index: 2;
      max-width: 1200px; margin: 0 auto; padding: 80px 24px;
      display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;
    }
    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 50px; padding: 6px 14px;
      font-size: 0.8rem; color: rgba(255,255,255,0.8);
      margin-bottom: 24px; backdrop-filter: blur(4px);
    }
    .hero-badge-dot { width: 8px; height: 8px; background: var(--teal); border-radius: 50%; animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(1.2)} }
    .hero-text h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2.4rem, 5vw, 4rem);
      font-weight: 900;
      color: var(--white);
      line-height: 1.1;
      margin-bottom: 20px;
    }
    .hero-text h1 .accent { color: var(--gold); }
    .hero-text p {
      font-size: 1.1rem; color: rgba(255,255,255,0.7);
      max-width: 460px; margin-bottom: 36px;
    }
    .hero-cta { display: flex; gap: 14px; flex-wrap: wrap; }
    .hero-stats {
      display: flex; gap: 32px; margin-top: 48px;
      padding-top: 32px; border-top: 1px solid rgba(255,255,255,0.1);
    }
    .hero-stat-num {
      font-family: 'Playfair Display', serif;
      font-size: 2rem; font-weight: 700; color: var(--white);
    }
    .hero-stat-num span { color: var(--gold); }
    .hero-stat-label { font-size: 0.78rem; color: rgba(255,255,255,0.5); margin-top: 2px; letter-spacing: 0.05em; text-transform: uppercase; }

    /* Hero Card Visual */
    .hero-visual { display: flex; flex-direction: column; gap: 16px; }
    .hero-card {
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: 16px; padding: 20px 24px;
      backdrop-filter: blur(12px); transition: var(--transition);
    }
    .hero-card:hover { transform: translateY(-4px); background: rgba(255,255,255,0.1); }
    .hc-header { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
    .hc-avatar {
      width: 42px; height: 42px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem; font-weight: 700; color: var(--white);
    }
    .hc-info strong { display: block; font-size: 0.9rem; color: var(--white); }
    .hc-info span { font-size: 0.75rem; color: rgba(255,255,255,0.5); }
    .hc-badge {
      margin-left: auto; padding: 4px 10px;
      border-radius: 20px; font-size: 0.72rem; font-weight: 600;
    }
    .badge-green { background: rgba(34,197,94,0.2); color: #4ade80; }
    .badge-blue  { background: rgba(59,130,246,0.2); color: #93c5fd; }
    .badge-gold  { background: rgba(240,165,0,0.2); color: var(--gold); }
    .hc-body { font-size: 0.82rem; color: rgba(255,255,255,0.65); }
    .hc-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid rgba(255,255,255,0.06); }
    .hc-row:last-child { border: none; }
    .hc-val { color: rgba(255,255,255,0.9); font-weight: 500; }
    .hc-event-title { font-size: 0.88rem; font-weight: 600; color: var(--white); }
    .hc-event-date { font-size: 0.76rem; color: var(--teal); margin-top: 4px; }
    .hc-progress-label { display: flex; justify-content: space-between; font-size: 0.75rem; color: rgba(255,255,255,0.5); margin-top: 8px; margin-bottom: 4px; }
    .hc-bar { height: 4px; border-radius: 2px; background: rgba(255,255,255,0.1); overflow: hidden; }
    .hc-fill { height: 100%; border-radius: 2px; background: linear-gradient(90deg, var(--sky), var(--teal)); }

    /* ── About Section ───────────────────────────────────────────── */
    #about {
      padding: 100px 0;
      background: var(--white);
    }
    .about-grid {
      display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;
    }
    .about-img-wrap {
      position: relative; border-radius: 20px; overflow: hidden;
    }
    .about-img-placeholder {
      aspect-ratio: 4/3;
      background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 60%, var(--teal) 100%);
      border-radius: 20px;
      display: flex; align-items: center; justify-content: center;
      flex-direction: column; gap: 16px;
    }
    .about-img-icon { font-size: 4rem; }
    .about-img-text { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: rgba(255,255,255,0.8); text-align: center; }
    .about-blob {
      position: absolute; bottom: -20px; right: -20px;
      width: 100px; height: 100px;
      background: var(--gold);
      border-radius: 50%; opacity: 0.15;
    }
    .about-features { display: flex; flex-direction: column; gap: 16px; margin-top: 32px; }
    .feat-item {
      display: flex; gap: 16px; align-items: flex-start;
      padding: 16px 20px; border-radius: var(--radius);
      border: 1px solid var(--gray100);
      transition: var(--transition);
    }
    .feat-item:hover { border-color: var(--sky); box-shadow: var(--shadow-sm); transform: translateX(4px); }
    .feat-icon {
      width: 40px; height: 40px; flex-shrink: 0;
      border-radius: 10px; background: rgba(59,130,246,0.1);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem;
    }
    .feat-text strong { display: block; font-size: 0.9rem; font-weight: 600; color: var(--navy); }
    .feat-text p { font-size: 0.82rem; color: var(--gray500); margin-top: 2px; }

    /* ── Events Section ──────────────────────────────────────────── */
    #events {
      padding: 100px 0;
      background: var(--cream);
    }
    .events-header {
      display: flex; justify-content: space-between; align-items: flex-end;
      margin-bottom: 40px; flex-wrap: wrap; gap: 20px;
    }
    .events-controls { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
    .search-wrap {
      position: relative; display: flex; align-items: center;
    }
    .search-icon {
      position: absolute; left: 12px;
      color: var(--gray500); font-size: 0.9rem; pointer-events: none;
    }
    #event-search {
      padding: 10px 16px 10px 38px;
      border: 1.5px solid var(--gray300);
      border-radius: 10px;
      font-family: inherit; font-size: 0.88rem;
      background: var(--white); color: var(--navy);
      width: 240px; transition: var(--transition);
      outline: none;
    }
    #event-search:focus { border-color: var(--sky); box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
    #category-filter {
      padding: 10px 14px; border: 1.5px solid var(--gray300); border-radius: 10px;
      font-family: inherit; font-size: 0.88rem; background: var(--white); color: var(--navy);
      outline: none; cursor: pointer; transition: var(--transition);
    }
    #category-filter:focus { border-color: var(--sky); }

    .events-tabs {
      display: flex; gap: 4px; margin-bottom: 32px;
      background: var(--white); padding: 4px;
      border-radius: 12px; display: inline-flex;
      box-shadow: var(--shadow-sm);
    }
    .tab-btn {
      padding: 8px 22px; border-radius: 9px;
      font-size: 0.87rem; font-weight: 500; color: var(--gray500);
      transition: var(--transition);
    }
    .tab-btn.active { background: var(--blue); color: var(--white); }
    .tab-btn:hover:not(.active) { color: var(--blue); background: var(--gray50); }

    .events-grid {
      display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;
    }
    .event-card {
      background: var(--white); border-radius: 16px;
      border: 1px solid var(--gray100);
      overflow: hidden; transition: var(--transition);
      display: flex; flex-direction: column;
      box-shadow: var(--shadow-sm);
    }
    .event-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: var(--gray300); }
    .event-card-banner {
      height: 90px; position: relative; display: flex;
      align-items: center; justify-content: center;
    }
    .event-card-banner .banner-icon { font-size: 2.2rem; position: relative; z-index: 1; }
    .event-card-banner::after {
      content: ''; position: absolute; inset: 0;
      background: rgba(255,255,255,0.08);
    }
    .event-card-body { padding: 20px; flex: 1; }
    .event-meta {
      display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 12px;
    }
    .event-cat {
      font-size: 0.72rem; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase;
      padding: 3px 9px; border-radius: 20px;
    }
    .cat-academic  { background: rgba(59,130,246,0.1); color: var(--blue); }
    .cat-social    { background: rgba(240,165,0,0.1); color: #b07600; }
    .cat-career    { background: rgba(16,185,129,0.1); color: #059669; }
    .cat-cultural  { background: rgba(139,92,246,0.1); color: #7c3aed; }
    .cat-sports    { background: rgba(239,68,68,0.1); color: #dc2626; }
    .event-status {
      font-size: 0.72rem; font-weight: 600;
      padding: 3px 9px; border-radius: 20px; margin-left: auto;
    }
    .status-upcoming { background: rgba(14,165,233,0.1); color: var(--teal); }
    .status-past     { background: var(--gray100); color: var(--gray500); }
    .event-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.05rem; font-weight: 700; color: var(--navy); margin-bottom: 8px;
    }
    .event-desc { font-size: 0.83rem; color: var(--gray500); line-height: 1.6; }
    .event-card-footer {
      padding: 14px 20px; border-top: 1px solid var(--gray100);
      display: flex; align-items: center; justify-content: space-between; gap: 10px;
    }
    .event-date-info { display: flex; align-items: center; gap: 6px; font-size: 0.8rem; color: var(--gray500); }
    .event-date-info .di { font-size: 0.85rem; }
    .reg-btn {
      font-size: 0.8rem; font-weight: 600;
      padding: 7px 16px; border-radius: 8px;
      background: var(--blue); color: var(--white);
      transition: var(--transition);
    }
    .reg-btn:hover { background: var(--navy); }
    .reg-btn.disabled { background: var(--gray300); color: var(--gray500); cursor: default; }

    .no-results {
      grid-column: 1/-1; text-align: center;
      padding: 60px 24px; color: var(--gray500);
    }
    .no-results .nr-icon { font-size: 3rem; margin-bottom: 12px; }
    .no-results p { font-size: 1rem; }

    /* ── Contact Section ─────────────────────────────────────────── */
    #contact {
      padding: 100px 0;
      background: var(--white);
    }
    .contact-grid {
      display: grid; grid-template-columns: 1fr 1.2fr; gap: 60px; align-items: start;
    }
    .contact-info { display: flex; flex-direction: column; gap: 24px; }
    .ci-card {
      display: flex; gap: 16px; align-items: flex-start;
      padding: 20px; background: var(--gray50);
      border-radius: var(--radius); border: 1px solid var(--gray100);
    }
    .ci-icon {
      width: 44px; height: 44px; flex-shrink: 0;
      border-radius: 10px; background: linear-gradient(135deg, var(--blue), var(--teal));
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem; color: var(--white);
    }
    .ci-text strong { display: block; font-size: 0.88rem; font-weight: 600; color: var(--navy); }
    .ci-text span { font-size: 0.82rem; color: var(--gray500); }

    /* Contact Form */
    .contact-form-wrap {
      background: var(--white);
      border: 1px solid var(--gray100);
      border-radius: 20px; padding: 36px;
      box-shadow: var(--shadow-md);
    }
    .cf-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem; font-weight: 700; color: var(--navy); margin-bottom: 24px;
    }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 18px; }
    .form-group label { font-size: 0.83rem; font-weight: 600; color: var(--gray700); }
    .form-group input,
    .form-group textarea,
    .form-group select {
      padding: 11px 14px;
      border: 1.5px solid var(--gray300);
      border-radius: 10px;
      font-family: inherit; font-size: 0.88rem; color: var(--navy);
      background: var(--gray50); outline: none; transition: var(--transition);
      resize: vertical;
    }
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
      border-color: var(--sky); background: var(--white);
      box-shadow: 0 0 0 3px rgba(59,130,246,0.08);
    }
    .form-group input.error,
    .form-group textarea.error { border-color: #ef4444; }
    .field-error { font-size: 0.75rem; color: #ef4444; margin-top: 2px; }
    .form-submit {
      width: 100%; padding: 14px;
      background: linear-gradient(135deg, var(--blue), var(--teal));
      color: var(--white); border-radius: 10px;
      font-family: inherit; font-size: 0.95rem; font-weight: 600;
      cursor: pointer; border: none; transition: var(--transition);
      box-shadow: 0 4px 20px rgba(59,130,246,0.3);
    }
    .form-submit:hover { opacity: 0.9; transform: translateY(-2px); }
    .form-success {
      display: none; text-align: center; padding: 24px;
      background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.2);
      border-radius: 10px; color: #16a34a; font-size: 0.92rem; font-weight: 500;
    }
    .form-success.show { display: block; }
    .form-success .fs-icon { font-size: 2rem; margin-bottom: 8px; }

    /* ── Footer ──────────────────────────────────────────────────── */
    footer {
      background: var(--navy);
      padding: 60px 0 0;
      color: rgba(255,255,255,0.6);
    }
    .footer-grid {
      display: flex; justify-content: center;
      padding-bottom: 48px;
    }
    .footer-brand { text-align: center; max-width: 380px; }
    .footer-brand .logo-icon { margin: 0 auto 16px; }
    .footer-brand p { font-size: 0.85rem; line-height: 1.7; }
    .footer-social { justify-content: center; }
    .footer-social { display: flex; gap: 10px; margin-top: 20px; }
    .social-btn {
      width: 36px; height: 36px;
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 8px; display: flex; align-items: center; justify-content: center;
      font-size: 0.85rem; color: rgba(255,255,255,0.6); transition: var(--transition);
    }
    .social-btn:hover { background: var(--sky); border-color: var(--sky); color: var(--white); }
    .footer-col h4 { font-size: 0.88rem; font-weight: 600; color: var(--white); margin-bottom: 16px; }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
    .footer-col ul a { font-size: 0.83rem; color: rgba(255,255,255,0.5); transition: var(--transition); }
    .footer-col ul a:hover { color: var(--teal); }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.07);
      padding: 20px 0; display: flex;
      justify-content: space-between; align-items: center;
      font-size: 0.78rem; flex-wrap: wrap; gap: 8px;
    }

    /* ── Modal ───────────────────────────────────────────────────── */
    .modal-overlay {
      display: none; position: fixed; inset: 0;
      background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);
      z-index: 2000; align-items: center; justify-content: center; padding: 20px;
    }
    .modal-overlay.open { display: flex; }
    .modal {
      background: var(--white); border-radius: 20px;
      padding: 36px; max-width: 440px; width: 100%;
      box-shadow: var(--shadow-lg); position: relative;
      animation: slideUp 0.3s ease;
    }
    @keyframes slideUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
    .modal-close {
      position: absolute; top: 16px; right: 16px;
      width: 32px; height: 32px; border-radius: 50%;
      background: var(--gray100); color: var(--gray700);
      display: flex; align-items: center; justify-content: center;
      font-size: 1rem; cursor: pointer; border: none;
      transition: var(--transition);
    }
    .modal-close:hover { background: var(--gray300); }
    .modal-logo { text-align: center; margin-bottom: 24px; }
    .modal-logo .logo-icon { margin: 0 auto 10px; width: 48px; height: 48px; font-size: 1.4rem; }
    .modal-logo h3 { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--navy); }
    .modal-logo p { font-size: 0.83rem; color: var(--gray500); margin-top: 4px; }
    .modal-tabs { display: flex; gap: 0; margin-bottom: 24px; border-radius: 10px; overflow: hidden; border: 1.5px solid var(--gray200); }
    .modal-tab {
      flex: 1; padding: 10px; text-align: center;
      font-size: 0.88rem; font-weight: 500; color: var(--gray500);
      cursor: pointer; transition: var(--transition); background: var(--white);
    }
    .modal-tab.active { background: var(--blue); color: var(--white); }

    /* ── Toast ───────────────────────────────────────────────────── */
    .toast {
      position: fixed; bottom: 24px; right: 24px;
      background: var(--navy); color: var(--white);
      padding: 14px 20px; border-radius: 12px;
      font-size: 0.87rem; font-weight: 500;
      box-shadow: var(--shadow-lg); z-index: 3000;
      display: flex; align-items: center; gap: 10px;
      transform: translateY(100px); opacity: 0;
      transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
    }
    .toast.show { transform: translateY(0); opacity: 1; }
    .toast .toast-icon { font-size: 1.1rem; }

    /* ── Scroll to top ───────────────────────────────────────────── */
    #scroll-top {
      position: fixed; bottom: 24px; left: 24px;
      width: 42px; height: 42px; border-radius: 50%;
      background: var(--blue); color: var(--white);
      display: flex; align-items: center; justify-content: center;
      font-size: 1rem; cursor: pointer; border: none;
      box-shadow: var(--shadow-md); transition: var(--transition);
      opacity: 0; pointer-events: none; z-index: 1000;
    }
    #scroll-top.show { opacity: 1; pointer-events: all; }
    #scroll-top:hover { background: var(--navy); transform: translateY(-3px); }

    /* ── Responsive ──────────────────────────────────────────────── */
    @media (max-width: 900px) {
      .nav-links, .nav-actions { display: none; }
      .hamburger { display: flex; }
      .hero-content { grid-template-columns: 1fr; padding: 60px 24px; }
      .hero-visual { display: none; }
      .about-grid { grid-template-columns: 1fr; gap: 40px; }
      .contact-grid { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 600px) {
      .hero-stats { gap: 20px; flex-wrap: wrap; }
      .events-header { flex-direction: column; align-items: flex-start; }
      .form-row { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr; }
      .footer-bottom { flex-direction: column; text-align: center; }
    }
  </style>
</head>
<body>

  <!-- Top Banner -->
  <div class="top-banner">
    🎓 Annual Alumni Meet 2025 — <span>Register Now</span> &nbsp;|&nbsp; Nominations open for Distinguished Alumni Award
  </div>

  <!-- ── NAVBAR ── -->
  <nav id="navbar">
    <div class="container nav-inner">
      <a href="#home" class="logo">
        <div class="logo-icon">N</div>
        <div class="logo-text">
          <strong>Nitte University</strong>
          <span>Alumni Network</span>
        </div>
      </a>

      <ul class="nav-links" id="navLinks">
        <li><a href="#home" class="active" onclick="setActive(this)">Home</a></li>
        <li><a href="#about" onclick="setActive(this)">About</a></li>
        <li><a href="#events" onclick="setActive(this)">Events</a></li>
        <li><a href="#contact" onclick="setActive(this)">Contact</a></li>
      </ul>

      <div class="nav-actions">
        <button class="nav-login btn" onclick="openModal('login')">Log In</button>
        <button class="nav-register btn" onclick="openModal('register')">Join Network</button>
      </div>

      <button class="hamburger" id="hamburger" onclick="toggleMenu()" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="#home" onclick="toggleMenu()">🏠 Home</a>
    <a href="#about" onclick="toggleMenu()">ℹ️ About</a>
    <a href="#events" onclick="toggleMenu()">📅 Events</a>
    <a href="#contact" onclick="toggleMenu()">✉️ Contact</a>
    <div class="mobile-menu-actions">
      <button class="nav-login btn" style="flex:1;text-align:center" onclick="toggleMenu();openModal('login')">Log In</button>
      <button class="nav-register btn" style="flex:1;text-align:center" onclick="toggleMenu();openModal('register')">Join</button>
    </div>
  </div>

  <!-- ── HOME / HERO ── -->
  <section id="home">
    <div class="hero-grid"></div>
    <div class="hero-glow"></div>
    <div class="hero-glow2"></div>
    <div class="hero-content">
      <div class="hero-text">
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          Over 24,000 alumni connected worldwide
        </div>
        <h1>Welcome to<br>the Alumni <span class="accent">Network</span></h1>
        <p>Stay connected, grow together. Nitte University's alumni community bridges generations of knowledge, mentorship, and opportunity.</p>
        <div class="hero-cta">
          <button class="btn btn-primary" onclick="openModal('register')">
            🎓 Join the Network
          </button>
          <a href="#events" class="btn btn-outline">
            📅 Upcoming Events
          </a>
        </div>
        <div class="hero-stats">
          <div>
            <div class="hero-stat-num">24<span>K+</span></div>
            <div class="hero-stat-label">Alumni Members</div>
          </div>
          <div>
            <div class="hero-stat-num">180<span>+</span></div>
            <div class="hero-stat-label">Countries</div>
          </div>
          <div>
            <div class="hero-stat-num">92<span>%</span></div>
            <div class="hero-stat-label">Employment Rate</div>
          </div>
        </div>
      </div>

      <!-- Decorative Info Cards -->
      <div class="hero-visual">
        <!-- Event card -->
        <div class="hero-card">
          <div class="hc-header">
            <div class="hc-avatar" style="background:linear-gradient(135deg,#f0a500,#f97316);font-size:1.3rem">📅</div>
            <div class="hc-info">
              <strong>Next Big Event</strong>
              <span>Annual Alumni Meet 2025</span>
            </div>
            <span class="hc-badge badge-gold">Soon</span>
          </div>
          <div class="hc-body">
            <div class="hc-event-title">Grand Reunion — Silver Jubilee Edition</div>
            <div class="hc-event-date">🗓 December 20, 2025 · Main Auditorium</div>
            <div class="hc-progress-label"><span>Seats filled</span><span>68%</span></div>
            <div class="hc-bar"><div class="hc-fill" style="width:68%"></div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── ABOUT ── -->
  <section id="about">
    <div class="container">
      <div class="about-grid">
        <div class="about-img-wrap">
          <div class="about-img-placeholder">
            <div class="about-img-icon">🏛️</div>
            <div class="about-img-text">Nitte University<br>Est. 1965</div>
          </div>
          <div class="about-blob"></div>
        </div>
        <div>
          <span class="section-label">About the System</span>
          <h2 class="section-title">Connecting Alumni Across Generations</h2>
          <p class="section-sub">The Nitte Alumni Management System is a dedicated platform to keep graduates connected to the university, each other, and countless opportunities beyond campus.</p>
          <div class="about-features">
            <div class="feat-item">
              <div class="feat-icon">🌐</div>
              <div class="feat-text">
                <strong>Global Alumni Directory</strong>
                <p>Search and connect with fellow alumni across 180+ countries by batch, department, and industry.</p>
              </div>
            </div>
            <div class="feat-item">
              <div class="feat-icon">🤝</div>
              <div class="feat-text">
                <strong>Mentorship Program</strong>
                <p>Senior alumni guide current students and recent graduates with career advice and referrals.</p>
              </div>
            </div>
            <div class="feat-item">
              <div class="feat-icon">💼</div>
              <div class="feat-text">
                <strong>Career Opportunities</strong>
                <p>Exclusive job board and internship listings posted by alumni-led companies and recruiters.</p>
              </div>
            </div>
            <div class="feat-item">
              <div class="feat-icon">🎉</div>
              <div class="feat-text">
                <strong>Events & Reunions</strong>
                <p>Stay updated on university events, chapter meetups, and annual reunions worldwide.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── EVENTS ── -->
  <section id="events">
    <div class="container">
      <div class="events-header">
        <div>
          <span class="section-label">What's Happening</span>
          <h2 class="section-title">Alumni Events</h2>
        </div>
        <div class="events-controls">
          <div class="search-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="event-search" placeholder="Search events..." oninput="filterEvents()" />
          </div>
          <select id="category-filter" onchange="filterEvents()">
            <option value="">All Categories</option>
            <option value="academic">Academic</option>
            <option value="social">Social</option>
            <option value="career">Career</option>
            <option value="cultural">Cultural</option>
            <option value="sports">Sports</option>
          </select>
        </div>
      </div>

      <!-- Tabs -->
      <div class="events-tabs">
        <button class="tab-btn active" onclick="setTab(this,'all')">All Events</button>
        <button class="tab-btn" onclick="setTab(this,'upcoming')">Upcoming</button>
        <button class="tab-btn" onclick="setTab(this,'past')">Past</button>
      </div>

      <!-- Events Grid -->
      <div class="events-grid" id="eventsGrid"></div>
    </div>
  </section>

  <!-- ── CONTACT ── -->
  <section id="contact">
    <div class="container">
      <div style="text-align:center;margin-bottom:48px">
        <span class="section-label">Get In Touch</span>
        <h2 class="section-title">Contact the Alumni Office</h2>
        <p class="section-sub" style="margin:12px auto 0">Have a question, suggestion, or want to update your profile? We'd love to hear from you.</p>
      </div>
      <div class="contact-grid">
        <div class="contact-info">
          <div class="ci-card">
            <div class="ci-icon">📍</div>
            <div class="ci-text">
              <strong>Address</strong>
              <span>Alumni Relations Office, Block A, Nitte University Campus, Pune - 411001</span>
            </div>
          </div>
          <div class="ci-card">
            <div class="ci-icon">📞</div>
            <div class="ci-text">
              <strong>Phone</strong>
              <span>+91 20 1234 5678 (Mon–Fri, 9 AM – 5 PM)</span>
            </div>
          </div>
          <div class="ci-card">
            <div class="ci-icon">✉️</div>
            <div class="ci-text">
              <strong>Email</strong>
              <span>alumni@meridian.edu.in</span>
            </div>
          </div>
          <div class="ci-card">
            <div class="ci-icon">🌐</div>
            <div class="ci-text">
              <strong>Social Media</strong>
              <span>@NitteAlumni on LinkedIn, Twitter & Instagram</span>
            </div>
          </div>
        </div>

        <div class="contact-form-wrap">
          <div class="cf-title">Send Us a Message</div>
          <div id="formSuccess" class="form-success">
            <div class="fs-icon">✅</div>
            <strong>Message Sent!</strong><br>
            Thank you for reaching out. We'll get back to you within 24 hours.
          </div>
          <form id="contactForm" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label for="fname">First Name *</label>
                <input type="text" id="fname" placeholder="Rahul" />
                <span class="field-error" id="fnameErr"></span>
              </div>
              <div class="form-group">
                <label for="lname">Last Name *</label>
                <input type="text" id="lname" placeholder="Sharma" />
                <span class="field-error" id="lnameErr"></span>
              </div>
            </div>
            <div class="form-group">
              <label for="email">Email Address *</label>
              <input type="email" id="email" placeholder="rahul@example.com" />
              <span class="field-error" id="emailErr"></span>
            </div>
            <div class="form-group">
              <label for="subject">Subject</label>
              <select id="subject">
                <option value="">Select a topic</option>
                <option>Event Registration</option>
                <option>Membership Query</option>
                <option>Profile Update</option>
                <option>Sponsorship / Donation</option>
                <option>Other</option>
              </select>
            </div>
            <div class="form-group">
              <label for="message">Message *</label>
              <textarea id="message" rows="5" placeholder="Write your message here..."></textarea>
              <span class="field-error" id="msgErr"></span>
            </div>
            <button type="submit" class="form-submit">Send Message →</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- ── FOOTER ── -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="logo-icon">N</div>
          <p>Building lifelong connections between Nitte University and its global alumni community since 1965.</p>
          <div class="footer-social">
            <a class="social-btn" title="LinkedIn">in</a>
            <a class="social-btn" title="Twitter">𝕏</a>
            <a class="social-btn" title="Instagram">📷</a>
            <a class="social-btn" title="YouTube">▶</a>
          </div>
        </div>

      </div>
      <div class="footer-bottom" style="justify-content:center;gap:16px;flex-wrap:wrap">
        <span>© 2025 Nitte University Alumni Network. All rights reserved.</span>
        <span>Made with ❤️ for the Class of Every Year</span>
      </div>
    </div>
  </footer>

  <!-- ── LOGIN / REGISTER MODAL ── -->
  <!-- <div class="modal-overlay" id="authModal" onclick="handleOverlayClick(event)">
    <div class="modal">
      <button class="modal-close" onclick="closeModal()">✕</button>
      <div class="modal-logo">
        <div class="logo-icon">N</div>
        <h3>Alumni Portal</h3>
        <p>Access your Nitte alumni account</p>
      </div>
      <div class="modal-tabs">
        <div class="modal-tab active" id="loginTab" onclick="switchModalTab('login')">Log In</div>
        <div class="modal-tab" id="registerTab" onclick="switchModalTab('register')">Register</div>
      </div>
      <div id="loginForm">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" placeholder="alumni@example.com" />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" placeholder="••••••••" />
        </div>
        <button class="form-submit" onclick="handleAuth('login')">Log In →</button>
      </div>
      <div id="registerForm" style="display:none">
        <div class="form-row">
          <div class="form-group">
            <label>First Name</label>
            <input type="text" placeholder="Rahul" />
          </div>
          <div class="form-group">
            <label>Last Name</label>
            <input type="text" placeholder="Sharma" />
          </div>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" placeholder="alumni@example.com" />
        </div>
        <div class="form-group">
          <label>Graduation Year</label>
          <select><option>Select Year</option>
            <option>2024</option><option>2023</option><option>2022</option>
            <option>2021</option><option>2020</option><option>2019</option>
            <option>2018</option><option>2015</option><option>2010</option>
            <option>2005</option><option>2000</option>
          </select>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" placeholder="••••••••" />
        </div>
        <button class="form-submit" onclick="handleAuth('register')">Create Account →</button>
      </div>
    </div>
  </div> -->
  <div class="modal-overlay" id="authModal" onclick="handleOverlayClick(event)">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">✕</button>

    <div class="modal-logo">
      <div class="logo-icon">N</div>
      <h3>Alumni Portal</h3>
      <p>Access your Nitte alumni account</p>
    </div>

    <div class="modal-tabs">
      <div class="modal-tab active" id="loginTab" onclick="switchModalTab('login')">Log In</div>
      <div class="modal-tab" id="registerTab" onclick="switchModalTab('register')">Register</div>
    </div>

    <!-- 🔐 LOGIN FORM -->
    <form id="loginForm" action="login.php" method="POST">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="alumni@example.com" required />
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required />
      </div>

      <button type="submit" class="form-submit">Log In →</button>
    </form>

    <!-- 📝 REGISTER FORM -->
    <form id="registerForm" action="register_process.php" method="POST" style="display:none">

      <div class="form-row">
        <div class="form-group">
          <label>First Name</label>
          <input type="text" name="first_name" placeholder="Rahul" required />
        </div>

        <div class="form-group">
          <label>Last Name</label>
          <input type="text" name="last_name" placeholder="Sharma" required />
        </div>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="alumni@example.com" required />
      </div>

      <div class="form-group">
        <label>Graduation Year</label>
        <select name="graduation_year" required>
          <option value="">Select Year</option>
          <option>2025</option>
          <option>2024</option>
          <option>2023</option>
          <option>2022</option>
          <option>2021</option>
          <option>2020</option>
          <option>2019</option>
          <option>2018</option>
          <option>2015</option>
          <option>2010</option>
          <option>2005</option>
          <option>2000</option>
        </select>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required />
      </div>

      <button type="submit" class="form-submit">Create Account →</button>
    </form>

  </div>
</div>

  <!-- Toast -->
  <div class="toast" id="toast">
    <span class="toast-icon" id="toastIcon">✅</span>
    <span id="toastMsg">Message sent!</span>
  </div>

  <!-- Scroll to top -->
  <button id="scroll-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to top">↑</button>

  <script>
    /* ── Events Data ─────────────────────────────────────────────── */
    const eventsData = [
      {
        id: 1, title: "Annual Alumni Meet 2025",
        date: "2025-12-20", category: "social", status: "upcoming",
        desc: "Join us for a grand reunion celebrating the Silver Jubilee edition. Networking, cultural programs, and award ceremony.",
        icon: "🎉", color: "linear-gradient(135deg,#f0a500,#ef4444)"
      },
      {
        id: 2, title: "Tech Talk: AI in 2025",
        date: "2025-11-10", category: "academic", status: "upcoming",
        desc: "Distinguished alumni from Google, Microsoft, and startups share insights on the evolving AI landscape.",
        icon: "🤖", color: "linear-gradient(135deg,#3b82f6,#06b6d4)"
      },
      {
        id: 3, title: "Career Fair & Networking",
        date: "2025-10-05", category: "career", status: "upcoming",
        desc: "Exclusive career fair with 40+ companies. Resume review sessions and one-on-one mentoring available.",
        icon: "💼", color: "linear-gradient(135deg,#10b981,#059669)"
      },
      {
        id: 4, title: "Cultural Fest Alumni Night",
        date: "2025-09-18", category: "cultural", status: "upcoming",
        desc: "A special alumni-exclusive evening at Nitte's annual cultural festival with performances and art showcase.",
        icon: "🎭", color: "linear-gradient(135deg,#8b5cf6,#ec4899)"
      },
      {
        id: 5, title: "Inter-Alumni Cricket League",
        date: "2025-08-30", category: "sports", status: "past",
        desc: "Batch 2015 vs Batch 2020 in the finals of the Inter-Alumni Cricket League. A thrilling contest!",
        icon: "🏏", color: "linear-gradient(135deg,#f97316,#ef4444)"
      },
      {
        id: 6, title: "Entrepreneurship Bootcamp",
        date: "2025-07-15", category: "career", status: "past",
        desc: "A 2-day intensive workshop on startup fundamentals, fundraising, and growth hacking by alumni founders.",
        icon: "🚀", color: "linear-gradient(135deg,#0d1b2a,#1a4f8a)"
      },
      {
        id: 7, title: "Class of 2015 Decennial Reunion",
        date: "2025-06-21", category: "social", status: "past",
        desc: "A warm gathering of the 2015 batch, 10 years after graduation. Campus tour, dinner, and memory lane.",
        icon: "🥂", color: "linear-gradient(135deg,#f0a500,#fbbf24)"
      },
      {
        id: 8, title: "Women in STEM Symposium",
        date: "2025-05-12", category: "academic", status: "past",
        desc: "Inspiring talks from leading women alumni in Science, Technology, Engineering, and Mathematics fields.",
        icon: "👩‍🔬", color: "linear-gradient(135deg,#ec4899,#8b5cf6)"
      },
    ];

    let currentTab = 'all';

    /* ── Render Events ───────────────────────────────────────────── */
    function renderEvents() {
      const query = document.getElementById('event-search').value.toLowerCase();
      const cat   = document.getElementById('category-filter').value;
      const grid  = document.getElementById('eventsGrid');

      let filtered = eventsData.filter(e => {
        const matchQ = e.title.toLowerCase().includes(query) || e.desc.toLowerCase().includes(query);
        const matchC = !cat || e.category === cat;
        const matchT = currentTab === 'all' || e.status === currentTab;
        return matchQ && matchC && matchT;
      });

      if (filtered.length === 0) {
        grid.innerHTML = `<div class="no-results">
          <div class="nr-icon">🔍</div>
          <p>No events found for your search.</p>
        </div>`;
        return;
      }

      grid.innerHTML = filtered.map(e => {
        const d = new Date(e.date);
        const formattedDate = d.toLocaleDateString('en-IN', { day:'numeric', month:'short', year:'numeric' });
        const isUpcoming = e.status === 'upcoming';
        return `
          <div class="event-card">
            <div class="event-card-banner" style="background:${e.color}">
              <span class="banner-icon">${e.icon}</span>
            </div>
            <div class="event-card-body">
              <div class="event-meta">
                <span class="event-cat cat-${e.category}">${e.category}</span>
                <span class="event-status status-${e.status}">${isUpcoming ? '● Upcoming' : 'Past'}</span>
              </div>
              <div class="event-title">${e.title}</div>
              <div class="event-desc">${e.desc}</div>
            </div>
            <div class="event-card-footer">
              <div class="event-date-info">
                <span class="di">📅</span> ${formattedDate}
              </div>
              <button class="reg-btn ${isUpcoming?'':'disabled'}"
                onclick="${isUpcoming ? `registerEvent(${e.id},'${e.title.replace(/'/g,"\\'")}')` : ''}">
                ${isUpcoming ? 'Register' : 'Ended'}
              </button>
            </div>
          </div>`;
      }).join('');
    }

    function filterEvents() { renderEvents(); }

    function setTab(btn, tab) {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentTab = tab;
      renderEvents();
    }

    function registerEvent(id, title) {
      showToast(`✅ Registered for "${title}"!`);
    }

    /* ── Nav Active Link ─────────────────────────────────────────── */
    function setActive(el) {
      document.querySelectorAll('.nav-links a').forEach(a => a.classList.remove('active'));
      el.classList.add('active');
    }

    /* ── Hamburger ───────────────────────────────────────────────── */
    function toggleMenu() {
      const h = document.getElementById('hamburger');
      const m = document.getElementById('mobileMenu');
      h.classList.toggle('open');
      m.classList.toggle('open');
    }

    /* ── Modal ───────────────────────────────────────────────────── */
    function openModal(tab) {
      document.getElementById('authModal').classList.add('open');
      switchModalTab(tab);
    }
    function closeModal() {
      document.getElementById('authModal').classList.remove('open');
    }
    function handleOverlayClick(e) {
      if (e.target === document.getElementById('authModal')) closeModal();
    }
    function switchModalTab(tab) {
      document.getElementById('loginTab').classList.toggle('active', tab === 'login');
      document.getElementById('registerTab').classList.toggle('active', tab === 'register');
      document.getElementById('loginForm').style.display  = tab === 'login'    ? '' : 'none';
      document.getElementById('registerForm').style.display = tab === 'register' ? '' : 'none';
    }
    function handleAuth(type) {
      closeModal();
      showToast(type === 'login' ? '👋 Welcome back!' : '🎓 Account created! Welcome to the network.');
    }

    /* ── Contact Form (AJAX → contact_process.php) ───────────────── */
    document.getElementById('contactForm').addEventListener('submit', function(e) {
      e.preventDefault();
      let valid = true;
      const form = this;

      const nameRe  = /^[A-Za-z][A-Za-z\s.'-]{1,49}$/;
      const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      const checks = [
        { id:'fname',   err:'fnameErr', test:v=>nameRe.test(v.trim()),       msg:'Enter a valid first name (letters only, 2–50 chars).' },
        { id:'lname',   err:'lnameErr', test:v=>nameRe.test(v.trim()),       msg:'Enter a valid last name (letters only, 2–50 chars).' },
        { id:'email',   err:'emailErr', test:v=>emailRe.test(v.trim()),      msg:'Enter a valid email address.' },
        { id:'message', err:'msgErr',   test:v=>v.trim().length>=5 && v.length<=2000, msg:'Message must be 5–2000 characters.' },
      ];
      checks.forEach(f => {
        const el = document.getElementById(f.id), er = document.getElementById(f.err);
        if (!f.test(el.value)) { el.classList.add('error'); er.textContent = f.msg; valid = false; }
        else { el.classList.remove('error'); er.textContent = ''; }
      });

      if (!valid) return;

      const fd = new FormData();
      fd.append('first_name', document.getElementById('fname').value.trim());
      fd.append('last_name',  document.getElementById('lname').value.trim());
      fd.append('email',      document.getElementById('email').value.trim());
      fd.append('subject',    document.getElementById('subject').value);
      fd.append('message',    document.getElementById('message').value.trim());

      fetch('contact_process.php', { method:'POST', body: fd })
        .then(r => r.json())
        .then(d => {
          if (d.ok) {
            form.style.display = 'none';
            document.getElementById('formSuccess').classList.add('show');
            showToast('✉️ ' + (d.msg || 'Your message has been sent!'));
          } else {
            showToast('⚠️ ' + (d.error || 'Could not send message.'));
          }
        })
        .catch(() => showToast('⚠️ Network error. Please try again.'));
    });

    /* ── Show server flash messages (login/register/logout) ───────── */
    <?php if (!empty($_SESSION['flash_success'])): ?>
      showToast(<?= json_encode($_SESSION['flash_success']) ?>);
      <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
      showToast('⚠️ ' + <?= json_encode($_SESSION['flash_error']) ?>);
      <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>
    <?php if (!empty($_GET['msg'])): ?>
      showToast(<?= json_encode($_GET['msg']) ?>);
    <?php endif; ?>
    <?php if (!empty($_GET['auth'])): ?>
      openModal(<?= json_encode($_GET['auth']) ?>);
    <?php endif; ?>

    /* ── Toast ───────────────────────────────────────────────────── */
    let toastTimer;
    function showToast(msg) {
      const t = document.getElementById('toast');
      document.getElementById('toastMsg').textContent = msg;
      t.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => t.classList.remove('show'), 3500);
    }

    /* ── Scroll to top button ─────────────────────────────────────── */
    window.addEventListener('scroll', () => {
      const btn = document.getElementById('scroll-top');
      btn.classList.toggle('show', window.scrollY > 400);
    });

    /* ── Intersection Observer for active nav ──────────────────────── */
    const sections = ['home', 'about', 'events', 'contact'];
    const navLinks = document.querySelectorAll('.nav-links a');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          navLinks.forEach(a => {
            a.classList.toggle('active', a.getAttribute('href') === '#' + entry.target.id);
          });
        }
      });
    }, { threshold: 0.4 });
    sections.forEach(id => {
      const el = document.getElementById(id);
      if (el) observer.observe(el);
    });

    /* ── Init ──────────────────────────────────────────────────────── */
    renderEvents();
  </script>
</body>
</html>
