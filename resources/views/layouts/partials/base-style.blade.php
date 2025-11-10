<style>
    /* ====== DASAR ====== */
    html, body {
        overflow-x: hidden;
    }

    body {
        background-color: var(--background-color);
        color: var(--text-color);
        padding-right: 0 !important;
    }

    img, video, iframe {
        max-width: 100%;
        height: auto;
        display: block;
    }

    /* Container Bootstrap */
    .container {
        overflow-x: hidden;
    }

    .container-fluid {
        max-width: 100%;
        overflow-x: hidden;
    }

    /* ====== NAVBAR ====== */
    .navbar {
        background-color: var(--primary-color) !important;
        padding-top: 0.8rem !important;
        padding-bottom: 0.8rem !important;
    }

    .navbar-brand img {
        height: 55px !important;
        transition: all 0.3s ease;
    }

    @media (max-width: 768px) {
        .navbar-brand img {
            height: 45px !important;
        }
    }

    @media (min-width: 992px) {
        .navbar-nav {
            margin-left: auto;
            margin-right: auto;
        }
    }

    .nav-link {
        color: #f8f9fa !important;
        transition: color 0.3s;
        font-weight: 500;
    }

    .nav-link:hover, .nav-link.active {
        color: var(--accent-color) !important;
    }

    /* Tombol */
    .btn-outline-light {
        border-color: var(--accent-color);
        color: var(--accent-color);
    }

    .btn-outline-light:hover {
        background-color: var(--accent-color);
        color: var(--primary-color);
    }

    /* ====== MAIN ====== */
    main {
        padding-top: 6rem;
        padding-bottom: 3rem;
    }

    /* ====== FOOTER ====== */
    footer {
        font-weight: 500;
    }

    .footer-main {
        background-color: var(--secondary-color);
        color: var(--primary-color);
        border-top: 3px solid var(--primary-color);
    }

    .footer-main a {
        color: var(--primary-color);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-main a:hover {
        color: var(--accent-color);
        text-decoration: underline;
    }

    .footer-bottom {
        background-color: var(--primary-color);
        color: #f1f1f1;
        padding: 0.8rem 0;
        font-size: 0.9rem;
    }

    @media (max-width: 576px) {
        .footer-main h5, .footer-main h6 {
            text-align: center;
        }
        .footer-main .d-flex {
            justify-content: center !important;
        }
    }
</style>

{{-- ✨ Efek animasi sederhana --}}
<style>
.fade-in {
    animation: fadeInUp 0.6s ease forwards;
}

@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

