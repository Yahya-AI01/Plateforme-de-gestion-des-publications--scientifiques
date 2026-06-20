@extends('layouts.app')

@section('title', 'Détails Publication - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE DÉTAILS PUBLICATION - STYLES 3D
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

    @keyframes floatIcon {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-5px) rotate(3deg); }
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

    @keyframes iconPulse {
        0%, 100% { transform: scale(1) rotate(0deg); }
        25% { transform: scale(1.1) rotate(-3deg); }
        75% { transform: scale(0.95) rotate(3deg); }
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
       CARTE PRINCIPALE 3D
       ============================================ */
    .detail-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        position: relative;
    }

    .detail-card-3d::before {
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

    .detail-card-3d:hover {
        transform: translateY(-5px) translateZ(20px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.08);
    }

    .detail-card-3d .card-header-3d {
        padding: 24px 28px 20px;
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        position: relative;
        z-index: 1;
    }

    .detail-card-3d .card-header-3d .pub-title-3d {
        font-weight: 800;
        color: #1a202c;
        font-size: 1.6rem;
        margin: 0;
        line-height: 1.3;
    }

    .detail-card-3d .card-header-3d .pub-title-3d::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #00a859, #008542);
        border-radius: 4px;
        margin-top: 8px;
        animation: expandTitle 2s ease-in-out infinite;
    }

    @keyframes expandTitle {
        0%, 100% { width: 60px; opacity: 0.6; }
        50% { width: 100px; opacity: 1; }
    }

    .detail-card-3d .card-header-3d .badges-container {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    .badge-3d-detail {
        padding: 6px 18px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        transform: translateZ(0);
    }

    .badge-3d-detail:hover {
        transform: translateY(-2px) translateZ(8px) scale(1.05);
    }

    .badge-3d-detail.type {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        box-shadow: 0 2px 12px rgba(0, 168, 89, 0.25);
    }

    .badge-3d-detail.domain {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
        box-shadow: 0 2px 12px rgba(66, 153, 225, 0.25);
    }

    .badge-3d-detail.year {
        background: linear-gradient(135deg, #805ad5, #6b46c1);
        color: white;
        box-shadow: 0 2px 12px rgba(128, 90, 213, 0.25);
    }

    .badge-3d-detail.pdf {
        background: linear-gradient(135deg, #fc8181, #e53e3e);
        color: white;
        box-shadow: 0 2px 12px rgba(229, 62, 62, 0.25);
    }

    .detail-card-3d .card-body-3d {
        padding: 28px;
        position: relative;
        z-index: 1;
    }

    /* ============================================
       RÉSUMÉ 3D
       ============================================ */
    .resume-section-3d {
        margin-bottom: 28px;
    }

    .resume-section-3d h5 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        font-size: 1rem;
    }

    .resume-section-3d h5 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.06);
        padding: 6px 10px;
        border-radius: 10px;
    }

    .resume-section-3d p {
        color: #4a5568;
        font-size: 1rem;
        line-height: 1.8;
        text-align: justify;
        padding: 16px 20px;
        background: rgba(0, 168, 89, 0.02);
        border-radius: 12px;
        border-left: 3px solid #00a859;
        margin: 0;
    }

    /* ============================================
       AUTEURS 3D
       ============================================ */
    .authors-section-3d h5 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        font-size: 1rem;
    }

    .authors-section-3d h5 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.06);
        padding: 6px 10px;
        border-radius: 10px;
    }

    .author-card-3d {
        background: white;
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 14px;
        padding: 16px 18px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        min-width: 180px;
        flex: 1;
    }

    .author-card-3d:hover {
        transform: translateY(-3px) translateZ(10px);
        border-color: rgba(0, 168, 89, 0.15);
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.05);
    }

    .author-card-3d.primary {
        border-color: #00a859;
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.04), rgba(0, 133, 66, 0.02));
    }

    .author-card-3d .author-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        color: white;
        flex-shrink: 0;
    }

    .author-card-3d .author-avatar.primary-avatar {
        background: linear-gradient(135deg, #00a859, #008542);
    }

    .author-card-3d .author-avatar.co-avatar {
        background: linear-gradient(135deg, #4299e1, #3182ce);
    }

    .author-card-3d .author-name {
        font-weight: 700;
        color: #1a202c;
        font-size: 0.95rem;
        margin: 0;
    }

    .author-card-3d .author-grade {
        color: #718096;
        font-size: 0.8rem;
        margin: 0;
    }

    .author-card-3d .author-role {
        font-size: 0.65rem;
        font-weight: 600;
        color: #00a859;
        background: rgba(0, 168, 89, 0.06);
        padding: 1px 12px;
        border-radius: 50px;
        display: inline-block;
        margin-top: 4px;
    }

    .author-card-3d .author-role.co-role {
        color: #3182ce;
        background: rgba(66, 153, 225, 0.06);
    }

    /* ============================================
       CARTES LATÉRALES 3D
       ============================================ */
    .side-card-3d {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        overflow: hidden;
        margin-bottom: 16px;
    }

    .side-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 8px 30px rgba(0, 168, 89, 0.06);
        border-color: rgba(0, 168, 89, 0.1);
    }

    .side-card-3d .card-body-3d {
        padding: 18px 20px;
    }

    .side-card-3d h5 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
        margin-bottom: 14px;
    }

    .side-card-3d h5 i {
        color: #00a859;
    }

    .info-grid-3d {
        display: grid;
        gap: 10px;
    }

    .info-grid-3d .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
    }

    .info-grid-3d .info-item:last-child {
        border-bottom: none;
    }

    .info-grid-3d .info-item .info-label {
        color: #718096;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .info-grid-3d .info-item .info-label i {
        color: #00a859;
        width: 16px;
    }

    .info-grid-3d .info-item .info-value {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.85rem;
    }

    .info-grid-3d .info-item .info-value .team-tag {
        background: rgba(0, 168, 89, 0.06);
        color: #00a859;
        padding: 2px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
    }

    /* ============================================
       BOUTONS D'ACTION 3D
       ============================================ */
    .btn-action-3d {
        border: none;
        border-radius: 12px;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
        width: 100%;
        position: relative;
        overflow: hidden;
    }

    .btn-action-3d::before {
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

    .btn-action-3d:hover::before {
        transform: rotate(45deg) translateX(100%);
    }

    .btn-action-3d:hover {
        transform: translateY(-3px) translateZ(15px) scale(1.02);
    }

    .btn-action-3d-primary {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.25);
    }

    .btn-action-3d-primary:hover {
        box-shadow: 0 8px 35px rgba(0, 168, 89, 0.35);
        color: white;
    }

    .btn-action-3d-danger {
        background: linear-gradient(135deg, #fc8181, #e53e3e);
        color: white;
        box-shadow: 0 4px 20px rgba(229, 62, 62, 0.2);
    }

    .btn-action-3d-danger:hover {
        box-shadow: 0 8px 35px rgba(229, 62, 62, 0.3);
        color: white;
    }

    .btn-action-3d-outline {
        background: transparent;
        color: #4a5568;
        border: 2px solid #e2e8f0;
    }

    .btn-action-3d-outline:hover {
        background: rgba(0, 168, 89, 0.06);
        border-color: #00a859;
        color: #2d3748;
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

        .detail-card-3d .card-header-3d .pub-title-3d {
            font-size: 1.3rem;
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

        .detail-card-3d .card-header-3d {
            padding: 18px 20px;
        }

        .detail-card-3d .card-header-3d .pub-title-3d {
            font-size: 1.1rem;
        }

        .detail-card-3d .card-body-3d {
            padding: 20px 16px;
        }

        .resume-section-3d p {
            padding: 12px 16px;
            font-size: 0.9rem;
        }

        .author-card-3d {
            min-width: 140px;
            padding: 12px 14px;
        }

        .author-card-3d .author-name {
            font-size: 0.85rem;
        }

        .side-card-3d .card-body-3d {
            padding: 14px 16px;
        }

        .info-grid-3d .info-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }
    }

    @media (max-width: 480px) {
        .detail-card-3d .card-header-3d .pub-title-3d {
            font-size: 1rem;
        }

        .detail-card-3d .card-header-3d .pub-title-3d::after {
            width: 40px;
        }

        .badge-3d-detail {
            font-size: 0.65rem;
            padding: 4px 12px;
        }

        .resume-section-3d p {
            font-size: 0.85rem;
            padding: 10px 14px;
        }

        .author-card-3d {
            min-width: 100%;
        }

        .btn-action-3d {
            padding: 10px 16px;
            font-size: 0.85rem;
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

    /* Animation d'entrée pour les cartes d'auteurs */
    .author-card-3d {
        opacity: 0;
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .author-card-3d:nth-child(1) { animation-delay: 0.1s; }
    .author-card-3d:nth-child(2) { animation-delay: 0.15s; }
    .author-card-3d:nth-child(3) { animation-delay: 0.2s; }
    .author-card-3d:nth-child(4) { animation-delay: 0.25s; }
    .author-card-3d:nth-child(5) { animation-delay: 0.3s; }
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
                    <i class="fas fa-book"></i>
                    Détails de la Publication
                </h2>
                <a href="{{ route('admin.publications.index') }}" class="btn-back-3d">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
            </div>

            <!-- Carte principale 3D -->
            <div class="detail-card-3d fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-header-3d">
                    <h4 class="pub-title-3d">{{ $publication->titre }}</h4>
                    <div class="badges-container">
                        <span class="badge-3d-detail type">
                            @if($publication->type == 'Article') 📄
                            @elseif($publication->type == 'Conférence') 🎤
                            @elseif($publication->type == 'Chapitre') 📖
                            @elseif($publication->type == 'Thèse') 🎓
                            @endif
                            {{ $publication->type }}
                        </span>
                        <span class="badge-3d-detail domain">
                            <i class="fas fa-microscope"></i>
                            {{ $publication->domaine }}
                        </span>
                        <span class="badge-3d-detail year">
                            <i class="far fa-calendar-alt"></i>
                            {{ $publication->annee }}
                        </span>
                        @if($publication->lien_pdf)
                            <span class="badge-3d-detail pdf">
                                <i class="fas fa-file-pdf"></i>
                                PDF disponible
                            </span>
                        @endif
                    </div>
                </div>

                <div class="card-body-3d">
                    <div class="row">
                        <!-- Colonne gauche - Résumé et Auteurs -->
                        <div class="col-lg-8">
                            <!-- Résumé -->
                            <div class="resume-section-3d">
                                <h5>
                                    <i class="fas fa-align-left"></i>
                                    Résumé
                                </h5>
                                <p>{{ $publication->resume }}</p>
                            </div>

                            <!-- Auteurs -->
                            <div class="authors-section-3d">
                                <h5>
                                    <i class="fas fa-users"></i>
                                    Auteurs
                                    <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem; margin-left: auto;">
                                        <i class="fas fa-user me-1"></i>
                                        {{ $publication->coAuteurs->count() + 1 }} auteur(s)
                                    </span>
                                </h5>
                                <div class="d-flex flex-wrap gap-3">
                                    <!-- Auteur principal -->
                                    <div class="author-card-3d primary">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="author-avatar primary-avatar">
                                                <i class="fas fa-crown"></i>
                                            </div>
                                            <div>
                                                <p class="author-name">{{ $publication->auteurPrincipal->prenom }} {{ $publication->auteurPrincipal->nom }}</p>
                                                <p class="author-grade">{{ $publication->auteurPrincipal->grade }}</p>
                                                <span class="author-role">
                                                    <i class="fas fa-star me-1"></i>Principal
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Co-auteurs -->
                                    @foreach($publication->coAuteurs as $coAuteur)
                                        <div class="author-card-3d">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="author-avatar co-avatar">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <p class="author-name">{{ $coAuteur->prenom }} {{ $coAuteur->nom }}</p>
                                                    <p class="author-grade">{{ $coAuteur->grade }}</p>
                                                    <span class="author-role co-role">Co-auteur</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Colonne droite - Informations et Actions -->
                        <div class="col-lg-4">
                            <!-- Informations -->
                            <div class="side-card-3d">
                                <div class="card-body-3d">
                                    <h5>
                                        <i class="fas fa-info-circle"></i>
                                        Informations
                                    </h5>
                                    <div class="info-grid-3d">
                                        <div class="info-item">
                                            <span class="info-label">
                                                <i class="fas fa-hashtag"></i>
                                                ID Publication
                                            </span>
                                            <span class="info-value">#{{ $publication->id }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">
                                                <i class="far fa-calendar-plus"></i>
                                                Création
                                            </span>
                                            <span class="info-value">{{ $publication->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">
                                                <i class="far fa-calendar-edit"></i>
                                                Modification
                                            </span>
                                            <span class="info-value">{{ $publication->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">
                                                <i class="fas fa-users"></i>
                                                Équipe
                                            </span>
                                            <span class="info-value">
                                                @if($publication->auteurPrincipal->equipe)
                                                    <span class="team-tag">
                                                        {{ $publication->auteurPrincipal->equipe->nom_equipe }}
                                                    </span>
                                                @else
                                                    <span style="color: #a0aec0; font-weight: 400;">Non assignée</span>
                                                @endif
                                            </span>
                                        </div>
                                        @if($publication->lien_pdf)
                                            <div class="info-item">
                                                <span class="info-label">
                                                    <i class="fas fa-file-pdf"></i>
                                                    Fichier PDF
                                                </span>
                                                <span class="info-value" style="color: #00a859;">
                                                    <i class="fas fa-check-circle"></i> Disponible
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="side-card-3d">
                                <div class="card-body-3d">
                                    <h5>
                                        <i class="fas fa-cogs"></i>
                                        Actions
                                    </h5>
                                    <div style="display: flex; flex-direction: column; gap: 10px;">
                                        @if($publication->lien_pdf)
                                            <a href="{{ asset('storage/' . $publication->lien_pdf) }}" 
                                               target="_blank" 
                                               class="btn-action-3d" style="
                                                   background: linear-gradient(135deg, #fc8181, #e53e3e);
                                                   color: white;
                                                   box-shadow: 0 4px 20px rgba(229, 62, 62, 0.2);
                                               "
                                               onmouseover="this.style.boxShadow='0 8px 35px rgba(229, 62, 62, 0.3)'"
                                               onmouseout="this.style.boxShadow='0 4px 20px rgba(229, 62, 62, 0.2)'">
                                                <i class="fas fa-file-pdf"></i>
                                                Voir le PDF
                                                <i class="fas fa-external-link-alt ms-1" style="font-size: 0.7rem;"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.publications.edit', $publication) }}" 
                                           class="btn-action-3d btn-action-3d-primary">
                                            <i class="fas fa-edit"></i>
                                            Modifier la publication
                                        </a>
                                        <form action="{{ route('admin.publications.destroy', $publication) }}" 
                                              method="POST" 
                                              style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-action-3d btn-action-3d-danger" 
                                                    onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette publication ?\nCette action est irréversible.')">
                                                <i class="fas fa-trash-alt"></i>
                                                Supprimer la publication
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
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
        // ============================================
        // EFFET 3D SUR LA CARTE PRINCIPALE
        // ============================================
        const card = document.querySelector('.detail-card-3d');
        if (card) {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 30;
                const rotateY = (centerX - x) / 30;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px) translateZ(20px)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0)';
            });
        }

        // ============================================
        // EFFET 3D SUR LES CARTES D'AUTEURS
        // ============================================
        const authorCards = document.querySelectorAll('.author-card-3d');
        authorCards.forEach(authorCard => {
            authorCard.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 20;
                const rotateY = (centerX - x) / 20;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px) translateZ(10px)`;
            });
            
            authorCard.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0)';
            });
        });

        // ============================================
        // EFFET 3D SUR LES CARTES LATÉRALES
        // ============================================
        const sideCards = document.querySelectorAll('.side-card-3d');
        sideCards.forEach(sideCard => {
            sideCard.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 25;
                const rotateY = (centerX - x) / 25;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px) translateZ(15px)`;
            });
            
            sideCard.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0)';
            });
        });

        // ============================================
        // ANIMATION DES BADGES AU SURVOL
        // ============================================
        const badges = document.querySelectorAll('.badge-3d-detail');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px) translateZ(10px) scale(1.08)';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) translateZ(0) scale(1)';
            });
        });

        // ============================================
        // CONFIRMATION DE SUPPRESSION AMÉLIORÉE
        // ============================================
        const deleteButtons = document.querySelectorAll('.btn-action-3d-danger');
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette publication ?\nCette action est irréversible.')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endpush