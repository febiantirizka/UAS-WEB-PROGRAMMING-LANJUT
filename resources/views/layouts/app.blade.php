<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sistem Informasi Manajemen Tugas Kuliah</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    font-family:Poppins,sans-serif;
}

body{
    background:#f5f7fb;
}

.sidebar{

    position:fixed;
    left:0;
    top:0;

    width:260px;
    height:100vh;

    background:#111827;

    color:white;

}

.sidebar .logo{

    padding:25px;
    text-align:center;

    font-size:22px;
    font-weight:bold;

    border-bottom:1px solid rgba(255,255,255,.1);

}

.sidebar a{

    display:block;

    color:#d1d5db;

    padding:16px 25px;

    text-decoration:none;

    transition:.3s;

    font-size:16px;

}

.sidebar a:hover{

    background:#2563eb;
    color:white;

    padding-left:35px;

}

.content{

    margin-left:260px;

    padding:30px;

}

.topbar{

    background:white;

    border-radius:15px;

    padding:20px 30px;

    margin-bottom:25px;

    box-shadow:0 5px 20px rgba(0,0,0,.08);

}

.card-dashboard{

    border:none;

    border-radius:18px;

    color:white;

    overflow:hidden;

    transition:.3s;

}

.card-dashboard:hover{

    transform:translateY(-5px);

}

.card-dashboard .card-body{

    padding:25px;

}

.card-dashboard i{

    font-size:45px;

    opacity:.4;

    float:right;

}

.card{

    border:none;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);

}

.table th{

    background:#2563eb;
    color:white;

}

.btn{

    border-radius:10px;

}

.progress{

    height:10px;

}

canvas{

    max-height:350px;

}

</style>

</head>

<body>

<div class="sidebar">

    <div class="logo">

        🎓 Tugas Kuliah

    </div>

    <a href="/">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="/tugas">
        <i class="bi bi-journal-text"></i>
        Daftar Tugas
    </a>

    <a href="/matakuliah">
        <i class="bi bi-book"></i>
        Mata Kuliah
    </a>

    <a href="/deadline">
        <i class="bi bi-calendar-event"></i>
        Deadline
    </a>

    <a href="/profil">
        <i class="bi bi-person-circle"></i>
        Profil
    </a>

    <hr class="text-secondary">

    <a href="/logout">
        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>

</div>

<div class="content">

<div class="topbar d-flex justify-content-between align-items-center">

<div>

<h3 class="mb-1 fw-bold">

Sistem Informasi Manajemen Tugas Kuliah

</h3>

<span class="text-muted">

Dashboard Mahasiswa

</span>

</div>

<div>

<i class="bi bi-person-circle fs-2"></i>

</div>

</div>

@yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>