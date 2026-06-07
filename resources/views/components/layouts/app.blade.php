<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'EduSpace' }} - EduSpace</title>
    <meta name="description" content="EduSpace — Platform pembelajaran online modern">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ═══════════════ GLOBAL LOADING BAR ═══════════════ */
        #global-loading-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #B87040, #D4A574, #B87040);
            background-size: 200% 100%;
            z-index: 9999;
            width: 0%;
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.2s ease;
            opacity: 0;
            box-shadow: 0 0 10px rgba(184, 112, 64, 0.5), 0 0 20px rgba(184, 112, 64, 0.3);
            animation: shimmer 1.5s infinite;
        }

        #global-loading-bar.loading {
            opacity: 1;
        }

        @keyframes shimmer {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* ═══════════════ STREAM IMAGE & MODAL STYLES ═══════════════ */
        .st-image-preview {
            border-radius: 12px;
            overflow: hidden;
            max-width: 500px;
            box-shadow: 4px 4px 10px var(--neo-dark), -3px -3px 8px var(--neo-light);
        }

        .st-image-preview img {
            width: 100%;
            height: auto;
            display: block;
            max-height: 400px;
            object-fit: cover;
            transition: transform 0.2s ease;
        }

        .st-image-preview:hover img {
            transform: scale(1.02);
        }

        .st-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9998;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.2s ease;
        }

        .st-modal-overlay.active {
            display: flex;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .st-modal {
            background: var(--neo-base);
            border-radius: 18px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 10px 10px 30px rgba(0, 0, 0, 0.25), -5px -5px 20px var(--neo-light);
            animation: slideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .st-modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--neo-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .st-modal-title {
            font-size: 16px;
            font-weight: 700;
            color: #4A3F35;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .st-modal-close {
            padding: 6px;
            border: none;
            background: none;
            cursor: pointer;
            color: #9E8C7A;
            border-radius: 9px;
            display: flex;
            align-items: center;
            transition: box-shadow 0.15s ease, color 0.15s ease;
        }

        .st-modal-close:hover {
            color: #4A3F35;
            box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
        }

        .st-modal-body {
            padding: 20px 24px;
            max-height: 60vh;
            overflow-y: auto;
        }

        .st-zip-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            background: var(--neo-base);
            box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
            margin-bottom: 6px;
            transition: box-shadow 0.15s ease;
        }

        .st-zip-item:hover {
            box-shadow: 4px 4px 10px var(--neo-dark), -4px -4px 10px var(--neo-light);
        }

        /* ZIP file item for file list */
        .zip-file-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 8px;
            background: var(--neo-base);
            box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
            margin-bottom: 4px;
            transition: box-shadow 0.15s ease, transform 0.15s ease;
        }
        .zip-file-item[style*="cursor:pointer"]:hover {
            box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
            transform: translateX(2px);
        }
        .zip-file-item[style*="cursor:pointer"]:active {
            box-shadow: inset 2px 2px 4px var(--neo-dark), inset -2px -2px 4px var(--neo-light);
        }

        /* ═══════════════ STREAM SHARED COMPONENTS ═══════════════ */

        /* Avatar used in stream posts & comment forms */
        .st-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: linear-gradient(135deg, #9E8C7A, #B8A492);
            color: var(--neo-light);
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 3px 3px 7px var(--neo-dark), -2px -2px 5px var(--neo-light);
        }

        /* More (⋮) button on post cards */
        .st-more-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            border: none;
            background: var(--neo-base);
            color: #9E8C7A;
            cursor: pointer;
            box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
            transition: box-shadow 0.15s ease, color 0.15s ease;
        }

        .st-more-btn:hover {
            color: #4A3F35;
            box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
        }

        .st-more-btn:active {
            box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
        }

        /* Dropdown panel on post cards */
        .st-dropdown {
            background: var(--neo-base);
            border-radius: 14px;
            padding: 6px;
            box-shadow: 6px 6px 16px var(--neo-dark), -4px -4px 12px var(--neo-light);
        }

        .st-dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 8px 12px;
            border: none;
            background: transparent;
            border-radius: 9px;
            font-size: 13px;
            color: #7A6E63;
            cursor: pointer;
            transition: box-shadow 0.15s ease, color 0.15s ease;
            white-space: nowrap;
            text-align: left;
        }

        .st-dropdown-item:hover {
            color: #4A3F35;
            box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
        }

        .st-dropdown-item:active {
            box-shadow: inset 2px 2px 4px var(--neo-dark), inset -2px -2px 4px var(--neo-light);
        }

        .st-dropdown-item.danger:hover {
            color: #9E3B3B;
        }

        /* File attachment row */
        .st-attachment {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 12px;
            background: var(--neo-base);
            text-decoration: none;
            box-shadow: 3px 3px 8px var(--neo-dark), -3px -3px 8px var(--neo-light);
            transition: box-shadow 0.2s ease;
        }

        .st-attachment:hover {
            box-shadow: 5px 5px 12px var(--neo-dark), -5px -5px 12px var(--neo-light);
        }

        /* Icon button for preview/download */
        .st-icon-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--neo-base);
            border: none;
            cursor: pointer;
            color: #7A6E63;
            text-decoration: none;
            flex-shrink: 0;
            box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
            transition: box-shadow 0.15s ease, color 0.15s ease;
        }
        .st-icon-btn:hover {
            color: #4A3F35;
            box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
        }
        .st-icon-btn:active {
            box-shadow: inset 2px 2px 4px var(--neo-dark), inset -2px -2px 4px var(--neo-light);
        }

        /* Class code card (teacher view) */
        .st-code-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-radius: 16px;
            background: var(--neo-base);
            margin-bottom: 24px;
            box-shadow: inset 3px 3px 8px var(--neo-dark), inset -3px -3px 8px var(--neo-light);
        }

        .st-code-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9E8C7A;
            margin-bottom: 4px;
        }

        .st-code-value {
            font-size: 22px;
            font-weight: 800;
            color: #4A3F35;
            letter-spacing: 0.12em;
        }

        .st-badge-active {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            color: #3A6A3A;
            background: var(--neo-base);
            box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
        }

        .st-badge-inactive {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            color: #9E3B3B;
            background: var(--neo-base);
            box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
        }

        /* ── Scrollbar ─────────────────────────────── */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #EDE8DF;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #B8A492;
            border-radius: 50px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9E8C7A;
        }

        /* ── Tokens ────────────────────────────────── */
        :root {
            --neo-base: #EDE8DF;
            --neo-light: #F8F3EA;
            --neo-dark: #CFC5B5;
            --neo-deeper: #B8A492;
        }

        /* ════════════════════════════════════════════
           HEADER
        ════════════════════════════════════════════ */
        .neo-header {
            background: var(--neo-base);
            box-shadow: 0 4px 16px var(--neo-dark), 0 1px 4px var(--neo-light);
        }

        .neo-hdr-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--neo-base);
            border: none;
            cursor: pointer;
            text-decoration: none;
            flex-shrink: 0;
            transition: box-shadow 0.2s ease;
            box-shadow: 3px 3px 8px var(--neo-dark), -3px -3px 8px var(--neo-light);
        }

        .neo-hdr-btn:hover {
            box-shadow: 5px 5px 12px var(--neo-dark), -5px -5px 12px var(--neo-light);
        }

        .neo-hdr-btn:active {
            box-shadow: inset 3px 3px 8px var(--neo-dark), inset -3px -3px 8px var(--neo-light);
        }

        .neo-hdr-icon {
            font-size: 18px;
            color: #7A6E63;
        }

        /* Avatar pill button */
        .neo-hdr-avatar-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px 4px 4px;
            border-radius: 10px;
            background: var(--neo-base);
            border: none;
            cursor: pointer;
            transition: box-shadow 0.2s ease;
            box-shadow: 3px 3px 8px var(--neo-dark), -3px -3px 8px var(--neo-light);
        }

        .neo-hdr-avatar-btn:hover {
            box-shadow: 5px 5px 12px var(--neo-dark), -5px -5px 12px var(--neo-light);
        }

        .neo-hdr-avatar-btn:active {
            box-shadow: inset 3px 3px 8px var(--neo-dark), inset -3px -3px 8px var(--neo-light);
        }

        /* Avatar photo/initials inside the pill */
        .neo-hdr-user-photo {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 2px 2px 5px var(--neo-dark), -1px -1px 3px var(--neo-light);
            display: block;
        }

        .neo-hdr-user-initials {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: var(--neo-light);
            background: linear-gradient(135deg, #7C6FC4, #9B59B6);
            box-shadow: 2px 2px 5px var(--neo-dark), -1px -1px 3px var(--neo-light);
            flex-shrink: 0;
        }

        .neo-hdr-tab-group {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            border-radius: 14px;
            box-shadow: inset 3px 3px 8px var(--neo-dark), inset -3px -3px 8px var(--neo-light);
        }

        .neo-hdr-tab {
            padding: 6px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #9E8C7A;
            text-decoration: none;
            background: transparent;
            transition: box-shadow 0.2s ease, color 0.2s ease;
        }

        .neo-hdr-tab:hover {
            color: #4A3F35;
            box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
        }

        .neo-hdr-tab--active {
            color: #4A3F35;
            font-weight: 600;
            box-shadow: inset 3px 3px 7px var(--neo-dark), inset -3px -3px 7px var(--neo-light);
        }

        .neo-hdr-dropdown {
            background: var(--neo-base);
            border-radius: 16px;
            box-shadow: 6px 6px 16px var(--neo-dark), -4px -4px 12px var(--neo-light);
        }

        .neo-hdr-dropdown-divider {
            border-bottom: 1px solid var(--neo-dark);
        }

        .neo-hdr-dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            margin: 2px 6px;
            width: calc(100% - 12px);
            font-size: 13px;
            font-weight: 500;
            color: #7A6E63;
            background: transparent;
            border: none;
            cursor: pointer;
            border-radius: 10px;
            transition: box-shadow 0.15s ease, color 0.15s ease;
        }

        .neo-hdr-dropdown-item:hover {
            color: #4A3F35;
            box-shadow: 3px 3px 7px var(--neo-dark), -3px -3px 7px var(--neo-light);
        }

        .neo-hdr-dropdown-item:active {
            box-shadow: inset 2px 2px 5px var(--neo-dark), inset -2px -2px 5px var(--neo-light);
        }

        /* ── Hamburger icon swap + animasi ──────────── */
        #sidebar-toggle {
            position: relative;
        }

        #sidebar-toggle .material-icons-outlined {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #sidebar-toggle .icon-menu {
            opacity: 1;
            transform: translate(-50%, -50%) rotate(0deg);
        }

        #sidebar-toggle .icon-close {
            opacity: 0;
            transform: translate(-50%, -50%) rotate(-90deg);
        }

        #sidebar-toggle.is-open .icon-menu {
            opacity: 0;
            transform: translate(-50%, -50%) rotate(90deg);
        }

        #sidebar-toggle.is-open .icon-close {
            opacity: 1;
            transform: translate(-50%, -50%) rotate(0deg);
        }

        /* ════════════════════════════════════════════
           SIDEBAR
        ════════════════════════════════════════════ */
        #sidebar {
            position: fixed;
            top: 4rem;
            left: 0;
            width: 18rem;
            height: calc(100vh - 4rem);
            overflow-y: auto;
            z-index: 40;
            background: var(--neo-base);
            box-shadow: 6px 0 24px var(--neo-dark), 2px 0 8px var(--neo-light);
            transform: translateX(-100%);
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #sidebar.is-open {
            transform: translateX(0);
        }

        @media (min-width: 1024px) {
            body.sidebar-open #sidebar {
                transform: translateX(0);
            }

            body:not(.sidebar-open) #sidebar {
                transform: translateX(-100%);
            }

            body:not(.sidebar-open) main {
                padding-left: 0 !important;
            }
        }

        @media (max-width: 1023px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.is-open {
                transform: translateX(0);
            }

            body.sidebar-open main {
                padding-left: 0;
            }
        }

        /* ── Overlay ─────────────────────────────── */
        #sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 30;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #sidebar-overlay.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        /* ════════════════════════════════════════════
           SIDEBAR CONTENTS
        ════════════════════════════════════════════ */
        .neo-section-label {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0 12px;
            margin-bottom: 6px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #9E8C7A;
        }

        .neo-section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, var(--neo-dark), transparent);
            opacity: 0.5;
        }

        .neo-quick-group {
            background: var(--neo-base);
            border-radius: 16px;
            padding: 10px 8px;
            margin-bottom: 20px;
            box-shadow: inset 2px 2px 6px var(--neo-dark), inset -2px -2px 6px var(--neo-light);
        }

        .neo-group {
            background: var(--neo-base);
            border-radius: 16px;
            padding: 10px 8px;
            margin-bottom: 16px;
            box-shadow: inset 3px 3px 8px var(--neo-dark), inset -3px -3px 8px var(--neo-light);
        }

        .neo-nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 4px;
            font-size: 14px;
            font-weight: 500;
            color: #7A6E63;
            background: var(--neo-base);
            box-shadow: none;
            transition: box-shadow 0.2s ease, color 0.2s ease;
            text-decoration: none;
        }

        .neo-nav-item:hover {
            color: #4A3F35;
            box-shadow: 4px 4px 10px var(--neo-dark), -4px -4px 10px var(--neo-light);
        }

        .neo-nav-item.is-active {
            color: #4A3F35;
            font-weight: 600;
            box-shadow: inset 4px 4px 10px var(--neo-dark), inset -4px -4px 10px var(--neo-light);
        }

        .neo-nav-item .material-icons-outlined {
            font-size: 18px;
            color: #9E8C7A;
            transition: color 0.2s ease;
        }

        .neo-nav-item:hover .material-icons-outlined,
        .neo-nav-item.is-active .material-icons-outlined {
            color: var(--accent, #7A6E63);
        }

        .neo-cls-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: var(--neo-light);
            flex-shrink: 0;
            box-shadow: 3px 3px 7px var(--neo-dark), -2px -2px 5px var(--neo-light);
        }

        .neo-badge {
            margin-left: auto;
            background: var(--neo-base);
            color: #9E3B3B;
            font-size: 10px;
            font-weight: 700;
            border-radius: 20px;
            padding: 2px 7px;
            box-shadow: 2px 2px 5px var(--neo-dark), -2px -2px 5px var(--neo-light);
        }

        .neo-upcoming-card {
            display: block;
            padding: 10px 12px;
            border-radius: 12px;
            background: var(--neo-base);
            text-decoration: none;
            box-shadow: 3px 3px 8px var(--neo-dark), -3px -3px 8px var(--neo-light);
            margin-bottom: 6px;
            transition: box-shadow 0.2s ease;
        }

        .neo-upcoming-card:hover {
            box-shadow: 5px 5px 12px var(--neo-dark), -5px -5px 12px var(--neo-light);
        }
    </style>
    @stack('styles')
</head>

<body class="min-h-screen neo-bg neo-text-main">

    {{-- Global Loading Bar --}}
    <div id="global-loading-bar"></div>

    {{-- ═══════════════ HEADER ═══════════════ --}}
    <header class="neo-header fixed top-0 left-0 right-0 z-50">
        <div class="flex items-center justify-between h-16 px-4 mx-auto max-w-screen-2xl">

            {{-- Left --}}
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle" class="neo-hdr-btn" aria-label="Toggle sidebar">
                    <span class="material-icons-outlined neo-hdr-icon icon-menu">menu</span>
                    <span class="material-icons-outlined neo-hdr-icon icon-close">close</span>
                </button>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, var(--accent), var(--dark));
                               box-shadow: 3px 3px 8px var(--neo-dark), -2px -2px 6px var(--neo-light);">
                        <span class="text-white font-bold text-sm">E</span>
                    </div>
                    <span class="text-lg font-bold hidden sm:inline" style="color: #4A3F35;">EduSpace</span>
                </a>
            </div>

            {{-- Center: Classroom tabs --}}
            @if (isset($classroom))
                <div class="hidden md:flex items-center">
                    <nav class="neo-hdr-tab-group">
                        <a href="{{ route('classroom.show', $classroom) }}"
                            class="neo-hdr-tab {{ request()->routeIs('classroom.show') ? 'neo-hdr-tab--active' : '' }}">
                            Stream
                        </a>
                        <a href="{{ route('classroom.classwork', $classroom) }}"
                            class="neo-hdr-tab {{ request()->routeIs('classroom.classwork*') || request()->routeIs('classwork.*') ? 'neo-hdr-tab--active' : '' }}">
                            Tugas
                        </a>
                        <a href="{{ route('classroom.materi', $classroom) }}"
                            class="neo-hdr-tab {{ request()->routeIs('classroom.materi*') ? 'neo-hdr-tab--active' : '' }}">
                            Materi
                        </a>
                        <a href="{{ route('classroom.people', $classroom) }}"
                            class="neo-hdr-tab {{ request()->routeIs('classroom.people') ? 'neo-hdr-tab--active' : '' }}">
                            People
                        </a>
                    </nav>
                </div>
            @endif

            {{-- Right --}}
            <div class="flex items-center gap-2">
                @php $unreadCount = auth()->user()->unreadNotificationsCount(); @endphp

                <a href="{{ route('notifications.index') }}" class="neo-hdr-btn relative" aria-label="Notifikasi">
                    <span class="material-icons-outlined neo-hdr-icon">notifications</span>
                    @if ($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 min-w-[16px] h-4 px-1 text-[9px] font-bold
                                         rounded-md flex items-center justify-center" style="background: #9E3B3B; color: var(--neo-light);
                                       box-shadow: 1px 1px 4px var(--neo-dark);">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open" class="neo-hdr-avatar-btn" aria-label="Menu pengguna">
                        {{-- Profile photo --}}
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}"
                                class="neo-hdr-user-photo">
                        @else
                            <div class="neo-hdr-user-initials">
                                {{ auth()->user()->initials() }}
                            </div>
                        @endif
                        <span class="hidden sm:block text-xs font-semibold truncate max-w-[80px]"
                            style="color: #4A3F35;">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="material-icons-outlined"
                            style="font-size: 14px; color: #9E8C7A;">expand_more</span>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        class="neo-hdr-dropdown absolute right-0 mt-2 w-56 py-2 z-50">
                        {{-- Dropdown header with avatar --}}
                        <div class="flex items-center gap-3 px-4 py-3 mb-1 neo-hdr-dropdown-divider">
                            @if (auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" style="width:36px;height:36px;border-radius:10px;object-fit:cover;
                                                box-shadow:2px 2px 5px var(--neo-dark),-1px -1px 3px var(--neo-light);
                                                flex-shrink:0;">
                            @else
                                <div style="width:36px;height:36px;border-radius:10px;display:flex;
                                                align-items:center;justify-content:center;font-size:13px;
                                                font-weight:700;color:var(--neo-light);flex-shrink:0;
                                                background:linear-gradient(135deg,#7C6FC4,#9B59B6);
                                                box-shadow:2px 2px 5px var(--neo-dark),-1px -1px 3px var(--neo-light);">
                                    {{ auth()->user()->initials() }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-semibold text-sm truncate" style="color: #4A3F35;">
                                    {{ auth()->user()->name }}</p>
                                <p class="text-xs truncate mt-0.5" style="color: #9E8C7A;">{{ auth()->user()->email }}
                                </p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="neo-hdr-dropdown-item">
                                <span class="material-icons-outlined"
                                    style="font-size: 16px; color: #9E8C7A;">logout</span>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ═══════════════ SIDEBAR ═══════════════ --}}
    <aside id="sidebar">
        <div class="p-4">

            <div class="neo-quick-group">
                <a href="{{ route('dashboard') }}"
                    class="neo-nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <span class="material-icons-outlined">home</span>
                    Home
                </a>
                <a href="{{ route('dashboard.modes') }}"
                    class="neo-nav-item {{ request()->routeIs('dashboard.modes') ? 'is-active' : '' }}">
                    <span class="material-icons-outlined">dashboard_customize</span>
                    Dashboard
                </a>
                <a href="{{ route('materials.all') }}"
                    class="neo-nav-item {{ request()->routeIs('materials.all') ? 'is-active' : '' }}">
                    <span class="material-icons-outlined">folder_special</span>
                    Semua Materi Kelas
                </a>
            </div>

            @php
                $sidebarTeaching = $sidebarTeaching ?? auth()->user()->teachingClasses()->active()->get();
                $sidebarEnrolled = $sidebarEnrolled ?? auth()->user()->enrolledClasses()->active()->get();
            @endphp

            @if ($sidebarTeaching->count() > 0)
                <div class="mb-4">
                    <div class="neo-section-label">Teaching</div>
                    <div class="neo-group">
                        @foreach ($sidebarTeaching as $cls)
                            <a href="{{ route('classroom.show', $cls) }}"
                                class="neo-nav-item {{ isset($classroom) && $classroom->id === $cls->id ? 'is-active' : '' }}">
                                <div class="neo-cls-avatar"
                                    style="background: linear-gradient(135deg, {{ $cls->themeColors()['from'] }}, {{ $cls->themeColors()['to'] }})">
                                    {{ mb_strtoupper(mb_substr($cls->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium truncate text-sm" style="color: #4A3F35;">{{ $cls->name }}</p>
                                    <p class="text-xs truncate" style="color: #9E8C7A;">{{ $cls->section }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($sidebarEnrolled->count() > 0)
                <div class="mb-4">
                    <div class="neo-section-label">Enrolled</div>
                    <div class="neo-group">
                        @foreach ($sidebarEnrolled as $cls)
                            <a href="{{ route('classroom.show', $cls) }}"
                                class="neo-nav-item {{ isset($classroom) && $classroom->id === $cls->id ? 'is-active' : '' }}">
                                <div class="neo-cls-avatar"
                                    style="background: linear-gradient(135deg, {{ $cls->themeColors()['from'] }}, {{ $cls->themeColors()['to'] }})">
                                    {{ mb_strtoupper(mb_substr($cls->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium truncate text-sm" style="color: #4A3F35;">{{ $cls->name }}</p>
                                    <p class="text-xs truncate" style="color: #9E8C7A;">{{ $cls->section }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @php $upcomingTasks = collect(); @endphp
            @if ($upcomingTasks->count() > 0)
                <div class="mt-6 mb-4">
                    <div class="neo-section-label">
                        <span class="material-icons-outlined" style="font-size:14px;">event</span>
                        Upcoming
                    </div>
                    <div class="px-1 space-y-2">
                        @foreach ($upcomingTasks as $task)
                            <a href="{{ route('classwork.show', [$task->class_id, $task->id]) }}"
                                class="neo-upcoming-card">
                                <p class="font-medium text-sm truncate" style="color: #4A3F35;">{{ $task->title }}</p>
                                <p class="text-xs font-semibold mt-0.5" style="color: #9E8C7A;">
                                    {{ \Carbon\Carbon::parse($task->due_date)->translatedFormat('d M') }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </aside>

    {{-- Overlay --}}
    <div id="sidebar-overlay"></div>

    {{-- ZIP Preview Modal --}}
    <div id="zip-preview-modal" class="st-modal-overlay" @click.self="this.classList.remove('active')">
        <div class="st-modal" style="max-width:900px;">
            <div class="st-modal-header">
                <h3 id="zip-modal-title" class="st-modal-title">
                    <span class="material-icons-outlined" style="font-size:20px;color:#B87040;">folder_zip</span>
                    <span id="zip-filename"></span>
                </h3>
                <button onclick="document.getElementById('zip-preview-modal').classList.remove('active')"
                    class="st-modal-close">
                    <span class="material-icons-outlined" style="font-size:22px;">close</span>
                </button>
            </div>
            <div class="st-modal-body" style="padding:0;">
                <div style="display:grid;grid-template-columns:300px 1fr;height:60vh;">
                    {{-- File List --}}
                    <div id="zip-file-list" style="border-right:1px solid var(--neo-dark);overflow-y:auto;padding:12px;">
                        <!-- File list will be inserted here -->
                    </div>
                    {{-- File Content Preview --}}
                    <div id="zip-file-preview" style="overflow-y:auto;padding:20px;background:rgba(0,0,0,0.01);">
                        <div style="text-align:center;color:#9E8C7A;padding:60px 20px;">
                            <span class="material-icons-outlined" style="font-size:64px;opacity:0.3;">description</span>
                            <p style="margin-top:16px;font-size:14px;">Pilih file untuk melihat konten</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div id="delete-confirm-modal" class="st-modal-overlay" @click.self="this.classList.remove('active')">
        <div class="st-modal" style="max-width:400px;">
            <div class="st-modal-header">
                <h3 class="st-modal-title">
                    <span class="material-icons-outlined" style="font-size:20px;color:#9E3B3B;">warning</span>
                    <span>Hapus Pengumuman?</span>
                </h3>
                <button onclick="document.getElementById('delete-confirm-modal').classList.remove('active')"
                    class="st-modal-close">
                    <span class="material-icons-outlined" style="font-size:22px;">close</span>
                </button>
            </div>
            <div class="st-modal-body">
                <p style="color:#7A6E63;font-size:14px;line-height:1.6;margin-bottom:20px;">
                    Pengumuman yang dihapus tidak dapat dikembalikan. Yakin ingin melanjutkan?
                </p>
                <div class="flex items-center gap-2 justify-end">
                    <button onclick="document.getElementById('delete-confirm-modal').classList.remove('active')"
                        class="st-cancel-btn" style="padding:8px 16px;">
                        Batal
                    </button>
                    <button id="delete-confirm-btn" class="st-primary-btn"
                        style="background:#9E3B3B;padding:8px 16px;">
                        <span id="delete-btn-text">Hapus</span>
                        <span id="delete-btn-loading" style="display:none;" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Menghapus...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <main class="pt-16 lg:pl-72 min-h-screen" id="main-content">

        @if (session('success'))
            <script>
                (() => {
                    Toastify({
                        text: "{{ session('success') }}",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style: { background: "#10b981", borderRadius: "8px", boxShadow: "0 4px 6px -1px rgba(0,0,0,.1)" }
                    }).showToast();
                })();
            </script>
        @endif

        @if ($errors->any())
            <script>
                (() => {
                    @foreach ($errors->all() as $error)
                        Toastify({
                            text: "{{ $error }}",
                            duration: 4000,
                            gravity: "top",
                            position: "right",
                            style: { background: "#ef4444", borderRadius: "8px", boxShadow: "0 4px 6px -1px rgba(0,0,0,.1)" }
                        }).showToast();
                    @endforeach
                })();
            </script>
        @endif

        {{ $slot }}
    </main>

    <script>
        (function () {
            // Global sidebar controller
            window.initSidebarController = function() {
                window.sidebarController = {
                    open() {
                        var sidebar = document.getElementById('sidebar');
                        var overlay = document.getElementById('sidebar-overlay');
                        var toggle = document.getElementById('sidebar-toggle');
                        if (sidebar) sidebar.classList.add('is-open');
                        if (toggle) toggle.classList.add('is-open');
                        document.body.classList.add('sidebar-open');
                        if (window.innerWidth < 1024) {
                            if (overlay) overlay.classList.add('is-open');
                            document.body.style.overflow = 'hidden';
                        }
                    },
                    close() {
                        var sidebar = document.getElementById('sidebar');
                        var overlay = document.getElementById('sidebar-overlay');
                        var toggle = document.getElementById('sidebar-toggle');
                        if (sidebar) sidebar.classList.remove('is-open');
                        if (overlay) overlay.classList.remove('is-open');
                        if (toggle) toggle.classList.remove('is-open');
                        document.body.classList.remove('sidebar-open');
                        document.body.style.overflow = '';
                    },
                    toggle() {
                        document.body.classList.contains('sidebar-open') ? this.close() : this.open();
                    }
                };
            };

            // Initialize on load
            if (!window.sidebarController) {
                window.initSidebarController();
            }

            document.addEventListener('click', function (e) {
                if (e.target.closest('#sidebar-toggle')) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (window.sidebarController) {
                        window.sidebarController.toggle();
                    }
                }
                if (e.target.id === 'sidebar-overlay') {
                    if (window.sidebarController) {
                        window.sidebarController.close();
                    }
                }
            }, true);

            if (window.innerWidth >= 1024 && window.sidebarController) {
                window.sidebarController.open();
            }
        })();

        // ═══════════════ GLOBAL LOADING BAR ═══════════════
        (function () {
            window.loadingBar = {
                bar: null,
                interval: null,
                progress: 0,
                start() {
                    this.bar = document.getElementById('global-loading-bar');
                    if (!this.bar) return;
                    this.progress = 0;
                    this.bar.style.width = '0%';
                    this.bar.classList.add('loading');
                    this.interval = setInterval(() => {
                        if (this.progress < 90) {
                            this.progress += Math.random() * 10;
                            this.bar.style.width = Math.min(this.progress, 90) + '%';
                        }
                    }, 200);
                },
                complete() {
                    if (!this.bar) return;
                    clearInterval(this.interval);
                    this.bar.style.width = '100%';
                    setTimeout(() => {
                        this.bar.classList.remove('loading');
                        this.bar.style.width = '0%';
                    }, 300);
                },
                error() {
                    if (!this.bar) return;
                    clearInterval(this.interval);
                    this.bar.style.background = '#9E3B3B';
                    this.bar.style.width = '100%';
                    setTimeout(() => {
                        this.bar.classList.remove('loading');
                        this.bar.style.width = '0%';
                        this.bar.style.background = 'linear-gradient(90deg, #B87040, #D4A574, #B87040)';
                    }, 300);
                }
            };
        })();

        // ═══════════════ ZIP FILE MANAGER ═══════════════
        window.showZipFileManager = function (filename, previewUrl) {
            var modal = document.getElementById('zip-preview-modal');
            var fnEl = document.getElementById('zip-filename');
            var fileList = document.getElementById('zip-file-list');
            var filePreview = document.getElementById('zip-file-preview');
            
            fnEl.textContent = filename;
            fileList.innerHTML = '<div style="text-align:center;padding:20px;"><svg class="animate-spin h-6 w-6" style="margin:0 auto;color:#9E8C7A;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><p style="margin-top:8px;font-size:12px;color:#9E8C7A;">Memuat...</p></div>';
            filePreview.innerHTML = '<div style="text-align:center;color:#9E8C7A;padding:60px 20px;"><span class="material-icons-outlined" style="font-size:64px;opacity:0.3;">description</span><p style="margin-top:16px;font-size:14px;">Pilih file untuk melihat konten</p></div>';
            
            window.loadingBar.start();
            
            fetch(previewUrl)
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    window.loadingBar.complete();
                    if (data.type === 'zip') {
                        renderZipFileList(data.files, data.attachment_id);
                        modal.classList.add('active');
                    } else {
                        Toastify({ text: 'File ini tidak dapat di-preview', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #ff416c, #ff4b2b)' } }).showToast();
                    }
                })
                .catch(function(error) {
                    console.error('ZIP preview error:', error);
                    window.loadingBar.error();
                    Toastify({ text: 'Gagal memuat preview ZIP', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #ff416c, #ff4b2b)' } }).showToast();
                });
        };
        
        function renderZipFileList(files, attachmentId) {
            var fileList = document.getElementById('zip-file-list');
            var html = '';
            
            if (!files.length) {
                html = '<p style="color:#9E8C7A;text-align:center;padding:20px;font-size:13px;">ZIP kosong</p>';
            } else {
                files.forEach(function(file) {
                    var icon = file.is_dir ? 'folder' : 'insert_drive_file';
                    var color = file.is_dir ? '#B87040' : '#9E8C7A';
                    var sizeText = file.is_dir ? '' : '<span style="color:#B8A492;font-size:10px;display:block;margin-top:2px;">' + formatBytes(file.size) + '</span>';
                    var clickable = !file.is_dir;
                    var cursor = clickable ? 'cursor:pointer;' : '';
                    
                    html += '<div class="zip-file-item" style="' + cursor + '" data-clickable="' + clickable + '" data-attachment-id="' + attachmentId + '" data-file-index="' + file.index + '" data-filename="' + escapeHtml(file.name) + '">' +
                        '<span class="material-icons-outlined" style="font-size:18px;color:' + color + ';flex-shrink:0;">' + icon + '</span>' +
                        '<div style="flex:1;min-width:0;"><span style="color:#4A3F35;font-size:12px;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="' + escapeHtml(file.name) + '">' + escapeHtml(file.name) + '</span>' + sizeText + '</div>' +
                        '</div>';
                });
            }
            
            fileList.innerHTML = html;
            
            // Add event listeners to clickable items
            var items = fileList.querySelectorAll('.zip-file-item[data-clickable="true"]');
            items.forEach(function(item) {
                item.addEventListener('click', function() {
                    var attachId = this.getAttribute('data-attachment-id');
                    var fileIdx = this.getAttribute('data-file-index');
                    window.readZipFile(attachId, fileIdx);
                });
            });
        }
        
        window.readZipFile = function(attachmentId, fileIndex) {
            var filePreview = document.getElementById('zip-file-preview');
            
            filePreview.innerHTML = '<div style="text-align:center;padding:60px 20px;"><svg class="animate-spin h-8 w-8" style="margin:0 auto;color:#9E8C7A;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><p style="margin-top:12px;font-size:13px;color:#7A6E63;">Membaca file...</p></div>';
            
            fetch('/attachments/' + attachmentId + '/zip-read?index=' + fileIndex)
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data.type === 'text') {
                        var escaped = escapeHtml(data.content);
                        filePreview.innerHTML = '<div><div style="padding:12px;background:var(--neo-base);border-radius:10px;margin-bottom:12px;box-shadow:inset 2px 2px 4px var(--neo-dark),inset -2px -2px 4px var(--neo-light);"><p style="font-size:13px;font-weight:600;color:#4A3F35;margin:0;">' + escapeHtml(data.filename) + '</p><p style="font-size:11px;color:#9E8C7A;margin:2px 0 0 0;">' + data.extension.toUpperCase() + ' • ' + formatBytes(data.size) + '</p></div><pre style="background:var(--neo-base);padding:16px;border-radius:10px;font-size:12px;line-height:1.6;color:#4A3F35;overflow-x:auto;margin:0;box-shadow:inset 2px 2px 4px var(--neo-dark),inset -2px -2px 4px var(--neo-light);white-space:pre-wrap;word-wrap:break-word;"><code>' + escaped + '</code></pre></div>';
                    } else if (data.type === 'binary') {
                        filePreview.innerHTML = '<div style="text-align:center;padding:60px 20px;"><span class="material-icons-outlined" style="font-size:64px;color:#9E8C7A;opacity:0.3;">file_present</span><p style="margin-top:16px;font-size:14px;color:#7A6E63;font-weight:600;">' + escapeHtml(data.filename) + '</p><p style="margin-top:8px;font-size:13px;color:#9E8C7A;">' + formatBytes(data.size) + '</p><p style="margin-top:12px;font-size:12px;color:#9E8C7A;">' + data.message + '</p></div>';
                    } else {
                        filePreview.innerHTML = '<div style="text-align:center;padding:60px 20px;color:#9E3B3B;"><span class="material-icons-outlined" style="font-size:64px;opacity:0.3;">error</span><p style="margin-top:16px;font-size:14px;">Gagal membaca file</p></div>';
                    }
                })
                .catch(function(error) {
                    console.error('Read file error:', error);
                    filePreview.innerHTML = '<div style="text-align:center;padding:60px 20px;color:#9E3B3B;"><span class="material-icons-outlined" style="font-size:64px;opacity:0.3;">error</span><p style="margin-top:16px;font-size:14px;">Error: ' + escapeHtml(error.message) + '</p></div>';
                });
        };

        // ═══════════════ DELETE CONFIRMATION MODAL ═══════════════
        window.showDeleteConfirm = function (postId, deleteUrl) {
            var modal = document.getElementById('delete-confirm-modal');
            var confirmBtn = document.getElementById('delete-confirm-btn');
            var btnText = document.getElementById('delete-btn-text');
            var btnLoading = document.getElementById('delete-btn-loading');
            confirmBtn.disabled = false;
            btnText.style.display = '';
            btnLoading.style.display = 'none';
            confirmBtn.onclick = function () {
                confirmBtn.disabled = true;
                btnText.style.display = 'none';
                btnLoading.style.display = 'flex';
                window.loadingBar.start();
                var formData = new FormData();
                formData.append('_method', 'DELETE');
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                fetch(deleteUrl, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                }).then(function (res) {
                    if (res.ok) {
                        var postCards = document.querySelectorAll('.st-card');
                        var removed = false;
                        postCards.forEach(function (card) {
                            if (!removed && card.innerHTML.includes(deleteUrl)) {
                                card.remove();
                                removed = true;
                            }
                        });
                        modal.classList.remove('active');
                        window.loadingBar.complete();
                        Toastify({ text: 'Pengumuman berhasil dihapus', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #00b09b, #96c93d)' } }).showToast();
                    } else {
                        throw new Error('Failed');
                    }
                }).catch(function () {
                    modal.classList.remove('active');
                    window.loadingBar.error();
                    Toastify({ text: 'Gagal menghapus pengumuman', duration: 3000, gravity: 'top', position: 'right', style: { background: 'linear-gradient(to right, #ff416c, #ff4b2b)' } }).showToast();
                }).finally(function () {
                    confirmBtn.disabled = false;
                    btnText.style.display = '';
                    btnLoading.style.display = 'none';
                });
            };
            modal.classList.add('active');
        };

        function formatBytes(bytes) {
            if (!bytes) return '0 B';
            var k = 1024, s = ['B', 'KB', 'MB', 'GB'], i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 10) / 10 + ' ' + s[i];
        }
        function escapeHtml(t) {
            var d = document.createElement('div');
            d.textContent = t;
            return d.innerHTML;
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.getElementById('zip-preview-modal')?.classList.remove('active');
                document.getElementById('delete-confirm-modal')?.classList.remove('active');
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
