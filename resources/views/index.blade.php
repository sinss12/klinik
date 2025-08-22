<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik SehatBersama - Reservasi Online</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        nav .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        .nav-links a:hover, .nav-links a.active {
            color: #667eea;
        }

        .mobile-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .mobile-menu span {
            width: 25px;
            height: 3px;
            background: #333;
            margin: 3px 0;
            transition: 0.3s;
        }

        /* Main Content */
        main {
            margin-top: 80px;
            min-height: calc(100vh - 80px);
        }

        .page {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }

        .page.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Beranda */
        .hero {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            margin: 2rem 0;
            border-radius: 20px;
            padding: 4rem 2rem;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #fff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-card i {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            color: #333;
            margin-bottom: 1rem;
        }

        /* Services */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: scale(1.05);
        }

        .service-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .service-body {
            padding: 1.5rem;
        }

        .service-features {
            list-style: none;
            margin: 1rem 0;
        }

        .service-features li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .service-features li:last-child {
            border-bottom: none;
        }

        .service-features li i {
            color: #667eea;
            margin-right: 10px;
        }

        /* Schedule */
        .schedule-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .doctor-card {
            background: linear-gradient(45deg, #f8f9ff, #fff);
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1rem 0;
            border-left: 5px solid #667eea;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .doctor-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .doctor-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .schedule-item {
            background: rgba(102, 126, 234, 0.1);
            padding: 0.5rem;
            border-radius: 5px;
            text-align: center;
            font-size: 0.9rem;
        }

        /* Reservation Form */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .available-slots {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }

        .time-slot {
            padding: 12px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .time-slot:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .time-slot.selected {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .time-slot.unavailable {
            background: #f5f5f5;
            color: #999;
            cursor: not-allowed;
        }

        /* Contact Info */
        .contact-info {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
        }

        .contact-item i {
            font-size: 2rem;
            color: #667eea;
        }

        .whatsapp-btn {
            background: #25D366;
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            transition: transform 0.3s ease;
        }

        .whatsapp-btn:hover {
            transform: scale(1.05);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            position: relative;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .close:hover {
            color: #333;
        }

        .success-icon {
            text-align: center;
            margin-bottom: 1rem;
        }

        .success-icon i {
            font-size: 4rem;
            color: #28a745;
        }

        .booking-code {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 1rem 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                flex-direction: column;
                padding: 1rem;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-menu {
                display: flex;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .doctor-info {
                flex-direction: column;
                text-align: center;
            }
        }

        .page-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            text-align: center;
        }

        .page-header h2 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="logo">
                <i class="fas fa-heart-pulse"></i>
                Klinik SehatBersama
            </div>
            <ul class="nav-links">
                <li><a href="#" onclick="showPage('home')" class="active">Beranda</a></li>
                <li><a href="#" onclick="showPage('services')">Layanan</a></li>
                <li><a href="#" onclick="showPage('schedule')">Jadwal Dokter</a></li>
                <li><a href="#" onclick="showPage('reservation')">Reservasi</a></li>
                <li><a href="#" onclick="showPage('check')">Cek Status</a></li>
            </ul>
            <div class="mobile-menu" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <main class="container">
        <!-- Beranda -->
        <div id="home" class="page active">
            <div class="hero">
                <h1>Selamat Datang di Klinik SehatBersama</h1>
                <p>Layanan kesehatan terpercaya dengan sistem reservasi online yang mudah dan cepat</p>
                <button class="cta-button" onclick="showPage('reservation')">
                    <i class="fas fa-calendar-plus"></i> Buat Reservasi Sekarang
                </button>
            </div>

            <div class="features">
                <div class="feature-card">
                    <i class="fas fa-clock"></i>
                    <h3>Reservasi 24/7</h3>
                    <p>Buat jadwal kapan saja dengan sistem online yang tersedia 24 jam sehari</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-user-md"></i>
                    <h3>Dokter Berpengalaman</h3>
                    <p>Tim medis profesional siap memberikan pelayanan kesehatan terbaik</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>Notifikasi Otomatis</h3>
                    <p>Dapatkan konfirmasi dan pengingat jadwal melalui WhatsApp/SMS</p>
                </div>
            </div>

            <div class="contact-info">
                <h3 style="text-align: center; margin-bottom: 2rem; color: #333;">Kontak Kami</h3>
                <div class="contact-grid">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Telepon</strong>
                            <p>(021) 8888-9999</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Alamat</strong>
                            <p>Jl. Sehat Sejahtera No. 123, Jakarta</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Jam Operasional</strong>
                            <p>Senin - Sabtu: 08:00 - 20:00</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <a href="https://wa.me/628888999999" target="_blank" class="whatsapp-btn">
                            <i class="fab fa-whatsapp"></i>
                            Chat WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Layanan -->
        <div id="services" class="page">
            <div class="page-header">
                <h2>Layanan Kami</h2>
                <p>Berbagai layanan kesehatan komprehensif untuk keluarga</p>
            </div>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-header">
                        <i class="fas fa-stethoscope" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h3>Poli Umum</h3>
                    </div>
                    <div class="service-body">
                        <p>Pelayanan kesehatan umum untuk berbagai keluhan dan pemeriksaan rutin</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Konsultasi kesehatan umum</li>
                            <li><i class="fas fa-check"></i> Medical check-up</li>
                            <li><i class="fas fa-check"></i> Pemeriksaan tekanan darah</li>
                            <li><i class="fas fa-check"></i> Pemeriksaan gula darah</li>
                        </ul>
                    </div>
                </div>

                <div class="service-card">
                    <div class="service-header">
                        <i class="fas fa-tooth" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h3>Poli Gigi</h3>
                    </div>
                    <div class="service-body">
                        <p>Perawatan gigi dan mulut komprehensif dengan peralatan modern</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Pemeriksaan gigi</li>
                            <li><i class="fas fa-check"></i> Pembersihan karang gigi</li>
                            <li><i class="fas fa-check"></i> Penambalan gigi</li>
                            <li><i class="fas fa-check"></i> Pencabutan gigi</li>
                        </ul>
                    </div>
                </div>

                <div class="service-card">
                    <div class="service-header">
                        <i class="fas fa-baby" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h3>Poli Anak</h3>
                    </div>
                    <div class="service-body">
                        <p>Layanan kesehatan khusus untuk bayi, anak, dan remaja</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Imunisasi lengkap</li>
                            <li><i class="fas fa-check"></i> Tumbuh kembang anak</li>
                            <li><i class="fas fa-check"></i> Konsultasi gizi anak</li>
                            <li><i class="fas fa-check"></i> Pemeriksaan kesehatan anak</li>
                        </ul>
                    </div>
                </div>

                <div class="service-card">
                    <div class="service-header">
                        <i class="fas fa-heart" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h3>Poli Jantung</h3>
                    </div>
                    <div class="service-body">
                        <p>Pemeriksaan dan perawatan kesehatan jantung dan pembuluh darah</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> EKG (Elektrokardiogram)</li>
                            <li><i class="fas fa-check"></i> Echocardiografi</li>
                            <li><i class="fas fa-check"></i> Konsultasi hipertensi</li>
                            <li><i class="fas fa-check"></i> Pemeriksaan kolesterol</li>
                        </ul>
                    </div>
                </div>

                <div class="service-card">
                    <div class="service-header">
                        <i class="fas fa-eye" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h3>Poli Mata</h3>
                    </div>
                    <div class="service-body">
                        <p>Pemeriksaan dan perawatan kesehatan mata dengan teknologi terkini</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Pemeriksaan mata lengkap</li>
                            <li><i class="fas fa-check"></i> Tes ketajaman penglihatan</li>
                            <li><i class="fas fa-check"></i> Pemeriksaan glaukoma</li>
                            <li><i class="fas fa-check"></i> Konsultasi kacamata</li>
                        </ul>
                    </div>
                </div>

                <div class="service-card">
                    <div class="service-header">
                        <i class="fas fa-female" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h3>Poli Kandungan</h3>
                    </div>
                    <div class="service-body">
                        <p>Layanan kesehatan reproduksi wanita dan kehamilan</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Pemeriksaan kehamilan</li>
                            <li><i class="fas fa-check"></i> USG kandungan</li>
                            <li><i class="fas fa-check"></i> Konsultasi KB</li>
                            <li><i class="fas fa-check"></i> Pemeriksaan ginekologi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadwal Dokter -->
        <div id="schedule" class="page">
            <div class="page-header">
                <h2>Jadwal Dokter</h2>
                <p>Lihat jadwal praktik dokter dan buat reservasi sesuai kebutuhan Anda</p>
            </div>

            <div class="schedule-container">
                <div class="doctor-card">
                    <div class="doctor-info">
                        <div class="doctor-avatar">DR</div>
                        <div>
                            <h3>dr. Rina Sari, Sp.PD</h3>
                            <p><strong>Spesialis Penyakit Dalam</strong></p>
                            <p>Poli Umum & Jantung</p>
                        </div>
                    </div>
                    <div class="schedule-grid">
                        <div class="schedule-item"><strong>Senin</strong><br>08:00 - 12:00</div>
                        <div class="schedule-item"><strong>Rabu</strong><br>08:00 - 12:00</div>
                        <div class="schedule-item"><strong>Jumat</strong><br>08:00 - 12:00</div>
                        <div class="schedule-item"><strong>Sabtu</strong><br>08:00 - 11:00</div>
                    </div>
                </div>

                <div class="doctor-card">
                    <div class="doctor-info">
                        <div class="doctor-avatar">DA</div>
                        <div>
                            <h3>dr. Ahmad Wijaya, Sp.A</h3>
                            <p><strong>Spesialis Anak</strong></p>
                            <p>Poli Anak</p>
                        </div>
                    </div>
                    <div class="schedule-grid">
                        <div class="schedule-item"><strong>Selasa</strong><br>09:00 - 13:00</div>
                        <div class="schedule-item"><strong>Kamis</strong><br>09:00 - 13:00</div>
                        <div class="schedule-item"><strong>Sabtu</strong><br>09:00 - 12:00</div>
                    </div>
                </div>

                <div class="doctor-card">
                    <div class="doctor-info">
                        <div class="doctor-avatar">DM</div>
                        <div>
                            <h3>dr. Maya Putri, Sp.KG</h3>
                            <p><strong>Spesialis Kedokteran Gigi</strong></p>
                            <p>Poli Gigi</p>
                        </div>
                    </div>
                    <div class="schedule-grid">
                        <div class="schedule-item"><strong>Senin</strong><br>13:00 - 17:00</div>
                        <div class="schedule-item"><strong>Selasa</strong><br>13:00 - 17:00</div>
                        <div class="schedule-item"><strong>Kamis</strong><br>13:00 - 17:00</div>
                        <div class="schedule-item"><strong>Sabtu</strong><br>13:00 - 16:00</div>
                    </div>
                </div>

                <div class="doctor-card">
                    <div class="doctor-info">
                        <div class="doctor-avatar">DB</div>
                        <div>
                            <h3>dr. Budi Santoso, Sp.M</h3>
                            <p><strong>Spesialis Mata</strong></p>
                            <p>Poli Mata</p>
                        </div>
                    </div>
                    <div class="schedule-grid">
                        <div class="schedule-item"><strong>Rabu</strong><br>14:00 - 18:00</div>
                        <div class="schedule-item"><strong>Jumat</strong><br>14:00 - 18:00</div>
                        <div class="schedule-item"><strong>Sabtu</strong><br>08:00 - 12:00</div>
                    </div>
                </div>

                <div class="doctor-card">
                    <div class="doctor-info">
                        <div class="doctor-avatar">DS</div>
                        <div>
                            <h3>dr. Sari Indah, Sp.OG</h3>
                            <p><strong>Spesialis Obstetri & Ginekologi</strong></p>
                            <p>Poli Kandungan</p>
                        </div>
                    </div>
                    <div class="schedule-grid">
                        <div class="schedule-item"><strong>Senin</strong><br>14:00 - 18:00</div>
                        <div class="schedule-item"><strong>Rabu</strong><br>14:00 - 18:00</div>
                        <div class="schedule-item"><strong>Jumat</strong><br>14:00 - 18:00</div>
                    </div>
                </div>

                <div class="doctor-card">
                    <div class="doctor-info">
                        <div class="doctor-avatar">DH</div>
                        <div>
                            <h3>dr. Hendra Kusuma, Sp.JP</h3>
                            <p><strong>Spesialis Jantung dan Pembuluh Darah</strong></p>
                            <p>Poli Jantung</p>
                        </div>
                    </div>
                    <div class="schedule-grid">
                        <div class="schedule-item"><strong>Selasa</strong><br>15:00 - 19:00</div>
                        <div class="schedule-item"><strong>Kamis</strong><br>15:00 - 19:00</div>
                        <div class="schedule-item"><strong>Sabtu</strong><br>10:00 - 14:00</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reservasi -->
        <div id="reservation" class="page">
            <div class="page-header">
                <h2>Buat Reservasi</h2>
                <p>Isi form berikut untuk membuat jadwal konsultasi dengan dokter</p>
            </div>

            <div class="form-container">
                <form id="reservationForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="poli">Pilih Poli/Spesialisasi *</label>
                            <select id="poli" required onchange="updateDoctorList()">
                                <option value="">-- Pilih Poli --</option>
                                <option value="umum">Poli Umum</option>
                                <option value="gigi">Poli Gigi</option>
                                <option value="anak">Poli Anak</option>
                                <option value="jantung">Poli Jantung</option>
                                <option value="mata">Poli Mata</option>
                                <option value="kandungan">Poli Kandungan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="dokter">Pilih Dokter *</label>
                            <select id="dokter" required onchange="updateSchedule()">
                                <option value="">-- Pilih Dokter --</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal">Tanggal Reservasi *</label>
                            <input type="date" id="tanggal" required onchange="updateTimeSlots()">
                        </div>
                        <div class="form-group">
                            <label>Jam Tersedia *</label>
                            <div id="timeSlots" class="available-slots">
                                <p style="color: #999; text-align: center;">Pilih poli, dokter, dan tanggal terlebih dahulu</p>
                            </div>
                        </div>
                    </div>

                    <hr style="margin: 2rem 0; border: 1px solid #eee;">

                    <h3 style="margin-bottom: 1rem; color: #333;">Informasi Pasien</h3>
                    
                    <div class="form-group">
                        <label for="namaLengkap">Nama Lengkap *</label>
                        <input type="text" id="namaLengkap" required placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nomorHP">Nomor HP *</label>
                            <input type="tel" id="nomorHP" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group">
                            <label for="tanggalLahir">Tanggal Lahir *</label>
                            <input type="date" id="tanggalLahir" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="rekamMedis">Nomor Rekam Medis (Jika ada)</label>
                        <input type="text" id="rekamMedis" placeholder="Kosongkan jika pasien baru">
                    </div>

                    <div class="form-group">
                        <label for="keluhan">Keluhan Singkat (Opsional)</label>
                        <textarea id="keluhan" rows="3" placeholder="Deskripsikan keluhan Anda secara singkat"></textarea>
                    </div>

                    <div class="loading" id="loadingSubmit">
                        <div class="spinner"></div>
                        <p>Memproses reservasi...</p>
                    </div>

                    <button type="submit" class="cta-button" style="width: 100%; margin-top: 1rem;">
                        <i class="fas fa-calendar-check"></i> Buat Reservasi
                    </button>
                </form>
            </div>
        </div>

        <!-- Cek Status -->
        <div id="check" class="page">
            <div class="page-header">
                <h2>Cek Status Reservasi</h2>
                <p>Masukkan kode booking untuk melihat status reservasi Anda</p>
            </div>

            <div class="form-container">
                <form id="checkForm">
                    <div class="form-group">
                        <label for="kodebooking">Kode Booking</label>
                        <input type="text" id="kodebooking" required placeholder="Masukkan kode booking (contoh: RSV-240728-001)" style="text-transform: uppercase;">
                    </div>
                    
                    <button type="submit" class="cta-button" style="width: 100%;">
                        <i class="fas fa-search"></i> Cek Status
                    </button>
                </form>

                <div id="statusResult" style="display: none; margin-top: 2rem; padding: 2rem; background: rgba(40, 167, 69, 0.1); border-radius: 10px; border-left: 5px solid #28a745;">
                    <h3 style="color: #28a745; margin-bottom: 1rem;">
                        <i class="fas fa-check-circle"></i> Status Reservasi
                    </h3>
                    <div id="reservationDetails"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Success -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 style="text-align: center; color: #28a745; margin-bottom: 1rem;">Reservasi Berhasil!</h2>
            <p style="text-align: center; margin-bottom: 2rem;">Reservasi Anda telah berhasil dibuat dengan detail berikut:</p>
            
            <div id="bookingDetails"></div>
            
            <div class="booking-code">
                <div>Kode Booking Anda:</div>
                <div id="generatedCode"></div>
            </div>
            
            <p style="text-align: center; font-size: 0.9rem; color: #666; margin-top: 1rem;">
                Kode booking telah dikirim ke WhatsApp Anda. Simpan kode ini untuk keperluan check-in di klinik.
            </p>
            
            <div style="text-align: center; margin-top: 2rem;">
                <button class="cta-button" onclick="closeModal()">Tutup</button>
                <a href="https://wa.me/628888999999" target="_blank" class="whatsapp-btn" style="margin-left: 1rem;">
                    <i class="fab fa-whatsapp"></i> Chat WhatsApp
                </a>
            </div>
        </div>
    </div>

    <script>
        // Data dokter dan jadwal
        const doctors = {
            umum: [
                { id: 'dr-rina', name: 'dr. Rina Sari, Sp.PD', schedule: { 'monday': ['08:00', '09:00', '10:00', '11:00'], 'wednesday': ['08:00', '09:00', '10:00', '11:00'], 'friday': ['08:00', '09:00', '10:00', '11:00'], 'saturday': ['08:00', '09:00', '10:00'] } }
            ],
            gigi: [
                { id: 'dr-maya', name: 'dr. Maya Putri, Sp.KG', schedule: { 'monday': ['13:00', '14:00', '15:00', '16:00'], 'tuesday': ['13:00', '14:00', '15:00', '16:00'], 'thursday': ['13:00', '14:00', '15:00', '16:00'], 'saturday': ['13:00', '14:00', '15:00'] } }
            ],
            anak: [
                { id: 'dr-ahmad', name: 'dr. Ahmad Wijaya, Sp.A', schedule: { 'tuesday': ['09:00', '10:00', '11:00', '12:00'], 'thursday': ['09:00', '10:00', '11:00', '12:00'], 'saturday': ['09:00', '10:00', '11:00'] } }
            ],
            jantung: [
                { id: 'dr-hendra', name: 'dr. Hendra Kusuma, Sp.JP', schedule: { 'tuesday': ['15:00', '16:00', '17:00', '18:00'], 'thursday': ['15:00', '16:00', '17:00', '18:00'], 'saturday': ['10:00', '11:00', '12:00', '13:00'] } }
            ],
            mata: [
                { id: 'dr-budi', name: 'dr. Budi Santoso, Sp.M', schedule: { 'wednesday': ['14:00', '15:00', '16:00', '17:00'], 'friday': ['14:00', '15:00', '16:00', '17:00'], 'saturday': ['08:00', '09:00', '10:00', '11:00'] } }
            ],
            kandungan: [
                { id: 'dr-sari', name: 'dr. Sari Indah, Sp.OG', schedule: { 'monday': ['14:00', '15:00', '16:00', '17:00'], 'wednesday': ['14:00', '15:00', '16:00', '17:00'], 'friday': ['14:00', '15:00', '16:00', '17:00'] } }
            ]
        };

        // Data reservasi (simulasi database)
        let reservations = {
            'RSV-240728-001': {
                code: 'RSV-240728-001',
                name: 'John Doe',
                phone: '08123456789',
                poli: 'Poli Umum',
                doctor: 'dr. Rina Sari, Sp.PD',
                date: '2024-07-30',
                time: '09:00',
                status: 'Dikonfirmasi',
                complaint: 'Demam dan batuk'
            }
        };

        let selectedTimeSlot = null;

        // Navigation functions
        function showPage(pageId) {
            // Hide all pages
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            
            // Show selected page
            document.getElementById(pageId).classList.add('active');
            
            // Update navigation
            document.querySelectorAll('.nav-links a').forEach(link => {
                link.classList.remove('active');
            });
            
            event.target.classList.add('active');
            
            // Close mobile menu
            document.querySelector('.nav-links').classList.remove('active');
        }

        function toggleMobileMenu() {
            document.querySelector('.nav-links').classList.toggle('active');
        }

        // Form functions
        function updateDoctorList() {
            const poli = document.getElementById('poli').value;
            const dokterSelect = document.getElementById('dokter');
            
            dokterSelect.innerHTML = '<option value="">-- Pilih Dokter --</option>';
            
            if (poli && doctors[poli]) {
                doctors[poli].forEach(doctor => {
                    const option = document.createElement('option');
                    option.value = doctor.id;
                    option.textContent = doctor.name;
                    dokterSelect.appendChild(option);
                });
            }
            
            // Reset schedule and time slots
            updateTimeSlots();
        }

        function updateSchedule() {
            // Set minimum date to today
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            
            document.getElementById('tanggal').min = tomorrow.toISOString().split('T')[0];
            updateTimeSlots();
        }

        function updateTimeSlots() {
            const poli = document.getElementById('poli').value;
            const dokterID = document.getElementById('dokter').value;
            const tanggal = document.getElementById('tanggal').value;
            const timeSlotsContainer = document.getElementById('timeSlots');
            
            if (!poli || !dokterID || !tanggal) {
                timeSlotsContainer.innerHTML = '<p style="color: #999; text-align: center;">Pilih poli, dokter, dan tanggal terlebih dahulu</p>';
                return;
            }
            
            const doctor = doctors[poli].find(d => d.id === dokterID);
            const selectedDate = new Date(tanggal);
            const dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
            const dayName = dayNames[selectedDate.getDay()];
            
            if (!doctor.schedule[dayName]) {
                timeSlotsContainer.innerHTML = '<p style="color: #999; text-align: center;">Dokter tidak praktik pada hari ini</p>';
                return;
            }
            
            const timeSlots = doctor.schedule[dayName];
            timeSlotsContainer.innerHTML = '';
            
            timeSlots.forEach(time => {
                const slot = document.createElement('div');
                slot.className = 'time-slot';
                slot.textContent = time;
                slot.onclick = () => selectTimeSlot(slot, time);
                
                // Simulate some slots being unavailable (random)
                if (Math.random() < 0.2) {
                    slot.classList.add('unavailable');
                    slot.onclick = null;
                }
                
                timeSlotsContainer.appendChild(slot);
            });
        }

        function selectTimeSlot(element, time) {
            // Remove previous selection
            document.querySelectorAll('.time-slot.selected').forEach(slot => {
                slot.classList.remove('selected');
            });
            
            // Select current slot
            element.classList.add('selected');
            selectedTimeSlot = time;
        }

        // Form submission
        document.getElementById('reservationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!selectedTimeSlot) {
                alert('Silakan pilih jam konsultasi terlebih dahulu');
                return;
            }
            
            const formData = {
                poli: document.getElementById('poli').value,
                dokter: document.getElementById('dokter').value,
                tanggal: document.getElementById('tanggal').value,
                waktu: selectedTimeSlot,
                nama: document.getElementById('namaLengkap').value,
                hp: document.getElementById('nomorHP').value,
                tanggalLahir: document.getElementById('tanggalLahir').value,
                rekamMedis: document.getElementById('rekamMedis').value,
                keluhan: document.getElementById('keluhan').value
            };
            
            // Show loading
            document.getElementById('loadingSubmit').style.display = 'block';
            
            // Simulate API call
            setTimeout(() => {
                document.getElementById('loadingSubmit').style.display = 'none';
                processReservation(formData);
            }, 2000);
        });

        function processReservation(data) {
            // Generate booking code
            const today = new Date();
            const dateStr = today.toISOString().slice(2, 10).replace(/-/g, '');
            const randomNum = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
            const bookingCode = `RSV-${dateStr}-${randomNum}`;
            
            // Get doctor name
            const poli = data.poli;
            const doctorData = doctors[poli].find(d => d.id === data.dokter);
            const doctorName = doctorData.name;
            
            // Store reservation
            reservations[bookingCode] = {
                code: bookingCode,
                name: data.nama,
                phone: data.hp,
                poli: document.getElementById('poli').options[document.getElementById('poli').selectedIndex].text,
                doctor: doctorName,
                date: data.tanggal,
                time: data.waktu,
                status: 'Dikonfirmasi',
                complaint: data.keluhan || '-'
            };
            
            // Show success modal
            showSuccessModal(reservations[bookingCode]);
            
            // Reset form
            document.getElementById('reservationForm').reset();
            selectedTimeSlot = null;
            updateTimeSlots();
        }

        function showSuccessModal(reservation) {
            const modal = document.getElementById('successModal');
            const bookingDetails = document.getElementById('bookingDetails');
            const generatedCode = document.getElementById('generatedCode');
            
            // Format date
            const dateObj = new Date(reservation.date);
            const formattedDate = dateObj.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            bookingDetails.innerHTML = `
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <p><strong>Nama:</strong> ${reservation.name}</p>
                    <p><strong>Poli:</strong> ${reservation.poli}</p>
                    <p><strong>Dokter:</strong> ${reservation.doctor}</p>
                    <p><strong>Tanggal:</strong> ${formattedDate}</p>
                    <p><strong>Jam:</strong> ${reservation.time}</p>
                    <p><strong>Status:</strong> <span style="color: #28a745; font-weight: bold;">${reservation.status}</span></p>
                </div>
            `;
            
            generatedCode.textContent = reservation.code;
            modal.style.display = 'block';
        }

        // Check status form
        document.getElementById('checkForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const bookingCode = document.getElementById('kodebooking').value.toUpperCase();
            const statusResult = document.getElementById('statusResult');
            const reservationDetails = document.getElementById('reservationDetails');
            
            if (reservations[bookingCode]) {
                const reservation = reservations[bookingCode];
                
                // Format date
                const dateObj = new Date(reservation.date);
                const formattedDate = dateObj.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                reservationDetails.innerHTML = `
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div>
                            <p><strong>Kode Booking:</strong></p>
                            <p style="color: #667eea; font-weight: bold; font-size: 1.1rem;">${reservation.code}</p>
                        </div>
                        <div>
                            <p><strong>Status:</strong></p>
                            <p style="color: #28a745; font-weight: bold;">${reservation.status}</p>
                        </div>
                        <div>
                            <p><strong>Nama Pasien:</strong></p>
                            <p>${reservation.name}</p>
                        </div>
                        <div>
                            <p><strong>Nomor HP:</strong></p>
                            <p>${reservation.phone}</p>
                        </div>
                        <div>
                            <p><strong>Poli:</strong></p>
                            <p>${reservation.poli}</p>
                        </div>
                        <div>
                            <p><strong>Dokter:</strong></p>
                            <p>${reservation.doctor}</p>
                        </div>
                        <div>
                            <p><strong>Tanggal:</strong></p>
                            <p>${formattedDate}</p>
                        </div>
                        <div>
                            <p><strong>Jam:</strong></p>
                            <p>${reservation.time}</p>
                        </div>
                    </div>
                    ${reservation.complaint !== '-' ? `
                        <div style="margin-top: 1rem; padding: 1rem; background: rgba(102, 126, 234, 0.1); border-radius: 8px;">
                            <p><strong>Keluhan:</strong></p>
                            <p>${reservation.complaint}</p>
                        </div>
                    ` : ''}
                    <div style="margin-top: 2rem; padding: 1rem; background: rgba(255, 193, 7, 0.1); border-radius: 8px; border-left: 4px solid #ffc107;">
                        <p><strong>Catatan:</strong> Harap datang 15 menit sebelum jadwal konsultasi. Bawa identitas diri dan kartu BPJS/asuransi jika ada.</p>
                    </div>
                `;
                
                statusResult.style.display = 'block';
            } else {
                statusResult.innerHTML = `
                    <div style="background: rgba(220, 53, 69, 0.1); padding: 2rem; border-radius: 10px; border-left: 5px solid #dc3545; text-align: center;">
                        <h3 style="color: #dc3545; margin-bottom: 1rem;">
                            <i class="fas fa-times-circle"></i> Kode Booking Tidak Ditemukan
                        </h3>
                        <p>Kode booking yang Anda masukkan tidak valid atau tidak ditemukan dalam sistem.</p>
                        <p style="margin-top: 1rem;">Silakan periksa kembali kode booking atau hubungi klinik di <strong>(021) 8888-9999</strong></p>
                    </div>
                `;
                statusResult.style.display = 'block';
            }
        });

        function closeModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('successModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set minimum date for reservation
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            document.getElementById('tanggal').min = tomorrow.toISOString().split('T')[0];
            
            // Set maximum birth date (today)
            document.getElementById('tanggalLahir').max = today.toISOString().split('T')[0];
        });

        // Format phone number input
        document.getElementById('nomorHP').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('0')) {
                e.target.value = value;
            } else if (value.startsWith('62')) {
                e.target.value = '0' + value.substring(2);
            }
        });

        // Format booking code input
        document.getElementById('kodebooking').addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    </script>
</body>
</html>