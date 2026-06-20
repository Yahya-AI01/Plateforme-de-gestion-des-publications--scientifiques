@php
    $professor = auth()->guard('professeur')->user();
@endphp

<div class="professor-navbar-content">
    <!-- En-tête Panel Professeur -->
    <div class="professor-panel-header">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="professor-icon-badge">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <h6 class="professor-panel-title">Panel Professeur</h6>
                <p class="professor-panel-subtitle">
                    <i class="fas fa-shield-alt me-1"></i>Zone sécurisée
                </p>
            </div>
        </div>
        <hr class="professor-divider">
    </div>

    <!-- NAVIGATION -->
    <div class="professor-nav-section">
        <h6 class="professor-section-title">NAVIGATION</h6>
        <div class="professor-nav-list">
            <a href="{{ route('professor.dashboard') }}" class="professor-nav-item {{ request()->routeIs('professor.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
                @if(request()->routeIs('professor.dashboard'))
                    <span class="status-indicator"></span>
                @endif
            </a>
            <a href="{{ route('professor.profile') }}" class="professor-nav-item {{ request()->routeIs('professor.profile') ? 'active' : '' }}">
                <i class="fas fa-user"></i>
                <span>Mon Profil</span>
            </a>
            <a href="{{ route('professor.publications.index') }}" class="professor-nav-item {{ request()->routeIs('professor.publications.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i>
                <span>Publications</span>
            </a>
            <a href="{{ route('bibliotheque') }}" class="professor-nav-item {{ request()->routeIs('bibliotheque') ? 'active' : '' }}">
                <i class="fas fa-book-reader"></i>
                <span>Bibliothèque</span>
            </a>
        </div>
    </div>

    <!-- ACTIONS -->
    <div class="professor-nav-section">
        <h6 class="professor-section-title">ACTIONS</h6>
        <div class="professor-nav-list">
            <a href="{{ route('professor.publications.create') }}" class="professor-nav-item">
                <i class="fas fa-plus"></i>
                <span>Nouvelle Publication</span>
                <span class="badge-new">Créer</span>
            </a>
        </div>
    </div>

    <!-- PROFIL DU PROFESSEUR -->
    <div class="professor-profile-section mt-auto">
        <div class="professor-profile-card">
            <div class="d-flex align-items-center gap-2">
                <div class="professor-profile-avatar">
                    {{ strtoupper(substr($professor->prenom, 0, 1)) }}{{ strtoupper(substr($professor->nom, 0, 1)) }}
                </div>
                <div class="professor-profile-info flex-grow-1">
                    <p class="professor-profile-name">{{ $professor->prenom }} {{ $professor->nom }}</p>
                    <p class="professor-profile-role">{{ $professor->grade }}</p>
                </div>
            </div>
            <div class="status-dot"></div>
        </div>
        
        <a href="{{ route('logout') }}" 
            onclick="event.preventDefault(); document.getElementById('professor-logout-form').submit();"
            class="professor-logout-btn">
            <i class="fas fa-right-from-bracket"></i>
            <span>Déconnexion</span>
        </a>
        <form id="professor-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</div>

<style>
    .professor-navbar-content {
        padding: 20px;
        background: rgba(255, 255, 255, 0.98);
        border-radius: 0;
        border: none;
        box-shadow: none;
        height: 100vh;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    /* En-tête Panel */
    .professor-panel-header {
        margin-bottom: 20px;
    }

    .professor-icon-badge {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #00a859, #008542);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.4rem;
        box-shadow: 0 4px 12px rgba(0, 168, 89, 0.2);
    }

    .professor-panel-title {
        margin: 0;
        color: #1a202c;
        font-weight: 700;
        font-size: 1rem;
    }

    .professor-panel-subtitle {
        margin: 2px 0 0;
        color: #00a859;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .professor-divider {
        border: none;
        border-top: 1px solid rgba(0, 168, 89, 0.1);
        margin: 12px 0;
    }

    /* Sections de navigation */
    .professor-nav-section {
        margin-bottom: 24px;
    }

    .professor-section-title {
        margin: 0 0 12px;
        color: #a0aec0;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .professor-nav-list {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .professor-nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 10px;
        background: transparent;
        color: #4a5568;
        font-weight: 500;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.25s ease;
        position: relative;
        border: 1px solid transparent;
    }

    .professor-nav-item i {
        width: 20px;
        text-align: center;
        color: #00a859;
        font-size: 0.95rem;
    }

    .professor-nav-item span:not(.badge-new):not(.status-indicator) {
        flex: 1;
    }

    .professor-nav-item:hover {
        background: rgba(0, 168, 89, 0.06);
        color: #1a202c;
    }

    .professor-nav-item.active {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.1), rgba(0, 168, 89, 0.05));
        color: #00a859;
        border: 1px solid rgba(0, 168, 89, 0.2);
        font-weight: 600;
    }

    .professor-nav-item.active i {
        color: #00a859;
    }

    .badge-new {
        background: rgba(0, 168, 89, 0.12);
        color: #00a859;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.65rem;
        font-weight: 700;
        margin-left: auto;
    }

    .status-indicator {
        width: 8px;
        height: 8px;
        background: #00a859;
        border-radius: 50%;
        display: inline-block;
        margin-left: auto;
    }

    /* Profil Section */
    .professor-profile-section {
        padding-top: 20px;
        border-top: 1px solid rgba(0, 168, 89, 0.1);
    }

    .professor-profile-card {
        background: linear-gradient(135deg, rgba(0, 168, 89, 0.05), rgba(0, 168, 89, 0.02));
        border: 1px solid rgba(0, 168, 89, 0.1);
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 12px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .professor-profile-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #00a859, #008542);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.9rem;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(0, 168, 89, 0.15);
        flex-shrink: 0;
    }

    .professor-profile-info {
        min-width: 0;
    }

    .professor-profile-name {
        margin: 0;
        color: #1a202c;
        font-weight: 600;
        font-size: 0.85rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .professor-profile-role {
        margin: 2px 0 0;
        color: #718096;
        font-size: 0.75rem;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        background: #48bb78;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .professor-logout-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 12px 14px;
        border-radius: 8px;
        border: 1px solid rgba(0, 168, 89, 0.2);
        background: transparent;
        color: #4a5568;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.25s ease;
        text-align: left;
    }

    .professor-logout-btn:hover {
        background: rgba(229, 62, 62, 0.08);
        color: #e53e3e;
        border-color: rgba(229, 62, 62, 0.2);
    }

    .professor-logout-btn i {
        width: 20px;
        text-align: center;
    }

    /* Scrollbar personnalisée */
    .professor-navbar-content::-webkit-scrollbar {
        width: 6px;
    }

    .professor-navbar-content::-webkit-scrollbar-track {
        background: transparent;
    }

    .professor-navbar-content::-webkit-scrollbar-thumb {
        background: rgba(0, 168, 89, 0.3);
        border-radius: 3px;
    }

    .professor-navbar-content::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 168, 89, 0.5);
    }

    @media (max-width: 992px) {
        .professor-navbar-content {
            height: auto;
            border-radius: 12px;
            margin-bottom: 20px;
        }
    }
</style>
