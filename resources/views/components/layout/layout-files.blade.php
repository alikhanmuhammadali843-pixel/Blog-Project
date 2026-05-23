<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Exposure Hub &middot; Modern Editorial Platform</title>

    {{-- AUTOMATED SEO INJECTION POINT --}}
    @yield('seo_schema')

    <style>
        /* ---------- RESET & BASE: Medium-inspired calm foundations ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            height: 100%;
            background-color: #FFFFFF;
        }

        body {
            height: 100%;
            font-family: 'Charter', 'Georgia', 'Times New Roman', serif;
            background-color: #FFFFFF;
            color: #1A1A1A;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ---------- LAYOUT WRAPPER: two-column grid, fixed sidebar + scrollable content ---------- */
        .app-layout {
            display: flex;
            width: 100%;
            min-height: 100vh;
            background-color: #FFFFFF;
        }

        /* Mobile Menu Toggle Button */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 100;
            padding: 0.5rem;
            background: #FFFFFF;
            border: 1px solid #EAEAEA;
            border-radius: 8px;
            cursor: pointer;
        }

        /* ========== LEFT SIDEBAR (FIXED) ========== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 280px;
            background-color: #FFFFFF;
            border-right: 1px solid #F0F0F0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2rem 1.5rem 2rem 2rem;
            z-index: 20;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        /* Custom scrollbar for sidebar (quiet) */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #F5F5F5;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #E0E0E0;
            border-radius: 8px;
        }

        /* LOGO area — bold elegant text, premium editorial */
        .logo {
            margin-bottom: 2rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #F0F0F0;
        }

        .logo-text {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 650;
            font-size: 1.6rem;
            letter-spacing: -0.4px;
            color: #1A1A1A;
            text-decoration: none;
            line-height: 1.2;
            display: inline-block;
            background: transparent;
        }

        .logo-text:hover {
            color: #000000;
            transition: color 0.2s ease;
        }

        .logo-badge {
            font-family: 'Inter', sans-serif;
            font-size: 0.7rem;
            font-weight: 400;
            color: #8A8A8A;
            margin-top: 6px;
            letter-spacing: 0.2px;
        }

        /* SEARCH SECTION */
        .sidebar-search {
            margin-bottom: 1.8rem;
            width: 100%;
        }

        .sidebar-search .search-input {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.85rem;
            padding: 0.65rem 1rem 0.65rem 2.5rem;
            width: 100%;
            border: 1px solid #EAEAEA;
            border-radius: 40px;
            background-color: #FAFAFA;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23999999' stroke-width='1.5' width='18' height='18'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z' /%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: 1rem center;
            background-size: 1rem;
            transition: all 0.2s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            color: #1A1A1A;
            font-weight: 400;
            letter-spacing: -0.2px;
        }

        .sidebar-search .search-input:focus {
            outline: none;
            border-color: #CDCDCD;
            background-color: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.02);
            width: 100%;
        }

        .sidebar-search .search-input::placeholder {
            color: #ABABAB;
            font-weight: 400;
        }

        /* ADMIN BUTTON */
        .sidebar-admin {
            margin-bottom: 2rem;
            width: 100%;
        }

        .admin-btn-sidebar {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.6rem 1rem;
            border-radius: 40px;
            background-color: #FFFFFF;
            border: 1px solid #E2E2E2;
            color: #2C2C2C;
            cursor: pointer;
            transition: all 0.2s ease;
            letter-spacing: -0.2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1rem;
            text-decoration: none;
            width: 80%;
            backdrop-filter: blur(4px);
        }

        .admin-btn-sidebar svg {
            opacity: 0.7;
            transition: opacity 0.2s;
            flex-shrink: 0;
        }

        .admin-btn-sidebar:hover {
            background-color: #F5F5F5;
            border-color: #CECECE;
            color: #000000;
            transform: translateY(-1px);
        }

        .admin-btn-sidebar:active {
            transform: scale(0.97);
        }

        /* Navigation wrapper */
        .nav-links {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            margin-top: 0.25rem;
        }

        /* Navigation items */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.65rem 0.75rem;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 450;
            font-size: 0.95rem;
            color: #2C2C2C;
            text-decoration: none;
            transition: all 0.2s ease;
            border-radius: 28px;
            letter-spacing: -0.2px;
        }

        .nav-item svg {
            flex-shrink: 0;
            opacity: 0.7;
            transition: opacity 0.2s, transform 0.1s;
        }

        .nav-item:hover {
            color: #000000;
            background-color: #F8F8F8;
            transform: translateX(2px);
        }

        .nav-item:hover svg {
            opacity: 0.95;
        }

        .nav-item:active {
            transform: scale(0.98);
        }

        /* Bottom utility links */
        .bottom-utilities {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #F0F0F0;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .util-link {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            font-weight: 430;
            color: #6B6B6B;
            text-decoration: none;
            padding: 0.6rem 0.75rem;
            transition: all 0.2s;
            letter-spacing: -0.2px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 28px;
        }

        .util-link svg {
            opacity: 0.6;
            flex-shrink: 0;
        }

        .util-link:hover {
            color: #1A1A1A;
            background-color: #F8F8F8;
        }

        /* ========== MAIN SCROLLABLE CONTENT AREA ========== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            background-color: #FFFFFF;
            min-height: 100vh;
            width: calc(100% - 280px);
            overflow-y: auto;
            overflow-x: hidden;
            scroll-behavior: smooth;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .main-content::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-track {
            background: #F9F9F9;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: #D4D4D4;
            border-radius: 6px;
        }

        .main-content::-webkit-scrollbar-thumb:hover {
            background: #BDBDBD;
        }

        .content-container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .slot-wrapper {
            width: 100%;
            height: 100%;
            flex-grow: 1;
        }

        .slot-wrapper>* {
            margin-bottom: 1.5rem;
        }

        .slot-wrapper h1,
        .slot-wrapper h2,
        .slot-wrapper h3 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 560;
            letter-spacing: -0.3px;
            line-height: 1.3;
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #111;
        }

        .slot-wrapper p {
            font-family: 'Charter', 'Georgia', Times, serif;
            font-size: 1.125rem;
            line-height: 1.7;
            color: #242424;
            margin-bottom: 1.5rem;
        }


        /* 1. LAYOUT ENGINE (Universal) */
        .app-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
            overflow-x: hidden;
        }

        /* 2. SIDEBAR (Liquid behavior) */
        .sidebar {
            flex: 0 0 280px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fff;
        }

        /* 3. MAIN CONTENT (Har device ke liye smart) */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: clamp(1rem, 5vw, 3rem);
            display: flex;
            justify-content: center;
        }

        /* 4. CONTENT WRAPPER (Text ko tootne se bachaye ga) */
        .content-container {
            width: 100%;
            max-width: 800px;
        }

        /* 5. MOBILE OVERLAY (1024px and below) */
        @media (max-width: 1024px) {
            .sidebar {
                flex: 0 0 220px;
                width: 220px;
                padding: 1.2rem 0.7rem 1.2rem 1.2rem;
            }

            .main-content {
                margin-left: 220px;
                width: calc(100% - 220px);
                padding: 1.2rem;
            }
        }

        /* 6. TABLET & MOBILE (768px and below) */
        @media (max-width: 768px) {
            .app-layout {
                flex-direction: column;
            }

            .sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                width: 80vw;
                max-width: 280px;
                min-width: 200px;
                height: 100vh;
                z-index: 1000;
                box-shadow: 2px 0 16px 0 rgba(0, 0, 0, 0.04);
                transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                transform: translateX(0);
            }

            .sidebar.active {
                left: 0;
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0 !important;
                width: 100vw;
                min-width: 0;
                padding: 1.2rem 0.7rem 0 0.7rem;
                padding-top: 4rem;
            }

            .content-container {
                max-width: 100vw;
                padding: 0;
            }

            .logo {
                font-size: 1.2rem;
                padding-bottom: 0.5rem;
            }

            .nav-item,
            .util-link,
            .admin-btn-sidebar {
                font-size: 0.95rem;
                padding: 0.5rem 0.7rem;
            }


            
        }

        /* 7. SMALL MOBILE (480px and below) */
        @media (max-width: 480px) {
            .sidebar {
                width: 90vw;
                min-width: 0;
                padding: 1rem 0.5rem 1rem 0.7rem;
            }

            .main-content {
                padding: 0.7rem 0.2rem 0 0.2rem;
                padding-top: 3.2rem;
            }

            .logo-text {
                font-size: 1.1rem;
            }

            .logo-badge {
                font-size: 0.6rem;
            }

            .nav-item,
            .util-link,
            .admin-btn-sidebar {
                font-size: 0.9rem;
                padding: 0.45rem 0.5rem;
            }

            .sidebar-search .search-input {
                font-size: 0.8rem;
                padding: 0.5rem 0.7rem 0.5rem 2rem;
            }
        }

        /* Mobile menu button ko mazeed behtar position karne ke liye */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1100;
            padding: 0.2rem;
            background: #FFFFFF;
            border: 1px solid #EAEAEA;
            border-radius: 8px;
            cursor: pointer;
        }

        

        /* Logo ke liye icon style */
        .logo-icon {
            width: 24px;
            height: 24px;
            margin-right: 8px;
            vertical-align: middle;
        }

        /* Tablet aur mobile ke liye layout padding */
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }

            /* Logo area ko button se alag karne ke liye padding */
            .sidebar .logo {
                padding-top: 3rem;
                /* Button ke neeche jaga banane ke liye */
            }
        }

        /* Desktop screen size ke liye adjustments */
@media (min-width: 769px) {
    .sidebar {
        padding: 3rem 2rem 2rem 2.5rem; /* Left side thori zyada breathing space */
    }

    .logo {
        margin-bottom: 3rem; /* Sidebar mein thori aur neatness */
    }

    .logo-text {
        font-size: 1.4rem; /* Thora sa refined size */
        letter-spacing: -0.5px;
    }

    .nav-links {
        gap: 0.5rem; /* Nav items ke beech thora gap */
    }
}

        /* 9. Prevent horizontal scroll everywhere */
        html,
        body,
        .app-layout,
        .main-content,
        .content-container {
            max-width: 100vw;
            overflow-x: hidden;
        }

        /* 10. Misc improvements for touch and mobile */
        .sidebar,
        .main-content {
            will-change: transform;
        }

        img,
        svg {
            max-width: 100%;
            height: auto;
        }

        .main-content {
            overscroll-behavior-y: contain;
        }

        a,
        button,
        .nav-item,
        .util-link,
        .admin-btn-sidebar {
            transition: all 0.2s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        input,
        button,
        .nav-item,
        .util-link,
        .admin-btn-sidebar {
            touch-action: manipulation;
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0.08);
        }

        .sidebar {
            overscroll-behavior-y: contain;
        }

        .main-content {
            overscroll-behavior-y: contain;
        }

        /* Hide scrollbar on mobile for sidebar */
        @media (max-width: 768px) {
            .sidebar::-webkit-scrollbar {
                display: none;
            }
        }

        /* Ensure slot-wrapper doesn't overflow */
        .slot-wrapper {
            width: 100%;
            min-width: 0;
            overflow-x: hidden;
        }

        body,
        .app-layout {
            overflow: hidden;
        }

        .sidebar,
        .main-content {
            will-change: transform;
        }

        img,
        svg {
            max-width: 100%;
            height: auto;
        }

        .main-content {
            overscroll-behavior-y: contain;
        }

        a,
        button,
        .nav-item,
        .util-link,
        .admin-btn-sidebar {
            transition: all 0.2s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
    </style>
</head>

<body>
    <button class="mobile-menu-btn" onclick="toggleSidebar()">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <div class="app-layout">
        <aside class="sidebar" id="sidebar" aria-label="Primary navigation">
            <div>
                <div class="logo">
                    <a href="{{ route('home') }}"
                        style="text-decoration: none; color: #1A1A1A; display: flex; align-items: center;">
                        <!-- Yahan aap apna blog icon/logo svg ya image dalein -->
                        <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M2 12h20M12 2v20" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                        <span class="logo-text">Tech Exposure Hub</span>
                    </a>
                    <div class="logo-badge">publishing &middot; insight &middot; clarity</div>
                </div>
                <div class="sidebar-search">
                    <input type="text" class="search-input" placeholder="Search stories, topics..."
                        aria-label="Search content">
                </div>

                <nav class="nav-links">
                    <a href="{{ route('home') }}" class="nav-item"><svg width="20" height="20"
                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20M4 12H20M4 18H12" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" />
                            <path d="M16 18L18 20L22 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>Articles</a>
                    <a href="{{ route('about') }}" class="nav-item"><svg width="20" height="20"
                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5" />
                            <path d="M5 20V19C5 15.6863 7.68629 13 11 13H13C16.3137 13 19 15.6863 19 19V20"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>About</a>
                    <a href="{{ route('blogs') }}" class="nav-item"><svg width="20" height="20"
                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 2C10.6868 2 9.38642 2.25866 8.17317 2.7612C6.95991 3.26375 5.85752 4.00035 4.92893 4.92893C3.05357 6.8043 2 9.34784 2 12C2 14.6522 3.05357 17.1957 4.92893 19.0711C5.85752 19.9997 6.95991 20.7362 8.17317 21.2388C9.38642 21.7413 10.6868 22 12 22C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 9.34784 20.9464 6.8043 19.0711 4.92893C17.1957 3.05357 14.6522 2 12 2Z"
                                stroke="currentColor" stroke-width="1.5" />
                            <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>Services</a>
                    <a href="{{ route('contact') }}" class="nav-item"><svg width="20" height="20"
                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M22 16.92V20C22 20.5304 21.7893 21.0391 21.4142 21.4142C21.0391 21.7893 20.5304 22 20 22H4C3.46957 22 2.96086 21.7893 2.58579 21.4142C2.21071 21.0391 2 20.5304 2 20V16.92"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M7 12L12 17L17 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M12 17V3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>Contact</a>
                </nav>
            </div>

            <div class="bottom-utilities">
                <a href="{{ route('privacy.policy') }}" class="util-link">Privacy Policy</a>
                <a href="{{ route('terms.and.conditions') }}" class="util-link">Terms & Conditions</a>
            </div>

            <div class="sidebar-admin">
                <a href="{{ route('login') }}" class="admin-btn-sidebar">Admin</a>
            </div>
        </aside>

        <main class="main-content" onclick="closeSidebar()">
            <div class="content-container">
                {{ $slot }}
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            var sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
            // Prevent body scroll when sidebar is open on mobile
            if (window.innerWidth <= 768) {
                if (sidebar.classList.contains('active')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
        }

        function closeSidebar() {
            var sidebar = document.getElementById('sidebar');
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    </script>
</body>

</html>
