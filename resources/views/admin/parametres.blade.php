@extends('layouts.app')

@section('title', 'Paramètres - Admin EMSI')

@push('styles')
<style>
    /* ============================================
       PAGE PARAMÈTRES - STYLES 3D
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

    @keyframes spinSlow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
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

    .header-actions-3d .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(72, 187, 120, 0.1);
        color: #276749;
        border: 1px solid rgba(72, 187, 120, 0.15);
    }

    .header-actions-3d .status-badge i {
        font-size: 0.5rem;
        animation: pulseDot 2s ease-in-out infinite;
    }

    @keyframes pulseDot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    /* ============================================
       CARTES 3D
       ============================================ */
    .settings-card-3d {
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

    .settings-card-3d:hover {
        transform: translateY(-3px) translateZ(15px);
        box-shadow: 0 20px 60px rgba(0, 168, 89, 0.06);
    }

    .settings-card-3d .card-header-3d {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.03), rgba(0, 133, 66, 0.01));
        border-bottom: 2px solid rgba(0, 168, 89, 0.06);
        padding: 14px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .settings-card-3d .card-header-3d h5 {
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
    }

    .settings-card-3d .card-header-3d h5 i {
        color: #00a859;
    }

    .settings-card-3d .card-header-3d .header-badge {
        font-size: 0.6rem;
        font-weight: 600;
        color: #00a859;
        background: rgba(0, 168, 89, 0.08);
        padding: 2px 12px;
        border-radius: 50px;
    }

    .settings-card-3d .card-body-3d {
        padding: 20px 22px;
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
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group-3d label i {
        color: #00a859;
        font-size: 0.85rem;
    }

    .form-control-3d {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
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

    .form-control-3d:disabled {
        background: #f7fafc;
        cursor: not-allowed;
        opacity: 0.7;
    }

    select.form-control-3d {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2300a859' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 12px;
        padding-right: 45px;
        cursor: pointer;
    }

    select.form-control-3d:disabled {
        cursor: not-allowed;
    }

    .help-text-3d {
        font-size: 0.75rem;
        color: #a0aec0;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .help-text-3d i {
        color: #00a859;
        font-size: 0.7rem;
    }

    /* ============================================
       BOUTON 3D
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
        box-shadow: 0 4px 20px rgba(0, 168, 89, 0.25);
    }

    .btn-3d-primary:hover {
        box-shadow: 0 8px 35px rgba(0, 168, 89, 0.35);
        color: white;
    }

    .btn-3d-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }

    .btn-3d-primary:disabled::before {
        display: none;
    }

    /* ============================================
       ALERTE 3D
       ============================================ */
    .alert-3d-info {
        background: linear-gradient(135deg, #ebf8ff, #bee3f8);
        border: none;
        border-left: 4px solid #4299e1;
        border-radius: 12px;
        padding: 14px 18px;
        color: #2a69ac;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .alert-3d-info i {
        font-size: 1.2rem;
        margin-top: 2px;
    }

    /* ============================================
       LISTE DE SÉCURITÉ 3D
       ============================================ */
    .security-list-3d {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .security-list-3d li {
        padding: 8px 0;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
        transition: all 0.3s ease;
    }

    .security-list-3d li:last-child {
        border-bottom: none;
    }

    .security-list-3d li:hover {
        transform: translateX(5px);
    }

    .security-list-3d li i {
        color: #48bb78;
        font-size: 1rem;
        width: 20px;
        text-align: center;
    }

    /* ============================================
       INFOS SYSTÈME 3D
       ============================================ */
    .info-item-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0, 168, 89, 0.04);
    }

    .info-item-3d:last-child {
        border-bottom: none;
    }

    .info-item-3d .info-label {
        color: #718096;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .info-item-3d .info-value {
        font-weight: 600;
        color: #1a202c;
        font-size: 0.85rem;
    }

    .info-item-3d .info-value .badge-3d {
        padding: 2px 12px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .badge-3d-primary {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
    }

    .badge-3d-success {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .badge-3d-warning {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
    }

    .badge-3d-secondary {
        background: linear-gradient(135deg, #718096, #4a5568);
        color: white;
    }

    /* ============================================
       BOUTONS MAINTENANCE 3D
       ============================================ */
    .btn-maintenance-3d {
        border: none;
        border-radius: 10px;
        padding: 10px 16px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        margin-bottom: 8px;
    }

    .btn-maintenance-3d:hover {
        transform: translateY(-2px) translateZ(10px) scale(1.02);
    }

    .btn-maintenance-3d:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none !important;
    }

    .btn-maintenance-3d.outline-primary {
        background: transparent;
        color: #4299e1;
        border: 2px solid #4299e1;
    }

    .btn-maintenance-3d.outline-primary:hover {
        background: rgba(66, 153, 225, 0.08);
    }

    .btn-maintenance-3d.outline-warning {
        background: transparent;
        color: #ed8936;
        border: 2px solid #ed8936;
    }

    .btn-maintenance-3d.outline-warning:hover {
        background: rgba(237, 137, 54, 0.08);
    }

    .btn-maintenance-3d.outline-danger {
        background: transparent;
        color: #e53e3e;
        border: 2px solid #e53e3e;
    }

    .btn-maintenance-3d.outline-danger:hover {
        background: rgba(229, 62, 62, 0.08);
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

        .header-actions-3d .status-badge {
            justify-content: center;
        }

        .settings-card-3d .card-header-3d {
            padding: 12px 16px;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .settings-card-3d .card-body-3d {
            padding: 16px 16px;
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

        .info-item-3d {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }

        .security-list-3d li {
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .header-actions-3d h2 {
            font-size: 1rem;
        }

        .settings-card-3d .card-body-3d {
            padding: 12px 12px;
        }

        .form-group-3d {
            margin-bottom: 14px;
        }

        .form-control-3d {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-3d {
            padding: 8px 16px;
            font-size: 0.85rem;
        }

        .btn-maintenance-3d {
            padding: 8px 12px;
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
                    <i class="fas fa-cogs"></i>
                    Paramètres du Système
                </h2>
                <span class="status-badge">
                    <i class="fas fa-circle"></i>
                    Système opérationnel
                </span>
            </div>

            <div class="row">
                <!-- Colonne gauche -->
                <div class="col-lg-8">
                    
                    <!-- Configuration Générale -->
                    <div class="settings-card-3d fade-in-up" style="animation-delay: 0.1s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-globe"></i>
                                Configuration Générale
                            </h5>
                            <span class="header-badge">
                                <i class="fas fa-lock me-1"></i>Lecture seule
                            </span>
                        </div>
                        <div class="card-body-3d">
                            <form>
                                <div class="form-group-3d">
                                    <label for="institution">
                                        <i class="fas fa-university"></i>
                                        Nom de l'Institution
                                    </label>
                                    <input type="text" 
                                           class="form-control-3d" 
                                           id="institution" 
                                           value="EMSI" 
                                           disabled>
                                    <div class="help-text-3d">
                                        <i class="fas fa-info-circle"></i>
                                        Ce paramètre est configuré dans le fichier de configuration
                                    </div>
                                </div>

                                <div class="form-group-3d">
                                    <label for="contact_email">
                                        <i class="fas fa-envelope"></i>
                                        Email de Contact
                                    </label>
                                    <input type="email" 
                                           class="form-control-3d" 
                                           id="contact_email" 
                                           value="contact@emsi.ma" 
                                           disabled>
                                </div>

                                <div class="form-group-3d">
                                    <label for="default_lang">
                                        <i class="fas fa-language"></i>
                                        Langue par Défaut
                                    </label>
                                    <select class="form-control-3d" id="default_lang" disabled>
                                        <option value="fr" selected>🇫🇷 Français</option>
                                        <option value="en">🇬🇧 English</option>
                                        <option value="ar">🇲🇦 العربية</option>
                                    </select>
                                </div>

                                <div class="form-group-3d">
                                    <label for="timezone">
                                        <i class="fas fa-clock"></i>
                                        Fuseau Horaire
                                    </label>
                                    <select class="form-control-3d" id="timezone" disabled>
                                        <option value="Africa/Casablanca" selected>🌍 Africa/Casablanca</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn-3d btn-3d-primary" disabled>
                                    <i class="fas fa-save"></i>
                                    Enregistrer les Modifications
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Sécurité -->
                    <div class="settings-card-3d fade-in-up" style="animation-delay: 0.15s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-shield-alt"></i>
                                Sécurité
                            </h5>
                            <span class="header-badge">
                                <i class="fas fa-check-circle me-1" style="color: #48bb78;"></i>
                                Sécurisé
                            </span>
                        </div>
                        <div class="card-body-3d">
                            <div class="alert-3d-info mb-3">
                                <i class="fas fa-info-circle"></i>
                                <div>
                                    Les paramètres de sécurité sont configurés dans les fichiers de configuration Laravel.
                                    Toutes les mesures de sécurité recommandées sont actives.
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <h6 style="font-weight: 700; color: #1a202c; font-size: 0.85rem; margin-bottom: 8px;">
                                        <i class="fas fa-lock me-1" style="color: #00a859;"></i>
                                        Authentification
                                    </h6>
                                    <ul class="security-list-3d">
                                        <li><i class="fas fa-check-circle"></i> Double authentification disponible</li>
                                        <li><i class="fas fa-check-circle"></i> Protection CSRF activée</li>
                                        <li><i class="fas fa-check-circle"></i> Sessions sécurisées</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 style="font-weight: 700; color: #1a202c; font-size: 0.85rem; margin-bottom: 8px;">
                                        <i class="fas fa-shield-alt me-1" style="color: #00a859;"></i>
                                        Validation
                                    </h6>
                                    <ul class="security-list-3d">
                                        <li><i class="fas fa-check-circle"></i> Validation des entrées</li>
                                        <li><i class="fas fa-check-circle"></i> Protection XSS</li>
                                        <li><i class="fas fa-check-circle"></i> Chiffrement des mots de passe</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite -->
                <div class="col-lg-4">
                    
                    <!-- Informations Système -->
                    <div class="settings-card-3d fade-in-up" style="animation-delay: 0.2s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Informations Système
                            </h5>
                        </div>
                        <div class="card-body-3d">
                            <div class="info-item-3d">
                                <span class="info-label">
                                    <i class="fab fa-laravel me-1" style="color: #ff2d20;"></i>
                                    Laravel
                                </span>
                                <span class="info-value">
                                    <span class="badge-3d badge-3d-primary">{{ app()->version() }}</span>
                                </span>
                            </div>

                            <div class="info-item-3d">
                                <span class="info-label">
                                    <i class="fab fa-php me-1" style="color: #777bb4;"></i>
                                    PHP
                                </span>
                                <span class="info-value">
                                    <span class="badge-3d badge-3d-success">{{ PHP_VERSION }}</span>
                                </span>
                            </div>

                            <div class="info-item-3d">
                                <span class="info-label">
                                    <i class="fas fa-database me-1" style="color: #00a859;"></i>
                                    Base de données
                                </span>
                                <span class="info-value">
                                    <span class="badge-3d badge-3d-primary">{{ config('database.default') }}</span>
                                </span>
                            </div>

                            <div class="info-item-3d">
                                <span class="info-label">
                                    <i class="fas fa-bolt me-1" style="color: #f6ad55;"></i>
                                    Cache
                                </span>
                                <span class="info-value">
                                    <span class="badge-3d badge-3d-warning">{{ config('cache.default') }}</span>
                                </span>
                            </div>

                            <div class="info-item-3d">
                                <span class="info-label">
                                    <i class="fas fa-server me-1" style="color: #718096;"></i>
                                    Environnement
                                </span>
                                <span class="info-value">
                                    <span class="badge-3d badge-3d-secondary">{{ app()->environment() }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Maintenance -->
                    <div class="settings-card-3d fade-in-up" style="animation-delay: 0.25s;">
                        <div class="card-header-3d">
                            <h5>
                                <i class="fas fa-tools"></i>
                                Maintenance
                            </h5>
                        </div>
                        <div class="card-body-3d">
                            <button class="btn-maintenance-3d outline-primary" disabled>
                                <i class="fas fa-broom"></i>
                                Nettoyer le Cache
                            </button>
                            <button class="btn-maintenance-3d outline-warning" disabled>
                                <i class="fas fa-sync"></i>
                                Recharger les Routes
                            </button>
                            <button class="btn-maintenance-3d outline-danger" disabled>
                                <i class="fas fa-exclamation-triangle"></i>
                                Mode Maintenance
                            </button>
                            <div class="help-text-3d" style="margin-top: 8px; justify-content: center;">
                                <i class="fas fa-info-circle"></i>
                                Ces actions sont disponibles via l'interface CLI
                            </div>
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
        // EFFET 3D SUR LES CARTES
        // ============================================
        const cards = document.querySelectorAll('.settings-card-3d');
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
        // ANIMATION DES ÉLÉMENTS DE LA LISTE DE SÉCURITÉ
        // ============================================
        const securityItems = document.querySelectorAll('.security-list-3d li');
        securityItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-10px)';
            setTimeout(() => {
                item.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
                item.style.opacity = '1';
                item.style.transform = 'translateX(0)';
            }, 300 + (index * 50));
        });

        // ============================================
        // EFFET DE SURVOL SUR LES ÉLÉMENTS D'INFORMATIONS
        // ============================================
        const infoItems = document.querySelectorAll('.info-item-3d');
        infoItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(0, 168, 89, 0.02)';
                this.style.borderRadius = '8px';
                this.style.padding = '8px 12px';
                this.style.margin = '0 -12px';
                this.style.transition = 'all 0.3s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.background = 'transparent';
                this.style.padding = '8px 0';
                this.style.margin = '0';
            });
        });

        // ============================================
        // EFFET DE SURVOL SUR LES BOUTONS DE MAINTENANCE
        // ============================================
        const maintenanceBtns = document.querySelectorAll('.btn-maintenance-3d');
        maintenanceBtns.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                if (!this.disabled) {
                    this.style.transform = 'translateY(-2px) translateZ(10px) scale(1.02)';
                }
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) translateZ(0) scale(1)';
            });
        });

        // ============================================
        // ANIMATION DU BADGE DE STATUT
        // ============================================
        const statusBadge = document.querySelector('.status-badge i');
        if (statusBadge) {
            setInterval(() => {
                statusBadge.style.transition = 'all 0.3s ease';
                statusBadge.style.color = statusBadge.style.color === 'rgb(72, 187, 120)' ? 'rgb(56, 161, 105)' : 'rgb(72, 187, 120)';
            }, 2000);
        }
    });
</script>
@endpush