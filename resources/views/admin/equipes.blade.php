@extends('layouts.app')

@section('title', 'Gestion des Équipes - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE GESTION DES ÉQUIPES - STYLES 3D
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

    @keyframes floatIcon {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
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
       ALERTE 3D
       ============================================ */
    .alert-3d-success {
        background: linear-gradient(135deg, #f0fff4, #c6f6d5);
        border: none;
        border-left: 4px solid #48bb78;
        border-radius: 14px;
        padding: 14px 20px;
        color: #276749;
        box-shadow: 0 4px 20px rgba(72, 187, 120, 0.1);
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        margin-bottom: 24px;
    }

    .alert-3d-success i {
        font-size: 1.2rem;
    }

    @keyframes slideDown {
        0% { transform: translateY(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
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

    /* ============================================
       AVATAR 3D
       ============================================ */
    .avatar-3d {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(0, 168, 89, 0.15);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
    }

    .avatar-3d:hover {
        transform: scale(1.15) translateZ(10px) rotate(5deg);
        border-color: #00a859;
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
    }

    .avatar-placeholder-3d {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a859, #008542);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.7rem;
        transition: all 0.3s ease;
    }

    .avatar-placeholder-3d:hover {
        transform: scale(1.15) translateZ(10px);
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.2);
    }

    /* ============================================
       BADGES 3D
       ============================================ */
    .badge-3d {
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

    .badge-3d:hover {
        transform: translateY(-2px) translateZ(5px) scale(1.05);
    }

    .badge-3d-members {
        background: rgba(66, 153, 225, 0.1);
        color: #3182ce;
        border: 1px solid rgba(66, 153, 225, 0.1);
    }

    .badge-3d-members i {
        font-size: 0.6rem;
    }

    .badge-3d-team {
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
        border: 1px solid rgba(0, 168, 89, 0.08);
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
       ÉTAT VIDE 3D
       ============================================ */
    .empty-state-3d {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state-3d .empty-icon {
        font-size: 4.5rem;
        color: #e2e8f0;
        margin-bottom: 16px;
        display: block;
        animation: floatEmpty 3s ease-in-out infinite;
    }

    @keyframes floatEmpty {
        0%, 100% { transform: translateY(0) translateZ(0); }
        50% { transform: translateY(-10px) translateZ(10px); }
    }

    .empty-state-3d h5 {
        color: #4a5568;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .empty-state-3d p {
        color: #a0aec0;
        margin-bottom: 20px;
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

        .table-card-3d .card-header-3d {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .table-3d {
            font-size: 0.8rem;
        }

        .table-3d thead th,
        .table-3d tbody td {
            padding: 10px 12px;
        }

        .avatar-3d,
        .avatar-placeholder-3d {
            width: 28px;
            height: 28px;
            font-size: 0.6rem;
        }

        .badge-3d {
            font-size: 0.6rem;
            padding: 2px 10px;
        }

        .btn-action-3d {
            padding: 4px 10px;
            font-size: 0.7rem;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d h2 {
            font-size: 1rem;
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
            font-size: 0.65rem;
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
                    <i class="fas fa-users-cog"></i>
                    Gestion des Équipes
                </h2>
                <a href="{{ route('admin.equipes.create') }}" class="btn-3d-primary">
                    <i class="fas fa-plus-circle"></i>
                    Nouvelle Équipe
                </a>
            </div>

            <!-- Messages flash 3D -->
            @if(session('success'))
                <div class="alert-3d-success fade-in-up" style="animation-delay: 0.08s;">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="position: relative; z-index: 1;"></button>
                </div>
            @endif

            <!-- Tableau des équipes 3D -->
            <div class="table-card-3d fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-header-3d">
                    <h5>
                        <i class="fas fa-list"></i>
                        Liste des Équipes
                        <span class="badge-count-3d">{{ $equipes->count() }}</span>
                    </h5>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 0.75rem; color: #718096;">
                            <i class="fas fa-users me-1"></i>
                            {{ $equipes->sum(fn($e) => $e->membres->count()) }} membres au total
                        </span>
                    </div>
                </div>
                <div class="card-body-3d">
                    @if($equipes->isEmpty())
                        <div class="empty-state-3d">
                            <i class="fas fa-users-slash empty-icon"></i>
                            <h5>Aucune équipe créée</h5>
                            <p>Commencez par créer votre première équipe de recherche.</p>
                            <a href="{{ route('admin.equipes.create') }}" class="btn-3d-primary" style="border: none; display: inline-flex;">
                                <i class="fas fa-plus me-2"></i>Créer la première équipe
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-3d">
                                <thead>
                                    <tr>
                                        <th style="min-width: 160px;">
                                            <i class="fas fa-users"></i>Nom de l'Équipe
                                        </th>
                                        <th style="min-width: 160px;">
                                            <i class="fas fa-user-tie"></i>Chef d'Équipe
                                        </th>
                                        <th style="text-align: center;">
                                            <i class="fas fa-user-friends"></i>Membres
                                        </th>
                                        <th>
                                            <i class="fas fa-align-left"></i>Description
                                        </th>
                                        <th style="text-align: center; min-width: 120px;">
                                            <i class="fas fa-cog"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($equipes as $equipe)
                                    <tr>
                                        <td>
                                            <strong style="color: #1a202c;">{{ $equipe->nom_equipe }}</strong>
                                        </td>
                                        <td>
                                            @if($equipe->chef)
                                                <div class="d-flex align-items-center" style="gap: 8px;">
                                                    @if($equipe->chef->photo)
                                                        <img src="{{ asset('storage/' . $equipe->chef->photo) }}"
                                                             class="avatar-3d" 
                                                             alt="{{ $equipe->chef->prenom }}">
                                                    @else
                                                        <div class="avatar-placeholder-3d">
                                                            {{ strtoupper(substr($equipe->chef->prenom, 0, 1)) }}{{ strtoupper(substr($equipe->chef->nom, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                    <span style="font-weight: 500; color: #2d3748; font-size: 0.9rem;">
                                                        {{ $equipe->chef->prenom }} {{ $equipe->chef->nom }}
                                                    </span>
                                                </div>
                                            @else
                                                <span style="color: #a0aec0; font-size: 0.85rem;">
                                                    <i class="fas fa-minus"></i> Non assigné
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge-3d badge-3d-members">
                                                <i class="fas fa-user"></i>
                                                {{ $equipe->membres->count() }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($equipe->description)
                                                <span style="color: #4a5568; font-size: 0.85rem;" title="{{ $equipe->description }}">
                                                    {{ Str::limit($equipe->description, 45) }}
                                                </span>
                                            @else
                                                <span style="color: #a0aec0; font-size: 0.85rem;">
                                                    <i class="fas fa-minus"></i> Aucune description
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            <div style="display: flex; justify-content: center; gap: 4px; flex-wrap: wrap;">
                                                <a href="{{ route('admin.equipes.show', $equipe) }}" 
                                                   class="btn-action-3d btn-action-3d-view" 
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.equipes.edit', $equipe) }}" 
                                                   class="btn-action-3d btn-action-3d-edit" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.equipes.destroy', $equipe) }}" 
                                                      method="POST" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn-action-3d btn-action-3d-delete" 
                                                            onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette équipe ?\nCette action est irréversible.')" 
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
                    @endif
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
        // EFFET 3D SUR LES LIGNES DU TABLEAU
        // ============================================
        const rows = document.querySelectorAll('.table-3d tbody tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 4px 15px rgba(0, 168, 89, 0.04)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        });

        // ============================================
        // EFFET 3D SUR LA CARTE
        // ============================================
        const card = document.querySelector('.table-card-3d');
        if (card) {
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
        }

        // ============================================
        // ANIMATION DES AVATARS AU SURVOL
        // ============================================
        const avatars = document.querySelectorAll('.avatar-3d, .avatar-placeholder-3d');
        avatars.forEach(avatar => {
            avatar.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.2) translateZ(15px) rotate(5deg)';
                this.style.boxShadow = '0 8px 25px rgba(0, 168, 89, 0.25)';
            });
            
            avatar.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) translateZ(0) rotate(0deg)';
                this.style.boxShadow = 'none';
            });
        });

        // ============================================
        // ANIMATION DES BADGES AU SURVOL
        // ============================================
        const badges = document.querySelectorAll('.badge-3d');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) translateZ(8px) scale(1.08)';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) translateZ(0) scale(1)';
            });
        });

        // ============================================
        // AUTO-DISMISS DE L'ALERTE
        // ============================================
        const alert = document.querySelector('.alert-3d-success');
        if (alert) {
            setTimeout(() => {
                alert.style.transition = 'all 0.5s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px) translateZ(-10px)';
                setTimeout(() => alert.style.display = 'none', 500);
            }, 5000);
        }
    });
</script>
@endpush