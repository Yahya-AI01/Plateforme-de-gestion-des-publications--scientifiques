@extends('layouts.app')

@section('title', 'Bibliothèque - EMSI')

@push('styles')
<style>
    /* ============================================
       BIBLIOTHÈQUE - STYLES 3D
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

    @keyframes floatCard {
        0%, 100% { transform: translateY(0) translateZ(0); }
        50% { transform: translateY(-8px) translateZ(15px); }
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.05); }
    }

    @keyframes shimmerSearch {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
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
    .header-3d {
        background: linear-gradient(135deg, #1a202c 0%, #2d3748 50%, #1a202c 100%);
        border-radius: 16px;
        padding: 20px 30px;
        margin-bottom: 30px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
        transform: translateZ(10px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .header-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(0, 168, 89, 0.1) 0%, transparent 70%);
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
        font-size: 1.2rem;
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

    .header-3d .badge-count {
        background: rgba(0, 168, 89, 0.2);
        color: #00a859;
        border-radius: 50px;
        padding: 2px 14px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-left: 8px;
        border: 1px solid rgba(0, 168, 89, 0.1);
    }

    /* ============================================
       BARRE DE RECHERCHE 3D
       ============================================ */
    .search-3d {
        position: relative;
        transform: translateZ(5px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .search-3d:hover {
        transform: translateZ(15px);
    }

    .search-3d .input-group {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        border: 2px solid #e2e8f0;
        overflow: hidden;
    }

    .search-3d .input-group:focus-within {
        border-color: #00a859;
        box-shadow: 0 4px 30px rgba(0, 168, 89, 0.1);
        transform: translateY(-2px);
    }

    .search-3d .form-control {
        border: none;
        padding: 14px 20px;
        font-size: 1rem;
        background: transparent;
        color: #2d3748;
    }

    .search-3d .form-control:focus {
        box-shadow: none;
        outline: none;
    }

    .search-3d .form-control::placeholder {
        color: #a0aec0;
    }

    .search-3d .btn-search {
        border: none;
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        padding: 14px 24px;
        border-radius: 0 14px 14px 0;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        font-weight: 600;
    }

    .search-3d .btn-search:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.3);
    }

    .search-3d .btn-search i {
        font-size: 1.1rem;
    }

    /* ============================================
       ALERTE RÉSULTATS 3D
       ============================================ */
    .alert-3d-info {
        background: linear-gradient(135deg, #ebf8ff, #bee3f8);
        border: none;
        border-left: 4px solid #4299e1;
        border-radius: 14px;
        padding: 16px 20px;
        color: #2a69ac;
        box-shadow: 0 4px 15px rgba(66, 153, 225, 0.1);
        transform: translateZ(5px);
        animation: slideInLeft 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .alert-3d-info i {
        font-size: 1.2rem;
    }

    .alert-3d-info .btn-clear {
        color: #2a69ac;
        text-decoration: none;
        font-weight: 600;
        padding: 4px 14px;
        border-radius: 8px;
        transition: all 0.3s ease;
        background: rgba(255,255,255,0.4);
    }

    .alert-3d-info .btn-clear:hover {
        background: rgba(255,255,255,0.6);
        transform: scale(1.05);
    }

    /* ============================================
       CARTES DE PUBLICATIONS 3D
       ============================================ */
    .publication-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        height: 100%;
        position: relative;
    }

    .publication-card-3d::before {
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

    .publication-card-3d:hover {
        transform: translateY(-8px) translateZ(25px) scale(1.01);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.08);
        border-color: rgba(0, 168, 89, 0.12);
    }

    .publication-card-3d:hover::before {
        transform: rotate(0deg) scale(1.1);
    }

    .publication-card-3d .card-body-3d {
        padding: 24px 20px 16px;
        position: relative;
        z-index: 1;
    }

    .publication-card-3d .card-footer-3d {
        background: rgba(0, 168, 89, 0.02);
        border-top: 1px solid rgba(0, 168, 89, 0.04);
        padding: 14px 20px;
        position: relative;
        z-index: 1;
    }

    /* Badges sur la carte */
    .card-badges {
        display: flex;
        gap: 6px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .badge-3d-type {
        padding: 4px 14px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.65rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-transform: uppercase;
    }

    .badge-3d-type.article {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .badge-3d-type.conference {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
    }

    .badge-3d-type.chapitre {
        background: linear-gradient(135deg, #805ad5, #6b46c1);
        color: white;
    }

    .badge-3d-type.these {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
    }

    .badge-3d-year {
        background: rgba(0, 168, 89, 0.06);
        color: #00a859;
        padding: 4px 14px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.65rem;
    }

    /* Titre */
    .card-title-3d {
        font-weight: 700;
        color: #1a202c;
        font-size: 1.05rem;
        line-height: 1.4;
        margin-bottom: 8px;
        transition: all 0.3s ease;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .publication-card-3d:hover .card-title-3d {
        color: #00a859;
    }

    /* Résumé */
    .card-resume-3d {
        color: #718096;
        font-size: 0.85rem;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 12px;
    }

    /* Auteur et domaine */
    .card-meta-3d {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .card-meta-3d .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #4a5568;
        font-size: 0.8rem;
    }

    .card-meta-3d .meta-item i {
        color: #00a859;
        width: 16px;
        text-align: center;
        font-size: 0.75rem;
    }

    .card-meta-3d .meta-item .author-name {
        font-weight: 600;
        color: #1a202c;
    }

    .card-meta-3d .meta-item .domain-tag {
        background: rgba(0, 168, 89, 0.06);
        color: #00a859;
        padding: 2px 12px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    /* Boutons d'action sur la carte */
    .card-actions-3d {
        display: flex;
        gap: 6px;
    }

    .btn-action-3d-card {
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 0.8rem;
        font-weight: 600;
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

    .btn-action-3d-card.details {
        background: rgba(0, 168, 89, 0.06);
        color: #00a859;
    }

    .btn-action-3d-card.details:hover {
        background: rgba(0, 168, 89, 0.12);
    }

    .btn-action-3d-card.pdf {
        background: rgba(252, 129, 129, 0.06);
        color: #fc8181;
    }

    .btn-action-3d-card.pdf:hover {
        background: rgba(252, 129, 129, 0.12);
    }

    /* ============================================
       ÉTAT VIDE 3D
       ============================================ */
    .empty-state-3d {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state-3d .empty-icon {
        font-size: 5rem;
        color: #e2e8f0;
        margin-bottom: 20px;
        display: block;
        animation: floatEmpty 4s ease-in-out infinite;
    }

    @keyframes floatEmpty {
        0%, 100% { transform: translateY(0) translateZ(0) rotate(0deg); }
        50% { transform: translateY(-15px) translateZ(15px) rotate(3deg); }
    }

    .empty-state-3d h4 {
        color: #4a5568;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .empty-state-3d p {
        color: #a0aec0;
        margin-bottom: 0;
    }

    /* ============================================
       PAGINATION 3D
       ============================================ */
    .pagination-3d {
        display: flex;
        justify-content: center;
        gap: 6px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid rgba(0, 168, 89, 0.06);
    }

    .pagination-3d .page-link {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 18px;
        color: #4a5568;
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
        background: white;
        transform: translateZ(0);
    }

    .pagination-3d .page-link:hover {
        background: rgba(0, 168, 89, 0.06);
        border-color: #00a859;
        transform: translateY(-2px) translateZ(8px);
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.1);
    }

    .pagination-3d .page-item.active .page-link {
        background: linear-gradient(135deg, #00a859, #008542);
        border-color: #00a859;
        color: white;
        box-shadow: 0 4px 25px rgba(0, 168, 89, 0.3);
    }

    .pagination-3d .page-item.disabled .page-link {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .header-3d .navbar-brand {
            font-size: 1rem;
        }
    }

    @media (max-width: 768px) {
        .header-3d {
            padding: 16px 20px;
            border-radius: 12px;
        }

        .header-3d .navbar-brand {
            font-size: 0.9rem;
        }

        .header-3d .navbar-brand i {
            padding: 6px 10px;
            font-size: 0.9rem;
        }

        .search-3d .form-control {
            padding: 12px 16px;
            font-size: 0.9rem;
        }

        .search-3d .btn-search {
            padding: 12px 18px;
        }

        .alert-3d-info {
            font-size: 0.9rem;
            padding: 14px 16px;
        }

        .publication-card-3d .card-body-3d {
            padding: 18px 16px 12px;
        }

        .publication-card-3d .card-footer-3d {
            padding: 12px 16px;
        }

        .card-title-3d {
            font-size: 0.95rem;
        }

        .card-resume-3d {
            font-size: 0.8rem;
        }

        .btn-action-3d-card {
            padding: 6px 12px;
            font-size: 0.75rem;
        }
    }

    @media (max-width: 480px) {
        .header-3d .navbar-brand {
            font-size: 0.8rem;
        }

        .search-3d .form-control {
            padding: 10px 14px;
            font-size: 0.85rem;
        }

        .search-3d .btn-search {
            padding: 10px 14px;
        }

        .search-3d .btn-search span {
            display: none;
        }

        .card-title-3d {
            font-size: 0.85rem;
        }

        .card-meta-3d .meta-item {
            font-size: 0.7rem;
        }

        .badge-3d-type {
            font-size: 0.55rem;
            padding: 2px 10px;
        }

        .badge-3d-year {
            font-size: 0.55rem;
            padding: 2px 10px;
        }

        .pagination-3d .page-link {
            padding: 6px 12px;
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

    /* Animation d'entrée différée pour les cartes */
    .publication-card-3d {
        opacity: 0;
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .publication-card-3d:nth-child(1) { animation-delay: 0.05s; }
    .publication-card-3d:nth-child(2) { animation-delay: 0.10s; }
    .publication-card-3d:nth-child(3) { animation-delay: 0.15s; }
    .publication-card-3d:nth-child(4) { animation-delay: 0.20s; }
    .publication-card-3d:nth-child(5) { animation-delay: 0.25s; }
    .publication-card-3d:nth-child(6) { animation-delay: 0.30s; }
    .publication-card-3d:nth-child(7) { animation-delay: 0.35s; }
    .publication-card-3d:nth-child(8) { animation-delay: 0.40s; }
    .publication-card-3d:nth-child(9) { animation-delay: 0.45s; }
    .publication-card-3d:nth-child(10) { animation-delay: 0.50s; }
    .publication-card-3d:nth-child(11) { animation-delay: 0.55s; }
    .publication-card-3d:nth-child(12) { animation-delay: 0.60s; }
</style>
@endpush

@section('content')
<div class="container mt-4" style="perspective: 1200px;">
    
    <!-- En-tête 3D -->
    <div class="header-3d slide-in-left">
        <a class="navbar-brand" href="{{ url()->previous() }}">
            <i class="fas fa-arrow-left"></i>
            <span>Bibliothèque des Publications</span>
            <span class="badge-count">
                <i class="fas fa-book me-1"></i>
                {{ $publications->total() }} publications
            </span>
        </a>
    </div>

    <!-- Barre de recherche 3D -->
    <div class="search-3d slide-in-left" style="animation-delay: 0.05s;">
        <form method="GET" action="{{ route('search.publications') }}">
            <div class="input-group">
                <input type="text" class="form-control" 
                       placeholder="🔍 Rechercher une publication, un auteur, un domaine..." 
                       name="q" id="recherche" value="{{ request('q') }}">
                <button class="btn btn-search" type="submit">
                    <i class="fas fa-search"></i>
                    <span class="ms-2">Rechercher</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Alerte résultats 3D -->
    @if(request()->has('q') && request('q') != '')
        <div class="alert-3d-info mt-4 slide-in-left" style="animation-delay: 0.1s;">
            <div>
                <i class="fas fa-search me-2"></i>
                Résultats de recherche pour : <strong>"{{ request('q') }}"</strong>
                <span style="background: rgba(66, 153, 225, 0.15); padding: 2px 12px; border-radius: 50px; margin-left: 8px; font-size: 0.8rem;">
                    {{ $publications->total() }} résultat(s)
                </span>
            </div>
            <a href="{{ route('bibliotheque') }}" class="btn-clear">
                <i class="fas fa-times me-1"></i>Effacer
            </a>
        </div>
    @endif

    <!-- Grille des publications -->
    <div class="row mt-4" id="publicationsList">
        @if($publications->isEmpty())
            <div class="col-12 fade-in-up">
                <div class="empty-state-3d">
                    <i class="fas fa-book-open empty-icon"></i>
                    <h4>
                        @if(request()->has('q'))
                            Aucun résultat trouvé
                        @else
                            Bibliothèque vide
                        @endif
                    </h4>
                    <p>
                        @if(request()->has('q'))
                            Essayez avec d'autres mots-clés ou <a href="{{ route('bibliotheque') }}" style="color: #00a859;">retournez à la bibliothèque</a>
                        @else
                            Aucune publication n'est disponible pour le moment.
                        @endif
                    </p>
                    @if(request()->has('q'))
                        <div style="margin-top: 16px;">
                            <a href="{{ route('bibliotheque') }}" class="btn-action-3d-card details" style="font-size: 0.9rem; padding: 10px 24px;">
                                <i class="fas fa-arrow-left"></i> Voir toutes les publications
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @else
            @foreach($publications as $publication)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="publication-card-3d">
                        <div class="card-body-3d">
                            <!-- Badges -->
                            <div class="card-badges">
                                @php
                                    $typeClass = match($publication->type) {
                                        'Article' => 'article',
                                        'Conférence' => 'conference',
                                        'Chapitre' => 'chapitre',
                                        'Thèse' => 'these',
                                        default => 'article'
                                    };
                                @endphp
                                <span class="badge-3d-type {{ $typeClass }}">
                                    @if($publication->type == 'Article') 📄
                                    @elseif($publication->type == 'Conférence') 🎤
                                    @elseif($publication->type == 'Chapitre') 📖
                                    @elseif($publication->type == 'Thèse') 🎓
                                    @endif
                                    {{ $publication->type }}
                                </span>
                                <span class="badge-3d-year">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ $publication->annee }}
                                </span>
                            </div>

                            <!-- Titre -->
                            <h5 class="card-title-3d">{{ Str::limit($publication->titre, 60) }}</h5>

                            <!-- Résumé -->
                            <p class="card-resume-3d">{{ Str::limit($publication->resume, 120) }}</p>

                            <!-- Métadonnées -->
                            <div class="card-meta-3d">
                                <div class="meta-item">
                                    <i class="fas fa-user"></i>
                                    <span class="author-name">
                                        {{ $publication->auteurPrincipal->prenom }} {{ $publication->auteurPrincipal->nom }}
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-tag"></i>
                                    <span class="domain-tag">{{ Str::limit($publication->domaine, 25) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Footer avec actions -->
                        <div class="card-footer-3d">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('publications.show', $publication) }}" 
                                   class="btn-action-3d-card details">
                                    <i class="fas fa-eye"></i> Détails
                                </a>
                                @if($publication->lien_pdf)
                                    <a href="{{ asset('storage/' . $publication->lien_pdf) }}" 
                                       target="_blank" 
                                       class="btn-action-3d-card pdf">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Pagination 3D -->
    @if($publications->hasPages())
        <div class="pagination-3d">
            {{ $publications->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // === Recherche par touche Entrée ===
        const searchInput = document.getElementById('recherche');
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });

        // === Effet 3D sur les cartes ===
        const cards = document.querySelectorAll('.publication-card-3d');
        cards.forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 25;
                const rotateY = (centerX - x) / 25;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px) translateZ(25px) scale(1.01)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0) scale(1)';
            });
        });

        // === Animation des badges au survol ===
        const badges = document.querySelectorAll('.badge-3d-type, .badge-3d-year');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) translateZ(8px) scale(1.05)';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) translateZ(0) scale(1)';
            });
        });

        // === Effet de focus sur la recherche ===
        const searchGroup = document.querySelector('.search-3d .input-group');
        searchInput.addEventListener('focus', function() {
            searchGroup.style.borderColor = '#00a859';
            searchGroup.style.boxShadow = '0 4px 30px rgba(0, 168, 89, 0.1)';
            searchGroup.style.transform = 'translateY(-2px)';
        });

        searchInput.addEventListener('blur', function() {
            if (!this.value) {
                searchGroup.style.borderColor = '#e2e8f0';
                searchGroup.style.boxShadow = 'none';
                searchGroup.style.transform = 'translateY(0)';
            }
        });

        // === Compteur de caractères pour la recherche ===
        searchInput.addEventListener('input', function() {
            if (this.value.length > 0) {
                searchGroup.style.borderColor = '#00a859';
            } else {
                searchGroup.style.borderColor = '#e2e8f0';
            }
        });
    });
</script>
@endpush