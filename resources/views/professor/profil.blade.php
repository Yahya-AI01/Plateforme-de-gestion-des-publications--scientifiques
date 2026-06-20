@extends('layouts.app')

@section('title', 'Mon Profil - EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE PROFIL - STYLES 3D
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
       CARTE DE PROFIL 3D
       ============================================ */
    .profile-card-3d {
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
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.1);
    }

    .profile-card-3d .card-body-3d {
        padding: 28px 24px;
        position: relative;
        z-index: 1;
    }

    /* Avatar 3D */
    .avatar-3d {
        position: relative;
        display: inline-block;
        perspective: 800px;
    }

    .avatar-3d img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(0, 168, 89, 0.15);
        box-shadow: 0 8px 30px rgba(0, 168, 89, 0.15);
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: rotateY(0deg) translateZ(0);
    }

    .avatar-3d:hover img {
        transform: rotateY(10deg) translateZ(20px) scale(1.05);
        border-color: #00a859;
        box-shadow: 0 12px 40px rgba(0, 168, 89, 0.25);
    }

    .avatar-3d .online-badge {
        position: absolute;
        bottom: 8px;
        right: 8px;
        width: 18px;
        height: 18px;
        background: #48bb78;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 10px rgba(72, 187, 120, 0.3);
        animation: pulseDot 2s ease-in-out infinite;
    }

    @keyframes pulseDot {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.3); opacity: 0.7; }
    }

    .avatar-3d .upload-overlay {
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(135deg, #00a859, #008542);
        color: white;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.3);
        white-space: nowrap;
        opacity: 0;
        transform: translateX(-50%) translateY(10px);
    }

    .avatar-3d:hover .upload-overlay {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    .avatar-3d .upload-overlay:hover {
        transform: translateX(-50%) scale(1.05);
        box-shadow: 0 8px 25px rgba(0, 168, 89, 0.4);
    }

    /* ============================================
       STATS PROFIL 3D
       ============================================ */
    .stat-box-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.04), rgba(0, 133, 66, 0.02));
        border-radius: 12px;
        padding: 12px 16px;
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 168, 89, 0.06);
    }

    .stat-box-3d:hover {
        transform: translateY(-3px) translateZ(10px);
        border-color: rgba(0, 168, 89, 0.15);
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.05);
    }

    .stat-box-3d .stat-number {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #00a859, #008542);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
    }

    .stat-box-3d .stat-label {
        color: #718096;
        font-size: 0.8rem;
        font-weight: 500;
        margin: 0;
    }

    /* ============================================
       CHAMPS DE FORMULAIRE 3D
       ============================================ */
    .form-group-3d {
        margin-bottom: 20px;
        position: relative;
    }

    .form-group-3d label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 6px;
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
        padding: 11px 18px;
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

    /* ============================================
       SECTION MOT DE PASSE 3D
       ============================================ */
    .password-section-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 16px;
        padding: 20px 24px;
        transition: all 0.3s ease;
    }

    .password-section-3d:hover {
        border-color: rgba(0, 168, 89, 0.12);
        box-shadow: 0 4px 15px rgba(0, 168, 89, 0.04);
    }

    .password-section-3d h6 {
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .password-section-3d h6 i {
        color: #00a859;
    }

    /* ============================================
       INFORMATIONS COMPLÉMENTAIRES 3D
       ============================================ */
    .info-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 168, 89, 0.06);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        transform: translateZ(0);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .info-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .info-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 16px 24px;
    }

    .info-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-card-3d .card-header-3d h5 i {
        color: #00a859;
    }

    .info-card-3d .card-body-3d {
        padding: 20px 24px;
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
       INPUT GROUP 3D
       ============================================ */
    .input-group-3d .input-group-text {
        background: white;
        border: 2px solid #e2e8f0;
        border-right: none;
        border-radius: 12px 0 0 12px;
        padding: 11px 16px;
        color: #00a859;
        transition: all 0.3s ease;
    }

    .input-group-3d .form-control {
        border: 2px solid #e2e8f0;
        border-left: none;
        border-radius: 0 12px 12px 0;
        padding: 11px 16px;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        color: #2d3748;
    }

    .input-group-3d .form-control:focus {
        border-color: #00a859;
        box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1);
        transform: translateX(2px);
        outline: none;
    }

    .input-group-3d:focus-within .input-group-text {
        border-color: #00a859;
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

        .profile-card-3d .card-body-3d {
            padding: 20px 16px;
        }

        .avatar-3d img {
            width: 120px;
            height: 120px;
        }

        .stat-box-3d .stat-number {
            font-size: 1.4rem;
        }

        .form-control-3d {
            padding: 10px 14px;
            font-size: 0.9rem;
        }

        .btn-3d {
            padding: 10px 20px;
            font-size: 0.9rem;
        }

        .info-card-3d .card-body-3d {
            padding: 16px 18px;
        }

        .password-section-3d {
            padding: 16px 18px;
        }
    }

    @media (max-width: 480px) {
        .header-3d .navbar-brand {
            font-size: 0.9rem;
        }

        .header-3d .navbar-brand i {
            padding: 6px 10px;
            font-size: 0.9rem;
        }

        .avatar-3d img {
            width: 100px;
            height: 100px;
        }

        .stat-box-3d .stat-number {
            font-size: 1.2rem;
        }

        .stat-box-3d .stat-label {
            font-size: 0.7rem;
        }

        .btn-3d {
            padding: 8px 16px;
            font-size: 0.85rem;
        }
    }

    /* Animation d'entrée */
    @keyframes slideInLeft {
        0% { transform: translateX(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    @keyframes slideInRight {
        0% { transform: translateX(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateX(0) translateZ(0); opacity: 1; }
    }

    @keyframes fadeInUp {
        0% { transform: translateY(30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    .slide-in-left {
        animation: slideInLeft 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .slide-in-right {
        animation: slideInRight 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards 0.1s;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards 0.2s;
        opacity: 0;
    }
</style>
@endpush

@section('content')
<div class="container mt-4" style="perspective: 1200px;">
    
    <!-- En-tête 3D -->
    <div class="header-3d slide-in-left">
        <a class="navbar-brand" href="{{ route('professor.dashboard') }}">
            <i class="fas fa-arrow-left"></i>
            <span>Mon Profil</span>
            <span style="
                font-weight: 300;
                font-size: 0.7rem;
                background: rgba(255,255,255,0.15);
                padding: 2px 12px;
                border-radius: 50px;
                margin-left: 8px;
            ">
                <i class="fas fa-user-edit me-1"></i>Édition
            </span>
        </a>
    </div>

    <div class="row">
        <!-- ============================================
             COLONNE GAUCHE - PROFIL 3D
             ============================================ -->
        <div class="col-md-4 slide-in-left">
            <div class="profile-card-3d">
                <div class="card-body-3d text-center">
                    <!-- Avatar 3D -->
                    <div class="avatar-3d">
                        <img src="{{ $professor->photo ? asset('storage/' . $professor->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($professor->prenom . '+' . $professor->nom) . '&size=150&background=00a859&color=fff&font-size=0.5' }}" 
                             alt="Photo de profil">
                        <span class="online-badge"></span>
                        
                        <form method="POST" action="{{ route('professor.profile.update') }}" enctype="multipart/form-data" id="photoForm">
                            @csrf
                            @method('PUT')
                            <input type="file" class="form-control" name="photo" 
                                   accept="image/*" id="photoInput" style="display: none;">
                            <label class="upload-overlay" onclick="document.getElementById('photoInput').click()">
                                <i class="fas fa-camera me-1"></i>Changer photo
                            </label>
                        </form>
                    </div>

                    <h4 class="mt-3 mb-1" style="font-weight: 700; color: #1a202c;">
                        {{ $professor->grade }}. {{ $professor->prenom }} {{ $professor->nom }}
                    </h4>
                    <p style="color: #718096; font-size: 0.9rem;">
                        @if($professor->equipe)
                            <i class="fas fa-users me-1" style="color: #00a859;"></i>
                            Équipe {{ $professor->equipe->nom_equipe }}
                        @else
                            <i class="fas fa-info-circle me-1" style="color: #ed8936;"></i>
                            Aucune équipe
                        @endif
                    </p>
                    
                    <!-- Stats du profil -->
                    <div class="row mt-4 g-2">
                        <div class="col-6">
                            <div class="stat-box-3d">
                                <div class="stat-number">{{ $stats['publications'] ?? 0 }}</div>
                                <p class="stat-label"><i class="fas fa-file-alt me-1"></i>Publications</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box-3d">
                                <div class="stat-number">{{ $stats['coPublications'] ?? 0 }}</div>
                                <p class="stat-label"><i class="fas fa-users me-1"></i>Co-publications</p>
                            </div>
                        </div>
                    </div>

                    <!-- Badge de statut -->
                    <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(0,168,89,0.06);">
                        <span style="
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            background: rgba(72, 187, 120, 0.1);
                            color: #276749;
                            padding: 4px 16px;
                            border-radius: 50px;
                            font-size: 0.75rem;
                            font-weight: 600;
                        ">
                            <i class="fas fa-circle" style="color: #48bb78; font-size: 0.4rem;"></i>
                            Compte actif
                        </span>
                        <span style="
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            background: rgba(0, 168, 89, 0.06);
                            color: #00a859;
                            padding: 4px 16px;
                            border-radius: 50px;
                            font-size: 0.75rem;
                            font-weight: 600;
                            margin-left: 6px;
                        ">
                            <i class="fas fa-calendar-check me-1"></i>
                            Membre depuis {{ $professor->created_at->format('Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================
             COLONNE DROITE - FORMULAIRE 3D
             ============================================ -->
        <div class="col-md-8 slide-in-right">
            
            <!-- Carte Informations Personnelles -->
            <div class="profile-card-3d fade-in-up">
                <div class="card-body-3d">
                    <h5 style="font-weight: 700; color: #1a202c; margin-bottom: 20px;">
                        <i class="fas fa-id-card" style="color: #00a859;"></i>
                        Informations Personnelles
                    </h5>
                    
                    <form method="POST" action="{{ route('professor.profile.update') }}" id="profilForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 form-group-3d">
                                <label for="nom">
                                    <i class="fas fa-user"></i>
                                    Nom
                                    <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control-3d @error('nom') is-invalid @enderror" 
                                       name="nom" 
                                       id="nom"
                                       value="{{ old('nom', $professor->nom) }}" 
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
                                       name="prenom" 
                                       id="prenom"
                                       value="{{ old('prenom', $professor->prenom) }}" 
                                       required>
                                @error('prenom')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-group-3d">
                            <label for="email">
                                <i class="fas fa-envelope"></i>
                                Email institutionnel
                                <span class="required-star">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control-3d @error('email') is-invalid @enderror" 
                                   name="email" 
                                   id="email"
                                   value="{{ old('email', $professor->email) }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 form-group-3d">
                                <label for="grade">
                                    <i class="fas fa-graduation-cap"></i>
                                    Grade
                                    <span class="required-star">*</span>
                                </label>
                                <select class="form-control-3d @error('grade') is-invalid @enderror" 
                                        name="grade" 
                                        id="grade" 
                                        required>
                                    <option value="Doctorant" {{ old('grade', $professor->grade) == 'Doctorant' ? 'selected' : '' }}>🎓 Doctorant</option>
                                    <option value="Docteur" {{ old('grade', $professor->grade) == 'Docteur' ? 'selected' : '' }}>👨‍🔬 Docteur</option>
                                </select>
                                @error('grade')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 form-group-3d">
                                <label for="equipe_id">
                                    <i class="fas fa-users"></i>
                                    Équipe
                                </label>
                                <select class="form-control-3d @error('equipe_id') is-invalid @enderror" 
                                        name="equipe_id" 
                                        id="equipe_id">
                                    <option value="">Aucune équipe</option>
                                    @foreach($equipes as $equipe)
                                        <option value="{{ $equipe->id }}" 
                                            {{ old('equipe_id', $professor->equipe_id) == $equipe->id ? 'selected' : '' }}>
                                            {{ $equipe->nom_equipe }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('equipe_id')
                                    <div class="invalid-feedback-3d">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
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
                                   value="{{ old('domaine', $professor->domaine) }}" 
                                   placeholder="Ex: Intelligence Artificielle, Mathématiques..."
                                   required>
                            @error('domaine')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <!-- Section mot de passe -->
                        <div class="password-section-3d mt-4">
                            <h6>
                                <i class="fas fa-lock"></i>
                                Changer le mot de passe
                                <span style="font-weight: 400; color: #a0aec0; font-size: 0.75rem; margin-left: auto;">
                                    <i class="fas fa-info-circle"></i> Laisser vide pour ne pas modifier
                                </span>
                            </h6>
                            <div class="row mt-3">
                                <div class="col-md-6 form-group-3d">
                                    <label for="password">
                                        <i class="fas fa-key"></i>
                                        Nouveau mot de passe
                                    </label>
                                    <input type="password" 
                                           class="form-control-3d @error('password') is-invalid @enderror" 
                                           name="password" 
                                           id="password"
                                           placeholder="Minimum 8 caractères">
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
                                    </label>
                                    <input type="password" 
                                           class="form-control-3d" 
                                           name="password_confirmation" 
                                           id="password_confirmation"
                                           placeholder="Confirmez le nouveau mot de passe">
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn-3d btn-3d-primary" id="saveBtn">
                                <i class="fas fa-save"></i>
                                Enregistrer les modifications
                            </button>
                            <button type="reset" class="btn-3d btn-3d-secondary">
                                <i class="fas fa-redo"></i>
                                Réinitialiser
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Informations complémentaires -->
            <div class="info-card-3d mt-4 fade-in-up">
                <div class="card-header-3d">
                    <h5>
                        <i class="fas fa-file-alt"></i>
                        Informations complémentaires
                    </h5>
                </div>
                <div class="card-body-3d">
                    <div class="form-group-3d">
                        <label for="bio">
                            <i class="fas fa-align-left"></i>
                            Biographie académique
                        </label>
                        <textarea class="form-control-3d" 
                                  id="bio"
                                  rows="3" 
                                  placeholder="Votre parcours académique, vos recherches, vos domaines d'expertise...">{{ old('bio', $professor->bio ?? '') }}</textarea>
                    </div>

                    <div class="form-group-3d">
                        <label for="cv">
                            <i class="fas fa-file-pdf"></i>
                            CV (PDF)
                        </label>
                        <div style="
                            border: 2px dashed #e2e8f0;
                            border-radius: 12px;
                            padding: 20px;
                            text-align: center;
                            transition: all 0.3s ease;
                            cursor: pointer;
                        "
                        onmouseover="this.style.borderColor='#00a859'; this.style.background='rgba(0,168,89,0.02)'"
                        onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='transparent'">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #00a859;"></i>
                            <p style="color: #718096; margin: 8px 0 0; font-size: 0.9rem;">
                                Glissez-déposez votre CV ici ou cliquez pour parcourir
                            </p>
                            <input type="file" class="form-control" accept=".pdf" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
                        </div>
                        <small class="text-muted" style="margin-top: 6px; display: block;">
                            <i class="fas fa-info-circle" style="color: #00a859;"></i> Format PDF uniquement
                        </small>
                    </div>

                    <div class="form-group-3d">
                        <label>
                            <i class="fas fa-link"></i>
                            Liens externes
                        </label>
                        <div class="input-group-3d mb-2">
                            <span class="input-group-text"><i class="fab fa-google-scholar"></i></span>
                            <input type="url" class="form-control" placeholder="Lien Google Scholar">
                        </div>
                        <div class="input-group-3d mb-2">
                            <span class="input-group-text"><i class="fab fa-researchgate"></i></span>
                            <input type="url" class="form-control" placeholder="Lien ResearchGate">
                        </div>
                        <div class="input-group-3d">
                            <span class="input-group-text"><i class="fab fa-linkedin"></i></span>
                            <input type="url" class="form-control" placeholder="Lien LinkedIn">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn-3d btn-3d-primary" style="width: auto; padding: 10px 24px;">
                            <i class="fas fa-save"></i>
                            Sauvegarder
                        </button>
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
        // === Upload de photo avec aperçu ===
        const photoInput = document.getElementById('photoInput');
        const avatarImg = document.querySelector('.avatar-3d img');
        
        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                // Vérification de la taille
                if (file.size > 5 * 1024 * 1024) {
                    alert('⚠️ La taille de l\'image ne doit pas dépasser 5 MB');
                    this.value = '';
                    return;
                }
                
                // Aperçu
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarImg.src = e.target.result;
                    // Animation de transition
                    avatarImg.style.transition = 'all 0.5s ease';
                    avatarImg.style.transform = 'scale(0.9)';
                    setTimeout(() => {
                        avatarImg.style.transform = 'scale(1)';
                    }, 100);
                };
                reader.readAsDataURL(file);
                
                // Soumission automatique
                document.getElementById('photoForm').submit();
            } else {
                alert('⚠️ Veuillez sélectionner une image valide');
                this.value = '';
            }
        });

        // === Validation du formulaire principal ===
        const profilForm = document.getElementById('profilForm');
        const saveBtn = document.getElementById('saveBtn');
        
        profilForm.addEventListener('submit', function(e) {
            // Vérification des champs obligatoires
            const nom = document.getElementById('nom');
            const prenom = document.getElementById('prenom');
            const email = document.getElementById('email');
            const domaine = document.getElementById('domaine');
            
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
            
            if (!domaine.value.trim()) {
                domaine.style.borderColor = '#fc8181';
                domaine.style.boxShadow = '0 0 0 4px rgba(252, 129, 129, 0.1)';
                hasError = true;
            }
            
            if (hasError) {
                e.preventDefault();
                alert('⚠️ Veuillez remplir tous les champs obligatoires (*)');
                return;
            }
            
            // Animation de sauvegarde
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enregistrement...';
            saveBtn.style.opacity = '0.8';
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

        // === Effet de parallaxe sur l'avatar ===
        const avatar = document.querySelector('.avatar-3d');
        avatar.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 15;
            const rotateY = (centerX - x) / 15;
            
            const img = this.querySelector('img');
            img.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(20px) scale(1.05)`;
        });
        
        avatar.addEventListener('mouseleave', function() {
            const img = this.querySelector('img');
            img.style.transform = 'rotateY(0deg) rotateX(0deg) translateZ(0) scale(1)';
        });

        // === Auto-dismiss des messages d'erreur ===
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