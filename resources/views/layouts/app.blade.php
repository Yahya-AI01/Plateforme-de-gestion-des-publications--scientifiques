<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EMSI Publications')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS personnalisés -->
    @if(file_exists(public_path('css/style.css')))
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @endif
    
    @if(file_exists(public_path('css/admin.css')))
        <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @endif
    
    @stack('styles')
    
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d3/EMSI_logo.svg/1200px-EMSI_logo.svg.png">
    
    <style>
        /* ============================================
           VARIABLES & RESET
           ============================================ */
        :root {
            --primary: #00a859;
            --primary-dark: #008542;
            --primary-light: #e6f7ef;
            --primary-gradient: linear-gradient(135deg, #00a859 0%, #008542 100%);
            --bg: #f0f4f8;
            --card: #ffffff;
            --text: #1a202c;
            --text-muted: #718096;
            --border: #e2e8f0;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.12);
            --radius: 20px;
            --radius-sm: 12px;
            --transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* ============================================
           BODY - Effet 3D en arrière-plan
           ============================================ */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Arrière-plan 3D avec particules */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(0, 168, 89, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 168, 89, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(0, 168, 89, 0.02) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
            animation: bgFloat 30s ease-in-out infinite;
        }

        @keyframes bgFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(-20px, 20px) scale(1.02); }
            50% { transform: translate(20px, -20px) scale(0.98); }
            75% { transform: translate(-10px, 10px) scale(1.01); }
        }

        /* Particules flottantes en arrière-plan */
        .bg-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-particle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.06), transparent);
            animation: particleFloat 25s ease-in-out infinite;
        }

        .bg-particle:nth-child(1) {
            width: 400px;
            height: 400px;
            top: -100px;
            right: -100px;
            animation-delay: 0s;
        }

        .bg-particle:nth-child(2) {
            width: 300px;
            height: 300px;
            bottom: -50px;
            left: -80px;
            animation-delay: -8s;
            background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.04), transparent);
        }

        .bg-particle:nth-child(3) {
            width: 200px;
            height: 200px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -15s;
            background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.03), transparent);
        }

        @keyframes particleFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
            25% { transform: translate(40px, -30px) rotate(90deg) scale(1.1); }
            50% { transform: translate(-30px, 40px) rotate(180deg) scale(0.9); }
            75% { transform: translate(30px, -40px) rotate(270deg) scale(1.05); }
        }

        /* ============================================
           MAIN - Contenu principal 3D
           ============================================ */
        main {
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 140px);
            padding: 30px 0 60px;
            perspective: 1200px;
        }

        /* ============================================
           ALERTES 3D
           ============================================ */
        .container-alerts {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 20px 0;
        }

        .alert-3d {
            border-radius: var(--radius-sm);
            border: none;
            padding: 16px 24px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
            animation: alertSlideDown 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            gap: 14px;
            transform: translateZ(10px);
            position: relative;
            overflow: hidden;
        }

        .alert-3d::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            animation: pulseGlow 3s ease-in-out infinite;
        }

        @keyframes pulseGlow {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.5); opacity: 1; }
        }

        @keyframes alertSlideDown {
            0% { transform: translateY(-30px) translateZ(-20px); opacity: 0; }
            100% { transform: translateY(0) translateZ(10px); opacity: 1; }
        }

        .alert-3d.alert-success {
            background: linear-gradient(135deg, #f0fff4, #c6f6d5);
            border-left: 4px solid #48bb78;
            color: #276749;
        }

        .alert-3d.alert-danger {
            background: linear-gradient(135deg, #fff5f5, #fed7d7);
            border-left: 4px solid #fc8181;
            color: #c53030;
        }

        .alert-3d.alert-warning {
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            border-left: 4px solid #ed8936;
            color: #975a16;
        }

        .alert-3d.alert-info {
            background: linear-gradient(135deg, #ebf8ff, #bee3f8);
            border-left: 4px solid #4299e1;
            color: #2a69ac;
        }

        .alert-3d i {
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .alert-3d .btn-close {
            position: relative;
            z-index: 1;
        }

        /* ============================================
           CARTES 3D
           ============================================ */
        .card-3d {
            background: var(--card);
            border: 1px solid rgba(0, 168, 89, 0.08);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: translateZ(0);
            overflow: hidden;
            position: relative;
        }

        .card-3d::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.02) 0%, transparent 70%);
            pointer-events: none;
            transform: rotate(15deg);
            transition: all 0.5s ease;
        }

        .card-3d:hover {
            transform: translateY(-5px) translateZ(20px);
            box-shadow: var(--shadow-lg);
        }

        .card-3d:hover::before {
            transform: rotate(0deg) scale(1.1);
        }

        .card-3d .card-header {
            background: linear-gradient(135deg, rgba(0, 168, 89, 0.04), rgba(0, 133, 66, 0.02));
            border-bottom: 1px solid rgba(0, 168, 89, 0.08);
            padding: 20px 28px;
            font-weight: 600;
        }

        .card-3d .card-body {
            padding: 28px;
        }

        /* ============================================
           BOUTONS 3D
           ============================================ */
        .btn-3d {
            position: relative;
            border: none;
            border-radius: var(--radius-sm);
            padding: 12px 28px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: translateZ(0);
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-3d::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 60%);
            transform: rotate(45deg) translateX(-100%);
            transition: all 0.6s ease;
        }

        .btn-3d:hover::before {
            transform: rotate(45deg) translateX(100%);
        }

        .btn-3d:hover {
            transform: translateY(-3px) translateZ(15px) scale(1.02);
        }

        .btn-3d:active {
            transform: translateY(0) scale(0.98);
        }

        .btn-3d-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 20px rgba(0, 168, 89, 0.3);
        }

        .btn-3d-primary:hover {
            box-shadow: 0 8px 35px rgba(0, 168, 89, 0.4);
            color: white;
        }

        .btn-3d-secondary {
            background: rgba(0, 168, 89, 0.08);
            color: var(--primary);
            border: 1px solid rgba(0, 168, 89, 0.15);
        }

        .btn-3d-secondary:hover {
            background: rgba(0, 168, 89, 0.15);
            color: var(--primary-dark);
        }

        .btn-3d-danger {
            background: linear-gradient(135deg, #fc8181, #e53e3e);
            color: white;
            box-shadow: 0 4px 20px rgba(229, 62, 62, 0.3);
        }

        .btn-3d-danger:hover {
            box-shadow: 0 8px 35px rgba(229, 62, 62, 0.4);
            color: white;
        }

        /* ============================================
           TABLEAU 3D
           ============================================ */
        .table-3d {
            border-radius: var(--radius-sm);
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .table-3d thead {
            background: linear-gradient(135deg, rgba(0, 168, 89, 0.06), rgba(0, 133, 66, 0.03));
        }

        .table-3d thead th {
            padding: 14px 20px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            border-bottom: 2px solid rgba(0, 168, 89, 0.08);
        }

        .table-3d tbody td {
            padding: 14px 20px;
            vertical-align: middle;
            border-color: rgba(0, 168, 89, 0.05);
            transition: all 0.3s ease;
        }

        .table-3d tbody tr {
            transition: all 0.3s ease;
        }

        .table-3d tbody tr:hover {
            background: rgba(0, 168, 89, 0.02);
            transform: scale(1.002);
        }

        /* ============================================
           CHAMPS DE FORMULAIRE 3D
           ============================================ */
        .form-control-3d {
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 12px 18px;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            color: var(--text);
            width: 100%;
        }

        .form-control-3d:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1);
            transform: translateY(-2px);
            outline: none;
        }

        .form-control-3d.is-invalid {
            border-color: #fc8181;
        }

        .form-control-3d.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(252, 129, 129, 0.1);
        }

        .form-control-3d::placeholder {
            color: #a0aec0;
        }

        /* ============================================
           BADGES 3D
           ============================================ */
        .badge-3d {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            transform: translateZ(0);
        }

        .badge-3d:hover {
            transform: translateY(-2px) translateZ(5px) scale(1.05);
        }

        .badge-3d-success {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            box-shadow: 0 2px 10px rgba(72, 187, 120, 0.3);
        }

        .badge-3d-warning {
            background: linear-gradient(135deg, #ed8936, #dd6b20);
            color: white;
            box-shadow: 0 2px 10px rgba(237, 137, 54, 0.3);
        }

        .badge-3d-danger {
            background: linear-gradient(135deg, #fc8181, #e53e3e);
            color: white;
            box-shadow: 0 2px 10px rgba(229, 62, 62, 0.3);
        }

        .badge-3d-info {
            background: linear-gradient(135deg, #4299e1, #3182ce);
            color: white;
            box-shadow: 0 2px 10px rgba(66, 153, 225, 0.3);
        }

        /* ============================================
           SIDEBAR 3D
           ============================================ */
        .sidebar-3d {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(0, 168, 89, 0.08);
            border-radius: 0 var(--radius) var(--radius) 0;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.03);
            height: 100%;
            min-height: calc(100vh - 140px);
            padding: 20px 0;
        }

        /* ============================================
           UTILITAIRES 3D
           ============================================ */
        .shadow-3d {
            box-shadow: var(--shadow);
            transform: translateZ(10px);
        }

        .shadow-3d-lg {
            box-shadow: var(--shadow-lg);
            transform: translateZ(20px);
        }

        .hover-3d {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: translateZ(0);
        }

        .hover-3d:hover {
            transform: translateY(-5px) translateZ(15px) scale(1.01);
            box-shadow: var(--shadow-lg);
        }

        .text-gradient {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 992px) {
            .sidebar-3d {
                min-height: auto;
                border-radius: var(--radius);
                margin-bottom: 20px;
            }
        }

        @media (max-width: 768px) {
            main {
                padding: 20px 0 40px;
            }

            .card-3d .card-body {
                padding: 20px;
            }

            .card-3d .card-header {
                padding: 16px 20px;
            }

            .table-3d {
                font-size: 0.85rem;
            }

            .table-3d thead th,
            .table-3d tbody td {
                padding: 10px 14px;
            }

            .container-alerts {
                padding: 16px 16px 0;
            }

            .bg-particle {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .table-3d {
                font-size: 0.75rem;
            }

            .table-3d thead th,
            .table-3d tbody td {
                padding: 8px 10px;
            }

            .btn-3d {
                padding: 10px 18px;
                font-size: 0.85rem;
            }
        }

        /* ============================================
           SCROLLBAR PERSONNALISÉE
           ============================================ */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* ============================================
           LAYOUT PROFESSEUR
           ============================================ */
        .professor-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            z-index: 1040;
            overflow-y: auto;
            padding: 30px 16px 24px;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(0, 168, 89, 0.08);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        body.professor-layout {
            padding-left: 280px;
        }

        body.professor-layout .container-alerts,
        body.professor-layout main {
            transition: all 0.3s ease;
        }

        @media (max-width: 992px) {
            .professor-sidebar {
                position: fixed;
                width: 260px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            }

            body.professor-layout {
                padding-left: 260px;
            }
        }

        @media (max-width: 768px) {
            .professor-sidebar {
                width: 100%;
                height: auto;
                position: fixed;
                bottom: 0;
                top: auto;
                left: 0;
                right: 0;
                padding: 16px;
                border-right: none;
                border-top: 1px solid rgba(0, 168, 89, 0.08);
                z-index: 1030;
            }

            body.professor-layout {
                padding-left: 0;
                padding-bottom: 200px;
            }
        }
    </style>
</head>
@php
    $path = request()->path();
    $isAuthPage = in_array($path, ['login', 'register'], true);
@endphp
<body class="{{ auth()->guard('professeur')->check() && !$isAuthPage ? 'professor-layout' : '' }}">
    <!-- ============================================
         PARTICULES D'ARRIÈRE-PLAN 3D
         ============================================ -->
    <div class="bg-particles">
        <div class="bg-particle"></div>
        <div class="bg-particle"></div>
        <div class="bg-particle"></div>
    </div>

    <!-- ============================================
         NAVIGATION
         ============================================ -->

    @if(auth()->guard('admin')->check())
        @include('layouts.partials.admin-navbar')
    @elseif(auth()->guard('professeur')->check() && !$isAuthPage)
        <aside class="professor-sidebar">
            @include('layouts.partials.professor-navbar')
        </aside>
    @else
        @include('layouts.partials.guest-navbar')
    @endif

    <!-- ============================================
         MESSAGES FLASH 3D
         ============================================ -->
    @if(session('success') || session('error') || session('warning') || session('info'))
        <div class="container-alerts">
            @if(session('success'))
                <div class="alert-3d alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-3d alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert-3d alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ session('warning') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert-3d alert-info">
                    <i class="fas fa-info-circle"></i>
                    <span>{{ session('info') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    <!-- ============================================
         CONTENU PRINCIPAL
         ============================================ -->
    <main>
        @yield('content')
    </main>

    <!-- ============================================
         SCRIPTS
         ============================================ -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script d'effet 3D sur les cartes -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Effet de parallaxe 3D sur les cartes
            const cards = document.querySelectorAll('.card-3d');
            
            cards.forEach(card => {
                card.addEventListener('mousemove', function(e) {
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    const rotateX = (y - centerY) / 20;
                    const rotateY = (centerX - x) / 20;
                    
                    this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px) translateZ(20px)`;
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0)';
                });
            });

            // Auto-dismiss des alertes après 5 secondes
            const alerts = document.querySelectorAll('.alert-3d');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const closeBtn = alert.querySelector('.btn-close');
                    if (closeBtn) {
                        closeBtn.click();
                    }
                }, 5000);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>