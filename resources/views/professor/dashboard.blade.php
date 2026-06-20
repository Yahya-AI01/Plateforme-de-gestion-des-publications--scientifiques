@extends('layouts.app')

@section('title', 'Dashboard Professeur - EMSI')

@push('styles')
<style>
    /* ============================================
       DASHBOARD PROFESSEUR - STYLES 3D
       ============================================ */
    
    /* Animation d'entrée */
    @keyframes slideInLeft {
        0% { transform: translateX(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    @keyframes slideInRight {
        0% { transform: translateX(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    @keyframes fadeInUp {
        0% { transform: translateY(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    .slide-in-left {
        animation: slideInLeft 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .slide-in-right {
        animation: slideInRight 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards 0.1s;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        opacity: 0;
    }

    /* ============================================
       SIDEBAR 3D
       ============================================ */
    .sidebar-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        padding: 16px 12px;
        border: 1px solid rgba(0, 168, 89, 0.06);
        transform: translateZ(10px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: sticky;
        top: 20px;
    }

    .sidebar-3d:hover {
        transform: translateZ(20px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.08);
    }

    .sidebar-3d .list-group-item {
        border: none;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 4px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: transparent;
        color: #4a5568;
        font-weight: 500;
        transform: translateZ(0);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
    }

    .sidebar-3d .list-group-item i {
        width: 22px;
        text-align: center;
        color: #00a859;
        transition: all 0.3s ease;
        margin-right: 12px;
    }

    .sidebar-3d .list-group-item:hover {
        background: rgba(0, 168, 89, 0.06);
        transform: translateX(5px) translateZ(10px);
        color: #1a202c;
    }

    .sidebar-3d .list-group-item:hover i {
        transform: scale(1.1);
    }

    .sidebar-3d .list-group-item.active {
        background: linear-gradient(135deg, #00a859, #008542) !important;
        color: white !important;
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.3);
        transform: translateZ(10px);
    }

    .sidebar-3d .list-group-item.active i {
        color: white !important;
    }

    /* Statistiques dans la sidebar */
    .sidebar-stats {
        background: linear-gradient(135deg, rgba(0,168,89,0.04), rgba(0,133,66,0.02));
        border-radius: 10px;
        border: 1px solid rgba(0,168,89,0.06);
        padding: 14px 16px;
        margin-top: 16px;
    }

    .sidebar-stats .stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 4px 0;
        font-size: 0.85rem;
        color: #4a5568;
    }

    .sidebar-stats .stat-item .stat-value {
        font-weight: 700;
        padding: 1px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
    }

    .sidebar-stats .stat-item .stat-value.green {
        background: rgba(0, 168, 89, 0.12);
        color: #00a859;
    }

    .sidebar-stats .stat-item .stat-value.blue {
        background: rgba(66, 153, 225, 0.12);
        color: #3182ce;
    }

    .sidebar-stats .stat-item .stat-value.purple {
        background: rgba(128, 90, 213, 0.12);
        color: #6b46c1;
    }

    .sidebar-stats .stat-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 8px;
        margin-top: 6px;
        border-top: 1px solid rgba(0,168,89,0.08);
        font-weight: 600;
        color: #1a202c;
    }

    .sidebar-stats .stat-total .total-value {
        font-weight: 700;
        color: #00a859;
        font-size: 1rem;
    }

    /* Carte de profil dans la sidebar */
    .sidebar-profile {
        background: linear-gradient(135deg, rgba(0,168,89,0.06), rgba(0,133,66,0.02));
        border-radius: 12px;
        padding: 12px 14px;
        border: 1px solid rgba(0,168,89,0.08);
        margin-top: 12px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sidebar-profile:hover {
        transform: translateZ(12px);
        box-shadow: 0 8px 25px rgba(0,168,89,0.06);
    }

    .sidebar-profile .profile-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a859, #008542);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0,168,89,0.2);
    }

    .sidebar-profile .profile-info {
        flex: 1;
        min-width: 0;
    }

    .sidebar-profile .profile-info .profile-name {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.85rem;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sidebar-profile .profile-info .profile-status {
        color: #718096;
        font-size: 0.65rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .sidebar-profile .profile-info .profile-status .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #48bb78;
        display: inline-block;
    }

    /* Bouton déconnexion dans la sidebar */
    .sidebar-logout {
        margin-top: 12px;
        width: 100%;
    }

    .sidebar-logout .btn-logout {
        border: 2px solid #e2e8f0;
        color: #4a5568;
        border-radius: 10px;
        padding: 10px 16px;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: transparent;
        transform: translateZ(0);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        border: none;
        cursor: pointer;
    }

    .sidebar-logout .btn-logout:hover {
        color: #e53e3e;
        background: rgba(229,62,62,0.05);
        transform: translateY(-2px) translateZ(10px);
        box-shadow: 0 8px 25px rgba(229,62,62,0.08);
    }

    .sidebar-logout .btn-logout i {
        font-size: 1rem;
    }

    /* ============================================
       CARTES STATISTIQUES 3D - TAILLE RÉDUITE
       ============================================ */
    .stat-card-3d {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        min-height: 100px;
        display: flex;
        align-items: center;
        padding: 12px 18px;
    }

    .stat-card-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 120px;
        height: 120px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulseGlow 3s ease-in-out infinite;
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.05); }
    }

    .stat-card-3d:hover {
        transform: translateY(-5px) translateZ(15px) scale(1.01);
        box-shadow: 0 15px 40px rgba(0, 168, 89, 0.15) !important;
    }

    .stat-card-3d .stat-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 2.5rem;
        opacity: 0.12;
        color: white;
    }

    .stat-card-3d .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: white;
        line-height: 1.2;
        text-shadow: 0 2px 8px rgba(0,0,0,0.08);
        position: relative;
        z-index: 1;
        margin-bottom: 0;
    }

    .stat-card-3d .stat-label {
        color: rgba(255,255,255,0.85);
        font-weight: 500;
        font-size: 0.75rem;
        margin: 0;
        position: relative;
        z-index: 1;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .stat-card-3d .stat-trend {
        position: absolute;
        bottom: 8px;
        right: 14px;
        background: rgba(255,255,255,0.12);
        padding: 1px 10px;
        border-radius: 50px;
        font-size: 0.6rem;
        color: white;
        font-weight: 600;
        z-index: 1;
    }

    /* Couleurs des cartes stats */
    .stat-card-3d.green {
        background: linear-gradient(135deg, #00a859 0%, #008542 100%);
        box-shadow: 0 6px 20px rgba(0, 168, 89, 0.2);
    }

    .stat-card-3d.blue {
        background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
        box-shadow: 0 6px 20px rgba(66, 153, 225, 0.2);
    }

    .stat-card-3d.purple {
        background: linear-gradient(135deg, #805ad5 0%, #6b46c1 100%);
        box-shadow: 0 6px 20px rgba(128, 90, 213, 0.2);
    }

    .stat-card-3d.orange {
        background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
        box-shadow: 0 6px 20px rgba(237, 137, 54, 0.2);
    }

    /* ============================================
       CARTES DE CONTENU 3D
       ============================================ */
    .content-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 14px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .content-card-3d:hover {
        transform: translateY(-3px) translateZ(12px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .content-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .content-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
    }

    .content-card-3d .card-header-3d h5 i {
        color: #00a859;
    }

    .content-card-3d .card-body-3d {
        padding: 16px 20px;
    }

    /* ============================================
       BIENVENUE 3D
       ============================================ */
    .welcome-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.04), rgba(0, 133, 66, 0.02));
        border-radius: 14px;
        padding: 20px 24px;
        border: 1px solid rgba(0, 168, 89, 0.08);
        transform: translateZ(5px);
        transition: all 0.4s ease;
    }

    .welcome-3d:hover {
        transform: translateZ(12px);
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.04);
    }

    .welcome-3d h2 {
        font-weight: 700;
        color: #1a202c;
        font-size: 1.3rem;
        margin: 0;
    }

    .welcome-3d h2 i {
        color: #00a859;
    }

    .welcome-3d .professor-info {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .welcome-3d .professor-info .badge-3d {
        font-size: 0.7rem;
        padding: 3px 14px;
        border-radius: 50px;
        font-weight: 600;
    }

    .badge-3d-green {
        background: rgba(0, 168, 89, 0.12);
        color: #00a859;
    }

    .badge-3d-blue {
        background: rgba(66, 153, 225, 0.12);
        color: #3182ce;
    }

    .badge-3d-purple {
        background: rgba(128, 90, 213, 0.12);
        color: #6b46c1;
    }

    .badge-3d-orange {
        background: rgba(237, 137, 54, 0.12);
        color: #dd6b20;
    }

    /* ============================================
       LISTE DES PUBLICATIONS 3D
       ============================================ */
    .publication-item-3d {
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 10px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: rgba(255, 255, 255, 0.6);
        transform: translateZ(0);
    }

    .publication-item-3d:hover {
        border-color: rgba(0, 168, 89, 0.15);
        background: rgba(0, 168, 89, 0.02);
        transform: translateX(4px) translateZ(8px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
    }

    .publication-item-3d .pub-title {
        font-weight: 600;
        color: #1a202c;
        margin: 0;
        font-size: 0.9rem;
    }

    .publication-item-3d .pub-meta {
        color: #718096;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    /* ============================================
       NOTIFICATIONS 3D
       ============================================ */
    .notification-item-3d {
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 8px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.5);
        border-left: 3px solid transparent;
        transform: translateZ(0);
    }

    .notification-item-3d:hover {
        background: rgba(0, 168, 89, 0.03);
        transform: translateX(4px) translateZ(8px);
    }

    .notification-item-3d.unread {
        border-left-color: #00a859;
        background: rgba(0, 168, 89, 0.04);
    }

    .notification-item-3d .notif-title {
        font-weight: 600;
        color: #1a202c;
        margin: 0;
        font-size: 0.85rem;
    }

    .notification-item-3d .notif-text {
        color: #718096;
        font-size: 0.8rem;
        margin: 2px 0 0;
    }

    .notification-item-3d .notif-time {
        color: #a0aec0;
        font-size: 0.65rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .sidebar-3d {
            position: relative;
            top: 0;
            margin-bottom: 24px;
        }
    }

    @media (max-width: 768px) {
        .stat-card-3d {
            min-height: 80px;
            padding: 10px 14px;
        }

        .stat-card-3d .stat-number {
            font-size: 1.4rem;
        }

        .stat-card-3d .stat-icon {
            font-size: 2rem;
        }

        .stat-card-3d .stat-label {
            font-size: 0.65rem;
        }

        .welcome-3d h2 {
            font-size: 1.1rem;
        }

        .welcome-3d {
            padding: 16px 18px;
        }

        .content-card-3d .card-header-3d {
            padding: 12px 16px;
        }

        .content-card-3d .card-body-3d {
            padding: 14px 16px;
        }

        .publication-item-3d {
            padding: 10px 14px;
        }

        .publication-item-3d .pub-title {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 480px) {
        .stat-card-3d {
            min-height: 70px;
            padding: 8px 12px;
        }

        .stat-card-3d .stat-number {
            font-size: 1.2rem;
        }

        .stat-card-3d .stat-icon {
            font-size: 1.6rem;
        }

        .stat-card-3d .stat-label {
            font-size: 0.6rem;
        }

        .welcome-3d h2 {
            font-size: 0.95rem;
        }

        .welcome-3d .professor-info .badge-3d {
            font-size: 0.6rem;
            padding: 2px 10px;
        }

        .notification-item-3d .notif-title {
            font-size: 0.75rem;
        }

        .notification-item-3d .notif-text {
            font-size: 0.7rem;
        }
    }

    /* Scrollbar personnalisée */
    .scrollable-list {
        max-height: 350px;
        overflow-y: auto;
    }

    .scrollable-list::-webkit-scrollbar {
        width: 4px;
    }

    .scrollable-list::-webkit-scrollbar-track {
        background: transparent;
    }

    .scrollable-list::-webkit-scrollbar-thumb {
        background: #00a859;
        border-radius: 4px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-4" style="perspective: 1200px;">
    <div class="row">
        <!-- CONTENU PRINCIPAL (plein écran, sidebar supprimée) -->
        <div class="col-12 slide-in-right">
            
            <!-- En-tête de bienvenue 3D -->
            <div class="welcome-3d fade-in-up">
                <h2>
                    <i class="fas fa-user-graduate me-2"></i>
                    Bienvenue, {{ $professor->grade }}. {{ $professor->prenom }} {{ $professor->nom }}
                </h2>
                <div class="professor-info">
                    <span class="badge-3d badge-3d-green">
                        <i class="fas fa-microscope me-1"></i> {{ $professor->domaine }}
                    </span>
                    @if($professor->equipe)
                        <span class="badge-3d badge-3d-blue">
                            <i class="fas fa-users me-1"></i> Équipe {{ $professor->equipe->nom_equipe }}
                        </span>
                    @else
                        <span class="badge-3d" style="background: rgba(237, 137, 54, 0.12); color: #dd6b20; font-size: 0.7rem; padding: 3px 14px; border-radius: 50px; font-weight: 600;">
                            <i class="fas fa-info-circle me-1"></i> Aucune équipe assignée
                        </span>
                    @endif
                    <span style="color: #a0aec0; font-size: 0.75rem; margin-left: auto;">
                        <i class="fas fa-calendar-alt me-1"></i>
                        {{ now()->format('d/m/Y') }}
                    </span>
                </div>
            </div>

            <!-- Cartes statistiques 3D -->
            <div class="row mt-4">
                <div class="col-md-3 col-6 fade-in-up">
                    <div class="stat-card-3d green">
                        <div class="card-body" style="padding: 0;">
                            <div class="stat-number" id="mesPublications">{{ $stats['mesPublications'] ?? 0 }}</div>
                            <p class="stat-label">Mes Publications</p>
                            <span class="stat-trend"><i class="fas fa-arrow-up me-1"></i>{{ $stats['mesPublications'] ?? 0 }}</span>
                        </div>
                        <i class="fas fa-file-alt stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.1s;">
                    <div class="stat-card-3d blue">
                        <div class="card-body" style="padding: 0;">
                            <div class="stat-number" id="equipePublications">{{ $stats['equipePublications'] ?? 0 }}</div>
                            <p class="stat-label">Publications Équipe</p>
                            <span class="stat-trend"><i class="fas fa-users me-1"></i>Équipe</span>
                        </div>
                        <i class="fas fa-users stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.2s;">
                    <div class="stat-card-3d purple">
                        <div class="card-body" style="padding: 0;">
                            <div class="stat-number" id="citations">{{ $stats['citations'] ?? 0 }}</div>
                            <p class="stat-label">Citations</p>
                            <span class="stat-trend"><i class="fas fa-quote-right me-1"></i>Total</span>
                        </div>
                        <i class="fas fa-quote-right stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.3s;">
                    <div class="stat-card-3d orange">
                        <div class="card-body" style="padding: 0;">
                            <div class="stat-number">
                                {{ ($stats['mesPublications'] ?? 0) + ($stats['equipePublications'] ?? 0) }}
                            </div>
                            <p class="stat-label">Total Publications</p>
                            <span class="stat-trend"><i class="fas fa-book me-1"></i>Total</span>
                        </div>
                        <i class="fas fa-book-open stat-icon"></i>
                    </div>
                </div>
            </div>

            <!-- Mes publications récentes -->
            <div class="content-card-3d mt-4 fade-in-up">
                <div class="card-header-3d">
                    <h5>
                        <i class="fas fa-history"></i>
                        Mes publications récentes
                    </h5>
                    <a href="{{ route('professor.publications.index') }}" class="btn btn-sm" style="
                        background: rgba(0,168,89,0.08);
                        color: #00a859;
                        border-radius: 8px;
                        padding: 4px 14px;
                        font-weight: 600;
                        font-size: 0.75rem;
                        transition: all 0.3s ease;
                        text-decoration: none;
                    "
                    onmouseover="this.style.background='rgba(0,168,89,0.15)'; this.style.transform='translateX(3px)'"
                    onmouseout="this.style.background='rgba(0,168,89,0.08)'; this.style.transform='translateX(0)'">
                        Voir toutes <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body-3d scrollable-list">
                    @if($mesPublications->isEmpty())
                        <div class="text-center py-4">
                            <i class="fas fa-book fa-3x" style="color: #e2e8f0;"></i>
                            <p class="text-muted mt-2" style="font-size: 0.9rem;">Vous n'avez pas encore de publications</p>
                            <a href="{{ route('professor.publications.create') }}" class="btn btn-sm" style="
                                background: linear-gradient(135deg, #00a859, #008542);
                                color: white;
                                border-radius: 8px;
                                padding: 8px 20px;
                                font-weight: 600;
                                font-size: 0.85rem;
                                transition: all 0.3s ease;
                                text-decoration: none;
                                display: inline-block;
                            "
                            onmouseover="this.style.transform='translateY(-2px) scale(1.02)'; this.style.boxShadow='0 6px 20px rgba(0,168,89,0.25)'"
                            onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='none'">
                                <i class="fas fa-plus me-2"></i>Créer ma première publication
                            </a>
                        </div>
                    @else
                        @foreach($mesPublications as $publication)
                            <div class="publication-item-3d">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div style="flex: 1;">
                                        <p class="pub-title">{{ Str::limit($publication->titre, 55) }}</p>
                                        <div class="pub-meta">
                                            <span class="badge-3d badge-3d-green" style="font-size: 0.65rem; padding: 1px 10px; border-radius: 50px; font-weight: 600;">{{ $publication->type }}</span>
                                            <span class="badge-3d badge-3d-blue" style="font-size: 0.65rem; padding: 1px 10px; border-radius: 50px; font-weight: 600;">{{ $publication->annee }}</span>
                                            <span>{{ $publication->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <div style="display: flex; gap: 4px; flex-shrink: 0; margin-left: 8px;">
                                        <a href="{{ route('professor.publications.edit', $publication) }}" 
                                           class="btn btn-sm" style="
                                               background: rgba(0,168,89,0.06);
                                               color: #00a859;
                                               border-radius: 6px;
                                               padding: 2px 8px;
                                               transition: all 0.3s ease;
                                               text-decoration: none;
                                           "
                                           onmouseover="this.style.background='rgba(0,168,89,0.12)'; this.style.transform='scale(1.05)'"
                                           onmouseout="this.style.background='rgba(0,168,89,0.06)'; this.style.transform='scale(1)'">
                                            <i class="fas fa-edit" style="font-size: 0.7rem;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Publications de l'équipe -->
            @if($professor->equipe && $publicationsEquipe->isNotEmpty())
                <div class="content-card-3d mt-4 fade-in-up">
                    <div class="card-header-3d">
                        <h5>
                            <i class="fas fa-users" style="color: #4299e1;"></i>
                            Publications récentes de mon équipe
                        </h5>
                    </div>
                    <div class="card-body-3d scrollable-list">
                        @foreach($publicationsEquipe as $publication)
                            @if($publication->auteur_principal_id != $professor->id)
                                <div class="publication-item-3d">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <p class="pub-title">{{ Str::limit($publication->titre, 50) }}</p>
                                            <div class="pub-meta">
                                                <span class="badge-3d badge-3d-purple" style="font-size: 0.65rem; padding: 1px 10px; border-radius: 50px; font-weight: 600;">
                                                    <i class="fas fa-user me-1"></i>
                                                    {{ $publication->auteurPrincipal->prenom }} {{ $publication->auteurPrincipal->nom }}
                                                </span>
                                                <span class="badge-3d badge-3d-blue" style="font-size: 0.65rem; padding: 1px 10px; border-radius: 50px; font-weight: 600;">{{ $publication->type }}</span>
                                                <span>{{ $publication->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Notifications -->
            <div class="content-card-3d mt-4 fade-in-up">
                <div class="card-header-3d">
                    <h5>
                        <i class="fas fa-bell" style="color: #ed8936;"></i>
                        Notifications
                        <span style="
                            background: #fc8181;
                            color: white;
                            border-radius: 50px;
                            padding: 1px 10px;
                            font-size: 0.65rem;
                            font-weight: 600;
                            margin-left: 8px;
                        ">3</span>
                    </h5>
                </div>
                <div class="card-body-3d">
                    <div class="notification-item-3d unread">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="notif-title">Nouvelle publication dans votre équipe</p>
                                <p class="notif-text">"{{ $publicationsEquipe->first()->titre ?? 'Nouvelle étude sur...' }}"</p>
                            </div>
                            <span class="notif-time"><i class="fas fa-clock me-1"></i>Il y a 2h</span>
                        </div>
                    </div>
                    <div class="notification-item-3d">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="notif-title">Mise à jour de profil recommandée</p>
                                <p class="notif-text">Complétez vos informations pour améliorer votre visibilité</p>
                            </div>
                            <span class="notif-time"><i class="fas fa-clock me-1"></i>Hier</span>
                        </div>
                    </div>
                    <div class="notification-item-3d">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="notif-title">Conférence à venir</p>
                                <p class="notif-text">Conférence internationale sur l'IA à 14h00</p>
                            </div>
                            <span class="notif-time"><i class="fas fa-clock me-1"></i>Demain</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // === Marquer les notifications comme lues ===
        const notifications = document.querySelectorAll('.notification-item-3d');
        notifications.forEach(notif => {
            notif.addEventListener('click', function() {
                this.classList.remove('unread');
                this.style.background = 'rgba(255, 255, 255, 0.5)';
                this.style.borderLeftColor = 'transparent';
            });
        });

        // === Animation de compteur (effet de décompte) ===
        function animateNumber(element, target, duration = 800) {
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

        // === Animation des statistiques ===
        const stats = document.querySelectorAll('.stat-number');
        stats.forEach(stat => {
            const target = parseInt(stat.textContent) || 0;
            if (target > 0) {
                animateNumber(stat, target, 600);
            }
        });

        // === Effet 3D sur les cartes stats ===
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
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px) translateZ(15px) scale(1.01)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0) scale(1)';
            });
        });
    });
</script>
@endpush