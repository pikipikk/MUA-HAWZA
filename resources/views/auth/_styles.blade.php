{{-- Style bersama halaman Masuk & Daftar (Bootstrap 5.3.3 + palet --mua-*). Di-include dari halaman auth melalui stack styles. --}}
<style>
    .auth-section { padding: 2rem 0 3rem; }
    .auth-card {
        overflow: hidden;
        border: 1px solid var(--mua-blush);
        border-radius: 1.5rem;
        background: #fff;
        box-shadow: 0 20px 50px -24px rgba(59, 42, 42, .22);
    }

    /* Panel editorial */
    .auth-panel {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 2rem;
        height: 100%;
        overflow: hidden;
        padding: 2rem 1.5rem;
        background: var(--mua-espresso);
        color: var(--mua-cream);
    }
    .auth-panel::before,
    .auth-panel::after {
        content: "";
        position: absolute;
        width: 13rem;
        height: 13rem;
        border-radius: 50%;
        pointer-events: none;
    }
    .auth-panel::before { top: -4rem; right: -4rem; background: radial-gradient(circle, rgba(201, 128, 124, .38), transparent 70%); }
    .auth-panel::after { bottom: -5rem; left: -3rem; background: radial-gradient(circle, rgba(184, 147, 90, .3), transparent 70%); }
    .auth-panel > * { position: relative; z-index: 1; }
    .auth-badge {
        display: inline-block;
        padding: .3rem .85rem;
        border: 1px solid rgba(184, 147, 90, .5);
        border-radius: 50rem;
        background: rgba(253, 244, 242, .1);
        color: var(--mua-blush);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .2em;
        text-transform: uppercase;
    }
    .auth-panel-title {
        margin: 1.25rem 0 0;
        color: var(--mua-cream);
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: clamp(1.75rem, 4vw, 2.4rem);
        font-weight: 700;
        line-height: 1.15;
    }
    .auth-panel-text { margin: 1rem 0 0; color: rgba(253, 244, 242, .75); font-size: .875rem; line-height: 1.7; }
    .auth-panel-foot { padding-top: 1.25rem; border-top: 1px solid rgba(253, 244, 242, .15); font-size: .75rem; color: rgba(253, 244, 242, .78); }
    .auth-panel-foot .label { color: var(--mua-gold); font-weight: 700; letter-spacing: .18em; text-transform: uppercase; }
    .auth-panel-foot strong { color: var(--mua-blush); font-weight: 600; }
    .auth-dot { flex-shrink: 0; width: .5rem; height: .5rem; border-radius: 50%; }

    /* Form */
    .auth-form-wrap { padding: 2rem 1.5rem; }
    .auth-eyebrow { margin: 0; color: var(--mua-gold); font-size: .75rem; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; }
    .auth-title { margin: .25rem 0 0; font-family: 'Cormorant Garamond', Georgia, serif; font-size: clamp(1.75rem, 4vw, 2rem); font-weight: 700; color: var(--mua-espresso); }
    .auth-subtitle { margin: .5rem 0 0; font-size: .875rem; color: rgba(59, 42, 42, .7); }
    .auth-link { color: var(--mua-rose); font-weight: 600; text-underline-offset: 4px; }
    .auth-link:hover { color: var(--mua-espresso); }

    .auth-label {
        margin-bottom: .4rem;
        color: var(--mua-espresso);
        font-size: .75rem;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
    }
    .auth-input.form-control {
        padding: .75rem 1rem;
        border: 1px solid var(--mua-blush);
        border-radius: .75rem;
        background-color: rgba(253, 244, 242, .5);
        color: var(--mua-espresso);
        font-size: .9rem;
    }
    .auth-input.form-control::placeholder { color: rgba(59, 42, 42, .4); }
    .auth-input.form-control:focus {
        border-color: var(--mua-rose);
        background-color: #fff;
        box-shadow: 0 0 0 .2rem rgba(242, 201, 196, .65);
    }
    .auth-input.form-control.is-invalid { border-color: var(--mua-rose); background-image: none; padding-right: 1rem; }
    .auth-input.form-control.is-invalid:focus { box-shadow: 0 0 0 .2rem rgba(201, 128, 124, .25); }
    .auth-password .auth-input.form-control { padding-right: 6rem; }
    .auth-toggle {
        position: absolute;
        top: 50%;
        right: .5rem;
        transform: translateY(-50%);
        padding: .35rem .6rem;
        border: 0;
        border-radius: .5rem;
        background: transparent;
        color: var(--mua-gold);
        font-size: .75rem;
        font-weight: 700;
    }
    .auth-toggle:hover { color: var(--mua-espresso); background: rgba(242, 201, 196, .35); }
    .auth-toggle:focus-visible { outline: 2px solid var(--mua-gold); outline-offset: 1px; }

    .auth-check .form-check-input { border-color: var(--mua-blush); }
    .auth-check .form-check-input:checked { background-color: var(--mua-rose); border-color: var(--mua-rose); }
    .auth-check .form-check-input:focus { border-color: var(--mua-rose); box-shadow: 0 0 0 .2rem rgba(242, 201, 196, .65); }

    .auth-alert {
        padding: .85rem 1rem;
        border: 1px solid var(--mua-rose);
        border-radius: 1rem;
        background: var(--mua-cream);
        color: var(--mua-espresso);
        font-size: .875rem;
    }
    .auth-alert .title { margin: 0; color: var(--mua-rose); font-weight: 600; }
    .auth-alert ul { margin: .35rem 0 0; padding-left: 1.1rem; font-size: .8rem; color: rgba(59, 42, 42, .85); }

    @media (min-width: 576px) {
        .auth-section { padding: 3rem 0 4rem; }
        .auth-panel { padding: 2.5rem; }
        .auth-form-wrap { padding: 2.5rem; }
    }
    @media (min-width: 992px) {
        .auth-form-wrap { padding: 3rem; }
    }
</style>
