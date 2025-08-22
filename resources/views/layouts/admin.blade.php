<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Klinik Sehat</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ url('assets/css/admin.css') }}" rel="stylesheet">
</head>

<body>
    <div class="admin-wrapper">
        @include('layouts.partials.admin-sidebar')
        <div class="main-content">
            @include('layouts.partials.admin-navbar')
            <div class="content-body">
                @yield('content')
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        // Navigation functionality
        function showSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => {
                section.style.display = 'none';
            });

            // Show selected section
            const targetSection = document.getElementById(sectionName + '-section');
            if (targetSection) {
                targetSection.style.display = 'block';
            }

            // Update active menu item
            const menuItems = document.querySelectorAll('.nav-link');
            menuItems.forEach(item => {
                item.classList.remove('active');
            });

            // Add active class to clicked menu item
            event.currentTarget.classList.add('active');

            // Update page title and subtitle
            const titles = {
                'dashboard': {
                    title: 'Dashboard',
                    subtitle: 'Selamat datang di sistem manajemen klinik'
                },
                'reservations': {
                    title: 'Manajemen Reservasi',
                    subtitle: 'Kelola reservasi pasien dan jadwal praktik'
                },
                'patients': {
                    title: 'Data Pasien',
                    subtitle: 'Kelola informasi pasien dan rekam medis'
                },
                'doctors': {
                    title: 'Data Dokter',
                    subtitle: 'Kelola informasi dokter dan spesialisasi'
                },
                'schedule': {
                    title: 'Jadwal Praktik',
                    subtitle: 'Atur jadwal praktik dokter dan ketersediaan'
                },
                'services': {
                    title: 'Layanan & Poliklinik',
                    subtitle: 'Kelola layanan medis dan tarif'
                },
                'reports': {
                    title: 'Laporan & Statistik',
                    subtitle: 'Analisis data kunjungan dan pendapatan'
                },
                'settings': {
                    title: 'Pengaturan Sistem',
                    subtitle: 'Konfigurasi sistem dan manajemen pengguna'
                }
            };

            const pageInfo = titles[sectionName] || titles['dashboard'];
            document.getElementById('pageTitle').textContent = pageInfo.title;
            document.getElementById('pageSubtitle').textContent = pageInfo.subtitle;
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading animation to stats cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'all 0.6s ease';

                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150);
            });

            // Add hover effects to action buttons
            const actionButtons = document.querySelectorAll('.action-buttons .btn');
            actionButtons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.1)';
                });

                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });

            // Add click handlers for quick actions
            const quickActions = document.querySelectorAll('.quick-action-card');
            quickActions.forEach(action => {
                action.addEventListener('click', function(e) {
                    e.preventDefault();
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 150);
                });
            });

            // Mobile sidebar toggle
            const toggleSidebar = () => {
                const sidebar = document.querySelector('.sidebar');
                sidebar.classList.toggle('show');
            };

            // Add mobile menu button (for responsive)
            if (window.innerWidth <= 768) {
                const header = document.querySelector('.content-header');
                const mobileToggle = document.createElement('button');
                mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
                mobileToggle.classList.add('btn', 'btn-primary', 'd-md-none');
                mobileToggle.onclick = toggleSidebar;
                header.prepend(mobileToggle);
            }
        });

        // Simulate real-time updates
        function updateStats() {
            const stats = [{
                    element: document.querySelector('.stat-card.reservations .stat-number'),
                    min: 120,
                    max: 150
                },
                {
                    element: document.querySelector('.stat-card.patients .stat-number'),
                    min: 1200,
                    max: 1300
                },
                {
                    element: document.querySelector('.stat-card.doctors .stat-number'),
                    min: 10,
                    max: 15
                },
            ];

            stats.forEach(stat => {
                if (stat.element) {
                    const currentValue = parseInt(stat.element.textContent);
                    const change = Math.floor(Math.random() * 3) - 1; // -1, 0, or 1
                    const newValue = Math.max(stat.min, Math.min(stat.max, currentValue + change));
                    stat.element.textContent = newValue;
                }
            });
        }

        // Update stats every 30 seconds
        setInterval(updateStats, 30000);

        // Form validation and submission handlers
        function handleFormSubmit(formId, callback) {
            const form = document.getElementById(formId);
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    // Show loading state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
                    submitBtn.disabled = true;

                    // Simulate API call
                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        if (callback) callback();

                        // Show success message
                        showNotification('Data berhasil disimpan!', 'success');
                    }, 2000);
                });
            }
        }

        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            document.body.appendChild(notification);

            // Auto dismiss after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.parentNode.removeChild(notification);
                        }
                    }, 150);
                }
            }, 5000);
        }

        // Search functionality
        function setupSearch() {
            const searchInputs = document.querySelectorAll('input[type="text"][placeholder*="Cari"], input[type="text"][placeholder*="cari"]');
            searchInputs.forEach(input => {
                input.addEventListener('keyup', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const table = e.target.closest('.card').querySelector('table tbody');

                    if (table) {
                        const rows = table.querySelectorAll('tr');
                        rows.forEach(row => {
                            const text = row.textContent.toLowerCase();
                            row.style.display = text.includes(searchTerm) ? '' : 'none';
                        });
                    }
                });
            });
        }

        // Initialize search after DOM is loaded
        document.addEventListener('DOMContentLoaded', setupSearch);

        // Filter functionality
        function setupFilters() {
            const filterSelects = document.querySelectorAll('.filter-section select');
            filterSelects.forEach(select => {
                select.addEventListener('change', function() {
                    // Here you would implement the actual filtering logic
                    // For now, just show a notification
                    showNotification('Filter diterapkan', 'info');
                });
            });
        }

        document.addEventListener('DOMContentLoaded', setupFilters);

        // Print functionality
        function printReport() {
            window.print();
        }

        // Export functionality
        function exportData(format) {
            showNotification(`Mengexport data ke format ${format.toUpperCase()}...`, 'info');

            // Simulate export process
            setTimeout(() => {
                showNotification(`Data berhasil diexport ke format ${format.toUpperCase()}!`, 'success');
            }, 2000);
        }

        // Reservation status update
        function updateReservationStatus(bookingCode, status) {
            showNotification(`Status reservasi ${bookingCode} diubah menjadi ${status}`, 'success');
        }

        // Doctor schedule management
        function toggleScheduleStatus(doctorName, day) {
            showNotification(`Jadwal ${doctorName} hari ${day} telah diperbarui`, 'success');
        }

        // Service management
        function toggleServiceStatus(serviceCode, status) {
            showNotification(`Status layanan ${serviceCode} diubah menjadi ${status}`, 'success');
        }

        // Patient management
        function viewPatientDetail(patientId) {
            showNotification(`Membuka detail pasien ${patientId}...`, 'info');
        }

        // Add smooth scrolling for better UX
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                const activeForm = document.querySelector('.section:not([style*="display: none"]) form');
                if (activeForm) {
                    const submitBtn = activeForm.querySelector('button[type="submit"], .btn-primary');
                    if (submitBtn) {
                        submitBtn.click();
                    }
                }
            }

            // Ctrl/Cmd + N for new record
            if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                const activeSection = document.querySelector('.section:not([style*="display: none"])');
                const addBtn = activeSection.querySelector('.btn-primary[data-bs-toggle="modal"]');
                if (addBtn) {
                    addBtn.click();
                }
            }
        });

        // Auto save for forms
        function setupAutoSave() {
            const formInputs = document.querySelectorAll('input, textarea, select');
            formInputs.forEach(input => {
                input.addEventListener('change', function() {
                    // Auto save functionality would go here
                    // For now, just store in localStorage as backup
                    localStorage.setItem('form_backup_' + this.name, this.value);
                });
            });
        }

        document.addEventListener('DOMContentLoaded', setupAutoSave);

        // Real-time clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID');
            const dateString = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            // Update if clock element exists
            const clockElement = document.getElementById('currentTime');
            if (clockElement) {
                clockElement.textContent = `${dateString} - ${timeString}`;
            }
        }

        // Update clock every second
        setInterval(updateClock, 1000);
        updateClock(); // Initial call

        // Performance optimization - lazy loading for charts
        function loadChart(chartContainer) {
            // This would load actual chart libraries and render charts
            // For now, just update the placeholder
            const placeholder = chartContainer.querySelector('.text-center');
            if (placeholder) {
                placeholder.innerHTML = `
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat chart...</p>
                `;

                setTimeout(() => {
                    placeholder.innerHTML = `
                        <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                        <h5>Chart Loaded</h5>
                        <p class="text-muted">Data visualization would appear here</p>
                    `;
                }, 2000);
            }
        }

        // Initialize charts when reports section is shown
        function initializeCharts() {
            const chartContainers = document.querySelectorAll('#reports-section .card-body div[style*="height: 300px"]');
            chartContainers.forEach(loadChart);
        }

        // Load charts when reports section becomes visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.target.id === 'reports-section') {
                    initializeCharts();
                }
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const reportsSection = document.getElementById('reports-section');
            if (reportsSection) {
                observer.observe(reportsSection);
            }
        });
    </script>
</body>

</html>