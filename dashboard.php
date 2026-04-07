<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: ../index.php"); // Tendang balik kalau belum login
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Platform Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { height: 100vh; background: #212529; color: white; padding-top: 20px; position: fixed; width: 250px; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #343a40; color: white; border-left: 4px solid #0d6efd; }
        .main-content { margin-left: 250px; padding: 30px; }
    </style>
</head>
<body>

<!-- Sidebar Menu (Sesuai Diagram Task) -->
<div class="sidebar">
    <h4 class="text-center fw-bold mb-4 text-primary">PLATFORM</h4>
    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="profile.php">👤 Profile Saya</a>
    <hr>
    <a href="courses.php">📚 Materi & Course</a>
    <a href="battle.php">⚔️ Battle Room</a>
    <a href="social.php">🌐 Social Feed</a>
    <a href="project.php">📁 Project Akhir</a>
    <hr>
    <a href="../logout.php" class="text-danger">🚪 Keluar</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Halo, <b><?= $_SESSION['user']; ?></b>! 👋</h2>
        <span class="badge bg-primary p-2">Siswa Aktif</span>
    </div>

    <div class="row">
        <!-- Task 2: Performa Dashboard -->
        <div class="col-md-4">
            <div class="card bg-primary text-white p-3 mb-4 shadow-sm border-0">
                <h5>Total Poin</h5>
                <h2>1.250 P</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white p-3 mb-4 shadow-sm border-0">
                <h5>Course Selesai</h5>
                <h2>4 Materi</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark p-3 mb-4 shadow-sm border-0">
                <h5>Badge Saat Ini</h5>
                <h2 style="font-size: 1.5rem;">Beginner Dev</h2>
            </div>
        </div>
    </div>

    <div class="card p-4 mt-2">
        <h4>Aktivitas Terbaru</h4>
        <p class="text-muted">Kamu baru saja menyelesaikan modul "Dasar HTML". Teruskan!</p>
    </div>
</div>

</body>
</html>