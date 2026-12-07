@extends('layouts.app')
@section('title', 'Layanan & Harga')
@push('styles')
<style>
    html, body {
        background: linear-gradient(160deg, #fffdf9 0%, #f9dfda 35%, #f5e6d3 70%, #f3d2cd 100%) !important;
        min-height: 100vh;
    }
    html:has(dialog[open]) { overflow: hidden; }

    /* ============ Token ============ */
    .mua-catalog {
        --c-esp: var(--mua-espresso, #3b2a2a);
        --c-cream: var(--mua-cream, #fff8f0);
        --c-gold: var(--mua-gold, #b8935a);
        --c-rose: var(--mua-rose, #c9807c);
        --c-blush: var(--mua-blush, #f2c9c4);
        --c-rose-deep: color-mix(in srgb, var(--c-rose) 68%, var(--c-esp));
        --c-line: rgba(184, 147, 90, 0.42);
        --ease: cubic-bezier(0.22, 1, 0.36, 1);
        background:
            radial-gradient(circle at 8% 6%, rgba(244, 194, 188, 0.55) 0%, transparent 40%),
            radial-gradient(circle at 92% 22%, rgba(212, 175, 118, 0.30) 0%, transparent 45%),
            radial-gradient(circle at 12% 80%, rgba(212, 175, 118, 0.26) 0%, transparent 45%),
            radial-gradient(circle at 88% 92%, rgba(244, 194, 188, 0.50) 0%, transparent 42%);
        min-height: 100vh;
        color: var(--c-esp);
    }
    .mua-catalog a:focus-visible,
    .mua-catalog button:focus-visible {
        outline: 3px solid var(--c-rose-deep);
        outline-offset: 3px;
    }

    /* ============ Tombol ============ */
    .mua-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.8rem 1.7rem;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.95rem;
        text-decoration: none;
        border: 1.5px solid transparent;
        cursor: pointer;
        transition: transform 0.2s var(--ease), background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
    }
    .mua-btn:hover { transform: translateY(-2px); }
    .mua-btn-solid {
        background: var(--c-esp);
        color: var(--c-cream);
        border-color: var(--c-gold);
        box-shadow: 0 10px 22px rgba(59, 42, 42, 0.22);
    }
    .mua-btn-solid:hover { background: var(--c-rose-deep); color: #fff; }
    .mua-btn-ghost {
        background: rgba(255, 255, 255, 0.7);
        color: var(--c-esp);
        border-color: var(--c-gold);
    }
    .mua-btn-ghost:hover { background: #fff; color: var(--c-esp); }

    /* ============ Hero ============ */
    .hero { padding-top: 3rem; padding-bottom: 1.5rem; }
    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        color: var(--c-rose-deep);
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 1rem;
    }
    .hero-kicker::before {
        content: "";
        width: 44px;
        height: 2px;
        background: linear-gradient(90deg, var(--c-rose), var(--c-gold));
        border-radius: 99px;
    }
    .hero-title {
        font-size: clamp(2.4rem, 5.2vw, 4rem);
        line-height: 1.05;
        font-weight: 700;
        letter-spacing: -0.5px;
        margin-bottom: 1.1rem;
    }
    .hero-lead {
        max-width: 470px;
        font-size: 1.05rem;
        line-height: 1.7;
        color: #5c4a4a;
        margin-bottom: 1.6rem;
    }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 0.8rem; margin-bottom: 2rem; }
    .hero-stats { display: flex; flex-wrap: wrap; gap: 2rem; }
    .hero-stat strong { display: block; font-size: 2.2rem; line-height: 1; color: var(--c-esp); }
    .hero-stat span { font-size: 0.85rem; color: #7a6666; }

    .collage { position: relative; height: 480px; max-width: 520px; margin-inline: auto; }
    .collage-frame {
        position: absolute;
        overflow: hidden;
        background: linear-gradient(145deg, var(--c-blush), var(--c-rose));
        border: 2px solid #fff;
        box-shadow: 0 22px 44px rgba(59, 42, 42, 0.2);
    }
    .collage-frame img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 20%; display: block; }
    .collage-main { width: 56%; height: 88%; left: 22%; top: 6%; border-radius: 999px 999px 1.5rem 1.5rem; z-index: 2; }
    .collage-ring {
        position: absolute; width: 56%; height: 88%; left: 28%; top: 10%;
        border: 1.5px solid var(--c-gold);
        border-radius: 999px 999px 1.5rem 1.5rem;
        z-index: 1;
    }
    .collage-side-a { width: 33%; height: 42%; left: 0; bottom: 2%; border-radius: 999px 999px 1rem 1rem; z-index: 3; }
    .collage-side-b { width: 33%; height: 42%; right: 0; top: 0; border-radius: 999px 999px 1rem 1rem; z-index: 3; }
    .collage-note {
        position: absolute;
        right: 2%;
        bottom: 8%;
        z-index: 4;
        background: #fff;
        border: 1px solid var(--c-line);
        border-radius: 1rem;
        padding: 0.7rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 14px 28px rgba(59, 42, 42, 0.16);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .collage-note i { color: var(--c-gold); font-style: normal; }

    @keyframes heroRise {
        from { opacity: 0; transform: translateY(26px) scale(0.97); }
        to   { opacity: 1; transform: none; }
    }
    .collage-frame, .collage-note { animation: heroRise 0.8s var(--ease) both; }
    .collage-main { animation-delay: 0.05s; }
    .collage-side-b { animation-delay: 0.25s; }
    .collage-side-a { animation-delay: 0.4s; }
    .collage-note { animation-delay: 0.65s; }

    /* ============ Filter ============ */
    .filter-wrap {
        position: sticky;
        top: 76px;
        z-index: 20;
        margin: 2.2rem 0 1.6rem;
    }
    .filter-bar {
        display: flex;
        gap: 0.5rem;
        overflow-x: auto;
        padding: 0.55rem;
        scrollbar-width: none;
        background: rgba(255, 253, 250, 0.88);
        backdrop-filter: blur(10px);
        border: 1px solid var(--c-line);
        border-radius: 999px;
        box-shadow: 0 10px 26px rgba(59, 42, 42, 0.09);
        width: fit-content;
        max-width: 100%;
        margin-inline: auto;
    }
    .filter-bar::-webkit-scrollbar { display: none; }
    .btn-cat {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1.05rem;
        border-radius: 999px;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--c-esp);
        text-decoration: none;
        background: transparent;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }
    .btn-cat small { font-size: 0.72rem; opacity: 0.6; font-weight: 700; }
    .btn-cat:hover { background: var(--c-blush); color: var(--c-esp); }
    .btn-cat.active { background: var(--c-esp); color: var(--c-cream); }
    .btn-cat.btn-transport { background: rgba(242, 201, 196, 0.55); border-color: var(--c-line); }

    .grid-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.2rem;
    }
    .grid-head h2 { font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 700; margin: 0; }
    .grid-head p { margin: 0; color: #7a6666; font-size: 0.9rem; }

    /* ============ Grid Kartu ============ */
    .svc-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }
    .svc-card {
        display: flex;
        flex-direction: column;
        background: rgba(255, 255, 255, 0.96);
        border: 1.5px solid var(--c-line);
        border-radius: 1.75rem;
        padding: 0.7rem;
        box-shadow: 0 10px 24px rgba(59, 42, 42, 0.07);
        transition: transform 0.3s var(--ease), box-shadow 0.3s ease, border-color 0.25s ease;
    }
    .svc-card:hover {
        transform: translateY(-6px);
        border-color: var(--c-gold);
        box-shadow: 0 20px 38px rgba(59, 42, 42, 0.15);
    }
    .svc-card[hidden] { display: none; }
    .svc-open {
        all: unset;
        box-sizing: border-box;
        display: block;
        cursor: pointer;
        flex: 1;
        border-radius: 1.2rem;
    }
    .svc-open:focus-visible { outline: 3px solid var(--c-rose-deep); outline-offset: 3px; }

    .svc-photo {
        position: relative;
        aspect-ratio: 4 / 5;
        overflow: hidden;
        border-radius: 999px 999px 1.1rem 1.1rem;
        background: linear-gradient(145deg, var(--c-blush), var(--c-rose));
    }
    .svc-photo img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 50% 18%;
        filter: saturate(0.94) contrast(1.02);
        transition: transform 0.6s var(--ease), opacity 0.45s ease;
    }
    .svc-photo img.alt { opacity: 0; }
    .svc-card:hover .svc-photo img.alt { opacity: 1; }
    .svc-card:hover .svc-photo img { transform: scale(1.05); }
    .svc-photo::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: linear-gradient(180deg, rgba(201, 128, 124, 0.08) 50%, rgba(27, 20, 21, 0.6) 100%);
    }
    .svc-fallback {
        position: absolute; inset: 0;
        display: flex; align-items: center; justify-content: center;
        padding: 1rem; text-align: center;
        color: #fff; font-size: 1.4rem; font-weight: 700;
    }
    .svc-cat {
        position: absolute;
        left: 50%;
        bottom: 14px;
        transform: translateX(-50%);
        z-index: 2;
        white-space: nowrap;
        background: rgba(27, 20, 21, 0.82);
        color: var(--c-cream);
        border: 1px solid rgba(212, 175, 118, 0.6);
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.28rem 0.8rem;
        border-radius: 999px;
    }
    .svc-title {
        font-size: 1.45rem;
        font-weight: 700;
        line-height: 1.15;
        margin: 0.85rem 0.35rem 0.35rem;
        color: var(--c-esp);
    }
    .svc-desc {
        margin: 0 0.35rem 0.8rem;
        font-size: 0.86rem;
        line-height: 1.55;
        color: #6a5858;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.7em;
    }
    .svc-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.7rem 0.35rem 0.2rem;
        border-top: 1px dashed var(--c-line);
    }
    .svc-from { display: block; font-size: 0.72rem; color: #8a7575; font-weight: 600; }
    .svc-price { font-size: 1.12rem; font-weight: 800; color: var(--c-rose-deep); }
    .svc-book {
        flex-shrink: 0;
        padding: 0.5rem 1.05rem;
        border-radius: 999px;
        background: var(--c-esp);
        color: var(--c-cream);
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid var(--c-gold);
        transition: background 0.2s ease, transform 0.2s var(--ease);
    }
    .svc-book:hover { background: var(--c-rose-deep); color: #fff; transform: translateY(-1px); }

    .empty-box {
        background: #fff;
        border: 1px solid var(--c-line);
        border-radius: 1.5rem;
        padding: 2.5rem 1.5rem;
        text-align: center;
    }

    /* ============ Cara booking ============ */
    .steps {
        margin-top: 4rem;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        position: relative;
    }
    .step { text-align: center; padding: 0 0.5rem; position: relative; }
    .step-dot {
        width: 54px; height: 54px;
        margin: 0 auto 0.9rem;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: var(--c-esp);
        color: var(--c-cream);
        border: 2px solid var(--c-gold);
        font-weight: 700;
        font-size: 1.25rem;
        position: relative;
        z-index: 1;
    }
    .step:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 27px;
        left: calc(50% + 34px);
        width: calc(100% - 68px + 1.5rem);
        border-top: 2px dashed var(--c-line);
    }
    .step h3 { font-size: 1.25rem; font-weight: 700; margin-bottom: 0.3rem; }
    .step p { font-size: 0.88rem; color: #6a5858; margin: 0 auto; max-width: 250px; line-height: 1.55; }

    /* ============ Transport ============ */
    .transport-panel {
        max-width: 1060px;
        margin: 4rem auto 0;
        padding: clamp(1.4rem, 4vw, 3rem);
        background: linear-gradient(180deg, #fff 0%, var(--c-cream) 100%);
        border: 1.5px solid var(--c-line);
        border-radius: 2rem;
        box-shadow: 0 18px 40px rgba(59, 42, 42, 0.09);
        scroll-margin-top: 90px;
    }
    .transport-head { text-align: center; margin-bottom: 1.6rem; }
    .transport-icon {
        width: 50px; height: 50px; margin: 0 auto 0.7rem;
        display: flex; align-items: center; justify-content: center;
        border-radius: 50%;
        background: var(--c-blush);
        border: 1px solid var(--c-gold);
        color: var(--c-esp);
    }
    .transport-table-wrap { border: 1px solid var(--c-line); border-radius: 1.2rem; overflow: hidden; }
    .transport-table { width: 100%; border-collapse: collapse; }
    .transport-table th {
        background: var(--c-esp);
        color: var(--c-cream);
        padding: 0.95rem 1.3rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .transport-table th.num, .transport-table td.num { text-align: right; white-space: nowrap; }
    .transport-table td { padding: 0.95rem 1.3rem; border-top: 1px solid rgba(184, 147, 90, 0.22); vertical-align: middle; }
    .transport-table tbody tr:nth-child(even) { background: rgba(249, 241, 232, 0.55); }
    .transport-table tbody tr:hover { background: rgba(242, 201, 196, 0.35); }
    .transport-table td.area { font-weight: 600; }
    .transport-table td.fee { font-weight: 800; color: var(--c-rose-deep); }
    .transport-table td.note { color: #6a5858; font-size: 0.88rem; line-height: 1.55; }

    /* ============ CTA penutup ============ */
    .closing {
        margin: 3.5rem auto 1rem;
        max-width: 1060px;
        padding: clamp(1.8rem, 4vw, 3rem);
        border-radius: 2rem;
        background: var(--c-esp);
        color: var(--c-cream);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.4rem;
        border: 1.5px solid var(--c-gold);
    }
    .closing h2 { font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 700; margin: 0 0 0.3rem; }
    .closing p { margin: 0; color: rgba(255, 248, 240, 0.78); max-width: 520px; }
    .closing .mua-btn-solid { background: var(--c-blush); color: var(--c-esp); border-color: var(--c-blush); box-shadow: none; }
    .closing .mua-btn-solid:hover { background: #fff; color: var(--c-esp); }

    /* ============ Dialog Detail ============ */
    .svc-dialog {
        padding: 0;
        border: 1.5px solid var(--c-gold);
        border-radius: 2rem;
        width: min(1040px, 94vw);
        max-height: 92vh;
        background: #fffdfa;
        color: var(--c-esp);
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(22, 17, 18, 0.45);
    }
    .svc-dialog::backdrop { background: rgba(27, 20, 21, 0.62); backdrop-filter: blur(3px); }
    .svc-dialog[open] { animation: dlgIn 0.35s var(--ease); }
    @keyframes dlgIn { from { opacity: 0; transform: translateY(18px) scale(0.98); } to { opacity: 1; transform: none; } }

    .dlg-shell {
        display: grid;
        grid-template-columns: 5fr 6fr;
        grid-template-rows: minmax(0, 1fr);
        max-height: 92vh;
        position: relative;
    }
    .dlg-close {
        position: absolute; top: 14px; right: 14px; z-index: 10;
        width: 40px; height: 40px; border-radius: 50%;
        background: rgba(27, 20, 21, 0.85);
        color: var(--c-cream);
        border: 1.5px solid var(--c-gold);
        font-size: 1.4rem; line-height: 1;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    .dlg-close:hover { background: var(--c-rose-deep); }

    .dlg-gallery {
        background: radial-gradient(circle at 20% 15%, rgba(201, 128, 124, 0.22) 0%, transparent 50%), #1b1415;
        padding: 1.4rem;
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
        min-height: 0;
    }
    .dlg-main {
        position: relative;
        flex: 1;
        min-height: 340px;
        border-radius: 999px 999px 1.2rem 1.2rem;
        overflow: hidden;
        background: linear-gradient(145deg, var(--c-blush), var(--c-rose));
        border: 1px solid rgba(212, 175, 118, 0.5);
    }
    #dlgPhotoSlot { width: 100%; height: 100%; }
    .dlg-main img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 18%; display: block; transition: opacity 0.25s ease; }
    .dlg-main img.is-fading { opacity: 0; }
    .dlg-main .svc-fallback { font-size: 1.8rem; }
    .gallery-nav {
        position: absolute; top: 50%; transform: translateY(-50%); z-index: 3;
        width: 38px; height: 38px; border-radius: 50%;
        background: rgba(27, 20, 21, 0.85); color: var(--c-cream);
        border: 1.5px solid var(--c-gold);
        font-size: 1.3rem; line-height: 1; cursor: pointer;
        transition: background 0.2s ease;
    }
    .gallery-nav:hover { background: var(--c-rose-deep); }
    .gallery-nav.prev { left: 10px; }
    .gallery-nav.next { right: 10px; }
    .dlg-thumbs { display: flex; gap: 0.5rem; overflow-x: auto; scrollbar-width: none; padding: 2px; }
    .dlg-thumbs::-webkit-scrollbar { display: none; }
    .dlg-thumb {
        flex: 0 0 56px; height: 56px; padding: 0; border-radius: 0.8rem; overflow: hidden;
        border: 2px solid rgba(184, 147, 90, 0.35); opacity: 0.65; cursor: pointer; background: #2a1f21;
        transition: all 0.2s ease;
    }
    .dlg-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .dlg-thumb:hover, .dlg-thumb.active { opacity: 1; border-color: var(--c-blush); }

    .dlg-info {
        padding: clamp(1.4rem, 3.5vw, 2.4rem);
        min-height: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
        display: flex;
        flex-direction: column;
        gap: 1.1rem;
    }
    .dlg-badge {
        align-self: flex-start;
        background: var(--c-blush);
        border: 1px solid var(--c-line);
        padding: 0.3rem 0.9rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .dlg-name { font-size: clamp(2rem, 4vw, 2.8rem); line-height: 1.08; font-weight: 700; margin: 0; }
    .dlg-price-box {
        display: flex; flex-wrap: wrap; align-items: baseline; gap: 0.4rem 0.9rem;
        background: rgba(242, 201, 196, 0.28);
        border: 1px solid var(--c-line);
        border-radius: 1.2rem;
        padding: 0.8rem 1.2rem;
    }
    .dlg-price-box .lead { font-style: italic; font-size: 1.1rem; }
    .dlg-price { font-size: 2.2rem; font-weight: 700; line-height: 1; color: var(--c-rose-deep); }
    .dlg-transport {
        font-size: 0.82rem; font-weight: 700; color: var(--c-rose-deep);
        background: #fff; border: 1px solid rgba(201, 128, 124, 0.5);
        padding: 0.2rem 0.7rem; border-radius: 999px; text-decoration: none;
    }
    .dlg-transport:hover { background: var(--c-rose-deep); color: #fff; }
    .dlg-desc-box {
        background: linear-gradient(180deg, #fff 0%, rgba(249, 241, 232, 0.55) 100%);
        border: 1px solid rgba(184, 147, 90, 0.34);
        border-radius: 1.2rem;
        padding: 1.1rem 1.3rem;
    }
    .dlg-desc-box h3 {
        font-size: 1.05rem; font-weight: 700; margin: 0 0 0.6rem; padding-bottom: 0.6rem;
        border-bottom: 1px dashed var(--c-line);
    }
    .dlg-desc { margin: 0; line-height: 1.8; font-size: 0.95rem; color: #4f4141; white-space: pre-line; }
    .dlg-desc.is-empty { color: #8a7575; font-style: italic; }
    .chips { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem; }
    .chip {
        background: #fff; border: 1px solid var(--c-line); border-radius: 999px;
        padding: 0.35rem 0.85rem; font-size: 0.8rem; font-weight: 600;
    }
    .chip i { color: var(--c-gold); font-style: normal; margin-right: 0.3rem; }
    .dlg-cta { margin-top: auto; padding-top: 0.4rem; padding-bottom: 0.5rem; }
    .dlg-cta .mua-btn { width: 100%; padding: 0.95rem 1.5rem; font-size: 1rem; }
    .dlg-note { margin: 0.8rem 0 0; font-size: 0.82rem; color: #7a6666; }

    /* ============ Responsif ============ */
    @media (max-width: 991.98px) {
        .hero { padding-top: 1.5rem; }
        .collage { height: 380px; margin-top: 1rem; }
        .filter-wrap { top: 68px; }
        .steps { grid-template-columns: 1fr; gap: 1.8rem; }
        .step:not(:last-child)::after { display: none; }
        .dlg-shell { grid-template-columns: 1fr; grid-template-rows: auto; overflow-y: auto; }
        .dlg-gallery { padding: 1rem; }
        .dlg-main { min-height: 0; aspect-ratio: 4 / 4.4; flex: none; }
        .dlg-info { overflow: visible; }
        .svc-dialog { border-radius: 1.5rem; width: 96vw; }
    }
    @media (max-width: 575.98px) {
        .svc-grid { grid-template-columns: 1fr 1fr; gap: 0.8rem; }
        .svc-card { padding: 0.5rem; border-radius: 1.3rem; }
        .svc-title { font-size: 1.1rem; margin-inline: 0.2rem; }
        .svc-desc { display: none; }
        .svc-foot { flex-direction: column; align-items: stretch; gap: 0.5rem; }
        .svc-book { text-align: center; }
        .svc-price { font-size: 1rem; }
        .grid-head { flex-direction: column; align-items: flex-start; gap: 0.2rem; }
        .transport-table th, .transport-table td { padding: 0.75rem 0.8rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .collage-frame, .collage-note, .svc-dialog[open] { animation: none; }
        .svc-card, .svc-photo img, .mua-btn { transition: none; }
    }
</style>
@endpush

@section('content')
@php
    $servicesData = $services->values()->map(fn ($s) => [
        'name'            => $s->name,
        'category'        => $s->category,
        'description'     => filled($s->description) ? $s->description : 'Belum ada deskripsi',
        'has_description' => filled($s->description),
        'price'           => $s->price_formatted,
        'photos'          => $s->gallery_urls,
        'booking_url'     => Route::has('bookings.create') ? route('bookings.create', ['service' => $s->id]) : '#',
    ]);

    $hasBooking = Route::has('bookings.create');
    $heroPhotos = $servicesData->map(fn ($s) => $s['photos'][0] ?? null)->filter()->values()->take(3);
@endphp

<div class="mua-catalog">

{{-- ================= HERO ================= --}}
<section class="container hero">
    <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6">
            <span class="hero-kicker">MUA Hawza &mdash; Layanan &amp; Harga</span>
            <h1 class="font-display hero-title">Riasan yang bikin harimu terasa istimewa</h1>
            <p class="hero-lead">
                Dari lamaran sampai wisuda, pilih paket yang pas, lihat hasil riasan aslinya,
                lalu amankan jadwalmu dalam beberapa ketukan.
            </p>

            <div class="hero-actions">
                <a href="#paket" class="mua-btn mua-btn-solid">Lihat Semua Paket</a>
                <a href="#biaya-transport" class="mua-btn mua-btn-ghost">Cek Biaya Transport</a>
            </div>

            <div class="hero-stats">
                <div class="hero-stat font-display">
                    <strong>{{ $services->count() }}</strong>
                    <span class="font-sans">Paket layanan</span>
                </div>
                <div class="hero-stat font-display">
                    <strong>{{ count($categories) }}</strong>
                    <span class="font-sans">Kategori acara</span>
                </div>
            </div>
        </div>

        @if ($heroPhotos->isNotEmpty())
            <div class="col-lg-6">
                <div class="collage" aria-hidden="true">
                    <div class="collage-ring"></div>
                    <div class="collage-frame collage-main"><img src="{{ $heroPhotos[0] }}" alt=""></div>
                    @if (isset($heroPhotos[1]))
                        <div class="collage-frame collage-side-b"><img src="{{ $heroPhotos[1] }}" alt=""></div>
                    @endif
                    @if (isset($heroPhotos[2]))
                        <div class="collage-frame collage-side-a"><img src="{{ $heroPhotos[2] }}" alt=""></div>
                    @endif
                    <div class="collage-note"><i>&#10022;</i> Konsultasi look gratis</div>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ================= FILTER + GRID ================= --}}
<section class="container pb-5" id="paket" style="scroll-margin-top: 90px;">
    <div class="filter-wrap">
        <nav class="filter-bar" id="categoryFilterBar" aria-label="Filter kategori layanan">
            <a href="{{ route('services.index') }}" data-category=""
               class="btn-cat {{ $activeCategory ? '' : 'active' }}">
                Semua Paket
                @unless ($activeCategory)<small>{{ $services->count() }}</small>@endunless
            </a>
            @foreach ($categories as $c)
                <a href="{{ route('services.index', ['kategori' => $c]) }}" data-category="{{ $c }}"
                   class="btn-cat {{ $activeCategory === $c ? 'active' : '' }}">
                    {{ $c }}
                    @unless ($activeCategory)<small>{{ $servicesData->where('category', $c)->count() }}</small>@endunless
                </a>
            @endforeach
            <a href="#biaya-transport" class="btn-cat btn-transport">Biaya Transport &darr;</a>
        </nav>
    </div>

    @if ($services->isEmpty())
        <div class="empty-box">
            <p class="fw-bold mb-2">Belum ada layanan di kategori ini.</p>
            <a href="{{ route('services.index') }}" class="mua-btn mua-btn-solid">Lihat Semua Paket</a>
        </div>
    @else
        <div class="grid-head">
            <h2 class="font-display">Pilih paket riasanmu</h2>
            <p id="resultCount">{{ $services->count() }} paket tersedia &middot; ketuk kartu untuk melihat detail</p>
        </div>

        <div class="svc-grid" id="svcGrid">
            @foreach ($servicesData as $i => $item)
                <article class="svc-card" data-category="{{ $item['category'] }}">
                    <button type="button" class="svc-open" data-open="{{ $i }}" aria-label="Lihat detail {{ $item['name'] }}">
                        <div class="svc-photo">
                            @if (!empty($item['photos'][0]))
                                <img src="{{ $item['photos'][0] }}" alt="{{ $item['name'] }}" loading="lazy">
                                @if (!empty($item['photos'][1]))
                                    <img class="alt" src="{{ $item['photos'][1] }}" alt="" loading="lazy">
                                @endif
                            @else
                                <div class="svc-fallback font-display">{{ $item['name'] }}</div>
                            @endif
                            <span class="svc-cat">{{ $item['category'] }}</span>
                        </div>
                        <h3 class="font-display svc-title">{{ $item['name'] }}</h3>
                        <p class="svc-desc">{{ $item['has_description'] ? \Illuminate\Support\Str::limit($item['description'], 90) : '' }}</p>
                    </button>

                    <div class="svc-foot">
                        <div>
                            <span class="svc-from">Mulai dari</span>
                            <span class="svc-price">{{ $item['price'] }}</span>
                        </div>
                        @if ($hasBooking)
                            <a href="{{ $item['booking_url'] }}" class="svc-book">Booking</a>
                        @else
                            <button type="button" class="svc-book" data-open="{{ $i }}">Detail</button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="empty-box d-none" id="filterEmpty">
            <p class="fw-bold mb-0 text-muted">Belum ada layanan di kategori ini.</p>
        </div>
    @endif

    {{-- ================= CARA BOOKING ================= --}}
    <div class="steps" aria-label="Cara booking">
        <div class="step">
            <div class="step-dot font-display">1</div>
            <h3 class="font-display">Pilih paket</h3>
            <p>Lihat hasil riasan dan rincian harga, lalu pilih yang cocok dengan acaramu.</p>
        </div>
        <div class="step">
            <div class="step-dot font-display">2</div>
            <h3 class="font-display">Amankan jadwal</h3>
            <p>Pilih tanggal dan isi data booking. Disarankan minimal H-7 sebelum acara.</p>
        </div>
        <div class="step">
            <div class="step-dot font-display">3</div>
            <h3 class="font-display">Konsultasi look</h3>
            <p>Diskusikan riasan impianmu bersama MUA sebelum hari-H.</p>
        </div>
    </div>

    {{-- ================= BIAYA TRANSPORT ================= --}}
    <div id="biaya-transport" class="transport-panel">
        <div class="transport-head">
            <div class="transport-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <h2 class="font-display fw-bold mb-1">Biaya Transport</h2>
            <p class="text-muted small mb-0">Tambahan biaya menyesuaikan jarak dari studio MUA HAWZA ke lokasi acara.</p>
        </div>

        <div class="transport-table-wrap">
            <div class="table-responsive">
                <table class="transport-table">
                    <thead>
                        <tr>
                            <th style="width: 34%;">Area / Jarak</th>
                            <th class="num" style="width: 18%;">Biaya</th>
                            <th style="width: 48%;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transportFees as $f)
                            <tr>
                                <td class="area">{{ $f->area }}</td>
                                <td class="num fee">{{ $f->fee_formatted }}</td>
                                <td class="note">{{ $f->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data biaya transport.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ================= CTA PENUTUP ================= --}}
    @if ($hasBooking)
        <div class="closing">
            <div>
                <h2 class="font-display">Sudah menemukan paket yang cocok?</h2>
                <p>Slot setiap harinya terbatas. Amankan jadwalmu sekarang sebelum penuh.</p>
            </div>
            <a href="{{ route('bookings.create') }}" class="mua-btn mua-btn-solid">Booking Sekarang</a>
        </div>
    @endif
</section>

{{-- ================= DIALOG DETAIL ================= --}}
<dialog class="svc-dialog" id="svcDialog" aria-labelledby="dlgName">
    <div class="dlg-shell">
        <button type="button" class="dlg-close" id="dlgClose" aria-label="Tutup detail">&times;</button>

        <div class="dlg-gallery">
            <div class="dlg-main">
                <button type="button" class="gallery-nav prev" id="dlgPrev" aria-label="Foto sebelumnya">&lsaquo;</button>
                <div id="dlgPhotoSlot"></div>
                <button type="button" class="gallery-nav next" id="dlgNext" aria-label="Foto berikutnya">&rsaquo;</button>
            </div>
            <div class="dlg-thumbs" id="dlgThumbs"></div>
        </div>

        <div class="dlg-info">
            <span class="dlg-badge" id="dlgCategory"></span>
            <h2 class="font-display dlg-name" id="dlgName"></h2>

            <div class="dlg-price-box">
                <span class="font-display lead">Harga mulai dari</span>
                <span class="font-display dlg-price" id="dlgPrice"></span>
                <a href="#biaya-transport" class="dlg-transport" id="dlgTransport">+ Biaya transport</a>
            </div>

            <div class="dlg-desc-box">
                <h3 class="font-display">Rincian &amp; keunggulan layanan</h3>
                <p class="dlg-desc" id="dlgDesc"></p>
                <div class="chips">
                    <span class="chip"><i>&#10022;</i>Konsultasi look gratis</span>
                    <span class="chip"><i>&#10022;</i>Makeup tahan lama</span>
                    <span class="chip"><i>&#10022;</i>Studio / home service</span>
                </div>
            </div>

            <div class="dlg-cta">
                @if ($hasBooking)
                    <a href="#" class="mua-btn mua-btn-solid" id="dlgBooking">Booking paket ini</a>
                @endif
                <p class="dlg-note">Slot terbatas setiap harinya. Disarankan mengamankan jadwal minimal H-7 sebelum acara.</p>
            </div>
        </div>
    </div>
</dialog>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const services = @json($servicesData);
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const dialog = document.getElementById('svcDialog');

    function smoothScrollTo(target, duration = 950) {
        if (!target) return;
        const scrollMargin = parseFloat(getComputedStyle(target).scrollMarginTop) || 0;
        const targetY = target.getBoundingClientRect().top + window.scrollY - scrollMargin;

        if (prefersReducedMotion) {
            window.scrollTo(0, targetY);
            return;
        }

        const startY = window.scrollY;
        const diff = targetY - startY;
        if (Math.abs(diff) < 2) return;

        let startTime = null;
        const easeInOutCubic = (t) => t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

        function step(currentTime) {
            if (!startTime) startTime = currentTime;
            const progress = Math.min((currentTime - startTime) / duration, 1);
            window.scrollTo(0, startY + diff * easeInOutCubic(progress));
            if (progress < 1) requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    }

    document.querySelectorAll('a[href="#paket"], a[href="#biaya-transport"]').forEach(link => {
        link.addEventListener('click', function (e) {
            const targetEl = document.querySelector(this.getAttribute('href'));
            if (!targetEl) return;

            e.preventDefault();
            if (dialog?.open) {
                dialog.close();
                requestAnimationFrame(() => smoothScrollTo(targetEl, 1000));
            } else {
                smoothScrollTo(targetEl, 950);
            }
        });
    });

    if (!services.length) return;

    const serverFiltered = @json(!empty($activeCategory));
    const grid        = document.getElementById('svcGrid');
    const cards       = Array.from(grid.querySelectorAll('.svc-card'));
    const catButtons  = document.querySelectorAll('#categoryFilterBar .btn-cat[data-category]');
    const resultCount = document.getElementById('resultCount');
    const filterEmpty = document.getElementById('filterEmpty');

    const slot    = document.getElementById('dlgPhotoSlot');
    const thumbs  = document.getElementById('dlgThumbs');
    const btnPrev = document.getElementById('dlgPrev');
    const btnNext = document.getElementById('dlgNext');
    const bookBtn = document.getElementById('dlgBooking');

    let photos = [];
    let idx = 0;

    const esc = (s) => String(s ?? '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    catButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (serverFiltered) return;
            e.preventDefault();

            catButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            window.history.replaceState({}, '', this.href);

            const cat = this.dataset.category || '';
            let shown = 0;
            cards.forEach(card => {
                const match = !cat || card.dataset.category === cat;
                card.hidden = !match;
                if (match) shown++;
            });

            resultCount.textContent = shown + ' paket tersedia \u00b7 ketuk kartu untuk melihat detail';
            filterEmpty.classList.toggle('d-none', shown > 0);
        });
    });

    function showPhoto(i) {
        if (!photos.length) return;
        idx = (i + photos.length) % photos.length;

        const img = slot.querySelector('img');
        if (img) {
            img.classList.add('is-fading');
            setTimeout(() => { img.src = photos[idx]; img.classList.remove('is-fading'); }, 160);
        }
        thumbs.querySelectorAll('.dlg-thumb').forEach((t, n) => t.classList.toggle('active', n === idx));
    }

    function openDialog(i) {
        const item = services[i];
        if (!item) return;

        photos = item.photos || [];
        idx = 0;

        document.getElementById('dlgCategory').textContent = item.category;
        document.getElementById('dlgName').textContent = item.name;
        document.getElementById('dlgPrice').textContent = item.price;

        const desc = document.getElementById('dlgDesc');
        desc.textContent = item.description;
        desc.classList.toggle('is-empty', !item.has_description);

        if (bookBtn) bookBtn.href = item.booking_url;

        slot.innerHTML = photos.length
            ? `<img src="${esc(photos[0])}" alt="${esc(item.name)}">`
            : `<div class="svc-fallback font-display">${esc(item.name)}</div>`;

        const multi = photos.length > 1;
        btnPrev.style.display = multi ? '' : 'none';
        btnNext.style.display = multi ? '' : 'none';

        thumbs.style.display = multi ? '' : 'none';
        thumbs.innerHTML = photos.map((url, n) => `
            <button type="button" class="dlg-thumb ${n === 0 ? 'active' : ''}" data-thumb="${n}" aria-label="Lihat foto ${n + 1}">
                <img src="${esc(url)}" alt="">
            </button>`).join('');

        dialog.showModal();
        dialog.querySelector('.dlg-info').scrollTop = 0;
    }

    grid.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-open]');
        if (trigger) openDialog(Number(trigger.dataset.open));
    });

    btnPrev.addEventListener('click', () => showPhoto(idx - 1));
    btnNext.addEventListener('click', () => showPhoto(idx + 1));
    thumbs.addEventListener('click', (e) => {
        const t = e.target.closest('.dlg-thumb');
        if (t) showPhoto(Number(t.dataset.thumb));
    });

    document.getElementById('dlgClose').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
    dialog.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft')  showPhoto(idx - 1);
        if (e.key === 'ArrowRight') showPhoto(idx + 1);
    });
});
</script>
@endpush