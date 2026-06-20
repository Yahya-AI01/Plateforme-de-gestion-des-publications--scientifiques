@extends('layouts.app')

@section('title', 'Modifier une Équipe')

@push('styles')
<style>
    /* ============================================
       PAGE MODIFIER UNE ÉQUIPE - STYLES 3D
       ============================================ */
    
    /* Style global avec effet 3D et dégradé */
    .container-fluid {
        background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
        min-height: 100vh;
        padding: 40px 20px;
        perspective: 1200px;
    }

    /* Particules d'arrière-plan */
    .bg-particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .bg-particle {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.04), transparent);
        animation: particleFloat 25s ease-in-out infinite;
    }

    .bg-particle:nth-child(1) {
        width: 400px;
        height: 400px;
        top: -100px;
        right: -100px;
        animation-delay: 0s;
    }

    .bg-particle:nth-child(2) {
        width: 300px;
        height: 300px;
        bottom: -50px;
        left: -80px;
        animation-delay: -8s;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.03), transparent);
    }

    .bg-particle:nth-child(3) {
        width: 200px;
        height: 200px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: -15s;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.02), transparent);
    }

    @keyframes particleFloat {
        0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        25% { transform: translate(40px, -30px) rotate(90deg) scale(1.1); }
        50% { transform: translate(-30px, 40px) rotate(180deg) scale(0.9); }
        75% { transform: translate(30px, -40px) rotate(270deg) scale(1.05); }
    }

    /* Animations d'entrée */
    @keyframes fadeInUp {
        0% { transform: translateY(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    @keyframes slideInLeft {
        0% { transform: translateX(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    .fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        opacity: 0;
    }

    .slide-in-left {
        animation: slideInLeft 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        opacity: 0;
    }

    /* ============================================
       CARTE 3D PRINCIPALE
       ============================================ */
    .card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 
            0 15px 35px rgba(0,0,0,0.08),
            0 5px 15px rgba(0,0,0,0.04),
            inset 0 1px 0 rgba(255,255,255,0.3);
        transform: rotateX(2deg) rotateY(-2deg) translateZ(20px);
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(0, 168, 89, 0.08);
        position: relative;
        overflow: hidden;
    }

    .card-3d:hover {
        transform: rotateX(0deg) rotateY(0deg) translateZ(30px);
        box-shadow: 
            0 30px 60px rgba(0,0,0,0.12),
            0 10px 20px rgba(0,0,0,0.08),
            inset 0 1px 0 rgba(255,255,255,0.4);
    }

    /* Effet de lumière 3D sur la carte */
    .card-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.04) 0%, transparent 70%);
        pointer-events: none;
        transform: rotate(15deg);
        transition: all 0.5s ease;
    }

    .card-3d:hover::before {
        transform: rotate(0deg) scale(1.1);
    }

    /* Formes flottantes 3D */
    .floating-shapes {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        overflow: hidden;
        border-radius: 20px;
        z-index: 0;
    }

    .shape {
        position: absolute;
        background: rgba(0, 168, 89, 0.04);
        border-radius: 50%;
        animation: floatShape 15s ease-in-out infinite;
    }

    .shape:nth-child(1) {
        width: 250px;
        height: 250px;
        top: -80px;
        right: -80px;
        animation-delay: 0s;
    }

    .shape:nth-child(2) {
        width: 180px;
        height: 180px;
        bottom: -50px;
        left: -50px;
        animation-delay: -5s;
        background: rgba(0, 168, 89, 0.03);
    }

    .shape:nth-child(3) {
        width: 120px;
        height: 120px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: -10s;
        background: rgba(0, 168, 89, 0.02);
    }

    @keyframes floatShape {
        0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        25% { transform: translate(30px, -20px) rotate(90deg) scale(1.1); }
        50% { transform: translate(-20px, 30px) rotate(180deg) scale(0.9); }
        75% { transform: translate(20px, -30px) rotate(270deg) scale(1.05); }
    }

    /* ============================================
       EN-TÊTE 3D
       ============================================ */
    .card-header-3d {
        background: linear-gradient(135deg, #00a859 0%, #008542 100%);
        border-radius: 20px 20px 0 0 !important;
        padding: 25px 30px;
        border-bottom: none;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .card-header-3d::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulseGlow 3s ease-in-out infinite;
    }

    @keyframes pulseGlow {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.5); opacity: 0.8; }
    }

    .card-title-3d {
        color: white;
        font-weight: 700;
        font-size: 1.8rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        letter-spacing: 1px;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .btn-3d-secondary {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.2);
        color: white !important;
        padding: 10px 25px;
        border-radius: 50px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        backdrop-filter: blur(5px);
        text-shadow: 0 1px 5px rgba(0,0,0,0.15);
        font-weight: 500;
        letter-spacing: 0.5px;
        position: relative;
        z-index: 1;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-3d-secondary:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border-color: rgba(255,255,255,0.4);
        color: white !important;
        text-decoration: none;
    }

    /* ============================================
       CORPS DE LA CARTE
       ============================================ */
    .card-body-3d {
        padding: 40px 35px;
        position: relative;
        z-index: 1;
    }

    /* Badge d'édition */
    .edit-badge {
        display: inline-block;
        background: rgba(255,255,255,0.15);
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.75rem;
        color: white;
        margin-left: 10px;
        border: 1px solid rgba(255,255,255,0.15);
        animation: glowBadge 2s ease-in-out infinite;
    }

    @keyframes glowBadge {
        0%, 100% { box-shadow: 0 0 10px rgba(255,255,255,0.05); }
        50% { box-shadow: 0 0 20px rgba(255,255,255,0.15); }
    }

    /* ============================================
       CHAMPS DE FORMULAIRE 3D
       ============================================ */
    .form-group-3d {
        position: relative;
        margin-bottom: 28px;
    }

    .form-group-3d label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
        letter-spacing: 0.3px;
        transition: all 0.3s ease;
    }

    .form-group-3d label i {
        color: #00a859;
        font-size: 1rem;
        width: 20px;
        text-align: center;
    }

    .form-group-3d label .required-star {
        color: #fc8181;
        font-weight: 700;
        margin-left: 2px;
    }

    .form-control-3d {
        background: rgba(255, 255, 255, 0.9);
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 13px 20px;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        color: #2d3748;
        width: 100%;
    }

    .form-control-3d:focus {
        border-color: #00a859;
        box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1), 0 8px 20px rgba(0,0,0,0.06);
        transform: translateY(-2px);
        background: white;
        outline: none;
    }

    .form-control-3d.is-invalid {
        border-color: #fc8181;
        box-shadow: 0 0 0 4px rgba(252, 129, 129, 0.1);
    }

    .form-control-3d::placeholder {
        color: #a0aec0;
        font-weight: 300;
    }

    textarea.form-control-3d {
        resize: vertical;
        min-height: 100px;
        font-family: inherit;
    }

    /* Select personnalisé 3D */
    select.form-control-3d {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2300a859' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 20px center;
        background-size: 12px;
        padding-right: 45px;
        cursor: pointer;
    }

    select.form-control-3d option {
        padding: 10px;
        background: white;
    }

    /* Sélection actuelle affichée */
    .current-value {
        display: inline-block;
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
        padding: 2px 14px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
        margin-left: 8px;
    }

    .invalid-feedback-3d {
        color: #fc8181;
        font-size: 0.85rem;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 5px;
        animation: shake 0.5s ease;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-8px); }
        75% { transform: translateX(8px); }
    }

    /* Aide contextuelle */
    .help-text {
        font-size: 0.8rem;
        color: #a0aec0;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .help-text i {
        color: #00a859;
    }

    /* ============================================
       BOUTON DE SOUMISSION 3D
       ============================================ */
    .btn-submit-3d {
        background: linear-gradient(135deg, #00a859 0%, #008542 100%);
        border: none;
        color: white;
        padding: 16px 45px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.05rem;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 8px 25px rgba(0, 168, 89, 0.3);
        position: relative;
        overflow: hidden;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-top: 10px;
    }

    .btn-submit-3d:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 12px 35px rgba(0, 168, 89, 0.4);
        color: white;
    }

    .btn-submit-3d:active {
        transform: translateY(0) scale(0.98);
    }

    .btn-submit-3d::after {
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

    .btn-submit-3d:hover::after {
        transform: rotate(45deg) translateX(100%);
    }

    /* Transition de couleur pour les modifications */
    .form-control-3d.modified {
        border-color: #00a859;
        background: rgba(0, 168, 89, 0.02);
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 20px 10px;
        }

        .card-body-3d {
            padding: 25px 20px;
        }

        .card-title-3d {
            font-size: 1.3rem;
        }

        .btn-3d-secondary {
            padding: 8px 15px;
            font-size: 0.85rem;
        }

        .btn-submit-3d {
            padding: 14px 30px;
            font-size: 0.95rem;
        }

        .form-group-3d label {
            font-size: 0.9rem;
        }

        .form-control-3d {
            padding: 11px 15px;
            font-size: 0.9rem;
        }

        .card-header-3d {
            padding: 20px;
        }

        .edit-badge {
            font-size: 0.7rem;
            padding: 3px 10px;
        }

        .bg-particle {
            display: none;
        }
    }

    @media (max-width: 576px) {
        .card-title-3d {
            font-size: 1.1rem;
        }

        .card-title-3d .team-icon {
            font-size: 1.4rem;
        }

        .btn-3d-secondary {
            font-size: 0.75rem;
            padding: 6px 12px;
        }

        .btn-3d-secondary span {
            display: none;
        }

        .form-group-3d {
            margin-bottom: 20px;
        }

        .form-control-3d {
            padding: 10px 12px;
            font-size: 0.85rem;
        }

        .btn-submit-3d {
            padding: 12px 20px;
            font-size: 0.9rem;
        }

        .card-body-3d {
            padding: 20px 15px;
        }

        .current-value {
            font-size: 0.7rem;
            padding: 1px 8px;
        }

        .card-header-3d .d-flex {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .btn-3d-secondary {
            justify-content: center;
            margin-top: 8px;
        }
    }

    /* Animation de chargement 3D pour le bouton */
    .btn-submit-3d.loading {
        pointer-events: none;
        opacity: 0.8;
    }

    .btn-submit-3d.loading::before {
        content: '';
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        display: inline-block;
        margin-right: 10px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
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
<!-- Particules d'arrière-plan -->
<div class="bg-particles">
    <div class="bg-particle"></div>
    <div class="bg-particle"></div>
    <div class="bg-particle"></div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <!-- Carte 3D principale -->
            <div class="card card-3d slide-in-left">
                <!-- Formes flottantes 3D -->
                <div class="floating-shapes">
                    <div class="shape"></div>
                    <div class="shape"></div>
                    <div class="shape"></div>
                </div>

                <!-- En-tête 3D -->
                <div class="card-header-3d">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title-3d">
                            <span class="team-icon" style="font-size: 1.8rem;">✏️</span>
                            Modifier une Équipe
                            <span class="edit-badge">
                                <i class="fas fa-pen"></i> Édition
                            </span>
                        </h3>
                        <a href="{{ route('admin.equipes.index') }}" class="btn-3d-secondary">
                            <i class="fas fa-arrow-left"></i>
                            <span>Retour</span>
                        </a>
                    </div>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body-3d fade-in-up">
                    <form action="{{ route('admin.equipes.update', $equipe) }}" method="POST" id="editTeamForm">
                        @csrf
                        @method('PUT')

                        <!-- Champ Nom de l'équipe -->
                        <div class="form-group-3d">
                            <label for="nom">
                                <i class="fas fa-users"></i>
                                Nom de l'équipe
                                <span class="required-star">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-3d @error('nom') is-invalid @enderror" 
                                   id="nom" 
                                   name="nom" 
                                   value="{{ old('nom', $equipe->nom) }}" 
                                   placeholder="Ex: Équipe de Recherche en IA"
                                   required>
                            @error('nom')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Champ Description -->
                        <div class="form-group-3d">
                            <label for="description">
                                <i class="fas fa-align-left"></i>
                                Description
                            </label>
                            <textarea class="form-control form-control-3d @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      placeholder="Décrivez les objectifs et les missions de l'équipe...">{{ old('description', $equipe->description) }}</textarea>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i> Une description claire aidera à mieux définir le rôle de l'équipe
                            </div>
                            @error('description')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Champ Chef d'équipe -->
                        <div class="form-group-3d">
                            <label for="id_chef_equipe">
                                <i class="fas fa-user-tie"></i>
                                Chef d'équipe
                                @if($equipe->chef)
                                    <span class="current-value">
                                        <i class="fas fa-check-circle"></i> 
                                        {{ $equipe->chef->full_name }}
                                    </span>
                                @endif
                            </label>
                            <select class="form-control form-control-3d @error('id_chef_equipe') is-invalid @enderror" 
                                    id="id_chef_equipe" 
                                    name="id_chef_equipe">
                                <option value="">🔍 Sélectionner un chef d'équipe</option>
                                @foreach($professeurs as $professeur)
                                    <option value="{{ $professeur->id }}" {{ old('id_chef_equipe', $equipe->id_chef_equipe) == $professeur->id ? 'selected' : '' }}>
                                        {{ $professeur->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i> Le chef d'équipe aura des responsabilités de coordination
                            </div>
                            @error('id_chef_equipe')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Bouton de soumission 3D -->
                        <button type="submit" class="btn-submit-3d" id="submitBtn">
                            <i class="fas fa-save"></i>
                            Mettre à jour l'équipe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editTeamForm');
        const submitBtn = document.getElementById('submitBtn');
        
        // Détection des modifications
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value !== this.defaultValue) {
                    this.classList.add('modified');
                } else {
                    this.classList.remove('modified');
                }
            });
        });

        // Validation du formulaire
        form.addEventListener('submit', function(e) {
            const nom = document.getElementById('nom');
            
            if (!nom.value.trim()) {
                e.preventDefault();
                nom.focus();
                nom.style.borderColor = '#fc8181';
                nom.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                alert('⚠️ Le nom de l\'équipe est obligatoire.');
                return;
            }
            
            // Animation de chargement
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = 'Mise à jour en cours...';
        });

        // Reset des erreurs sur focus
        document.querySelectorAll('.form-control-3d').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.borderColor = '#00a859';
                this.style.boxShadow = '0 0 0 4px rgba(0, 168, 89, 0.1)';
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

        // Effet 3D sur la carte
        const card = document.querySelector('.card-3d');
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

        // Auto-dismiss des erreurs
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
@endsection