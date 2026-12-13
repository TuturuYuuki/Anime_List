(function () {
    const WEBAUTHN_RP_ID = window.location.hostname === 'localhost' ? 'localhost' : 'yuuki-anime.rf.gd';
    const AUTH_HERO_ARTWORK = 'assets/auth-hero.jpg';
    const AUTH_HERO_ART_KEY = 'awv_auth_hero_img';

    function getAuthHeroArtwork() {
        try {
            return localStorage.getItem(AUTH_HERO_ART_KEY) || AUTH_HERO_ARTWORK;
        } catch (e) {
            return AUTH_HERO_ARTWORK;
        }
    }

    const state = {
        user: null,
        hasBiometric: false,
        authGateEl: null,
        toastEl: null,
        toastHideTimer: null,
        profileModalEl: null,
        profilePasswordRevealTimer: null,
        profilePasswordCountdownTimer: null,
        profilePasswordUnlockedUntil: 0,
        profilePasswordVerifying: false,
        profilePasswordsVisible: false,
        cropper: null,
        pendingProfileDataUrl: '',
        appMainEl: null,
        appInitLoaderEl: null
    };

    const nativeFetch = window.fetch.bind(window);
    window.fetch = async function (input, init = {}) {
        // Ambil URL asli
        let url = typeof input === 'string' ? input : (input.url || '');

        // Pakai 'include' untuk session & kirim url yang sudah diperbaiki
        const withCreds = { credentials: 'include', ...init };
        const response = await nativeFetch(url, withCreds);

        try {
            const isApi = url.includes('api.php');
            const isAuthAction = /action=(login|signup|forgot_password|reset_password|session_status|webauthn_begin_login|webauthn_finish_login)/.test(url);

            if (isApi && response.status === 401 && !isAuthAction) {
                const msg = 'Sesi berakhir. Silakan login ulang.';
                if (typeof showAuthGate === 'function') showAuthGate(true, msg);
                if (typeof showGlobalToast === 'function') showGlobalToast(msg);
            }
        } catch (e) { }

        return response;
    };

    function escHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function countWords(value) {
        return String(value || '')
            .trim()
            .split(/\s+/)
            .filter(Boolean)
            .length;
    }

    function avatarFallback(seed) {
        return 'https://api.dicebear.com/7.x/adventurer/svg?seed=' + encodeURIComponent(seed || 'vault-user');
    }

    function addStyles() {
        const style = document.createElement('style');
        style.textContent = `
            body.auth-locked main, body.auth-locked nav, body.auth-locked #waifu-bg {
                filter: blur(8px) saturate(0.8);
                pointer-events: none;
                user-select: none;
            }

            #auth-gate {
                position: fixed;
                inset: 0;
                z-index: 800;
                display: none;
                align-items: center;
                justify-content: center;
                padding: 20px;
                background:
                    radial-gradient(circle at 15% 20%, rgba(236, 72, 153, 0.35), transparent 40%),
                    radial-gradient(circle at 85% 75%, rgba(59, 130, 246, 0.3), transparent 40%),
                    rgba(10, 7, 22, 0.8);
                backdrop-filter: blur(6px);
                -webkit-backdrop-filter: blur(6px);
            }

            #auth-gate.open {
                display: flex;
            }

            .auth-glass {
                width: min(1080px, 100%);
                border-radius: 22px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                background: linear-gradient(180deg, rgba(8,10,20,0.65), rgba(12,8,30,0.55));
                box-shadow: 0 34px 80px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255,255,255,0.02);
                overflow: hidden;
                display: grid;
                grid-template-columns: 1.1fr 0.9fr;
                align-items: stretch;
            }

            .auth-hero {
                padding: 36px 34px 34px 36px;
                background: linear-gradient(160deg, rgba(18,12,35,0.45), rgba(11,17,42,0.28));
                border-right: 1px solid rgba(255, 255, 255, 0.06);
                display: flex;
                flex-direction: column;
                gap: 12px;
                justify-content: flex-end;
            }

            .auth-forms {
                padding: 36px 36px 44px 36px;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .auth-title {
                font-family: 'Nunito', sans-serif;
                font-weight: 800;
                color: #f5d0fe;
                letter-spacing: 0.02em;
            }

            .auth-sub {
                color: rgba(255, 255, 255, 0.75);
                font-size: 0.9rem;
                line-height: 1.6;
            }

            .auth-kicker {
                font-size: 0.76rem;
                color: rgba(251, 207, 232, 0.9);
            }

            .auth-hero-art {
                width: 100%;
                height: auto;
                max-height: 420px;
                border-radius: 14px;
                border: 1px solid rgba(255, 255, 255, 0.12);
                object-fit: cover;
                align-self: flex-end;
                background: rgba(255, 255, 255, 0.04);
                box-shadow: 0 18px 36px rgba(0,0,0,0.35);
                flex-shrink: 0;
            }

            .auth-input {
                width: 100%;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.06);
                background: rgba(255,255,255,0.03);
                color: #fff;
                padding: 12px 14px;
                outline: none;
                margin-bottom: 12px;
                box-shadow: inset 0 1px 0 rgba(255,255,255,0.02);
            }

            .auth-input-wrap {
                position: relative;
                margin-bottom: 10px;
            }

            .auth-input-wrap .auth-input {
                margin-bottom: 0;
                padding-right: 44px;
            }

            .auth-eye {
                position: absolute;
                right: 8px;
                top: 50%;
                transform: translateY(-50%);
                border: 1px solid rgba(255, 255, 255, 0.2);
                background: rgba(255, 255, 255, 0.08);
                color: #f5d0fe;
                width: 30px;
                height: 30px;
                border-radius: 8px;
                font-size: 14px;
                line-height: 1;
                cursor: pointer;
            }

            .auth-eye svg {
                width: 16px;
                height: 16px;
                display: block;
                margin: 0 auto;
            }

            .auth-input:focus {
                border-color: rgba(236, 72, 153, 0.7);
                box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.16);
            }

            .auth-btn {
                width: 100%;
                border-radius: 12px;
                padding: 10px 12px;
                font-weight: 700;
                border: none;
                cursor: pointer;
                color: #fff;
            }

            .auth-btn-main {
                background: linear-gradient(90deg, #ff6fa8 0%, #9b6bff 55%, #7c3aed 100%);
                padding: 12px 14px;
                border-radius: 14px;
                box-shadow: 0 10px 28px rgba(124,58,237,0.18);
            }

            .auth-btn-alt {
                background: rgba(59, 130, 246, 0.2);
                border: 1px solid rgba(59, 130, 246, 0.3);
            }

            .auth-btn-ghost {
                background: rgba(255, 255, 255, 0.07);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .auth-message {
                margin-top: 10px;
                font-size: 0.82rem;
                min-height: 20px;
                color: #fca5a5;
            }

            .vault-toast {
                position: fixed;
                top: 14px;
                left: 50%;
                transform: translate(-50%, -14px);
                z-index: 1200;
                min-width: 280px;
                max-width: min(92vw, 640px);
                border-radius: 14px;
                border: 1px solid rgba(255, 255, 255, 0.24);
                background: linear-gradient(135deg, rgba(127, 29, 29, 0.9), rgba(91, 33, 182, 0.9));
                color: #fff;
                padding: 12px 14px;
                font-size: 0.9rem;
                line-height: 1.45;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
                opacity: 0;
                pointer-events: none;
                transition: opacity 220ms ease, transform 220ms ease;
                backdrop-filter: blur(6px);
                -webkit-backdrop-filter: blur(6px);
            }

            .vault-toast.open {
                opacity: 1;
                transform: translate(-50%, 0);
            }

            .auth-tab-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                margin-bottom: 12px;
            }

            .auth-tab {
                border-radius: 10px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                background: rgba(255, 255, 255, 0.05);
                color: rgba(255, 255, 255, 0.8);
                font-weight: 700;
                padding: 8px;
                cursor: pointer;
            }

            .auth-tab.active {
                background: rgba(239, 68, 68, 0.24);
                color: #fff;
                border-color: rgba(239, 68, 68, 0.55);
            }

            .hidden-auth {
                display: none;
            }

            .profile-nav-btn {
                width: 36px;
                height: 36px;
                border-radius: 999px;
                border: 2px solid rgba(255, 255, 255, 0.25);
                overflow: hidden;
                background: rgba(255, 255, 255, 0.08);
                cursor: pointer;
                padding: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .profile-nav-btn img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            #profile-settings-modal {
                z-index: 700;
            }

            #profile-crop-modal {
                z-index: 750;
            }

            @media (max-width: 900px) {
                .auth-glass {
                    grid-template-columns: 1fr;
                }

                .auth-hero {
                    border-right: none;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
                    padding: 22px 20px;
                    gap: 6px;
                }

                .auth-title {
                    font-size: 2.1rem;
                    line-height: 1.2;
                }

                .auth-sub {
                    font-size: 0.86rem;
                    line-height: 1.5;
                    margin-bottom: 0;
                }

                .auth-hero-art {
                    width: 72px;
                    height: 72px;
                    align-self: flex-start;
                    margin-top: 8px;
                }

                .vault-toast {
                    top: 10px;
                    min-width: 0;
                    max-width: 94vw;
                    font-size: 0.82rem;
                    padding: 10px 12px;
                    border-radius: 12px;
                }
            }
        `;
        document.head.appendChild(style);

        const authAnimeStyle = document.createElement('style');
        authAnimeStyle.textContent = `
            #auth-gate {
                background:
                    radial-gradient(circle at 16% 18%, rgba(244, 114, 182, 0.34), transparent 34%),
                    radial-gradient(circle at 84% 14%, rgba(96, 165, 250, 0.28), transparent 32%),
                    linear-gradient(145deg, rgba(7, 10, 26, 0.92), rgba(20, 11, 39, 0.88));
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                overflow-x: hidden;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
                align-items: flex-start;
            }

            .auth-glass {
                position: relative;
                width: min(1080px, 100%);
                border-radius: 28px;
                border: 1px solid rgba(255, 255, 255, 0.14);
                background: linear-gradient(140deg, rgba(255, 255, 255, 0.09), rgba(255, 255, 255, 0.03));
                grid-template-columns: minmax(0, 1.1fr) minmax(360px, 0.9fr);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                margin: auto;
            }

            .auth-hero {
                position: relative;
                min-height: 620px;
                padding: 36px;
                justify-content: flex-end;
                gap: 14px;
                background: linear-gradient(160deg, rgba(18, 12, 35, 0.52), rgba(11, 17, 42, 0.34));
                border-right: 1px solid rgba(255, 255, 255, 0.1);
            }

            .auth-hero::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    linear-gradient(180deg, rgba(8, 8, 15, 0.1) 0%, rgba(8, 8, 15, 0.52) 65%, rgba(8, 8, 15, 0.88) 100%),
                    linear-gradient(125deg, rgba(236, 72, 153, 0.22), transparent 42%, rgba(59, 130, 246, 0.22) 100%);
                z-index: 1;
            }

            .auth-hero::after {
                content: '';
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
                background-size: 38px 38px;
                mask-image: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.65) 38%, rgba(0, 0, 0, 0.95) 100%);
                opacity: 0.16;
                z-index: 1;
            }

            .auth-hero-backdrop {
                position: absolute;
                inset: 0;
                background-image: url('uploads/fanart/699f144bdd549_1772033099.jpg');
                background-size: cover;
                background-position: center top;
                transform: scale(1.04);
                filter: saturate(1.08) contrast(1.04);
            }

            .auth-hero-content,
            .auth-hero-card,
            .auth-forms-intro {
                position: relative;
                z-index: 2;
            }

            .auth-hero-content {
                max-width: 390px;
            }

            .auth-hero-badge {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 10px 14px;
                border-radius: 999px;
                background: rgba(8, 12, 28, 0.45);
                border: 1px solid rgba(255, 255, 255, 0.14);
                color: #fdf2f8;
                font-size: 0.76rem;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
            }

            .auth-hero-badge::before {
                content: '';
                width: 9px;
                height: 9px;
                border-radius: 999px;
                background: linear-gradient(135deg, #f472b6, #c4b5fd);
                box-shadow: 0 0 14px rgba(244, 114, 182, 0.8);
                flex-shrink: 0;
            }

            .auth-title {
                color: #fff7fb;
                line-height: 1.08;
                margin-bottom: 12px;
                text-shadow: 0 12px 34px rgba(0, 0, 0, 0.38);
            }

            .auth-sub {
                color: rgba(255, 255, 255, 0.86);
                font-size: 0.92rem;
                line-height: 1.65;
                margin-bottom: 14px;
            }

            .auth-kicker {
                display: inline-flex;
                align-items: center;
                align-self: flex-start;
                padding: 9px 12px;
                border-radius: 16px;
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.14);
                font-size: 0.78rem;
                color: rgba(251, 207, 232, 0.96);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
            }

            .auth-hero-card {
                position: absolute;
                right: 24px;
                bottom: 26px;
                width: min(32%, 216px);
                padding: 12px;
                border-radius: 22px;
                background: rgba(10, 11, 26, 0.55);
                border: 1px solid rgba(255, 255, 255, 0.14);
                box-shadow: 0 24px 50px rgba(0, 0, 0, 0.28);
                backdrop-filter: blur(14px);
                -webkit-backdrop-filter: blur(14px);
            }

            .auth-hero-art {
                width: 100%;
                height: 220px;
                border-radius: 16px;
                border: 1px solid rgba(255, 255, 255, 0.18);
                object-fit: cover;
                display: block;
                margin-bottom: 10px;
                background: rgba(255, 255, 255, 0.08);
            }

            .auth-hero-card-title {
                color: #fff;
                font-family: 'Nunito', sans-serif;
                font-size: 0.95rem;
                font-weight: 800;
                margin-bottom: 2px;
            }

            .auth-hero-card-copy {
                color: rgba(255, 255, 255, 0.78);
                font-size: 0.72rem;
                line-height: 1.45;
            }

            .auth-forms {
                position: relative;
                padding: 32px 28px;
                background: linear-gradient(180deg, rgba(12, 10, 28, 0.92), rgba(10, 12, 29, 0.97));
            }

            .auth-forms-intro {
                margin-bottom: 18px;
            }

            .auth-forms-kicker {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 12px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.06);
                border: 1px solid rgba(255, 255, 255, 0.12);
                color: rgba(251, 207, 232, 0.92);
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                margin-bottom: 14px;
            }

            .auth-forms-kicker::before {
                content: '';
                width: 8px;
                height: 8px;
                border-radius: 999px;
                background: linear-gradient(135deg, #f472b6, #60a5fa);
            }

            .auth-forms-title {
                font-family: 'Nunito', sans-serif;
                color: #fff7fb;
                font-size: 1.9rem;
                line-height: 1.08;
                margin-bottom: 8px;
            }

            .auth-forms-copy {
                color: rgba(255, 255, 255, 0.72);
                font-size: 0.88rem;
                line-height: 1.6;
            }

            .auth-tab-row {
                margin-bottom: 16px;
                padding: 6px;
                border-radius: 18px;
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .auth-tab {
                border-radius: 12px;
                border: 1px solid transparent;
                background: transparent;
                padding: 10px 8px;
                transition: transform 180ms ease, border-color 180ms ease, background 180ms ease;
            }

            .auth-tab.active {
                background: linear-gradient(135deg, rgba(236, 72, 153, 0.22), rgba(99, 102, 241, 0.16));
                border-color: rgba(255, 255, 255, 0.14);
            }

            .auth-input {
                border-radius: 16px;
                border: 1px solid rgba(255, 255, 255, 0.14);
                background: rgba(255, 255, 255, 0.055);
                padding: 12px 14px;
                margin-bottom: 12px;
                transition: border-color 180ms ease, box-shadow 180ms ease, background 180ms ease;
            }

            .auth-input::placeholder {
                color: rgba(255, 255, 255, 0.5);
            }

            .auth-input-wrap {
                margin-bottom: 12px;
            }

            .auth-input-wrap .auth-input {
                padding-right: 48px;
            }

            .auth-input:focus {
                border-color: rgba(244, 114, 182, 0.72);
                box-shadow: 0 0 0 4px rgba(244, 114, 182, 0.14);
                background: rgba(255, 255, 255, 0.08);
            }

            .auth-eye {
                right: 10px;
                width: 34px;
                height: 34px;
                border-radius: 10px;
                border: 1px solid rgba(255, 255, 255, 0.14);
                background: rgba(255, 255, 255, 0.09);
            }

            .auth-btn {
                border-radius: 16px;
                padding: 12px 14px;
                border: 1px solid transparent;
                transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
            }

            .auth-btn-main {
                background: linear-gradient(135deg, #ec4899, #8b5cf6);
                box-shadow: 0 14px 28px rgba(236, 72, 153, 0.18);
            }

            .auth-btn-alt {
                background: rgba(59, 130, 246, 0.18);
                border-color: rgba(59, 130, 246, 0.3);
            }

            .auth-btn-ghost {
                border-color: rgba(255, 255, 255, 0.2);
            }

            .auth-btn:hover,
            .auth-tab:hover {
                transform: translateY(-1px);
            }

            .auth-message {
                margin-top: 12px;
                min-height: 24px;
            }

            #vault-global-toast {
                top: 16px;
            }

            @media (max-width: 900px) {
                #auth-gate {
                    padding: 18px;
                }

                .auth-glass {
                    grid-template-columns: 1fr;
                    border-radius: 24px;
                }

                .auth-hero {
                    min-height: 300px;
                    padding: 22px 20px;
                    justify-content: flex-end;
                    gap: 12px;
                    border-right: none;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
                }

                .auth-title {
                    font-size: 1.75rem;
                    line-height: 1.2;
                }

                .auth-sub {
                    font-size: 0.86rem;
                    line-height: 1.5;
                    margin-bottom: 10px;
                }

                .auth-hero-card {
                    position: relative;
                    right: auto;
                    bottom: auto;
                    width: 100%;
                    max-width: none;
                    padding: 10px;
                    display: grid;
                    grid-template-columns: 112px minmax(0, 1fr);
                    gap: 12px;
                    align-items: center;
                }

                .auth-hero-art {
                    height: 112px;
                    margin-bottom: 0;
                }

                .auth-forms {
                    padding: 24px 20px;
                }

                .auth-forms-title {
                    font-size: 1.65rem;
                }

                .auth-forms-copy {
                    font-size: 0.86rem;
                }

                #vault-global-toast {
                    top: 12px;
                    max-width: calc(100vw - 28px);
                    font-size: 0.8rem;
                }
            }

            @media (max-width: 560px) {
                #auth-gate {
                    padding: 12px;
                }

                .auth-hero {
                    min-height: 0;
                    padding: 18px;
                }

                .auth-title {
                    font-size: 1.5rem;
                }

                .auth-hero-content {
                    max-width: none;
                }

                .auth-hero-card {
                    grid-template-columns: 88px minmax(0, 1fr);
                    gap: 10px;
                    padding: 8px;
                }

                .auth-hero-art {
                    height: 88px;
                }

                .auth-hero-card-title {
                    font-size: 0.82rem;
                }

                .auth-hero-card-copy,
                .auth-kicker,
                .auth-hero-badge,
                .auth-forms-kicker {
                    font-size: 0.7rem;
                }

                .auth-forms {
                    padding: 18px 16px 20px;
                }

                .auth-forms-title {
                    font-size: 1.48rem;
                }

                .auth-tab-row {
                    margin-bottom: 14px;
                }

                #vault-global-toast {
                    top: 10px;
                    max-width: calc(100vw - 20px);
                }
            }
        `;
        document.head.appendChild(authAnimeStyle);

        const liquidGlassAuthStyle = document.createElement('style');
        liquidGlassAuthStyle.id = 'liquid-glass-auth-v3';
        liquidGlassAuthStyle.textContent = `
            /* ==========================================================================
               VISION-STYLE CENTERED LIQUID GLASS STUDIO AUTH (DARK & LIGHT + MOBILE)
               ========================================================================== */
            #auth-gate {
                padding: clamp(14px, 3vw, 28px) !important;
                align-items: center !important;
                justify-content: center !important;
                background:
                    radial-gradient(circle 420px at 22% 18%, rgba(148, 163, 184, 0.14), transparent 70%),
                    radial-gradient(circle 380px at 78% 82%, rgba(99, 102, 241, 0.16), transparent 70%),
                    radial-gradient(circle 320px at 80% 18%, rgba(56, 189, 248, 0.10), transparent 70%),
                    linear-gradient(165deg, #08090e 0%, #0d1018 50%, #090b11 100%) !important;
                backdrop-filter: blur(20px) saturate(150%) !important;
                -webkit-backdrop-filter: blur(20px) saturate(150%) !important;
            }

            /* Centered single-column floating Liquid Glass monolith */
            .auth-glass {
                width: min(448px, 100%) !important;
                grid-template-columns: 1fr !important;
                border-radius: 34px !important;
                border: 1px solid rgba(255, 255, 255, 0.20) !important;
                background: linear-gradient(160deg, rgba(255, 255, 255, 0.10) 0%, rgba(16, 19, 29, 0.68) 100%) !important;
                box-shadow:
                    0 34px 80px rgba(0, 0, 0, 0.62),
                    0 0 0 1px rgba(255, 255, 255, 0.04),
                    inset 0 1.5px 1px rgba(255, 255, 255, 0.36),
                    inset 0 -1px 1px rgba(255, 255, 255, 0.06) !important;
                backdrop-filter: blur(26px) saturate(175%) !important;
                -webkit-backdrop-filter: blur(26px) saturate(175%) !important;
                margin: auto !important;
                transform: translateZ(0);
            }

            /* Compact Studio Brand Header Bar (replaces old giant side photo) */
            .auth-hero {
                min-height: 0 !important;
                padding: 22px 26px 18px !important;
                border-right: none !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.10) !important;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.01)) !important;
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 12px !important;
            }

            .auth-hero::before,
            .auth-hero::after,
            .auth-hero-backdrop {
                display: none !important;
            }

            .auth-brand-cluster {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }

            .auth-brand-orb {
                width: 42px;
                height: 42px;
                border-radius: 14px;
                padding: 2px;
                background: linear-gradient(145deg, rgba(255, 255, 255, 0.38), rgba(255, 255, 255, 0.08));
                box-shadow:
                    0 8px 18px rgba(0, 0, 0, 0.28),
                    inset 0 1px 0 rgba(255, 255, 255, 0.5);
                flex-shrink: 0;
            }

            .auth-brand-orb img {
                width: 100%;
                height: 100%;
                border-radius: 12px;
                object-fit: cover;
                display: block;
            }

            .auth-brand-meta {
                min-width: 0;
            }

            .auth-brand-tag {
                font-size: 0.65rem;
                font-weight: 800;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: rgba(148, 163, 184, 0.9);
                line-height: 1.1;
            }

            .auth-brand-name {
                font-family: 'Nunito', sans-serif;
                font-size: 1.02rem;
                font-weight: 800;
                color: #f8fafc;
                letter-spacing: -0.01em;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* --- Studio Forms Body --- */
            .auth-forms {
                padding: 24px 26px 28px !important;
                background: transparent !important;
            }

            .auth-forms-intro {
                text-align: center;
                margin-bottom: 18px;
            }

            .auth-forms-title {
                font-family: 'Nunito', sans-serif !important;
                font-size: 1.55rem !important;
                font-weight: 800 !important;
                color: #f8fafc !important;
                letter-spacing: -0.02em !important;
                line-height: 1.18 !important;
            }

            .auth-forms-copy {
                font-size: 0.83rem !important;
                color: rgba(203, 213, 225, 0.72) !important;
                margin-top: 5px !important;
                line-height: 1.45 !important;
            }

            /* --- Liquid Glass 3-Mode Theme Switch (Default / Dark / Light) --- */
            .lg-theme-switch {
                position: relative;
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                align-items: center;
                width: 108px;
                height: 34px;
                padding: 3px;
                border-radius: 999px;
                border: 1px solid var(--switch-border, var(--auth-switch-border, rgba(255, 255, 255, 0.22)));
                background: var(--switch-bg, var(--auth-switch-bg, rgba(255, 255, 255, 0.11)));
                box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.22);
                overflow: hidden;
                flex-shrink: 0;
                user-select: none;
                -webkit-tap-highlight-color: transparent;
            }

            .lg-theme-switch-thumb {
                position: absolute;
                top: 3px;
                bottom: 3px;
                left: 3px;
                width: calc((100% - 6px) / 3);
                border-radius: 999px;
                background: var(--switch-thumb, var(--auth-switch-thumb, linear-gradient(145deg, #ffffff, #cbd5e1)));
                border: 1px solid rgba(255, 255, 255, 0.45);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.28);
                transition: left 0.26s cubic-bezier(0.34, 1.56, 0.64, 1), transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.25s ease;
                will-change: left, transform;
                pointer-events: none;
                z-index: 1;
            }

            .lg-theme-switch[data-mode="default"] .lg-theme-switch-thumb { left: 3px; }
            .lg-theme-switch[data-mode="dark"] .lg-theme-switch-thumb { left: calc(33.333% + 1px); }
            .lg-theme-switch[data-mode="light"] .lg-theme-switch-thumb { left: calc(66.666% - 1px); }

            .lg-theme-switch-opt {
                position: relative;
                z-index: 2;
                border: none;
                outline: none;
                background: transparent;
                padding: 0;
                height: 100%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 13px;
                line-height: 1;
                cursor: pointer;
                border-radius: 999px;
                opacity: 0.65;
                transition: opacity 0.2s ease, transform 0.16s ease;
            }

            .lg-theme-switch-opt:focus-visible {
                box-shadow: inset 0 0 0 1.5px var(--auth-text-muted);
            }

            .lg-theme-switch-opt.is-active { opacity: 1; }
            .lg-theme-switch-opt:active { transform: scale(0.92); }

            /* --- Liquid Glass Segmented Capsule (Login / Sign Up) --- */
            .auth-tab-row {
                position: relative !important;
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 0 !important;
                padding: 4px !important;
                margin-bottom: 20px !important;
                border-radius: 999px !important;
                background: rgba(255, 255, 255, 0.06) !important;
                border: 1px solid rgba(255, 255, 255, 0.14) !important;
                box-shadow:
                    inset 0 1px 1px rgba(255, 255, 255, 0.14),
                    inset 0 -1px 2px rgba(0, 0, 0, 0.25) !important;
                overflow: hidden !important;
            }

            .auth-tab-slider {
                position: absolute;
                top: 4px;
                bottom: 4px;
                left: 4px;
                width: calc(50% - 4px);
                border-radius: 999px;
                background: linear-gradient(145deg, rgba(255, 255, 255, 0.24), rgba(255, 255, 255, 0.09));
                border: 1px solid rgba(255, 255, 255, 0.34);
                box-shadow:
                    0 6px 16px rgba(0, 0, 0, 0.24),
                    inset 0 1.5px 0.5px rgba(255, 255, 255, 0.48);
                transition: left 0.26s cubic-bezier(0.25, 1, 0.5, 1), transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease;
                will-change: left, transform;
                pointer-events: none;
                z-index: 0;
            }

            .auth-tab-row[data-active-tab="login"] .auth-tab-slider { left: 4px; }
            .auth-tab-row[data-active-tab="signup"] .auth-tab-slider { left: 50%; }

            .auth-tab-row[data-active-tab="forgot"] .auth-tab-slider {
                opacity: 0;
            }

            .auth-tab {
                position: relative !important;
                z-index: 1 !important;
                border: none !important;
                outline: none !important;
                background: transparent !important;
                box-shadow: none !important;
                border-radius: 999px !important;
                padding: 10px 12px !important;
                font-size: 0.83rem !important;
                font-weight: 800 !important;
                letter-spacing: 0.02em;
                color: rgba(203, 213, 225, 0.66) !important;
                transition: color 0.2s ease !important;
            }

            .auth-tab.active {
                background: transparent !important;
                color: #ffffff !important;
            }

            /* --- Frosted Pill Inputs & Monochrome CTA Buttons --- */
            .auth-input {
                min-height: 48px;
                border-radius: 16px !important;
                border: 1px solid rgba(255, 255, 255, 0.15) !important;
                background: rgba(255, 255, 255, 0.06) !important;
                color: #f8fafc !important;
                padding: 13px 16px !important;
                font-size: 0.92rem !important;
                box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.15) !important;
                transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease !important;
            }

            .auth-input::placeholder {
                color: rgba(148, 163, 184, 0.78) !important;
            }

            .auth-input:focus {
                border-color: rgba(226, 232, 240, 0.62) !important;
                background: rgba(255, 255, 255, 0.10) !important;
                box-shadow:
                    0 0 0 3px rgba(226, 232, 240, 0.14),
                    inset 0 1px 0.5px rgba(255, 255, 255, 0.28) !important;
            }

            .auth-eye {
                width: 34px !important;
                height: 34px !important;
                border-radius: 11px !important;
                border: 1px solid rgba(255, 255, 255, 0.16) !important;
                background: rgba(255, 255, 255, 0.08) !important;
                color: #e2e8f0 !important;
            }

            .auth-btn {
                min-height: 48px;
                border-radius: 999px !important;
                font-size: 0.88rem !important;
                font-weight: 800 !important;
                letter-spacing: 0.02em;
                transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.2s ease, background 0.2s ease !important;
                will-change: transform;
            }

            .auth-btn:active {
                transform: scale(0.98) !important;
            }

            .auth-btn-main {
                background: linear-gradient(180deg, #ffffff 0%, #e2e8f0 100%) !important;
                color: #090b11 !important;
                border: 1px solid #ffffff !important;
                box-shadow:
                    0 12px 28px rgba(0, 0, 0, 0.36),
                    inset 0 1.5px 0 #ffffff !important;
            }

            .auth-btn-main:hover {
                transform: translateY(-1.5px);
                box-shadow: 0 16px 32px rgba(255, 255, 255, 0.14), inset 0 1.5px 0 #ffffff !important;
            }

            .auth-btn-alt {
                background: linear-gradient(145deg, rgba(255, 255, 255, 0.11), rgba(255, 255, 255, 0.04)) !important;
                border: 1px solid rgba(255, 255, 255, 0.20) !important;
                color: #f1f5f9 !important;
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.24) !important;
            }

            .auth-btn-ghost {
                min-height: 40px !important;
                background: transparent !important;
                border: 1px solid transparent !important;
                color: rgba(203, 213, 225, 0.76) !important;
                font-weight: 600 !important;
                font-size: 0.82rem !important;
            }

            .auth-btn-ghost:hover {
                color: #ffffff !important;
                background: rgba(255, 255, 255, 0.05) !important;
            }

            .vault-toast {
                border-radius: 999px !important;
                padding: 11px 20px !important;
                border: 1px solid rgba(255, 255, 255, 0.24) !important;
                background: linear-gradient(145deg, rgba(16, 19, 29, 0.88), rgba(24, 28, 42, 0.82)) !important;
                box-shadow: 0 16px 38px rgba(0, 0, 0, 0.44), inset 0 1px 0 rgba(255, 255, 255, 0.30) !important;
                backdrop-filter: blur(18px) saturate(165%) !important;
                -webkit-backdrop-filter: blur(18px) saturate(165%) !important;
            }

            /* ==========================================================================
               LIGHT MODE — AUTH STUDIO PORTAL (PEARL ALABASTER)
               ========================================================================== */
            body.theme-light #auth-gate {
                background:
                    radial-gradient(circle 420px at 22% 18%, rgba(148, 163, 184, 0.20), transparent 70%),
                    radial-gradient(circle 380px at 78% 82%, rgba(99, 102, 241, 0.14), transparent 70%),
                    radial-gradient(circle 320px at 80% 18%, rgba(56, 189, 248, 0.14), transparent 70%),
                    linear-gradient(165deg, #edf1f8 0%, #f7f9fc 52%, #eaeff7 100%) !important;
            }

            body.theme-light .auth-glass {
                border-color: rgba(15, 23, 42, 0.10) !important;
                background: linear-gradient(160deg, rgba(255, 255, 255, 0.84) 0%, rgba(241, 245, 252, 0.70) 100%) !important;
                box-shadow:
                    0 28px 68px rgba(15, 23, 42, 0.12),
                    inset 0 1.5px 1px rgba(255, 255, 255, 0.98) !important;
            }

            body.theme-light .auth-hero {
                border-bottom-color: rgba(15, 23, 42, 0.08) !important;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.55), rgba(255, 255, 255, 0.15)) !important;
            }

            body.theme-light .auth-brand-tag { color: #64748b; }
            body.theme-light .auth-brand-name { color: #0f172a; }
            body.theme-light .auth-forms-title { color: #0f172a !important; }
            body.theme-light .auth-forms-copy { color: #475569 !important; }

            body.theme-light .lg-theme-switch {
                background: var(--pill-track-bg, rgba(241, 245, 252, 0.82)) !important;
                border-color: var(--pill-track-border, rgba(15, 23, 42, 0.11)) !important;
                box-shadow: var(--shadow-glass, inset 0 1px 1px rgba(255, 255, 255, 0.9), 0 4px 10px rgba(15, 23, 42, 0.05)) !important;
            }

            body.theme-light .auth-tab-row {
                background: var(--pill-track-bg, rgba(241, 245, 252, 0.82)) !important;
                border-color: var(--pill-track-border, rgba(15, 23, 42, 0.11)) !important;
            }

            body.theme-light .auth-tab-slider {
                background: var(--control-layer, linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(241, 245, 252, 0.76))) !important;
                border-color: var(--control-layer-border, rgba(15, 23, 42, 0.12)) !important;
                box-shadow: var(--pill-rest-shadow, 0 6px 16px rgba(15, 23, 42, 0.09), inset 0 1.5px 0 #ffffff) !important;
            }

            body.theme-light .auth-tab { color: #64748b !important; }
            body.theme-light .auth-tab.active { color: #0f172a !important; }

            body.theme-light .auth-input {
                background: rgba(255, 255, 255, 0.82) !important;
                border-color: rgba(15, 23, 42, 0.12) !important;
                color: #0f172a !important;
            }

            body.theme-light .auth-input::placeholder { color: #64748b !important; }

            body.theme-light .auth-input:focus {
                background: #ffffff !important;
                border-color: rgba(15, 23, 42, 0.42) !important;
                box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08) !important;
            }

            body.theme-light .auth-eye {
                background: rgba(15, 23, 42, 0.05) !important;
                border-color: rgba(15, 23, 42, 0.12) !important;
                color: #334155 !important;
            }

            body.theme-light .auth-btn-main {
                background: linear-gradient(180deg, #181c28 0%, #090b11 100%) !important;
                color: #f8fafc !important;
                border-color: #090b11 !important;
                box-shadow: 0 12px 26px rgba(15, 23, 42, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.22) !important;
            }

            body.theme-light .auth-btn-alt {
                background: rgba(255, 255, 255, 0.85) !important;
                border-color: rgba(15, 23, 42, 0.14) !important;
                color: #0f172a !important;
            }

            body.theme-light .auth-btn-ghost { color: #475569 !important; }
            body.theme-light .auth-btn-ghost:hover { color: #0f172a !important; background: rgba(15, 23, 42, 0.05) !important; }

            body.theme-light .vault-toast {
                background: rgba(255, 255, 255, 0.94) !important;
                border-color: rgba(15, 23, 42, 0.12) !important;
                color: #0f172a !important;
            }

            @media (max-width: 768px), (hover: none) and (pointer: coarse) {
                #auth-gate {
                    padding: 12px 12px max(18px, env(safe-area-inset-bottom)) !important;
                    backdrop-filter: blur(8px) !important;
                    -webkit-backdrop-filter: blur(8px) !important;
                }
                .auth-glass {
                    border-radius: 28px !important;
                    backdrop-filter: blur(10px) !important;
                    -webkit-backdrop-filter: blur(10px) !important;
                }
                .auth-hero { padding: 18px 20px 14px !important; }
                .auth-forms { padding: 20px 20px 24px !important; }
                .auth-input { font-size: 16px !important; }
            }

            body.reduce-motion #auth-gate,
            body.reduce-motion .auth-glass {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }

            .lg-draggable-switcher.is-dragging .lg-theme-switch-thumb,
            .lg-draggable-switcher.is-dragging .auth-tab-slider {
                transition:
                    scale 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                    background 0.24s ease,
                    border-color 0.24s ease,
                    box-shadow 0.24s ease !important;
                animation: none !important;
            }
            .lg-theme-switch.lg-drag-snap .lg-theme-switch-thumb,
            .auth-tab-row.lg-drag-snap .auth-tab-slider {
                animation: none !important;
                transition: left 0.24s cubic-bezier(0.22, 1, 0.36, 1), transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
            }
            .lg-draggable-switcher.press-bounce .lg-theme-switch-thumb,
            .lg-draggable-switcher.press-bounce .auth-tab-slider {
                animation: lgSwitchPressBounce 0.36s cubic-bezier(0.34, 1.56, 0.64, 1) both !important;
            }
            .lg-draggable-switcher.hit-edge-left .lg-theme-switch-thumb,
            .lg-draggable-switcher.hit-edge-left .auth-tab-slider {
                animation: lgSwitchEdgeLeft 0.44s cubic-bezier(0.34, 1.56, 0.64, 1) both !important;
            }
            .lg-draggable-switcher.hit-edge-right .lg-theme-switch-thumb,
            .lg-draggable-switcher.hit-edge-right .auth-tab-slider {
                animation: lgSwitchEdgeRight 0.44s cubic-bezier(0.34, 1.56, 0.64, 1) both !important;
            }
        `;
        document.head.appendChild(liquidGlassAuthStyle);

        const splitStyle = document.createElement('style');
        splitStyle.id = 'vault-auth-split-v2';
        splitStyle.textContent = `
            /* ==========================================================================
               SPLIT LIQUID GLASS AUTH CARD (DESKTOP 2-COL + MOBILE BANNER + ANIMATIONS)
               ========================================================================== */
            .auth-glass {
                position: relative;
                width: min(920px, 100%) !important;
                grid-template-columns: 1.05fr 0.95fr !important;
                border-radius: 32px !important;
                box-shadow:
                    var(--shadow-glass, var(--auth-glass-shadow, 0 24px 60px rgba(0, 0, 0, 0.52))),
                    inset 0 1px 1px rgba(255, 255, 255, 0.28) !important;
            }

            /* Shimmer sweep on tab switch */
            .auth-glass::after {
                content: '';
                position: absolute;
                inset: 0;
                pointer-events: none;
                background: linear-gradient(115deg, transparent 25%, rgba(255, 255, 255, 0.16) 50%, transparent 75%);
                transform: translate3d(-120%, 0, 0);
                opacity: 0;
                z-index: 30;
            }

            .auth-glass.is-switching::after {
                animation: authCardShimmer 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            }

            @keyframes authCardShimmer {
                0%   { transform: translate3d(-120%, 0, 0); opacity: 0; }
                30%  { opacity: 1; }
                100% { transform: translate3d(120%, 0, 0); opacity: 0; }
            }

            /* --- Left Panel: Concentric Artwork Showcase --- */
            .auth-hero {
                padding: 14px !important;
                border-bottom: none !important;
                border-right: 1px solid var(--border-subtle, var(--auth-divider, rgba(255, 255, 255, 0.12)));
                background: transparent !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: stretch !important;
                justify-content: stretch !important;
            }

            .auth-hero-frame {
                position: relative;
                flex: 1;
                min-height: 500px;
                border-radius: 18px;
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, 0.22);
                box-shadow:
                    0 18px 40px rgba(0, 0, 0, 0.34),
                    inset 0 1px 0.5px rgba(255, 255, 255, 0.35);
                background: linear-gradient(145deg, rgba(139, 92, 246, 0.28), rgba(15, 10, 30, 0.85));
            }

            body.theme-light .auth-hero-frame {
                border-color: rgba(15, 23, 42, 0.12);
                box-shadow:
                    0 14px 32px rgba(15, 23, 42, 0.14),
                    inset 0 1px 0 rgba(255, 255, 255, 0.65);
            }

            .auth-hero-artwork {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center top;
                transform: scale(1.02) translate3d(0, 0, 0);
                transition: transform 0.52s cubic-bezier(0.22, 1, 0.36, 1);
                will-change: transform;
            }

            .auth-glass.is-switching .auth-hero-artwork {
                transform: scale(1.07) translate3d(0, -4px, 0);
            }

            .auth-hero-scrim {
                position: absolute;
                inset: 0;
                background:
                    linear-gradient(180deg, rgba(8, 6, 18, 0.68) 0%, rgba(8, 6, 18, 0.12) 42%, rgba(8, 6, 18, 0.20) 58%, rgba(8, 6, 18, 0.88) 100%);
                pointer-events: none;
                z-index: 1;
            }

            .auth-hero-overlay {
                position: relative;
                z-index: 2;
                height: 100%;
                padding: 20px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                gap: 12px;
            }

            .auth-hero-kicker {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                align-self: flex-start;
                padding: 5px 12px;
                border-radius: 999px;
                background: rgba(15, 12, 28, 0.56);
                border: 1px solid rgba(255, 255, 255, 0.24);
                color: #f8fafc;
                font-size: 0.64rem;
                font-weight: 800;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                margin-bottom: 8px;
            }

            .auth-hero-title {
                font-family: 'Nunito', sans-serif;
                font-size: 1.52rem;
                font-weight: 800;
                color: #ffffff;
                letter-spacing: -0.02em;
                line-height: 1.15;
                text-shadow: 0 4px 16px rgba(0, 0, 0, 0.48);
            }

            .auth-hero-tagline {
                color: rgba(241, 245, 249, 0.92);
                font-size: 0.85rem;
                line-height: 1.5;
                font-weight: 500;
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.55);
                max-width: 34ch;
            }

            /* --- Right Panel: Form & Controls --- */
            .auth-forms {
                padding: 24px 28px 28px !important;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .auth-forms-topbar {
                display: flex;
                align-items: center;
                justify-content: flex-end;
                margin-bottom: 12px;
            }

            .auth-forms-intro {
                text-align: left !important;
                margin-bottom: 16px !important;
            }

            .auth-input {
                border-radius: 18px !important;
            }

            .auth-divider {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 12px 0;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: var(--text-muted, var(--auth-text-muted, rgba(203, 213, 225, 0.75)));
                opacity: 0.82;
            }

            .auth-divider::before,
            .auth-divider::after {
                content: '';
                flex: 1;
                height: 1px;
                background: var(--border-subtle, var(--auth-divider, rgba(255, 255, 255, 0.14)));
            }

            .auth-btn-bio {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            /* --- Directional Form Morph & Text Fade-Slide --- */
            @keyframes authMorphFromRight {
                0%   { opacity: 0; transform: translate3d(24px, 0, 0) scale(0.98); }
                100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
            }

            @keyframes authMorphFromLeft {
                0%   { opacity: 0; transform: translate3d(-24px, 0, 0) scale(0.98); }
                100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
            }

            @keyframes authTextFadeSlide {
                0%   { opacity: 0; transform: translate3d(0, 6px, 0); }
                100% { opacity: 1; transform: translate3d(0, 0, 0); }
            }

            .auth-form-enter-right {
                animation: authMorphFromRight 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            .auth-form-enter-left {
                animation: authMorphFromLeft 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            .auth-text-swap {
                animation: authTextFadeSlide 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            .lg-theme-switch,
            .auth-tab-row {
                overflow: visible !important;
                background: var(--pill-track-bg, var(--control-bg, rgba(30, 18, 58, 0.72))) !important;
                border-color: var(--pill-track-border, var(--border-glass, rgba(196, 181, 253, 0.24))) !important;
            }
            .lg-theme-switch-opt,
            .auth-tab {
                position: relative !important;
                z-index: 20 !important;
                transition: color 0.24s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1) !important;
            }
            .lg-theme-switch-opt:active,
            .auth-tab:active {
                transform: scale(0.95) !important;
            }
            .lg-theme-switch-thumb,
            .auth-tab-slider {
                z-index: 5 !important;
                background: var(--control-layer, linear-gradient(145deg, rgba(167, 139, 250, 0.32), rgba(139, 92, 246, 0.16))) !important;
                border: 1px solid var(--control-layer-border, rgba(167, 139, 250, 0.42)) !important;
                box-shadow: var(--pill-rest-shadow, 0 6px 16px rgba(10, 5, 28, 0.32), inset 0 1.5px 1px rgba(196, 181, 253, 0.32)) !important;
            }
            .lg-theme-switch-thumb,
            .auth-tab-slider {
                scale: 1 1;
                transform: translateZ(0);
                transform-origin: center center;
                animation: none !important;
                transition:
                    left 0.46s cubic-bezier(0.22, 1, 0.36, 1),
                    scale 0.56s cubic-bezier(0.26, 1.34, 0.42, 1),
                    background 0.28s ease,
                    border-color 0.28s ease,
                    box-shadow 0.28s ease !important;
            }
            .lg-theme-switch.is-bubble-active .lg-theme-switch-thumb,
            .auth-tab-row.is-bubble-active .auth-tab-slider {
                transition:
                    left 0.46s cubic-bezier(0.22, 1, 0.36, 1),
                    scale 0.56s cubic-bezier(0.26, 1.34, 0.42, 1),
                    background 0.28s ease,
                    border-color 0.28s ease,
                    box-shadow 0.28s ease !important;
            }
            .lg-theme-switch.is-dragging .lg-theme-switch-thumb,
            .auth-tab-row.is-dragging .auth-tab-slider {
                transition:
                    scale 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                    background 0.24s ease,
                    border-color 0.24s ease,
                    box-shadow 0.24s ease !important;
            }
            .lg-theme-switch.is-bubble-active .lg-theme-switch-thumb,
            .lg-theme-switch.is-dragging .lg-theme-switch-thumb,
            .auth-tab-row.is-bubble-active .auth-tab-slider,
            .auth-tab-row.is-dragging .auth-tab-slider {
                scale: calc(1.18 + (var(--lg-delta, 0) * 0.018)) calc(1.36 - (var(--lg-delta, 0) * 0.012)) !important;
                background: var(--pill-active-bg, linear-gradient(145deg, rgba(167, 139, 250, 0.20), rgba(124, 58, 237, 0.08))) !important;
                border-color: var(--pill-active-border, rgba(167, 139, 250, 0.62)) !important;
                box-shadow: var(--pill-caustic-shadow,
                    inset 0 1.5px 1.5px rgba(196, 181, 253, 0.56),
                    inset 0 -1.5px 2px rgba(139, 92, 246, 0.36),
                    inset 2px 0 4px rgba(167, 139, 250, 0.26),
                    inset -2px 0 4px rgba(124, 58, 237, 0.30),
                    0 10px 24px -6px rgba(10, 5, 28, 0.48)) !important;
            }
            @media (hover: hover) and (pointer: fine) {
                .lg-theme-switch.is-bubble-active .lg-theme-switch-thumb,
                .lg-theme-switch.is-dragging .lg-theme-switch-thumb,
                .auth-tab-row.is-bubble-active .auth-tab-slider,
                .auth-tab-row.is-dragging .auth-tab-slider {
                    backdrop-filter: blur(2.5px) saturate(135%) brightness(1.06);
                    -webkit-backdrop-filter: blur(2.5px) saturate(135%) brightness(1.06);
                }
            }

            /* --- Mobile Responsive (<= 820px) & Tiered GPU Optimization --- */
            @media (max-width: 820px) {
                #auth-gate {
                    align-items: flex-start !important;
                    justify-content: center !important;
                    overflow-y: auto !important;
                    padding: max(12px, env(safe-area-inset-top)) 12px max(16px, env(safe-area-inset-bottom)) !important;
                }
                .auth-glass {
                    position: relative !important;
                    width: min(460px, 100%) !important;
                    margin: auto 0 !important;
                    grid-template-columns: 1fr !important;
                    border-radius: 26px !important;
                    overflow: hidden !important;
                }
                .auth-hero {
                    position: absolute !important;
                    inset: 0 !important;
                    width: 100% !important;
                    height: 100% !important;
                    padding: 0 !important;
                    border: none !important;
                    z-index: 0 !important;
                    pointer-events: none !important;
                }
                .auth-hero-frame {
                    width: 100% !important;
                    height: 100% !important;
                    min-height: 100% !important;
                    border-radius: 0 !important;
                    border: none !important;
                }
                .auth-hero-artwork {
                    opacity: 0.72 !important;
                    object-position: center 20% !important;
                }
                .auth-hero-scrim {
                    background: linear-gradient(180deg, rgba(8, 6, 18, 0.24) 0%, rgba(8, 6, 18, 0.44) 55%, rgba(8, 6, 18, 0.62) 100%) !important;
                }
                body.theme-light .auth-hero-scrim {
                    background: linear-gradient(180deg, rgba(248, 250, 252, 0.22) 0%, rgba(241, 245, 249, 0.42) 55%, rgba(226, 232, 240, 0.62) 100%) !important;
                }
                .auth-hero-overlay {
                    display: none !important;
                }
                .auth-forms {
                    position: relative !important;
                    z-index: 2 !important;
                    padding: 14px 14px 18px !important;
                    background: transparent !important;
                }
                .auth-forms-topbar {
                    margin-bottom: 10px !important;
                }
                .auth-forms-topbar .lg-theme-switch {
                    background: rgba(11, 13, 23, 0.68) !important;
                    border-color: rgba(255, 255, 255, 0.24) !important;
                    backdrop-filter: blur(8px);
                    -webkit-backdrop-filter: blur(8px);
                }
                body.theme-light .auth-forms-topbar .lg-theme-switch {
                    background: rgba(255, 255, 255, 0.82) !important;
                    border-color: rgba(148, 163, 184, 0.45) !important;
                }
                .auth-forms-intro {
                    background: rgba(11, 13, 23, 0.64) !important;
                    border: 1px solid rgba(255, 255, 255, 0.16) !important;
                    border-radius: 16px !important;
                    padding: 12px 14px !important;
                    margin-bottom: 12px !important;
                    backdrop-filter: blur(8px);
                    -webkit-backdrop-filter: blur(8px);
                }
                body.theme-light .auth-forms-intro {
                    background: rgba(255, 255, 255, 0.78) !important;
                    border-color: rgba(148, 163, 184, 0.35) !important;
                }
                .auth-forms-title {
                    font-size: 1.28rem !important;
                }
                .auth-forms-copy {
                    font-size: 0.78rem !important;
                    margin-top: 4px !important;
                }
                .auth-tab-row {
                    margin-bottom: 12px !important;
                    background: rgba(11, 13, 23, 0.68) !important;
                    border-color: rgba(255, 255, 255, 0.18) !important;
                    backdrop-filter: blur(8px);
                    -webkit-backdrop-filter: blur(8px);
                }
                body.theme-light .auth-tab-row {
                    background: rgba(255, 255, 255, 0.8) !important;
                    border-color: rgba(148, 163, 184, 0.38) !important;
                }
                #login-form,
                #signup-form,
                #forgot-form {
                    background: rgba(11, 13, 23, 0.64) !important;
                    border: 1px solid rgba(255, 255, 255, 0.16) !important;
                    border-radius: 18px !important;
                    padding: 14px !important;
                    backdrop-filter: blur(8px);
                    -webkit-backdrop-filter: blur(8px);
                }
                body.theme-light #login-form,
                body.theme-light #signup-form,
                body.theme-light #forgot-form {
                    background: rgba(255, 255, 255, 0.8) !important;
                    border-color: rgba(148, 163, 184, 0.36) !important;
                }
                body.reduce-motion .auth-forms-topbar .lg-theme-switch,
                body.reduce-motion .auth-forms-intro,
                body.reduce-motion .auth-tab-row,
                body.reduce-motion #login-form,
                body.reduce-motion #signup-form,
                body.reduce-motion #forgot-form {
                    backdrop-filter: none !important;
                    -webkit-backdrop-filter: none !important;
                    background: rgba(11, 13, 23, 0.84) !important;
                }
                body.theme-light.reduce-motion .auth-forms-topbar .lg-theme-switch,
                body.theme-light.reduce-motion .auth-forms-intro,
                body.theme-light.reduce-motion .auth-tab-row,
                body.theme-light.reduce-motion #login-form,
                body.theme-light.reduce-motion #signup-form,
                body.theme-light.reduce-motion #forgot-form {
                    background: rgba(255, 255, 255, 0.9) !important;
                }
            }

            @media (max-width: 768px), (hover: none) and (pointer: coarse) {
                body.auth-locked main,
                body.auth-locked nav,
                body.auth-locked #waifu-bg {
                    filter: none !important;
                }
                #auth-gate {
                    backdrop-filter: none !important;
                    -webkit-backdrop-filter: none !important;
                }
                .auth-glass {
                    backdrop-filter: blur(8px) !important;
                    -webkit-backdrop-filter: blur(8px) !important;
                }
                .auth-hero-kicker {
                    backdrop-filter: none !important;
                    -webkit-backdrop-filter: none !important;
                }
                .auth-hero-artwork,
                .lg-theme-switch-thumb,
                .auth-tab-slider {
                    will-change: auto !important;
                }
                .lg-draggable-switcher.is-dragging .lg-theme-switch-thumb,
                .lg-draggable-switcher.is-dragging .auth-tab-slider,
                .auth-glass.is-switching .auth-hero-artwork {
                    will-change: transform !important;
                }
            }

            body.reduce-motion #auth-gate,
            body.reduce-motion .auth-glass,
            body.reduce-motion .auth-hero-kicker {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }
            body.reduce-motion .auth-glass::after,
            body.reduce-motion .auth-glass.is-switching::after {
                display: none !important;
                animation: none !important;
            }
            body.reduce-motion .auth-hero-artwork,
            body.reduce-motion .auth-glass.is-switching .auth-hero-artwork {
                transform: none !important;
                transition: none !important;
            }
            body.reduce-motion .auth-form-enter-right,
            body.reduce-motion .auth-form-enter-left,
            body.reduce-motion .auth-text-swap {
                animation: none !important;
            }
        `;
        document.head.appendChild(splitStyle);
    }

    function injectAuthHtml() {
        const gate = document.createElement('div');
        gate.id = 'auth-gate';
        gate.innerHTML = `
            <div class="auth-glass">
                <div class="auth-hero">
                    <h2 class="auth-title text-3xl mb-3">Your Personal Anime &amp; Waifu Sanctuary.</h2>
                    <p class="auth-sub mb-4">Simpan list favorit anime dan waifu menjadi satu dan di mana saja.</p>
                    <div class="auth-kicker">Selalu ada untukmu, bahkan saat dunia sedang offline 🌸</div>
                    <img class="auth-hero-art" src="icons/icon.png" alt="Vault mascot" loading="lazy">
                </div>
                <div class="auth-forms">
                    <div class="auth-tab-row" id="auth-tab-row" data-active-tab="login">
                        <div class="auth-tab-slider" aria-hidden="true"></div>
                        <button class="auth-tab active" type="button" id="auth-tab-login">Login</button>
                        <button class="auth-tab" type="button" id="auth-tab-signup">Sign Up</button>
                    </div>

                    <form id="form-login">
                        <input class="auth-input" name="identifier" placeholder="Email atau Username" required>
                        <div class="auth-input-wrap">
                            <input class="auth-input" id="login-password" name="password" type="password" placeholder="Password" required>
                            <button class="auth-eye" type="button" data-toggle-password="login-password" aria-label="Tampilkan password"></button>
                        </div>
                        <button class="auth-btn auth-btn-main" type="submit">Masuk</button>
                        <div class="auth-divider"><span>atau</span></div>
                        <button class="auth-btn auth-btn-alt auth-btn-bio" type="button" id="btn-biometric-login">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/>
                                <path d="M14 13.12c0 2.38 0 6.38-1 8.88"/>
                                <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/>
                                <path d="M2 12a10 10 0 0 1 18-6"/>
                                <path d="M2 16h.01"/>
                                <path d="M21.8 16c.2-2 .131-5.354 0-6"/>
                                <path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/>
                                <path d="M8.65 22c.21-.66.45-1.32.57-2"/>
                                <path d="M9 6.8a6 6 0 0 1 9 5.2v2"/>
                            </svg>
                            <span>Login dengan Biometri/PIN</span>
                        </button>
                        <button class="auth-btn auth-btn-ghost mt-2" type="button" id="btn-open-forgot">Lupa Password</button>
                    </form>

                    <form id="form-signup" class="hidden-auth">
                        <input class="auth-input" name="username" placeholder="Username" required>
                        <input class="auth-input" name="email" type="email" placeholder="Email" required>
                        <div class="auth-input-wrap">
                            <input class="auth-input" id="signup-password" name="password" type="password" placeholder="Password (min 8 char)" required>
                            <button class="auth-eye" type="button" data-toggle-password="signup-password" aria-label="Tampilkan password"></button>
                        </div>
                        <button class="auth-btn auth-btn-main" type="submit">Buat Akun</button>
                    </form>

                    <form id="form-forgot" class="hidden-auth">
                        <input class="auth-input" name="email" type="email" placeholder="Email akun" required>
                        <button class="auth-btn auth-btn-main" type="submit">Generate Token Reset</button>
                        <p id="forgot-token-display" class="text-xs text-pink-200/90 mt-2"></p>
                        <input class="auth-input mt-3" name="token" placeholder="Token reset">
                        <div class="auth-input-wrap">
                            <input class="auth-input" id="forgot-new-password" name="new_password" type="password" placeholder="Password baru (min 8 char)">
                            <button class="auth-eye" type="button" data-toggle-password="forgot-new-password" aria-label="Tampilkan password"></button>
                        </div>
                        <button class="auth-btn auth-btn-alt" type="button" id="btn-reset-password">Reset Password</button>
                        <button class="auth-btn auth-btn-ghost mt-2" type="button" id="btn-back-login">Kembali ke Login</button>
                    </form>

                    <div class="auth-message" id="auth-message"></div>
                </div>
            </div>
        `;
        document.body.appendChild(gate);
        state.authGateEl = gate;

        const hero = gate.querySelector('.auth-hero');
        const initMode = document.body.classList.contains('theme-light')
            ? 'light'
            : (document.body.classList.contains('theme-dark') ? 'dark' : 'default');
        if (hero) {
            hero.innerHTML = `
                <div class="auth-hero-frame">
                    <img class="auth-hero-artwork" src="${getAuthHeroArtwork()}" alt="Anime &amp; Waifu Vault Artwork" loading="eager" onerror="this.onerror=null; this.src='icons/icon.png';">
                    <div class="auth-hero-scrim" aria-hidden="true"></div>
                    <div class="auth-hero-overlay">
                        <div>
                            <div class="auth-hero-kicker">✨ Personal Archive</div>
                            <h2 class="auth-hero-title">Anime &amp; Waifu Vault</h2>
                        </div>
                        <p class="auth-hero-tagline" id="auth-hero-tagline">Ruang kurasi pribadi untuk koleksi anime &amp; waifu favoritmu.</p>
                    </div>
                </div>
            `;
        }

        window.addEventListener('awv-auth-artwork-changed', () => {
            const artImg = gate.querySelector('.auth-hero-artwork');
            if (artImg) {
                artImg.src = getAuthHeroArtwork();
            }
        });

        nativeFetch('api.php?action=get_auth_artwork', { cache: 'no-store' })
            .then(r => r.json())
            .then(res => {
                if (res && res.success && res.url) {
                    try {
                        if (res.is_default) localStorage.removeItem(AUTH_HERO_ART_KEY);
                        else localStorage.setItem(AUTH_HERO_ART_KEY, res.url);
                    } catch (e) {}
                    const artImg = gate.querySelector('.auth-hero-artwork');
                    if (artImg && artImg.getAttribute('src') !== res.url) {
                        artImg.src = res.url;
                    }
                }
            })
            .catch(() => {});

        const forms = gate.querySelector('.auth-forms');
        if (forms) {
            const topbar = document.createElement('div');
            topbar.className = 'auth-forms-topbar';
            topbar.innerHTML = `
                <div id="auth-theme-toggle-btn" class="lg-theme-switch" data-mode="${initMode}" role="radiogroup" aria-label="Pilih tema tampilan">
                    <div class="lg-theme-switch-thumb" aria-hidden="true"></div>
                    <button type="button" class="lg-theme-switch-opt ${initMode === 'default' ? 'is-active' : ''}" data-theme-pick="default" title="Tema Default" aria-label="Tema Default">✨</button>
                    <button type="button" class="lg-theme-switch-opt ${initMode === 'dark' ? 'is-active' : ''}" data-theme-pick="dark" title="Tema Dark" aria-label="Tema Dark">🌙</button>
                    <button type="button" class="lg-theme-switch-opt ${initMode === 'light' ? 'is-active' : ''}" data-theme-pick="light" title="Tema Light" aria-label="Tema Light">☀️</button>
                </div>
            `;
            const intro = document.createElement('div');
            intro.className = 'auth-forms-intro';
            intro.innerHTML = `
                <div class="auth-forms-title" id="auth-forms-title">Masuk ke Ruang Koleksi</div>
                <div class="auth-forms-copy" id="auth-forms-copy">Akses daftar anime &amp; karakter favoritmu di semua perangkat.</div>
            `;
            forms.insertBefore(intro, forms.firstChild);
            forms.insertBefore(topbar, forms.firstChild);
        }

        const authThemeBtn = gate.querySelector('#auth-theme-toggle-btn');
        const syncAuthSwitchUi = () => {
            if (!authThemeBtn) return;
            const curMode = document.body.classList.contains('theme-light')
                ? 'light'
                : (document.body.classList.contains('theme-dark') ? 'dark' : 'default');
            authThemeBtn.setAttribute('data-mode', curMode);
            authThemeBtn.querySelectorAll('.lg-theme-switch-opt').forEach((opt) => {
                const isMatch = opt.dataset.themePick === curMode;
                opt.classList.toggle('is-active', isMatch);
                opt.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
            });
        };

        if (authThemeBtn) {
            authThemeBtn.querySelectorAll('.lg-theme-switch-opt').forEach((opt) => {
                opt.addEventListener('click', () => {
                    const nextMode = opt.dataset.themePick || 'default';
                    if (typeof window.applyThemeMode === 'function') {
                        window.applyThemeMode(nextMode);
                    } else {
                        document.body.classList.remove('theme-default', 'theme-light', 'theme-dark');
                        document.body.classList.add('theme-' + nextMode);
                        try {
                            localStorage.setItem('awv_theme_mode', nextMode);
                        } catch (e) { }
                        window.dispatchEvent(new CustomEvent('awv-theme-changed', { detail: { mode: nextMode } }));
                    }
                    syncAuthSwitchUi();
                });
            });
            window.addEventListener('awv-theme-changed', syncAuthSwitchUi);
        }

        if (typeof window.initDraggableLiquidSwitcher === 'function') {
            if (authThemeBtn) window.initDraggableLiquidSwitcher(authThemeBtn);
            const authTabRowEl = gate.querySelector('#auth-tab-row');
            if (authTabRowEl) window.initDraggableLiquidSwitcher(authTabRowEl);
        }

        const toast = document.createElement('div');
        toast.id = 'vault-global-toast';
        toast.className = 'vault-toast';
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');
        document.body.appendChild(toast);
        state.toastEl = toast;

        const profileModal = document.createElement('div');
        profileModal.id = 'profile-settings-modal';
        profileModal.className = 'modal-overlay';
        profileModal.innerHTML = `
            <div class="modal-box max-w-lg" onclick="event.stopPropagation()">
                <h3 class="text-xl font-bold text-purple-200 mb-4" style="font-family: 'Nunito', sans-serif;">Pengaturan Profil</h3>
                <div class="flex gap-4 items-center mb-4">
                    <img id="profile-modal-preview" src="" alt="profile" class="w-20 h-20 rounded-full border border-white/20 object-cover cursor-pointer" onclick="if(this.src && !this.src.includes('dicebear')) openLightbox(this.src)">
                    <div class="flex-1"> 
                        <input id="profile-photo-input" type="file" accept="image/*" class="hidden">
                        <button id="btn-choose-profile-photo" class="btn-edit w-full py-2 text-xs font-bold">Edit Foto Profil</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-xs text-purple-200">Username</label>
                    <input id="profile-username-input" type="text" class="glass-input mt-1" placeholder="Username">
                </div>

                <div class="mb-3">
                    <label class="text-xs text-purple-200">Bio</label>
                    <textarea id="profile-bio-input" class="glass-input mt-1" rows="3" placeholder="Tulis bio kamu... (maks 10 kata)"></textarea>
                </div>
                <button id="btn-save-profile" class="btn-primary w-full py-2.5 rounded-xl text-sm">Simpan Profil</button>

                <hr class="my-4 border-white/10">

                <button id="btn-toggle-password-form" class="btn-edit w-full py-2.5 rounded-xl text-sm mb-2">Ubah Password</button>
                <div id="password-change-section" class="hidden overflow-hidden transition-all duration-300 ease-out max-h-0 opacity-0 -translate-y-1">
                    <div class="mb-3">
                        <label class="text-xs text-purple-200">Password Lama</label>
                        <input id="profile-current-password" type="password" class="glass-input mt-1" placeholder="Password lama">
                    </div>
                    <div class="mb-3">
                        <label class="text-xs text-purple-200">Password Baru</label>
                        <input id="profile-new-password" type="password" class="glass-input mt-1" placeholder="Password baru">
                    </div>
                    <button id="btn-reveal-profile-password" class="btn-edit w-full py-2 rounded-xl text-xs mb-2">Lihat Password (Biometri/PIN)</button>
                    <p id="profile-password-countdown" class="text-[11px] text-purple-200/80 -mt-1 mb-2 hidden"></p>
                    <button id="btn-change-password" class="btn-edit w-full py-2.5 rounded-xl text-sm mb-2">Ganti Password</button>
                </div>

                <hr class="my-4 border-white/10">

                <button id="btn-enable-biometric" class="btn-primary w-full py-2.5 rounded-xl text-sm mb-2">Aktifkan Biometri/PIN</button>
                <p class="text-xs text-purple-200/80 mb-2">Dukung PIN Laptop (Windows Hello) atau sensor Biometri HP.</p>
                <button id="btn-logout" class="btn-danger w-full py-2.5 rounded-xl text-sm">Logout</button>
                <p id="profile-settings-message" class="text-xs mt-2 text-purple-200/80"></p>
            </div>
        `;
        profileModal.addEventListener('click', (e) => {
            if (e.target.id === 'profile-settings-modal') {
                profileModal.classList.remove('open');
            }
        });
        document.body.appendChild(profileModal);
        state.profileModalEl = profileModal;

        const cropModal = document.createElement('div');
        cropModal.id = 'profile-crop-modal';
        cropModal.className = 'modal-overlay';
        cropModal.innerHTML = `
            <div class="modal-box max-w-2xl" onclick="event.stopPropagation()">
                <h3 class="text-lg font-bold text-white mb-4">Edit Foto Profil</h3>
                <div class="bg-black/40 rounded-xl overflow-hidden mb-4">
                    <img id="profile-crop-image" src="" alt="crop" style="max-width:100%;display:block;">
                </div>
                <div class="flex gap-2">
                    <button id="btn-cancel-profile-crop" class="flex-1 py-2 rounded-lg border border-white/10 text-gray-300">Batal</button>
                    <button id="btn-apply-profile-crop" class="flex-1 btn-primary py-2 rounded-lg">Gunakan Foto</button>
                </div>
            </div>
        `;
        cropModal.addEventListener('click', (e) => {
            if (e.target.id === 'profile-crop-modal') {
                closeProfileCrop();
            }
        });
        document.body.appendChild(cropModal);
    }

    function placeProfileButton() {
        const brandRow = document.getElementById('navbar-brand-row');
        const titleEl = document.getElementById('navbar-title');
        const btn = document.getElementById('nav-profile-btn');
        if (!brandRow || !titleEl || !btn) return;
        if (btn.nextElementSibling !== titleEl) {
            brandRow.insertBefore(btn, titleEl);
        }
    }

    function ensureNavbarProfileButton() {
        const brandRow = document.getElementById('navbar-brand-row');
        if (!brandRow) return;

        const legacyLogo = document.getElementById('navbar-logo');
        if (legacyLogo) legacyLogo.remove();

        let btn = document.getElementById('nav-profile-btn');
        if (!btn) {
            btn = document.createElement('button');
            btn.id = 'nav-profile-btn';
            btn.className = 'profile-nav-btn';
            btn.title = 'Profil';
            btn.innerHTML = '<img id="nav-profile-img" src="' + avatarFallback('vault-user') + '" alt="profile">';
            btn.addEventListener('click', () => openProfileModal());
            brandRow.prepend(btn);
        }

        placeProfileButton();
    }

    function setAuthMessage(msg, ok = false) {
        const el = document.getElementById('auth-message');
        if (!el) return;
        el.classList.toggle('is-ok', !!ok && !!msg);
        el.classList.toggle('is-err', !ok && !!msg);
        el.style.color = '';
        el.textContent = msg || '';
    }

    function showGlobalToast(message) {
        if (!state.toastEl || !message) return;
        state.toastEl.textContent = message;
        state.toastEl.classList.add('open');

        if (state.toastHideTimer) {
            clearTimeout(state.toastHideTimer);
        }
        state.toastHideTimer = setTimeout(() => {
            if (state.toastEl) {
                state.toastEl.classList.remove('open');
            }
        }, 4200);
    }

    function setProfileMessage(msg, ok = false) {
        const el = document.getElementById('profile-settings-message');
        if (!el) return;
        el.classList.toggle('is-ok', !!ok && !!msg);
        el.classList.toggle('is-err', !ok && !!msg);
        el.style.color = '';
        el.textContent = msg || '';
    }

    function setForgotTokenMessage(msg) {
        const el = document.getElementById('forgot-token-display');
        if (!el) return;
        el.textContent = msg || '';
    }

    function updateRevealButtonLabel() {
        const revealBtn = document.getElementById('btn-reveal-profile-password');
        if (!revealBtn) return;

        if (state.profilePasswordsVisible) {
            revealBtn.textContent = 'Sembunyikan Password';
            return;
        }

        if (Date.now() < state.profilePasswordUnlockedUntil) {
            revealBtn.textContent = 'Lihat Password (Akses 30 detik aktif)';
            return;
        }

        revealBtn.textContent = 'Lihat Password (Biometri/PIN)';
    }

    function setProfilePasswordInputsVisible(isVisible) {
        const current = document.getElementById('profile-current-password');
        const next = document.getElementById('profile-new-password');

        if (current) current.type = isVisible ? 'text' : 'password';
        if (next) next.type = isVisible ? 'text' : 'password';

        state.profilePasswordsVisible = isVisible;
        updateRevealButtonLabel();
    }

    function updateProfilePasswordCountdownLabel() {
        const el = document.getElementById('profile-password-countdown');
        if (!el) return;

        const remainingMs = state.profilePasswordUnlockedUntil - Date.now();
        if (remainingMs <= 0) {
            el.textContent = '';
            el.classList.add('hidden');
            return;
        }

        const remainingSec = Math.ceil(remainingMs / 1000);
        el.textContent = 'Akses lihat password tersisa ' + remainingSec + ' detik';
        el.classList.remove('hidden');
    }

    function startProfilePasswordCountdown() {
        if (state.profilePasswordCountdownTimer) {
            clearInterval(state.profilePasswordCountdownTimer);
            state.profilePasswordCountdownTimer = null;
        }

        updateProfilePasswordCountdownLabel();
        if (Date.now() >= state.profilePasswordUnlockedUntil) {
            return;
        }

        state.profilePasswordCountdownTimer = setInterval(() => {
            if (Date.now() >= state.profilePasswordUnlockedUntil) {
                if (state.profilePasswordCountdownTimer) {
                    clearInterval(state.profilePasswordCountdownTimer);
                    state.profilePasswordCountdownTimer = null;
                }
            }
            updateProfilePasswordCountdownLabel();
        }, 250);
    }

    function clearProfilePasswordRevealTimer() {
        if (state.profilePasswordRevealTimer) {
            clearTimeout(state.profilePasswordRevealTimer);
            state.profilePasswordRevealTimer = null;
        }
        if (state.profilePasswordCountdownTimer) {
            clearInterval(state.profilePasswordCountdownTimer);
            state.profilePasswordCountdownTimer = null;
        }
        state.profilePasswordUnlockedUntil = 0;
        updateRevealButtonLabel();
        updateProfilePasswordCountdownLabel();
    }

    async function beginProfilePasswordPressReveal() {
        if (state.profilePasswordVerifying) return;

        if (state.profilePasswordsVisible) {
            setProfilePasswordInputsVisible(false);
            return;
        }

        if (!state.hasBiometric) {
            setProfileMessage('Aktifkan Biometri/PIN terlebih dahulu untuk melihat password.');
            return;
        }

        if (Date.now() >= state.profilePasswordUnlockedUntil) {
            state.profilePasswordVerifying = true;
            const verified = await verifyBiometricForSensitiveAction();
            state.profilePasswordVerifying = false;
            if (!verified) {
                setProfileMessage('Verifikasi Biometri/PIN diperlukan untuk melihat password.');
                return;
            }

            state.profilePasswordUnlockedUntil = Date.now() + 30000;
            if (state.profilePasswordRevealTimer) {
                clearTimeout(state.profilePasswordRevealTimer);
            }
            state.profilePasswordRevealTimer = setTimeout(() => {
                state.profilePasswordUnlockedUntil = 0;
                state.profilePasswordRevealTimer = null;
                setProfilePasswordInputsVisible(false);
                updateProfilePasswordCountdownLabel();
            }, 30000);
            setProfileMessage('Akses lihat password aktif 30 detik.', true);
            startProfilePasswordCountdown();
            updateRevealButtonLabel();

            setProfilePasswordInputsVisible(true);
            return;
        }

        setProfilePasswordInputsVisible(true);
    }

    function lockAppContent() {
        if (state.appMainEl) {
            state.appMainEl.classList.add('opacity-0', 'pointer-events-none');
            state.appMainEl.setAttribute('aria-hidden', 'true');
        }
    }

    function unlockAppContent() {
        if (state.appMainEl) {
            state.appMainEl.classList.remove('opacity-0', 'pointer-events-none');
            state.appMainEl.removeAttribute('aria-hidden');
        }
    }

    function hideInitLoader() {
        if (!state.appInitLoaderEl) return;
        state.appInitLoaderEl.classList.add('opacity-0', 'pointer-events-none');
        setTimeout(() => {
            if (state.appInitLoaderEl) state.appInitLoaderEl.classList.add('hidden');
        }, 350);
    }

    function showAuthGate(force = false, customMessage = '') {
        if (!state.authGateEl) return;
        state.authGateEl.classList.add('open');
        lockAppContent();
        document.body.classList.add('auth-locked');
        if (customMessage) {
            setAuthMessage(customMessage);
        } else if (force) {
            setAuthMessage('Session habis. Silakan login lagi.');
        }
    }

    function hideAuthGate() {
        if (!state.authGateEl) return;
        state.authGateEl.classList.remove('open');
        unlockAppContent();
        document.body.classList.remove('auth-locked');
        setAuthMessage('');
    }

    let authSwitchTimer = null;
    function triggerAuthCardReaction(targetForm, direction, texts) {
        const glass = state.authGateEl ? state.authGateEl.querySelector('.auth-glass') : null;
        const titleEl = document.getElementById('auth-forms-title');
        const copyEl = document.getElementById('auth-forms-copy');
        const taglineEl = document.getElementById('auth-hero-tagline');

        if (glass) {
            glass.classList.remove('is-switching');
            void glass.offsetWidth;
            glass.classList.add('is-switching');
            if (authSwitchTimer) clearTimeout(authSwitchTimer);
            authSwitchTimer = setTimeout(() => {
                glass.classList.remove('is-switching');
                authSwitchTimer = null;
            }, 460);
        }

        [titleEl, copyEl, taglineEl].forEach((el) => {
            if (!el) return;
            el.classList.remove('auth-text-swap');
            void el.offsetWidth;
            el.classList.add('auth-text-swap');
        });

        if (titleEl && texts.title) titleEl.textContent = texts.title;
        if (copyEl && texts.copy) copyEl.textContent = texts.copy;
        if (taglineEl && texts.tagline) taglineEl.textContent = texts.tagline;

        if (targetForm) {
            targetForm.classList.remove('auth-form-enter-right', 'auth-form-enter-left');
            void targetForm.offsetWidth;
            targetForm.classList.add(direction === 'left' ? 'auth-form-enter-left' : 'auth-form-enter-right');
        }
    }

    function switchAuthTab(tab) {
        const loginTab = document.getElementById('auth-tab-login');
        const signupTab = document.getElementById('auth-tab-signup');
        const tabRow = document.getElementById('auth-tab-row');
        const loginForm = document.getElementById('form-login');
        const signupForm = document.getElementById('form-signup');
        const forgotForm = document.getElementById('form-forgot');

        loginTab.classList.toggle('active', tab === 'login');
        signupTab.classList.toggle('active', tab === 'signup');
        if (tabRow) tabRow.setAttribute('data-active-tab', tab);

        loginForm.classList.toggle('hidden-auth', tab !== 'login');
        signupForm.classList.toggle('hidden-auth', tab !== 'signup');
        forgotForm.classList.add('hidden-auth');

        const isSignup = tab === 'signup';
        triggerAuthCardReaction(
            isSignup ? signupForm : loginForm,
            isSignup ? 'right' : 'left',
            isSignup
                ? {
                    title: 'Buat Akun Baru',
                    copy: 'Daftar untuk mulai menyimpan koleksi anime & waifu.',
                    tagline: 'Buat ruang arsip pribadimu dan sinkronkan di semua perangkat.'
                }
                : {
                    title: 'Masuk ke Ruang Koleksi',
                    copy: 'Akses daftar anime & karakter favoritmu di semua perangkat.',
                    tagline: 'Ruang kurasi pribadi untuk koleksi anime & waifu favoritmu.'
                }
        );

        setForgotTokenMessage('');
        setAuthMessage('');
    }

    function updateProfileUi() {
        const img = document.getElementById('nav-profile-img');
        const modalImg = document.getElementById('profile-modal-preview');
        const usernameInput = document.getElementById('profile-username-input');
        const bioInput = document.getElementById('profile-bio-input');
        const biometricBtn = document.getElementById('btn-enable-biometric');
        const dashboardUsername = document.getElementById('dashboard-user-name') || document.getElementById('dashboard-username');

        const profileImg = (state.user && state.user.profile_pict) || avatarFallback(state.user ? state.user.username : 'vault-user');

        if (img) img.src = profileImg;
        if (modalImg) modalImg.src = profileImg;
        if (usernameInput) usernameInput.value = (state.user && state.user.username) || '';
        if (bioInput) bioInput.value = (state.user && state.user.bio) || '';
        if (biometricBtn) biometricBtn.textContent = state.hasBiometric ? 'Perbarui Biometri/PIN' : 'Aktifkan Biometri/PIN';
        if (dashboardUsername) {
            dashboardUsername.textContent = (state.user && state.user.username) ? state.user.username : 'Guest';
        }
    }

    async function refreshSession() {
        try {
            const res = await nativeFetch('api.php?action=session_status', {
                credentials: 'same-origin',
                cache: 'no-store'
            });
            const data = await res.json();
            if (data && data.authenticated) {
                state.user = data.user;
                state.hasBiometric = !!data.has_biometric;
                updateProfileUi();
                hideAuthGate();
                window.dispatchEvent(new CustomEvent('vault-authenticated'));
            } else {
                state.user = null;
                state.hasBiometric = false;
                updateProfileUi();
                const reason = data && data.reason ? String(data.reason) : '';
                if (reason === 'password_changed') {
                    const msg = (data && data.message) ? data.message : 'Password akun telah diganti. Silakan login ulang.';
                    showAuthGate(false, msg);
                    showGlobalToast(msg);
                } else {
                    showAuthGate();
                }
            }
        } catch (e) {
            state.user = null;
            state.hasBiometric = false;
            updateProfileUi();
            showAuthGate();
        } finally {
            hideInitLoader();
        }
    }

    async function handleLoginSubmit(e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        const res = await fetch('api.php?action=login', { method: 'POST', body: fd });
        const data = await res.json();
        if (!data.success) {
            setAuthMessage(data.message || 'Login gagal');
            return;
        }
        setAuthMessage('Login berhasil', true);
        await refreshSession();
    }

    async function handleSignupSubmit(e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        const res = await fetch('api.php?action=signup', { method: 'POST', body: fd });
        const data = await res.json();
        if (!data.success) {
            setAuthMessage(data.message || 'Signup gagal');
            return;
        }
        setAuthMessage('Akun berhasil dibuat', true);
        await refreshSession();
    }

    async function handleForgotSubmit(e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        const res = await fetch('api.php?action=forgot_password', { method: 'POST', body: fd });
        const data = await res.json();
        if (data && data.reset_token) {
            const tokenInput = e.target.querySelector('input[name="token"]');
            if (tokenInput) tokenInput.value = String(data.reset_token).toUpperCase();
            setForgotTokenMessage('Token Reset Kamu: ' + data.reset_token);
        } else {
            setForgotTokenMessage('');
        }
        setAuthMessage(data.message || 'Cek email/token reset', true);
    }

    async function handleResetPassword() {
        const form = document.getElementById('form-forgot');
        const fd = new FormData();
        const rawToken = form.querySelector('input[name="token"]').value || '';
        const cleanToken = String(rawToken).toUpperCase().replace(/[^A-Z0-9]/g, '').trim();
        form.querySelector('input[name="token"]').value = cleanToken;
        fd.append('token', cleanToken);
        fd.append('new_password', form.querySelector('input[name="new_password"]').value || '');
        const res = await fetch('api.php?action=reset_password', { method: 'POST', body: fd });
        const data = await res.json();
        setAuthMessage(data.message || (data.success ? 'Reset berhasil' : 'Reset gagal'), !!data.success);
    }

    function initPasswordVisibilityToggles() {
        function getEyeIconSvg(isVisible) {
            if (isVisible) {
                // Open eye icon
                return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
            }
            // Closed eye icon
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.92 10.92 0 0 1 12 19c-7 0-11-7-11-7a21.77 21.77 0 0 1 5.06-5.94"></path><path d="M9.9 4.24A10.84 10.84 0 0 1 12 4c7 0 11 8 11 8a21.8 21.8 0 0 1-3.22 4.62"></path><path d="M1 1l22 22"></path></svg>';
        }

        function syncEyeButton(btn, input) {
            const isVisible = input.type === 'text';
            btn.innerHTML = getEyeIconSvg(isVisible);
            btn.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
        }

        document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const inputId = btn.getAttribute('data-toggle-password');
                const input = inputId ? document.getElementById(inputId) : null;
                if (!input) return;

                const nextType = input.type === 'password' ? 'text' : 'password';
                input.type = nextType;
                syncEyeButton(btn, input);
            });

            const inputId = btn.getAttribute('data-toggle-password');
            const input = inputId ? document.getElementById(inputId) : null;
            if (input) syncEyeButton(btn, input);
        });
    }

    function strToBuf(str) {
        return new TextEncoder().encode(str);
    }

    function bufToB64url(buf) {
        const bytes = new Uint8Array(buf);
        let binary = '';
        for (let i = 0; i < bytes.byteLength; i++) binary += String.fromCharCode(bytes[i]);
        return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }

    function b64urlToBuf(base64url) {
        const pad = '='.repeat((4 - (base64url.length % 4)) % 4);
        const base64 = (base64url + pad).replace(/-/g, '+').replace(/_/g, '/');
        const binary = atob(base64);
        const bytes = new Uint8Array(binary.length);
        for (let i = 0; i < binary.length; i++) {
            bytes[i] = binary.charCodeAt(i);
        }
        return bytes;
    }

    function getWebAuthnUnavailableReason() {
        if (window.isSecureContext === false) {
            return 'WebAuthn butuh secure context (HTTPS).';
        }
        if (!window.PublicKeyCredential) {
            return 'PublicKeyCredential API tidak tersedia di browser ini.';
        }
        return 'WebAuthn tidak tersedia karena kebijakan browser/perangkat.';
    }

    async function doBiometricLogin() {
        if (!window.PublicKeyCredential) {
            const reason = getWebAuthnUnavailableReason();
            console.error('[WebAuthn] doBiometricLogin unavailable:', {
                reason,
                isSecureContext: window.isSecureContext,
                hostname: window.location.hostname,
                origin: window.location.origin
            });
            setAuthMessage('Perangkat/browser tidak mendukung WebAuthn. Buka via HTTPS.');
            return;
        }

        try {
            const identifierEl = document.querySelector('#form-login input[name="identifier"]');
            const email = String(identifierEl ? identifierEl.value : '').trim().toLowerCase();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                setAuthMessage('Untuk login biometrik, isi Email akun yang valid dulu.');
                return;
            }

            const beginRes = await fetch('api.php?action=webauthn_begin_login&email=' + encodeURIComponent(email));
            const begin = await beginRes.json();
            if (!begin.success) {
                setAuthMessage(begin.message || 'Gagal memulai biometric login');
                return;
            }

            const allowCredentials = Array.isArray(begin.allow_credentials)
                ? begin.allow_credentials
                    .map((item) => {
                        if (!item || !item.id) return null;
                        return {
                            type: 'public-key',
                            id: b64urlToBuf(String(item.id)),
                            transports: Array.isArray(item.transports) ? item.transports : undefined
                        };
                    })
                    .filter(Boolean)
                : [];

            const assertion = await navigator.credentials.get({
                publicKey: {
                    challenge: b64urlToBuf(begin.challenge),
                    // preferred allows Windows/Mac to offer device PIN fallback.
                    userVerification: 'preferred',
                    rpId: WEBAUTHN_RP_ID,
                    ...(allowCredentials.length ? { allowCredentials } : {})
                }
            });

            if (!assertion) {
                setAuthMessage('Biometric login dibatalkan');
                return;
            }

            const payload = {
                credentialId: assertion.id,
                challenge: begin.challenge
            };

            const finishRes = await fetch('api.php?action=webauthn_finish_login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const finish = await finishRes.json();
            if (!finish.success) {
                setAuthMessage(finish.message || 'Biometric login gagal');
                return;
            }

            setAuthMessage('Login biometrik berhasil', true);
            await refreshSession();
        } catch (e) {
            console.error('[WebAuthn] doBiometricLogin runtime failure:', {
                error: e,
                isSecureContext: window.isSecureContext,
                hostname: window.location.hostname,
                origin: window.location.origin,
                rpId: WEBAUTHN_RP_ID
            });
            setAuthMessage('Gagal memproses WebAuthn. Cek console untuk detail.');
        }
    }

    async function enableBiometric() {
        if (!window.PublicKeyCredential) {
            const reason = getWebAuthnUnavailableReason();
            console.error('[WebAuthn] enableBiometric unavailable:', {
                reason,
                isSecureContext: window.isSecureContext,
                hostname: window.location.hostname,
                origin: window.location.origin
            });
            setProfileMessage('Perangkat/browser tidak mendukung WebAuthn. Buka via HTTPS.');
            return;
        }

        try {
            const beginRes = await fetch('api.php?action=webauthn_begin_register');
            const begin = await beginRes.json();
            if (!begin.success) {
                setProfileMessage(begin.message || 'Gagal memulai registrasi biometrik');
                return;
            }

            const userIdBytes = strToBuf(begin.user.id);
            const credential = await navigator.credentials.create({
                publicKey: {
                    challenge: b64urlToBuf(begin.challenge),
                    rp: {
                        name: 'Anime & Waifu Vault',
                        id: WEBAUTHN_RP_ID
                    },
                    user: {
                        id: userIdBytes,
                        name: begin.user.name,
                        displayName: begin.user.displayName
                    },
                    pubKeyCredParams: [
                        { type: 'public-key', alg: -7 },
                        { type: 'public-key', alg: -257 }
                    ],
                    authenticatorSelection: {
                        // preferred allows device PIN when biometric is unavailable.
                        userVerification: 'preferred',
                        residentKey: 'preferred'
                    },
                    timeout: 60000,
                    attestation: 'none'
                }
            });

            if (!credential) {
                setProfileMessage('Registrasi biometrik dibatalkan');
                return;
            }

            const transports = credential.response.getTransports ? credential.response.getTransports() : [];
            const publicKey = credential.response.getPublicKey ? bufToB64url(credential.response.getPublicKey()) : '';

            const finishRes = await fetch('api.php?action=webauthn_finish_register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    challenge: begin.challenge,
                    credentialId: credential.id,
                    publicKey,
                    signCount: 0,
                    transports
                })
            });

            const finish = await finishRes.json();
            if (!finish.success) {
                setProfileMessage(finish.message || 'Gagal menyimpan credential biometrik');
                return;
            }

            state.hasBiometric = true;
            updateProfileUi();
            setProfileMessage('Biometri/PIN berhasil diaktifkan', true);
        } catch (e) {
            console.error('[WebAuthn] enableBiometric runtime failure:', {
                error: e,
                isSecureContext: window.isSecureContext,
                hostname: window.location.hostname,
                origin: window.location.origin,
                rpId: WEBAUTHN_RP_ID
            });
            setProfileMessage('Gagal registrasi WebAuthn. Cek console untuk detail.');
        }
    }

    function openProfileModal() {
        if (!state.user) {
            showAuthGate();
            return;
        }
        setProfileMessage('');
        setPasswordSectionVisible(false);
        const toggleBtn = document.getElementById('btn-toggle-password-form');
        if (toggleBtn) toggleBtn.textContent = 'Ubah Password';
        const currentPassEl = document.getElementById('profile-current-password');
        const newPassEl = document.getElementById('profile-new-password');
        if (currentPassEl) currentPassEl.value = '';
        if (newPassEl) newPassEl.value = '';
        clearProfilePasswordRevealTimer();
        setProfilePasswordInputsVisible(false);
        updateRevealButtonLabel();
        updateProfileUi();
        state.profileModalEl.classList.add('open');
    }

    function setPasswordSectionVisible(show) {
        const section = document.getElementById('password-change-section');
        if (!section) return;

        if (section._hideTimer) {
            clearTimeout(section._hideTimer);
            section._hideTimer = null;
        }

        if (show) {
            section.classList.remove('hidden');
            requestAnimationFrame(() => {
                section.classList.remove('opacity-0', '-translate-y-1');
                section.classList.add('opacity-100', 'translate-y-0');
                section.style.overflow = 'hidden';
                section.style.maxHeight = '0px';

                requestAnimationFrame(() => {
                    section.style.maxHeight = section.scrollHeight + 'px';
                });

                const onExpandDone = (event) => {
                    if (event.propertyName !== 'max-height') return;
                    section.style.maxHeight = 'none';
                    section.style.overflow = 'visible';
                    section.removeEventListener('transitionend', onExpandDone);
                };
                section.addEventListener('transitionend', onExpandDone);
            });
            return;
        }

        clearProfilePasswordRevealTimer();
        setProfilePasswordInputsVisible(false);
        if (section.style.maxHeight === 'none') {
            section.style.maxHeight = section.scrollHeight + 'px';
        }
        section.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            section.classList.remove('opacity-100', 'translate-y-0');
            section.classList.add('opacity-0', '-translate-y-1');
            section.style.maxHeight = '0px';
        });

        section._hideTimer = setTimeout(() => {
            if (section.style.maxHeight === '0px') {
                section.classList.add('hidden');
            }
            section._hideTimer = null;
        }, 320);
    }

    async function saveProfile() {
        const bioValue = document.getElementById('profile-bio-input').value || '';
        if (countWords(bioValue) > 10) {
            setProfileMessage('Bio maksimal 10 kata.');
            return;
        }

        const fd = new FormData();
        fd.append('username', document.getElementById('profile-username-input').value || '');
        fd.append('bio', bioValue);
        if (state.pendingProfileDataUrl) {
            fd.append('profile_pict_data_url', state.pendingProfileDataUrl);
        }

        const res = await fetch('api.php?action=update_profile', { method: 'POST', body: fd });
        const data = await res.json();
        if (!data.success) {
            setProfileMessage(data.message || 'Gagal update profil');
            return;
        }

        state.user = data.user;
        state.pendingProfileDataUrl = '';
        updateProfileUi();
        setProfileMessage('Profil berhasil disimpan', true);
    }

    async function changePassword() {
        const currentPassword = document.getElementById('profile-current-password').value || '';
        const newPassword = document.getElementById('profile-new-password').value || '';

        if (!currentPassword || !newPassword) {
            setProfileMessage('Isi password lama dan password baru terlebih dahulu.');
            return;
        }

        if (!state.hasBiometric) {
            setProfileMessage('Aktifkan Biometri/PIN terlebih dahulu sebelum ganti password.');
            return;
        }

        const verified = await verifyBiometricForSensitiveAction();
        if (!verified) {
            setProfileMessage('Verifikasi Biometri/PIN diperlukan untuk ganti password.');
            return;
        }

        const fd = new FormData();
        fd.append('current_password', currentPassword);
        fd.append('new_password', newPassword);

        const res = await fetch('api.php?action=change_password', { method: 'POST', body: fd });
        const data = await res.json();
        setProfileMessage(data.message || (data.success ? 'Password berhasil diganti' : 'Gagal ganti password'), !!data.success);

        if (data.success) {
            document.getElementById('profile-current-password').value = '';
            document.getElementById('profile-new-password').value = '';
            clearProfilePasswordRevealTimer();
            setProfilePasswordInputsVisible(false);
            setPasswordSectionVisible(false);
            const toggleBtn = document.getElementById('btn-toggle-password-form');
            if (toggleBtn) toggleBtn.textContent = 'Ubah Password';
        }
    }

    async function verifyBiometricForSensitiveAction() {
        if (!window.PublicKeyCredential) return false;

        try {
            const beginRes = await fetch('api.php?action=webauthn_begin_login');
            const begin = await beginRes.json();
            if (!begin.success) return false;

            const assertion = await navigator.credentials.get({
                publicKey: {
                    challenge: b64urlToBuf(begin.challenge),
                    // preferred enables PIN fallback on Windows Hello/macOS.
                    userVerification: 'preferred',
                    rpId: WEBAUTHN_RP_ID
                }
            });

            if (!assertion) return false;

            const finishRes = await fetch('api.php?action=webauthn_finish_login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    credentialId: assertion.id,
                    challenge: begin.challenge
                })
            });
            const finish = await finishRes.json();
            return !!finish.success;
        } catch (e) {
            console.error('[WebAuthn] verifyBiometricForSensitiveAction failed:', e);
            return false;
        }
    }

    async function doLogout() {
        await fetch('api.php?action=logout');
        document.querySelectorAll('form').forEach(form => form.reset());
        clearProfilePasswordRevealTimer();
        setProfilePasswordInputsVisible(false);
        state.user = null;
        state.hasBiometric = false;
        updateProfileUi();
        if (state.profileModalEl) state.profileModalEl.classList.remove('open');
        showAuthGate();
    }

    function startProfileCrop(file) {
        if (!window.Cropper) {
            setProfileMessage('Cropper.js tidak tersedia, upload langsung dipakai.');
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const cropImg = document.getElementById('profile-crop-image');
            cropImg.src = e.target.result;
            document.getElementById('profile-crop-modal').classList.add('open');

            if (state.cropper) state.cropper.destroy();
            state.cropper = new Cropper(cropImg, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.9,
                background: false
            });
        };
        reader.readAsDataURL(file);
    }

    function closeProfileCrop() {
        document.getElementById('profile-crop-modal').classList.remove('open');
        if (state.cropper) {
            state.cropper.destroy();
            state.cropper = null;
        }
    }

    function applyProfileCrop() {
        if (!state.cropper) return;

        const canvas = state.cropper.getCroppedCanvas({ width: 512, height: 512 });
        state.pendingProfileDataUrl = canvas.toDataURL('image/png');
        const modalImg = document.getElementById('profile-modal-preview');
        modalImg.src = state.pendingProfileDataUrl;
        closeProfileCrop();
        setProfileMessage('Foto siap disimpan. Klik "Simpan Profil". ', true);
    }

    function bindEvents() {
        document.getElementById('auth-tab-login').addEventListener('click', () => switchAuthTab('login'));
        document.getElementById('auth-tab-signup').addEventListener('click', () => switchAuthTab('signup'));

        document.getElementById('form-login').addEventListener('submit', handleLoginSubmit);
        document.getElementById('form-signup').addEventListener('submit', handleSignupSubmit);
        document.getElementById('form-forgot').addEventListener('submit', handleForgotSubmit);

        document.getElementById('btn-open-forgot').addEventListener('click', () => {
            const forgotForm = document.getElementById('form-forgot');
            document.getElementById('form-login').classList.add('hidden-auth');
            document.getElementById('form-signup').classList.add('hidden-auth');
            forgotForm.classList.remove('hidden-auth');
            const tabRow = document.getElementById('auth-tab-row');
            if (tabRow) tabRow.setAttribute('data-active-tab', 'forgot');
            triggerAuthCardReaction(forgotForm, 'right', {
                title: 'Reset Password',
                copy: 'Masukkan email akun untuk membuat token reset password.',
                tagline: 'Pulihkan akses akunmu dengan cepat dan aman.'
            });
            setForgotTokenMessage('');
            setAuthMessage('');
        });

        document.getElementById('btn-toggle-password-form').addEventListener('click', () => {
            const section = document.getElementById('password-change-section');
            if (!section) return;
            const nextOpen = section.classList.contains('hidden');
            setPasswordSectionVisible(nextOpen);
            const toggleBtn = document.getElementById('btn-toggle-password-form');
            if (toggleBtn) toggleBtn.textContent = nextOpen ? 'Tutup Form Password' : 'Ubah Password';
            setProfileMessage('');
        });

        document.getElementById('btn-back-login').addEventListener('click', () => switchAuthTab('login'));
        document.getElementById('btn-reset-password').addEventListener('click', handleResetPassword);
        document.getElementById('btn-biometric-login').addEventListener('click', doBiometricLogin);

        document.getElementById('btn-save-profile').addEventListener('click', saveProfile);
        document.getElementById('btn-change-password').addEventListener('click', changePassword);
        const revealBtn = document.getElementById('btn-reveal-profile-password');
        if (revealBtn) {
            revealBtn.addEventListener('click', (e) => {
                e.preventDefault();
                beginProfilePasswordPressReveal();
            });
        }
        document.getElementById('btn-enable-biometric').addEventListener('click', enableBiometric);
        document.getElementById('btn-logout').addEventListener('click', doLogout);

        document.getElementById('btn-choose-profile-photo').addEventListener('click', () => {
            document.getElementById('profile-photo-input').click();
        });

        document.getElementById('profile-photo-input').addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            startProfileCrop(file);
        });

        document.getElementById('btn-cancel-profile-crop').addEventListener('click', closeProfileCrop);
        document.getElementById('btn-apply-profile-crop').addEventListener('click', applyProfileCrop);

        window.addEventListener('vault-open-profile', openProfileModal);
        window.addEventListener('vault-force-session-refresh', () => {
            refreshSession();
        });
    }

    async function init() {
        addStyles();
        injectAuthHtml();
        state.appMainEl = document.getElementById('app-main');
        state.appInitLoaderEl = document.getElementById('app-init-loader');
        lockAppContent();
        ensureNavbarProfileButton();
        await refreshSession();
        initPasswordVisibilityToggles();
        bindEvents();

        window.addEventListener('resize', placeProfileButton);
    }

    document.addEventListener('DOMContentLoaded', init);
})();
