@extends('layouts.app')

@section('title', config('app.name', 'EMSI Publications'))

@push('styles')
<style>
    /* ============================================
       STYLES PRINCIPAUX - CENTRÉ
       ============================================ */
    
    /* Reset & Variables */
    *, *::before, *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* SUPPRESSION DE TOUTES LES LISTES NUMÉROTÉES */
    ul, ol {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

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
        --shadow: 0 15px 50px rgba(0, 0, 0, 0.10);
        --shadow-lg: 0 30px 80px rgba(0, 0, 0, 0.15);
        --radius: 28px;
        --radius-sm: 16px;
        --transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: var(--bg);
        color: var(--text);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        margin: 0;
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
            radial-gradient(circle at 20% 80%, rgba(0, 168, 89, 0.06) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(0, 168, 89, 0.06) 0%, transparent 50%),
            radial-gradient(circle at 50% 50%, rgba(0, 168, 89, 0.04) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
        animation: bgFloat 30s ease-in-out infinite;
    }

    @keyframes bgFloat {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(-25px, 25px) scale(1.03); }
        50% { transform: translate(25px, -25px) scale(0.97); }
        75% { transform: translate(-15px, 15px) scale(1.02); }
    }

    /* Particules flottantes */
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
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.08), transparent);
        animation: particleFloat 25s ease-in-out infinite;
    }

    .bg-particle:nth-child(1) {
        width: 500px;
        height: 500px;
        top: -150px;
        right: -150px;
        animation-delay: 0s;
    }

    .bg-particle:nth-child(2) {
        width: 350px;
        height: 350px;
        bottom: -80px;
        left: -100px;
        animation-delay: -8s;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.05), transparent);
    }

    .bg-particle:nth-child(3) {
        width: 250px;
        height: 250px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: -15s;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.04), transparent);
    }

    @keyframes particleFloat {
        0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        25% { transform: translate(50px, -40px) rotate(90deg) scale(1.15); }
        50% { transform: translate(-40px, 50px) rotate(180deg) scale(0.85); }
        75% { transform: translate(40px, -50px) rotate(270deg) scale(1.08); }
    }

    /* ============================================
       CONTENEUR PRINCIPAL - CENTRÉ
       ============================================ */
    .welcome-wrapper {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 900px;
        perspective: 1400px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 80px);
        margin: 0 auto;
    }

    /* ============================================
       CARTE PRINCIPALE 3D - CENTRÉE
       ============================================ */
    .main-card-3d {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: var(--radius);
        border: 1px solid rgba(0, 168, 89, 0.06);
        box-shadow: var(--shadow);
        overflow: hidden;
        transform: translateZ(0) scale(1);
        transition: var(--transition);
        position: relative;
        width: 100%;
        padding: 60px 50px 50px;
    }

    .main-card-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.03) 0%, transparent 70%);
        pointer-events: none;
        transform: rotate(15deg);
        transition: all 0.5s ease;
    }

    .main-card-3d:hover {
        transform: translateY(-8px) translateZ(30px) scale(1.005);
        box-shadow: var(--shadow-lg);
    }

    .main-card-3d:hover::before {
        transform: rotate(0deg) scale(1.15);
    }

    /* Effet de lumière supérieure */
    .main-card-3d::after {
        content: '';
        position: absolute;
        top: -2px;
        left: 15%;
        width: 70%;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--primary), transparent);
        border-radius: 50%;
        opacity: 0.6;
        animation: shimmerLine 3s ease-in-out infinite;
        z-index: 2;
    }

    @keyframes shimmerLine {
        0%, 100% { transform: translateX(-20%); opacity: 0.3; }
        50% { transform: translateX(20%); opacity: 0.8; }
    }

    /* ============================================
       CONTENU - CENTRÉ
       ============================================ */
    .content-center {
        position: relative;
        z-index: 1;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .content-center .badge-emsi {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(0, 168, 89, 0.08);
        color: var(--primary);
        padding: 6px 20px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 24px;
        border: 1px solid rgba(0, 168, 89, 0.08);
        animation: pulseBadge 2s ease-in-out infinite;
        letter-spacing: 0.5px;
    }

    @keyframes pulseBadge {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.04); opacity: 0.8; }
    }

    .content-center h1 {
        font-size: 3.2rem;
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 16px;
        color: var(--text);
        letter-spacing: -0.5px;
        max-width: 800px;
    }

    .content-center h1 .highlight {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
    }

    .content-center h1 .highlight::after {
        content: '';
        position: absolute;
        bottom: 2px;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--primary-gradient);
        border-radius: 4px;
        opacity: 0.2;
    }

    .content-center p {
        color: var(--text-muted);
        font-size: 1.15rem;
        line-height: 1.8;
        margin-bottom: 32px;
        max-width: 650px;
        margin-left: auto;
        margin-right: auto;
    }

    .content-center .features-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 35px;
        width: 100%;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .content-center .feature-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 12px 18px;
        border-radius: 14px;
        background: rgba(0, 168, 89, 0.03);
        border: 1px solid rgba(0, 168, 89, 0.04);
        transition: var(--transition);
        transform: translateZ(0);
        cursor: default;
    }

    .content-center .feature-item:hover {
        background: rgba(0, 168, 89, 0.06);
        transform: translateY(-4px) translateZ(15px);
        border-color: rgba(0, 168, 89, 0.12);
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.06);
    }

    .content-center .feature-item i {
        color: var(--primary);
        font-size: 1.3rem;
        width: 28px;
        text-align: center;
    }

    .content-center .feature-item span {
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--text);
    }

    .content-center .btn-get-started {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        padding: 18px 44px;
        background: var(--primary-gradient);
        color: white;
        border: none;
        border-radius: 16px;
        font-weight: 700;
        font-size: 1.15rem;
        text-decoration: none;
        box-shadow: 0 6px 30px rgba(0, 168, 89, 0.35);
        transition: var(--transition);
        transform: translateZ(0);
        position: relative;
        overflow: hidden;
        margin-bottom: 35px;
    }

    .content-center .btn-get-started::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 60%);
        transform: rotate(45deg) translateX(-100%);
        transition: all 0.7s ease;
    }

    .content-center .btn-get-started:hover {
        transform: translateY(-4px) translateZ(20px) scale(1.03);
        box-shadow: 0 10px 50px rgba(0, 168, 89, 0.45);
        color: white;
    }

    .content-center .btn-get-started:hover::before {
        transform: rotate(45deg) translateX(100%);
    }

    .content-center .btn-get-started i {
        font-size: 1.2rem;
        transition: var(--transition);
    }

    .content-center .btn-get-started:hover i {
        transform: translateX(6px);
    }

    /* Statistiques - CENTRÉES */
    .content-center .stats-row {
        display: flex;
        gap: 50px;
        justify-content: center;
        padding-top: 30px;
        border-top: 2px solid rgba(0, 168, 89, 0.06);
        width: 100%;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .content-center .stats-row .stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: var(--transition);
    }

    .content-center .stats-row .stat-item:hover {
        transform: translateY(-4px);
    }

    .content-center .stats-row .stat-item .stat-number {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1.2;
        letter-spacing: -0.5px;
    }

    .content-center .stats-row .stat-item .stat-label {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ============================================
       FOOTER
       ============================================ */
    .footer-3d {
        margin-top: 40px;
        text-align: center;
        color: var(--text-muted);
        font-size: 0.85rem;
        opacity: 0.6;
        padding: 20px;
        transition: var(--transition);
    }

    .footer-3d:hover {
        opacity: 0.9;
    }

    .footer-3d i {
        color: var(--primary);
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 1200px) {
        .content-center h1 {
            font-size: 2.6rem;
        }

        .main-card-3d {
            padding: 45px 35px 40px;
        }
    }

    @media (max-width: 768px) {
        body {
            padding: 15px 10px;
        }

        .welcome-wrapper {
            padding: 10px;
            min-height: calc(100vh - 60px);
        }

        .main-card-3d {
            padding: 25px 20px 25px;
            border-radius: 20px;
        }

        .content-center h1 {
            font-size: 1.8rem;
        }

        .content-center p {
            font-size: 0.95rem;
        }

        .content-center .features-grid {
            grid-template-columns: 1fr;
            gap: 10px;
            max-width: 100%;
        }

        .content-center .btn-get-started {
            padding: 14px 30px;
            font-size: 1rem;
            width: 100%;
            justify-content: center;
        }

        .content-center .stats-row {
            gap: 20px;
            flex-wrap: wrap;
            max-width: 100%;
        }

        .content-center .stats-row .stat-item .stat-number {
            font-size: 1.3rem;
        }

        .content-center .stats-row .stat-item .stat-label {
            font-size: 0.7rem;
        }

        .content-center .feature-item {
            padding: 10px 14px;
            font-size: 0.85rem;
        }

        .footer-3d {
            font-size: 0.75rem;
        }
    }

    @media (max-width: 480px) {
        .main-card-3d {
            padding: 20px 15px;
        }

        .content-center h1 {
            font-size: 1.5rem;
        }

        .content-center .feature-item {
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .content-center .feature-item i {
            font-size: 1rem;
        }

        .content-center .stats-row {
            gap: 15px;
        }

        .content-center .stats-row .stat-item .stat-number {
            font-size: 1.1rem;
        }

        .content-center .badge-emsi {
            font-size: 0.7rem;
            padding: 4px 14px;
        }
    }

    /* Animations d'entrée */
    @keyframes fadeInUp {
        0% { transform: translateY(40px) translateZ(-30px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    .fade-in-up {
        animation: fadeInUp 0.9s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .fade-in-up-delay-1 { animation-delay: 0.1s; opacity: 0; }
    .fade-in-up-delay-2 { animation-delay: 0.2s; opacity: 0; }
    .fade-in-up-delay-3 { animation-delay: 0.3s; opacity: 0; }
    .fade-in-up-delay-4 { animation-delay: 0.4s; opacity: 0; }
    .fade-in-up-delay-5 { animation-delay: 0.5s; opacity: 0; }

    /* Scrollbar personnalisée */
    ::-webkit-scrollbar {
        width: 8px;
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
</style>
@endpush

@section('content')

@if(auth()->guard('professeur')->check())
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2" style="padding-left:0;padding-right:0;">
                @include('layouts.partials.professor-navbar')
            </aside>
            <div class="col-md-9 col-lg-10" style="padding-top: 0;">
@endif
<!-- ============================================
     PARTICULES D'ARRIÈRE-PLAN
     ============================================ -->
<div class="bg-particles">
    <div class="bg-particle"></div>
    <div class="bg-particle"></div>
    <div class="bg-particle"></div>
</div>

<!-- ============================================
     CONTENU PRINCIPAL
     ============================================ -->
<div class="welcome-wrapper">

    <!-- Carte principale 3D -->
    <main class="main-card-3d fade-in-up fade-in-up-delay-1">

        <!-- Contenu centré -->
        <div class="content-center">

            <!-- Badge -->
            <div class="badge-emsi">
                <i class="fas fa-flask"></i>
                Plateforme de Recherche
            </div>

            <!-- Titre -->
            <h1>
                Publiez et partagez<br>
                <span class="highlight">vos recherches scientifiques</span>
            </h1>

            <!-- Description -->
            <p>
                EMSI Publications est la plateforme dédiée aux chercheurs de l'École Marocaine des Sciences de l'Ingénieur. 
                Publiez vos articles, collaborez avec vos pairs et faites rayonner votre recherche.
            </p>

            <!-- Grille de fonctionnalités -->
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-file-alt"></i>
                    <span>Publications scientifiques</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-users"></i>
                    <span>Collaboration en équipe</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-book-open"></i>
                    <span>Bibliothèque numérique</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Statistiques de recherche</span>
                </div>
            </div>

            <!-- Bouton -->
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-get-started">
                    Accéder au Dashboard
                    <i class="fas fa-arrow-right"></i>
                </a>
            @else
                <a href="{{ route('register') }}" class="btn-get-started">
                    Commencer maintenant
                    <i class="fas fa-arrow-right"></i>
                </a>
            @endauth

            <!-- Statistiques -->
            <div class="stats-row">
                <div class="stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Publications</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">150+</span>
                    <span class="stat-label">Chercheurs</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Équipes</span>
                </div>
            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="footer-3d">
        <p>
            <i class="fas fa-shield-alt"></i>
            Plateforme sécurisée - Laboratoire de Recherche EMSI
            <br>
            © {{ date('Y') }} - Tous droits réservés
        </p>
    </footer>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // === Effet 3D sur la carte principale ===
        const card = document.querySelector('.main-card-3d');
        if (card) {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 25;
                const rotateY = (centerX - x) / 25;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px) translateZ(30px) scale(1.005)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0) scale(1)';
            });
        }

        // === Animation des statistiques ===
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            const originalText = stat.textContent;
            const target = parseInt(originalText.replace(/[^0-9]/g, '')) || 0;
            
            if (target > 0) {
                let current = 0;
                const increment = Math.ceil(target / 50);
                const duration = 1800;
                const interval = duration / 50;
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    stat.textContent = current + (originalText.includes('+') ? '+' : '');
                }, interval);
            }
        });

        // === Effet de parallaxe sur les particules ===
        document.addEventListener('mousemove', function(e) {
            const particles = document.querySelectorAll('.bg-particle');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            particles.forEach((particle, index) => {
                const speed = 20 + (index * 8);
                const moveX = (x - 0.5) * speed;
                const moveY = (y - 0.5) * speed;
                particle.style.transform = `translate(${moveX}px, ${moveY}px)`;
            });
        });
    });
</script>

@if(auth()->guard('professeur')->check())
    </div>
    </div>
</div>
@endif

@endpush



