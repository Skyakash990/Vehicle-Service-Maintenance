<nav class="topbar d-flex justify-content-between align-items-center px-4 py-3 shadow-sm" 
     style="background: rgba(255, 255, 255, 0.8); 
            backdrop-filter: blur(10px); 
            border-bottom: 1px solid rgba(255, 255, 255, 0.3); 
            border-radius: 0 0 15px 15px;
            position: sticky; 
            top: 0; 
            z-index: 1050;"> <div class="d-flex align-items-center gap-2">
        <div class="p-2 bg-primary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            <i class="fa fa-tachometer-alt text-primary"></i>
        </div>
        <div>
            <h5 class="mb-0 fw-bold text-dark">@yield('title')</h5>
        </div>
    </div>

    <div class="d-flex align-items-center gap-4">

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle px-3 py-1 bg-white border rounded-pill shadow-sm" 
               id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" 
               style="transition: 0.3s; position: relative;">
                
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" 
                     style="width: 30px; height: 30px; font-size: 0.8rem; background: linear-gradient(45deg, #0d6efd, #0dcaf0);">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>

                <span class="ms-2 fw-semibold text-dark d-none d-md-inline" style="font-size: 0.9rem;">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>
            </a>

            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 p-2" 
                style="border-radius: 12px; min-width: 200px; z-index: 1100 !important; position: absolute;">
                <li class="px-3 py-2 border-bottom mb-2">
                    <small class="text-muted d-block" style="font-size: 0.7rem;">Signed in as</small>
                    <span class="fw-bold small text-truncate d-block">{{ auth()->user()->email ?? 'admin@fleet.com' }}</span>
                </li>
                <li><a class="dropdown-item rounded-2 py-2" href="{{route('admin.profile')}}"><i class="fa fa-user-circle me-2 opacity-50"></i>Profile</a></li>
                <li><a class="dropdown-item rounded-2 py-2" href="#"><i class="fa fa-cog me-2 opacity-50"></i>Settings</a></li>
                <li><hr class="dropdown-divider opacity-10"></li>
                <li class="px-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; padding: 8px;">
                            <i class="fa fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>