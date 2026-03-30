<?php
helper('app');
$company = company();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Admin Panel'; ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
            padding-top: 75px;
            font-family: 'Segoe UI', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
        }

        .nav-link {
            color: #64748b !important;
            font-weight: 500;
            margin-right: 10px;
            position: relative;
        }

        .nav-link.active {
            color: #0d6efd !important;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 100%;
            height: 3px;
            background: #0d6efd;
            border-radius: 3px;
        }

        /* CARD STYLE */
        .card-custom {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .card-title {
            font-weight: 600;
            color: #1e293b;
        }

        /* HEADER SECTION */
        .page-header {
            margin-bottom: 25px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 600;
            color: #0f172a;
        }

        .breadcrumb {
            font-size: 13px;
            margin-bottom: 0;
        }

        /* ========================= */
        /* DARK MODE */
        /* ========================= */

        body[data-theme="dark"] {
            background-color: #0f172a;
            color: #e2e8f0;
        }

        /* NAVBAR */
        body[data-theme="dark"] .navbar {
            background: rgba(15, 23, 42, 0.9);
        }

        /* CARD */
        body[data-theme="dark"] .card,
        body[data-theme="dark"] .card-custom {
            background-color: #1e293b;
            color: #e2e8f0;
        }

        /* TEXT */
        body[data-theme="dark"] .text-muted {
            color: #94a3b8 !important;
        }

        /* TABLE */
        body[data-theme="dark"] .table {
            color: #e2e8f0;
        }

        body[data-theme="dark"] .table thead {
            background-color: #1e293b;
        }

        /* INPUT */
        body[data-theme="dark"] .form-control,
        body[data-theme="dark"] .form-select,
        body[data-theme="dark"] .input-group-text {
            background-color: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }

        /* DROPDOWN */
        body[data-theme="dark"] .dropdown-menu {
            background-color: #1e293b;
            color: #e2e8f0;
        }

        /* LINK */
        body[data-theme="dark"] .nav-link {
            color: #cbd5f5 !important;
        }

        /* ACTIVE */
        body[data-theme="dark"] .nav-link.active {
            color: #60a5fa !important;
        }

        /* SHADOW */
        body[data-theme="dark"] .card-custom {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>

<body>

    <?php
    $uri = service('uri');
    $segment1 = $uri->getSegment(1);
    $segment2 = $uri->getSegment(2);
    ?>

    <!-- TOPBAR -->
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container-fluid px-4">

            <a class="navbar-brand fw-bold text-primary" href="/dashboard">
                InvoiceApp
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- MENU -->
                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link <?= ($segment1 == 'dashboard') ? 'active' : '' ?>" href="/dashboard">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($segment1 == 'customer') ? 'active' : '' ?>" href="/customer">
                            <i class="bi bi-people"></i> Customer
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($segment1 == 'jasa') ? 'active' : '' ?>" href="/jasa">
                            <i class="bi bi-briefcase"></i> Jasa
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($segment1 == 'invoice') ? 'active' : '' ?>" href="/invoice">
                            <i class="bi bi-receipt"></i> Invoice
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($segment1 == 'report' && $segment2 == 'invoice') ? 'active' : '' ?>" href="/report/invoice">
                            <i class="bi bi-bar-chart"></i> Report
                        </a>
                    </li>

                </ul>

                <!-- RIGHT MENU -->
                <div class="d-flex align-items-center">

                    <!-- Notification (optional future) -->
                    <!-- <button class="btn btn-light me-2">
                        <i class="bi bi-bell"></i>
                    </button> -->

                    <!-- DARK MODE TOGGLE -->
                    <button id="toggleTheme" class="btn btn-light me-2">
                        <i class="bi bi-moon"></i>
                    </button>

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                            <?= company_initial($company['nama_company'] ?? 'Admin') ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/profile">Profile</a></li>
                            <li>
                                <hr>
                            </li>
                            <li><a class="dropdown-item text-danger" href="/logout">Logout</a></li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container-fluid px-4">

        <!-- HEADER -->
        <!-- <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <div class="page-title">Dashboard</div>
                <nav class="breadcrumb">
                    <span class="breadcrumb-item">Home</span>
                    <span class="breadcrumb-item active">Dashboard</span>
                </nav>
            </div>
        </div> -->

        <!-- MAIN CONTENT -->
        <div class="card card-custom p-4">
            <?= $this->renderSection('content'); ?>
        </div>

    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?= $this->renderSection('scripts'); ?>

    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                }
            });
        });
    </script>

    <script>
        const toggleBtn = document.getElementById('toggleTheme');
        const body = document.body;

        // Load saved theme
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme) {
            body.setAttribute('data-theme', savedTheme);
            updateIcon(savedTheme);
        }

        toggleBtn.addEventListener('click', () => {
            let current = body.getAttribute('data-theme');

            if (current === 'dark') {
                body.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                updateIcon('light');
            } else {
                body.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                updateIcon('dark');
            }
        });

        function updateIcon(theme) {
            toggleBtn.innerHTML = theme === 'dark' ?
                '<i class="bi bi-sun"></i>' :
                '<i class="bi bi-moon"></i>';
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.form-delete').forEach(function(form) {

                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Yakin ingin hapus?',
                        text: "Data tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // lanjut submit
                        }
                    });

                });

            });

        });
    </script>

    <!-- TOAST CONTAINER -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">

        <!-- SUCCESS -->
        <div id="toastSuccess" class="toast align-items-center text-bg-success border-0 shadow" role="alert">
            <div class="d-flex">
                <div class="toast-body" id="toastSuccessMessage">
                    Berhasil!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>

        <!-- ERROR -->
        <div id="toastError" class="toast align-items-center text-bg-danger border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body" id="toastErrorMessage">
                    Terjadi kesalahan!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>

    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toastEl = document.getElementById('toastSuccess');
                document.getElementById('toastSuccessMessage').innerText = "<?= session()->getFlashdata('success') ?>";

                const toast = new bootstrap.Toast(toastEl, {
                    delay: 3000
                });
                toast.show();
            });
        </script>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toastEl = document.getElementById('toastError');
                document.getElementById('toastErrorMessage').innerText = "<?= session()->getFlashdata('error') ?>";

                const toast = new bootstrap.Toast(toastEl, {
                    delay: 3000
                });
                toast.show();
            });
        </script>
    <?php endif; ?>

</body>

</html>