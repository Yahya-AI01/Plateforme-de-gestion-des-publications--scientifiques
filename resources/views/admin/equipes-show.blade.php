@extends('layouts.app')

@section('title', 'Détails Équipe - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE DÉTAILS ÉQUIPE - STYLES 3D
       ============================================ */
    
    /* Animations d'entrée */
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

    @keyframes iconPulse {
        0%, 100% { transform: scale(1) rotate(0deg); }
        25% { transform: scale(1.1) rotate(-3deg); }
        75% { transform: scale(0.95) rotate(3deg); }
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
    .header-actions-3d {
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

    .header-actions-3d:hover {
        transform: translateZ(20px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .header-actions-3d h2 {
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.6rem;
    }

    .header-actions-3d h2 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 1.4rem;
        animation: iconPulse 2s ease-in-out infinite;
    }

    .header-actions-3d .btn-back-3d {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 22px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #4a5568;
        background: white;
    }

    .header-actions-3d .btn-back-3d:hover {
        background: rgba(0, 168, 89, 0.06);
        border-color: #00a859;
        transform: translateY(-2px) translateZ(10px);
        color: #2d3748;
    }

    /* ============================================
       CARTE D'INFORMATIONS 3D
       ============================================ */
    .info-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .info-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .info-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 14px 20px;
    }

    .info-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
    }

    .info-card-3d .card-header-3d h5 i {
        color: #00a859;
    }

    .info-card-3d .card-body-3d {
        padding: 20px 20px;
    }

    .info-card-3d .team-name-3d {
        font-weight: 800;
        color: #1a202c;
        font-size: 1.5rem;
        margin: 0 0 6px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .info-card-3d .team-name-3d .badge-3d-status {
        font-size: 0.7rem;
        padding: 2px 14px;
        border-radius: 50px;
        background: rgba(72, 187, 120, 0.1);
        color: #276749;
        font-weight: 600;
    }

    .info-card-3d .team-description-3d {
        color: #4a5568;
        font-size: 0.95rem;
        line-height: 1.6;
        padding: 12px 16px;
        background: rgba(0, 168, 89, 0.02);
        border-radius: 10px;
        border-left: 3px solid #00a859;
        margin: 8px 0 16px;
    }

    /* ============================================
       CHEF D'ÉQUIPE 3D
       ============================================ */
    .chef-card-3d {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        background: rgba(0, 168, 89, 0.03);
        border-radius: 12px;
        border: 1px solid rgba(0, 168, 89, 0.06);
        transition: all 0.3s ease;
        margin-bottom: 16px;
    }

    .chef-card-3d:hover {
        background: rgba(0, 168, 89, 0.06);
        transform: translateX(5px);
    }

    .chef-card-3d .chef-avatar-3d {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(0, 168, 89, 0.15);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
    }

    .chef-card-3d .chef-avatar-3d:hover {
        transform: scale(1.1) translateZ(10px) rotate(5deg);
        border-color: #00a859;
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
    }

    .chef-card-3d .chef-avatar-placeholder-3d {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a859, #008542);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
        border: 3px solid rgba(0, 168, 89, 0.15);
        transition: all 0.3s ease;
    }

    .chef-card-3d .chef-avatar-placeholder-3d:hover {
        transform: scale(1.1) translateZ(10px);
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
    }

    .chef-card-3d .chef-info-3d .chef-name-3d {
        font-weight: 700;
        color: #1a202c;
        font-size: 1rem;
        margin: 0;
    }

    .chef-card-3d .chef-info-3d .chef-email-3d {
        color: #718096;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .chef-card-3d .chef-info-3d .chef-email-3d i {
        font-size: 0.7rem;
        color: #00a859;
    }

    /* ============================================
       STATS 3D
       ============================================ */
    .stat-item-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
    }

    .stat-item-3d:last-child {
        border-bottom: none;
    }

    .stat-item-3d .stat-label-3d {
        color: #718096;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .stat-item-3d .stat-label-3d i {
        color: #00a859;
        font-size: 0.8rem;
        width: 18px;
        text-align: center;
    }

    .stat-item-3d .stat-value-3d {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.9rem;
    }

    .stat-item-3d .stat-value-3d .badge-3d-members {
        background: rgba(66, 153, 225, 0.1);
        color: #3182ce;
        padding: 2px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* ============================================
       BOUTONS D'ACTION SUR LA CARTE INFO
       ============================================ */
    .action-buttons-3d {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .btn-action-3d-card {
        border: none;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-action-3d-card:hover {
        transform: translateY(-2px) translateZ(10px) scale(1.03);
    }

    .btn-action-3d-card.warning {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
        box-shadow: 0 4px 15px rgba(237, 137, 54, 0.2);
    }

    .btn-action-3d-card.warning:hover {
        box-shadow: 0 8px 25px rgba(237, 137, 54, 0.3);
        color: white;
    }

    .btn-action-3d-card.danger {
        background: linear-gradient(135deg, #fc8181, #e53e3e);
        color: white;
        box-shadow: 0 4px 15px rgba(229, 62, 62, 0.2);
    }

    .btn-action-3d-card.danger:hover {
        box-shadow: 0 8px 25px rgba(229, 62, 62, 0.3);
        color: white;
    }

    /* ============================================
       CARTE MEMBRES 3D
       ============================================ */
    .member-card-3d {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        overflow: hidden;
        height: 100%;
    }

    .member-card-3d:hover {
        transform: translateY(-3px) translateZ(10px);
        border-color: rgba(0, 168, 89, 0.12);
        box-shadow: 0 8px 25px rgba(0, 168, 89, 0.04);
    }

    .member-card-3d .member-avatar-3d {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(0, 168, 89, 0.1);
        transition: all 0.3s ease;
    }

    .member-card-3d .member-avatar-3d:hover {
        transform: scale(1.1);
        border-color: #00a859;
    }

    .member-card-3d .member-avatar-placeholder-3d {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a859, #008542);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .member-card-3d .member-name-3d {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.9rem;
        margin: 0;
    }

    .member-card-3d .member-email-3d {
        color: #718096;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .member-card-3d .member-email-3d i {
        font-size: 0.6rem;
        color: #00a859;
    }

    .member-card-3d .member-badge-3d {
        font-size: 0.6rem;
        padding: 2px 12px;
        border-radius: 50px;
        background: rgba(0, 168, 89, 0.06);
        color: #00a859;
        font-weight: 600;
        display: inline-block;
    }

    .btn-remove-member-3d {
        border: none;
        background: rgba(229, 62, 62, 0.06);
        color: #e53e3e;
        border-radius: 8px;
        padding: 4px 10px;
        transition: all 0.3s ease;
        font-size: 0.7rem;
        cursor: pointer;
    }

    .btn-remove-member-3d:hover {
        background: rgba(229, 62, 62, 0.12);
        transform: scale(1.05);
    }

    /* ============================================
       CARTE PUBLICATIONS 3D
       ============================================ */
    .pub-card-3d {
        border: 1px solid rgba(0, 168, 89, 0.04);
        border-radius: 10px;
        padding: 10px 14px;
        margin-bottom: 8px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.5);
    }

    .pub-card-3d:hover {
        background: rgba(0, 168, 89, 0.02);
        transform: translateX(5px);
        border-color: rgba(0, 168, 89, 0.08);
    }

    .pub-card-3d .pub-title-3d {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.85rem;
        margin: 0;
    }

    .pub-card-3d .pub-meta-3d {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.7rem;
        color: #718096;
        margin-top: 2px;
    }

    .pub-card-3d .pub-meta-3d .badge-3d-type {
        padding: 1px 10px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.6rem;
        background: rgba(66, 153, 225, 0.1);
        color: #3182ce;
    }

    /* ============================================
       MODAL 3D
       ============================================ */
    .modal-content-3d {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }

    .modal-content-3d .modal-header-3d {
        background: linear-gradient(135deg, #00a859, #008542);
        padding: 16px 24px;
        border: none;
        color: white;
    }

    .modal-content-3d .modal-header-3d .btn-close {
        filter: brightness(0) invert(1);
    }

    .modal-content-3d .modal-body-3d {
        padding: 24px;
    }

    .modal-content-3d .modal-footer-3d {
        padding: 16px 24px;
        border-top: 1px solid rgba(0, 168, 89, 0.06);
    }

    .modal-content-3d .form-control-3d-modal {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        width: 100%;
    }

    .modal-content-3d .form-control-3d-modal:focus {
        border-color: #00a859;
        box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1);
        outline: none;
    }

    /* ============================================
       ÉTAT VIDE 3D
       ============================================ */
    .empty-state-3d {
        text-align: center;
        padding: 30px 20px;
    }

    .empty-state-3d .empty-icon {
        font-size: 3rem;
        color: #e2e8f0;
        margin-bottom: 12px;
        display: block;
        animation: floatEmpty 3s ease-in-out infinite;
    }

    @keyframes floatEmpty {
        0%, 100% { transform: translateY(0) translateZ(0); }
        50% { transform: translateY(-8px) translateZ(8px); }
    }

    .empty-state-3d p {
        color: #a0aec0;
        margin: 0;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .header-actions-3d h2 {
            font-size: 1.2rem;
        }

        .header-actions-3d h2 i {
            font-size: 1rem;
            padding: 8px 12px;
        }

        .info-card-3d .team-name-3d {
            font-size: 1.2rem;
        }

        .chef-card-3d .chef-avatar-3d,
        .chef-card-3d .chef-avatar-placeholder-3d {
            width: 44px;
            height: 44px;
            font-size: 1rem;
        }
    }

    @media (max-width: 768px) {
        .header-actions-3d {
            padding: 16px 18px;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .header-actions-3d h2 {
            justify-content: center;
        }

        .header-actions-3d .btn-back-3d {
            justify-content: center;
        }

        .info-card-3d .team-name-3d {
            font-size: 1rem;
            flex-wrap: wrap;
        }

        .chef-card-3d {
            flex-wrap: wrap;
        }

        .member-card-3d .member-avatar-3d,
        .member-card-3d .member-avatar-placeholder-3d {
            width: 40px;
            height: 40px;
            font-size: 0.8rem;
        }

        .action-buttons-3d {
            flex-direction: column;
        }

        .action-buttons-3d .btn-action-3d-card {
            justify-content: center;
        }

        .pub-card-3d .pub-title-3d {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d h2 {
            font-size: 1rem;
        }

        .info-card-3d .team-name-3d {
            font-size: 0.9rem;
        }

        .chef-card-3d .chef-avatar-3d,
        .chef-card-3d .chef-avatar-placeholder-3d {
            width: 36px;
            height: 36px;
            font-size: 0.8rem;
        }

        .chef-card-3d .chef-info-3d .chef-name-3d {
            font-size: 0.85rem;
        }

        .member-card-3d .member-avatar-3d,
        .member-card-3d .member-avatar-placeholder-3d {
            width: 34px;
            height: 34px;
            font-size: 0.7rem;
        }

        .member-card-3d .member-name-3d {
            font-size: 0.8rem;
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
            <div class="header-actions-3d slide-in-left" style="animation-delay: 0.05s;">
                <h2>
                    <i class="fas fa-users"></i>
                    Détails de l'Équipe
                </h2>
                <a href="{{ route('admin.equipes.index') }}" class="btn-back-3d">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
            </div>

            <div class="row">
                <!-- Colonne gauche - Informations -->
                <div class="col-lg-4 mb-4">
                    <div class="info-card-3d fade-in-up" style="animation-delay: 0.1s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Informations
                            </h5>
                        </div>
                        <div class="card-body-3d">
                            <div class="team-name-3d">
                                {{ $equipe->nom_equipe }}
                                <span class="badge-3d-status">
                                    <i class="fas fa-circle" style="font-size: 0.4rem; vertical-align: middle;"></i>
                                    Active
                                </span>
                            </div>

                            @if($equipe->description)
                                <div class="team-description-3d">
                                    {{ $equipe->description }}
                                </div>
                            @endif

                            <!-- Chef d'équipe -->
                            <div style="margin-bottom: 16px;">
                                <strong style="color: #4a5568; font-size: 0.85rem; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-user-tie" style="color: #00a859;"></i>
                                    Chef d'équipe
                                </strong>
                                @if($equipe->chef)
                                    <div class="chef-card-3d">
                                        @if($equipe->chef->photo)
                                            <img src="{{ asset('storage/' . $equipe->chef->photo) }}"
                                                 class="chef-avatar-3d" 
                                                 alt="{{ $equipe->chef->prenom }}">
                                        @else
                                            <div class="chef-avatar-placeholder-3d">
                                                {{ strtoupper(substr($equipe->chef->prenom, 0, 1)) }}{{ strtoupper(substr($equipe->chef->nom, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="chef-info-3d">
                                            <p class="chef-name-3d">{{ $equipe->chef->prenom }} {{ $equipe->chef->nom }}</p>
                                            <p class="chef-email-3d">
                                                <i class="fas fa-envelope"></i>
                                                {{ $equipe->chef->email }}
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div style="padding: 12px 16px; background: rgba(0, 168, 89, 0.02); border-radius: 10px; border: 1px dashed rgba(0, 168, 89, 0.1);">
                                        <span style="color: #a0aec0; font-size: 0.85rem;">
                                            <i class="fas fa-minus"></i> Non assigné
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Statistiques -->
                            <div style="margin-bottom: 16px;">
                                <strong style="color: #4a5568; font-size: 0.85rem; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-chart-bar" style="color: #00a859;"></i>
                                    Statistiques
                                </strong>
                                <div style="margin-top: 8px;">
                                    <div class="stat-item-3d">
                                        <span class="stat-label-3d">
                                            <i class="fas fa-user-friends"></i> Membres
                                        </span>
                                        <span class="stat-value-3d">
                                            <span class="badge-3d-members">{{ $equipe->membres->count() }}</span>
                                        </span>
                                    </div>
                                    <div class="stat-item-3d">
                                        <span class="stat-label-3d">
                                            <i class="fas fa-book"></i> Publications
                                        </span>
                                        <span class="stat-value-3d">
                                            @php
                                                $pubCount = collect();
                                                foreach($equipe->membres as $membre) {
                                                    $pubCount = $pubCount->merge($membre->publications);
                                                }
                                                $pubCount = $pubCount->unique('id')->count();
                                            @endphp
                                            {{ $pubCount }}
                                        </span>
                                    </div>
                                    <div class="stat-item-3d">
                                        <span class="stat-label-3d">
                                            <i class="fas fa-calendar-alt"></i> Créée le
                                        </span>
                                        <span class="stat-value-3d">
                                            {{ $equipe->created_at->format('d/m/Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="action-buttons-3d">
                                <a href="{{ route('admin.equipes.edit', $equipe) }}" class="btn-action-3d-card warning">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <form action="{{ route('admin.equipes.destroy', $equipe) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-3d-card danger" 
                                            onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette équipe ?\nCette action est irréversible.')">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite - Membres et Publications -->
                <div class="col-lg-8">
                    
                    <!-- Membres -->
                    <div class="info-card-3d fade-in-up" style="animation-delay: 0.15s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-user-friends"></i>
                                Membres de l'Équipe
                                <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem; margin-left: 8px;">
                                    ({{ $equipe->membres->count() }})
                                </span>
                            </h5>
                            <button class="btn btn-sm" style="
                                background: linear-gradient(135deg, #00a859, #008542);
                                color: white;
                                border: none;
                                border-radius: 8px;
                                padding: 6px 16px;
                                font-weight: 600;
                                font-size: 0.8rem;
                                transition: all 0.3s ease;
                            "
                            onmouseover="this.style.transform='translateY(-2px) scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(0,168,89,0.3)'"
                            onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='none'"
                            data-bs-toggle="modal" data-bs-target="#addMemberModal">
                                <i class="fas fa-plus me-1"></i>Ajouter un membre
                            </button>
                        </div>
                        <div class="card-body-3d">
                            @if($equipe->membres->isEmpty())
                                <div class="empty-state-3d">
                                    <i class="fas fa-user-plus empty-icon"></i>
                                    <p>Aucun membre dans cette équipe</p>
                                </div>
                            @else
                                <div class="row">
                                    @foreach($equipe->membres as $membre)
                                        <div class="col-md-6 col-xl-6 mb-3">
                                            <div class="member-card-3d">
                                                <div class="card-body" style="padding: 14px 16px;">
                                                    <div class="d-flex align-items-center gap-12px">
                                                        @if($membre->photo)
                                                            <img src="{{ asset('storage/' . $membre->photo) }}"
                                                                 class="member-avatar-3d" 
                                                                 alt="{{ $membre->prenom }}">
                                                        @else
                                                            <div class="member-avatar-placeholder-3d">
                                                                {{ strtoupper(substr($membre->prenom, 0, 1)) }}{{ strtoupper(substr($membre->nom, 0, 1)) }}
                                                            </div>
                                                        @endif
                                                        <div style="flex: 1; min-width: 0;">
                                                            <p class="member-name-3d">{{ $membre->prenom }} {{ $membre->nom }}</p>
                                                            <p class="member-email-3d">
                                                                <i class="fas fa-envelope"></i>
                                                                {{ $membre->email }}
                                                            </p>
                                                            <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                                                <span class="member-badge-3d">{{ $membre->grade }}</span>
                                                                <span class="member-badge-3d" style="background: rgba(0, 168, 89, 0.04);">
                                                                    {{ Str::limit($membre->domaine, 15) }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <form action="{{ route('admin.equipes.remove-member', [$equipe, $membre]) }}" 
                                                              method="POST" 
                                                              style="margin: 0;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn-remove-member-3d" 
                                                                    onclick="return confirm('⚠️ Retirer ce membre de l\'équipe ?')"
                                                                    title="Retirer de l'équipe">
                                                                <i class="fas fa-user-minus"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Publications des membres -->
                    <div class="info-card-3d fade-in-up" style="animation-delay: 0.2s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-book"></i>
                                Publications des Membres
                                <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem; margin-left: 8px;">
                                    ({{ $pubCount }})
                                </span>
                            </h5>
                        </div>
                        <div class="card-body-3d">
                            @php
                                $publications = collect();
                                foreach($equipe->membres as $membre) {
                                    $publications = $publications->merge($membre->publications);
                                }
                                $publications = $publications->unique('id');
                                $sortedPublications = $publications->sortByDesc('created_at');
                            @endphp

                            @if($publications->isEmpty())
                                <div class="empty-state-3d">
                                    <i class="fas fa-book-open empty-icon"></i>
                                    <p>Aucune publication des membres de cette équipe</p>
                                </div>
                            @else
                                <div style="max-height: 300px; overflow-y: auto; padding-right: 4px;">
                                    @foreach($sortedPublications->take(10) as $publication)
                                        <div class="pub-card-3d">
                                            <p class="pub-title-3d">{{ Str::limit($publication->titre, 50) }}</p>
                                            <div class="pub-meta-3d">
                                                <span>
                                                    <i class="fas fa-user" style="color: #00a859;"></i>
                                                    {{ $publication->auteurPrincipal->prenom }} {{ $publication->auteurPrincipal->nom }}
                                                </span>
                                                <span class="badge-3d-type">{{ $publication->type }}</span>
                                                <span>{{ $publication->annee }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if($publications->count() > 10)
                                        <p style="text-align: center; color: #a0aec0; font-size: 0.8rem; margin-top: 8px;">
                                            Et {{ $publications->count() - 10 }} autres publications...
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajouter Membre 3D -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-3d">
            <div class="modal-header-3d">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>Ajouter un Membre
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.equipes.add-member', $equipe) }}" method="POST">
                @csrf
                <div class="modal-body-3d">
                    <div class="form-group-3d">
                        <label style="font-weight: 600; color: #2d3748; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-user-graduate" style="color: #00a859;"></i>
                            Sélectionner un professeur
                            <span style="color: #fc8181;">*</span>
                        </label>
                        <select name="professeur_id" class="form-control-3d-modal" required>
                            <option value="">Choisir un professeur...</option>
                            @foreach($professeurs as $professeur)
                                <option value="{{ $professeur->id }}">
                                    {{ $professeur->prenom }} {{ $professeur->nom }} - {{ $professeur->grade }}
                                    @if($professeur->equipe_id && $professeur->equipe_id != $equipe->id)
                                        (Déjà dans une autre équipe)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer-3d" style="padding: 16px 24px; border-top: 1px solid rgba(0, 168, 89, 0.06); display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn-3d" style="background: rgba(0, 168, 89, 0.06); color: #4a5568; border: 2px solid #e2e8f0; padding: 10px 24px; border-radius: 10px; font-weight: 600;" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn-3d" style="background: linear-gradient(135deg, #00a859, #008542); color: white; border: none; padding: 10px 24px; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);">
                        <i class="fas fa-plus me-1"></i>Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============================================
        // EFFET 3D SUR LES CARTES
        // ============================================
        const cards = document.querySelectorAll('.info-card-3d, .member-card-3d');
        cards.forEach(card => {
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

        // ============================================
        // EFFET 3D SUR LES AVATARS
        // ============================================
        const avatars = document.querySelectorAll('.chef-avatar-3d, .chef-avatar-placeholder-3d, .member-avatar-3d, .member-avatar-placeholder-3d');
        avatars.forEach(avatar => {
            avatar.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.15) translateZ(15px) rotate(5deg)';
                this.style.boxShadow = '0 8px 25px rgba(0, 168, 89, 0.2)';
            });
            
            avatar.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) translateZ(0) rotate(0deg)';
                this.style.boxShadow = 'none';
            });
        });

        // ============================================
        // EFFET DE SURVOL SUR LES CARTES DE PUBLICATIONS
        // ============================================
        const pubCards = document.querySelectorAll('.pub-card-3d');
        pubCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(8px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // ============================================
        // ANIMATION DU SCROLLBAR PERSONNALISÉ
        // ============================================
        const scrollContainer = document.querySelector('.info-card-3d .card-body-3d > div[style*="max-height"]');
        if (scrollContainer) {
            scrollContainer.addEventListener('scroll', function() {
                // Effet de dégradé en bas du conteneur
                const scrollHeight = this.scrollHeight;
                const scrollTop = this.scrollTop;
                const clientHeight = this.clientHeight;
                
                if (scrollTop + clientHeight >= scrollHeight - 20) {
                    this.style.background = 'transparent';
                }
            });
        }
    });
</script>
@endpush