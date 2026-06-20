@extends('layouts.app')

@section('title', 'Gestion des Publications - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE GESTION PUBLICATIONS - STYLES 3D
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

    @keyframes shimmerLine {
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

    .header-actions-3d .btn-3d {
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .header-actions-3d .btn-3d::before {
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

    .header-actions-3d .btn-3d:hover::before {
        transform: rotate(45deg) translateX(100%);
    }

    .header-actions-3d .btn-3d:hover {
        transform: translateY(-3px) translateZ(15px) scale(1.02);
    }

    .btn-3d-success {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.25);
    }

    .btn-3d-success:hover {
        box-shadow: 0 8px 35px rgba(0, 168, 89, 0.35);
        color: white;
    }

    .btn-3d-outline {
        background: transparent;
        color: #4a5568;
        border: 2px solid #e2e8f0;
    }

    .btn-3d-outline:hover {
        background: rgba(0, 168, 89, 0.06);
        border-color: #00a859;
        color: #2d3748;
    }

    /* ============================================
       BARRE DE RECHERCHE 3D
       ============================================ */
    .search-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        margin-bottom: 24px;
        transform: translateZ(5px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
    }

    .search-card-3d:hover {
        transform: translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .search-card-3d .card-body-3d {
        padding: 18px 22px;
    }

    .search-card-3d .input-group-3d {
        position: relative;
    }

    .search-card-3d .input-group-3d .input-group-text {
        background: white;
        border: 2px solid #e2e8f0;
        border-right: none;
        border-radius: 12px 0 0 12px;
        padding: 10px 16px;
        color: #a0aec0;
        transition: all 0.3s ease;
    }

    .search-card-3d .input-group-3d .form-control {
        border: 2px solid #e2e8f0;
        border-left: none;
        border-radius: 0;
        padding: 10px 16px;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        color: #2d3748;
    }

    .search-card-3d .input-group-3d .form-control:focus {
        border-color: #00a859;
        box-shadow: none;
        outline: none;
    }

    .search-card-3d .input-group-3d .form-control:focus + .input-group-text {
        border-color: #00a859;
    }

    .search-card-3d .input-group-3d .btn-search-3d {
        border: 2px solid #00a859;
        border-left: none;
        border-radius: 0 12px 12px 0;
        padding: 10px 24px;
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .search-card-3d .input-group-3d .btn-search-3d:hover {
        background: linear-gradient(135deg, #008542, #006b33);
        transform: scale(1.02);
    }

    /* ============================================
       CARTE TABLEAU 3D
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
    }

    .table-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .table-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 16px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .table-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
    }

    .table-card-3d .card-header-3d h5 i {
        color: #00a859;
    }

    .table-card-3d .card-header-3d .badge-count-3d {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        border-radius: 50px;
        padding: 2px 14px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-left: 8px;
    }

    .table-card-3d .card-header-3d .sort-select-3d {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 6px 14px;
        font-size: 0.8rem;
        font-weight: 500;
        color: #4a5568;
        background: white;
        transition: all 0.3s ease;
    }

    .table-card-3d .card-header-3d .sort-select-3d:focus {
        border-color: #00a859;
        outline: none;
    }

    .table-card-3d .card-body-3d {
        padding: 0;
    }

    /* ============================================
       TABLEAU 3D
       ============================================ */
    .table-3d {
        margin: 0;
        border-radius: 0;
    }

    .table-3d thead {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.04), rgba(0, 133, 66, 0.02));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
    }

    .table-3d thead th {
        padding: 14px 18px;
        font-weight: 700;
        font-size: 0.75rem;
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
        padding: 14px 18px;
        vertical-align: middle;
        border-color: rgba(0, 168, 89, 0.04);
        transition: all 0.3s ease;
    }

    .table-3d tbody tr {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        border-left: 3px solid transparent;
    }

    .table-3d tbody tr:hover {
        background: rgba(0, 168, 89, 0.02);
        transform: translateX(3px) translateZ(5px);
        border-left-color: #00a859;
    }

    .table-3d tbody tr:last-child td {
        border-bottom: none;
    }

    .table-3d .pub-title-3d {
        font-weight: 600;
        color: #1a202c;
        display: block;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .table-3d .pub-title-3d:hover {
        color: #00a859;
    }

    .table-3d .pub-pdf-link {
        font-size: 0.75rem;
        color: #fc8181;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .table-3d .pub-pdf-link:hover {
        color: #e53e3e;
        text-decoration: underline;
    }

    /* Badges 3D */
    .badge-3d-type {
        padding: 4px 14px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.7rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.3s ease;
        transform: translateZ(0);
    }

    .badge-3d-type:hover {
        transform: translateY(-2px) translateZ(5px) scale(1.05);
    }

    .badge-3d-type.article {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
        box-shadow: 0 2px 10px rgba(72, 187, 120, 0.25);
    }

    .badge-3d-type.conference {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
        box-shadow: 0 2px 10px rgba(66, 153, 225, 0.25);
    }

    .badge-3d-type.chapitre {
        background: linear-gradient(135deg, #805ad5, #6b46c1);
        color: white;
        box-shadow: 0 2px 10px rgba(128, 90, 213, 0.25);
    }

    .badge-3d-type.these {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
        box-shadow: 0 2px 10px rgba(237, 137, 54, 0.25);
    }

    .badge-3d-team {
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
        padding: 3px 12px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .badge-3d-team:hover {
        background: rgba(0, 168, 89, 0.12);
        transform: scale(1.05);
    }

    /* ============================================
       BOUTONS D'ACTION 3D
       ============================================ */
    .btn-action-3d {
        border: none;
        border-radius: 10px;
        padding: 6px 12px;
        font-size: 0.8rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin: 0 2px;
    }

    .btn-action-3d:hover {
        transform: translateY(-2px) translateZ(10px) scale(1.05);
    }

    .btn-action-3d-view {
        background: rgba(0, 168, 89, 0.06);
        color: #00a859;
    }

    .btn-action-3d-view:hover {
        background: rgba(0, 168, 89, 0.12);
        color: #008542;
    }

    .btn-action-3d-edit {
        background: rgba(66, 153, 225, 0.06);
        color: #3182ce;
    }

    .btn-action-3d-edit:hover {
        background: rgba(66, 153, 225, 0.12);
        color: #2b6cb0;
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
       PAGINATION 3D
       ============================================ */
    .pagination-wrapper-3d {
        padding: 16px 22px;
        border-top: 1px solid rgba(0, 168, 89, 0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        background: rgba(0, 168, 89, 0.01);
    }

    .pagination-wrapper-3d .info-text {
        color: #718096;
        font-size: 0.8rem;
    }

    .pagination-wrapper-3d .info-text strong {
        color: #1a202c;
    }

    .pagination-wrapper-3d .btn-page-3d {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 6px 14px;
        color: #4a5568;
        font-weight: 500;
        font-size: 0.8rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
        background: white;
        transform: translateZ(0);
    }

    .pagination-wrapper-3d .btn-page-3d:hover:not(:disabled) {
        background: rgba(0, 168, 89, 0.06);
        border-color: #00a859;
        transform: translateY(-2px) translateZ(5px);
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.1);
    }

    .pagination-wrapper-3d .btn-page-3d:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .pagination-wrapper-3d .page-number {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.9rem;
        margin: 0 8px;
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
        min-height: 100px;
        display: flex;
        align-items: center;
        padding: 16px 20px;
    }

    .stat-card-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        animation: pulseGlow 3s ease-in-out infinite;
    }

    .stat-card-3d:hover {
        transform: translateY(-3px) translateZ(15px) scale(1.01);
    }

    .stat-card-3d .stat-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 2.5rem;
        opacity: 0.12;
        color: white;
    }

    .stat-card-3d .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: white;
        line-height: 1.2;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: relative;
        z-index: 1;
    }

    .stat-card-3d .stat-label {
        color: rgba(255,255,255,0.85);
        font-weight: 500;
        font-size: 0.8rem;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .stat-card-3d.green {
        background: linear-gradient(135deg, #00a859, #008542);
        box-shadow: 0 8px 30px rgba(0, 168, 89, 0.2);
    }

    .stat-card-3d.blue {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        box-shadow: 0 8px 30px rgba(66, 153, 225, 0.2);
    }

    .stat-card-3d.purple {
        background: linear-gradient(135deg, #805ad5, #6b46c1);
        box-shadow: 0 8px 30px rgba(128, 90, 213, 0.2);
    }

    .stat-card-3d.orange {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        box-shadow: 0 8px 30px rgba(237, 137, 54, 0.2);
    }

    /* ============================================
       ETAT VIDE 3D
       ============================================ */
    .empty-state-3d {
        text-align: center;
        padding: 50px 20px;
    }

    .empty-state-3d .empty-icon {
        font-size: 4rem;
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
        margin-bottom: 8px;
    }

    .empty-state-3d p {
        color: #a0aec0;
        margin-bottom: 20px;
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
        padding: 18px 24px;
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

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .header-actions-3d {
            padding: 16px 18px;
        }

        .header-actions-3d h2 {
            font-size: 1.2rem;
        }

        .header-actions-3d h2 i {
            font-size: 1rem;
            padding: 8px 12px;
        }

        .stat-card-3d .stat-number {
            font-size: 1.6rem;
        }

        .stat-card-3d .stat-icon {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .header-actions-3d {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .header-actions-3d h2 {
            justify-content: center;
        }

        .header-actions-3d .btn-3d {
            justify-content: center;
        }

        .table-3d {
            font-size: 0.8rem;
        }

        .table-3d thead th,
        .table-3d tbody td {
            padding: 10px 12px;
        }

        .table-3d .pub-title-3d {
            font-size: 0.8rem;
        }

        .badge-3d-type {
            font-size: 0.6rem;
            padding: 2px 10px;
        }

        .pagination-wrapper-3d {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .stat-card-3d {
            min-height: 80px;
            padding: 14px 16px;
        }

        .stat-card-3d .stat-number {
            font-size: 1.4rem;
        }

        .search-card-3d .card-body-3d {
            padding: 14px 16px;
        }

        .table-card-3d .card-header-3d {
            flex-direction: column;
            align-items: stretch;
        }

        .table-card-3d .card-header-3d .sort-select-3d {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d h2 {
            font-size: 1rem;
        }

        .stat-card-3d .stat-number {
            font-size: 1.2rem;
        }

        .stat-card-3d .stat-icon {
            font-size: 1.6rem;
        }

        .table-3d {
            font-size: 0.7rem;
        }

        .table-3d thead th,
        .table-3d tbody td {
            padding: 8px 8px;
        }

        .btn-action-3d {
            padding: 4px 8px;
            font-size: 0.7rem;
        }

        .pagination-wrapper-3d .btn-page-3d {
            padding: 4px 10px;
            font-size: 0.7rem;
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
                    Gestion des Publications
                </h2>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('admin.publications.create') }}" class="btn-3d btn-3d-success" id="addPublicationBtn">
                        <i class="fas fa-plus-circle"></i>
                        Nouvelle Publication
                    </a>
                    <button class="btn-3d btn-3d-outline" id="exportPublicationsBtn">
                        <i class="fas fa-download"></i>
                        Exporter
                    </button>
                </div>
            </div>

            <!-- Barre de recherche 3D -->
            <div class="search-card-3d fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-body-3d">
                    <form method="GET" action="{{ route('admin.publications.index') }}" id="searchForm">
                        <div class="input-group-3d input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" name="q" id="searchInput" 
                                   placeholder="Rechercher par titre, auteur, mots-clés..."
                                   value="{{ request('q') }}">
                            <button class="btn-search-3d" type="submit" id="searchBtn">
                                <i class="fas fa-search me-1"></i>Rechercher
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tableau des publications 3D -->
            <div class="table-card-3d fade-in-up" style="animation-delay: 0.15s;">
                <div class="card-header-3d">
                    <h5>
                        <i class="fas fa-list"></i>
                        Liste des Publications
                        <span class="badge-count-3d">{{ $publications->total() }}</span>
                    </h5>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 0.75rem; color: #718096;">Tri :</span>
                        <select class="sort-select-3d" id="sortSelect">
                            <option value="date-desc">Date ↓</option>
                            <option value="date-asc">Date ↑</option>
                            <option value="title-asc">Titre A-Z</option>
                            <option value="title-desc">Titre Z-A</option>
                        </select>
                    </div>
                </div>
                <div class="card-body-3d">
                    @if($publications->isEmpty())
                        <div class="empty-state-3d">
                            <i class="fas fa-book-open empty-icon"></i>
                            <h4>Aucune publication</h4>
                            <p>Aucune publication n'est disponible dans le système.</p>
                            <a href="{{ route('admin.publications.create') }}" class="btn-3d btn-3d-success" style="display: inline-flex;">
                                <i class="fas fa-plus me-2"></i>Ajouter la première publication
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-3d">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th style="min-width: 200px;">
                                            <i class="fas fa-heading"></i>Titre
                                        </th>
                                        <th>
                                            <i class="fas fa-user"></i>Auteur
                                        </th>
                                        <th>
                                            <i class="fas fa-tag"></i>Type
                                        </th>
                                        <th>
                                            <i class="fas fa-microscope"></i>Domaine
                                        </th>
                                        <th>
                                            <i class="fas fa-calendar-alt"></i>Année
                                        </th>
                                        <th>
                                            <i class="fas fa-users"></i>Équipe
                                        </th>
                                        <th style="text-align: center; min-width: 120px;">
                                            <i class="fas fa-cog"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="publicationsTable">
                                    @foreach($publications as $publication)
                                    <tr>
                                        <td>
                                            <span style="
                                                font-weight: 700;
                                                color: #a0aec0;
                                                font-size: 0.8rem;
                                            ">#{{ $publication->id }}</span>
                                        </td>
                                        <td>
                                            <span class="pub-title-3d">{{ Str::limit($publication->titre, 55) }}</span>
                                            @if($publication->lien_pdf)
                                                <br>
                                                <a href="{{ asset('storage/' . $publication->lien_pdf) }}" 
                                                   target="_blank" 
                                                   class="pub-pdf-link">
                                                    <i class="fas fa-file-pdf me-1"></i>PDF
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            @if($publication->auteurPrincipal)
                                                <span style="font-weight: 500; color: #2d3748;">
                                                    {{ $publication->auteurPrincipal->prenom }} {{ $publication->auteurPrincipal->nom }}
                                                </span>
                                            @else
                                                <span style="color: #a0aec0; font-size: 0.8rem;">N/A</span>
                                            @endif
                                        </td>
                                        <td>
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
                                        </td>
                                        <td>
                                            <span style="font-size: 0.8rem; color: #4a5568;">
                                                {{ Str::limit($publication->domaine, 20) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: #2d3748;">
                                                {{ $publication->annee }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($publication->auteurPrincipal && $publication->auteurPrincipal->equipe)
                                                <span class="badge-3d-team">
                                                    {{ $publication->auteurPrincipal->equipe->nom_equipe }}
                                                </span>
                                            @else
                                                <span style="color: #a0aec0; font-size: 0.75rem;">N/A</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            <div style="display: flex; justify-content: center; gap: 4px; flex-wrap: wrap;">
                                                <a href="{{ route('admin.publications.show', $publication) }}" 
                                                   class="btn-action-3d btn-action-3d-view" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.publications.edit', $publication) }}" 
                                                   class="btn-action-3d btn-action-3d-edit" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.publications.destroy', $publication) }}" 
                                                      method="POST" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn-action-3d btn-action-3d-delete" 
                                                            onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette publication ?\nCette action est irréversible.')" 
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
                            <div class="pagination-wrapper-3d">
                                <div class="info-text">
                                    Affichage de <strong>{{ $publications->firstItem() }}</strong> à 
                                    <strong>{{ $publications->lastItem() }}</strong> sur 
                                    <strong>{{ $publications->total() }}</strong> publications
                                </div>
                                <div>
                                    @if($publications->onFirstPage())
                                        <button class="btn-page-3d" disabled>
                                            <i class="fas fa-chevron-left"></i>
                                        </button>
                                    @else
                                        <a href="{{ $publications->previousPageUrl() }}" class="btn-page-3d">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    @endif
                                    
                                    <span class="page-number">
                                        Page {{ $publications->currentPage() }}
                                    </span>
                                    
                                    @if($publications->hasMorePages())
                                        <a href="{{ $publications->nextPageUrl() }}" class="btn-page-3d">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @else
                                        <button class="btn-page-3d" disabled>
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Statistiques rapides 3D -->
            <div class="row mt-4">
                <div class="col-md-4 fade-in-up" style="animation-delay: 0.2s;">
                    <div class="stat-card-3d green">
                        <div class="card-body" style="padding: 0;">
                            <div class="stat-number count-up" data-target="{{ $publications->total() }}">0</div>
                            <p class="stat-label">Publications totales</p>
                        </div>
                        <i class="fas fa-book-open stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-4 fade-in-up" style="animation-delay: 0.25s;">
                    <div class="stat-card-3d blue">
                        <div class="card-body" style="padding: 0;">
                            @php
                                $articlesCount = $publications->where('type', 'Article')->count();
                            @endphp
                            <div class="stat-number count-up" data-target="{{ $articlesCount }}">0</div>
                            <p class="stat-label">Articles scientifiques</p>
                        </div>
                        <i class="fas fa-file-alt stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-4 fade-in-up" style="animation-delay: 0.3s;">
                    <div class="stat-card-3d purple">
                        <div class="card-body" style="padding: 0;">
                            @php
                                $conferencesCount = $publications->where('type', 'Conférence')->count();
                            @endphp
                            <div class="stat-number count-up" data-target="{{ $conferencesCount }}">0</div>
                            <p class="stat-label">Conférences</p>
                        </div>
                        <i class="fas fa-microphone stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Filtres Avancés 3D -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-3d">
            <div class="modal-header-3d">
                <h5 class="modal-title">
                    <i class="fas fa-filter me-2"></i>Filtres Avancés
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body-3d">
                <form id="filterForm">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #2d3748;">
                            <i class="fas fa-microscope me-1" style="color: #00a859;"></i>Domaine
                        </label>
                        <select class="form-control-3d" id="filterDomaine" style="
                            border: 2px solid #e2e8f0;
                            border-radius: 12px;
                            padding: 10px 16px;
                            width: 100%;
                            transition: all 0.3s ease;
                        ">
                            <option value="">Tous les domaines</option>
                            <option value="Intelligence Artificielle">Intelligence Artificielle</option>
                            <option value="Informatique">Informatique</option>
                            <option value="Mathématiques">Mathématiques</option>
                            <option value="Génie Civil">Génie Civil</option>
                            <option value="Biologie">Biologie</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #2d3748;">
                            <i class="fas fa-tag me-1" style="color: #00a859;"></i>Type
                        </label>
                        <select class="form-control-3d" id="filterType" style="
                            border: 2px solid #e2e8f0;
                            border-radius: 12px;
                            padding: 10px 16px;
                            width: 100%;
                            transition: all 0.3s ease;
                        ">
                            <option value="">Tous les types</option>
                            <option value="Article">📄 Article</option>
                            <option value="Conférence">🎤 Conférence</option>
                            <option value="Chapitre">📖 Chapitre de livre</option>
                            <option value="Thèse">🎓 Thèse</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #2d3748;">
                            <i class="fas fa-calendar-alt me-1" style="color: #00a859;"></i>Année
                        </label>
                        <select class="form-control-3d" id="filterAnnee" style="
                            border: 2px solid #e2e8f0;
                            border-radius: 12px;
                            padding: 10px 16px;
                            width: 100%;
                            transition: all 0.3s ease;
                        ">
                            <option value="">Toutes les années</option>
                            @for($year = date('Y'); $year >= 2020; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #2d3748;">
                            <i class="fas fa-users me-1" style="color: #00a859;"></i>Équipe
                        </label>
                        <select class="form-control-3d" id="filterEquipe" style="
                            border: 2px solid #e2e8f0;
                            border-radius: 12px;
                            padding: 10px 16px;
                            width: 100%;
                            transition: all 0.3s ease;
                        ">
                            <option value="">Toutes les équipes</option>
                            @foreach(\App\Models\Equipe::all() as $equipe)
                                <option value="{{ $equipe->id }}">{{ $equipe->nom_equipe }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-grid gap-2" style="grid-template-columns: 1fr 1fr;">
                        <button type="button" class="btn-3d btn-3d-success" id="applyFilters" style="justify-content: center;">
                            <i class="fas fa-check me-1"></i>Appliquer
                        </button>
                        <button type="button" class="btn-3d btn-3d-outline" id="resetFilters" style="justify-content: center;">
                            <i class="fas fa-redo me-1"></i>Réinitialiser
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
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
                animateCountUp(el, target, 800);
            }
        });

        // ============================================
        // FILTRAGE EN TEMPS RÉEL
        // ============================================
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('#publicationsTable tr');

        searchInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            let visibleCount = 0;
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const isVisible = text.indexOf(value) > -1;
                row.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });
            
            // Mise à jour du compteur
            const totalBadge = document.querySelector('.badge-count-3d');
            if (totalBadge) {
                totalBadge.textContent = visibleCount;
            }
        });

        // ============================================
        // TRI
        // ============================================
        document.getElementById('sortSelect').addEventListener('change', function() {
            const value = this.value;
            const tbody = document.querySelector('#publicationsTable');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                const aText = a.querySelector('.pub-title-3d')?.textContent || '';
                const bText = b.querySelector('.pub-title-3d')?.textContent || '';
                const aDate = a.querySelector('td:nth-child(6)')?.textContent || '';
                const bDate = b.querySelector('td:nth-child(6)')?.textContent || '';
                
                switch(value) {
                    case 'title-asc':
                        return aText.localeCompare(bText);
                    case 'title-desc':
                        return bText.localeCompare(aText);
                    case 'date-asc':
                        return parseInt(aDate) - parseInt(bDate);
                    case 'date-desc':
                        return parseInt(bDate) - parseInt(aDate);
                    default:
                        return 0;
                }
            });
            
            rows.forEach(row => tbody.appendChild(row));
        });

        // ============================================
        // EXPORT
        // ============================================
        document.getElementById('exportPublicationsBtn').addEventListener('click', function() {
            if (confirm('Exporter toutes les publications en CSV ?')) {
                window.location.href = "{{ route('admin.publications.index') }}?export=csv";
            }
        });

        // ============================================
        // FILTRES AVANCÉS
        // ============================================
        document.getElementById('applyFilters').addEventListener('click', function() {
            const domaine = document.getElementById('filterDomaine').value;
            const type = document.getElementById('filterType').value;
            const annee = document.getElementById('filterAnnee').value;
            const equipe = document.getElementById('filterEquipe').value;
            
            const url = new URL(window.location.href);
            if (domaine) url.searchParams.set('domaine', domaine);
            if (type) url.searchParams.set('type', type);
            if (annee) url.searchParams.set('annee', annee);
            if (equipe) url.searchParams.set('equipe', equipe);
            
            window.location.href = url.toString();
        });

        document.getElementById('resetFilters').addEventListener('click', function() {
            document.querySelectorAll('#filterForm select').forEach(select => select.value = '');
            window.location.href = "{{ route('admin.publications.index') }}";
        });

        // ============================================
        // EFFET 3D SUR LES LIGNES DU TABLEAU
        // ============================================
        const rows = document.querySelectorAll('#publicationsTable tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 4px 15px rgba(0, 168, 89, 0.04)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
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
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px) translateZ(15px) scale(1.01)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0) scale(1)';
            });
        });
    });
</script>
@endpush