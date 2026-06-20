@extends('layouts.app')

@section('title', 'Ajouter un Professeur - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE AJOUTER PROFESSEUR - STYLES 3D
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
        padding: 20px 28px;
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        position: relative;
        z-index: 1;
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .form-card-3d .card-header-3d h4 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.1rem;
    }

    .form-card-3d .card-header-3d h4 i {
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 6px 10px;
        border-radius: 10px;
        font-size: 1rem;
    }

    .form-card-3d .card-header-3d .header-badge {
        font-size: 0.65rem;
        font-weight: 600;
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 2px 14px;
        border-radius: 50px;
    }

    .form-card-3d .card-body-3d {
        padding: 30px 28px;
        position: relative;
        z-index: 1;
    }

    /* ============================================
       CHAMPS DE FORMULAIRE 3D
       ============================================ */
    .form-group-3d {
        margin-bottom: 24px;
        position: relative;
    }

    .form-group-3d label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
        font-size: 0.9rem;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group-3d label i {
        color: #00a859;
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
        color: #00a859;
        font-size: 0.7rem;
    }

    .form-control-3d {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        color: #2d3748;
        width: 100%;
    }

    .form-control-3d:focus {
        border-color: #00a859;
        box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1);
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

    select.form-control-3d {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2300a859' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 18px center;
        background-size: 12px;
        padding-right: 45px;
        cursor: pointer;
    }

    select.form-control-3d option {
        padding: 10px;
    }

    /* ============================================
       UPLOAD DE PHOTO 3D
       ============================================ */
    .photo-upload-3d {
        position: relative;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        padding: 24px 20px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        background: rgba(0, 168, 89, 0.02);
    }

    .photo-upload-3d:hover {
        border-color: #00a859;
        background: rgba(0, 168, 89, 0.04);
        transform: translateY(-2px);
    }

    .photo-upload-3d .upload-icon {
        font-size: 2.5rem;
        color: #00a859;
        display: block;
        margin-bottom: 8px;
        animation: floatIcon 3s ease-in-out infinite;
    }

    .photo-upload-3d p {
        color: #718096;
        margin: 0;
        font-size: 0.9rem;
    }

    .photo-upload-3d .file-name {
        color: #00a859;
        font-weight: 600;
        margin-top: 8px;
        display: none;
        font-size: 0.9rem;
    }

    .photo-upload-3d .file-name .file-size {
        color: #a0aec0;
        font-weight: 400;
        margin-left: 8px;
    }

    .photo-upload-3d .preview-image {
        max-width: 120px;
        max-height: 120px;
        border-radius: 50%;
        margin: 12px auto 0;
        display: none;
        object-fit: cover;
        border: 3px solid #00a859;
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.15);
    }

    .photo-upload-3d input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    /* ============================================
       ALERTE 3D
       ============================================ */
    .alert-3d {
        border-radius: 14px;
        border: none;
        padding: 16px 20px;
        margin-bottom: 24px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        backdrop-filter: blur(10px);
        animation: slideDown 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .alert-3d.alert-danger {
        background: linear-gradient(135deg, #fff5f5, #fed7d7);
        border-left: 4px solid #fc8181;
        color: #c53030;
    }

    .alert-3d i {
        font-size: 1.2rem;
        margin-top: 2px;
    }

    .alert-3d ul {
        margin: 0;
        padding-left: 20px;
    }

    @keyframes slideDown {
        0% { transform: translateY(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    /* ============================================
       BOUTONS 3D
       ============================================ */
    .btn-3d {
        border: none;
        border-radius: 12px;
        padding: 14px 36px;
        font-weight: 600;
        font-size: 1rem;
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
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.25);
    }

    .btn-3d-primary:hover {
        box-shadow: 0 8px 35px rgba(0, 168, 89, 0.35);
        color: white;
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
            padding: 24px 20px;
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

        .form-card-3d .card-header-3d {
            padding: 16px 20px;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .form-card-3d .card-header-3d h4 {
            justify-content: center;
            font-size: 1rem;
        }

        .form-card-3d .card-body-3d {
            padding: 20px 16px;
        }

        .form-control-3d {
            padding: 10px 14px;
            font-size: 0.9rem;
        }

        .btn-3d {
            padding: 12px 24px;
            font-size: 0.9rem;
            width: 100%;
        }

        .photo-upload-3d {
            padding: 18px 16px;
        }

        .photo-upload-3d .upload-icon {
            font-size: 2rem;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d h2 {
            font-size: 1rem;
        }

        .form-card-3d .card-body-3d {
            padding: 16px 12px;
        }

        .form-group-3d {
            margin-bottom: 18px;
        }

        .form-control-3d {
            padding: 8px 12px;
            font-size: 0.85rem;
        }

        .btn-3d {
            padding: 10px 20px;
            font-size: 0.85rem;
        }

        .photo-upload-3d .preview-image {
            max-width: 80px;
            max-height: 80px;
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
                    <i class="fas fa-user-plus"></i>
                    Ajouter un Nouveau Professeur
                </h2>
                <a href="{{ route('admin.professeurs.index') }}" class="btn-back-3d">
                    <i class="fas fa-arrow-left"></i>
                    Retour à la liste
                </a>
            </div>

            <!-- Messages d'erreur 3D -->
            @if($errors->any())
                <div class="alert-3d alert-danger fade-in-up" style="animation-delay: 0.08s;">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Formulaire 3D -->
            <div class="form-card-3d fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-header-3d">
                    <h4>
                        <i class="fas fa-user-graduate"></i>
                        Informations du professeur
                    </h4>
                    <span class="header-badge">
                        <i class="fas fa-asterisk" style="color: #fc8181; font-size: 0.5rem;"></i>
                        Champs obligatoires
                    </span>
                </div>
                <div class="card-body-3d">
                    <form action="{{ route('admin.professeurs.store') }}" method="POST" enctype="multipart/form-data" id="professorForm">
                        @csrf

                        <!-- Nom et Prénom -->
                        <div class="row">
                            <div class="col-md-6 form-group-3d">
                                <label for="nom">
                                    <i class="fas fa-user"></i>
                                    Nom
                                    <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control-3d @error('nom') is-invalid @enderror" 
                                       id="nom" 
                                       name="nom" 
                                       value="{{ old('nom') }}" 
                                       placeholder="Ex: BENALI"
                                       required>
                                @error('nom')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 form-group-3d">
                                <label for="prenom">
                                    <i class="fas fa-user"></i>
                                    Prénom
                                    <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control-3d @error('prenom') is-invalid @enderror" 
                                       id="prenom" 
                                       name="prenom" 
                                       value="{{ old('prenom') }}" 
                                       placeholder="Ex: Mohamed"
                                       required>
                                @error('prenom')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group-3d">
                            <label for="email">
                                <i class="fas fa-envelope"></i>
                                Email institutionnel
                                <span class="required-star">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control-3d @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="ex: mohamed.benali@emsi.ma"
                                   required>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i>
                                L'email sera utilisé comme identifiant de connexion
                            </div>
                            @error('email')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Mot de passe -->
                        <div class="row">
                            <div class="col-md-6 form-group-3d">
                                <label for="password">
                                    <i class="fas fa-lock"></i>
                                    Mot de passe
                                    <span class="required-star">*</span>
                                </label>
                                <input type="password" 
                                       class="form-control-3d @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Minimum 8 caractères"
                                       required>
                                <div class="help-text" id="strengthContainer">
                                    <i class="fas fa-shield-alt"></i>
                                    Force : <span id="strengthText" style="font-weight: 600;">-</span>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 form-group-3d">
                                <label for="password_confirmation">
                                    <i class="fas fa-check-circle"></i>
                                    Confirmer le mot de passe
                                    <span class="required-star">*</span>
                                </label>
                                <input type="password" 
                                       class="form-control-3d" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       placeholder="Confirmez le mot de passe"
                                       required>
                            </div>
                        </div>

                        <!-- Grade et Domaine -->
                        <div class="row">
                            <div class="col-md-6 form-group-3d">
                                <label for="grade">
                                    <i class="fas fa-graduation-cap"></i>
                                    Grade
                                    <span class="required-star">*</span>
                                </label>
                                <select class="form-control-3d @error('grade') is-invalid @enderror" 
                                        id="grade" 
                                        name="grade" 
                                        required>
                                    <option value="">Sélectionner un grade</option>
                                    <option value="Docteur" {{ old('grade') == 'Docteur' ? 'selected' : '' }}>🎓 Docteur</option>
                                    <option value="Doctorant" {{ old('grade') == 'Doctorant' ? 'selected' : '' }}>📚 Doctorant</option>
                                </select>
                                @error('grade')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 form-group-3d">
                                <label for="domaine">
                                    <i class="fas fa-microscope"></i>
                                    Domaine de recherche
                                </label>
                                <input type="text" 
                                       class="form-control-3d @error('domaine') is-invalid @enderror" 
                                       id="domaine" 
                                       name="domaine" 
                                       value="{{ old('domaine') }}" 
                                       placeholder="Ex: Intelligence Artificielle, Mathématiques...">
                                @error('domaine')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Équipe -->
                        <div class="form-group-3d">
                            <label for="equipe_id">
                                <i class="fas fa-users"></i>
                                Équipe
                            </label>
                            <select class="form-control-3d @error('equipe_id') is-invalid @enderror" 
                                    id="equipe_id" 
                                    name="equipe_id">
                                <option value="">Aucune équipe</option>
                                @foreach($equipes as $equipe)
                                    <option value="{{ $equipe->id }}" {{ old('equipe_id') == $equipe->id ? 'selected' : '' }}>
                                        {{ $equipe->nom_equipe }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i>
                                Le professeur peut être assigné à une équipe plus tard
                            </div>
                            @error('equipe_id')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Photo -->
                        <div class="form-group-3d">
                            <label for="photo">
                                <i class="fas fa-camera"></i>
                                Photo de profil
                                <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem;">
                                    (Optionnel)
                                </span>
                            </label>
                            <div class="photo-upload-3d" id="photoUpload">
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <p>Glissez-déposez une photo ici ou cliquez pour parcourir</p>
                                <img class="preview-image" id="photoPreview" alt="Aperçu">
                                <div class="file-name" id="fileName">
                                    <i class="fas fa-image me-1"></i>
                                    <span id="fileNameText"></span>
                                    <span class="file-size" id="fileSize"></span>
                                </div>
                                <input type="file" 
                                       class="form-control" 
                                       id="photo" 
                                       name="photo" 
                                       accept="image/*">
                            </div>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i>
                                Formats acceptés : JPG, PNG, GIF. Taille maximale : 2 MB
                            </div>
                            @error('photo')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Bouton -->
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn-3d btn-3d-primary" id="submitBtn" style="min-width: 200px;">
                                <i class="fas fa-save"></i>
                                Enregistrer le professeur
                            </button>
                        </div>
                    </form>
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
        // INDICATEUR DE FORCE DU MOT DE PASSE
        // ============================================
        const passwordInput = document.getElementById('password');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (!password) {
                strengthText.textContent = '-';
                strengthText.style.color = '#a0aec0';
                return;
            }
            
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            const strengths = ['Très faible', 'Faible', 'Moyen', 'Fort', 'Très fort', 'Excellent'];
            const colors = ['#fc8181', '#fc8181', '#ed8936', '#48bb78', '#38a169', '#2f855a'];
            
            const index = Math.min(strength, 5);
            strengthText.textContent = strengths[index];
            strengthText.style.color = colors[index];
        });

        // ============================================
        // UPLOAD DE PHOTO AVEC APERÇU
        // ============================================
        const photoInput = document.getElementById('photo');
        const photoUpload = document.getElementById('photoUpload');
        const photoPreview = document.getElementById('photoPreview');
        const fileName = document.getElementById('fileName');
        const fileNameText = document.getElementById('fileNameText');
        const fileSize = document.getElementById('fileSize');

        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérification du type
                if (!file.type.startsWith('image/')) {
                    alert('⚠️ Veuillez sélectionner une image valide');
                    this.value = '';
                    return;
                }
                
                // Vérification de la taille (2 MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('⚠️ L\'image ne doit pas dépasser 2 MB');
                    this.value = '';
                    return;
                }
                
                // Aperçu
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreview.style.display = 'block';
                    photoUpload.style.borderColor = '#00a859';
                    photoUpload.style.background = 'rgba(0, 168, 89, 0.04)';
                    
                    // Animation
                    photoPreview.style.transition = 'all 0.5s ease';
                    photoPreview.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        photoPreview.style.transform = 'scale(1)';
                    }, 100);
                };
                reader.readAsDataURL(file);
                
                // Affichage du nom
                fileNameText.textContent = file.name;
                fileSize.textContent = `(${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                fileName.style.display = 'block';
            }
        });

        // Effet drag & drop
        photoUpload.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#00a859';
            this.style.background = 'rgba(0, 168, 89, 0.08)';
            this.style.transform = 'scale(1.02)';
        });

        photoUpload.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e2e8f0';
            this.style.background = 'rgba(0, 168, 89, 0.02)';
            this.style.transform = 'scale(1)';
        });

        photoUpload.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e2e8f0';
            this.style.background = 'rgba(0, 168, 89, 0.02)';
            this.style.transform = 'scale(1)';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                photoInput.files = files;
                photoInput.dispatchEvent(new Event('change'));
            }
        });

        // ============================================
        // ANIMATION DE SOUMISSION
        // ============================================
        const form = document.getElementById('professorForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function(e) {
            // Vérifications finales
            const nom = document.getElementById('nom');
            const prenom = document.getElementById('prenom');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const passwordConfirm = document.getElementById('password_confirmation');
            const grade = document.getElementById('grade');
            
            let hasError = false;
            
            if (!nom.value.trim()) {
                nom.style.borderColor = '#fc8181';
                nom.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                hasError = true;
            }
            
            if (!prenom.value.trim()) {
                prenom.style.borderColor = '#fc8181';
                prenom.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                hasError = true;
            }
            
            if (!email.value.trim()) {
                email.style.borderColor = '#fc8181';
                email.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                hasError = true;
            }
            
            if (!password.value) {
                password.style.borderColor = '#fc8181';
                password.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                hasError = true;
            } else if (password.value.length < 8) {
                password.style.borderColor = '#fc8181';
                password.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                alert('⚠️ Le mot de passe doit contenir au moins 8 caractères');
                e.preventDefault();
                return;
            }
            
            if (password.value && passwordConfirm.value && password.value !== passwordConfirm.value) {
                passwordConfirm.style.borderColor = '#fc8181';
                passwordConfirm.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                alert('⚠️ Les mots de passe ne correspondent pas');
                e.preventDefault();
                return;
            }
            
            if (!grade.value) {
                grade.style.borderColor = '#fc8181';
                hasError = true;
            }
            
            if (hasError) {
                e.preventDefault();
                alert('⚠️ Veuillez remplir tous les champs obligatoires (*)');
                return;
            }
            
            // Animation de chargement
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enregistrement en cours...';
            submitBtn.style.opacity = '0.8';
        });

        // ============================================
        // RESET DES ERREURS SUR FOCUS
        // ============================================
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
        // AUTO-DISMISS DES ERREURS
        // ============================================
        setTimeout(() => {
            document.querySelectorAll('.invalid-feedback-3d').forEach(el => {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(() => el.style.display = 'none', 500);
            });
        }, 5000);

        // ============================================
        // EFFET DE SURVOL SUR LE BOUTON
        // ============================================
        submitBtn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px) translateZ(15px) scale(1.02)';
        });
        
        submitBtn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) translateZ(0) scale(1)';
        });
    });
</script>
@endpush