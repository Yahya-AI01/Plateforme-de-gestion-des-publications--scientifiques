@extends('layouts.app')

@section('title', 'Nouvelle Publication - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE NOUVELLE PUBLICATION - STYLES 3D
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
        margin-left: auto;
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

    textarea.form-control-3d {
        resize: vertical;
        min-height: 140px;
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

    select.form-control-3d[multiple] {
        background-image: none;
        padding-right: 18px;
        min-height: 120px;
    }

    select.form-control-3d[multiple] option {
        padding: 8px 12px;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
        transition: all 0.2s ease;
    }

    select.form-control-3d[multiple] option:hover {
        background: rgba(0, 168, 89, 0.06);
    }

    select.form-control-3d[multiple] option:checked {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
    }

    /* ============================================
       UPLOAD DE FICHIER 3D
       ============================================ */
    .file-upload-3d {
        position: relative;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        padding: 24px 20px;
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
        font-size: 2.5rem;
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
        font-size: 0.9rem;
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
       INDICATEUR D'ÉTAPE
       ============================================ */
    .step-indicator {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-bottom: 24px;
        padding: 0 20px;
    }

    .step-dot {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        background: #e2e8f0;
        color: #a0aec0;
        position: relative;
    }

    .step-dot.active {
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.3);
        transform: scale(1.1);
    }

    .step-dot.completed {
        background: #48bb78;
        color: white;
    }

    .step-dot::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 100%;
        width: 20px;
        height: 2px;
        background: #e2e8f0;
        transform: translateY(-50%);
    }

    .step-dot:last-child::after {
        display: none;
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

        .step-dot {
            width: 30px;
            height: 30px;
            font-size: 0.7rem;
        }

        .step-dot::after {
            width: 14px;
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
        }

        .form-card-3d .card-header-3d h4 {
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
            padding: 12px 20px;
            font-size: 0.9rem;
            width: 100%;
        }

        .file-upload-3d {
            padding: 18px 16px;
        }

        .file-upload-3d i {
            font-size: 2rem;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 10px;
        }

        .step-indicator {
            gap: 8px;
        }

        .step-dot {
            width: 28px;
            height: 28px;
            font-size: 0.65rem;
        }

        .step-dot::after {
            width: 10px;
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
            padding: 10px 16px;
            font-size: 0.85rem;
        }

        .step-dot {
            width: 24px;
            height: 24px;
            font-size: 0.6rem;
        }

        .step-dot::after {
            width: 8px;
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

    /* ============================================
       SÉLECTEUR SELECT2 AMÉLIORÉ
       ============================================ */
    .select2-container--default .select2-selection--multiple {
        border: 2px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 4px 8px !important;
        min-height: 50px !important;
        transition: all 0.3s ease !important;
    }

    .select2-container--default .select2-selection--multiple:focus-within {
        border-color: #00a859 !important;
        box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1) !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: linear-gradient(135deg, #00a859, #008542) !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 4px 12px !important;
        color: white !important;
        font-weight: 500 !important;
        font-size: 0.8rem !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: white !important;
        opacity: 0.8 !important;
        margin-right: 6px !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        opacity: 1 !important;
        background: transparent !important;
    }

    .select2-container--default .select2-search--inline .select2-search__field {
        margin-top: 6px !important;
        font-size: 0.9rem !important;
    }

    .select2-dropdown {
        border: 2px solid #e2e8f0 !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08) !important;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: linear-gradient(135deg, #00a859, #008542) !important;
        color: white !important;
    }

    .select2-container--default .select2-results__option[aria-selected=true] {
        background: rgba(0, 168, 89, 0.08) !important;
        color: #00a859 !important;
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
                    <i class="fas fa-plus-circle"></i>
                    Ajouter une Nouvelle Publication
                </h2>
                <a href="{{ route('admin.publications.index') }}" class="btn-back-3d">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
            </div>

            <!-- Indicateur d'étape -->
            <div class="step-indicator fade-in-up" style="animation-delay: 0.08s;">
                <div class="step-dot active">1</div>
                <div class="step-dot">2</div>
                <div class="step-dot">3</div>
            </div>

            <!-- Formulaire 3D -->
            <div class="form-card-3d fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-header-3d">
                    <h4>
                        <i class="fas fa-pen-fancy"></i>
                        Informations de la publication
                        <span class="header-badge">
                            <i class="fas fa-asterisk" style="color: #fc8181; font-size: 0.5rem;"></i>
                            Champs obligatoires
                        </span>
                    </h4>
                </div>
                <div class="card-body-3d">
                    <form method="POST" action="{{ route('admin.publications.store') }}" enctype="multipart/form-data" id="publicationForm">
                        @csrf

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
                                   value="{{ old('titre') }}" 
                                   placeholder="Ex: Une nouvelle approche pour l'optimisation des réseaux neuronaux"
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
                                    <option value="">📂 Sélectionner un type</option>
                                    <option value="Article" {{ old('type') == 'Article' ? 'selected' : '' }}>📄 Article</option>
                                    <option value="Conférence" {{ old('type') == 'Conférence' ? 'selected' : '' }}>🎤 Conférence</option>
                                    <option value="Chapitre" {{ old('type') == 'Chapitre' ? 'selected' : '' }}>📖 Chapitre de livre</option>
                                    <option value="Thèse" {{ old('type') == 'Thèse' ? 'selected' : '' }}>🎓 Thèse</option>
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
                                       value="{{ old('annee', date('Y')) }}">
                                @error('annee')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Domaine et Auteur Principal -->
                        <div class="row">
                            <div class="col-md-6 form-group-3d">
                                <label for="domaine">
                                    <i class="fas fa-microscope"></i>
                                    Domaine
                                    <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control-3d @error('domaine') is-invalid @enderror" 
                                       name="domaine" 
                                       id="domaine"
                                       value="{{ old('domaine') }}" 
                                       placeholder="Ex: Intelligence Artificielle, Mathématiques, Biologie..."
                                       required>
                                @error('domaine')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 form-group-3d">
                                <label for="auteur_principal_id">
                                    <i class="fas fa-user-crown"></i>
                                    Auteur Principal
                                    <span class="required-star">*</span>
                                </label>
                                <select class="form-control-3d @error('auteur_principal_id') is-invalid @enderror" 
                                        name="auteur_principal_id" 
                                        id="auteur_principal_id" 
                                        required>
                                    <option value="">👤 Sélectionner un auteur</option>
                                    @foreach($professeurs as $professeur)
                                        <option value="{{ $professeur->id }}" {{ old('auteur_principal_id') == $professeur->id ? 'selected' : '' }}>
                                            {{ $professeur->prenom }} {{ $professeur->nom }} ({{ $professeur->grade }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('auteur_principal_id')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Co-auteurs -->
                        <div class="form-group-3d">
                            <label for="co_auteurs">
                                <i class="fas fa-users"></i>
                                Co-auteurs
                            </label>
                            <select class="form-control-3d" 
                                    name="co_auteurs[]" 
                                    id="co_auteurs" 
                                    multiple>
                                @foreach($professeurs as $professeur)
                                    <option value="{{ $professeur->id }}" {{ in_array($professeur->id, old('co_auteurs', [])) ? 'selected' : '' }}>
                                        {{ $professeur->prenom }} {{ $professeur->nom }} ({{ $professeur->grade }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="text-muted-3d">
                                <i class="fas fa-info-circle"></i>
                                Maintenez <kbd style="background: #e2e8f0; padding: 1px 8px; border-radius: 4px; font-size: 0.7rem;">Ctrl</kbd> (Cmd sur Mac) pour sélectionner plusieurs co-auteurs
                            </div>
                            @error('co_auteurs')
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
                                      rows="5" 
                                      placeholder="Résumez votre publication en quelques paragraphes..."
                                      required>{{ old('resume') }}</textarea>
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
                                <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem;">
                                    (Optionnel)
                                </span>
                            </label>
                            <div class="file-upload-3d" id="fileUpload">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Glissez-déposez votre fichier PDF ici ou cliquez pour parcourir</p>
                                <div class="file-name" id="fileName">
                                    <i class="fas fa-file-pdf me-1"></i>
                                    <span id="fileNameText"></span>
                                    <span class="file-size" id="fileSize"></span>
                                </div>
                                <input type="file" 
                                       class="form-control" 
                                       name="lien_pdf" 
                                       id="lien_pdf" 
                                       accept=".pdf">
                            </div>
                            <div class="text-muted-3d">
                                <i class="fas fa-info-circle"></i>
                                Format PDF uniquement, taille maximale 5 MB
                            </div>
                            @error('lien_pdf')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between mt-4" style="gap: 12px; flex-wrap: wrap;">
                            <button type="reset" class="btn-3d btn-3d-secondary" style="flex: 1; min-width: 140px;">
                                <i class="fas fa-redo"></i>
                                Réinitialiser
                            </button>
                            <button type="submit" class="btn-3d btn-3d-primary" id="submitBtn" style="flex: 2; min-width: 200px;">
                                <i class="fas fa-save"></i>
                                Enregistrer la publication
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============================================
        // INITIALISATION SELECT2
        // ============================================
        $('#co_auteurs').select2({
            placeholder: "Sélectionner les co-auteurs",
            allowClear: true,
            width: '100%',
            theme: 'default'
        });

        // ============================================
        // COMPTEUR DE CARACTÈRES
        // ============================================
        const resume = document.getElementById('resume');
        const charCountDisplay = document.getElementById('charCountDisplay');
        const charCount = document.getElementById('charCount');
        const maxChars = 5000;
        
        function updateCharCount() {
            const count = resume.value.length;
            charCountDisplay.textContent = count;
            charCount.textContent = count;
            
            if (count > maxChars) {
                charCountDisplay.style.color = '#fc8181';
                charCount.style.color = '#fc8181';
                resume.style.borderColor = '#fc8181';
            } else if (count > maxChars * 0.8) {
                charCountDisplay.style.color = '#ed8936';
                charCount.style.color = '#ed8936';
                resume.style.borderColor = '#ed8936';
            } else {
                charCountDisplay.style.color = '#00a859';
                charCount.style.color = '#00a859';
                resume.style.borderColor = '#e2e8f0';
            }
        }
        
        resume.addEventListener('input', updateCharCount);
        updateCharCount();

        // ============================================
        // UPLOAD DE FICHIER 3D
        // ============================================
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

        // ============================================
        // ANIMATION DE SOUMISSION
        // ============================================
        const form = document.getElementById('publicationForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function(e) {
            // Vérifications finales
            const titre = document.getElementById('titre');
            const type = document.getElementById('type');
            const domaine = document.getElementById('domaine');
            const resume = document.getElementById('resume');
            const auteur = document.getElementById('auteur_principal_id');
            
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
            
            if (!auteur.value) {
                e.preventDefault();
                auteur.focus();
                auteur.style.borderColor = '#fc8181';
                alert('⚠️ Veuillez sélectionner un auteur principal');
                return;
            }
            
            // Animation de chargement
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enregistrement en cours...';
            submitBtn.style.opacity = '0.8';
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
        // ANIMATION DES ÉTAPES
        // ============================================
        const steps = document.querySelectorAll('.step-dot');
        let currentStep = 0;
        
        // Marquer la première étape comme active
        steps.forEach((step, index) => {
            if (index === 0) {
                step.classList.add('active');
            }
        });

        // Avancer les étapes en fonction du remplissage du formulaire
        const inputs = document.querySelectorAll('.form-control-3d');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                const filled = document.querySelectorAll('.form-control-3d').length > 0;
                if (filled && currentStep < 2) {
                    currentStep++;
                    steps[currentStep].classList.add('active');
                    steps[currentStep - 1].classList.remove('active');
                    steps[currentStep - 1].classList.add('completed');
                }
            });
        });
    });
</script>
@endpush