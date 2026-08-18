    <!DOCTYPE html>
    <html>

    <head>
        <title>@yield('title', 'Admin Panel')</title>

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <style>
            body {
                background: #f4f6f9;
                font-family: 'Segoe UI', sans-serif;
            }

            .sidebar {
                height: 100vh;
                background: #1f2937;
                color: #fff;
                position: fixed;
                width: 240px;
            }

            .sidebar h4 {
                font-weight: 600;
            }

            .sidebar a {
                display: flex;
                align-items: center;
                gap: 10px;
                color: #cbd5e1;
                padding: 12px 15px;
                border-radius: 8px;
                margin-bottom: 5px;
                text-decoration: none;
                transition: 0.3s;
            }

            .sidebar a:hover,
            .sidebar a.active {
                background: #2563eb;
                color: #fff;
            }

            .main {
                margin-left: 240px;
                padding: 20px;
            }

            .topbar {
                background: #fff;
                padding: 15px 20px;
                border-radius: 10px;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
                margin-bottom: 20px;
            }

            .card-custom {
                border: none;
                border-radius: 12px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                transition: 0.3s;
            }

            .card-custom:hover {
                transform: translateY(-3px);
            }

            .icon {
                width: 50px;
                height: 50px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
            }
            
            .card-custom {
                border: none;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                transition: 0.3s;
            }

            .card-custom:hover {
                transform: translateY(-5px);
            }

            .topbar {
                background: linear-gradient(90deg, #ffffff, #f8f9fa);
                border-bottom: 1px solid #eaeaea;
            }

            .topbar i {
                cursor: pointer;
                transition: 0.3s;
            }

            .topbar i:hover {
                color: #0d6efd;
                transform: scale(1.1);
            }
        </style>
        @yield('styles')
    </head>

    <body>
        <!--  Sidebar -->
        @include('layouts.admin.includes.sidebar')

        <!--  Main Content -->
        <div class="main">
            @include('layouts.admin.includes.nav')
            @yield('content')
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        
        <script>
            setTimeout(() => {
                let alert = document.querySelector('.message');
                if (alert) {
                    alert.style.transition = "opacty 0.5s ease in-out";
                    alert.style.opacity = 0;
                    setTimeout(() => alert.remove(), 500);
                }
            }, 3000);
        </script>
        @yield('scripts')
            @if (session('success'))
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: "{{ session('success') }}",
                        timer: 2000,
                        showConfirmButton: false
                    });
                </script>
            @endif
    </body>
    </html>
