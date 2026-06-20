@extends('layouts.app')

@section('title', 'Détails de l\'Équipe')

@push('styles')
<style>
    /* ============================================
       PAGE DÉTAILS DE L'ÉQUIPE - STYLES 3D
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

    .header-actions-3d h3 {
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.6rem;
    }

    .header-actions-3d h3 i {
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
        padding: 20px 28px;
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        position: relative;
        z-index: 1;
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .detail-card-3d .card-header-3d h3 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.3rem;
    }

    .detail-card-3d .card-header-3d h3 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 6px 10px;
        border-radius: 10px;
        font-size: 1rem;
    }

    .detail-card-3d .card-header-3d .badge-3d-id {
        font-size: 0.7rem;
        font-weight: 600;
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 2px 14px;
        border-radius: 50px;
    }

    .detail-card-3d .card-body-3d {
        padding: 28px 28px;
        position: relative;
        z-index: 1;
    }

    /* ============================================
       SECTION INFORMATIONS 3D
       ============================================ */
    .info-section-3d h5 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        font-size: 1rem;
    }

    .info-section-3d h5 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.06);
        padding: 6px 10px;
        border-radius: 10px;
    }

    .info-grid-3d {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 24px;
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

    .info-grid-3d .info-item .info-value .chef-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
        padding: 2px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .info-grid-3d .info-item .info-value .chef-tag i {
        font-size: 0.5rem;
    }

    /* ============================================
       SECTION MEMBRES 3D
       ============================================ */
    .members-section-3d h5 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        font-size: 1rem;
    }

    .members-section-3d h5 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.06);
        padding: 6px 10px;
        border-radius: 10px;
    }

    .members-section-3d .member-count-badge {
        font-weight: 400;
        color: #a0aec0;
        font-size: 0.75rem;
        margin-left: 8px;
    }

    .member-card-3d {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        margin-bottom: 8px;
    }

    .member-card-3d:hover {
        transform: translateX(5px) translateZ(10px);
        border-color: rgba(0, 168, 89, 0.12);
        background: rgba(0, 168, 89, 0.02);
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.04);
    }

    .member-card-3d .member-avatar-3d {
        width: 44px;
        height: 44px;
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
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a859, #008542);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .member-card-3d .member-info-3d {
        flex: 1;
    }

    .member-card-3d .member-info-3d .member-name-3d {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.9rem;
        margin: 0;
    }

    .member-card-3d .member-info-3d .member-email-3d {
        color: #718096;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .member-card-3d .member-info-3d .member-email-3d i {
        font-size: 0.6rem;
        color: #00a859;
    }

    .member-card-3d .member-role-badge {
        font-size: 0.6rem;
        font-weight: 600;
        padding: 2px 12px;
        border-radius: 50px;
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
        flex-shrink: 0;
    }

    .member-card-3d .member-role-badge.chef {
        background: rgba(237, 137, 54, 0.1);
        color: #dd6b20;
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
       BOUTONS D'ACTION 3D
       ============================================ */
    .action-buttons-3d {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 8px;
    }

    .btn-action-3d {
        border: none;
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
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

    .btn-action-3d-warning {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
        box-shadow: 0 4px 15px rgba(237, 137, 54, 0.2);
    }

    .btn-action-3d-warning:hover {
        box-shadow: 0 8px 25px rgba(237, 137, 54, 0.3);
        color: white;
    }

    .btn-action-3d-danger {
        background: linear-gradient(135deg, #fc8181, #e53e3e);
        color: white;
        box-shadow: 0 4px 15px rgba(229, 62, 62, 0.2);
    }

    .btn-action-3d-danger:hover {
        box-shadow: 0 8px 25px rgba(229, 62, 62, 0.3);
        color: white;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .header-actions-3d h3 {
            font-size: 1.2rem;
        }

        .header-actions-3d h3 i {
            font-size: 1rem;
            padding: 8px 12px;
        }

        .info-grid-3d {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .header-actions-3d {
            padding: 16px 18px;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .header-actions-3d h3 {
            justify-content: center;
        }

        .header-actions-3d .btn-back-3d {
            justify-content: center;
        }

        .detail-card-3d .card-header-3d {
            padding: 16px 20px;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .detail-card-3d .card-header-3d h3 {
            justify-content: center;
            font-size: 1.1rem;
        }

        .detail-card-3d .card-header-3d .badge-3d-id {
            text-align: center;
        }

        .detail-card-3d .card-body-3d {
            padding: 20px 16px;
        }

        .member-card-3d {
            padding: 10px 14px;
            flex-wrap: wrap;
        }

        .member-card-3d .member-avatar-3d,
        .member-card-3d .member-avatar-placeholder-3d {
            width: 36px;
            height: 36px;
            font-size: 0.75rem;
        }

        .action-buttons-3d {
            flex-direction: column;
        }

        .action-buttons-3d .btn-action-3d {
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d h3 {
            font-size: 1rem;
        }

        .detail-card-3d .card-body-3d {
            padding: 16px 12px;
        }

        .info-grid-3d .info-item .info-value {
            font-size: 0.85rem;
        }

        .member-card-3d .member-info-3d .member-name-3d {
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
<div class="container-fluid" style="perspective: 1200px;">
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
                <h3>
                    <i class="fas fa-users"></i>
                    Détails de l'Équipe
                </h3>
                <a href="{{ route('admin.equipes.index') }}" class="btn-back-3d">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
            </div>

            <!-- Carte principale 3D -->
            <div class="detail-card-3d fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-header-3d">
                    <h3>
                        <i class="fas fa-users-cog"></i>
                        {{ $equipe->nom }}
                        <span class="badge-3d-id">
                            <i class="fas fa-hashtag"></i> ID: {{ $equipe->id }}
                        </span>
                    </h3>
                    <span style="
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                        padding: 4px 16px;
                        border-radius: 50px;
                        font-size: 0.7rem;
                        font-weight: 600;
                        background: rgba(72, 187, 120, 0.1);
                        color: #276749;
                    ">
                        <i class="fas fa-circle" style="font-size: 0.4rem; color: #48bb78;"></i>
                        Active
                    </span>
                </div>
                <div class="card-body-3d">
                    <div class="row">
                        <!-- Colonne gauche - Informations -->
                        <div class="col-lg-6">
                            <div class="info-section-3d">
                                <h5>
                                    <i class="fas fa-info-circle"></i>
                                    Informations générales
                                </h5>
                                <div class="info-grid-3d">
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-hashtag"></i> ID
                                        </span>
                                        <span class="info-value">#{{ $equipe->id }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-tag"></i> Nom
                                        </span>
                                        <span class="info-value">{{ $equipe->nom }}</span>
                                    </div>
                                    <div class="info-item" style="grid-column: 1 / -1;">
                                        <span class="info-label">
                                            <i class="fas fa-align-left"></i> Description
                                        </span>
                                        <span class="info-value" style="font-weight: 400; line-height: 1.6; color: #4a5568;">
                                            {{ $equipe->description ?: 'Aucune description fournie' }}
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-user-tie"></i> Chef d'équipe
                                        </span>
                                        <span class="info-value">
                                            @if($equipe->chefEquipe)
                                                <span class="chef-tag">
                                                    <i class="fas fa-crown"></i>
                                                    {{ $equipe->chefEquipe->full_name }}
                                                </span>
                                            @else
                                                <span style="color: #a0aec0; font-weight: 400;">Non assigné</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-calendar-alt"></i> Créée le
                                        </span>
                                        <span class="info-value">{{ $equipe->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Colonne droite - Membres -->
                        <div class="col-lg-6">
                            <div class="members-section-3d">
                                <h5>
                                    <i class="fas fa-users"></i>
                                    Membres de l'équipe
                                    <span class="member-count-badge">
                                        ({{ $equipe->membres->count() }})
                                    </span>
                                </h5>
                                @if($equipe->membres->count() > 0)
                                    <div style="max-height: 320px; overflow-y: auto; padding-right: 4px;">
                                        @foreach($equipe->membres as $membre)
                                            <div class="member-card-3d">
                                                @if($membre->photo)
                                                    <img src="{{ asset('storage/' . $membre->photo) }}" 
                                                         class="member-avatar-3d" 
                                                         alt="{{ $membre->prenom }}">
                                                @else
                                                    <div class="member-avatar-placeholder-3d">
                                                        {{ strtoupper(substr($membre->prenom, 0, 1)) }}{{ strtoupper(substr($membre->nom, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div class="member-info-3d">
                                                    <p class="member-name-3d">{{ $membre->full_name }}</p>
                                                    <p class="member-email-3d">
                                                        <i class="fas fa-envelope"></i>
                                                        {{ $membre->email }}
                                                    </p>
                                                </div>
                                                @if($equipe->chefEquipe && $equipe->chefEquipe->id == $membre->id)
                                                    <span class="member-role-badge chef">
                                                        <i class="fas fa-crown"></i> Chef
                                                    </span>
                                                @else
                                                    <span class="member-role-badge">Membre</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="empty-state-3d">
                                        <i class="fas fa-user-plus empty-icon"></i>
                                        <p>Aucun membre dans cette équipe</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4" style="padding-top: 20px; border-top: 1px solid rgba(0, 168, 89, 0.06);">
                        <div class="action-buttons-3d">
                            <a href="{{ route('admin.equipes.edit', $equipe) }}" class="btn-action-3d btn-action-3d-warning">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <form action="{{ route('admin.equipes.destroy', $equipe) }}" method="POST" style="display: inline; margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-3d btn-action-3d-danger" 
                                        onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette équipe ?\nCette action est irréversible.')">
                                    <i class="fas fa-trash-alt"></i> Supprimer
                                </button>
                            </form>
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
        // EFFET 3D SUR LA CARTE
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
        // EFFET 3D SUR LES CARTES MEMBRES
        // ============================================
        const memberCards = document.querySelectorAll('.member-card-3d');
        memberCards.forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 20;
                const rotateY = (centerX - x) / 20;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateX(5px) translateZ(10px)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateX(0) translateZ(0)';
            });
        });

        // ============================================
        // ANIMATION DES AVATARS AU SURVOL
        // ============================================
        const avatars = document.querySelectorAll('.member-avatar-3d, .member-avatar-placeholder-3d');
        avatars.forEach(avatar => {
            avatar.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.15) translateZ(10px) rotate(5deg)';
                this.style.boxShadow = '0 8px 20px rgba(0, 168, 89, 0.2)';
            });
            
            avatar.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) translateZ(0) rotate(0deg)';
                this.style.boxShadow = 'none';
            });
        });

        // ============================================
        // ANIMATION DES BADGES AU SURVOL
        // ============================================
        const badges = document.querySelectorAll('.badge-3d-id, .member-role-badge, .chef-tag');
        badges.forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) translateZ(5px) scale(1.05)';
                this.style.transition = 'all 0.3s ease';
            });
            
            badge.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) translateZ(0) scale(1)';
            });
        });
    });
</script>
@endpush