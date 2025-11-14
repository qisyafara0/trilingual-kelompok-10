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
    .login-btn {
        background-color: var(--accent-color);
        color: var(--primary-color);

        border: none;
        padding: 0.4rem 0.9rem;
        border-radius: 8px;
        transition: all 0.3s ease;
        backdrop-filter: blur(0px);
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .login-btn:hover {
        backdrop-filter: blur(6px);
        transform: translateY(-2px);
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

/* 🌊 Style 1 – Flat Modern */
.btn-style1 {
  background-color: #2563eb;
  color: #fff;
  border: none;
  padding: 10px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.25s ease;
}
.btn-style1:hover {
  background-color: #1e40af;
  transform: translateY(-2px);
}


/* 🌈 Style 2 – Gradient Shine */
.btn-style2 {
  background: linear-gradient(90deg, #3b82f6, #1d4ed8);
  color: #fff;
  border: none;
  padding: 10px 26px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
  font-weight: 600;
  transition: all 0.3s ease;
}
.btn-style2:hover {
  background: linear-gradient(90deg, #1d4ed8, #3b82f6);
  transform: translateY(-3px);
  box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
}


/* 🤍 Style 3 – Outline Clean */
.btn-style3 {
  background: transparent;
  color: #2563eb;
  border: 2px solid #2563eb;
  padding: 10px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.3s ease;
}
.btn-style3:hover {
  background: #2563eb;
  color: #fff;
  transform: translateY(-2px);
}


/* 💎 Style 4 – Glassmorphism */
.btn-style4 {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.3);
  color: #fff;
  padding: 10px 26px;
  border-radius: 12px;
  backdrop-filter: blur(8px);
  font-weight: 600;
  transition: all 0.3s ease;
}
.btn-style4:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: translateY(-2px);
  color: #fff;
  
}


/* 🌟 Style 5 – Soft Pastel (Edu Vibes) */
.btn-style5 {
  background: linear-gradient(135deg, #fef3c7, #fde68a);
  color: #b45309;
  border: none;
  padding: 10px 26px;
  border-radius: 12px;
  font-weight: 600;
  box-shadow: 0 3px 8px rgba(251, 191, 36, 0.3);
  transition: all 0.3s ease;
}
.btn-style5:hover {
  background: linear-gradient(135deg, #fde68a, #fef3c7);
  transform: translateY(-3px);
  box-shadow: 0 5px 14px rgba(251, 191, 36, 0.4);
}
/* ✨ Style umum untuk card */
.materi-card {
  transition: all 0.25s ease;
  border-top: 5px solid transparent;
  color: var(--text-color);
  background: #fff;
}

/* Hover umum */
.materi-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 15px rgba(0, 76, 153, 0.15);
}

/* 🟥 Warna Berdasarkan Bahasa */

/* Bahasa Indonesia → Biru */
.materi-card.bahasa-indonesia {
  border-top-color: #2563eb;
  background: linear-gradient(135deg, #e3f2fd, #bbdefb);
}

/* Bahasa Jawa → Kuning */
.materi-card.bahasa-jawa {
  border-top-color: #facc15;
  background: linear-gradient(135deg, #fff9db, #fff3b0);
}

/* Bahasa Inggris → Hijau */
.materi-card.bahasa-inggris {
  border-top-color: #16a34a;
  background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
}

/* Default (jika kategori tidak dikenali) */
.materi-card.default {
  border-top-color: #9e9e9e;
  background: linear-gradient(135deg, #f5f5f5, #eeeeee);
}

/* Hover efek warna lembut */
.materi-card:hover.bahasa-indonesia {
  box-shadow: 0 6px 15px rgba(37, 99, 235, 0.25);
}
.materi-card:hover.bahasa-jawa {
  box-shadow: 0 6px 15px rgba(250, 204, 21, 0.25);
}
.materi-card:hover.bahasa-inggris {
  box-shadow: 0 6px 15px rgba(22, 163, 74, 0.25);
}

</style>

