@extends('layouts.app')

@section('title', $setting->site_title)

@push('styles')
    :root,
    [data-theme="dark"] {
        --portal-surface-glass: rgba(24, 28, 40, 0.78);
        --portal-surface-card: rgba(28, 33, 48, 0.86);
        --portal-surface-card-hover: rgba(36, 43, 62, 0.94);
        --portal-topbar-stuck: rgba(16, 20, 31, 0.84);
        --portal-scrim-top: rgba(11, 16, 28, 0.56);
        --portal-scrim-mid: rgba(14, 19, 32, 0.78);
        --portal-scrim-bottom: rgba(15, 20, 31, 0.93);
        --portal-hero-shadow: 0 2px 18px rgba(0, 0, 0, 0.45);
        --portal-emblem-bg: rgba(255, 255, 255, 0.94);
        --portal-emblem-ring: rgba(255, 255, 255, 0.28);
        --portal-spotlight: rgba(96, 165, 250, 0.16);
    }

    [data-theme="light"] {
        --portal-surface-glass: rgba(255, 255, 255, 0.82);
        --portal-surface-card: rgba(255, 255, 255, 0.90);
        --portal-surface-card-hover: rgba(255, 255, 255, 0.98);
        --portal-topbar-stuck: rgba(248, 250, 252, 0.86);
        --portal-scrim-top: rgba(241, 246, 253, 0.58);
        --portal-scrim-mid: rgba(242, 246, 252, 0.82);
        --portal-scrim-bottom: rgba(244, 246, 249, 0.95);
        --portal-hero-shadow: 0 1px 12px rgba(255, 255, 255, 0.72);
        --portal-emblem-bg: rgba(255, 255, 255, 0.96);
        --portal-emblem-ring: rgba(15, 23, 42, 0.10);
        --portal-spotlight: rgba(29, 78, 216, 0.10);
    }

    /* Top Reading / Scroll Progress Bar */
    .scroll-progress-track {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        z-index: 60;
        pointer-events: none;
        background: transparent;
    }

    .scroll-progress-bar {
        height: 100%;
        width: 100%;
        background: linear-gradient(90deg, #facc15 0%, var(--accent) 55%, #38bdf8 100%);
        transform-origin: left center;
        transform: scaleX(0);
        will-change: transform;
    }

    /* Dedicated Campus Background Canvas with GPU Parallax */
    .portal-bg-canvas {
        position: fixed;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
        background-color: var(--bg);
    }

    .portal-bg-image {
        position: absolute;
        inset: -8% 0;
        width: 100%;
        height: 116%;
        background-image: url('{{ $setting->display_background_url }}');
        background-size: cover;
        background-position: center 34%;
        transform: translate3d(0, var(--bg-parallax, 0px), 0) scale(var(--bg-scale, 1.05));
        will-change: transform;
        transition: filter 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .portal-bg-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            180deg,
            var(--portal-scrim-top) 0%,
            var(--portal-scrim-mid) 46%,
            var(--portal-scrim-bottom) 100%
        );
        transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1), background 0.25s ease;
    }

    .portal-bg-depth {
        position: absolute;
        inset: 0;
        background: var(--bg);
        opacity: var(--scroll-depth, 0);
        transition: background-color 0.25s ease;
    }

    /* Campus Panorama Peek Mode */
    body.is-campus-peek .portal-bg-scrim {
        opacity: 0.12;
    }

    body.is-campus-peek .portal-bg-depth {
        opacity: 0 !important;
    }

    body.is-campus-peek .portal-main,
    body.is-campus-peek .portal-footer,
    body.is-campus-peek .portal-topbar-wrap,
    body.is-campus-peek .back-to-top {
        opacity: 0;
        pointer-events: none;
        transform: translateY(14px);
    }

    .campus-peek-exit {
        position: fixed;
        left: 50%;
        bottom: 28px;
        transform: translate(-50%, 18px);
        z-index: 70;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 11px 20px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.26);
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #f8fafc;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.38);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.18s ease;
    }

    .campus-peek-exit:hover {
        background: rgba(15, 23, 42, 0.94);
    }

    body.is-campus-peek .campus-peek-exit {
        opacity: 1;
        pointer-events: auto;
        transform: translate(-50%, 0);
    }

    .portal-shell {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        position: relative;
        z-index: 1;
    }

    /* Sticky Scroll-Aware Topbar */
    .portal-topbar-wrap {
        position: sticky;
        top: 0;
        z-index: 40;
        width: 100%;
        border-bottom: 1px solid transparent;
        transition:
            background-color 0.28s ease,
            border-color 0.28s ease,
            box-shadow 0.28s ease,
            backdrop-filter 0.28s ease,
            opacity 0.35s ease,
            transform 0.35s ease;
    }

    .portal-topbar-wrap.is-scrolled {
        background: var(--portal-topbar-stuck);
        border-bottom-color: var(--border);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.16);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }

    .portal-topbar {
        width: 100%;
        max-width: 1120px;
        margin: 0 auto;
        padding: 15px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        transition: padding 0.25s ease;
    }

    .portal-topbar-wrap.is-scrolled .portal-topbar {
        padding-top: 10px;
        padding-bottom: 10px;
    }

    .inst-pill {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ink);
        padding: 5px 13px 5px 7px;
        border-radius: 999px;
        background: var(--portal-surface-glass);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid var(--border);
        text-decoration: none;
        transition: border-color 0.2s ease, transform 0.2s ease, background-color 0.2s ease;
    }

    .inst-pill:hover {
        border-color: var(--border-strong);
        transform: translateY(-1px);
    }

    .inst-logo {
        width: 24px;
        height: 24px;
        object-fit: contain;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.94);
        padding: 2px;
        flex-shrink: 0;
    }

    .inst-dot {
        width: 7px;
        height: 7px;
        border-radius: 999px;
        background: var(--success);
        box-shadow: 0 0 0 3px var(--success-soft);
        flex-shrink: 0;
    }

    /* Scroll-Spy Quick Jump Navigation */
    .topbar-nav {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px;
        border-radius: 999px;
        background: var(--portal-surface-glass);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid var(--border);
    }

    .topbar-nav-link {
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ink-secondary);
        text-decoration: none;
        transition: background-color 0.18s ease, color 0.18s ease;
    }

    .topbar-nav-link:hover {
        color: var(--ink);
        background: var(--surface-hover);
    }

    .topbar-nav-link.is-active {
        background: var(--accent);
        color: #ffffff;
    }

    .topbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .portal-topbar .btn-icon,
    .portal-topbar .btn-secondary {
        background: var(--portal-surface-glass);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .portal-main {
        flex: 1;
        width: 100%;
        max-width: 1060px;
        margin: 0 auto;
        padding: 36px 24px 68px;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: opacity 0.35s ease, transform 0.35s ease;
    }

    .portal-hero {
        text-align: center;
        max-width: 720px;
        width: 100%;
        margin-bottom: 34px;
        padding-top: 8px;
        scroll-margin-top: 84px;
    }

    .portal-brand-stack {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
        margin-bottom: 12px;
    }

    .portal-emblem {
        width: 82px;
        height: 82px;
        border-radius: 24px;
        background: var(--portal-emblem-bg);
        border: 2px solid var(--portal-emblem-ring);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.28);
        overflow: hidden;
        flex-shrink: 0;
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
    }

    .portal-emblem:hover {
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 18px 38px rgba(15, 23, 42, 0.34);
    }

    .portal-emblem img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .portal-title {
        margin: 0;
        font-size: clamp(26px, 3.8vw, 40px);
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.14;
        text-shadow: var(--portal-hero-shadow);
    }

    .portal-subtitle {
        margin: 8px auto 0;
        max-width: 560px;
        font-size: 15px;
        font-weight: 500;
        color: var(--ink-secondary);
        text-shadow: var(--portal-hero-shadow);
    }

    .portal-search-wrap {
        width: 100%;
        max-width: 640px;
        margin: 24px auto 0;
        position: relative;
    }

    .portal-search-icon {
        position: absolute;
        left: 17px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ink-muted);
        pointer-events: none;
        display: inline-flex;
        transition: color 0.18s ease;
    }

    .portal-search-wrap:focus-within .portal-search-icon {
        color: var(--accent);
    }

    .portal-search-input {
        width: 100%;
        height: 52px;
        padding: 0 76px 0 48px;
        border-radius: 14px;
        border: 1px solid var(--border);
        background: var(--portal-surface-card);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        color: var(--ink);
        font-family: inherit;
        font-size: 14.5px;
        box-shadow: var(--shadow-md);
        outline: none;
        transition: border-color 0.18s ease, box-shadow 0.2s ease, background-color 0.18s ease, transform 0.18s ease;
    }

    .portal-search-input::placeholder {
        color: var(--ink-muted);
    }

    .portal-search-input:focus {
        border-color: var(--accent);
        background: var(--portal-surface-card-hover);
        box-shadow: 0 0 0 4px var(--accent-soft), var(--shadow-md);
    }

    .portal-search-hint {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .kbd-key {
        font-size: 11px;
        font-weight: 600;
        color: var(--ink-muted);
        background: var(--surface-subtle);
        border: 1px solid var(--border);
        padding: 2px 7px;
        border-radius: 6px;
    }

    .search-clear-btn {
        display: none;
        border: none;
        background: var(--surface-subtle);
        color: var(--ink-secondary);
        width: 26px;
        height: 26px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 15px;
        line-height: 1;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .search-clear-btn:hover {
        background: var(--surface-hover);
        color: var(--ink);
    }

    .search-clear-btn.is-visible {
        display: inline-flex;
    }

    .category-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        margin: 20px 0 0;
        width: 100%;
    }

    .cat-pill {
        border: 1px solid var(--border);
        background: var(--portal-surface-glass);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: var(--ink-secondary);
        padding: 7px 15px;
        border-radius: 999px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition:
            background-color 0.18s ease,
            border-color 0.18s ease,
            color 0.18s ease,
            transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1),
            box-shadow 0.18s ease;
    }

    .cat-pill:hover {
        background: var(--portal-surface-card-hover);
        border-color: var(--border-strong);
        color: var(--ink);
        transform: translateY(-2px);
    }

    .cat-pill:active {
        transform: translateY(0) scale(0.97);
    }

    .cat-pill.is-active {
        background: var(--accent);
        border-color: var(--accent);
        color: #ffffff;
        box-shadow: 0 6px 18px var(--accent-soft);
    }

    /* Interactive Hero Scroll Cue */
    .hero-scroll-cue {
        margin-top: 22px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 999px;
        background: var(--portal-surface-glass);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid var(--border);
        color: var(--ink-secondary);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: opacity 0.3s ease, transform 0.25s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .hero-scroll-cue:hover {
        color: var(--ink);
        border-color: var(--border-strong);
        transform: translateY(2px);
    }

    .hero-scroll-cue.is-hidden {
        opacity: 0.35;
    }

    .hero-scroll-cue svg {
        animation: gentleBounce 2.2s ease-in-out infinite;
    }

    @keyframes gentleBounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(3px); }
    }

    .section-block {
        width: 100%;
        margin-bottom: 48px;
        scroll-margin-top: 84px;
    }

    .section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
        padding: 0 2px;
    }

    .section-title {
        margin: 0;
        font-size: 13.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--ink-secondary);
        display: inline-flex;
        align-items: center;
        gap: 9px;
    }

    .section-title::before {
        content: '';
        width: 4px;
        height: 15px;
        border-radius: 999px;
        background: var(--accent);
        display: inline-block;
    }

    .section-count {
        font-size: 12.5px;
        color: var(--ink-secondary);
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
        background: var(--portal-surface-glass);
        border: 1px solid var(--border);
    }

    /* Scroll Reveal Motion Layer (Progressive Enhancement) */
    .js-motion [data-reveal]:not(.is-revealed-done) {
        transition:
            opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1) var(--reveal-delay, 0ms),
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1) var(--reveal-delay, 0ms);
    }

    .js-motion [data-reveal]:not(.is-revealed) {
        opacity: 0;
        transform: translate3d(0, 22px, 0);
    }

    @keyframes filterPopIn {
        from {
            opacity: 0;
            transform: translate3d(0, 10px, 0) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    .is-filter-enter {
        animation: filterPopIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Firefox New Tab Inspired Shortcut Grid */
    .shortcut-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 16px 14px;
        width: 100%;
    }

    .shortcut-tile {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 15px 10px 13px;
        border-radius: 16px;
        text-decoration: none;
        background: var(--portal-surface-glass);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid var(--border);
        transition:
            background-color 0.2s ease,
            border-color 0.2s ease,
            transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1),
            box-shadow 0.24s ease;
        position: relative;
    }

    .shortcut-tile:hover {
        background: var(--portal-surface-card-hover);
        border-color: var(--accent);
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }

    .shortcut-tile:active {
        transform: translateY(-1px) scale(0.97);
    }

    .shortcut-tile.is-disabled {
        opacity: 0.82;
    }

    .tile-icon-box {
        width: 72px;
        height: 72px;
        border-radius: 16px;
        background: var(--surface);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
        position: relative;
        overflow: hidden;
        transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease;
    }

    .shortcut-tile:hover .tile-icon-box {
        transform: scale(1.07);
        box-shadow: var(--shadow-md);
    }

    .tile-icon-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .tile-monogram {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .tile-status-dot {
        position: absolute;
        right: 6px;
        bottom: 6px;
        width: 10px;
        height: 10px;
        border-radius: 999px;
        border: 2px solid var(--surface);
    }

    .dot-active { background: var(--success); }
    .dot-coming_soon { background: var(--warning); }
    .dot-maintenance { background: var(--danger); }

    .tile-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
        line-height: 1.3;
        max-width: 100%;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .tile-sub {
        margin-top: 3px;
        font-size: 11px;
        color: var(--ink-muted);
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Interactive Featured Project Cards with Pointer Spotlight & Gentle 3D Tilt */
    .featured-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        width: 100%;
    }

    .featured-card {
        display: flex;
        flex-direction: column;
        border-radius: 16px;
        background: var(--portal-surface-card);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--border);
        overflow: hidden;
        text-decoration: none;
        box-shadow: var(--shadow-sm);
        position: relative;
        transform: perspective(900px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateY(var(--lift, 0px));
        transition:
            transform 0.14s ease-out,
            border-color 0.2s ease,
            box-shadow 0.24s ease,
            background-color 0.2s ease;
        will-change: transform;
    }

    .featured-card::after {
        content: '';
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(
            320px circle at var(--mx, 50%) var(--my, 50%),
            var(--portal-spotlight),
            transparent 65%
        );
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .featured-card:hover {
        --lift: -5px;
        background: var(--portal-surface-card-hover);
        border-color: var(--accent);
        box-shadow: var(--shadow-md);
    }

    .featured-card:hover::after {
        opacity: 1;
    }

    .featured-banner {
        height: 132px;
        width: 100%;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid var(--border);
    }

    .featured-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .featured-card:hover .featured-banner img {
        transform: scale(1.06);
    }

    .featured-banner-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 20px;
        color: #ffffff;
        transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .featured-card:hover .featured-banner-fallback {
        transform: scale(1.03);
    }

    .banner-fallback-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.28);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 700;
        overflow: hidden;
        flex-shrink: 0;
    }

    .banner-fallback-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .banner-host-chip {
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.42);
        color: #ffffff;
        max-width: 180px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .featured-body {
        padding: 16px 17px 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
        position: relative;
        z-index: 1;
    }

    .featured-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .featured-owner {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--ink-muted);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .featured-title {
        margin: 0 0 6px;
        font-size: 15.5px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.3;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .featured-arrow {
        color: var(--ink-muted);
        flex-shrink: 0;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .featured-card:hover .featured-arrow {
        color: var(--accent);
        transform: translate(3px, -2px);
    }

    .featured-desc {
        margin: 0;
        font-size: 13px;
        color: var(--ink-muted);
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .empty-state {
        display: none;
        width: 100%;
        text-align: center;
        padding: 42px 20px;
        border-radius: 16px;
        background: var(--portal-surface-card);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px dashed var(--border-strong);
        color: var(--ink-muted);
    }

    .empty-state.is-visible {
        display: block;
    }

    .portal-footer {
        width: 100%;
        border-top: 1px solid var(--border);
        background: var(--portal-surface-glass);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 20px 24px;
        text-align: center;
        font-size: 12.5px;
        color: var(--ink-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        transition: opacity 0.35s ease, transform 0.35s ease;
    }

    .footer-logo {
        width: 22px;
        height: 22px;
        object-fit: contain;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.94);
        padding: 2px;
    }

    /* Floating Back-to-Top Button with Circular Scroll Progress Ring */
    .back-to-top {
        position: fixed;
        right: 22px;
        bottom: 24px;
        width: 48px;
        height: 48px;
        border-radius: 999px;
        border: 1px solid var(--border);
        background: var(--portal-surface-card);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: var(--ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 45;
        box-shadow: var(--shadow-md);
        opacity: 0;
        pointer-events: none;
        transform: translateY(14px) scale(0.92);
        transition: opacity 0.25s ease, transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.18s ease, color 0.18s ease;
    }

    .back-to-top.is-visible {
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0) scale(1);
    }

    .back-to-top:hover {
        border-color: var(--accent);
        color: var(--accent);
        transform: translateY(-3px) scale(1.05);
    }

    .back-to-top-ring {
        position: absolute;
        inset: -1px;
        width: 48px;
        height: 48px;
        transform: rotate(-90deg);
        pointer-events: none;
    }

    .back-to-top-ring circle {
        fill: none;
        stroke: var(--accent);
        stroke-width: 2.5;
        stroke-linecap: round;
        stroke-dasharray: 138.23;
        stroke-dashoffset: 138.23;
        transition: stroke-dashoffset 0.08s linear;
    }

    .toast-banner {
        position: fixed;
        left: 20px;
        bottom: 22px;
        max-width: 380px;
        padding: 13px 16px;
        border-radius: 12px;
        background: var(--portal-surface-card-hover);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: var(--ink);
        border: 1px solid var(--border-strong);
        box-shadow: var(--shadow-md);
        font-size: 13px;
        font-weight: 500;
        z-index: 55;
        opacity: 0;
        pointer-events: none;
        transform: translateY(12px);
        transition: opacity 0.24s ease, transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .toast-banner.is-visible {
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
    }

    @media (max-width: 960px) {
        .shortcut-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
        .featured-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .topbar-nav {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .portal-topbar {
            padding: 12px 16px;
        }
        .inst-pill span.inst-text {
            max-width: 118px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .portal-topbar .btn-secondary {
            padding: 7px 11px;
            font-size: 12.5px;
        }
        .portal-main {
            padding: 24px 16px 52px;
        }
        .portal-emblem {
            width: 70px;
            height: 70px;
            border-radius: 20px;
        }
        .shortcut-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 11px 8px;
        }
        .featured-grid {
            grid-template-columns: 1fr;
        }
        .tile-icon-box {
            width: 60px;
            height: 60px;
        }
        .back-to-top {
            right: 16px;
            bottom: 18px;
            width: 44px;
            height: 44px;
        }
        .back-to-top-ring {
            width: 44px;
            height: 44px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .portal-bg-image {
            transform: none !important;
        }
        .hero-scroll-cue svg {
            animation: none !important;
        }
        .js-motion [data-reveal] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .featured-card {
            transform: none !important;
        }
        .is-filter-enter {
            animation: none !important;
        }
    }
@endpush

@section('body')
<div class="scroll-progress-track" aria-hidden="true">
    <div class="scroll-progress-bar" id="scrollProgressBar"></div>
</div>

<div class="portal-bg-canvas" aria-hidden="true">
    <div class="portal-bg-image" id="portalBgImage"></div>
    <div class="portal-bg-scrim"></div>
    <div class="portal-bg-depth" id="portalBgDepth"></div>
</div>

<button type="button" class="campus-peek-exit" id="campusPeekExitBtn" aria-label="Kembali ke tampilan portal">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M19 12H5M12 19l-7-7 7-7"></path>
    </svg>
    <span>Kembali ke Portal · Kampus UNSADA</span>
</button>

<div class="portal-shell">
    <div class="portal-topbar-wrap" id="portalTopbarWrap">
        <header class="portal-topbar">
            <a href="#portalHero" class="inst-pill" aria-label="Beranda {{ $setting->institution_label }}">
                <img src="{{ $setting->display_logo_url }}" alt="Logo UNSADA" class="inst-logo" width="24" height="24">
                <span class="inst-dot" aria-hidden="true"></span>
                <span class="inst-text">{{ $setting->institution_label }}</span>
            </a>

            <nav class="topbar-nav" aria-label="Navigasi Cepat Bagian Portal">
                <a href="#portalHero" class="topbar-nav-link is-active" data-nav-target="portalHero">Beranda</a>
                <a href="#shortcutSection" class="topbar-nav-link" data-nav-target="shortcutSection">Pintasan</a>
                @if ($featuredApps->isNotEmpty())
                    <a href="#featuredSection" class="topbar-nav-link" data-nav-target="featuredSection">Unggulan</a>
                @endif
            </nav>

            <div class="topbar-actions">
                <button type="button" class="btn-icon" id="campusPeekBtn" title="Lihat Latar Lingkungan Kampus UNSADA" aria-label="Lihat Latar Lingkungan Kampus UNSADA">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                </button>

                <button type="button" class="btn-icon" onclick="togglePortalTheme()" title="Ganti Tema Light / Dark" aria-label="Ganti Tema Light atau Dark">
                    <span class="theme-icon-sun" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                        </svg>
                    </span>
                    <span class="theme-icon-moon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                        </svg>
                    </span>
                </button>

                <a href="{{ auth()->check() ? route('admin.apps.index') : route('login') }}" class="btn btn-secondary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <span>{{ auth()->check() ? 'Kelola Portal' : 'Admin Portal' }}</span>
                </a>
            </div>
        </header>
    </div>

    <main class="portal-main">
        @if (session('portal_notice'))
            <div class="alert alert-warning" style="width: 100%; max-width: 640px;">
                {{ session('portal_notice') }}
            </div>
        @endif

        <section class="portal-hero" id="portalHero" data-spy-section="portalHero" aria-label="Pencarian Aplikasi Portal">
            <div class="portal-brand-stack" data-reveal style="--reveal-delay: 0ms;">
                <div class="portal-emblem">
                    <img src="{{ $setting->display_logo_url }}" alt="Logo Universitas Darma Persada (UNSADA)" width="66" height="66">
                </div>
                <h1 class="portal-title">{{ $setting->site_title }}</h1>
            </div>

            @if (filled($setting->site_subtitle))
                <p class="portal-subtitle" data-reveal style="--reveal-delay: 70ms;">{{ $setting->site_subtitle }}</p>
            @endif

            <div class="portal-search-wrap" data-reveal style="--reveal-delay: 130ms;">
                <span class="portal-search-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                </span>
                <input
                    id="portalSearchInput"
                    type="search"
                    class="portal-search-input"
                    placeholder="{{ $setting->search_placeholder }}"
                    autocomplete="off"
                    aria-label="Cari aplikasi di portal"
                >
                <div class="portal-search-hint">
                    <button type="button" id="searchClearBtn" class="search-clear-btn" aria-label="Hapus pencarian">&times;</button>
                    <span class="kbd-key" id="searchKbdHint">/</span>
                </div>
            </div>

            <div class="category-bar" role="tablist" aria-label="Filter kategori aplikasi" data-reveal style="--reveal-delay: 190ms;">
                <button type="button" class="cat-pill is-active" data-category="all">Semua ({{ $apps->count() }})</button>
                @foreach ($categories as $category)
                    <button type="button" class="cat-pill" data-category="{{ strtolower($category) }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>

            <a href="#shortcutSection" class="hero-scroll-cue" id="heroScrollCue" data-reveal style="--reveal-delay: 240ms;">
                <span>Jelajahi Layanan</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"></path>
                </svg>
            </a>
        </section>

        {{-- Shortcut Tiles Grid --}}
        <section class="section-block" id="shortcutSection" data-spy-section="shortcutSection" aria-label="Pintasan Aplikasi">
            <div class="section-head" data-reveal>
                <h2 class="section-title">Pintasan Aplikasi</h2>
                <span class="section-count" id="visibleAppsCount">{{ $apps->count() }} aplikasi</span>
            </div>

            <div class="shortcut-grid" id="shortcutGrid">
                @foreach ($apps as $app)
                    @php
                        $isLaunchable = $app->isLaunchable();
                        $searchText = strtolower(implode(' ', array_filter([
                            $app->name,
                            $app->description,
                            $app->category,
                            $app->owner_label,
                            $app->url,
                        ])));
                        $staggerMs = ($loop->index % 6) * 55;
                    @endphp
                    <a
                        href="{{ $isLaunchable ? route('portal.go', $app) : '#unavailable' }}"
                        @if ($isLaunchable && $app->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                        class="shortcut-tile {{ $isLaunchable ? '' : 'is-disabled' }}"
                        data-reveal
                        style="--reveal-delay: {{ $staggerMs }}ms;"
                        data-portal-item="shortcut"
                        data-category="{{ strtolower($app->category) }}"
                        data-search="{{ $searchText }}"
                        data-launchable="{{ $isLaunchable ? '1' : '0' }}"
                        data-app-name="{{ $app->name }}"
                        data-status-label="{{ $app->status_label }}"
                        title="{{ $app->description ?: $app->name }}"
                    >
                        <div class="tile-icon-box">
                            @if ($app->icon_url)
                                <img src="{{ $app->icon_url }}" alt="Ikon {{ $app->name }}">
                            @else
                                <span class="tile-monogram" style="background-color: {{ $app->accent_color }};">
                                    {{ $app->initials }}
                                </span>
                            @endif
                            <span class="tile-status-dot dot-{{ $app->status }}" title="Status: {{ $app->status_label }}"></span>
                        </div>
                        <span class="tile-name">{{ $app->name }}</span>
                        <span class="tile-sub">
                            {{ $isLaunchable ? $app->host_display : $app->status_label }}
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="empty-state" id="emptyState">
                <strong>Tidak ada aplikasi yang cocok dengan pencarian Anda.</strong>
                <div style="margin-top: 6px; font-size: 13px;">Coba kata kunci lain atau pilih kategori <em>Semua</em>.</div>
            </div>
        </section>

        {{-- Featured Cards Strip --}}
        @if ($featuredApps->isNotEmpty())
            <section class="section-block" id="featuredSection" data-spy-section="featuredSection" aria-label="Proyek Tim KP dan Layanan Unggulan">
                <div class="section-head" data-reveal>
                    <h2 class="section-title">Proyek Tim KP &amp; Aplikasi Unggulan</h2>
                    <span class="section-count" id="visibleFeaturedCount">{{ $featuredApps->count() }} unggulan</span>
                </div>

                <div class="featured-grid" id="featuredGrid">
                    @foreach ($featuredApps as $app)
                        @php
                            $isLaunchable = $app->isLaunchable();
                            $searchText = strtolower(implode(' ', array_filter([
                                $app->name,
                                $app->description,
                                $app->category,
                                $app->owner_label,
                                $app->url,
                            ])));
                            $staggerMs = ($loop->index % 3) * 75;
                        @endphp
                        <a
                            href="{{ $isLaunchable ? route('portal.go', $app) : '#unavailable' }}"
                            @if ($isLaunchable && $app->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                            class="featured-card"
                            data-reveal
                            data-tilt-card
                            style="--reveal-delay: {{ $staggerMs }}ms;"
                            data-portal-item="featured"
                            data-category="{{ strtolower($app->category) }}"
                            data-search="{{ $searchText }}"
                            data-launchable="{{ $isLaunchable ? '1' : '0' }}"
                            data-app-name="{{ $app->name }}"
                            data-status-label="{{ $app->status_label }}"
                        >
                            <div class="featured-banner">
                                @if ($app->banner_url)
                                    <img src="{{ $app->banner_url }}" alt="Preview {{ $app->name }}">
                                @else
                                    <div class="featured-banner-fallback" style="background: linear-gradient(135deg, {{ $app->accent_color }}, #0f172a);">
                                        <span class="banner-fallback-icon">
                                            @if ($app->icon_url)
                                                <img src="{{ $app->icon_url }}" alt="Ikon {{ $app->name }}">
                                            @else
                                                {{ $app->initials }}
                                            @endif
                                        </span>
                                        <span class="banner-host-chip">{{ $app->host_display }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="featured-body">
                                <div class="featured-meta">
                                    <span class="featured-owner">{{ $app->owner_label ?: $app->category }}</span>
                                    <span class="badge badge-{{ $app->status }}">{{ $app->status_label }}</span>
                                </div>
                                <h3 class="featured-title">
                                    <span>{{ $app->name }}</span>
                                    <svg class="featured-arrow" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 17 17 7M7 7h10v10"></path>
                                    </svg>
                                </h3>
                                <p class="featured-desc">
                                    {{ $app->description ?: 'Klik untuk membuka layanan aplikasi web.' }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    @if (filled($setting->footer_text))
        <footer class="portal-footer">
            <img src="{{ $setting->display_logo_url }}" alt="Logo UNSADA" class="footer-logo" width="22" height="22">
            <span>{{ $setting->footer_text }}</span>
        </footer>
    @endif
</div>

<button type="button" class="back-to-top" id="backToTopBtn" title="Kembali ke atas" aria-label="Kembali ke atas halaman">
    <svg class="back-to-top-ring" viewBox="0 0 48 48" aria-hidden="true">
        <circle id="backToTopCircle" cx="24" cy="24" r="22"></circle>
    </svg>
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m18 15-6-6-6 6"></path>
    </svg>
</button>

<div class="toast-banner" id="portalToast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
<script>
    (function () {
        var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!prefersReducedMotion) {
            document.documentElement.classList.add('js-motion');
        }

        var searchInput = document.getElementById('portalSearchInput');
        var clearBtn = document.getElementById('searchClearBtn');
        var kbdHint = document.getElementById('searchKbdHint');
        var catButtons = document.querySelectorAll('.cat-pill');
        var shortcutItems = document.querySelectorAll('[data-portal-item="shortcut"]');
        var featuredItems = document.querySelectorAll('[data-portal-item="featured"]');
        var featuredSection = document.getElementById('featuredSection');
        var emptyState = document.getElementById('emptyState');
        var visibleCount = document.getElementById('visibleAppsCount');
        var visibleFeaturedCount = document.getElementById('visibleFeaturedCount');
        var toast = document.getElementById('portalToast');

        var progressBar = document.getElementById('scrollProgressBar');
        var topbarWrap = document.getElementById('portalTopbarWrap');
        var bgImage = document.getElementById('portalBgImage');
        var bgDepth = document.getElementById('portalBgDepth');
        var heroScrollCue = document.getElementById('heroScrollCue');
        var backToTopBtn = document.getElementById('backToTopBtn');
        var backToTopCircle = document.getElementById('backToTopCircle');
        var navLinks = document.querySelectorAll('.topbar-nav-link');
        var spySections = document.querySelectorAll('[data-spy-section]');
        var campusPeekBtn = document.getElementById('campusPeekBtn');
        var campusPeekExitBtn = document.getElementById('campusPeekExitBtn');

        var activeCategory = 'all';
        var toastTimer = null;
        var ringCircumference = 2 * Math.PI * 22;

        function showToast(message) {
            if (!toast) return;
            toast.textContent = message;
            toast.classList.add('is-visible');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () {
                toast.classList.remove('is-visible');
            }, 3800);
        }

        function triggerFilterEnter(el) {
            if (prefersReducedMotion) return;
            el.classList.remove('is-filter-enter');
            void el.offsetWidth;
            el.classList.add('is-filter-enter');
        }

        function applyFilters(animate) {
            var q = (searchInput.value || '').trim().toLowerCase();
            var shownShortcuts = 0;
            var shownFeatured = 0;

            clearBtn.classList.toggle('is-visible', q.length > 0);
            kbdHint.style.display = q.length > 0 ? 'none' : 'inline-flex';

            shortcutItems.forEach(function (el) {
                var catMatch = activeCategory === 'all' || el.dataset.category === activeCategory;
                var qMatch = q === '' || (el.dataset.search || '').indexOf(q) !== -1;
                var visible = catMatch && qMatch;
                el.style.display = visible ? 'flex' : 'none';
                if (visible) {
                    el.classList.add('is-revealed', 'is-revealed-done');
                    if (animate) triggerFilterEnter(el);
                    shownShortcuts++;
                }
            });

            featuredItems.forEach(function (el) {
                var catMatch = activeCategory === 'all' || el.dataset.category === activeCategory;
                var qMatch = q === '' || (el.dataset.search || '').indexOf(q) !== -1;
                var visible = catMatch && qMatch;
                el.style.display = visible ? 'flex' : 'none';
                if (visible) {
                    el.classList.add('is-revealed', 'is-revealed-done');
                    if (animate) triggerFilterEnter(el);
                    shownFeatured++;
                }
            });

            if (visibleCount) {
                visibleCount.textContent = shownShortcuts + ' aplikasi';
            }

            if (visibleFeaturedCount) {
                visibleFeaturedCount.textContent = shownFeatured + ' unggulan';
            }

            if (emptyState) {
                emptyState.classList.toggle('is-visible', shownShortcuts === 0);
            }

            if (featuredSection) {
                featuredSection.style.display = shownFeatured > 0 ? 'block' : 'none';
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                applyFilters(false);
            });
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    var target = document.getElementById('shortcutSection');
                    if (target) {
                        target.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
                    }
                }
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                applyFilters(true);
                searchInput.focus();
            });
        }

        catButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                catButtons.forEach(function (b) { b.classList.remove('is-active'); });
                btn.classList.add('is-active');
                activeCategory = btn.dataset.category;
                applyFilters(true);
            });
        });

        /* Campus Panorama Peek Toggle */
        function setCampusPeek(active) {
            document.body.classList.toggle('is-campus-peek', active);
        }

        if (campusPeekBtn) {
            campusPeekBtn.addEventListener('click', function () {
                setCampusPeek(!document.body.classList.contains('is-campus-peek'));
            });
        }

        if (campusPeekExitBtn) {
            campusPeekExitBtn.addEventListener('click', function () {
                setCampusPeek(false);
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && document.body.classList.contains('is-campus-peek')) {
                setCampusPeek(false);
                return;
            }
            if (e.key === '/' && document.activeElement !== searchInput && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                if (window.scrollY > 180) {
                    window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
                }
                searchInput.focus();
            } else if (e.key === 'Escape' && document.activeElement === searchInput) {
                searchInput.value = '';
                applyFilters(true);
                searchInput.blur();
            }
        });

        document.querySelectorAll('[data-launchable="0"]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                showToast('"' + el.dataset.appName + '" berstatus ' + el.dataset.statusLabel + '. Tambahkan URL lewat menu Admin Portal saat sudah di-hosting.');
            });
        });

        /* Back to Top */
        if (backToTopBtn) {
            backToTopBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            });
        }

        /* Scroll Choreography: Progress Bar, Sticky Header, Campus Parallax & Depth, Back-to-Top Ring */
        var scrollTicking = false;

        function updateScrollEffects() {
            scrollTicking = false;
            var scrollY = window.scrollY || window.pageYOffset || 0;
            var maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            var progress = Math.min(1, Math.max(0, scrollY / maxScroll));

            if (progressBar) {
                progressBar.style.transform = 'scaleX(' + progress.toFixed(4) + ')';
            }

            if (topbarWrap) {
                topbarWrap.classList.toggle('is-scrolled', scrollY > 36);
            }

            if (heroScrollCue) {
                heroScrollCue.classList.toggle('is-hidden', scrollY > 110);
            }

            if (backToTopBtn) {
                backToTopBtn.classList.toggle('is-visible', scrollY > 220);
            }

            if (backToTopCircle) {
                backToTopCircle.style.strokeDashoffset = (ringCircumference * (1 - progress)).toFixed(2);
            }

            if (!prefersReducedMotion && bgImage) {
                var parallaxOffset = Math.min(scrollY * 0.14, 96);
                var scaleVal = 1.05 + progress * 0.04;
                bgImage.style.setProperty('--bg-parallax', (-parallaxOffset).toFixed(1) + 'px');
                bgImage.style.setProperty('--bg-scale', scaleVal.toFixed(4));
            }

            if (bgDepth) {
                var depth = Math.min(0.42, (scrollY / 520) * 0.42);
                bgDepth.style.setProperty('--scroll-depth', depth.toFixed(3));
            }
        }

        window.addEventListener('scroll', function () {
            if (!scrollTicking) {
                scrollTicking = true;
                window.requestAnimationFrame(updateScrollEffects);
            }
        }, { passive: true });
        window.addEventListener('resize', updateScrollEffects, { passive: true });
        updateScrollEffects();

        /* Staggered Scroll-Reveal via IntersectionObserver */
        var revealNodes = document.querySelectorAll('[data-reveal]');
        function markRevealed(el) {
            el.classList.add('is-revealed');
            var delayMs = parseInt(getComputedStyle(el).getPropertyValue('--reveal-delay'), 10) || 0;
            setTimeout(function () {
                el.classList.add('is-revealed-done');
            }, 600 + delayMs);
        }

        if (!prefersReducedMotion && 'IntersectionObserver' in window) {
            var revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        markRevealed(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '0px 0px -24px 0px',
                threshold: 0.04
            });

            revealNodes.forEach(function (node) {
                revealObserver.observe(node);
            });
        } else {
            revealNodes.forEach(function (node) {
                node.classList.add('is-revealed', 'is-revealed-done');
            });
        }

        /* Section Scroll-Spy for Sticky Navigation */
        if ('IntersectionObserver' in window && spySections.length && navLinks.length) {
            var spyObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var id = entry.target.getAttribute('data-spy-section');
                        navLinks.forEach(function (link) {
                            link.classList.toggle('is-active', link.getAttribute('data-nav-target') === id);
                        });
                    }
                });
            }, {
                rootMargin: '-28% 0px -55% 0px',
                threshold: 0.05
            });

            spySections.forEach(function (section) {
                spyObserver.observe(section);
            });
        }

        /* Interactive Pointer-Tracking Spotlight & Gentle 3D Tilt on Featured Cards */
        var hasFinePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
        if (!prefersReducedMotion && hasFinePointer) {
            document.querySelectorAll('[data-tilt-card]').forEach(function (card) {
                card.addEventListener('pointermove', function (e) {
                    var rect = card.getBoundingClientRect();
                    var x = e.clientX - rect.left;
                    var y = e.clientY - rect.top;
                    var px = (x / rect.width) - 0.5;
                    var py = (y / rect.height) - 0.5;

                    card.style.setProperty('--mx', x.toFixed(1) + 'px');
                    card.style.setProperty('--my', y.toFixed(1) + 'px');
                    card.style.setProperty('--rx', (-py * 5).toFixed(2) + 'deg');
                    card.style.setProperty('--ry', (px * 5).toFixed(2) + 'deg');
                });

                card.addEventListener('pointerleave', function () {
                    card.style.setProperty('--rx', '0deg');
                    card.style.setProperty('--ry', '0deg');
                });
            });
        }
    })();
</script>
@endpush
