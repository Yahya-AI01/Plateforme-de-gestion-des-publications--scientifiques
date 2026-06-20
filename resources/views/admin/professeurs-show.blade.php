@extends('layouts.app')

@section('title', 'Détails Professeur - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE DÉTAILS PROFESSEUR - STYLES 3D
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

    @keyframes floatAvatar {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-8px) rotate(3deg); }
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
       CARTE DE PROFIL 3D
       ============================================ */
    .profile-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        position: relative;
        text-align: center;
        padding: 28px 20px 24px;
    }

    .profile-card-3d::before {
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

    .profile-card-3d:hover {
        transform: translateY(-5px) translateZ(20px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.08);
    }

    .profile-card-3d .avatar-wrapper-3d {
        position: relative;
        display: inline-block;
        perspective: 800px;
        margin-bottom: 16px;
    }

    .profile-card-3d .avatar-wrapper-3d .avatar-3d {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(0, 168, 89, 0.15);
        box-shadow: 0 8px 30px rgba(0, 168, 89, 0.12);
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: rotateY(0deg) translateZ(0);
        animation: floatAvatar 4s ease-in-out infinite;
    }

    .profile-card-3d .avatar-wrapper-3d:hover .avatar-3d {
        transform: rotateY(10deg) translateZ(20px) scale(1.05);
        border-color: #00a859;
        box-shadow: 0 12px 40px rgba(0, 168, 89, 0.25);
    }

    .profile-card-3d .avatar-wrapper-3d .online-badge {
        position: absolute;
        bottom: 12px;
        right: 12px;
        width: 18px;
        height: 18px;
        background: #48bb78;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 10px rgba(72, 187, 120, 0.3);
        animation: pulseDot 2s ease-in-out infinite;
        z-index: 2;
    }

    @keyframes pulseDot {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.3); opacity: 0.7; }
    }

    .profile-card-3d .professor-name {
        font-weight: 800;
        color: #1a202c;
        font-size: 1.4rem;
        margin: 0;
    }

    .profile-card-3d .professor-grade {
        color: #718096;
        font-size: 0.95rem;
        margin: 4px 0 12px;
    }

    .profile-card-3d .badges-container {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .badge-3d-detail {
        padding: 4px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        transform: translateZ(0);
    }

    .badge-3d-detail:hover {
        transform: translateY(-2px) translateZ(8px) scale(1.05);
    }

    .badge-3d-detail.domain {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
        box-shadow: 0 2px 12px rgba(66, 153, 225, 0.25);
    }

    .badge-3d-detail.team {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        box-shadow: 0 2px 12px rgba(0, 168, 89, 0.25);
    }

    .profile-card-3d .btn-email-3d {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #4a5568;
        background: white;
        width: 100%;
    }

    .profile-card-3d .btn-email-3d:hover {
        background: rgba(0, 168, 89, 0.06);
        border-color: #00a859;
        transform: translateY(-2px) translateZ(10px);
        color: #2d3748;
    }

    /* ============================================
       CARTE STATISTIQUES 3D
       ============================================ */
    .stats-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .stats-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .stats-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 12px 20px;
    }

    .stats-card-3d .card-header-3d h6 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
    }

    .stats-card-3d .card-header-3d h6 i {
        color: #00a859;
    }

    .stats-card-3d .card-body-3d {
        padding: 16px 20px;
    }

    .stats-number-3d {
        font-size: 2rem;
        font-weight: 800;
        color: #1a202c;
        line-height: 1.2;
        margin: 0;
    }

    .stats-number-3d.primary {
        color: #00a859;
    }

    .stats-number-3d.success {
        color: #48bb78;
    }

    .stats-number-3d.info {
        color: #4299e1;
    }

    .stats-label-3d {
        color: #718096;
        font-size: 0.8rem;
        font-weight: 500;
        margin: 0;
    }

    .stats-divider {
        border: none;
        border-top: 2px solid rgba(0, 168, 89, 0.06);
        margin: 12px 0;
    }

    .stats-total-3d {
        text-align: center;
    }

    .stats-total-3d .stats-number-3d {
        font-size: 2.4rem;
    }

    /* ============================================
       CARTES D'INFORMATIONS 3D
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
        margin-bottom: 24px;
    }

    .info-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .info-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 12px 20px;
    }

    .info-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
    }

    .info-card-3d .card-header-3d h5 i {
        color: #00a859;
    }

    .info-card-3d .card-body-3d {
        padding: 18px 20px;
    }

    .info-grid-3d {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 20px;
    }

    .info-grid-3d .info-item {
        display: flex;
        flex-direction: column;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
    }

    .info-grid-3d .info-item:last-child {
        border-bottom: none;
    }

    .info-grid-3d .info-item .info-label {
        color: #718096;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .info-grid-3d .info-item .info-label i {
        color: #00a859;
        font-size: 0.7rem;
    }

    .info-grid-3d .info-item .info-value {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.95rem;
        margin-top: 2px;
    }

    .info-grid-3d .info-item .info-value .badge-3d-grade {
        padding: 2px 14px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-block;
    }

    .badge-3d-grade.docteur {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .badge-3d-grade.doctorant {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
    }

    /* ============================================
       TABLEAU PUBLICATIONS 3D
       ============================================ */
    .publications-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .publications-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .publications-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .publications-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
    }

    .publications-card-3d .card-header-3d h5 i {
        color: #00a859;
    }

    .publications-card-3d .card-body-3d {
        padding: 0;
    }

    .table-3d-detail {
        margin: 0;
    }

    .table-3d-detail thead {
        background: rgba(0, 168, 89, 0.02);
    }

    .table-3d-detail thead th {
        padding: 12px 18px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: #4a5568;
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
    }

    .table-3d-detail tbody td {
        padding: 10px 18px;
        vertical-align: middle;
        border-color: rgba(0, 168, 89, 0.04);
        font-size: 0.9rem;
    }

    .table-3d-detail tbody tr {
        transition: all 0.3s ease;
    }

    .table-3d-detail tbody tr:hover {
        background: rgba(0, 168, 89, 0.02);
    }

    .badge-role-3d {
        padding: 3px 14px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.7rem;
        display: inline-block;
    }

    .badge-role-3d.primary {
        background: rgba(0, 168, 89, 0.1);
        color: #00a859;
    }

    .badge-role-3d.co {
        background: rgba(66, 153, 225, 0.1);
        color: #3182ce;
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
        margin-bottom: 12px;
        display: block;
        animation: floatEmpty 3s ease-in-out infinite;
    }

    @keyframes floatEmpty {
        0%, 100% { transform: translateY(0) translateZ(0); }
        50% { transform: translateY(-10px) translateZ(10px); }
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

        .profile-card-3d .avatar-3d {
            width: 120px;
            height: 120px;
        }

        .stats-number-3d {
            font-size: 1.6rem;
        }

        .info-grid-3d {
            grid-template-columns: 1fr;
            gap: 8px;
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

        .profile-card-3d .avatar-3d {
            width: 100px;
            height: 100px;
        }

        .profile-card-3d .professor-name {
            font-size: 1.2rem;
        }

        .stats-number-3d {
            font-size: 1.4rem;
        }

        .table-3d-detail {
            font-size: 0.8rem;
        }

        .table-3d-detail thead th,
        .table-3d-detail tbody td {
            padding: 8px 12px;
        }

        .badge-role-3d {
            font-size: 0.6rem;
            padding: 2px 10px;
        }

        .info-grid-3d .info-item .info-value {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d h2 {
            font-size: 1rem;
        }

        .profile-card-3d .avatar-3d {
            width: 80px;
            height: 80px;
        }

        .profile-card-3d .professor-name {
            font-size: 1rem;
        }

        .stats-number-3d {
            font-size: 1.2rem;
        }

        .table-3d-detail {
            font-size: 0.7rem;
        }

        .table-3d-detail thead th,
        .table-3d-detail tbody td {
            padding: 6px 8px;
        }

        .badge-3d-detail {
            font-size: 0.65rem;
            padding: 3px 12px;
        }

        .badge-role-3d {
            font-size: 0.55rem;
            padding: 2px 8px;
        }
    }

    /* Scrollbar personnalisée */
    .table-responsive::-webkit-scrollbar {
        height: 4px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f7fafc;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #00a859;
        border-radius: 4px;
    }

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
                    <i class="fas fa-user-graduate"></i>
                    Détails du Professeur
                </h2>
                <a href="{{ route('admin.professeurs.index') }}" class="btn-back-3d">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
            </div>

            <div class="row">
                <!-- Colonne gauche - Profil -->
                <div class="col-lg-4 mb-4">
                    <!-- Carte Profil 3D -->
                    <div class="profile-card-3d fade-in-up" style="animation-delay: 0.1s;">
                        <div class="avatar-wrapper-3d">
                            <img src="{{ $professeur->photo ? asset('storage/' . $professeur->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($professeur->prenom . '+' . $professeur->nom) . '&size=150&background=00a859&color=fff&font-size=0.5' }}" 
                                 alt="Photo de profil" 
                                 class="avatar-3d">
                            <span class="online-badge"></span>
                        </div>

                        <h4 class="professor-name">{{ $professeur->prenom }} {{ $professeur->nom }}</h4>
                        <p class="professor-grade">
                            @if($professeur->grade == 'Docteur') 🎓
                            @else 📚
                            @endif
                            {{ $professeur->grade }}
                        </p>

                        <div class="badges-container">
                            <span class="badge-3d-detail domain">
                                <i class="fas fa-microscope"></i>
                                {{ $professeur->domaine }}
                            </span>
                            @if($professeur->equipe)
                                <span class="badge-3d-detail team">
                                    <i class="fas fa-users"></i>
                                    {{ $professeur->equipe->nom_equipe }}
                                </span>
                            @endif
                        </div>

                        <a href="mailto:{{ $professeur->email }}" class="btn-email-3d">
                            <i class="fas fa-envelope"></i>
                            {{ $professeur->email }}
                        </a>
                    </div>

                    <!-- Statistiques 3D -->
                    <div class="stats-card-3d mt-4 fade-in-up" style="animation-delay: 0.15s;">
                        <div class="card-header-3d">
                            <h6>
                                <i class="fas fa-chart-bar"></i>
                                Statistiques
                            </h6>
                        </div>
                        <div class="card-body-3d">
                            <div class="row text-center">
                                <div class="col-6">
                                    <p class="stats-number-3d primary">{{ $stats['publications'] }}</p>
                                    <p class="stats-label-3d">Publications</p>
                                </div>
                                <div class="col-6">
                                    <p class="stats-number-3d success">{{ $stats['coPublications'] }}</p>
                                    <p class="stats-label-3d">Co-publications</p>
                                </div>
                            </div>
                            <hr class="stats-divider">
                            <div class="stats-total-3d">
                                <p class="stats-number-3d info">{{ $stats['totalPublications'] }}</p>
                                <p class="stats-label-3d">Publications totales</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite - Informations et Publications -->
                <div class="col-lg-8">
                    
                    <!-- Informations 3D -->
                    <div class="info-card-3d fade-in-up" style="animation-delay: 0.2s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Informations
                            </h5>
                        </div>
                        <div class="card-body-3d">
                            <div class="info-grid-3d">
                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-user"></i>Nom complet
                                    </span>
                                    <span class="info-value">{{ $professeur->prenom }} {{ $professeur->nom }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-envelope"></i>Email
                                    </span>
                                    <span class="info-value">{{ $professeur->email }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-graduation-cap"></i>Grade
                                    </span>
                                    <span class="info-value">
                                        <span class="badge-3d-grade {{ $professeur->grade == 'Docteur' ? 'docteur' : 'doctorant' }}">
                                            {{ $professeur->grade }}
                                        </span>
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-microscope"></i>Domaine
                                    </span>
                                    <span class="info-value">{{ $professeur->domaine }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-users"></i>Équipe
                                    </span>
                                    <span class="info-value">
                                        @if($professeur->equipe)
                                            {{ $professeur->equipe->nom_equipe }}
                                        @else
                                            <span style="color: #a0aec0; font-weight: 400;">Aucune équipe</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">
                                        <i class="fas fa-calendar-alt"></i>Date d'inscription
                                    </span>
                                    <span class="info-value">{{ $professeur->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Publications 3D -->
                    <div class="publications-card-3d fade-in-up" style="animation-delay: 0.25s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-book"></i>
                                Publications
                                <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem; margin-left: 8px;">
                                    ({{ $stats['totalPublications'] }})
                                </span>
                            </h5>
                            <span class="badge-3d-detail domain" style="font-size: 0.65rem; padding: 2px 12px;">
                                <i class="fas fa-list"></i> Total
                            </span>
                        </div>
                        <div class="card-body-3d">
                            @if($professeur->publications->isEmpty() && $professeur->coPublications->isEmpty())
                                <div class="empty-state-3d">
                                    <i class="fas fa-book-open empty-icon"></i>
                                    <p>Aucune publication pour le moment</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-3d-detail">
                                        <thead>
                                            <tr>
                                                <th>Titre</th>
                                                <th>Type</th>
                                                <th>Année</th>
                                                <th style="text-align: center;">Rôle</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($professeur->publications as $publication)
                                                <tr>
                                                    <td>
                                                        <strong>{{ Str::limit($publication->titre, 45) }}</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge-3d-detail" style="
                                                            background: linear-gradient(135deg, #48bb78, #38a169);
                                                            color: white;
                                                            font-size: 0.65rem;
                                                            padding: 2px 12px;
                                                            border-radius: 50px;
                                                        ">
                                                            {{ $publication->type }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $publication->annee }}</td>
                                                    <td style="text-align: center;">
                                                        <span class="badge-role-3d primary">
                                                            <i class="fas fa-crown me-1"></i>Principal
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            
                                            @foreach($professeur->coPublications as $publication)
                                                <tr>
                                                    <td>
                                                        <strong>{{ Str::limit($publication->titre, 45) }}</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge-3d-detail" style="
                                                            background: linear-gradient(135deg, #4299e1, #3182ce);
                                                            color: white;
                                                            font-size: 0.65rem;
                                                            padding: 2px 12px;
                                                            border-radius: 50px;
                                                        ">
                                                            {{ $publication->type }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $publication->annee }}</td>
                                                    <td style="text-align: center;">
                                                        <span class="badge-role-3d co">
                                                            <i class="fas fa-user me-1"></i>Co-auteur
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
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
        // EFFET 3D SUR LA CARTE PROFIL
        // ============================================
        const profileCard = document.querySelector('.profile-card-3d');
        if (profileCard) {
            profileCard.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 30;
                const rotateY = (centerX - x) / 30;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px) translateZ(20px)`;
            });
            
            profileCard.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0)';
            });
        }

        // ============================================
        // EFFET 3D SUR LES CARTES
        // ============================================
        const cards = document.querySelectorAll('.stats-card-3d, .info-card-3d, .publications-card-3d');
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
        // ANIMATION DES BADGES AU SURVOL
        // ============================================
        const badges = document.querySelectorAll('.badge-3d-detail, .badge-3d-grade, .badge-role-3d');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) translateZ(8px) scale(1.05)';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) translateZ(0) scale(1)';
            });
        });

        // ============================================
        // ANIMATION DES STATISTIQUES
        // ============================================
        function animateNumber(element, target, duration = 1000) {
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

        const statNumbers = document.querySelectorAll('.stats-number-3d');
        statNumbers.forEach(stat => {
            const target = parseInt(stat.textContent) || 0;
            if (target > 0) {
                animateNumber(stat, target, 800);
            }
        });

        // ============================================
        // EFFET DE SURVOL SUR LES LIGNES DE TABLEAU
        // ============================================
        const tableRows = document.querySelectorAll('.table-3d-detail tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(3px)';
                this.style.transition = 'all 0.3s ease';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
    });
</script>
@endpush