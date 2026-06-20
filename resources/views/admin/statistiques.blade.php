@extends('layouts.app')

@section('title', 'Statistiques - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE STATISTIQUES - STYLES 3D
       ============================================ */
    
    /* Animation d'entrée */
    @keyframes slideInLeft {
        0% { transform: translateX(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    @keyframes fadeInUp {
        0% { transform: translateY(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.05); }
    }

    @keyframes floatCard {
        0%, 100% { transform: translateY(0) translateZ(0); }
        50% { transform: translateY(-5px) translateZ(10px); }
    }

    .slide-in-left {
        animation: slideInLeft 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        opacity: 0;
    }

    /* ============================================
       EN-TÊTE 3D
       ============================================ */
    .header-stats-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 30px;
        padding: 20px 24px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        border: 1px solid rgba(0, 168, 89, 0.06);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        transform: translateZ(10px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .header-stats-3d:hover {
        transform: translateZ(20px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .header-stats-3d h2 {
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.6rem;
    }

    .header-stats-3d h2 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 1.4rem;
        animation: iconPulse 2s ease-in-out infinite;
    }

    @keyframes iconPulse {
        0%, 100% { transform: scale(1) rotate(0deg); }
        25% { transform: scale(1.1) rotate(-3deg); }
        75% { transform: scale(0.95) rotate(3deg); }
    }

    .header-stats-3d .update-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: rgba(0, 168, 89, 0.06);
        border-radius: 50px;
        color: #718096;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .header-stats-3d .update-badge i {
        color: #00a859;
        font-size: 0.7rem;
    }

    /* ============================================
       CARTES STATISTIQUES 3D
       ============================================ */
    .stat-card-3d {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        min-height: 120px;
        display: flex;
        align-items: center;
        padding: 20px 24px;
    }

    .stat-card-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulseGlow 3s ease-in-out infinite;
    }

    .stat-card-3d:hover {
        transform: translateY(-5px) translateZ(20px) scale(1.02);
    }

    .stat-card-3d .stat-icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-right: 16px;
        position: relative;
        z-index: 1;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .stat-card-3d:hover .stat-icon-wrapper {
        transform: scale(1.1) rotate(5deg);
    }

    .stat-card-3d .stat-icon-wrapper i {
        font-size: 1.8rem;
        color: white;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .stat-card-3d .stat-content {
        position: relative;
        z-index: 1;
        flex: 1;
    }

    .stat-card-3d .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1a202c;
        line-height: 1.2;
        margin: 0;
    }

    .stat-card-3d .stat-label {
        color: #718096;
        font-weight: 500;
        font-size: 0.9rem;
        margin: 0;
    }

    .stat-card-3d .stat-trend {
        position: absolute;
        bottom: 12px;
        right: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 2px 12px;
        border-radius: 50px;
        background: rgba(255,255,255,0.15);
        color: white;
        z-index: 1;
    }

    /* Couleurs des cartes */
    .stat-card-3d.green {
        background: linear-gradient(135deg, #00a859, #008542);
        box-shadow: 0 8px 30px rgba(0, 168, 89, 0.2);
    }

    .stat-card-3d.green .stat-icon-wrapper {
        background: rgba(255,255,255,0.2);
    }

    .stat-card-3d.green .stat-number,
    .stat-card-3d.green .stat-label {
        color: white;
    }

    .stat-card-3d.blue {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        box-shadow: 0 8px 30px rgba(66, 153, 225, 0.2);
    }

    .stat-card-3d.blue .stat-icon-wrapper {
        background: rgba(255,255,255,0.2);
    }

    .stat-card-3d.blue .stat-number,
    .stat-card-3d.blue .stat-label {
        color: white;
    }

    .stat-card-3d.purple {
        background: linear-gradient(135deg, #805ad5, #6b46c1);
        box-shadow: 0 8px 30px rgba(128, 90, 213, 0.2);
    }

    .stat-card-3d.purple .stat-icon-wrapper {
        background: rgba(255,255,255,0.2);
    }

    .stat-card-3d.purple .stat-number,
    .stat-card-3d.purple .stat-label {
        color: white;
    }

    .stat-card-3d.orange {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        box-shadow: 0 8px 30px rgba(237, 137, 54, 0.2);
    }

    .stat-card-3d.orange .stat-icon-wrapper {
        background: rgba(255,255,255,0.2);
    }

    .stat-card-3d.orange .stat-number,
    .stat-card-3d.orange .stat-label {
        color: white;
    }

    /* ============================================
       CARTES DE GRAPHIQUES 3D
       ============================================ */
    .chart-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
    }

    .chart-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .chart-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 16px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chart-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
    }

    .chart-card-3d .card-header-3d h5 i {
        color: #00a859;
    }

    .chart-card-3d .card-header-3d .header-badge {
        font-size: 0.65rem;
        font-weight: 600;
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 2px 12px;
        border-radius: 50px;
    }

    .chart-card-3d .card-body-3d {
        padding: 20px 22px 22px;
        position: relative;
    }

    .chart-card-3d .card-body-3d canvas {
        max-height: 280px;
        max-width: 100%;
    }

    /* ============================================
       SIDEBAR 3D
       ============================================ */
    .sidebar-wrapper-3d {
        transform: translateZ(10px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .sidebar-wrapper-3d:hover {
        transform: translateZ(20px);
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .stat-card-3d {
            min-height: 100px;
            padding: 16px 20px;
        }

        .stat-card-3d .stat-number {
            font-size: 1.8rem;
        }

        .stat-card-3d .stat-icon-wrapper {
            width: 48px;
            height: 48px;
        }

        .stat-card-3d .stat-icon-wrapper i {
            font-size: 1.4rem;
        }
    }

    @media (max-width: 768px) {
        .header-stats-3d {
            padding: 16px 18px;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .header-stats-3d h2 {
            font-size: 1.2rem;
            justify-content: center;
        }

        .header-stats-3d h2 i {
            font-size: 1rem;
            padding: 8px 12px;
        }

        .header-stats-3d .update-badge {
            justify-content: center;
        }

        .stat-card-3d {
            min-height: 80px;
            padding: 14px 16px;
        }

        .stat-card-3d .stat-number {
            font-size: 1.5rem;
        }

        .stat-card-3d .stat-icon-wrapper {
            width: 40px;
            height: 40px;
            margin-right: 12px;
        }

        .stat-card-3d .stat-icon-wrapper i {
            font-size: 1.2rem;
        }

        .stat-card-3d .stat-label {
            font-size: 0.8rem;
        }

        .chart-card-3d .card-header-3d {
            padding: 14px 18px;
        }

        .chart-card-3d .card-body-3d {
            padding: 16px 18px;
        }

        .chart-card-3d .card-body-3d canvas {
            max-height: 200px;
        }
    }

    @media (max-width: 480px) {
        .stat-card-3d .stat-number {
            font-size: 1.2rem;
        }

        .stat-card-3d .stat-icon-wrapper {
            width: 36px;
            height: 36px;
        }

        .stat-card-3d .stat-icon-wrapper i {
            font-size: 1rem;
        }

        .chart-card-3d .card-body-3d canvas {
            max-height: 160px;
        }
    }

    /* Scrollbar personnalisée */
    ::-webkit-scrollbar {
        width: 4px;
    }

    ::-webkit-scrollbar-track {
        background: #f7fafc;
    }

    ::-webkit-scrollbar-thumb {
        background: #00a859;
        border-radius: 4px;
    }

    /* Animation de compteur */
    .count-up {
        display: inline-block;
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-4" style="perspective: 1200px;">
    <div class="row">
        <!-- Sidebar 3D -->
        <div class="col-md-3 col-lg-2 slide-in-left">
            <div class="sidebar-wrapper-3d">
                @include('layouts.partials.admin-sidebar')
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="col-md-9 col-lg-10">
            
            <!-- En-tête 3D -->
            <div class="header-stats-3d slide-in-left" style="animation-delay: 0.05s;">
                <h2>
                    <i class="fas fa-chart-bar"></i>
                    Statistiques du Système
                </h2>
                <div class="update-badge">
                    <i class="fas fa-sync-alt fa-fw"></i>
                    <span>Dernière mise à jour: {{ now()->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <!-- Cartes statistiques 3D -->
            <div class="row">
                <div class="col-md-3 col-6 mb-4 fade-in-up" style="animation-delay: 0.1s;">
                    <div class="stat-card-3d green">
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number count-up" data-target="{{ \App\Models\Professor::count() }}">0</div>
                            <p class="stat-label">Professeurs</p>
                        </div>
                        <span class="stat-trend"><i class="fas fa-arrow-up me-1"></i>{{ \App\Models\Professor::count() }}</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-4 fade-in-up" style="animation-delay: 0.15s;">
                    <div class="stat-card-3d blue">
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number count-up" data-target="{{ \App\Models\Publication::count() }}">0</div>
                            <p class="stat-label">Publications</p>
                        </div>
                        <span class="stat-trend"><i class="fas fa-arrow-up me-1"></i>{{ \App\Models\Publication::count() }}</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-4 fade-in-up" style="animation-delay: 0.2s;">
                    <div class="stat-card-3d purple">
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number count-up" data-target="{{ \App\Models\Equipe::count() }}">0</div>
                            <p class="stat-label">Équipes</p>
                        </div>
                        <span class="stat-trend"><i class="fas fa-arrow-up me-1"></i>{{ \App\Models\Equipe::count() }}</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-4 fade-in-up" style="animation-delay: 0.25s;">
                    <div class="stat-card-3d orange">
                        <div class="stat-icon-wrapper">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number count-up" data-target="{{ \App\Models\Admin::count() }}">0</div>
                            <p class="stat-label">Administrateurs</p>
                        </div>
                        <span class="stat-trend"><i class="fas fa-users me-1"></i>Total</span>
                    </div>
                </div>
            </div>

            <!-- Graphiques 3D -->
            <div class="row">
                <div class="col-md-6 mb-4 fade-in-up" style="animation-delay: 0.3s;">
                    <div class="chart-card-3d">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-chart-pie"></i>
                                Publications par Type
                            </h5>
                            <span class="header-badge">
                                <i class="fas fa-circle me-1" style="color: #00a859;"></i>
                                Total: {{ $stats['publicationsByType']->sum('total') ?? 0 }}
                            </span>
                        </div>
                        <div class="card-body-3d">
                            <canvas id="publicationsChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4 fade-in-up" style="animation-delay: 0.35s;">
                    <div class="chart-card-3d">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-graduation-cap"></i>
                                Professeurs par Grade
                            </h5>
                            <span class="header-badge">
                                <i class="fas fa-circle me-1" style="color: #805ad5;"></i>
                                Total: {{ $stats['professeursByGrade']->sum('total') ?? 0 }}
                            </span>
                        </div>
                        <div class="card-body-3d">
                            <canvas id="gradesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques supplémentaires -->
            <div class="row mt-4">
                <div class="col-md-6 fade-in-up" style="animation-delay: 0.45s;">
                    <div class="chart-card-3d">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-trophy"></i>
                                Top 5 Professeurs
                            </h5>
                            <span class="header-badge">
                                <i class="fas fa-star me-1" style="color: #f6ad55;"></i>
                                Plus de publications
                            </span>
                        </div>
                        <div class="card-body-3d">
                            @php
                                $topProfesseurs = \App\Models\Professor::withCount('publications')
                                    ->orderBy('publications_count', 'desc')
                                    ->take(5)
                                    ->get();
                            @endphp
                            @if($topProfesseurs->isNotEmpty())
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    @foreach($topProfesseurs as $index => $prof)
                                        <div style="
                                            display: flex;
                                            align-items: center;
                                            gap: 12px;
                                            padding: 10px 14px;
                                            border-radius: 12px;
                                            background: rgba(0, 168, 89, 0.02);
                                            transition: all 0.3s ease;
                                            border: 1px solid rgba(0, 168, 89, 0.04);
                                        "
                                        onmouseover="this.style.background='rgba(0,168,89,0.04)'; this.style.transform='translateX(5px)'"
                                        onmouseout="this.style.background='rgba(0,168,89,0.02)'; this.style.transform='translateX(0)'">
                                            <div style="
                                                width: 28px;
                                                height: 28px;
                                                border-radius: 50%;
                                                background: {{ ['#00a859', '#4299e1', '#805ad5', '#ed8936', '#fc8181'][$index] }};
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                color: white;
                                                font-weight: 700;
                                                font-size: 0.75rem;
                                                flex-shrink: 0;
                                            ">
                                                {{ $index + 1 }}
                                            </div>
                                            <div style="flex: 1;">
                                                <div style="font-weight: 600; color: #1a202c; font-size: 0.9rem;">
                                                    {{ $prof->prenom }} {{ $prof->nom }}
                                                </div>
                                                <div style="font-size: 0.75rem; color: #718096;">
                                                    {{ $prof->grade }} • {{ $prof->domaine }}
                                                </div>
                                            </div>
                                            <div style="
                                                font-weight: 700;
                                                color: #00a859;
                                                font-size: 1.1rem;
                                                background: rgba(0,168,89,0.06);
                                                padding: 2px 14px;
                                                border-radius: 50px;
                                            ">
                                                {{ $prof->publications_count }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle" style="color: #a0aec0; font-size: 2rem;"></i>
                                    <p style="color: #718096; margin-top: 8px;">Aucune donnée disponible</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6 fade-in-up" style="animation-delay: 0.5s;">
                    <div class="chart-card-3d">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-clock"></i>
                                Dernières Publications
                            </h5>
                            <span class="header-badge">
                                <i class="fas fa-history me-1"></i>
                                Récentes
                            </span>
                        </div>
                        <div class="card-body-3d">
                            @php
                                $recentPublications = \App\Models\Publication::with('auteurPrincipal')
                                    ->orderBy('created_at', 'desc')
                                    ->take(5)
                                    ->get();
                            @endphp
                            @if($recentPublications->isNotEmpty())
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    @foreach($recentPublications as $pub)
                                        <div style="
                                            padding: 10px 14px;
                                            border-radius: 12px;
                                            background: rgba(0, 168, 89, 0.02);
                                            transition: all 0.3s ease;
                                            border: 1px solid rgba(0, 168, 89, 0.04);
                                        "
                                        onmouseover="this.style.background='rgba(0,168,89,0.04)'; this.style.transform='translateX(5px)'"
                                        onmouseout="this.style.background='rgba(0,168,89,0.02)'; this.style.transform='translateX(0)'">
                                            <div style="font-weight: 600; color: #1a202c; font-size: 0.85rem;">
                                                {{ Str::limit($pub->titre, 50) }}
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                                                <span style="
                                                    font-size: 0.7rem;
                                                    color: #00a859;
                                                    background: rgba(0,168,89,0.06);
                                                    padding: 1px 10px;
                                                    border-radius: 50px;
                                                    font-weight: 600;
                                                ">
                                                    {{ $pub->type }}
                                                </span>
                                                <span style="font-size: 0.7rem; color: #718096;">
                                                    <i class="far fa-user me-1"></i>
                                                    {{ $pub->auteurPrincipal->prenom ?? '' }} {{ $pub->auteurPrincipal->nom ?? '' }}
                                                </span>
                                                <span style="font-size: 0.65rem; color: #a0aec0; margin-left: auto;">
                                                    {{ $pub->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-book" style="color: #a0aec0; font-size: 2rem;"></i>
                                    <p style="color: #718096; margin-top: 8px;">Aucune publication récente</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============================================
        // ANIMATION DES COMPTEURS
        // ============================================
        function animateCountUp(element, target, duration = 1000) {
            const start = 0;
            const startTime = performance.now();
            
            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const current = Math.floor(progress * target);
                element.textContent = current;
                
                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    element.textContent = target;
                }
            }
            
            requestAnimationFrame(update);
        }

        const countElements = document.querySelectorAll('.count-up');
        countElements.forEach(el => {
            const target = parseInt(el.dataset.target) || 0;
            if (target > 0) {
                animateCountUp(el, target, 800);
            }
        });

        // ============================================
        // DONNÉES POUR LES GRAPHIQUES
        // ============================================
        // Données depuis le backend
        const publicationsByType = @json($stats['publicationsByType'] ?? []);
        const professeursByGrade = @json($stats['professeursByGrade'] ?? []);

        // Couleurs personnalisées
        const colors = {
            green: ['#00a859', '#38a169', '#48bb78', '#68d391', '#9ae6b4'],
            blue: ['#4299e1', '#3182ce', '#2b6cb0', '#63b3ed', '#90cdf4'],
            purple: ['#805ad5', '#6b46c1', '#553c9a', '#9f7aea', '#b794f4'],
            orange: ['#ed8936', '#dd6b20', '#c05621', '#f6ad55', '#fbd38d'],
            red: ['#fc8181', '#e53e3e', '#c53030', '#feb2b2', '#fed7d7']
        };

        // ============================================
        // GRAPHIQUE 1 - PUBLICATIONS PAR TYPE
        // ============================================
        const pubTypes = publicationsByType.map(item => item.type);
        const pubCounts = publicationsByType.map(item => item.total);

        new Chart(document.getElementById('publicationsChart'), {
            type: 'doughnut',
            data: {
                labels: pubTypes.length ? pubTypes : ['Article', 'Conférence', 'Chapitre', 'Thèse'],
                datasets: [{
                    data: pubCounts.length ? pubCounts : [12, 8, 5, 3],
                    backgroundColor: colors.green.slice(0, 4),
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 12,
                                weight: '500'
                            }
                        }
                    }
                },
                cutout: '65%',
                animation: {
                    animateRotate: true,
                    duration: 1200
                }
            }
        });

        // ============================================
        // GRAPHIQUE 2 - PROFESSEURS PAR GRADE
        // ============================================
        const grades = professeursByGrade.map(item => item.grade);
        const gradeCounts = professeursByGrade.map(item => item.total);

        new Chart(document.getElementById('gradesChart'), {
            type: 'pie',
            data: {
                labels: grades.length ? grades : ['Doctorant', 'Docteur'],
                datasets: [{
                    data: gradeCounts.length ? gradeCounts : [15, 10],
                    backgroundColor: colors.purple.slice(0, 2),
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 12,
                                weight: '500'
                            }
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    duration: 1200
                }
            }
        });


        // ============================================
        // EFFET 3D SUR LES CARTES STATISTIQUES
        // ============================================
        const statCards = document.querySelectorAll('.stat-card-3d');
        statCards.forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 25;
                const rotateY = (centerX - x) / 25;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px) translateZ(20px) scale(1.02)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0) scale(1)';
            });
        });

        // ============================================
        // EFFET 3D SUR LES CARTES DE GRAPHIQUES
        // ============================================
        const chartCards = document.querySelectorAll('.chart-card-3d');
        chartCards.forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 30;
                const rotateY = (centerX - x) / 30;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px) translateZ(15px)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0)';
            });
        });
    });
</script>
@endsection