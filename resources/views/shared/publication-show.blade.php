@extends('layouts.app')

@section('title', $publication->titre . ' - EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE DÉTAIL PUBLICATION - STYLES 3D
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

    .slide-in-right {
        animation: slideInRight 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards 0.1s;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards 0.2s;
        opacity: 0;
    }

    /* ============================================
       EN-TÊTE 3D
       ============================================ */
    .header-3d {
        background: linear-gradient(135deg, #1a202c 0%, #2d3748 50%, #1a202c 100%);
        border-radius: 16px;
        padding: 16px 24px;
        margin-bottom: 30px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
        transform: translateZ(10px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .header-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(0, 168, 89, 0.08) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulseGlow 3s ease-in-out infinite;
    }

    .header-3d::after {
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

    .header-3d:hover {
        transform: translateY(-3px) translateZ(20px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
    }

    .header-3d .navbar-brand {
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        text-shadow: 0 2px 15px rgba(0,0,0,0.2);
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .header-3d .navbar-brand:hover {
        transform: translateX(-5px) scale(1.02);
    }

    .header-3d .navbar-brand i {
        background: rgba(0, 168, 89, 0.2);
        padding: 8px 12px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .header-3d .navbar-brand:hover i {
        background: rgba(0, 168, 89, 0.3);
        transform: rotate(-5deg) scale(1.1);
    }

    .header-3d .btn-pdf-3d {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.15);
        color: white;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        position: relative;
        z-index: 1;
        backdrop-filter: blur(10px);
    }

    .header-3d .btn-pdf-3d:hover {
        background: rgba(252, 129, 129, 0.15);
        border-color: #fc8181;
        transform: translateY(-2px) translateZ(10px) scale(1.05);
        color: white;
        box-shadow: 0 4px 20px rgba(252, 129, 129, 0.2);
    }

    /* ============================================
       CARTE PRINCIPALE 3D
       ============================================ */
    .card-3d {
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
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.08);
    }

    .card-3d .card-body-3d {
        padding: 32px 30px 28px;
        position: relative;
        z-index: 1;
    }

    /* ============================================
       TITRE 3D
       ============================================ */
    .pub-title-3d {
        font-weight: 800;
        color: #1a202c;
        font-size: 2rem;
        line-height: 1.3;
        margin-bottom: 16px;
        position: relative;
    }

    .pub-title-3d::after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #00a859, #008542);
        border-radius: 4px;
        margin-top: 12px;
        animation: expandTitle 2s ease-in-out infinite;
    }

    @keyframes expandTitle {
        0%, 100% { width: 80px; opacity: 0.6; }
        50% { width: 120px; opacity: 1; }
    }

    /* ============================================
       BADGES 3D
       ============================================ */
    .badges-container-3d {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 24px;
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

    /* ============================================
       RÉSUMÉ 3D
       ============================================ */
    .resume-section-3d {
        margin-bottom: 28px;
    }

    .resume-section-3d h4 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        font-size: 1.1rem;
    }

    .resume-section-3d h4 i {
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
        height: 100%;
    }

    .side-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 8px 30px rgba(0, 168, 89, 0.06);
        border-color: rgba(0, 168, 89, 0.1);
    }

    .side-card-3d .card-body-3d {
        padding: 20px 22px;
    }

    .side-card-3d h5 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
        margin-bottom: 16px;
    }

    .side-card-3d h5 i {
        color: #00a859;
    }

    /* Liste d'auteurs */
    .author-list-3d {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .author-list-3d li {
        padding: 10px 14px;
        border-radius: 10px;
        transition: all 0.3s ease;
        margin-bottom: 4px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .author-list-3d li:hover {
        background: rgba(0, 168, 89, 0.04);
        transform: translateX(5px);
    }

    .author-list-3d li .author-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.75rem;
        font-weight: 700;
        color: white;
    }

    .author-list-3d li .author-icon.primary {
        background: linear-gradient(135deg, #00a859, #008542);
    }

    .author-list-3d li .author-icon.co {
        background: linear-gradient(135deg, #4299e1, #3182ce);
    }

    .author-list-3d li .author-info {
        flex: 1;
    }

    .author-list-3d li .author-name {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.9rem;
        display: block;
    }

    .author-list-3d li .author-grade {
        color: #718096;
        font-size: 0.75rem;
    }

    .author-list-3d li .author-role {
        font-size: 0.65rem;
        font-weight: 600;
        color: #00a859;
        background: rgba(0, 168, 89, 0.06);
        padding: 1px 10px;
        border-radius: 50px;
        margin-left: 6px;
    }

    /* ============================================
       INFORMATIONS COMPLÉMENTAIRES
       ============================================ */
    .info-grid-3d {
        display: grid;
        gap: 10px;
    }

    .info-grid-3d .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
    }

    .info-grid-3d .info-item:last-child {
        border-bottom: none;
    }

    .info-grid-3d .info-item .info-label {
        color: #718096;
        font-size: 0.85rem;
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
    .action-buttons-3d {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    .btn-action-3d-share {
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        flex: 1;
        justify-content: center;
    }

    .btn-action-3d-share:hover {
        transform: translateY(-3px) translateZ(15px) scale(1.02);
    }

    .btn-action-3d-share.primary {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.25);
    }

    .btn-action-3d-share.primary:hover {
        box-shadow: 0 8px 35px rgba(0, 168, 89, 0.35);
        color: white;
    }

    .btn-action-3d-share.secondary {
        background: rgba(0, 168, 89, 0.06);
        color: #4a5568;
        border: 2px solid #e2e8f0;
    }

    .btn-action-3d-share.secondary:hover {
        background: rgba(0, 168, 89, 0.1);
        border-color: #00a859;
        color: #2d3748;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .pub-title-3d {
            font-size: 1.6rem;
        }
    }

    @media (max-width: 768px) {
        .header-3d {
            padding: 14px 18px;
            border-radius: 12px;
        }

        .header-3d .navbar-brand {
            font-size: 0.9rem;
        }

        .header-3d .navbar-brand i {
            padding: 6px 10px;
            font-size: 0.9rem;
        }

        .header-3d .btn-pdf-3d {
            padding: 8px 14px;
            font-size: 0.8rem;
        }

        .card-3d .card-body-3d {
            padding: 24px 18px;
        }

        .pub-title-3d {
            font-size: 1.3rem;
        }

        .resume-section-3d p {
            padding: 12px 16px;
            font-size: 0.9rem;
        }

        .side-card-3d .card-body-3d {
            padding: 16px 18px;
        }

        .author-list-3d li {
            padding: 8px 10px;
        }

        .btn-action-3d-share {
            padding: 10px 16px;
            font-size: 0.85rem;
        }

        .info-grid-3d .info-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }
    }

    @media (max-width: 480px) {
        .header-3d .navbar-brand {
            font-size: 0.8rem;
        }

        .header-3d .navbar-brand i {
            padding: 4px 8px;
            font-size: 0.8rem;
        }

        .header-3d .btn-pdf-3d {
            padding: 6px 12px;
            font-size: 0.7rem;
        }

        .header-3d .btn-pdf-3d span {
            display: none;
        }

        .card-3d .card-body-3d {
            padding: 18px 14px;
        }

        .pub-title-3d {
            font-size: 1.1rem;
        }

        .pub-title-3d::after {
            width: 50px;
            height: 3px;
        }

        .badge-3d-detail {
            font-size: 0.65rem;
            padding: 4px 12px;
        }

        .resume-section-3d p {
            font-size: 0.85rem;
            padding: 10px 14px;
        }

        .author-list-3d li .author-name {
            font-size: 0.8rem;
        }

        .btn-action-3d-share {
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .btn-action-3d-share span {
            display: none;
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
<div class="container mt-4" style="perspective: 1200px;">
    
    <!-- En-tête 3D -->
    <div class="header-3d slide-in-left">
        <a class="navbar-brand" href="{{ url()->previous() }}">
            <i class="fas fa-arrow-left"></i>
            <span>Retour</span>
        </a>
        @if($publication->lien_pdf)
            <a href="{{ asset('storage/' . $publication->lien_pdf) }}" 
               target="_blank" 
               class="btn-pdf-3d">
                <i class="fas fa-file-pdf"></i>
                <span>Télécharger PDF</span>
                <i class="fas fa-download ms-1" style="font-size: 0.7rem;"></i>
            </a>
        @endif
    </div>

    <!-- Carte principale -->
    <div class="card-3d fade-in-up">
        <div class="card-body-3d">
            
            <!-- Titre -->
            <h1 class="pub-title-3d">{{ $publication->titre }}</h1>

            <!-- Badges -->
            <div class="badges-container-3d">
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
                    <span class="badge-3d-detail" style="background: linear-gradient(135deg, #fc8181, #e53e3e); color: white; box-shadow: 0 2px 12px rgba(229, 62, 62, 0.25);">
                        <i class="fas fa-file-pdf"></i>
                        PDF disponible
                    </span>
                @endif
            </div>

            <!-- Résumé et Auteurs -->
            <div class="row">
                <div class="col-lg-8">
                    <!-- Résumé -->
                    <div class="resume-section-3d">
                        <h4>
                            <i class="fas fa-align-left"></i>
                            Résumé
                        </h4>
                        <p>{{ $publication->resume }}</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <!-- Auteurs -->
                    <div class="side-card-3d">
                        <div class="card-body-3d">
                            <h5>
                                <i class="fas fa-users"></i>
                                Auteurs
                            </h5>
                            <ul class="author-list-3d">
                                <li>
                                    <div class="author-icon primary">
                                        <i class="fas fa-crown"></i>
                                    </div>
                                    <div class="author-info">
                                        <span class="author-name">
                                            {{ $publication->auteurPrincipal->prenom }} {{ $publication->auteurPrincipal->nom }}
                                            <span class="author-role">Principal</span>
                                        </span>
                                        <span class="author-grade">
                                            {{ $publication->auteurPrincipal->grade }}
                                        </span>
                                    </div>
                                </li>
                                @foreach($publication->coAuteurs as $coAuteur)
                                    <li>
                                        <div class="author-icon co">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="author-info">
                                            <span class="author-name">
                                                {{ $coAuteur->prenom }} {{ $coAuteur->nom }}
                                            </span>
                                            <span class="author-grade">
                                                {{ $coAuteur->grade }}
                                            </span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations complémentaires -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="side-card-3d">
                        <div class="card-body-3d">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Informations complémentaires
                            </h5>
                            <div class="info-grid-3d">
                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="far fa-calendar-alt"></i>
                                        Date de publication
                                    </span>
                                    <span class="info-value">
                                        {{ $publication->created_at->format('d/m/Y') }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-clock"></i>
                                        Dernière modification
                                    </span>
                                    <span class="info-value">
                                        {{ $publication->updated_at->diffForHumans() }}
                                    </span>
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
                                            <span style="color: #a0aec0; font-weight: 400;">Non spécifiée</span>
                                        @endif
                                    </span>
                                </div>
                                @if($publication->lien_pdf)
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-file-pdf"></i>
                                            Fichier PDF
                                        </span>
                                        <span class="info-value">
                                            <span style="color: #00a859; font-weight: 600;">
                                                <i class="fas fa-check-circle"></i> Disponible
                                            </span>
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="side-card-3d">
                        <div class="card-body-3d">
                            <h5>
                                <i class="fas fa-share-alt"></i>
                                Partager
                            </h5>
                            <div class="action-buttons-3d">
                                <button class="btn-action-3d-share primary" onclick="sharePublication()">
                                    <i class="fas fa-share-alt"></i>
                                    <span>Partager</span>
                                </button>
                                <button class="btn-action-3d-share secondary" onclick="printPublication()">
                                    <i class="fas fa-print"></i>
                                    <span>Imprimer</span>
                                </button>
                            </div>
                            <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(0,168,89,0.04);">
                                <p style="font-size: 0.75rem; color: #a0aec0; margin: 0;">
                                    <i class="fas fa-link me-1"></i>
                                    Lien permanent : 
                                    <span style="color: #718096; word-break: break-all;">{{ url()->current() }}</span>
                                </p>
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
        // === Fonction de partage ===
        window.sharePublication = function() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ addslashes($publication->titre) }}',
                    text: 'Découvrez cette publication scientifique sur la plateforme EMSI',
                    url: window.location.href,
                })
                .then(() => console.log('✅ Partage réussi'))
                .catch((error) => {
                    if (error.name !== 'AbortError') {
                        console.error('Erreur de partage:', error);
                    }
                });
            } else {
                // Fallback pour les navigateurs qui ne supportent pas l'API Share
                // Copier le lien dans le presse-papiers
                const url = window.location.href;
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(url).then(() => {
                        alert('✅ Lien copié dans le presse-papiers !');
                    }).catch(() => {
                        prompt('Copiez ce lien pour partager :', url);
                    });
                } else {
                    prompt('Copiez ce lien pour partager :', url);
                }
            }
        };

        // === Fonction d'impression ===
        window.printPublication = function() {
            window.print();
        };

        // === Effet 3D sur la carte principale ===
        const card = document.querySelector('.card-3d');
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

        // === Effet 3D sur les cartes latérales ===
        const sideCards = document.querySelectorAll('.side-card-3d');
        sideCards.forEach(sideCard => {
            sideCard.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 20;
                const rotateY = (centerX - x) / 20;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px) translateZ(15px)`;
            });
            
            sideCard.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0)';
            });
        });

        // === Animation des badges au survol ===
        const badges = document.querySelectorAll('.badge-3d-detail');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px) translateZ(10px) scale(1.08)';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) translateZ(0) scale(1)';
            });
        });

        // === Animation des auteurs au survol ===
        const authors = document.querySelectorAll('.author-list-3d li');
        authors.forEach(author => {
            author.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(0, 168, 89, 0.04)';
                this.style.transform = 'translateX(5px)';
                this.style.borderRadius = '10px';
            });
            
            author.addEventListener('mouseleave', function() {
                this.style.background = 'transparent';
                this.style.transform = 'translateX(0)';
            });
        });
    });
</script>
@endpush