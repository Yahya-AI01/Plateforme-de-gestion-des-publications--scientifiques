@extends('layouts.app')

@section('title', 'Gestion des Professeurs - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE GESTION PROFESSEURS - STYLES 3D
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

    .header-actions-3d .btn-3d-primary {
        background: linear-gradient(135deg, #00a859, #008542);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.25);
        position: relative;
        overflow: hidden;
        text-decoration: none;
    }

    .header-actions-3d .btn-3d-primary::before {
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

    .header-actions-3d .btn-3d-primary:hover::before {
        transform: rotate(45deg) translateX(100%);
    }

    .header-actions-3d .btn-3d-primary:hover {
        transform: translateY(-3px) translateZ(15px) scale(1.02);
        box-shadow: 0 8px 35px rgba(0, 168, 89, 0.35);
        color: white;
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
        padding: 16px 22px;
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
        padding: 12px 18px;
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

    /* Avatar 3D */
    .avatar-3d {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(0, 168, 89, 0.15);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
    }

    .avatar-3d:hover {
        transform: scale(1.1) translateZ(10px) rotate(5deg);
        border-color: #00a859;
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
    }

    .avatar-placeholder-3d {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a859, #008542);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
        border: 2px solid rgba(255,255,255,0.2);
        transition: all 0.3s ease;
    }

    .avatar-placeholder-3d:hover {
        transform: scale(1.1) translateZ(10px);
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
    }

    /* Badges 3D */
    .badge-3d-grade {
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

    .badge-3d-grade:hover {
        transform: translateY(-2px) translateZ(5px) scale(1.05);
    }

    .badge-3d-grade.docteur {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
        box-shadow: 0 2px 10px rgba(72, 187, 120, 0.25);
    }

    .badge-3d-grade.doctorant {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
        box-shadow: 0 2px 10px rgba(66, 153, 225, 0.25);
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
       ÉTAT VIDE 3D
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

        .header-actions-3d .btn-3d-primary {
            padding: 10px 18px;
            font-size: 0.85rem;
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
            padding: 16px 18px;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .header-actions-3d h2 {
            justify-content: center;
        }

        .header-actions-3d .btn-3d-primary {
            justify-content: center;
        }

        .table-3d {
            font-size: 0.8rem;
        }

        .table-3d thead th,
        .table-3d tbody td {
            padding: 10px 12px;
        }

        .badge-3d-grade {
            font-size: 0.6rem;
            padding: 2px 10px;
        }

        .badge-3d-team {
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

        .avatar-3d,
        .avatar-placeholder-3d {
            width: 34px;
            height: 34px;
            font-size: 0.7rem;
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
            padding: 6px 8px;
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

    /* Champs de formulaire modal */
    .form-control-3d-modal {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        color: #2d3748;
        width: 100%;
    }

    .form-control-3d-modal:focus {
        border-color: #00a859;
        box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1);
        transform: translateY(-2px);
        outline: none;
    }

    select.form-control-3d-modal {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2300a859' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 12px;
        padding-right: 45px;
        cursor: pointer;
    }

    .modal .form-label {
        font-weight: 600;
        color: #2d3748;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .modal .form-label i {
        color: #00a859;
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
                    Gestion des Professeurs
                </h2>
                <button class="btn-3d-primary" id="addProfessorBtn" data-bs-toggle="modal" data-bs-target="#addProfessorModal">
                    <i class="fas fa-plus-circle"></i>
                    Ajouter un professeur
                </button>
            </div>

            <!-- Barre de recherche 3D -->
            <div class="search-card-3d fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-body-3d">
                    <form action="{{ route('admin.search.professeurs') }}" method="GET" id="searchForm">
                        <div class="input-group-3d input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" name="q" id="searchInput" 
                                   placeholder="Rechercher un professeur par nom, email ou domaine..."
                                   value="{{ request('q') }}">
                            <button class="btn-search-3d" type="submit" id="searchBtn">
                                <i class="fas fa-search me-1"></i>Rechercher
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tableau des professeurs 3D -->
            <div class="table-card-3d fade-in-up" style="animation-delay: 0.15s;">
                <div class="card-header-3d">
                    <h5>
                        <i class="fas fa-list"></i>
                        Liste des Professeurs
                        <span class="badge-count-3d">{{ $professeurs->total() }}</span>
                    </h5>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 0.75rem; color: #718096;">
                            <i class="fas fa-filter me-1"></i>Filtres
                        </span>
                        <select class="form-select form-select-sm" style="
                            border: 2px solid #e2e8f0;
                            border-radius: 10px;
                            padding: 4px 12px;
                            font-size: 0.8rem;
                            width: auto;
                        " id="gradeFilter">
                            <option value="">Tous les grades</option>
                            <option value="Docteur">Docteur</option>
                            <option value="Doctorant">Doctorant</option>
                        </select>
                    </div>
                </div>
                <div class="card-body-3d">
                    @if($professeurs->isEmpty())
                        <div class="empty-state-3d">
                            <i class="fas fa-users-slash empty-icon"></i>
                            <h4>Aucun professeur</h4>
                            <p>Aucun professeur n'est enregistré dans le système.</p>
                            <button class="btn-3d-primary" data-bs-toggle="modal" data-bs-target="#addProfessorModal" style="border: none;">
                                <i class="fas fa-plus me-2"></i>Ajouter le premier professeur
                            </button>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-3d">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th style="width: 60px;">Photo</th>
                                        <th style="min-width: 150px;">
                                            <i class="fas fa-user"></i>Nom & Prénom
                                        </th>
                                        <th>
                                            <i class="fas fa-envelope"></i>Email
                                        </th>
                                        <th>
                                            <i class="fas fa-graduation-cap"></i>Grade
                                        </th>
                                        <th>
                                            <i class="fas fa-users"></i>Équipe
                                        </th>
                                        <th>
                                            <i class="fas fa-microscope"></i>Domaine
                                        </th>
                                        <th style="text-align: center; min-width: 120px;">
                                            <i class="fas fa-cog"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="professorsTable">
                                    @foreach($professeurs as $professeur)
                                    <tr data-grade="{{ $professeur->grade }}">
                                        <td>
                                            <span style="
                                                font-weight: 700;
                                                color: #a0aec0;
                                                font-size: 0.8rem;
                                            ">#{{ $professeur->id }}</span>
                                        </td>
                                        <td>
                                            @if($professeur->photo)
                                                <img src="{{ asset('storage/' . $professeur->photo) }}" 
                                                     alt="{{ $professeur->prenom }}" 
                                                     class="avatar-3d">
                                            @else
                                                <div class="avatar-placeholder-3d">
                                                    {{ strtoupper(substr($professeur->prenom, 0, 1)) }}{{ strtoupper(substr($professeur->nom, 0, 1)) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong style="color: #1a202c;">
                                                {{ $professeur->prenom }} {{ $professeur->nom }}
                                            </strong>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $professeur->email }}" 
                                               style="color: #4a5568; text-decoration: none; transition: all 0.3s ease;"
                                               onmouseover="this.style.color='#00a859'"
                                               onmouseout="this.style.color='#4a5568'">
                                                {{ $professeur->email }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge-3d-grade {{ $professeur->grade == 'Docteur' ? 'docteur' : 'doctorant' }}">
                                                @if($professeur->grade == 'Docteur') 🎓
                                                @else 📚
                                                @endif
                                                {{ $professeur->grade }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($professeur->equipe)
                                                <span class="badge-3d-team">
                                                    {{ $professeur->equipe->nom_equipe }}
                                                </span>
                                            @else
                                                <span style="color: #a0aec0; font-size: 0.75rem;">
                                                    <i class="fas fa-minus"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span style="font-size: 0.8rem; color: #4a5568;">
                                                {{ $professeur->domaine ?? 'Non défini' }}
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <div style="display: flex; justify-content: center; gap: 4px; flex-wrap: wrap;">
                                                <a href="{{ route('admin.professeurs.show', $professeur) }}" 
                                                   class="btn-action-3d btn-action-3d-view" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.professeurs.edit', $professeur) }}" 
                                                   class="btn-action-3d btn-action-3d-edit" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.professeurs.destroy', $professeur) }}" 
                                                      method="POST" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn-action-3d btn-action-3d-delete" 
                                                            onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce professeur ?\nCette action est irréversible.')" 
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
                        @if($professeurs->hasPages())
                            <div class="pagination-wrapper-3d">
                                <div class="info-text">
                                    Affichage de <strong>{{ $professeurs->firstItem() }}</strong> à 
                                    <strong>{{ $professeurs->lastItem() }}</strong> sur 
                                    <strong>{{ $professeurs->total() }}</strong> professeurs
                                </div>
                                <div>
                                    @if($professeurs->onFirstPage())
                                        <button class="btn-page-3d" disabled>
                                            <i class="fas fa-chevron-left"></i>
                                        </button>
                                    @else
                                        <a href="{{ $professeurs->previousPageUrl() }}" class="btn-page-3d">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    @endif
                                    
                                    <span class="page-number">
                                        Page {{ $professeurs->currentPage() }}
                                    </span>
                                    
                                    @if($professeurs->hasMorePages())
                                        <a href="{{ $professeurs->nextPageUrl() }}" class="btn-page-3d">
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

            <!-- Statistiques 3D -->
            <div class="row mt-4">
                <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.2s;">
                    <div class="stat-card-3d green">
                        <div class="card-body" style="padding: 0;">
                            <div class="stat-number count-up" data-target="{{ $professeurs->total() }}">0</div>
                            <p class="stat-label">Professeurs totaux</p>
                        </div>
                        <i class="fas fa-users stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.25s;">
                    <div class="stat-card-3d blue">
                        <div class="card-body" style="padding: 0;">
                            @php
                                $doctorsCount = $professeurs->where('grade', 'Docteur')->count();
                            @endphp
                            <div class="stat-number count-up" data-target="{{ $doctorsCount }}">0</div>
                            <p class="stat-label">Docteurs</p>
                        </div>
                        <i class="fas fa-user-graduate stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.3s;">
                    <div class="stat-card-3d purple">
                        <div class="card-body" style="padding: 0;">
                            @php
                                $phdStudentsCount = $professeurs->where('grade', 'Doctorant')->count();
                            @endphp
                            <div class="stat-number count-up" data-target="{{ $phdStudentsCount }}">0</div>
                            <p class="stat-label">Doctorants</p>
                        </div>
                        <i class="fas fa-user-graduate stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in-up" style="animation-delay: 0.35s;">
                    <div class="stat-card-3d orange">
                        <div class="card-body" style="padding: 0;">
                            @php
                                $teamsCount = $professeurs->pluck('equipe_id')->unique()->filter()->count();
                            @endphp
                            <div class="stat-number count-up" data-target="{{ $teamsCount }}">0</div>
                            <p class="stat-label">Équipes représentées</p>
                        </div>
                        <i class="fas fa-building stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajouter Professeur 3D -->
<div class="modal fade" id="addProfessorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-content-3d">
            <div class="modal-header-3d">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>Ajouter un nouveau professeur
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body-3d">
                <form method="POST" action="{{ route('admin.professeurs.store') }}" id="addProfessorForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 form-group-3d">
                            <label class="form-label">
                                <i class="fas fa-user"></i>Nom
                                <span style="color: #fc8181;">*</span>
                            </label>
                            <input type="text" class="form-control-3d-modal" name="nom" required placeholder="Ex: BENALI">
                        </div>
                        <div class="col-md-6 form-group-3d">
                            <label class="form-label">
                                <i class="fas fa-user"></i>Prénom
                                <span style="color: #fc8181;">*</span>
                            </label>
                            <input type="text" class="form-control-3d-modal" name="prenom" required placeholder="Ex: Mohamed">
                        </div>
                    </div>
                    
                    <div class="form-group-3d">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>Email
                            <span style="color: #fc8181;">*</span>
                        </label>
                        <input type="email" class="form-control-3d-modal" name="email" required placeholder="ex: mohamed.benali@emsi.ma">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 form-group-3d">
                            <label class="form-label">
                                <i class="fas fa-lock"></i>Mot de passe
                                <span style="color: #fc8181;">*</span>
                            </label>
                            <input type="password" class="form-control-3d-modal" name="password" required placeholder="Minimum 8 caractères">
                        </div>
                        <div class="col-md-6 form-group-3d">
                            <label class="form-label">
                                <i class="fas fa-check-circle"></i>Confirmer
                                <span style="color: #fc8181;">*</span>
                            </label>
                            <input type="password" class="form-control-3d-modal" name="password_confirmation" required placeholder="Confirmez le mot de passe">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 form-group-3d">
                            <label class="form-label">
                                <i class="fas fa-graduation-cap"></i>Grade
                                <span style="color: #fc8181;">*</span>
                            </label>
                            <select class="form-control-3d-modal" name="grade" required>
                                <option value="Doctorant">📚 Doctorant</option>
                                <option value="Docteur">🎓 Docteur</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group-3d">
                            <label class="form-label">
                                <i class="fas fa-users"></i>Équipe
                            </label>
                            <select class="form-control-3d-modal" name="equipe_id">
                                <option value="">Aucune équipe</option>
                                @foreach(App\Models\Equipe::all() as $equipe)
                                    <option value="{{ $equipe->id }}">{{ $equipe->nom_equipe }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group-3d">
                        <label class="form-label">
                            <i class="fas fa-microscope"></i>Domaine de recherche
                        </label>
                        <input type="text" class="form-control-3d-modal" name="domaine" 
                               placeholder="Ex: Intelligence Artificielle, Mathématiques, Biologie...">
                    </div>
                    
                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" class="btn-3d-primary" style="border: none; width: 100%; justify-content: center;">
                            <i class="fas fa-save me-2"></i>Enregistrer le professeur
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
        // FILTRE PAR GRADE
        // ============================================
        const gradeFilter = document.getElementById('gradeFilter');
        const tableRows = document.querySelectorAll('#professorsTable tr');

        gradeFilter.addEventListener('change', function() {
            const value = this.value.toLowerCase();
            let visibleCount = 0;
            
            tableRows.forEach(row => {
                const grade = row.dataset.grade?.toLowerCase() || '';
                const isVisible = !value || grade === value;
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
        // RECHERCHE EN TEMPS RÉEL
        // ============================================
        const searchInput = document.getElementById('searchInput');
        
        searchInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            let visibleCount = 0;
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const isVisible = text.indexOf(value) > -1;
                row.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });
            
            const totalBadge = document.querySelector('.badge-count-3d');
            if (totalBadge) {
                totalBadge.textContent = visibleCount;
            }
        });

        // ============================================
        // EFFET 3D SUR LES LIGNES DU TABLEAU
        // ============================================
        const rows = document.querySelectorAll('#professorsTable tr');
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

        // ============================================
        // EFFET 3D SUR LES AVATARS
        // ============================================
        const avatars = document.querySelectorAll('.avatar-3d, .avatar-placeholder-3d');
        avatars.forEach(avatar => {
            avatar.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.15) translateZ(15px) rotate(5deg)';
                this.style.boxShadow = '0 8px 25px rgba(0, 168, 89, 0.25)';
            });
            
            avatar.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) translateZ(0) rotate(0deg)';
                this.style.boxShadow = 'none';
            });
        });

        // ============================================
        // AUTO-DISMISS DES MESSAGES D'ERREUR
        // ============================================
        setTimeout(() => {
            document.querySelectorAll('.invalid-feedback-3d').forEach(el => {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(() => el.style.display = 'none', 500);
            });
        }, 5000);
    });
</script>
@endpush