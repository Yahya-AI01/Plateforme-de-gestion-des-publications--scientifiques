@extends('layouts.app')

@section('title', 'Inscription - EMSI Publications')

@push('styles')
<style>
    :root {
        --primary-color: #00a859;
        --primary-dark: #008542;
        --secondary-color: #6c757d;
        --light-bg: #f8f9fa;
        --shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        --border-radius: 24px;
        --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    /* === BACKGROUND 3D AVEC PARTICULES === */
    .register-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        perspective: 1200px;
        padding: 40px 20px;
    }

    /* Particules flottantes 3D */
    .particles-3d {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        overflow: hidden;
        z-index: 0;
    }

    .particle {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.15), rgba(0, 133, 66, 0.05));
        animation: particleFloat 20s ease-in-out infinite;
    }

    .particle:nth-child(1) {
        width: 300px;
        height: 300px;
        top: -100px;
        right: -100px;
        animation-delay: 0s;
    }

    .particle:nth-child(2) {
        width: 200px;
        height: 200px;
        bottom: -50px;
        left: -80px;
        animation-delay: -5s;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.1), rgba(0, 133, 66, 0.03));
    }

    .particle:nth-child(3) {
        width: 150px;
        height: 150px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: -10s;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.08), rgba(0, 133, 66, 0.02));
    }

    .particle:nth-child(4) {
        width: 100px;
        height: 100px;
        top: 20%;
        left: 10%;
        animation-delay: -3s;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.12), rgba(0, 133, 66, 0.04));
    }

    .particle:nth-child(5) {
        width: 180px;
        height: 180px;
        bottom: 20%;
        right: 10%;
        animation-delay: -7s;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.1), rgba(0, 133, 66, 0.03));
    }

    @keyframes particleFloat {
        0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        25% { transform: translate(40px, -30px) rotate(90deg) scale(1.1); }
        50% { transform: translate(-30px, 40px) rotate(180deg) scale(0.9); }
        75% { transform: translate(30px, -40px) rotate(270deg) scale(1.05); }
    }

    /* === CARTE 3D AVEC EFFET VERRE === */
    .register-card {
        position: relative;
        z-index: 1;
        border-radius: var(--border-radius);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 
            0 20px 60px rgba(0, 0, 0, 0.15),
            0 10px 20px rgba(0, 0, 0, 0.05),
            inset 0 1px 0 rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(20px);
        background: rgba(255, 255, 255, 0.88);
        transform: rotateX(2deg) rotateY(-2deg) translateZ(20px);
        transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        padding: 45px 40px;
    }

    .register-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.05) 0%, transparent 70%);
        pointer-events: none;
        transform: rotate(15deg);
        transition: all 0.6s ease;
    }

    .register-card:hover {
        transform: rotateX(0deg) rotateY(0deg) translateZ(40px);
        box-shadow: 
            0 30px 80px rgba(0, 0, 0, 0.2),
            0 15px 30px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }

    .register-card:hover::before {
        transform: rotate(0deg) scale(1.1);
    }

    /* Effet de brillance supérieure */
    .register-card::after {
        content: '';
        position: absolute;
        top: -2px;
        left: 20%;
        width: 60%;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
        border-radius: 50%;
        opacity: 0.6;
        animation: shimmerLine 3s ease-in-out infinite;
    }

    @keyframes shimmerLine {
        0%, 100% { transform: translateX(-50%); opacity: 0.3; }
        50% { transform: translateX(50%); opacity: 0.8; }
    }

    /* === LOGO 3D === */
    .logo-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 20px;
        perspective: 800px;
    }

    .logo-emsi {
        width: 100px;
        height: auto;
        filter: drop-shadow(0 8px 20px rgba(0, 168, 89, 0.2));
        transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: rotateY(0deg) translateZ(0);
    }

    .logo-wrapper:hover .logo-emsi {
        transform: rotateY(10deg) translateZ(20px) scale(1.05);
        filter: drop-shadow(0 12px 30px rgba(0, 168, 89, 0.3));
    }

    /* === TITRES AVEC EFFET 3D === */
    .form-title {
        color: #1a202c;
        font-weight: 800;
        font-size: 1.6rem;
        margin-bottom: 6px;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .form-subtitle {
        color: #718096;
        font-size: 0.95rem;
        font-weight: 400;
        margin-bottom: 25px;
        position: relative;
    }

    .form-subtitle::after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        border-radius: 4px;
        margin: 8px auto 0;
        animation: expandWidth 2s ease-in-out infinite;
    }

    @keyframes expandWidth {
        0%, 100% { width: 50px; opacity: 0.6; }
        50% { width: 80px; opacity: 1; }
    }

    /* === CHAMPS DE FORMULAIRE STRUCTURÉS === */
    .form-group-3d {
        margin-bottom: 18px;
        position: relative;
        width: 100%;
    }

    .form-group-3d label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 5px;
        font-size: 0.85rem;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-group-3d label i {
        color: var(--primary-color);
        font-size: 0.85rem;
    }

    .form-group-3d label .required-star {
        color: #fc8181;
        margin-left: 2px;
    }

    .input-group-3d {
        display: flex;
        align-items: stretch;
        width: 100%;
        transition: all 0.3s ease;
    }

    .input-group-3d .input-group-text {
        background: white;
        border: 2px solid #e2e8f0;
        border-right: none;
        border-radius: 12px 0 0 12px;
        padding: 10px 14px;
        color: #a0aec0;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
    }

    .input-group-3d .form-control {
        border: 2px solid #e2e8f0;
        border-left: none;
        border-radius: 0 12px 12px 0;
        padding: 10px 14px;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        color: #2d3748;
        height: auto;
        width: 100%;
        flex: 1;
    }

    .input-group-3d .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1);
        transform: translateX(2px);
        outline: none;
    }

    .input-group-3d .form-control:focus + .input-group-text {
        border-color: var(--primary-color);
    }

    .input-group-3d .form-control.is-invalid {
        border-color: #fc8181;
    }

    .input-group-3d .form-control.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(252, 129, 129, 0.15);
    }

    .password-toggle-3d {
        border: 2px solid #e2e8f0;
        border-left: none;
        border-radius: 0 12px 12px 0;
        padding: 10px 14px;
        background: white;
        color: #a0aec0;
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
    }

    .password-toggle-3d:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .input-group-3d:focus-within .password-toggle-3d {
        border-color: var(--primary-color);
    }

    /* CHAMPS SANS GROUPE (Code d'invitation) */
    .form-control-3d {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        color: #2d3748;
        width: 100%;
    }

    .form-control-3d:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(0, 168, 89, 0.1);
        transform: translateY(-2px);
        outline: none;
    }

    .form-control-3d.is-invalid {
        border-color: #fc8181;
    }

    .form-control-3d::placeholder {
        color: #a0aec0;
    }

    /* HELP TEXT */
    .help-text {
        font-size: 0.75rem;
        color: #a0aec0;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .help-text i {
        color: var(--primary-color);
        font-size: 0.7rem;
    }

    /* === STRENGTH INDICATOR === */
    .strength-indicator {
        display: none;
        align-items: center;
        gap: 8px;
        font-size: 0.75rem;
        color: #a0aec0;
        margin-top: 4px;
        padding: 2px 0;
    }

    .strength-indicator .strength-bar {
        display: flex;
        gap: 3px;
        flex: 1;
        max-width: 100px;
    }

    .strength-indicator .strength-bar span {
        flex: 1;
        height: 3px;
        background: #e2e8f0;
        border-radius: 2px;
        transition: background 0.3s ease;
    }

    .strength-indicator .strength-bar span.active {
        background: var(--primary-color);
    }

    .strength-indicator .strength-bar span.weak {
        background: #fc8181;
    }

    .strength-indicator .strength-bar span.medium {
        background: #ed8936;
    }

    .strength-indicator .strength-bar span.strong {
        background: #48bb78;
    }

    .strength-indicator .strength-bar span.very-strong {
        background: #38a169;
    }

    .strength-text {
        font-weight: 600;
        min-width: 60px;
        text-align: right;
        font-size: 0.75rem;
    }

    /* === CONFIRMATION FEEDBACK === */
    .confirm-feedback {
        font-size: 0.75rem;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .confirm-feedback i {
        font-size: 0.7rem;
    }

    /* === ALERTES 3D === */
    .alert-3d {
        border-radius: 14px;
        border: none;
        padding: 12px 18px;
        margin-bottom: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        backdrop-filter: blur(10px);
        animation: slideDown 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-3d.alert-danger {
        background: linear-gradient(135deg, #fff5f5, #fed7d7);
        border-left: 4px solid #fc8181;
        color: #c53030;
    }

    .alert-3d.alert-success {
        background: linear-gradient(135deg, #f0fff4, #c6f6d5);
        border-left: 4px solid #48bb78;
        color: #276749;
    }

    .alert-3d i {
        font-size: 1.1rem;
    }

    .alert-3d p {
        margin: 0;
    }

    @keyframes slideDown {
        0% { transform: translateY(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(0); opacity: 1; }
    }

    /* === BOUTON INSCRIPTION 3D === */
    .btn-register-3d {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        border: none;
        border-radius: 14px;
        padding: 14px 28px;
        font-size: 1rem;
        font-weight: 700;
        color: white;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0, 168, 89, 0.3);
        width: 100%;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 5px;
    }

    .btn-register-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 60%);
        transform: rotate(45deg) translateX(-100%);
        transition: all 0.6s ease;
    }

    .btn-register-3d:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 12px 40px rgba(0, 168, 89, 0.4);
        color: white;
    }

    .btn-register-3d:hover::before {
        transform: rotate(45deg) translateX(100%);
    }

    .btn-register-3d:active {
        transform: translateY(0) scale(0.98);
    }

    .btn-register-3d i {
        font-size: 1rem;
    }

    /* === LIEN DE CONNEXION 3D === */
    .login-link-3d {
        color: #4a5568;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        text-align: center;
        display: block;
        margin-top: 18px;
    }

    .login-link-3d a {
        color: var(--primary-color);
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
    }

    .login-link-3d a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary-color);
        transition: width 0.3s ease;
    }

    .login-link-3d a:hover::after {
        width: 100%;
    }

    .login-link-3d a:hover {
        color: var(--primary-dark);
    }

    /* === FOOTER === */
    .register-footer {
        margin-top: 25px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
        text-align: center;
    }

    .register-footer p {
        color: #a0aec0;
        font-size: 0.75rem;
        margin: 0;
    }

    .register-footer i {
        color: var(--primary-color);
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .register-card {
            margin: 20px;
            padding: 30px 22px;
            border-radius: 20px;
        }

        .form-title {
            font-size: 1.3rem;
        }

        .logo-emsi {
            width: 80px;
        }

        .btn-register-3d {
            padding: 12px 20px;
            font-size: 0.9rem;
        }

        .particle {
            display: none;
        }

        .input-group-3d .form-control,
        .input-group-3d .input-group-text,
        .password-toggle-3d,
        .form-control-3d {
            padding: 8px 12px;
            font-size: 0.85rem;
        }

        .input-group-3d .input-group-text,
        .password-toggle-3d {
            min-width: 38px;
        }

        .form-group-3d {
            margin-bottom: 14px;
        }

        .strength-indicator .strength-bar {
            max-width: 80px;
        }
    }

    @media (max-width: 480px) {
        .register-card {
            padding: 18px 14px;
            margin: 10px;
        }

        .form-title {
            font-size: 1.1rem;
        }

        .form-subtitle {
            font-size: 0.8rem;
        }

        .btn-register-3d {
            padding: 10px 16px;
            font-size: 0.85rem;
        }

        .input-group-3d .form-control,
        .input-group-3d .input-group-text,
        .password-toggle-3d,
        .form-control-3d {
            padding: 6px 10px;
            font-size: 0.8rem;
        }

        .input-group-3d .input-group-text,
        .password-toggle-3d {
            min-width: 34px;
        }

        .strength-indicator {
            flex-wrap: wrap;
            gap: 4px;
        }

        .strength-indicator .strength-bar {
            max-width: 60px;
        }
    }

    /* Animation de chargement du bouton */
    .btn-register-3d.loading {
        pointer-events: none;
        opacity: 0.8;
    }

    .btn-register-3d.loading::before {
        content: '';
        width: 18px;
        height: 18px;
        border: 3px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        display: inline-block;
        margin-right: 8px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>
@endpush

@section('content')
<div class="register-container">
    <!-- Particules 3D flottantes -->
    <div class="particles-3d">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <!-- Carte 3D avec effet verre -->
                <div class="register-card">
                    <!-- Logo -->
                    <div class="text-center">
                        <div class="logo-wrapper">
                            <img src="{{ asset('images/logo_emsi.png') }}" alt="EMSI" class="logo-emsi">
                        </div>
                        <h1 class="form-title">
                            <i class="fas fa-user-plus me-2" style="-webkit-text-fill-color: initial; color: var(--primary-color);"></i>
                            Inscription Professeur
                        </h1>
                        <p class="form-subtitle">Créez votre compte avec un code d'invitation</p>
                    </div>

                    <!-- Messages d'erreur/succès 3D -->
                    @if($errors->any())
                        <div class="alert-3d alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                @foreach($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert-3d alert-success">
                            <i class="fas fa-check-circle"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <!-- Formulaire d'inscription -->
                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <!-- Code d'invitation -->
                        <div class="form-group-3d">
                            <label for="code">
                                <i class="fas fa-key"></i>
                                Code d'invitation
                                <span class="required-star">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control-3d @error('code') is-invalid @enderror" 
                                   id="code"
                                   name="code" 
                                   placeholder="Code fourni par l'administration" 
                                   value="{{ old('code') }}" 
                                   required>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i>
                                Code temporaire : <strong class="text-primary">INVITATION2024</strong>
                            </div>
                            @error('code')
                                <small class="text-danger mt-1 d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </small>
                            @enderror
                        </div>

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
                                       placeholder="Votre nom"
                                       required>
                                @error('nom')
                                    <small class="text-danger mt-1 d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </small>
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
                                       placeholder="Votre prénom"
                                       required>
                                @error('prenom')
                                    <small class="text-danger mt-1 d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </small>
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
                            <div class="input-group-3d">
                                <span class="input-group-text">
                                    <i class="fas fa-at"></i>
                                </span>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email"
                                       name="email" 
                                       placeholder="ex: nom.prenom@emsi.ma" 
                                       value="{{ old('email') }}" 
                                       required>
                            </div>
                            @error('email')
                                <small class="text-danger mt-1 d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <!-- Mot de passe -->
                        <div class="form-group-3d">
                            <label for="password">
                                <i class="fas fa-lock"></i>
                                Mot de passe
                                <span class="required-star">*</span>
                            </label>
                            <div class="input-group-3d">
                                <span class="input-group-text">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password"
                                       name="password" 
                                       placeholder="Minimum 8 caractères"
                                       required>
                                <button class="password-toggle-3d" type="button" id="togglePasswordRegister">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="help-text">
                                <i class="fas fa-info-circle"></i>
                                Minimum 8 caractères, dont une majuscule, une minuscule et un chiffre
                            </div>
                            @error('password')
                                <small class="text-danger mt-1 d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <!-- Indicateur de force du mot de passe -->
                        <div class="strength-indicator" id="strengthIndicator">
                            <span>Force :</span>
                            <div class="strength-bar">
                                <span id="bar1"></span>
                                <span id="bar2"></span>
                                <span id="bar3"></span>
                                <span id="bar4"></span>
                                <span id="bar5"></span>
                            </div>
                            <span class="strength-text" id="strengthText">-</span>
                        </div>

                        <!-- Confirmation mot de passe -->
                        <div class="form-group-3d">
                            <label for="password_confirmation">
                                <i class="fas fa-check-circle"></i>
                                Confirmer le mot de passe
                                <span class="required-star">*</span>
                            </label>
                            <div class="input-group-3d">
                                <span class="input-group-text">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_confirmation"
                                       name="password_confirmation" 
                                       placeholder="Confirmez votre mot de passe"
                                       required>
                                <button class="password-toggle-3d" type="button" id="togglePasswordConfirm">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <!-- Feedback de confirmation -->
                            <div class="confirm-feedback" id="confirmFeedback">
                                <i class="fas fa-info-circle" style="color: #a0aec0;"></i>
                                <span style="color: #a0aec0;">Les mots de passe doivent correspondre</span>
                            </div>
                        </div>

                        <!-- Bouton d'inscription -->
                        <button type="submit" class="btn-register-3d" id="registerBtn">
                            <i class="fas fa-user-plus"></i>
                            S'inscrire
                        </button>
                    </form>

                    <!-- Lien de connexion -->
                    <p class="login-link-3d">
                        Déjà inscrit ?
                        <a href="{{ route('login') }}">
                            Connectez-vous ici
                            <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </p>

                    <!-- Footer -->
                    <div class="register-footer">
                        <p>
                            <i class="fas fa-shield-alt me-1"></i>
                            Plateforme sécurisée - Laboratoire de Recherche EMSI
                        </p>
                        <p class="mt-1" style="font-size:0.65rem;">
                            © {{ date('Y') }} - Tous droits réservés
                        </p>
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
        // === Afficher/Masquer le mot de passe (Inscription) ===
        const togglePasswordRegister = document.getElementById('togglePasswordRegister');
        const passwordInput = document.getElementById('password');
        
        togglePasswordRegister.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });

        // === Afficher/Masquer le mot de passe (Confirmation) ===
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        
        togglePasswordConfirm.addEventListener('click', function() {
            const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });

        // === Animation de chargement du formulaire ===
        const registerForm = document.getElementById('registerForm');
        const registerBtn = document.getElementById('registerBtn');

        registerForm.addEventListener('submit', function(e) {
            // Vérification finale
            const password = passwordInput.value;
            const confirm = passwordConfirmInput.value;
            
            if (password !== confirm) {
                e.preventDefault();
                passwordConfirmInput.focus();
                passwordConfirmInput.style.borderColor = '#fc8181';
                document.getElementById('confirmFeedback').innerHTML = 
                    '<i class="fas fa-times-circle" style="color: #fc8181;"></i> ' +
                    '<span style="color: #fc8181;">Les mots de passe ne correspondent pas</span>';
                return;
            }
            
            registerBtn.disabled = true;
            registerBtn.classList.add('loading');
            registerBtn.innerHTML = 'Inscription en cours...';
        });

        // === Effet de survol 3D sur la carte ===
        const registerCard = document.querySelector('.register-card');
        registerCard.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 20;
            const rotateY = (centerX - x) / 20;
            
            this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(40px)`;
        });

        registerCard.addEventListener('mouseleave', function() {
            this.style.transform = 'rotateX(0deg) rotateY(0deg) translateZ(0px)';
        });

        // === Effet de parallaxe sur les particules ===
        document.addEventListener('mousemove', function(e) {
            const particles = document.querySelectorAll('.particle');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            particles.forEach((particle, index) => {
                const speed = 10 + (index * 5);
                const moveX = (x - 0.5) * speed;
                const moveY = (y - 0.5) * speed;
                particle.style.transform = `translate(${moveX}px, ${moveY}px)`;
            });
        });

        // === INDICATEUR DE FORCE DU MOT DE PASSE ===
        const strengthIndicator = document.getElementById('strengthIndicator');
        const strengthText = document.getElementById('strengthText');
        const bars = [
            document.getElementById('bar1'),
            document.getElementById('bar2'),
            document.getElementById('bar3'),
            document.getElementById('bar4'),
            document.getElementById('bar5')
        ];

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (!password) {
                strengthIndicator.style.display = 'none';
                return;
            }
            
            strengthIndicator.style.display = 'flex';
            
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            const strengths = ['Très faible', 'Faible', 'Moyen', 'Fort', 'Très fort', 'Excellent'];
            const colors = ['#fc8181', '#fc8181', '#ed8936', '#48bb78', '#38a169', '#2f855a'];
            const barColors = ['weak', 'weak', 'medium', 'strong', 'very-strong', 'very-strong'];
            
            const index = Math.min(strength, 5);
            strengthText.textContent = strengths[index];
            strengthText.style.color = colors[index];
            
            bars.forEach((bar, i) => {
                bar.className = '';
                if (i < strength) {
                    bar.classList.add('active');
                    bar.classList.add(barColors[index]);
                }
            });
        });

        // === VALIDATION DE LA CONFIRMATION EN TEMPS RÉEL ===
        const confirmFeedback = document.getElementById('confirmFeedback');

        passwordConfirmInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirm = this.value;
            
            if (!confirm) {
                confirmFeedback.innerHTML = 
                    '<i class="fas fa-info-circle" style="color: #a0aec0;"></i> ' +
                    '<span style="color: #a0aec0;">Les mots de passe doivent correspondre</span>';
                this.style.borderColor = '#e2e8f0';
                return;
            }
            
            if (password === confirm) {
                confirmFeedback.innerHTML = 
                    '<i class="fas fa-check-circle" style="color: #48bb78;"></i> ' +
                    '<span style="color: #48bb78;">Les mots de passe correspondent</span>';
                this.style.borderColor = '#48bb78';
            } else {
                confirmFeedback.innerHTML = 
                    '<i class="fas fa-times-circle" style="color: #fc8181;"></i> ' +
                    '<span style="color: #fc8181;">Les mots de passe ne correspondent pas</span>';
                this.style.borderColor = '#fc8181';
            }
        });
    });
</script>
@endpush