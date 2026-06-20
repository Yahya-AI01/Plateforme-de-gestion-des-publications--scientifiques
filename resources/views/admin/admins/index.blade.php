@extends('layouts.app')

@section('title', 'Gestion des Admins')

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
        background: rgba(102, 126, 234, 0.05);
        border-radius: 50%;
        animation: float 15s ease-in-out infinite;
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
        background: rgba(118, 75, 162, 0.05);
    }

    .shape:nth-child(3) {
        width: 120px;
        height: 120px;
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

    /* En-tête 3D */
    .card-header-3d {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

    .btn-3d-primary {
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
        position: relative;
        z-index: 1;
    }

    .btn-3d-primary:hover {
        background: rgba(255,255,255,0.3);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        border-color: rgba(255,255,255,0.5);
        color: white !important;
    }

    .btn-3d-primary i {
        margin-right: 8px;
    }

    .card-body-3d {
        padding: 30px 35px;
        position: relative;
        z-index: 1;
    }

    /* Alert 3D */
    .alert-3d {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        border: none;
        border-radius: 15px;
        color: white;
        padding: 18px 25px;
        box-shadow: 0 8px 25px rgba(72, 187, 120, 0.3);
        transform: translateZ(10px);
        animation: slideDown 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .alert-3d::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulse 3s ease-in-out infinite;
    }

    .alert-3d i {
        margin-right: 10px;
    }

    @keyframes slideDown {
        0% { transform: translateY(-30px) translateZ(-20px); opacity: 0; }
        100% { transform: translateY(0) translateZ(10px); opacity: 1; }
    }

    /* Tableau 3D */
    .table-3d {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transform: translateZ(5px);
    }

    .table-3d thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-shadow: 0 1px 5px rgba(0,0,0,0.2);
    }

    .table-3d thead th {
        padding: 15px 20px;
        font-weight: 600;
        letter-spacing: 0.5px;
        border: none;
        font-size: 0.95rem;
        text-transform: uppercase;
    }

    .table-3d tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        border-color: #e2e8f0;
        background: white;
        transition: all 0.3s ease;
    }

    .table-3d tbody tr {
        transition: all 0.3s ease;
    }

    .table-3d tbody tr:hover td {
        background: #f7fafc;
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .table-3d tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badge ID 3D */
    .badge-id {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
        box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
    }

    /* Boutons d'action 3D */
    .btn-action-3d {
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        margin: 0 3px;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .btn-action-3d i {
        font-size: 0.9rem;
    }

    .btn-action-3d:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        text-decoration: none;
    }

    .btn-action-3d.btn-info {
        background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
        color: white;
    }

    .btn-action-3d.btn-warning {
        background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
        color: white;
    }

    .btn-action-3d.btn-danger {
        background: linear-gradient(135deg, #fc8181 0%, #e53e3e 100%);
        color: white;
    }

    .btn-action-3d.btn-info:hover,
    .btn-action-3d.btn-warning:hover,
    .btn-action-3d.btn-danger:hover {
        color: white;
    }

    /* Formulaire inline pour suppression */
    .form-inline-3d {
        display: inline;
    }

    /* Message vide 3D */
    .empty-state {
        padding: 50px 20px;
        text-align: center;
    }

    .empty-state i {
        font-size: 4rem;
        color: #cbd5e0;
        margin-bottom: 20px;
        display: block;
    }

    .empty-state p {
        font-size: 1.2rem;
        color: #a0aec0;
        font-weight: 300;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 20px 10px;
        }
        .card-body-3d {
            padding: 20px 15px;
        }
        .card-title-3d {
            font-size: 1.3rem;
        }
        .btn-3d-primary {
            padding: 8px 15px;
            font-size: 0.85rem;
        }
        .table-3d {
            font-size: 0.85rem;
        }
        .table-3d thead th,
        .table-3d tbody td {
            padding: 10px 12px;
        }
        .btn-action-3d {
            padding: 6px 10px;
            font-size: 0.75rem;
            margin: 2px;
        }
        .btn-action-3d span {
            display: none;
        }
        .card-header-3d {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .table-3d {
            font-size: 0.75rem;
        }
        .table-3d thead th,
        .table-3d tbody td {
            padding: 8px 8px;
        }
        .badge-id {
            font-size: 0.7rem;
            padding: 3px 10px;
        }
        .card-title-3d {
            font-size: 1.1rem;
        }
    }
</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-11 col-lg-10">
            <!-- Carte 3D principale -->
            <div class="card card-3d">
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
                            <i class="fas fa-users-cog"></i> Liste des Admins
                        </h3>
                        <a href="{{ route('admin.admins.create') }}" class="btn-3d-primary">
                            <i class="fas fa-plus-circle"></i> Ajouter un Admin
                        </a>
                    </div>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body-3d">
                    <!-- Message de succès 3D -->
                    @if(session('success'))
                        <div class="alert alert-3d">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    <!-- Tableau 3D -->
                    <div class="table-responsive">
                        <table class="table table-3d">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th><i class="fas fa-user"></i> Nom</th>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <th class="text-center"><i class="fas fa-cog"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($admins as $admin)
                                    <tr>
                                        <td>
                                            <span class="badge-id">#{{ $admin->id }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $admin->name }}</strong>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $admin->email }}" style="color: #4a5568; text-decoration: none;">
                                                <i class="fas fa-envelope" style="color: #667eea; margin-right: 5px;"></i>
                                                {{ $admin->email }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <!-- Bouton Voir -->
                                            <a href="{{ route('admin.admins.show', $admin) }}" 
                                               class="btn-action-3d btn-info" 
                                               title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                                <span>Voir</span>
                                            </a>
                                            
                                            <!-- Bouton Modifier -->
                                            <a href="{{ route('admin.admins.edit', $admin) }}" 
                                               class="btn-action-3d btn-warning" 
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                                <span>Modifier</span>
                                            </a>
                                            
                                            <!-- Bouton Supprimer -->
                                            <form action="{{ route('admin.admins.destroy', $admin) }}" 
                                                  method="POST" 
                                                  class="form-inline-3d"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet administrateur ? Cette action est irréversible.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn-action-3d btn-danger" 
                                                        title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                    <span>Supprimer</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <i class="fas fa-user-slash"></i>
                                                <p>Aucun administrateur trouvé dans le système.</p>
                                                <a href="{{ route('admin.admins.create') }}" 
                                                   class="btn-3d-primary" 
                                                   style="display: inline-block; margin-top: 15px;">
                                                    <i class="fas fa-plus-circle"></i> Créer le premier admin
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination (si nécessaire) -->
                    @if(isset($admins) && method_exists($admins, 'links'))
                        <div class="d-flex justify-content-center mt-4">
                            {{ $admins->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection