@extends('layouts.app')

@section('title', 'Modifier Publication - EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE MODIFICATION PUBLICATION - STYLES 3D
       ============================================ */
    
    /* En-tête 3D */
    .header-3d {
        background: linear-gradient(135deg, #00a859 0%, #008542 50%, #006b33 100%);
        border-radius: 16px;
        padding: 20px 30px;
        margin-bottom: 30px;
        box-shadow: 0 8px 32px rgba(0, 168, 89, 0.3);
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
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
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
        background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.05) 0%, transparent 70%);
        pointer-events: none;
        transform: rotate(15deg);
        transition: all 0.5s ease;
    }

    .header-3d:hover {
        transform: translateY(-3px) translateZ(20px);
        box-shadow: 0 12px 40px rgba(0, 168, 89, 0.4);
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
        background: rgba(255,255,255,0.15);
        padding: 8px 12px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .header-3d .navbar-brand:hover i {
        background: rgba(255,255,255,0.25);
        transform: rotate(-5deg) scale(1.1);
    }

    @keyframes pulseGlow {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.5); opacity: 1; }
    }

    /* ============================================
       CARTE PRINCIPALE 3D
       ============================================ */
    .card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.08);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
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
        transform: translateY(-5px) translateZ(20px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.1);
    }

    .card-3d:hover::before {
        transform: rotate(0deg) scale(1.1);
    }

    .card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.04), rgba(0, 133, 66, 0.02));
        border-bottom: 2px solid rgba(0, 168, 89, 0.08);
        padding: 20px 28px;
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .card-3d .card-header-3d h4 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .card-3d .card-header-3d h4 i {
        color: #00a859;
        font-size: 1.5rem;
        background: rgba(0, 168, 89, 0.08);
        padding: 8px 12px;
        border-radius: 12px;
        animation: iconPulse 2s ease-in-out infinite;
    }

    @keyframes iconPulse {
        0%, 100% { transform: scale(1) rotate(0deg); }
        25% { transform: scale(1.1) rotate(-3deg); }
        75% { transform: scale(0.95) rotate(3deg); }
    }

    /* Badge de statut de la publication */
    .pub-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(0, 168, 89, 0.08);
        color: #00a859;
        border: 1px solid rgba(0, 168, 89, 0.12);
        transition: all 0.3s ease;
    }

    .pub-status-badge:hover {
        transform: scale(1.05);
        background: rgba(0, 168, 89, 0.12);
    }

    .pub-status-badge i {
        font-size: 0.7rem;
    }

    .card-3d .card-body-3d {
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

    .form-control-3d:disabled,
    .form-control-3d[readonly] {
        background: #f7fafc;
        cursor: not-allowed;
    }

    textarea.form-control-3d {
        resize: vertical;
        min-height: 120px;
        font-family: 'Inter', sans-serif;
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
       UPLOAD DE FICHIER 3D
       ============================================ */
    .file-upload-3d {
        position: relative;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        padding: 25px 20px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        background: rgba(0, 168, 89, 0.02);
    }

    .file-upload-3d:hover {
        border-color: #00a859;
        background: rgba(0, 168, 89, 0.04);
        transform: translateY(-2px);
    }

    .file-upload-3d i {
        font-size: 2.2rem;
        color: #00a859;
        display: block;
        margin-bottom: 8px;
    }

    .file-upload-3d p {
        color: #718096;
        margin: 0;
        font-size: 0.9rem;
    }

    .file-upload-3d .file-name {
        color: #00a859;
        font-weight: 600;
        margin-top: 8px;
        display: none;
    }

    .file-upload-3d .file-name .file-size {
        color: #a0aec0;
        font-weight: 400;
        margin-left: 8px;
    }

    .file-upload-3d input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    /* Fichier existant */
    .file-existing-3d {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(0, 168, 89, 0.04);
        border: 1px solid rgba(0, 168, 89, 0.1);
        border-radius: 12px;
        padding: 12px 18px;
        margin-bottom: 14px;
        transition: all 0.3s ease;
    }

    .file-existing-3d:hover {
        background: rgba(0, 168, 89, 0.06);
        transform: translateX(3px);
    }

    .file-existing-3d i {
        font-size: 1.5rem;
        color: #fc8181;
    }

    .file-existing-3d .file-info {
        flex: 1;
    }

    .file-existing-3d .file-info .file-name-display {
        font-weight: 600;
        color: #2d3748;
        font-size: 0.9rem;
    }

    .file-existing-3d .file-info .file-date {
        font-size: 0.75rem;
        color: #a0aec0;
    }

    .file-existing-3d .file-action {
        color: #00a859;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.3s ease;
        padding: 4px 12px;
        border-radius: 8px;
        background: rgba(0, 168, 89, 0.06);
    }

    .file-existing-3d .file-action:hover {
        background: rgba(0, 168, 89, 0.12);
        transform: scale(1.05);
    }

    /* ============================================
       BOUTONS 3D
       ============================================ */
    .btn-3d {
        border: none;
        border-radius: 12px;
        padding: 14px 32px;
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
        width: 100%;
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
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.3);
    }

    .btn-3d-primary:hover {
        box-shadow: 0 8px 35px rgba(0, 168, 89, 0.4);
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
       MESSAGES D'ERREUR 3D
       ============================================ */
    .invalid-feedback-3d {
        color: #fc8181;
        font-size: 0.85rem;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
        animation: shake 0.5s ease;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-8px); }
        75% { transform: translateX(8px); }
    }

    .text-muted-3d {
        color: #a0aec0;
        font-size: 0.8rem;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .text-muted-3d i {
        color: #00a859;
    }

    /* ============================================
       COMPTEUR DE CARACTÈRES
       ============================================ */
    .char-counter {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.75rem;
        color: #a0aec0;
        margin-top: 4px;
    }

    .char-counter .count {
        font-weight: 600;
        color: #00a859;
    }

    .char-counter .count.warning {
        color: #ed8936;
    }

    .char-counter .count.danger {
        color: #fc8181;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 768px) {
        .header-3d {
            padding: 16px 20px;
            border-radius: 12px;
        }

        .header-3d .navbar-brand {
            font-size: 1rem;
        }

        .header-3d .navbar-brand i {
            padding: 6px 10px;
            font-size: 0.9rem;
        }

        .card-3d .card-body-3d {
            padding: 20px 16px;
        }

        .card-3d .card-header-3d {
            padding: 16px 20px;
        }

        .card-3d .card-header-3d h4 {
            font-size: 1.1rem;
        }

        .form-control-3d {
            padding: 10px 14px;
            font-size: 0.9rem;
        }

        .btn-3d {
            padding: 12px 20px;
            font-size: 0.9rem;
        }

        .file-upload-3d {
            padding: 20px 16px;
        }

        .file-upload-3d i {
            font-size: 1.8rem;
        }

        .file-existing-3d {
            padding: 10px 14px;
            flex-wrap: wrap;
        }
    }

    @media (max-width: 480px) {
        .header-3d .navbar-brand {
            font-size: 0.9rem;
        }

        .pub-status-badge {
            font-size: 0.65rem;
            padding: 4px 12px;
        }

        .card-3d .card-body-3d {
            padding: 16px 12px;
        }

        .form-group-3d {
            margin-bottom: 18px;
        }

        .btn-3d {
            padding: 10px 16px;
            font-size: 0.85rem;
        }

        .file-existing-3d .file-info .file-name-display {
            font-size: 0.8rem;
        }
    }

    /* Animation d'entrée */
    @keyframes slideInLeft {
        0% { transform: translateX(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    @keyframes fadeInUp {
        0% { transform: translateY(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    .slide-in-left {
        animation: slideInLeft 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards 0.1s;
        opacity: 0;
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
<div class="container mt-4" style="perspective: 1200px;">
    
    <!-- En-tête 3D -->
    <div class="header-3d slide-in-left">
        <a class="navbar-brand" href="{{ route('professor.publications.index') }}">
            <i class="fas fa-arrow-left"></i>
            <span>Modifier une Publication</span>
            <span style="
                font-weight: 300;
                font-size: 0.7rem;
                background: rgba(255,255,255,0.15);
                padding: 2px 12px;
                border-radius: 50px;
                margin-left: 8px;
            ">
                <i class="fas fa-edit me-1"></i>Édition
            </span>
        </a>
    </div>

    <!-- Carte principale 3D -->
    <div class="card-3d fade-in-up">
        <div class="card-header-3d">
            <h4>
                <i class="fas fa-edit"></i>
                Modifier la Publication
            </h4>
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <span class="pub-status-badge">
                    <i class="fas fa-circle" style="color: #48bb78; font-size: 0.4rem;"></i>
                    {{ $publication->type }}
                </span>
                <span class="pub-status-badge" style="background: rgba(66, 153, 225, 0.08); color: #3182ce; border-color: rgba(66, 153, 225, 0.12);">
                    <i class="fas fa-calendar-alt"></i>
                    {{ $publication->annee }}
                </span>
                <span style="
                    font-size: 0.7rem;
                    color: #a0aec0;
                    background: #f7fafc;
                    padding: 4px 12px;
                    border-radius: 50px;
                ">
                    <i class="far fa-clock"></i>
                    Dernière modification: {{ $publication->updated_at->diffForHumans() }}
                </span>
            </div>
        </div>
        <div class="card-body-3d">
            <form method="POST" action="{{ route('professor.publications.update', $publication) }}" enctype="multipart/form-data" id="publicationForm">
                @csrf
                @method('PUT')
                
                <!-- Titre -->
                <div class="form-group-3d">
                    <label for="titre">
                        <i class="fas fa-heading"></i>
                        Titre
                        <span class="required-star">*</span>
                    </label>
                    <input type="text" 
                           class="form-control-3d @error('titre') is-invalid @enderror" 
                           name="titre" 
                           id="titre"
                           value="{{ old('titre', $publication->titre) }}" 
                           placeholder="Entrez le titre de votre publication"
                           required>
                    @error('titre')
                        <div class="invalid-feedback-3d">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <!-- Type et Année -->
                <div class="row">
                    <div class="col-md-6 form-group-3d">
                        <label for="type">
                            <i class="fas fa-tag"></i>
                            Type
                            <span class="required-star">*</span>
                        </label>
                        <select class="form-control-3d @error('type') is-invalid @enderror" 
                                name="type" 
                                id="type" 
                                required>
                            <option value="Article" {{ old('type', $publication->type) == 'Article' ? 'selected' : '' }}>📄 Article</option>
                            <option value="Conférence" {{ old('type', $publication->type) == 'Conférence' ? 'selected' : '' }}>🎤 Conférence</option>
                            <option value="Chapitre" {{ old('type', $publication->type) == 'Chapitre' ? 'selected' : '' }}>📖 Chapitre de livre</option>
                            <option value="Thèse" {{ old('type', $publication->type) == 'Thèse' ? 'selected' : '' }}>🎓 Thèse</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback-3d">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-6 form-group-3d">
                        <label for="annee">
                            <i class="fas fa-calendar-alt"></i>
                            Année
                            <span class="required-star">*</span>
                        </label>
                        <input type="number" 
                               class="form-control-3d @error('annee') is-invalid @enderror" 
                               name="annee" 
                               id="annee"
                               required 
                               min="2000" 
                               max="{{ date('Y') }}" 
                               value="{{ old('annee', $publication->annee) }}">
                        @error('annee')
                            <div class="invalid-feedback-3d">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                
                <!-- Domaine -->
                <div class="form-group-3d">
                    <label for="domaine">
                        <i class="fas fa-microscope"></i>
                        Domaine de recherche
                        <span class="required-star">*</span>
                    </label>
                    <input type="text" 
                           class="form-control-3d @error('domaine') is-invalid @enderror" 
                           name="domaine" 
                           id="domaine"
                           value="{{ old('domaine', $publication->domaine) }}" 
                           placeholder="Ex: Intelligence Artificielle, Mathématiques Appliquées..."
                           required>
                    @error('domaine')
                        <div class="invalid-feedback-3d">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <!-- Résumé -->
                <div class="form-group-3d">
                    <label for="resume">
                        <i class="fas fa-align-left"></i>
                        Résumé
                        <span class="required-star">*</span>
                        <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem; margin-left: auto;">
                            <span id="charCount">0</span>/5000 caractères
                        </span>
                    </label>
                    <textarea class="form-control-3d @error('resume') is-invalid @enderror" 
                              name="resume" 
                              id="resume" 
                              rows="4" 
                              placeholder="Résumez votre publication en quelques paragraphes..."
                              required>{{ old('resume', $publication->resume) }}</textarea>
                    <div class="char-counter">
                        <i class="fas fa-info-circle"></i>
                        <span>Caractères: <span class="count" id="charCountDisplay">0</span></span>
                    </div>
                    @error('resume')
                        <div class="invalid-feedback-3d">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <!-- Fichier PDF -->
                <div class="form-group-3d">
                    <label for="lien_pdf">
                        <i class="fas fa-file-pdf"></i>
                        Fichier PDF
                    </label>
                    
                    @if($publication->lien_pdf)
                        <div class="file-existing-3d">
                            <i class="fas fa-file-pdf"></i>
                            <div class="file-info">
                                <div class="file-name-display">
                                    {{ basename($publication->lien_pdf) }}
                                </div>
                                <div class="file-date">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    Ajouté le {{ $publication->created_at->format('d/m/Y') }}
                                </div>
                            </div>
                            <a href="{{ asset('storage/' . $publication->lien_pdf) }}" 
                               target="_blank" 
                               class="file-action">
                                <i class="fas fa-eye me-1"></i>Voir
                            </a>
                        </div>
                    @endif
                    
                    <div class="file-upload-3d" id="fileUpload">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Glissez-déposez un nouveau fichier PDF ici ou cliquez pour parcourir</p>
                        <div class="file-name" id="fileName">
                            <i class="fas fa-file-pdf me-1"></i>
                            <span id="fileNameText"></span>
                            <span class="file-size" id="fileSize"></span>
                        </div>
                        <input type="file" 
                               class="form-control-3d" 
                               name="lien_pdf" 
                               id="lien_pdf" 
                               accept=".pdf"
                               style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
                    </div>
                    <div class="text-muted-3d">
                        <i class="fas fa-info-circle"></i>
                        Laissez vide pour conserver le fichier actuel. Format PDF uniquement, taille maximale 5 MB
                    </div>
                    @error('lien_pdf')
                        <div class="invalid-feedback-3d">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <!-- Boutons -->
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <button type="submit" class="btn-3d btn-3d-primary" id="submitBtn">
                            <i class="fas fa-save"></i>
                            Enregistrer les modifications
                        </button>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('professor.publications.index') }}" class="btn-3d btn-3d-secondary" style="text-decoration: none;">
                            <i class="fas fa-times"></i>
                            Annuler
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // === Compteur de caractères ===
        const resume = document.getElementById('resume');
        const charCountDisplay = document.getElementById('charCountDisplay');
        const maxChars = 5000;
        
        function updateCharCount() {
            const count = resume.value.length;
            charCountDisplay.textContent = count;
            
            const display = document.getElementById('charCount');
            display.textContent = count;
            
            if (count > maxChars) {
                charCountDisplay.style.color = '#fc8181';
                resume.style.borderColor = '#fc8181';
            } else if (count > maxChars * 0.8) {
                charCountDisplay.style.color = '#ed8936';
                resume.style.borderColor = '#ed8936';
            } else {
                charCountDisplay.style.color = '#00a859';
                resume.style.borderColor = '#e2e8f0';
            }
        }
        
        resume.addEventListener('input', updateCharCount);
        updateCharCount();

        // === Upload de fichier 3D ===
        const fileInput = document.getElementById('lien_pdf');
        const fileUpload = document.getElementById('fileUpload');
        const fileName = document.getElementById('fileName');
        const fileNameText = document.getElementById('fileNameText');
        const fileSize = document.getElementById('fileSize');

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérification du type
                if (file.type !== 'application/pdf') {
                    alert('⚠️ Seuls les fichiers PDF sont autorisés');
                    this.value = '';
                    return;
                }
                
                // Vérification de la taille
                if (file.size > 5 * 1024 * 1024) {
                    alert('⚠️ Le fichier ne doit pas dépasser 5 MB');
                    this.value = '';
                    return;
                }
                
                // Affichage du nom
                fileNameText.textContent = file.name;
                fileSize.textContent = `(${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                fileName.style.display = 'block';
                fileUpload.style.borderColor = '#00a859';
                fileUpload.style.background = 'rgba(0, 168, 89, 0.04)';
                
                // Animation de succès
                fileUpload.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    fileUpload.style.transform = 'scale(1)';
                }, 300);
            }
        });

        // Effet drag & drop
        fileUpload.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#00a859';
            this.style.background = 'rgba(0, 168, 89, 0.08)';
            this.style.transform = 'scale(1.02)';
        });

        fileUpload.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e2e8f0';
            this.style.background = 'rgba(0, 168, 89, 0.02)';
            this.style.transform = 'scale(1)';
        });

        fileUpload.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e2e8f0';
            this.style.background = 'rgba(0, 168, 89, 0.02)';
            this.style.transform = 'scale(1)';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });

        // === Animation de sauvegarde ===
        const form = document.getElementById('publicationForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function(e) {
            // Vérifications finales
            const titre = document.getElementById('titre');
            const type = document.getElementById('type');
            const resume = document.getElementById('resume');
            const domaine = document.getElementById('domaine');
            
            if (!titre.value.trim()) {
                e.preventDefault();
                titre.focus();
                titre.style.borderColor = '#fc8181';
                titre.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                alert('⚠️ Veuillez saisir un titre');
                return;
            }
            
            if (!type.value) {
                e.preventDefault();
                type.focus();
                type.style.borderColor = '#fc8181';
                alert('⚠️ Veuillez sélectionner un type');
                return;
            }
            
            if (!domaine.value.trim()) {
                e.preventDefault();
                domaine.focus();
                domaine.style.borderColor = '#fc8181';
                alert('⚠️ Veuillez saisir un domaine');
                return;
            }
            
            if (!resume.value.trim()) {
                e.preventDefault();
                resume.focus();
                resume.style.borderColor = '#fc8181';
                resume.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                alert('⚠️ Veuillez saisir un résumé');
                return;
            }
            
            // Animation de chargement
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enregistrement en cours...';
            submitBtn.style.opacity = '0.8';
        });

        // === Reset des erreurs sur focus ===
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

        // === Effet 3D sur la carte ===
        const card = document.querySelector('.card-3d');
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

        // === Auto-dismiss des erreurs ===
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