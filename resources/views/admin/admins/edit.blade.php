@extends('layouts.app')

@section('title', 'Modifier un Admin')

@section('content')
<style>
    /* Style global avec effet 3D et dégradé */
    .container-fluid {
        background: linear-gradient(135deg, #00a859 0%, #008f4d 100%);

        min-height: 100vh;
        padding: 40px 20px;
        perspective: 1200px;
    }

    .card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 
            0 15px 35px rgba(0,0,0,0.3),
            0 5px 15px rgba(0,0,0,0.2),
            inset 0 1px 0 rgba(255,255,255,0.3);
        transform: rotateX(2deg) rotateY(-2deg) translateZ(20px);
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255,255,255,0.2);
        position: relative;
        overflow: hidden;
    }

    .card-3d:hover {
        transform: rotateX(0deg) rotateY(0deg) translateZ(30px);
        box-shadow: 
            0 30px 60px rgba(0,0,0,0.4),
            0 10px 20px rgba(0,0,0,0.3),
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
        background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.1) 0%, transparent 70%);
        pointer-events: none;
        transform: rotate(15deg);
        transition: all 0.5s ease;
    }

    .card-3d:hover::before {
        transform: rotate(0deg) scale(1.1);
    }

    .card-header-3d {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px 20px 0 0 !important;
        padding: 25px 30px;
        border-bottom: none;
        position: relative;
        overflow: hidden;
    }

    .card-header-3d::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.5); opacity: 0.8; }
    }

    .card-title-3d {
        color: white;
        font-weight: 700;
        font-size: 1.8rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        letter-spacing: 1px;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .btn-3d {
        position: relative;
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: white !important;
        padding: 10px 25px;
        border-radius: 50px;
        transition: all 0.3s ease;
        backdrop-filter: blur(5px);
        text-shadow: 0 1px 5px rgba(0,0,0,0.2);
        font-weight: 500;
        letter-spacing: 0.5px;
        z-index: 1;
    }

    .btn-3d:hover {
        background: rgba(255,255,255,0.3);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        border-color: rgba(255,255,255,0.5);
        color: white !important;
    }

    .btn-3d i {
        margin-right: 8px;
    }

    .form-group-3d {
        position: relative;
        margin-bottom: 25px;
    }

    .form-group-3d label {
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 8px;
        display: block;
        font-size: 0.95rem;
        letter-spacing: 0.3px;
        transition: all 0.3s ease;
    }

    .form-group-3d label i {
        margin-right: 8px;
        color: #667eea;
    }

    .form-control-3d {
        background: rgba(255,255,255,0.9);
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 20px;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        color: #2d3748;
        width: 100%;
    }

    .form-control-3d:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2), 0 8px 20px rgba(0,0,0,0.1);
        transform: translateY(-2px);
        background: white;
        outline: none;
    }

    .form-control-3d.is-invalid {
        border-color: #fc8181;
        box-shadow: 0 0 0 4px rgba(252, 129, 129, 0.2);
    }

    .form-control-3d::placeholder {
        color: #a0aec0;
        font-weight: 300;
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
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }

    .btn-primary-3d {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 14px 40px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.05rem;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        position: relative;
        overflow: hidden;
        width: 100%;
    }

    .btn-primary-3d:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
        color: white;
    }

    .btn-primary-3d:active {
        transform: translateY(0) scale(0.98);
    }

    .btn-primary-3d::after {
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

    .btn-primary-3d:hover::after {
        transform: rotate(45deg) translateX(100%);
    }

    /* Effet de particules flottantes 3D */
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
        background: rgba(102, 126, 234, 0.05);
        border-radius: 50%;
        animation: float 15s ease-in-out infinite;
    }

    .shape:nth-child(1) {
        width: 200px;
        height: 200px;
        top: -50px;
        right: -50px;
        animation-delay: 0s;
    }

    .shape:nth-child(2) {
        width: 150px;
        height: 150px;
        bottom: -30px;
        left: -30px;
        animation-delay: -5s;
        background: rgba(118, 75, 162, 0.05);
    }

    .shape:nth-child(3) {
        width: 100px;
        height: 100px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: -10s;
        background: rgba(102, 126, 234, 0.03);
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        25% { transform: translate(30px, -20px) rotate(90deg) scale(1.1); }
        50% { transform: translate(-20px, 30px) rotate(180deg) scale(0.9); }
        75% { transform: translate(20px, -30px) rotate(270deg) scale(1.05); }
    }

    .card-body-3d {
        padding: 40px 35px;
        position: relative;
        z-index: 1;
    }

    .password-hint {
        font-size: 0.85rem;
        color: #718096;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Responsive */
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
        .btn-primary-3d {
            padding: 12px 30px;
            font-size: 0.95rem;
        }
    }
</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <!-- Carte 3D principale -->
            <div class="card card-3d">
                <!-- Formes flottantes 3D -->
                <div class="floating-shapes">
                    <div class="shape"></div>
                    <div class="shape"></div>
                    <div class="shape"></div>
                </div>

                <!-- En-tête 3D -->
                <div class="card-header card-header-3d">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title-3d">
                            <i class="fas fa-user-edit"></i> Modifier un Admin
                        </h3>
                        <a href="{{ route('admin.admins.index') }}" class="btn-3d">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body card-body-3d">
                    <form action="{{ route('admin.admins.update', $admin) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Champ Nom -->
                        <div class="form-group-3d">
                            <label for="name">
                                <i class="fas fa-user"></i> Nom complet
                            </label>
                            <input type="text" 
                                   class="form-control form-control-3d @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $admin->name) }}" 
                                   placeholder="Entrez le nom de l'administrateur"
                                   required>
                            @error('name')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Champ Email -->
                        <div class="form-group-3d">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Adresse email
                            </label>
                            <input type="email" 
                                   class="form-control form-control-3d @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $admin->email) }}" 
                                   placeholder="exemple@domaine.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Champ Mot de passe -->
                        <div class="form-group-3d">
                            <label for="password">
                                <i class="fas fa-lock"></i> Nouveau mot de passe
                            </label>
                            <input type="password" 
                                   class="form-control form-control-3d @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Laissez vide pour ne pas modifier">
                            <div class="password-hint">
                                <i class="fas fa-info-circle"></i> 
                                Laissez vide pour conserver le mot de passe actuel
                            </div>
                            @error('password')
                                <div class="invalid-feedback-3d">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Champ Confirmation -->
                        <div class="form-group-3d">
                            <label for="password_confirmation">
                                <i class="fas fa-check-circle"></i> Confirmer le mot de passe
                            </label>
                            <input type="password" 
                                   class="form-control form-control-3d" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Confirmez le nouveau mot de passe">
                        </div>

                        <!-- Bouton de soumission 3D -->
                        <button type="submit" class="btn btn-primary-3d">
                            <i class="fas fa-save"></i> Mettre à jour l'administrateur
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection