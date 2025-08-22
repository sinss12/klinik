<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Sehat - Reservasi Online')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #28a745;
            --secondary-green: #20c997;
            --light-green: #d4edda;
            --dark-green: #155724;
        }
        
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .navbar-brand { font-weight: bold; color: white !important; }
        .bg-primary-green { background-color: var(--primary-green) !important; }
        .text-primary-green { color: var(--primary-green) !important; }
        .btn-primary-green { 
            background-color: var(--primary-green); 
            border-color: var(--primary-green); 
            color: white;
        }
        .btn-primary-green:hover { 
            background-color: var(--dark-green); 
            border-color: var(--dark-green); 
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
            padding: 80px 0;
        }
        
        .service-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .service-card:hover { transform: translateY(-5px); }
        
       .doctor-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
        
        .footer { background-color: var(--dark-green); color: white; }
        
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: white;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .whatsapp-float:hover { 
            background-color: #128c7e; 
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-primary-green navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('user.home') }}">
                <i class="fas fa-hospital"></i> Klinik Sehat
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.services') }}">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.schedules') }}">Jadwal Dokter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.reservations.create') }}">Reservasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.reservations.check') }}">Cek Status</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-hospital"></i> Klinik Sehat</h5>
                    <p>Melayani kesehatan Anda dengan sepenuh hati. Reservasi online mudah dan cepat.</p>
                </div>
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <p><i class="fas fa-phone"></i> 0895385710207</p>
                    <p><i class="fas fa-envelope"></i> info@kliniksehat.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Kesehatan No. 123, Bandar Lampung</p>
                </div>
                <div class="col-md-4">
                    <h5>Jam Operasional</h5>
                    <p>Senin - Jumat: 09:00 - 20:00</p>
                    <p>Sabtu: 10:00 - 16:00</p>
                    <p>Minggu: 08:00 - 12:00</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2025 Klinik Sehat. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/62895385710207?text=Halo%20Klinik%20Sehat,%20saya%20ingin%20bertanya..." class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>