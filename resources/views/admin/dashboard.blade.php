@extends('layouts.app')

@section('title', 'Tableau de Bord Admin - EMSI')

@push('styles')
<style>
    /* ============================================
       TABLEAU DE BORD ADMIN - STYLES 3D
       ============================================ */
    
    /* Animations d'entrée */
    @keyframes fadeInUp {
        0% { transform: translateY(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    @keyframes slideInLeft {
        0% { transform: translateX(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    @keyframes slideInRight {
        0% { transform: translateX(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.05); }
    }

    @keyframes floatCard {
        0%, 100% { transform: translateY(0) translateZ(0); }
        50% { transform: translateY(-5px) translateZ(10px); }
    }

    .fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .slide-in-left {
        animation: slideInLeft 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .slide-in-right {
        animation: slideInRight 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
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
       EN-TÊTE 3D
       ============================================ */
    .dashboard-header-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        padding: 20px 24px;
        margin-bottom: 28px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        border: 1px solid rgba(0, 168, 89, 0.06);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        transform: translateZ(10px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .dashboard-header-3d:hover {
        transform: translateZ(20px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .dashboard-header-3d h1 {
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        font-size: 1.6rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dashboard-header-3d h1 i {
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

    .dashboard-header-3d .btn-toolbar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-3d-outline {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 8px 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        text-decoration: none;
        color: #4a5568;
        background: white;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-3d-outline:hover {
        background: rgba(0, 168, 89, 0.06);
        border-color: #00a859;
        transform: translateY(-2px) translateZ(10px);
        color: #2d3748;
    }

    .btn-3d-primary-sm {
        background: linear-gradient(135deg, #00a859, #008542);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 8px 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
        cursor: pointer;
        border: none;
    }

    .btn-3d-primary-sm:hover {
        transform: translateY(-2px) translateZ(10px);
        box-shadow: 0 8px 25px rgba(0, 168, 89, 0.3);
        color: white;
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
        padding: 20px 22px;
        background: white;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        height: 100%;
    }

    .stat-card-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(0, 168, 89, 0.04) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulseGlow 3s ease-in-out infinite;
        pointer-events: none;
    }

    .stat-card-3d:hover {
        transform: translateY(-5px) translateZ(20px) scale(1.01);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.08);
    }

    .stat-card-3d .stat-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 2.8rem;
        opacity: 0.08;
        color: #00a859;
        pointer-events: none;
    }

    .stat-card-3d .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1a202c;
        line-height: 1.2;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .stat-card-3d .stat-label {
        color: #718096;
        font-weight: 500;
        font-size: 0.85rem;
        margin: 2px 0 0;
        position: relative;
        z-index: 1;
    }

    .stat-card-3d .stat-badge {
        display: inline-block;
        padding: 2px 14px;
        border-radius: 50px;
        font-size: 0.65rem;
        font-weight: 600;
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
        margin-top: 6px;
        position: relative;
        z-index: 1;
    }

    .stat-card-3d .stat-badge i {
        font-size: 0.5rem;
        margin-right: 4px;
    }

    .stat-card-3d.border-left {
        border-left: 4px solid #00a859;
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
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chart-card-3d .card-header-3d h6 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
    }

    .chart-card-3d .card-header-3d h6 i {
        color: #00a859;
    }

    .chart-card-3d .card-body-3d {
        padding: 20px;
    }

    .chart-container-3d {
        height: 250px;
        position: relative;
    }

    /* ============================================
       TABLEAU PUBLICATIONS RÉCENTES 3D
       ============================================ */
    .table-card-3d {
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

    .table-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .table-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-card-3d .card-header-3d h6 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
    }

    .table-card-3d .card-header-3d h6 i {
        color: #00a859;
    }

    .table-card-3d .card-body-3d {
        padding: 0;
    }

    .table-3d-dashboard {
        margin: 0;
    }

    .table-3d-dashboard thead {
        background: rgba(0, 168, 89, 0.02);
    }

    .table-3d-dashboard thead th {
        padding: 12px 18px;
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: #4a5568;
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
    }

    .table-3d-dashboard tbody td {
        padding: 10px 18px;
        vertical-align: middle;
        border-color: rgba(0, 168, 89, 0.04);
        font-size: 0.85rem;
    }

    .table-3d-dashboard tbody tr {
        transition: all 0.3s ease;
    }

    .table-3d-dashboard tbody tr:hover {
        background: rgba(0, 168, 89, 0.02);
    }

    /* ============================================
       CLASSEMENT ÉQUIPES 3D
       ============================================ */
    .ranking-card-3d {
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

    .ranking-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .ranking-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 14px 20px;
    }

    .ranking-card-3d .card-header-3d h6 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
    }

    .ranking-card-3d .card-header-3d h6 i {
        color: #00a859;
    }

    .ranking-card-3d .card-body-3d {
        padding: 0;
    }

    .ranking-item-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 18px;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
        transition: all 0.3s ease;
    }

    .ranking-item-3d:last-child {
        border-bottom: none;
    }

    .ranking-item-3d:hover {
        background: rgba(0, 168, 89, 0.02);
        transform: translateX(5px);
    }

    .ranking-item-3d .rank-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        font-weight: 700;
        font-size: 0.75rem;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .ranking-item-3d .rank-number.top1 {
        background: linear-gradient(135deg, #f6ad55, #ed8936);
        color: white;
    }

    .ranking-item-3d .rank-number.top2 {
        background: linear-gradient(135deg, #a0aec0, #718096);
        color: white;
    }

    .ranking-item-3d .rank-number.top3 {
        background: linear-gradient(135deg, #fbd38d, #f6ad55);
        color: white;
    }

    .ranking-item-3d .rank-number.normal {
        background: rgba(0, 168, 89, 0.06);
        color: #4a5568;
    }

    .ranking-item-3d .team-name {
        font-weight: 500;
        color: #1a202c;
        font-size: 0.85rem;
        flex: 1;
    }

    .ranking-item-3d .team-pubs {
        font-weight: 600;
        color: #00a859;
        font-size: 0.85rem;
        background: rgba(0, 168, 89, 0.06);
        padding: 2px 14px;
        border-radius: 50px;
    }

    /* ============================================
       TIMELINE 3D
       ============================================ */
    .timeline-3d {
        padding: 4px 0;
    }

    .timeline-item-3d {
        position: relative;
        padding-left: 28px;
        padding-bottom: 16px;
        border-left: 2px solid rgba(0, 168, 89, 0.1);
        transition: all 0.3s ease;
    }

    .timeline-item-3d:last-child {
        border-left: none;
        padding-bottom: 0;
    }

    .timeline-item-3d::before {
        content: '';
        position: absolute;
        left: -6px;
        top: 4px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #00a859;
        border: 2px solid white;
        box-shadow: 0 2px 10px rgba(0, 168, 89, 0.2);
        transition: all 0.3s ease;
    }

    .timeline-item-3d:hover::before {
        transform: scale(1.3);
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.3);
    }

    .timeline-item-3d:hover {
        transform: translateX(5px);
    }

    .timeline-item-3d .timeline-title {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.85rem;
        margin: 0;
    }

    .timeline-item-3d .timeline-desc {
        color: #718096;
        font-size: 0.8rem;
        margin: 2px 0 0;
    }

    .timeline-item-3d .timeline-time {
        color: #a0aec0;
        font-size: 0.7rem;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 2px;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .dashboard-header-3d h1 {
            font-size: 1.2rem;
        }

        .dashboard-header-3d h1 i {
            font-size: 1rem;
            padding: 8px 12px;
        }

        .stat-card-3d .stat-number {
            font-size: 1.8rem;
        }

        .stat-card-3d .stat-icon {
            font-size: 2.2rem;
        }

        .chart-container-3d {
            height: 200px;
        }
    }

    @media (max-width: 768px) {
        .dashboard-header-3d {
            padding: 16px 18px;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .dashboard-header-3d h1 {
            justify-content: center;
        }

        .dashboard-header-3d .btn-toolbar {
            justify-content: center;
        }

        .stat-card-3d .stat-number {
            font-size: 1.5rem;
        }

        .stat-card-3d .stat-icon {
            font-size: 1.8rem;
        }

        .table-3d-dashboard {
            font-size: 0.8rem;
        }

        .table-3d-dashboard thead th,
        .table-3d-dashboard tbody td {
            padding: 8px 12px;
        }

        .ranking-item-3d {
            padding: 8px 14px;
        }

        .timeline-item-3d {
            padding-left: 22px;
            padding-bottom: 12px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-header-3d h1 {
            font-size: 1rem;
        }

        .stat-card-3d .stat-number {
            font-size: 1.2rem;
        }

        .stat-card-3d {
            padding: 16px 18px;
        }

        .chart-container-3d {
            height: 160px;
        }

        .table-3d-dashboard {
            font-size: 0.7rem;
        }

        .table-3d-dashboard thead th,
        .table-3d-dashboard tbody td {
            padding: 6px 8px;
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
<div class="container-fluid" style="perspective: 1200px;">
    <div class="row">
        <!-- Sidebar 3D -->
        <div class="col-md-3 col-lg-2 d-md-block">
            <div class="sidebar-wrapper-3d">
                @include('layouts.partials.admin-sidebar')
            </div>
        </div>

        <!-- Contenu principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            
            <!-- En-tête 3D -->
            <div class="dashboard-header-3d fade-in-up">
                <h1>
                    <i class="fas fa-tachometer-alt"></i>
                    Tableau de Bord Administratif
                </h1>
                <div class="btn-toolbar">
                    <button class="btn-3d-outline" id="exportDashboard">
                        <i class="fas fa-file-pdf"></i> Exporter PDF
                    </button>
                    <button class="btn-3d-primary-sm" id="refreshDashboard">
                        <i class="fas fa-sync-alt"></i> Actualiser
                    </button>
                </div>
            </div>

            <!-- KPI Cards 3D -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4 fade-in-up">
                    <div class="stat-card-3d border-left">
                        <div class="stat-number count-up" data-target="{{ $stats['totalPublications'] ?? 0 }}">0</div>
                        <p class="stat-label">Publications totales</p>
                        <span class="stat-badge">
                            <i class="fas fa-arrow-up"></i> 12% ce mois
                        </span>
                        <i class="fas fa-book stat-icon"></i>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4 fade-in-up" style="animation-delay: 0.1s;">
                    <div class="stat-card-3d border-left" style="border-left-color: #4299e1;">
                        <div class="stat-number count-up" data-target="{{ $stats['totalProfesseurs'] ?? 0 }}">0</div>
                        <p class="stat-label">Professeurs actifs</p>
                        @php
                            $docteurs = 0;
                            $doctorants = 0;
                            try {
                                $docteurs = \App\Models\Professor::where('grade', 'Docteur')->count();
                                $doctorants = \App\Models\Professor::where('grade', 'Doctorant')->count();
                            } catch (\Exception $e) {}
                        @endphp
                        <span class="stat-badge">
                            <i class="fas fa-user-graduate"></i> {{ $docteurs }} Docteurs, {{ $doctorants }} Doctorants
                        </span>
                        <i class="fas fa-user-graduate stat-icon"></i>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4 fade-in-up" style="animation-delay: 0.2s;">
                    <div class="stat-card-3d border-left" style="border-left-color: #805ad5;">
                        <div class="stat-number count-up" data-target="{{ $stats['totalEquipes'] ?? 0 }}">0</div>
                        <p class="stat-label">Équipes de recherche</p>
                        @if($equipes->isNotEmpty() && isset($equipes->first()->nom_equipe))
                        <span class="stat-badge">
                            <i class="fas fa-trophy"></i> {{ $equipes->first()->nom_equipe }} : {{ $equipes->first()->publications_count ?? 0 }} pubs
                        </span>
                        @endif
                        <i class="fas fa-users stat-icon"></i>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4 fade-in-up" style="animation-delay: 0.3s;">
                    <div class="stat-card-3d border-left" style="border-left-color: #ed8936;">
                        <div class="stat-number count-up" data-target="{{ $stats['publicationsMois'] ?? 0 }}">0</div>
                        <p class="stat-label">Publications ce mois</p>
                        <span class="stat-badge">
                            <i class="fas fa-calendar-alt"></i> +3 vs mois dernier
                        </span>
                        <i class="fas fa-calendar-alt stat-icon"></i>
                    </div>
                </div>
            </div>

            <!-- Graphiques 3D -->
            <div class="row mb-4">
                <div class="col-xl-6 col-md-12 mb-4 fade-in-up" style="animation-delay: 0.15s;">
                    <div class="chart-card-3d">
                        <div class="card-header-3d">
                            <h6>
                                <i class="fas fa-chart-pie"></i>
                                Publications par équipe
                            </h6>
                            <select class="form-select form-select-sm w-auto" id="chartYearFilter" style="
                                border: 2px solid #e2e8f0;
                                border-radius: 10px;
                                padding: 4px 12px;
                                font-size: 0.75rem;
                                font-weight: 500;
                                background: white;
                            ">
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                            </select>
                        </div>
                        <div class="card-body-3d">
                            <div class="chart-container-3d">
                                <canvas id="teamPublicationsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-md-12 mb-4 fade-in-up" style="animation-delay: 0.25s;">
                    <div class="chart-card-3d">
                        <div class="card-header-3d">
                            <h6>
                                <i class="fas fa-chart-line"></i>
                                Évolution mensuelle des publications
                            </h6>
                        </div>
                        <div class="card-body-3d">
                            <div class="chart-container-3d">
                                <canvas id="monthlyTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Publications récentes et Activité -->
            <div class="row">
                <!-- Publications récentes -->
                <div class="col-lg-8 mb-4 fade-in-up" style="animation-delay: 0.2s;">
                    <div class="table-card-3d">
                        <div class="card-header-3d">
                            <h6>
                                <i class="fas fa-file-alt"></i>
                                Publications récentes
                            </h6>
                            <a href="{{ route('admin.publications.index') }}" class="btn-3d-primary-sm" style="padding: 4px 16px; font-size: 0.75rem;">
                                Voir toutes
                            </a>
                        </div>
                        <div class="card-body-3d">
                            <div class="table-responsive">
                                <table class="table table-3d-dashboard">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Auteur</th>
                                            <th>Équipe</th>
                                            <th>Date</th>
                                            <th>Type</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentPublicationsBody">
                                        @forelse($publicationsRecent as $publication)
                                        <tr>
                                            <td>{{ Str::limit($publication->titre, 45) }}</td>
                                            <td>
                                                @if($publication->auteurPrincipal)
                                                    {{ $publication->auteurPrincipal->prenom }} {{ $publication->auteurPrincipal->nom }}
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($publication->auteurPrincipal && $publication->auteurPrincipal->equipe)
                                                <span style="
                                                    background: rgba(0, 168, 89, 0.08);
                                                    color: #00a859;
                                                    padding: 2px 12px;
                                                    border-radius: 50px;
                                                    font-size: 0.7rem;
                                                    font-weight: 600;
                                                ">
                                                    {{ $publication->auteurPrincipal->equipe->nom_equipe }}
                                                </span>
                                                @else
                                                <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>{{ $publication->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <span style="
                                                    background: rgba(66, 153, 225, 0.1);
                                                    color: #3182ce;
                                                    padding: 2px 12px;
                                                    border-radius: 50px;
                                                    font-size: 0.65rem;
                                                    font-weight: 600;
                                                ">
                                                    {{ $publication->type ?? 'N/A' }}
                                                </span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center" style="color: #a0aec0; padding: 20px 0;">
                                                <i class="fas fa-book me-2"></i>Aucune publication récente
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite - Classement et Activité -->
                <div class="col-lg-4 mb-4">
                    <!-- Classement des équipes -->
                    <div class="ranking-card-3d fade-in-up" style="animation-delay: 0.25s;">
                        <div class="card-header-3d">
                            <h6>
                                <i class="fas fa-trophy"></i>
                                Classement des équipes
                            </h6>
                        </div>
                        <div class="card-body-3d">
                            <div id="teamRankingList">
                                @forelse($equipes as $index => $equipe)
                                <div class="ranking-item-3d">
                                    <div style="display: flex; align-items: center;">
                                        <span class="rank-number {{ $index < 3 ? 'top' . ($index + 1) : 'normal' }}">
                                            #{{ $index + 1 }}
                                        </span>
                                        <span class="team-name">{{ $equipe->nom_equipe ?? 'Équipe #' . ($index + 1) }}</span>
                                    </div>
                                    <span class="team-pubs">{{ $equipe->publications_count ?? 0 }} pubs</span>
                                </div>
                                @empty
                                <div class="ranking-item-3d" style="justify-content: center; color: #a0aec0;">
                                    Aucune équipe
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Activité récente -->
                    <div class="ranking-card-3d mt-4 fade-in-up" style="animation-delay: 0.35s;">
                        <div class="card-header-3d">
                            <h6>
                                <i class="fas fa-bell"></i>
                                Activité récente
                            </h6>
                        </div>
                        <div class="card-body-3d" style="padding: 16px 20px;">
                            <div class="timeline-3d" id="recentActivity">
                                <div class="timeline-item-3d">
                                    <p class="timeline-title">Nouvelle publication</p>
                                    <p class="timeline-desc">"IA et santé" par Dr. Dupont</p>
                                    <span class="timeline-time"><i class="fas fa-clock"></i> Il y a 2 heures</span>
                                </div>
                                <div class="timeline-item-3d">
                                    <p class="timeline-title">Professeur inscrit</p>
                                    <p class="timeline-desc">Dr. Martin s'est inscrit</p>
                                    <span class="timeline-time"><i class="fas fa-clock"></i> Il y a 5 heures</span>
                                </div>
                                <div class="timeline-item-3d">
                                    <p class="timeline-title">Mise à jour de profil</p>
                                    <p class="timeline-desc">Pr. Dubois a mis à jour son CV</p>
                                    <span class="timeline-time"><i class="fas fa-clock"></i> Hier, 14:30</span>
                                </div>
                                <div class="timeline-item-3d">
                                    <p class="timeline-title">Nouvelle équipe</p>
                                    <p class="timeline-desc">Équipe "Cybersécurité" créée</p>
                                    <span class="timeline-time"><i class="fas fa-clock"></i> 23/12/2024</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============================================
        // ANIMATION DES COMPTEURS
        // ============================================
        function animateCountUp(element, target, duration = 800) {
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
                animateCountUp(el, target, 1000);
            }
        });

        // ============================================
        // GRAPHIQUE 1 - PUBLICATIONS PAR ÉQUIPE
        // ============================================
        const ctx1 = document.getElementById('teamPublicationsChart').getContext('2d');
        const teamLabels = @json($equipes->pluck('nom_equipe')->toArray() ?? []);
        const teamData = @json($equipes->pluck('publications_count')->toArray() ?? []);

        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: teamLabels.length ? teamLabels : ['IA', 'Informatique', 'Mathématiques', 'Génie Civil'],
                datasets: [{
                    data: teamData.length ? teamData : [12, 19, 8, 5],
                    backgroundColor: [
                        '#00a859',
                        '#38a169',
                        '#48bb78',
                        '#68d391',
                        '#9ae6b4'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 11,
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
        // GRAPHIQUE 2 - ÉVOLUTION MENSUELLE
        // ============================================
        const ctx2 = document.getElementById('monthlyTrendChart').getContext('2d');
        
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
                datasets: [{
                    label: 'Publications 2024',
                    data: [3, 5, 7, 8, 6, 9, 10, 8, 12, 15, 18, 20],
                    borderColor: '#00a859',
                    backgroundColor: 'rgba(0, 168, 89, 0.06)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#00a859',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 5,
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            color: 'rgba(0, 168, 89, 0.04)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animation: {
                    duration: 1500
                }
            }
        });

        // ============================================
        // FILTRE PAR ANNÉE
        // ============================================
        document.getElementById('chartYearFilter').addEventListener('change', function() {
            // Simulation de mise à jour
            const btn = this;
            btn.style.opacity = '0.6';
            btn.style.transform = 'scale(0.95)';
            setTimeout(() => {
                btn.style.opacity = '1';
                btn.style.transform = 'scale(1)';
                alert('📊 Graphique mis à jour pour l\'année ' + this.value);
            }, 500);
        });

        // ============================================
        // EXPORT PDF
        // ============================================
        document.getElementById('exportDashboard').addEventListener('click', function() {
            if (confirm('📄 Exporter le tableau de bord en PDF ?')) {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Export...';
                this.disabled = true;
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-file-pdf"></i> Exporter PDF';
                    this.disabled = false;
                    alert('✅ Export PDF démarré !');
                }, 1500);
            }
        });

        // ============================================
        // ACTUALISATION
        // ============================================
        document.getElementById('refreshDashboard').addEventListener('click', function() {
            const originalHtml = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Actualisation...';
            this.disabled = true;
            setTimeout(() => {
                location.reload();
            }, 800);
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
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px) translateZ(20px) scale(1.01)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0) scale(1)';
            });
        });

        // ============================================
        // EFFET 3D SUR LES ÉLÉMENTS DE CLASSEMENT
        // ============================================
        const rankingItems = document.querySelectorAll('.ranking-item-3d');
        rankingItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(0, 168, 89, 0.02)';
                this.style.borderRadius = '8px';
                this.style.margin = '0 4px';
                this.style.padding = '10px 14px';
                this.style.transition = 'all 0.3s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.background = 'transparent';
                this.style.margin = '0';
                this.style.padding = '10px 18px';
            });
        });

        // ============================================
        // EFFET DE SURVOL SUR LA TIMELINE
        // ============================================
        const timelineItems = document.querySelectorAll('.timeline-item-3d');
        timelineItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(0, 168, 89, 0.02)';
                this.style.borderRadius = '8px';
                this.style.padding = '4px 12px';
                this.style.margin = '0 -12px';
                this.style.transition = 'all 0.3s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.background = 'transparent';
                this.style.padding = '0';
                this.style.margin = '0';
            });
        });
    });
</script>
@endpush