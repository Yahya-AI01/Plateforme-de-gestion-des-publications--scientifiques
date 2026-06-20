<!-- resources/views/layouts/partials/admin-sidebar.blade.php -->
<div class="position-sticky pt-3" style="
    perspective: 1000px;
    padding: 0 10px;
">

    <!-- Logo/Header 3D -->
    <div class="text-center mb-4 pb-2" style="
        border-bottom: 2px solid rgba(0, 168, 89, 0.15);
        position: relative;
        overflow: hidden;
        padding: 15px 0;
    ">
        <!-- Effet de brillance -->
        <div style="
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 30%, rgba(0, 168, 89, 0.05) 0%, transparent 70%);
            pointer-events: none;
            animation: shimmerSidebar 8s ease-in-out infinite;
        "></div>

        <div style="
            position: relative;
            z-index: 1;
            display: inline-block;
            perspective: 600px;
        ">
            <div style="
                width: 65px;
                height: 65px;
                margin: 0 auto 10px;
                background: linear-gradient(135deg, #00a859, #008542);
                border-radius: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                transform: rotateY(-8deg) rotateX(5deg) translateZ(15px);
                box-shadow: 0 8px 30px rgba(0, 168, 89, 0.3);
                transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            "
            onmouseover="this.style.transform='rotateY(0deg) rotateX(0deg) translateZ(25px)'; this.style.boxShadow='0 12px 40px rgba(0,168,89,0.5)'"
            onmouseout="this.style.transform='rotateY(-8deg) rotateX(5deg) translateZ(15px)'; this.style.boxShadow='0 8px 30px rgba(0,168,89,0.3)'">
                <i class="fas fa-crown" style="color: white; font-size: 2rem; text-shadow: 0 2px 10px rgba(0,0,0,0.3);"></i>
            </div>
        </div>

        <h6 style="
            color: #1a202c;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            margin: 0;
            text-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: relative;
            z-index: 1;
        ">
            <span style="color: #00a859;">Panel</span> Admin
        </h6>
        <small style="
            color: #718096;
            font-size: 0.7rem;
            display: block;
            margin-top: 2px;
            position: relative;
            z-index: 1;
        ">
            <i class="fas fa-shield-alt me-1" style="color: #00a859;"></i>
            Zone sécurisée
        </small>
    </div>

    <!-- Section Navigation -->
    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-2 text-muted" style="
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #718096;
        font-weight: 700;
    ">
        <span>Navigation</span>
        <span style="
            width: 20px;
            height: 2px;
            background: linear-gradient(90deg, #00a859, transparent);
            border-radius: 2px;
        "></span>
    </h6>

    <ul class="nav flex-column mb-3" style="gap: 3px;">
        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}"
               style="
                   border-radius: 12px;
                   padding: 12px 16px;
                   font-weight: 500;
                   font-size: 0.9rem;
                   color: #4a5568;
                   transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                   position: relative;
                   overflow: hidden;
                   transform: translateZ(0);
                   {{ request()->routeIs('admin.dashboard') ? 'color: #00a859 !important; background: linear-gradient(135deg, rgba(0,168,89,0.10), rgba(0,133,66,0.04)) !important; border: 1px solid rgba(0,168,89,0.12);' : '' }}
               "
               onmouseover="this.style.color='#00a859'; this.style.background='rgba(0,168,89,0.06)'; this.style.transform='translateX(5px) translateZ(10px)'"
               onmouseout="this.style.color='{{ request()->routeIs('admin.dashboard') ? '#00a859' : '#4a5568' }}'; this.style.background='{{ request()->routeIs('admin.dashboard') ? 'linear-gradient(135deg, rgba(0,168,89,0.10), rgba(0,133,66,0.04))' : 'transparent' }}'; this.style.transform='translateX(0) translateZ(0)'">
                
                <i class="fas fa-tachometer-alt me-2" style="
                    color: {{ request()->routeIs('admin.dashboard') ? '#00a859' : '#a0aec0' }};
                    transition: all 0.3s ease;
                    width: 20px;
                    text-align: center;
                "></i>
                Dashboard
                
                @if(request()->routeIs('admin.dashboard'))
                    <span style="
                        position: absolute;
                        left: 0;
                        top: 20%;
                        width: 3px;
                        height: 60%;
                        background: linear-gradient(180deg, #00a859, #008542);
                        border-radius: 0 4px 4px 0;
                        animation: pulseBar 2s ease-in-out infinite;
                    "></span>
                    <span style="
                        position: absolute;
                        right: 12px;
                        top: 50%;
                        transform: translateY(-50%);
                        width: 6px;
                        height: 6px;
                        background: #00a859;
                        border-radius: 50%;
                        box-shadow: 0 0 20px rgba(0,168,89,0.3);
                        animation: pulseDot 2s ease-in-out infinite;
                    "></span>
                @endif
            </a>
        </li>

        <!-- Professeurs -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.professeurs.*') ? 'active' : '' }}"
               href="{{ route('admin.professeurs.index') }}"
               style="
                   border-radius: 12px;
                   padding: 12px 16px;
                   font-weight: 500;
                   font-size: 0.9rem;
                   color: #4a5568;
                   transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                   position: relative;
                   overflow: hidden;
                   transform: translateZ(0);
                   {{ request()->routeIs('admin.professeurs.*') ? 'color: #00a859 !important; background: linear-gradient(135deg, rgba(0,168,89,0.10), rgba(0,133,66,0.04)) !important; border: 1px solid rgba(0,168,89,0.12);' : '' }}
               "
               onmouseover="this.style.color='#00a859'; this.style.background='rgba(0,168,89,0.06)'; this.style.transform='translateX(5px) translateZ(10px)'"
               onmouseout="this.style.color='{{ request()->routeIs('admin.professeurs.*') ? '#00a859' : '#4a5568' }}'; this.style.background='{{ request()->routeIs('admin.professeurs.*') ? 'linear-gradient(135deg, rgba(0,168,89,0.10), rgba(0,133,66,0.04))' : 'transparent' }}'; this.style.transform='translateX(0) translateZ(0)'">
                
                <i class="fas fa-user-graduate me-2" style="
                    color: {{ request()->routeIs('admin.professeurs.*') ? '#00a859' : '#a0aec0' }};
                    transition: all 0.3s ease;
                    width: 20px;
                    text-align: center;
                "></i>
                Professeurs
                
                @if(request()->routeIs('admin.professeurs.*'))
                    <span style="
                        position: absolute;
                        left: 0;
                        top: 20%;
                        width: 3px;
                        height: 60%;
                        background: linear-gradient(180deg, #00a859, #008542);
                        border-radius: 0 4px 4px 0;
                        animation: pulseBar 2s ease-in-out infinite;
                    "></span>
                @endif
            </a>
        </li>

        <!-- Publications -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.publications.*') ? 'active' : '' }}"
               href="{{ route('admin.publications.index') }}"
               style="
                   border-radius: 12px;
                   padding: 12px 16px;
                   font-weight: 500;
                   font-size: 0.9rem;
                   color: #4a5568;
                   transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                   position: relative;
                   overflow: hidden;
                   transform: translateZ(0);
                   {{ request()->routeIs('admin.publications.*') ? 'color: #00a859 !important; background: linear-gradient(135deg, rgba(0,168,89,0.10), rgba(0,133,66,0.04)) !important; border: 1px solid rgba(0,168,89,0.12);' : '' }}
               "
               onmouseover="this.style.color='#00a859'; this.style.background='rgba(0,168,89,0.06)'; this.style.transform='translateX(5px) translateZ(10px)'"
               onmouseout="this.style.color='{{ request()->routeIs('admin.publications.*') ? '#00a859' : '#4a5568' }}'; this.style.background='{{ request()->routeIs('admin.publications.*') ? 'linear-gradient(135deg, rgba(0,168,89,0.10), rgba(0,133,66,0.04))' : 'transparent' }}'; this.style.transform='translateX(0) translateZ(0)'">
                
                <i class="fas fa-book me-2" style="
                    color: {{ request()->routeIs('admin.publications.*') ? '#00a859' : '#a0aec0' }};
                    transition: all 0.3s ease;
                    width: 20px;
                    text-align: center;
                "></i>
                Publications
                
                @if(request()->routeIs('admin.publications.*'))
                    <span style="
                        position: absolute;
                        left: 0;
                        top: 20%;
                        width: 3px;
                        height: 60%;
                        background: linear-gradient(180deg, #00a859, #008542);
                        border-radius: 0 4px 4px 0;
                        animation: pulseBar 2s ease-in-out infinite;
                    "></span>
                @endif
            </a>
        </li>

        <!-- Équipes -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.equipes.*') ? 'active' : '' }}"
               href="{{ route('admin.equipes.index') }}"
               style="
                   border-radius: 12px;
                   padding: 12px 16px;
                   font-weight: 500;
                   font-size: 0.9rem;
                   color: #4a5568;
                   transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                   position: relative;
                   overflow: hidden;
                   transform: translateZ(0);
                   {{ request()->routeIs('admin.equipes.*') ? 'color: #00a859 !important; background: linear-gradient(135deg, rgba(0,168,89,0.10), rgba(0,133,66,0.04)) !important; border: 1px solid rgba(0,168,89,0.12);' : '' }}
               "
               onmouseover="this.style.color='#00a859'; this.style.background='rgba(0,168,89,0.06)'; this.style.transform='translateX(5px) translateZ(10px)'"
               onmouseout="this.style.color='{{ request()->routeIs('admin.equipes.*') ? '#00a859' : '#4a5568' }}'; this.style.background='{{ request()->routeIs('admin.equipes.*') ? 'linear-gradient(135deg, rgba(0,168,89,0.10), rgba(0,133,66,0.04))' : 'transparent' }}'; this.style.transform='translateX(0) translateZ(0)'">
                
                <i class="fas fa-users me-2" style="
                    color: {{ request()->routeIs('admin.equipes.*') ? '#00a859' : '#a0aec0' }};
                    transition: all 0.3s ease;
                    width: 20px;
                    text-align: center;
                "></i>
                Équipes
                
                @if(request()->routeIs('admin.equipes.*'))
                    <span style="
                        position: absolute;
                        left: 0;
                        top: 20%;
                        width: 3px;
                        height: 60%;
                        background: linear-gradient(180deg, #00a859, #008542);
                        border-radius: 0 4px 4px 0;
                        animation: pulseBar 2s ease-in-out infinite;
                    "></span>
                @endif
            </a>
        </li>
    </ul>

    <!-- Section Rapports -->
    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-2 text-muted" style="
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #718096;
        font-weight: 700;
    ">
        <span>Rapports</span>
        <span style="
            width: 20px;
            height: 2px;
            background: linear-gradient(90deg, #00a859, transparent);
            border-radius: 2px;
        "></span>
    </h6>

    <ul class="nav flex-column mb-3" style="gap: 3px;">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.statistiques') }}"
               style="
                   border-radius: 12px;
                   padding: 12px 16px;
                   font-weight: 500;
                   font-size: 0.9rem;
                   color: #4a5568;
                   transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                   transform: translateZ(0);
               "
               onmouseover="this.style.color='#00a859'; this.style.background='rgba(0,168,89,0.06)'; this.style.transform='translateX(5px) translateZ(10px)'"
               onmouseout="this.style.color='#4a5568'; this.style.background='transparent'; this.style.transform='translateX(0) translateZ(0)'">
                
                <i class="fas fa-chart-bar me-2" style="
                    color: #00a859;
                    transition: all 0.3s ease;
                    width: 20px;
                    text-align: center;
                "></i>
                Statistiques
                
                <span style="
                    float: right;
                    background: rgba(0,168,89,0.12);
                    color: #00a859;
                    border-radius: 50px;
                    padding: 1px 10px;
                    font-size: 0.65rem;
                    font-weight: 600;
                ">New</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#"
               style="
                   border-radius: 12px;
                   padding: 12px 16px;
                   font-weight: 500;
                   font-size: 0.9rem;
                   color: #4a5568;
                   transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                   transform: translateZ(0);
               "
               onmouseover="this.style.color='#00a859'; this.style.background='rgba(0,168,89,0.06)'; this.style.transform='translateX(5px) translateZ(10px)'"
               onmouseout="this.style.color='#4a5568'; this.style.background='transparent'; this.style.transform='translateX(0) translateZ(0)'">
                
                <i class="fas fa-file-export me-2" style="
                    color: #00a859;
                    transition: all 0.3s ease;
                    width: 20px;
                    text-align: center;
                "></i>
                Exports
            </a>
        </li>
    </ul>

    <!-- Carte de profil 3D -->
    <div class="px-3 mt-3" style="
        background: linear-gradient(135deg, rgba(0,168,89,0.06), rgba(0,133,66,0.02));
        border-radius: 16px;
        padding: 15px;
        border: 1px solid rgba(0,168,89,0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateZ(0);
    "
    onmouseover="this.style.transform='translateZ(15px)'; this.style.boxShadow='0 8px 30px rgba(0,168,89,0.08)'"
    onmouseout="this.style.transform='translateZ(0)'; this.style.boxShadow='none'">
        
        <div class="d-flex align-items-center">
            <div style="
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: linear-gradient(135deg, #00a859, #008542);
                display: flex;
                align-items: center;
                justify-content: center;
                margin-right: 12px;
                box-shadow: 0 4px 15px rgba(0,168,89,0.2);
                flex-shrink: 0;
            ">
                <i class="fas fa-user-shield" style="color: white; font-size: 1rem;"></i>
            </div>
            <div style="flex: 1; min-width: 0;">
                <p style="
                    color: #1a202c;
                    font-weight: 600;
                    font-size: 0.85rem;
                    margin: 0;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                ">
                    {{ auth()->guard('admin')->user()->name ?? 'Admin' }}
                </p>
                <small style="color: #718096; font-size: 0.7rem;">
                    <i class="fas fa-circle" style="color: #00a859; font-size: 0.4rem; vertical-align: middle; margin-right: 4px;"></i>
                    Administrateur
                </small>
            </div>
        </div>
    </div>

    <!-- Bouton Déconnexion 3D -->
    <div class="px-3 mt-3 mb-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn w-100" style="
                border: 2px solid #e2e8f0;
                color: #4a5568;
                border-radius: 12px;
                padding: 10px 16px;
                font-weight: 600;
                font-size: 0.85rem;
                transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                background: transparent;
                transform: translateZ(0);
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
            "
            onmouseover="this.style.borderColor='#00a859'; this.style.color='#00a859'; this.style.background='rgba(0,168,89,0.05)'; this.style.transform='translateY(-2px) translateZ(10px)'; this.style.boxShadow='0 8px 25px rgba(0,168,89,0.08)'"
            onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#4a5568'; this.style.background='transparent'; this.style.transform='translateY(0) translateZ(0)'; this.style.boxShadow='none'">
                <i class="fas fa-sign-out-alt"></i>
                Déconnexion
            </button>
        </form>
    </div>
</div>

<style>
    /* Animations */
    @keyframes shimmerSidebar {
        0%, 100% { transform: rotate(15deg) scale(1); opacity: 0.3; }
        50% { transform: rotate(0deg) scale(1.1); opacity: 0.6; }
    }

    @keyframes pulseBar {
        0%, 100% { height: 60%; opacity: 1; }
        50% { height: 80%; opacity: 0.7; }
    }

    @keyframes pulseDot {
        0%, 100% { transform: translateY(-50%) scale(1); opacity: 1; }
        50% { transform: translateY(-50%) scale(1.5); opacity: 0.5; }
    }

    /* Style du scrollbar pour la sidebar */
    .position-sticky::-webkit-scrollbar {
        width: 4px;
    }

    .position-sticky::-webkit-scrollbar-track {
        background: transparent;
    }

    .position-sticky::-webkit-scrollbar-thumb {
        background: #00a859;
        border-radius: 4px;
    }

    /* Effet de brillance sur les liens au survol */
    .nav-link::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0,168,89,0.04) 0%, transparent 70%);
        pointer-events: none;
        transform: rotate(45deg) translateX(-100%);
        transition: all 0.6s ease;
    }

    .nav-link:hover::after {
        transform: rotate(45deg) translateX(100%);
    }

    .nav-link {
        overflow: hidden !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .position-sticky {
            padding: 0 5px !important;
        }
        
        .nav-link {
            padding: 10px 12px !important;
            font-size: 0.85rem !important;
        }
        
        .sidebar-heading {
            font-size: 0.65rem !important;
        }
    }
</style>