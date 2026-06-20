@extends('layouts.app')

@section('title', 'Mes Publications - EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE MES PUBLICATIONS - STYLES 3D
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
    .header-actions-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 28px;
        padding: 16px 22px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 14px;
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
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.3rem;
    }

    .header-actions-3d h2 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 8px 12px;
        border-radius: 12px;
        font-size: 1.2rem;
        animation: iconPulse 2s ease-in-out infinite;
    }

    @keyframes iconPulse {
        0%, 100% { transform: scale(1) rotate(0deg); }
        25% { transform: scale(1.1) rotate(-3deg); }
        75% { transform: scale(0.95) rotate(3deg); }
    }

    .header-actions-3d .badge-count {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        border-radius: 50px;
        padding: 1px 12px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-left: 6px;
    }

    .btn-3d-primary-header {
        background: linear-gradient(135deg, #00a859, #008542);
        border: none;
        color: white;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
        position: relative;
        overflow: hidden;
    }

    .btn-3d-primary-header::before {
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

    .btn-3d-primary-header:hover {
        transform: translateY(-3px) translateZ(12px) scale(1.02);
        box-shadow: 0 8px 25px rgba(0, 168, 89, 0.3);
        color: white;
    }

    .btn-3d-primary-header:hover::before {
        transform: rotate(45deg) translateX(100%);
    }

    /* ============================================
       CARTE PRINCIPALE 3D
       ============================================ */
    .card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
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
        transform: translateY(-4px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .card-3d .card-body-3d {
        padding: 20px;
        position: relative;
        z-index: 1;
    }

    /* ============================================
       TABLEAU 3D
       ============================================ */
    .table-3d {
        border-radius: 12px;
        overflow: hidden;
        margin: 0;
    }

    .table-3d thead {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.04), rgba(0, 133, 66, 0.02));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
    }

    .table-3d thead th {
        padding: 12px 16px;
        font-weight: 700;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #4a5568;
        border: none;
        white-space: nowrap;
    }

    .table-3d thead th i {
        color: #00a859;
        margin-right: 6px;
    }

    .table-3d tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border-color: rgba(0, 168, 89, 0.04);
        transition: all 0.3s ease;
    }

    .table-3d tbody tr {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
    }

    .table-3d tbody tr:hover {
        background: rgba(0, 168, 89, 0.02);
        transform: translateX(3px) translateZ(5px);
    }

    .table-3d tbody tr:last-child td {
        border-bottom: none;
    }

    /* Titre de publication */
    .pub-title-3d {
        font-weight: 600;
        color: #1a202c;
        display: block;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }

    .pub-title-3d:hover {
        color: #00a859;
    }

    .pub-resume-3d {
        color: #718096;
        font-size: 0.75rem;
        display: block;
        margin-top: 2px;
        line-height: 1.4;
    }

    /* Badges 3D */
    .badge-3d {
        padding: 3px 12px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.65rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.3s ease;
        transform: translateZ(0);
    }

    .badge-3d:hover {
        transform: translateY(-2px) translateZ(5px) scale(1.05);
    }

    .badge-3d-article {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
        box-shadow: 0 2px 8px rgba(72, 187, 120, 0.2);
    }

    .badge-3d-conference {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
        box-shadow: 0 2px 8px rgba(66, 153, 225, 0.2);
    }

    .badge-3d-chapitre {
        background: linear-gradient(135deg, #805ad5, #6b46c1);
        color: white;
        box-shadow: 0 2px 8px rgba(128, 90, 213, 0.2);
    }

    .badge-3d-these {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
        box-shadow: 0 2px 8px rgba(237, 137, 54, 0.2);
    }

    .badge-3d-domaine {
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
        border: 1px solid rgba(0, 168, 89, 0.08);
        font-size: 0.6rem;
        padding: 2px 10px;
    }

    /* Boutons d'action 3D */
    .btn-action-3d {
        border: none;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 0.75rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin: 0 2px;
    }

    .btn-action-3d:hover {
        transform: translateY(-2px) translateZ(8px) scale(1.05);
    }

    .btn-action-3d-edit {
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
    }

    .btn-action-3d-edit:hover {
        background: rgba(0, 168, 89, 0.15);
        color: #008542;
    }

    .btn-action-3d-pdf {
        background: rgba(252, 129, 129, 0.08);
        color: #fc8181;
    }

    .btn-action-3d-pdf:hover {
        background: rgba(252, 129, 129, 0.15);
        color: #e53e3e;
    }

    .btn-action-3d-delete {
        background: rgba(229, 62, 62, 0.06);
        color: #e53e3e;
    }

    .btn-action-3d-delete:hover {
        background: rgba(229, 62, 62, 0.12);
        color: #c53030;
    }

    /* ============================================
       ÉTAT VIDE 3D
       ============================================ */
    .empty-state-3d {
        text-align: center;
        padding: 40px 20px;
    }

    .empty-state-3d .empty-icon {
        font-size: 3.5rem;
        color: #e2e8f0;
        margin-bottom: 16px;
        display: block;
        animation: floatEmpty 3s ease-in-out infinite;
    }

    @keyframes floatEmpty {
        0%, 100% { transform: translateY(0) translateZ(0); }
        50% { transform: translateY(-10px) translateZ(10px); }
    }

    .empty-state-3d h4 {
        color: #4a5568;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 6px;
    }

    .empty-state-3d p {
        color: #a0aec0;
        font-size: 0.9rem;
        margin-bottom: 16px;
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
        min-height: 85px;
        display: flex;
        align-items: center;
        padding: 12px 16px;
    }

    .stat-card-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        animation: pulseGlow 3s ease-in-out infinite;
    }

    .stat-card-3d:hover {
        transform: translateY(-4px) translateZ(15px) scale(1.01);
    }

    .stat-card-3d .stat-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 2.2rem;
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
       PAGINATION 3D
       ============================================ */
    .pagination-3d {
        display: flex;
        justify-content: center;
        gap: 6px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid rgba(0, 168, 89, 0.06);
    }

    .pagination-3d .page-link {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 14px;
        color: #4a5568;
        font-weight: 500;
        font-size: 0.8rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
        background: white;
        transform: translateZ(0);
    }

    .pagination-3d .page-link:hover {
        background: rgba(0, 168, 89, 0.06);
        border-color: #00a859;
        transform: translateY(-2px) translateZ(5px);
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.1);
    }

    .pagination-3d .page-item.active .page-link {
        background: linear-gradient(135deg, #00a859, #008542);
        border-color: #00a859;
        color: white;
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
    }

    .pagination-3d .page-item.disabled .page-link {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .table-3d {
            font-size: 0.85rem;
        }

        .stat-card-3d .stat-number {
            font-size: 1.5rem;
        }

        .stat-card-3d .stat-icon {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 768px) {
        .header-actions-3d {
            padding: 14px 16px;
        }

        .header-actions-3d h2 {
            font-size: 1.1rem;
        }

        .header-actions-3d h2 i {
            font-size: 1rem;
            padding: 6px 10px;
        }

        .btn-3d-primary-header {
            padding: 8px 14px;
            font-size: 0.8rem;
        }

        .btn-3d-primary-header span {
            display: none;
        }

        .card-3d .card-body-3d {
            padding: 14px;
        }

        .table-3d thead th,
        .table-3d tbody td {
            padding: 8px 10px;
            font-size: 0.75rem;
        }

        .pub-title-3d {
            font-size: 0.8rem;
        }

        .pub-resume-3d {
            font-size: 0.65rem;
        }

        .badge-3d {
            font-size: 0.55rem;
            padding: 2px 8px;
        }

        .stat-card-3d {
            min-height: 70px;
            padding: 10px 12px;
        }

        .stat-card-3d .stat-number {
            font-size: 1.3rem;
        }

        .stat-card-3d .stat-label {
            font-size: 0.65rem;
        }

        .stat-card-3d .stat-icon {
            font-size: 1.6rem;
        }

        .pagination-3d .page-link {
            padding: 4px 10px;
            font-size: 0.7rem;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d {
            padding: 12px 14px;
            flex-direction: column;
            align-items: stretch;
        }

        .header-actions-3d h2 {
            font-size: 1rem;
            justify-content: center;
        }

        .btn-3d-primary-header {
            justify-content: center;
            width: 100%;
        }

        .table-3d thead th,
        .table-3d tbody td {
            padding: 6px 8px;
            font-size: 0.65rem;
        }

        .stat-card-3d .stat-number {
            font-size: 1.1rem;
        }

        .stat-card-3d .stat-label {
            font-size: 0.6rem;
        }
    }

    /* Scrollbar personnalisée */
    .table-responsive::-webkit-scrollbar {
        height: 4px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f7fafc;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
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
<div class="container mt-4" style="perspective: 1200px;">
    
    <!-- En-tête avec actions 3D -->
    <div class="header-actions-3d slide-in-left">
        <h2>
            <i class="fas fa-book"></i>
            Mes Publications
            <span class="badge-count">{{ $publications->total() }}</span>
        </h2>
        <a href="{{ route('professor.publications.create') }}" class="btn-3d-primary-header">
            <i class="fas fa-plus-circle"></i>
            <span>Nouvelle Publication</span>
        </a>
    </div>

    <!-- Contenu principal -->
    @if($publications->isEmpty())
        <!-- État vide 3D -->
        <div class="card-3d fade-in-up">
            <div class="card-body-3d">
                <div class="empty-state-3d">
                    <i class="fas fa-book-open empty-icon"></i>
                    <h4>Aucune publication</h4>
                    <p>Vous n'avez pas encore publié d'article. Commencez dès maintenant !</p>
                    <a href="{{ route('professor.publications.create') }}" class="btn-3d-primary-header" style="display: inline-flex;">
                        <i class="fas fa-plus-circle me-2"></i>
                        Créer ma première publication
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Tableau des publications -->
        <div class="card-3d fade-in-up">
            <div class="card-body-3d">
                <div class="table-responsive">
                    <table class="table table-3d">
                        <thead>
                            <tr>
                                <th style="min-width: 180px;">
                                    <i class="fas fa-heading"></i>Titre
                                </th>
                                <th>
                                    <i class="fas fa-tag"></i>Type
                                </th>
                                <th>
                                    <i class="fas fa-calendar-alt"></i>Année
                                </th>
                                <th>
                                    <i class="fas fa-microscope"></i>Domaine
                                </th>
                                <th class="text-center">
                                    <i class="fas fa-file-pdf"></i>PDF
                                </th>
                                <th class="text-center">
                                    <i class="fas fa-cog"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($publications as $publication)
                            <tr>
                                <td>
                                    <span class="pub-title-3d">{{ Str::limit($publication->titre, 55) }}</span>
                                    <span class="pub-resume-3d">{{ Str::limit($publication->resume, 70) }}</span>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match($publication->type) {
                                            'Article' => 'badge-3d-article',
                                            'Conférence' => 'badge-3d-conference',
                                            'Chapitre' => 'badge-3d-chapitre',
                                            'Thèse' => 'badge-3d-these',
                                            default => 'badge-3d-article'
                                        };
                                    @endphp
                                    <span class="badge-3d {{ $badgeClass }}">
                                        @if($publication->type == 'Article') 📄
                                        @elseif($publication->type == 'Conférence') 🎤
                                        @elseif($publication->type == 'Chapitre') 📖
                                        @elseif($publication->type == 'Thèse') 🎓
                                        @endif
                                        {{ $publication->type }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-weight: 600; color: #2d3748; font-size: 0.85rem;">
                                        {{ $publication->annee }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-3d badge-3d-domaine">
                                        {{ Str::limit($publication->domaine, 18) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($publication->lien_pdf)
                                        <a href="{{ asset('storage/' . $publication->lien_pdf) }}" 
                                           target="_blank" 
                                           class="btn-action-3d btn-action-3d-pdf"
                                           title="Voir le PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    @else
                                        <span style="color: #a0aec0; font-size: 0.7rem;">
                                            <i class="fas fa-minus"></i>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('professor.publications.edit', $publication) }}" 
                                           class="btn-action-3d btn-action-3d-edit" 
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('professor.publications.destroy', $publication) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-action-3d btn-action-3d-delete" 
                                                    onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette publication ? Cette action est irréversible.')" 
                                                    title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination 3D -->
                @if($publications->hasPages())
                    <div class="pagination-3d">
                        {{ $publications->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Cartes statistiques 3D -->
    <div class="row mt-4">
        <div class="col-md-3 col-6 fade-in-up">
            <div class="stat-card-3d green">
                <div class="card-body" style="padding: 0;">
                    <div class="stat-number count-up" data-target="{{ $publications->total() }}">0</div>
                    <p class="stat-label">Publications totales</p>
                </div>
                <i class="fas fa-book-open stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.1s;">
            <div class="stat-card-3d blue">
                <div class="card-body" style="padding: 0;">
                    @php
                        $articlesCount = $publications->where('type', 'Article')->count();
                    @endphp
                    <div class="stat-number count-up" data-target="{{ $articlesCount }}">0</div>
                    <p class="stat-label">Articles</p>
                </div>
                <i class="fas fa-file-alt stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.2s;">
            <div class="stat-card-3d purple">
                <div class="card-body" style="padding: 0;">
                    @php
                        $conferencesCount = $publications->where('type', 'Conférence')->count();
                    @endphp
                    <div class="stat-number count-up" data-target="{{ $conferencesCount }}">0</div>
                    <p class="stat-label">Conférences</p>
                </div>
                <i class="fas fa-chalkboard-teacher stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.3s;">
            <div class="stat-card-3d orange">
                <div class="card-body" style="padding: 0;">
                    @php
                        $pdfCount = $publications->whereNotNull('lien_pdf')->count();
                    @endphp
                    <div class="stat-number count-up" data-target="{{ $pdfCount }}">0</div>
                    <p class="stat-label">Avec PDF</p>
                </div>
                <i class="fas fa-file-pdf stat-icon"></i>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // === Animation des compteurs ===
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
                animateCountUp(el, target, 700);
            }
        });

        // === Effet 3D sur les cartes statistiques ===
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
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px) translateZ(15px) scale(1.01)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0) scale(1)';
            });
        });

        // === Effet 3D sur les lignes du tableau ===
        const rows = document.querySelectorAll('.table-3d tbody tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 4px 15px rgba(0, 168, 89, 0.04)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        });

        // === Animation des badges au survol ===
        const badges = document.querySelectorAll('.badge-3d');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) translateZ(8px) scale(1.08)';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) translateZ(0) scale(1)';
            });
        });

        // === Confirmation de suppression améliorée ===
        const deleteButtons = document.querySelectorAll('.btn-action-3d-delete');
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