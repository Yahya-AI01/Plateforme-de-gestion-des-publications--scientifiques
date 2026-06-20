@extends('layouts.app')

@section('title', 'Modifier l\'Équipe - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE MODIFIER ÉQUIPE - STYLES 3D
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

    @keyframes iconPulse {
        0%, 100% { transform: scale(1) rotate(0deg); }
        25% { transform: scale(1.1) rotate(-3deg); }
        75% { transform: scale(0.95) rotate(3deg); }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-8px); }
        75% { transform: translateX(8px); }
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
        color: #ed8936;
        background: rgba(237, 137, 54, 0.08);
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 1.4rem;
        animation: iconPulse 2s ease-in-out infinite;
    }

    .header-actions-3d .subtitle-3d {
        color: #718096;
        font-size: 0.9rem;
        margin: 0;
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
    .form-card-3d {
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

    .form-card-3d::before {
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

    .form-card-3d:hover {
        transform: translateY(-5px) translateZ(20px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.08);
    }

    .form-card-3d .card-header-3d {
        padding: 18px 24px;
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        position: relative;
        z-index: 1;
        background: linear-gradient(135deg, rgba(237, 137, 54, 0.06), rgba(237, 137, 54, 0.02));
    }

    .form-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
    }

    .form-card-3d .card-header-3d h5 i {
        color: #ed8936;
    }

    .form-card-3d .card-body-3d {
        padding: 28px 24px;
        position: relative;
        z-index: 1;
    }

    /* ============================================
       CHAMPS DE FORMULAIRE 3D
       ============================================ */
    .form-group-3d {
        margin-bottom: 22px;
        position: relative;
    }

    .form-group-3d label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 6px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group-3d label i {
        color: #ed8936;
        font-size: 0.9rem;
    }

    .form-group-3d label .required-star {
        color: #fc8181;
        margin-left: 2px;
    }

    .form-group-3d .help-text {
        font-size: 0.75rem;
        color: #a0aec0;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-group-3d .help-text i {
        color: #ed8936;
        font-size: 0.7rem;
    }

    .form-control-3d {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 11px 16px;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        color: #2d3748;
        width: 100%;
    }

    .form-control-3d:focus {
        border-color: #ed8936;
        box-shadow: 0 0 0 4px rgba(237, 137, 54, 0.1);
        transform: translateY(-2px);
        outline: none;
    }

    .form-control-3d.is-invalid {
        border-color: #fc8181;
    }

    .form-control-3d.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(252, 129, 129, 0.1);
    }

    .form-control-3d::placeholder {
        color: #a0aec0;
    }

    textarea.form-control-3d {
        resize: vertical;
        min-height: 100px;
        font-family: 'Inter', sans-serif;
    }

    select.form-control-3d {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ed8936' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 12px;
        padding-right: 45px;
        cursor: pointer;
    }

    select.form-control-3d option {
        padding: 8px;
    }

    /* ============================================
       BOUTONS 3D
       ============================================ */
    .btn-3d {
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        overflow: hidden;
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-3d::before {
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

    .btn-3d:hover::before {
        transform: rotate(45deg) translateX(100%);
    }

    .btn-3d:hover {
        transform: translateY(-3px) translateZ(15px) scale(1.02);
    }

    .btn-3d:active {
        transform: translateY(0) scale(0.98);
    }

    .btn-3d-primary {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
        box-shadow: 0 4px 20px rgba(237, 137, 54, 0.25);
    }

    .btn-3d-primary:hover {
        box-shadow: 0 8px 35px rgba(237, 137, 54, 0.35);
        color: white;
    }

    .btn-3d-secondary {
        background: rgba(0, 168, 89, 0.06);
        color: #4a5568;
        border: 2px solid #e2e8f0;
    }

    .btn-3d-secondary:hover {
        background: rgba(0, 168, 89, 0.1);
        border-color: #00a859;
        color: #2d3748;
    }

    /* ============================================
       CARTE MEMBRES 3D
       ============================================ */
    .members-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        margin-top: 24px;
    }

    .members-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .members-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .members-card-3d .card-header-3d h6 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
    }

    .members-card-3d .card-header-3d h6 i {
        color: #00a859;
    }

    .members-card-3d .card-body-3d {
        padding: 16px 20px;
    }

    .member-item-3d {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
        transition: all 0.3s ease;
    }

    .member-item-3d:last-child {
        border-bottom: none;
    }

    .member-item-3d:hover {
        transform: translateX(5px);
    }

    .member-item-3d i {
        color: #00a859;
        font-size: 1.1rem;
    }

    .member-item-3d .member-name-3d {
        font-weight: 500;
        color: #2d3748;
        font-size: 0.9rem;
    }

    .member-item-3d .badge-3d-chef {
        font-size: 0.6rem;
        padding: 1px 12px;
        border-radius: 50px;
        background: rgba(72, 187, 120, 0.1);
        color: #276749;
        font-weight: 600;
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

        .form-card-3d .card-body-3d {
            padding: 22px 18px;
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

        .header-actions-3d .subtitle-3d {
            text-align: center;
        }

        .header-actions-3d .btn-back-3d {
            justify-content: center;
        }

        .form-card-3d .card-header-3d {
            padding: 14px 18px;
        }

        .form-card-3d .card-body-3d {
            padding: 18px 14px;
        }

        .form-control-3d {
            padding: 8px 14px;
            font-size: 0.9rem;
        }

        .btn-3d {
            padding: 10px 20px;
            font-size: 0.9rem;
            width: 100%;
        }

        .d-flex.justify-content-end {
            flex-direction: column;
            gap: 8px;
        }

        .members-card-3d .card-header-3d {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .members-card-3d .card-body-3d {
            padding: 12px 14px;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d h2 {
            font-size: 1rem;
        }

        .form-card-3d .card-body-3d {
            padding: 14px 10px;
        }

        .form-group-3d {
            margin-bottom: 16px;
        }

        .form-control-3d {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-3d {
            padding: 8px 16px;
            font-size: 0.85rem;
        }

        .member-item-3d .member-name-3d {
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
        background: #ed8936;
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
                <div>
                    <h2>
                        <i class="fas fa-edit"></i>
                        Modifier l'Équipe
                    </h2>
                    <p class="subtitle-3d">
                        Mettez à jour les informations de l'équipe <strong>"{{ $equipe->nom_equipe }}"</strong>
                    </p>
                </div>
                <a href="{{ route('admin.equipes.show', $equipe) }}" class="btn-back-3d">
                    <i class="fas fa-arrow-left"></i>
                    Retour aux détails
                </a>
            </div>

            <!-- Formulaire 3D -->
            <div class="form-card-3d fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-header-3d">
                    <h5>
                        <i class="fas fa-pen-fancy"></i>
                        Modifier les Informations
                    </h5>
                </div>
                <div class="card-body-3d">
                    <form action="{{ route('admin.equipes.update', $equipe) }}" method="POST" id="teamForm">
                        @csrf
                        @method('PUT')

                        <!-- Nom de l'équipe -->
                        <div class="form-group-3d">
                            <label for="nom_equipe">
                                <i class="fas fa-tag"></i>
                                Nom de l'Équipe
                                <span class="required-star">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control-3d @error('nom_equipe') is-invalid @enderror"
                                   id="nom_equipe" 
                                   name="nom_equipe"
                                   value="{{ old('nom_equipe', $equipe->nom_equipe) }}" 
                                   placeholder="Ex: Équipe de Recherche en IA"
                                   required>
                            @error('nom_equipe')
                                <div class="invalid-feedback-3d" style="color: #fc8181; font-size: 0.85rem; margin-top: 6px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group-3d">
                            <label for="description">
                                <i class="fas fa-align-left"></i>
                                Description
                            </label>
                            <textarea class="form-control-3d @error('description') is-invalid @enderror"
                                      id="description" 
                                      name="description" 
                                      rows="4"
                                      placeholder="Décrivez les objectifs et le domaine de recherche de l'équipe...">{{ old('description', $equipe->description) }}</textarea>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i>
                                Une description claire aide à définir l'identité de l'équipe
                            </div>
                            @error('description')
                                <div class="invalid-feedback-3d" style="color: #fc8181; font-size: 0.85rem; margin-top: 6px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Chef d'équipe -->
                        <div class="form-group-3d">
                            <label for="id_chef_equipe">
                                <i class="fas fa-user-tie"></i>
                                Chef d'Équipe
                            </label>
                            <select class="form-control-3d @error('id_chef_equipe') is-invalid @enderror"
                                    id="id_chef_equipe" 
                                    name="id_chef_equipe">
                                <option value="">Aucun chef d'équipe</option>
                                @foreach($professeurs as $professeur)
                                    <option value="{{ $professeur->id }}" 
                                        {{ old('id_chef_equipe', $equipe->id_chef_equipe) == $professeur->id ? 'selected' : '' }}>
                                        {{ $professeur->prenom }} {{ $professeur->nom }} - {{ $professeur->grade }}
                                        @if($professeur->equipe_id && $professeur->equipe_id != $equipe->id)
                                            (Déjà dans une autre équipe)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i>
                                Le chef d'équipe coordonne les activités et les projets de l'équipe
                            </div>
                            @error('id_chef_equipe')
                                <div class="invalid-feedback-3d" style="color: #fc8181; font-size: 0.85rem; margin-top: 6px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-end gap-2 mt-4" style="flex-wrap: wrap;">
                            <a href="{{ route('admin.equipes.show', $equipe) }}" class="btn-3d btn-3d-secondary">
                                <i class="fas fa-times"></i>
                                Annuler
                            </a>
                            <button type="submit" class="btn-3d btn-3d-primary" id="submitBtn">
                                <i class="fas fa-save"></i>
                                Mettre à Jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Membres actuels 3D -->
            @if($equipe->membres->count() > 0)
                <div class="members-card-3d fade-in-up" style="animation-delay: 0.15s;">
                    <div class="card-header-3d">
                        <h6>
                            <i class="fas fa-users"></i>
                            Membres Actuels
                            <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem; margin-left: 6px;">
                                ({{ $equipe->membres->count() }})
                            </span>
                        </h6>
                        <a href="{{ route('admin.equipes.show', $equipe) }}" class="btn btn-sm" style="
                            background: rgba(0, 168, 89, 0.06);
                            color: #00a859;
                            border: none;
                            border-radius: 8px;
                            padding: 4px 14px;
                            font-weight: 600;
                            font-size: 0.75rem;
                            transition: all 0.3s ease;
                            text-decoration: none;
                        "
                        onmouseover="this.style.background='rgba(0,168,89,0.12)'; this.style.transform='translateX(3px)'"
                        onmouseout="this.style.background='rgba(0,168,89,0.06)'; this.style.transform='translateX(0)'">
                            <i class="fas fa-cog me-1"></i>Gérer les membres
                        </a>
                    </div>
                    <div class="card-body-3d">
                        <div class="row">
                            @foreach($equipe->membres as $membre)
                                <div class="col-md-6 mb-2">
                                    <div class="member-item-3d">
                                        <i class="fas fa-user-circle"></i>
                                        <span class="member-name-3d">
                                            {{ $membre->prenom }} {{ $membre->nom }}
                                        </span>
                                        @if($equipe->chef && $equipe->chef->id == $membre->id)
                                            <span class="badge-3d-chef">
                                                <i class="fas fa-crown me-1" style="font-size: 0.5rem;"></i>Chef
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============================================
        // VALIDATION DU FORMULAIRE
        // ============================================
        const form = document.getElementById('teamForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function(e) {
            const nomEquipe = document.getElementById('nom_equipe');
            
            if (!nomEquipe.value.trim()) {
                e.preventDefault();
                nomEquipe.focus();
                nomEquipe.style.borderColor = '#fc8181';
                nomEquipe.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                alert('⚠️ Le nom de l\'équipe est obligatoire.');
                return;
            }
            
            // Animation de chargement
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mise à jour en cours...';
            submitBtn.style.opacity = '0.8';
        });

        // ============================================
        // RESET DES ERREURS SUR FOCUS
        // ============================================
        document.querySelectorAll('.form-control-3d').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.borderColor = '#ed8936';
                this.style.boxShadow = '0 0 0 4px rgba(237, 137, 54, 0.1)';
            });
            
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#fc8181';
                    this.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                } else {
                    this.style.borderColor = '#e2e8f0';
                    this.style.boxShadow = 'none';
                }
            });
        });

        // ============================================
        // EFFET 3D SUR LA CARTE
        // ============================================
        const card = document.querySelector('.form-card-3d');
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
        const memberCard = document.querySelector('.members-card-3d');
        if (memberCard) {
            memberCard.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 30;
                const rotateY = (centerX - x) / 30;
                
                this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px) translateZ(15px)`;
            });
            
            memberCard.addEventListener('mouseleave', function() {
                this.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) translateZ(0)';
            });
        }

        // ============================================
        // ANIMATION DES ÉLÉMENTS MEMBRES AU SURVOL
        // ============================================
        const memberItems = document.querySelectorAll('.member-item-3d');
        memberItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(0, 168, 89, 0.02)';
                this.style.borderRadius = '8px';
                this.style.padding = '6px 10px';
                this.style.margin = '0 -10px';
                this.style.transition = 'all 0.3s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.background = 'transparent';
                this.style.padding = '6px 0';
                this.style.margin = '0';
            });
        });

        // ============================================
        // AUTO-DISMISS DES ERREURS
        // ============================================
        setTimeout(() => {
            document.querySelectorAll('.invalid-feedback-3d').forEach(el => {
                if (el) {
                    el.style.transition = 'opacity 0.5s ease';
                    el.style.opacity = '0';
                    setTimeout(() => el.style.display = 'none', 500);
                }
            });
        }, 5000);
    });
</script>
@endpush