@extends('layouts.default')

@section('title')
    Rumah Hantu Bandung | HomPim Scare
@endsection

@section('meta_description')
    Rumah hantu di Bandung dengan cerita misteri pembunuhan 1997. Telusuri rumah, kumpulkan petunjuk, dan pesan tiket HomPim Scare di HomPim Play.
@endsection

@section('meta_keywords')
    rumah hantu Bandung, wahana horor Bandung, wisata horor Bandung, tiket rumah hantu Bandung, HomPim Scare
@endsection

@section('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Courier+Prime:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --scare-bg: #080808;
            --scare-bg-alt: #151515;
            --scare-surface: #111111;
            --scare-blood: #A00000;
            --scare-crimson: #D00000;
            --scare-ivory: #E8E3DC;
            --scare-muted: #777777;
            --scare-border: rgba(232, 227, 220, 0.1);
            --scare-border-red: rgba(208, 0, 0, 0.35);
            --font-display: 'Cinzel', 'Cormorant Garamond', Georgia, serif;
            --font-editorial: 'Cormorant Garamond', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'Courier Prime', monospace;
        }

        html {
            scroll-behavior: smooth;
            background-color: var(--scare-bg);
        }

        body {
            background-color: var(--scare-bg) !important;
            color: var(--scare-ivory);
            font-family: var(--font-body);
            overflow-x: hidden;
        }

        /* Override default layout wrapper & header/footer for dark horror cohesion */
        #main-wrapper {
            background-image: none !important;
            background-color: var(--scare-bg) !important;
            position: relative;
        }

        .sales-coach-header .header-mainmenu {
            background-color: rgba(8, 8, 8, 0.85) !important;
            border-bottom: 1px solid rgba(160, 0, 0, 0.25);
            transition: background-color 0.4s ease, border-color 0.4s ease;
        }

        .edu-header .header-mainmenu.edu-sticky {
            background-color: rgba(8, 8, 8, 0.94) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(208, 0, 0, 0.4);
        }

        .edu-header .mainmenu-nav .mainmenu > li > a {
            color: var(--scare-ivory) !important;
            transition: color 0.25s ease;
        }

        .edu-header .mainmenu-nav .mainmenu > li > a:hover,
        .edu-header .mainmenu-nav .mainmenu > li > a.active {
            color: var(--scare-crimson) !important;
        }

        #btn-login {
            background-color: var(--scare-blood) !important;
            color: var(--scare-ivory) !important;
            border: 1px solid var(--scare-crimson);
        }

        #btn-login:hover {
            background-color: var(--scare-crimson) !important;
            box-shadow: 0 0 18px rgba(208, 0, 0, 0.5);
        }

        .edu-footer {
            background-color: #0c0c0c !important;
            border-top: 1px solid rgba(160, 0, 0, 0.35);
            border-radius: 36px 36px 0 0 !important;
        }

        .edu-footer .copyright-area {
            background-color: #080808 !important;
            border-top: 1px solid rgba(232, 227, 220, 0.08) !important;
            padding: 16px 0 !important;
        }

        /* Film Grain & Vignette Atmosphere */
        .scare-grain-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 90;
            opacity: 0.045;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        }

        .scare-page {
            background-color: var(--scare-bg);
            color: var(--scare-ivory);
            position: relative;
        }

        .scare-container {
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 3;
        }

        /* Typography & Reusable Headers */
        .scare-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-mono);
            font-size: 12px;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: var(--scare-crimson);
            margin-bottom: 14px;
        }

        .scare-eyebrow::before,
        .scare-eyebrow::after {
            content: '';
            width: 24px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--scare-crimson));
        }

        .scare-eyebrow::after {
            background: linear-gradient(90deg, var(--scare-crimson), transparent);
        }

        .scare-heading {
            font-family: var(--font-display);
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--scare-ivory);
            line-height: 1.12;
        }

        .scare-subtitle {
            color: var(--scare-muted);
            font-size: 16px;
            line-height: 1.75;
            max-width: 640px;
        }

        /* Buttons */
        .scare-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 32px;
            background: linear-gradient(135deg, var(--scare-blood) 0%, #660000 100%);
            color: var(--scare-ivory) !important;
            border: 1px solid var(--scare-crimson);
            font-family: var(--font-display);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        }

        .scare-btn-primary:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, var(--scare-crimson) 0%, var(--scare-blood) 100%);
            box-shadow: 0 10px 30px rgba(208, 0, 0, 0.4);
        }

        .scare-btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 28px;
            background: rgba(21, 21, 21, 0.65);
            color: var(--scare-ivory) !important;
            border: 1px solid rgba(232, 227, 220, 0.25);
            font-family: var(--font-display);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            text-decoration: none;
            backdrop-filter: blur(6px);
            transition: border-color 0.3s ease, color 0.3s ease, background 0.3s ease;
        }

        .scare-btn-ghost:hover {
            border-color: var(--scare-crimson);
            color: #ffffff !important;
            background: rgba(160, 0, 0, 0.18);
        }

        /* Fog Animation Layers */
        .fog-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 2;
        }

        .fog-mist {
            position: absolute;
            width: 200%;
            height: 100%;
            top: 0;
            left: -50%;
            background:
                radial-gradient(ellipse 40% 35% at 20% 70%, rgba(232, 227, 220, 0.06), transparent 70%),
                radial-gradient(ellipse 35% 40% at 55% 80%, rgba(160, 0, 0, 0.08), transparent 70%),
                radial-gradient(ellipse 45% 30% at 85% 65%, rgba(232, 227, 220, 0.05), transparent 70%);
            animation: fogDrift 26s ease-in-out infinite alternate;
        }

        .fog-mist-secondary {
            animation: fogDriftReverse 34s ease-in-out infinite alternate;
            opacity: 0.75;
        }

        @keyframes fogDrift {
            0% { transform: translate3d(-6%, 0, 0) scale(1); }
            100% { transform: translate3d(6%, -2%, 0) scale(1.06); }
        }

        @keyframes fogDriftReverse {
            0% { transform: translate3d(5%, 1%, 0) scale(1.04); }
            100% { transform: translate3d(-5%, -1%, 0) scale(1); }
        }

        /* Subtle Flickering Light */
        @keyframes subtleFlicker {
            0%, 19%, 21%, 23%, 25%, 54%, 56%, 100% { opacity: 1; }
            20%, 24%, 55% { opacity: 0.76; }
            22% { opacity: 0.9; }
        }

        .flicker-light {
            animation: subtleFlicker 7s infinite;
        }

        /* Subtle Glitch Text */
        .glitch-text {
            position: relative;
            display: inline-block;
        }

        .glitch-text::before,
        .glitch-text::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            pointer-events: none;
        }

        .glitch-text:hover::before,
        .glitch-text.is-glitching::before {
            opacity: 0.55;
            color: var(--scare-crimson);
            transform: translate(-2px, 1px);
            clip-path: inset(15% 0 55% 0);
        }

        .glitch-text:hover::after,
        .glitch-text.is-glitching::after {
            opacity: 0.45;
            color: #8b9bb4;
            transform: translate(2px, -1px);
            clip-path: inset(60% 0 12% 0);
        }

        /* Scroll Reveal */
        .scare-reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .scare-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* =========================================
           SECTION 1: HERO BANNER
        ========================================= */
        .scare-hero {
            position: relative;
            min-height: 94vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: var(--scare-bg);
            padding: 120px 20px 90px;
        }

        .scare-hero-bg {
            position: absolute;
            inset: -8% 0;
            z-index: 0;
            will-change: transform;
        }

        .scare-hero-scene {
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 50% 35%, rgba(160, 0, 0, 0.24) 0%, rgba(8, 8, 8, 0.92) 58%, #080808 100%),
                linear-gradient(180deg, rgba(8, 8, 8, 0.4) 0%, #080808 100%);
            position: relative;
        }

        .scare-hero-mansion-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.55;
        }

        .scare-hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(180deg, rgba(8, 8, 8, 0.78) 0%, rgba(8, 8, 8, 0.35) 45%, rgba(8, 8, 8, 0.95) 100%),
                radial-gradient(circle at 50% 45%, transparent 20%, rgba(8, 8, 8, 0.85) 85%);
        }

        .scare-hero-content {
            position: relative;
            z-index: 4;
            text-align: center;
            max-width: 860px;
            margin: 0 auto;
        }

        .scare-hero-kicker {
            font-family: var(--font-mono);
            font-size: 13px;
            letter-spacing: 0.42em;
            color: var(--scare-crimson);
            text-transform: uppercase;
            margin-bottom: 18px;
            display: inline-block;
            padding: 6px 16px;
            border: 1px solid rgba(208, 0, 0, 0.35);
            background: rgba(160, 0, 0, 0.08);
        }

        .scare-hero-brand {
            font-family: var(--font-display);
            font-size: clamp(16px, 2.2vw, 22px);
            font-weight: 700;
            letter-spacing: 0.45em;
            color: var(--scare-ivory);
            opacity: 0.85;
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        .scare-hero-crest {
            max-width: min(360px, 72vw);
            height: auto;
            margin: 0 auto 12px;
            display: block;
            filter: drop-shadow(0 0 28px rgba(160, 0, 0, 0.45));
            opacity: 0.92;
        }

        .scare-hero-title {
            font-family: var(--font-display);
            font-size: clamp(42px, 8vw, 92px);
            font-weight: 900;
            letter-spacing: 0.08em;
            line-height: 1.02;
            color: var(--scare-ivory);
            text-shadow: 0 0 40px rgba(160, 0, 0, 0.55), 0 8px 24px rgba(0, 0, 0, 0.9);
            margin-bottom: 22px;
        }

        .scare-hero-title span {
            color: var(--scare-crimson);
        }

        .scare-hero-sub {
            font-family: var(--font-editorial);
            font-size: clamp(18px, 2.3vw, 24px);
            font-style: italic;
            line-height: 1.6;
            color: rgba(232, 227, 220, 0.86);
            max-width: 680px;
            margin: 0 auto 36px;
        }

        .scare-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }

        .scare-scroll-indicator {
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 4;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--scare-muted);
            transition: color 0.3s ease;
        }

        .scare-scroll-indicator:hover {
            color: var(--scare-ivory);
        }

        .scare-scroll-indicator span {
            font-family: var(--font-mono);
            font-size: 11px;
            letter-spacing: 0.32em;
            text-transform: uppercase;
        }

        .scare-scroll-line {
            width: 1px;
            height: 44px;
            background: rgba(232, 227, 220, 0.2);
            position: relative;
            overflow: hidden;
        }

        .scare-scroll-line::after {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 55%;
            background: linear-gradient(180deg, transparent, var(--scare-crimson));
            animation: scrollDrop 2s ease-in-out infinite;
        }

        @keyframes scrollDrop {
            0% { top: -60%; }
            100% { top: 120%; }
        }

        /* =========================================
           SECTION 2: HORROR ACTIVITIES (KASUS 1997)
        ========================================= */
        .scare-section {
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .scare-section-alt {
            background-color: var(--scare-bg-alt);
            border-top: 1px solid var(--scare-border);
            border-bottom: 1px solid var(--scare-border);
        }

        .scare-section-head {
            text-align: center;
            margin-bottom: 56px;
        }

        .scare-section-head .scare-heading {
            font-size: clamp(28px, 4.4vw, 48px);
            margin-bottom: 16px;
        }

        .scare-section-head .scare-subtitle {
            margin: 0 auto;
        }

        .experiences-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .exp-card {
            background: var(--scare-bg-alt);
            border: 1px solid var(--scare-border);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.4s ease, box-shadow 0.4s ease;
        }

        .exp-card:hover {
            transform: translateY(-6px);
            border-color: var(--scare-crimson);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.75), 0 0 28px rgba(160, 0, 0, 0.35);
        }

        .exp-card-media {
            position: relative;
            height: 230px;
            overflow: hidden;
            background: #0d0d0d;
        }

        .exp-card-visual {
            width: 100%;
            height: 100%;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), filter 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .exp-card:hover .exp-card-visual {
            transform: scale(1.09);
            filter: contrast(1.12) brightness(1.06);
        }

        .exp-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8, 8, 8, 0.15) 0%, rgba(8, 8, 8, 0.92) 100%);
            transition: background 0.4s ease;
        }

        .exp-card:hover .exp-card-overlay {
            background: linear-gradient(180deg, rgba(160, 0, 0, 0.15) 0%, rgba(8, 8, 8, 0.95) 100%);
        }

        .exp-card-tag {
            position: absolute;
            top: 16px;
            left: 16px;
            z-index: 2;
            font-family: var(--font-mono);
            font-size: 11px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            padding: 5px 10px;
            background: rgba(8, 8, 8, 0.85);
            border: 1px solid rgba(208, 0, 0, 0.45);
            color: var(--scare-ivory);
        }

        .exp-card-body {
            padding: 24px 24px 26px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .exp-card-title {
            font-family: var(--font-display);
            font-size: 21px;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: var(--scare-ivory);
            margin-bottom: 10px;
        }

        .exp-card-desc {
            color: #b5afa6;
            font-size: 14.5px;
            line-height: 1.65;
            margin-bottom: 22px;
            flex: 1;
        }

        .exp-card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid rgba(232, 227, 220, 0.08);
            font-size: 12px;
        }

        .fear-meter {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .fear-label {
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--scare-muted);
        }

        .fear-bars {
            display: flex;
            gap: 4px;
        }

        .fear-bar {
            width: 16px;
            height: 5px;
            background: rgba(232, 227, 220, 0.14);
        }

        .fear-bar.active {
            background: var(--scare-crimson);
            box-shadow: 0 0 8px rgba(208, 0, 0, 0.7);
        }

        .exp-duration {
            text-align: right;
            font-family: var(--font-mono);
            color: var(--scare-ivory);
        }

        .exp-duration small {
            display: block;
            font-size: 10px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--scare-muted);
        }

        @media (min-width: 992px) {
            .experiences-grid .exp-card:nth-child(4),
            .experiences-grid .exp-card:nth-child(5) {
                grid-column: span 1;
            }
        }

        /* =========================================
           SECTION 3: STORYTELLING / KASUS 1997
        ========================================= */
        .story-split {
            display: grid;
            grid-template-columns: 1.02fr 0.98fr;
            gap: 48px;
            align-items: center;
        }

        .story-visual-stack {
            position: relative;
        }

        .story-photo-frame {
            position: relative;
            border: 1px solid var(--scare-border-red);
            background: #0b0b0b;
            overflow: hidden;
            aspect-ratio: 4 / 5;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.85);
        }

        .police-tape-ribbon {
            position: absolute;
            top: 28px;
            left: -40px;
            right: -40px;
            background: repeating-linear-gradient(
                -45deg,
                #c9a227,
                #c9a227 14px,
                #141414 14px,
                #141414 28px
            );
            color: #111;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.25em;
            text-align: center;
            padding: 5px 0;
            transform: rotate(-6deg);
            opacity: 0.82;
            z-index: 3;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.7);
        }

        .police-tape-text {
            background: #c9a227;
            padding: 2px 12px;
        }

        /* Aged 1997 Newspaper Clipping Card */
        .newspaper-clipping {
            position: relative;
            margin: -110px 18px 0 auto;
            max-width: 410px;
            background: linear-gradient(145deg, #d8ceb8 0%, #bfb296 100%);
            color: #1c1915;
            padding: 22px 24px;
            border: 1px solid #8a7e64;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.9);
            transform: rotate(1.6deg);
            z-index: 4;
            transition: transform 0.4s ease;
        }

        .newspaper-clipping:hover {
            transform: rotate(0deg) scale(1.02);
        }

        .newspaper-masthead {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 2px solid #1c1915;
            border-bottom: 2px solid #1c1915;
            padding: 4px 0;
            margin-bottom: 10px;
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .newspaper-headline {
            font-family: var(--font-editorial);
            font-size: 21px;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 8px;
            color: #14110e;
        }

        .newspaper-excerpt {
            font-family: Georgia, serif;
            font-size: 12.5px;
            line-height: 1.55;
            color: #2f2a23;
            margin-bottom: 0;
        }

        .evidence-stamp {
            position: absolute;
            bottom: 14px;
            right: 16px;
            border: 2px solid rgba(160, 0, 0, 0.78);
            color: rgba(160, 0, 0, 0.85);
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.16em;
            padding: 3px 8px;
            transform: rotate(-10deg);
            text-transform: uppercase;
        }

        .story-content .scare-heading {
            font-size: clamp(26px, 3.6vw, 40px);
            margin-bottom: 22px;
        }

        .story-narrative {
            color: #ccc5bb;
            font-size: 15.5px;
            line-height: 1.85;
            margin-bottom: 18px;
        }

        .story-case-title {
            font-family: var(--font-editorial);
            font-size: 22px;
            font-style: italic;
            font-weight: 600;
            color: var(--scare-crimson);
            margin-bottom: 14px;
        }

        .story-disclaimer {
            font-family: var(--font-mono);
            font-size: 12px;
            color: var(--scare-muted);
            padding: 12px 16px;
            border-left: 2px solid var(--scare-blood);
            background: rgba(21, 21, 21, 0.85);
            margin-bottom: 30px;
        }

        .pillars-list {
            display: grid;
            gap: 14px;
        }

        .pillar-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 16px 18px;
            background: rgba(21, 21, 21, 0.9);
            border: 1px solid var(--scare-border);
            transition: border-color 0.3s ease, transform 0.3s ease;
        }

        .pillar-item:hover {
            border-color: var(--scare-crimson);
            transform: translateX(4px);
        }

        .pillar-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(160, 0, 0, 0.16);
            border: 1px solid rgba(208, 0, 0, 0.4);
            color: var(--scare-crimson);
            font-size: 16px;
        }

        .pillar-item h4 {
            font-family: var(--font-display);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--scare-ivory);
            margin: 0 0 4px;
        }

        .pillar-item p {
            margin: 0;
            font-size: 13.5px;
            color: var(--scare-muted);
            line-height: 1.5;
        }

        /* =========================================
           SECTION 4: OPERATIONAL HOURS
        ========================================= */
        .hours-panel {
            background: linear-gradient(135deg, #151515 0%, #0b0b0b 100%);
            border: 1px solid var(--scare-border-red);
            padding: 54px 40px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8), inset 0 0 80px rgba(160, 0, 0, 0.08);
        }

        .hours-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--scare-crimson), transparent);
        }

        .hours-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 38px;
        }

        .hours-box {
            background: rgba(8, 8, 8, 0.85);
            border: 1px solid rgba(232, 227, 220, 0.08);
            padding: 28px 24px;
            text-align: center;
            transition: border-color 0.3s ease, transform 0.3s ease;
        }

        .hours-box:hover {
            border-color: var(--scare-crimson);
            transform: translateY(-4px);
        }

        .hours-box-label {
            font-family: var(--font-mono);
            font-size: 11px;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--scare-crimson);
            margin-bottom: 10px;
            display: block;
        }

        .hours-box-value {
            font-family: var(--font-display);
            font-size: clamp(22px, 3vw, 32px);
            font-weight: 800;
            color: var(--scare-ivory);
            margin-bottom: 6px;
        }

        .hours-box-note {
            font-size: 13px;
            color: var(--scare-muted);
            margin: 0;
        }

        /* =========================================
           SECTION 5: GALLERY / HORROR MOMENTS
        ========================================= */
        .gallery-masonry {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            grid-auto-rows: 220px;
            gap: 18px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--scare-border);
            background: #101010;
            cursor: pointer;
            group: true;
        }

        .gallery-item--tall { grid-column: span 4; grid-row: span 2; }
        .gallery-item--wide { grid-column: span 5; grid-row: span 1; }
        .gallery-item--std  { grid-column: span 3; grid-row: span 1; }
        .gallery-item--half { grid-column: span 4; grid-row: span 1; }

        .gallery-item-visual {
            width: 100%;
            height: 100%;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .gallery-item:hover .gallery-item-visual {
            transform: scale(1.08);
        }

        .gallery-item-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 35%, rgba(8, 8, 8, 0.92) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 20px;
            opacity: 0.9;
            transition: background 0.35s ease;
        }

        .gallery-item:hover .gallery-item-overlay {
            background: linear-gradient(180deg, rgba(160, 0, 0, 0.14) 0%, rgba(8, 8, 8, 0.95) 100%);
        }

        .gallery-item-code {
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.2em;
            color: var(--scare-crimson);
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .gallery-item-title {
            font-family: var(--font-display);
            font-size: 16px;
            font-weight: 700;
            color: var(--scare-ivory);
            margin: 0;
        }

        /* Lightbox Modal */
        .scare-lightbox {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(4, 4, 4, 0.95);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .scare-lightbox.is-open {
            display: flex;
        }

        .scare-lightbox-dialog {
            max-width: 860px;
            width: 100%;
            background: var(--scare-bg-alt);
            border: 1px solid var(--scare-crimson);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.95), 0 0 40px rgba(160, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .scare-lightbox-stage {
            height: min(58vh, 460px);
            width: 100%;
            background: #080808;
            position: relative;
            overflow: hidden;
        }

        .scare-lightbox-caption {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-top: 1px solid var(--scare-border);
        }

        .scare-lightbox-close {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 5;
            width: 40px;
            height: 40px;
            background: rgba(8, 8, 8, 0.85);
            border: 1px solid var(--scare-crimson);
            color: var(--scare-ivory);
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* =========================================
           SECTION 6: FAQ ACCORDION
        ========================================= */
        .faq-wrapper {
            max-width: 860px;
            margin: 0 auto;
            display: grid;
            gap: 14px;
        }

        .faq-item {
            background: var(--scare-bg-alt);
            border: 1px solid var(--scare-border);
            transition: border-color 0.3s ease;
        }

        .faq-item.is-open {
            border-color: var(--scare-crimson);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.55);
        }

        .faq-trigger {
            width: 100%;
            background: transparent;
            border: none;
            padding: 22px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            text-align: left;
            cursor: pointer;
            color: var(--scare-ivory);
        }

        .faq-question {
            font-family: var(--font-display);
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.03em;
            color: var(--scare-ivory);
        }

        .faq-icon {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            position: relative;
            border: 1px solid rgba(232, 227, 220, 0.25);
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        .faq-icon::before,
        .faq-icon::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            background: var(--scare-ivory);
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .faq-icon::before {
            width: 12px;
            height: 2px;
            transform: translate(-50%, -50%);
        }

        .faq-icon::after {
            width: 2px;
            height: 12px;
            transform: translate(-50%, -50%);
        }

        .faq-item.is-open .faq-icon {
            border-color: var(--scare-crimson);
            background-color: rgba(208, 0, 0, 0.16);
        }

        .faq-item.is-open .faq-icon::before,
        .faq-item.is-open .faq-icon::after {
            background-color: var(--scare-crimson);
        }

        .faq-item.is-open .faq-icon::after {
            transform: translate(-50%, -50%) rotate(90deg) scaleY(0);
        }

        .faq-panel {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .faq-answer {
            padding: 0 24px 22px;
            color: #bdb6ac;
            font-size: 15px;
            line-height: 1.75;
            border-top: 1px solid rgba(232, 227, 220, 0.06);
            padding-top: 16px;
        }

        /* =========================================
           SECTION 7: FINAL CTA
        ========================================= */
        .scare-final-cta {
            position: relative;
            padding: 130px 20px;
            text-align: center;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 50% 60%, rgba(160, 0, 0, 0.32) 0%, rgba(8, 8, 8, 0.96) 65%, #080808 100%);
            border-top: 1px solid var(--scare-border-red);
        }

        .scare-final-cta .scare-heading {
            font-size: clamp(32px, 5.2vw, 60px);
            margin-bottom: 18px;
            text-shadow: 0 0 36px rgba(208, 0, 0, 0.45);
        }

        .scare-final-cta p {
            font-family: var(--font-editorial);
            font-size: clamp(19px, 2.4vw, 25px);
            font-style: italic;
            color: rgba(232, 227, 220, 0.85);
            max-width: 600px;
            margin: 0 auto 36px;
        }

        /* =========================================
           RESPONSIVE BREAKPOINTS
        ========================================= */
        @media (max-width: 1024px) {
            .experiences-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .story-split {
                grid-template-columns: 1fr;
                gap: 56px;
            }
            .gallery-masonry {
                grid-template-columns: repeat(6, 1fr);
                grid-auto-rows: 200px;
            }
            .gallery-item--tall { grid-column: span 3; grid-row: span 2; }
            .gallery-item--wide { grid-column: span 3; grid-row: span 1; }
            .gallery-item--std  { grid-column: span 3; grid-row: span 1; }
            .gallery-item--half { grid-column: span 3; grid-row: span 1; }
        }

        @media (max-width: 767px) {
            .scare-section {
                padding: 72px 0;
            }
            .experiences-grid,
            .hours-grid {
                grid-template-columns: 1fr;
            }
            .hours-panel {
                padding: 36px 20px;
            }
            .newspaper-clipping {
                margin: -45px 10px 0 10px;
                transform: rotate(0deg);
            }
            .gallery-masonry {
                grid-template-columns: 1fr;
                grid-auto-rows: 220px;
            }
            .gallery-item--tall,
            .gallery-item--wide,
            .gallery-item--std,
            .gallery-item--half {
                grid-column: span 1;
                grid-row: span 1;
            }
            .scare-hero {
                min-height: 92vh;
                padding: 110px 16px 85px;
            }
        }
    </style>
@endsection

@section('content')
<div class="scare-grain-overlay" aria-hidden="true"></div>

<main class="scare-page">

    {{-- ================================================= --}}
    {{-- SECTION 1: HERO BANNER                            --}}
    {{-- ================================================= --}}
    <section class="scare-hero" id="hero-scare">
        <div class="scare-hero-bg" data-parallax="0.22" aria-hidden="true">
            <div class="scare-hero-scene">
                {{-- Atmospheric Haunted Mansion & Fog Silhouette SVG --}}
                <svg class="scare-hero-mansion-svg" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <radialGradient id="moonGlow" cx="50%" cy="28%" r="42%">
                            <stop offset="0%" stop-color="#a00000" stop-opacity="0.45"/>
                            <stop offset="55%" stop-color="#2a0404" stop-opacity="0.2"/>
                            <stop offset="100%" stop-color="#080808" stop-opacity="0"/>
                        </radialGradient>
                        <linearGradient id="houseBody" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#141111"/>
                            <stop offset="100%" stop-color="#050505"/>
                        </linearGradient>
                    </defs>
                    <rect width="1600" height="900" fill="url(#moonGlow)"/>
                    {{-- Distant Trees --}}
                    <path d="M0 900 L0 560 Q80 480 140 570 Q210 430 290 560 L340 900 Z" fill="#0b0909"/>
                    <path d="M1260 900 L1310 530 Q1400 410 1470 550 Q1540 460 1600 540 L1600 900 Z" fill="#0b0909"/>
                    {{-- 1997 Abandoned Colonial Mansion Silhouette --}}
                    <g fill="url(#houseBody)">
                        <polygon points="500,450 800,260 1100,450"/>
                        <rect x="530" y="450" width="540" height="450"/>
                        <rect x="440" y="540" width="90" height="360"/>
                        <rect x="1070" y="540" width="90" height="360"/>
                        <polygon points="755,260 800,190 845,260"/>
                        <rect x="610" y="250" width="38" height="110"/>
                    </g>
                    {{-- Eerie Lit Window --}}
                    <rect x="782" y="340" width="36" height="58" fill="#d00000" opacity="0.55" class="flicker-light"/>
                    <rect x="630" y="520" width="52" height="82" fill="#1b0707" stroke="#2c1212" stroke-width="2"/>
                    <rect x="918" y="520" width="52" height="82" fill="#a00000" opacity="0.28" class="flicker-light"/>
                    {{-- Ground Mist --}}
                    <rect x="0" y="760" width="1600" height="140" fill="#080808" opacity="0.82"/>
                </svg>
            </div>
        </div>

        <div class="scare-hero-overlay" aria-hidden="true"></div>
        <div class="fog-layer" aria-hidden="true">
            <div class="fog-mist"></div>
            <div class="fog-mist fog-mist-secondary"></div>
        </div>

        <div class="scare-hero-content">
            <img src="{{ asset('assets/home/banner-scare.webp') }}"
                 alt="HomPim Scare Beyond The Fear"
                 class="scare-hero-crest"
                 loading="eager">
            <h1 class="scare-hero-title glitch-text" data-text="BEYOND THE FEAR">
                BEYOND <span>THE FEAR</span>
            </h1>
            <p class="scare-hero-sub">
                Sebuah pengalaman yang akan menguji keberanianmu. Tidak semua yang masuk mampu melupakan apa yang mereka lihat.
            </p>
            <div class="scare-hero-actions">
                <a href="#experiences" class="scare-btn-ghost">
                    Telusuri Kasus 1997
                </a>
            </div>
        </div>
    </section>

    {{-- ================================================= --}}
    {{-- SECTION 2: HORROR ACTIVITIES / EXPERIENCES        --}}
    {{-- ================================================= --}}
    <section class="scare-section" id="experiences">
        <div class="scare-container">
            <header class="scare-section-head scare-reveal">
                <span class="scare-eyebrow">ARSIP WAHANA TEROR</span>
                <h2 class="scare-heading">MISTERI KASUS 1997</h2>
                <p class="scare-subtitle">
                    Telusuri rumah tempat satu keluarga ditemukan, dan cari tahu apa yang terlewat oleh polisi.
                </p>
            </header>

            <div class="experiences-grid">
                {{-- Card 1: Haunted House --}}
                <article class="exp-card scare-reveal">
                    <div class="exp-card-media">
                        <span class="exp-card-tag">ZONA 01 // RUMAH TKP</span>
                        <div class="exp-card-visual" style="background: radial-gradient(circle at 60% 35%, rgba(160,0,0,0.35), #0b0b0b 75%);">
                            <img src="{{ asset('assets/home/bg-scare-facility-1.webp') }}"
                                alt="HomPim Scare Beyond The Fear"
                                class="scare-hero-crest"
                                loading="eager">
                        </div>
                        <div class="exp-card-overlay"></div>
                    </div>
                    <div class="exp-card-body">
                        <h3 class="exp-card-title">Rumah Berhantu</h3>
                        <p class="exp-card-desc">Masuki rumah yang menyimpan rahasia kelam.</p>
                        <div class="exp-card-meta">
                            <div class="fear-meter">
                                <span class="fear-label">Tingkat Ketegangan</span>
                                <div class="fear-bars" aria-label="Tingkat ketegangan 4 dari 5">
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                </div>
                            </div>
                            {{-- <div class="exp-duration">
                                <small>Estimasi Durasi</small>
                                20 – 25 Menit
                            </div> --}}
                        </div>
                    </div>
                </article>

                {{-- Card 2: Horror Maze --}}
                <article class="exp-card scare-reveal">
                    <div class="exp-card-media">
                        <span class="exp-card-tag">ZONA 02 // LABIRIN GELAP</span>
                        <div class="exp-card-visual" style="background: radial-gradient(circle at 35% 50%, rgba(208,0,0,0.28), #090909 75%);">
                            <img src="{{ asset('assets/home/bg-scare-facility-2.webp') }}"
                                alt="HomPim Scare Beyond The Fear"
                                class="scare-hero-crest"
                                loading="eager">
                        </div>
                        <div class="exp-card-overlay"></div>
                    </div>
                    <div class="exp-card-body">
                        <h3 class="exp-card-title">Labirin Horor</h3>
                        <p class="exp-card-desc">Temukan jalan keluar sebelum sesuatu menemukanmu.</p>
                        <div class="exp-card-meta">
                            <div class="fear-meter">
                                <span class="fear-label">Tingkat Ketegangan</span>
                                <div class="fear-bars" aria-label="Tingkat ketegangan 4 dari 5">
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                </div>
                            </div>
                            {{-- <div class="exp-duration">
                                <small>Estimasi Durasi</small>
                                15 – 20 Menit
                            </div> --}}
                        </div>
                    </div>
                </article>

                {{-- Card 3: Dark Corridor --}}
                <article class="exp-card scare-reveal">
                    <div class="exp-card-media">
                        <span class="exp-card-tag">ZONA 03 // LORONG TERKUNCI</span>
                        <div class="exp-card-visual" style="background: radial-gradient(circle at 50% 45%, rgba(160,0,0,0.32), #070707 72%);">
                            <img src="{{ asset('assets/home/bg-scare-facility-3.webp') }}"
                                alt="HomPim Scare Beyond The Fear"
                                class="scare-hero-crest"
                                loading="eager">
                        </div>
                        <div class="exp-card-overlay"></div>
                    </div>
                    <div class="exp-card-body">
                        <h3 class="exp-card-title">Lorong Gelap</h3>
                        <p class="exp-card-desc">Berjalan melewati lorong tanpa mengetahui apa yang menunggumu.</p>
                        <div class="exp-card-meta">
                            <div class="fear-meter">
                                <span class="fear-label">Tingkat Ketegangan</span>
                                <div class="fear-bars" aria-label="Tingkat ketegangan 5 dari 5">
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                    <span class="fear-bar active"></span>
                                </div>
                            </div>
                            {{-- <div class="exp-duration">
                                <small>Estimasi Durasi</small>
                                10 – 15 Menit
                            </div> --}}
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- ================================================= --}}
    {{-- SECTION 3: ATMOSPHERE / WHY VISIT US              --}}
    {{-- ================================================= --}}
    <section class="scare-section scare-section-alt" id="story">
        <div class="fog-layer" aria-hidden="true">
            <div class="fog-mist"></div>
        </div>
        <div class="scare-container">
            <div class="story-split">
                {{-- Left: Crime Scene House + 1997 Newspaper Clipping --}}
                <div class="story-visual-stack scare-reveal" data-parallax="0.08">
                    <div class="story-photo-frame">
                        <div class="police-tape-ribbon">
                            <span class="police-tape-text">GARIS POLISI // DILARANG MELINTAS // TKP 1997</span>
                        </div>
                        <img src="{{ asset('assets/home/bg-scare-facility-4.webp') }}"
                                alt="HomPim Scare Beyond The Fear"
                                class="scare-hero-crest"
                                loading="eager"
                                style="max-width: 100%; height: auto;">
                    </div>

                    <aside class="newspaper-clipping" aria-label="Kliping Koran Kriminologi dan Tragedi 1997">
                        <div class="newspaper-masthead">
                            <span>KRIMINOLOGI &amp; TRAGEDI</span>
                            <span>MINGGU, 11 MEI 1997</span>
                        </div>
                        <h3 class="newspaper-headline">Lima Jenazah, Satu Rumah, Pelaku Belum Terungkap</h3>
                        <p class="newspaper-excerpt">
                            Warga Kabupaten Bandung digemparkan penemuan lima korban dalam satu kediaman. Hingga berita ini diturunkan, pelaku belum diketahui dan motifnya masih gelap.
                        </p>
                        <span class="evidence-stamp">BERKAS #1997</span>
                    </aside>
                </div>

                {{-- Right: Narrative & 3 Pillars --}}
                <div class="story-content scare-reveal">
                    <span class="scare-eyebrow">BERKAS KASUS 1997</span>
                    <h2 class="scare-heading">INI BUKAN SEKADAR PERMAINAN. INI ADALAH MIMPI BURUK TERBURUKMU..</h2>
                    <p class="story-case-title">Lima Jenazah, Satu Rumah, Pelaku Belum Terungkap</p>
                    <p class="story-narrative">
                        Minggu, 11 Mei 1997, warga Kabupaten Bandung mencium bau menyengat dari sebuah rumah. Polisi menemukan lima korban: ayah, ibu, dan tiga anak. Beberapa hari kemudian, koran memberitakan hal yang sama: pelaku belum diketahui dan motifnya masih gelap.
                    </p>
                    <p class="story-narrative">
                        Sekarang rumah itu terbuka untukmu. Garis polisi masih terpasang, dan setiap ruangan menyimpan petunjuk yang belum selesai dibaca.
                    </p>
                    <p class="story-disclaimer">
                        Seluruh cerita, nama media, dan institusi dalam wahana ini adalah fiksi untuk hiburan.
                    </p>

                    <div class="pillars-list">
                        <div class="pillar-item">
                            <div class="pillar-icon"><i class="fa-solid fa-house-chimney-crack"></i></div>
                            <div>
                                <h4>Lingkungan Horor yang Mencekam</h4>
                                <p>Detail ruangan era 1997, pencahayaan minim, dan tata suara sinematik yang menekan psikologis.</p>
                            </div>
                        </div>
                        <div class="pillar-item">
                            <div class="pillar-icon"><i class="fa-solid fa-mask"></i></div>
                            <div>
                                <h4>Aktor Horor Profesional</h4>
                                <p>Aktor terlatih dengan koreografi teror presisi untuk menghadirkan ketegangan yang terasa nyata.</p>
                            </div>
                        </div>
                        <div class="pillar-item">
                            <div class="pillar-icon"><i class="fa-solid fa-skull"></i></div>
                            <div>
                                <h4> Pengalaman yang Tidak Akan Terlupakan</h4>
                                <p>Bukan sekadar rumah hantu biasa—setiap langkah adalah bagian dari investigasi yang mencekam.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================= --}}
    {{-- SECTION 4: OPERATIONAL HOURS                      --}}
    {{-- ================================================= --}}
    <section class="scare-section" id="hours">
        <div class="scare-container">
            <div class="hours-panel scare-reveal">
                <div class="scare-section-head" style="margin-bottom: 0;">
                    <span class="scare-eyebrow">JADWAL OPERASIONAL</span>
                    <h2 class="scare-heading">WHEN THE SCARE BEGINS</h2>
                    <p class="scare-subtitle">
                        Ketakutan tidak mengenal waktu. Namun, kami punya jadwal untuk menyambutmu.
                    </p>
                </div>

                <div class="hours-grid">
                    <div class="hours-box">
                        <span class="hours-box-label">Hari Operasional</span>
                        <div class="hours-box-value">Setiap Hari</div>
                        <p class="hours-box-note">Senin – Minggu (Weekday &amp; Weekend)</p>
                    </div>
                    <div class="hours-box">
                        <span class="hours-box-label">Jam Buka</span>
                        <div class="hours-box-value">09.00 WIB</div>
                        <p class="hours-box-note">Loket &amp; akses wahana dibuka</p>
                    </div>
                    <div class="hours-box">
                        <span class="hours-box-label">Jam Tutup</span>
                        <div class="hours-box-value">20.00 WIB</div>
                        <p class="hours-box-note">Kunjungan terakhir sebelum pintu dikunci</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================= --}}
    {{-- SECTION 5: FAQ                                    --}}
    {{-- ================================================= --}}
    <section class="scare-section" id="faq">
        <div class="scare-container">
            <header class="scare-section-head scare-reveal">
                <span class="scare-eyebrow">INFORMASI PENGUNJUNG</span>
                <h2 class="scare-heading">PERTANYAAN DARI YANG MASIH HIDUP</h2>
                <p class="scare-subtitle">
                    Sebelum kamu memasuki dunia kami, ada beberapa hal yang perlu kamu ketahui.
                </p>
            </header>

            <div class="faq-wrapper">
                <div class="faq-item is-open scare-reveal">
                    <button type="button" class="faq-trigger" aria-expanded="true">
                        <span class="faq-question">Apa itu HomPim Scare?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </button>
                    <div class="faq-panel" style="max-height: 220px;">
                        <div class="faq-answer">
                            Rumah hantu di HomPim Play, Bandung, dengan cerita kasus pembunuhan satu keluarga pada 1997.
                        </div>
                    </div>
                </div>

                <div class="faq-item scare-reveal">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">Apakah ini kisah nyata?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Tidak. Kasus, media, dan institusi di dalamnya fiksi.
                        </div>
                    </div>
                </div>

                <div class="faq-item scare-reveal">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">Berapa harga tiketnya?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Mulai Rp 30.000 per orang dan tersedia paket grup.
                        </div>
                    </div>
                </div>

                <div class="faq-item scare-reveal">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">Berapa usia minimum?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Regulasi:
                            Usia 13 Tahun ke Atas, jika kurang dari 13 tahun wajib tanda tangan surat perjanjian.
                            Tidak memiliki riwayat penyakit jantung, asma, sesak nafas, panic attack atau anxiety
                        </div>
                    </div>
                </div>

                <div class="faq-item scare-reveal">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">Apakah termasuk tiket terusan HomPim Play?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Tidak, tiket HomPim Scare dijual terpisah.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================= --}}
    {{-- SECTION 7: FINAL CTA                              --}}
    {{-- ================================================= --}}
    <section class="scare-final-cta" id="booking">
        <div class="fog-layer" aria-hidden="true">
            <div class="fog-mist"></div>
            <div class="fog-mist fog-mist-secondary"></div>
        </div>
        <div class="scare-container scare-reveal">
            <span class="scare-eyebrow">PINTU TERBUKA UNTUKMU</span>
            <h2 class="scare-heading">THE SCARE IS WAITING FOR YOU.</h2>
            <p>Keberanianmu akan diuji. Apakah kamu berani masuk?</p>
            <div class="scare-hero-actions">
                <a href="https://wa.me/6281111110724?text=Halo%20HomPim%20Scare,%20saya%20ingin%20booking%20tiket%20HomPim%20Scare."
                   target="_blank"
                   rel="noopener"
                   class="scare-btn-primary">
                    Booking Tiket Sekarang <i class="fa-solid fa-ticket"></i>
                </a>
                <a href="#hours" class="scare-btn-ghost">
                    Lihat Jam Operasional
                </a>
            </div>
        </div>
    </section>

</main>

{{-- Lightbox Modal --}}
<div class="scare-lightbox" id="scareLightbox" role="dialog" aria-modal="true" aria-labelledby="lightboxTitle">
    <div class="scare-lightbox-dialog">
        <button type="button" class="scare-lightbox-close" id="lightboxClose" aria-label="Tutup galeri">&times;</button>
        <div class="scare-lightbox-stage" id="lightboxStage"></div>
        <div class="scare-lightbox-caption">
            <div>
                <span class="scare-eyebrow" id="lightboxCode" style="margin-bottom: 6px;"></span>
                <h3 class="scare-heading" id="lightboxTitle" style="font-size: 20px; margin-bottom: 6px;"></h3>
                <p id="lightboxDesc" style="margin: 0; color: #bdb6ac; font-size: 14px;"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Scroll Reveal
    const revealEls = document.querySelectorAll('.scare-reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealEls.forEach(el => observer.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('is-visible'));
    }

    // 2. Subtle Cinematic Parallax
    const parallaxEls = document.querySelectorAll('[data-parallax]');
    let ticking = false;
    function updateParallax() {
        const scrollY = window.pageYOffset || document.documentElement.scrollTop;
        parallaxEls.forEach(el => {
            const speed = parseFloat(el.getAttribute('data-parallax')) || 0.15;
            el.style.transform = `translate3d(0, ${Math.round(scrollY * speed)}px, 0)`;
        });
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }
    }, { passive: true });

    // 3. Subtle Periodic Glitch Pulse on Hero Headline
    const glitchTitle = document.querySelector('.glitch-text');
    if (glitchTitle) {
        setInterval(() => {
            glitchTitle.classList.add('is-glitching');
            setTimeout(() => glitchTitle.classList.remove('is-glitching'), 180);
        }, 5200);
    }

    // 4. Smooth FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const trigger = item.querySelector('.faq-trigger');
        const panel = item.querySelector('.faq-panel');
        trigger.addEventListener('click', () => {
            const isOpen = item.classList.contains('is-open');

            faqItems.forEach(other => {
                other.classList.remove('is-open');
                other.querySelector('.faq-trigger').setAttribute('aria-expanded', 'false');
                other.querySelector('.faq-panel').style.maxHeight = null;
            });

            if (!isOpen) {
                item.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                panel.style.maxHeight = panel.scrollHeight + 'px';
            }
        });
    });

    // 5. Gallery Lightbox
    const lightbox = document.getElementById('scareLightbox');
    const lightboxStage = document.getElementById('lightboxStage');
    const lightboxCode = document.getElementById('lightboxCode');
    const lightboxTitle = document.getElementById('lightboxTitle');
    const lightboxDesc = document.getElementById('lightboxDesc');
    const lightboxClose = document.getElementById('lightboxClose');

    document.querySelectorAll('.gallery-item').forEach(card => {
        card.addEventListener('click', () => {
            const visual = card.querySelector('.gallery-item-visual').cloneNode(true);
            visual.style.transform = 'none';
            lightboxStage.innerHTML = '';
            lightboxStage.appendChild(visual);
            lightboxCode.textContent = card.getAttribute('data-lightbox-code') || '';
            lightboxTitle.textContent = card.getAttribute('data-lightbox-title') || '';
            lightboxDesc.textContent = card.getAttribute('data-lightbox-desc') || '';
            lightbox.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeLightbox() {
        lightbox.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    lightboxClose.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
            closeLightbox();
        }
    });
});
</script>
@endsection
