<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio Amel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
html {
    scroll-behavior: smooth;
}

body {
    background: #f9f6fb;
    font-family: 'Segoe UI', sans-serif;
}

section {
    padding: 80px 0;
    scroll-margin-top: 90px; /* biar ga ketutup navbar */
}

/* NAVBAR */
.navbar {
    background: linear-gradient(45deg, #dba4d8, #c58ac5);
}

/* HERO */
.hero {
    text-align: center;
    padding-top: 120px;
}

.profile-img {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    margin-bottom: 20px;
}

/* CARD */
.card-custom {
    border: none;
    border-radius: 20px;
    padding: 20px;
    background: #ffffff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card-custom:hover {
    transform: translateY(-5px);
}

.skill-item {
    background: #dba4d8;
    color: white;
    padding: 15px;
    border-radius: 15px;
}

.project-img {
    height: 180px;
    object-fit: cover;
    border-radius: 15px;
}

.contact-box {
    background: white;
    padding: 25px;
    border-radius: 20px;
    display: inline-block;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top navbar-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#beranda">PORTFOLIO</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                <li class="nav-item"><a class="nav-link" href="#project">Project</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section id="beranda" class="hero">
<div class="container">

<!-- FOTO FIX -->
<img src="{{ $user->profile->foto_profil 
    ? asset('storage/' . $user->profile->foto_profil) 
    : asset('images/foto.png') }}" 
class="profile-img">

<h2>{{ $user->profile->username ?? 'Amel' }}</h2>
<p class="text-muted">{{ $user->profile->ringkasan_bio ?? 'Web Developer' }}</p>

</div>
</section>

<!-- ABOUT -->
<section id="about" class="text-center">
<div class="container">

<h3>About Me</h3>

<p class="mt-3">
{{ $user->profile->ringkasan_bio ?? '-' }}
</p>

<p><strong>Visi:</strong> {{ $user->profile->visi_profesional ?? '-' }}</p>
<p><strong>Misi:</strong> {{ $user->profile->misi_profesional ?? '-' }}</p>

</div>
</section>

<!-- SKILLS -->
<section id="skills">
<div class="container text-center">

<h3>Skills</h3>

<div class="row mt-4">
@foreach($user->skills as $skill)
<div class="col-md-4 mb-3">
<div class="skill-item">
<strong>{{ $skill->nama_skill }}</strong><br>
<small>{{ $skill->tingkat_kemampuan }}</small>
</div>
</div>
@endforeach
</div>

</div>
</section>

<!-- EXPERIENCE -->
<section id="experience" class="bg-white">
<div class="container text-center">

<h3>Experience</h3>

<div class="row mt-4">
@foreach($user->experiences as $exp)
<div class="col-md-6 mb-3">
<div class="card-custom">

<strong>{{ $exp->posisi }}</strong><br>
{{ $exp->nama_organisasi }}<br>
<small>{{ $exp->tanggal_mulai }} - {{ $exp->tanggal_akhir }}</small>

</div>
</div>
@endforeach
</div>

</div>
</section>

<!-- PROJECT -->
<section id="project">
<div class="container text-center">

<h3>Projects</h3>

<div class="row mt-4">
@foreach($user->projects as $project)
<div class="col-md-4 mb-4">

<div class="card-custom">

@if($project->gambar)
<img src="{{ asset('storage/' . $project->gambar) }}" class="project-img w-100 mb-3">
@endif

<strong>{{ $project->project_title }}</strong>
<p>{{ $project->project_type }}</p>
<small>{{ $project->tanggal_mulai }} - {{ $project->tanggal_akhir }}</small>

<p class="mt-2">{{ $project->deskripsi }}</p>

</div>

</div>
@endforeach
</div>

</div>
</section>

<!-- CONTACT -->
<section id="contact" class="text-center bg-white">
<div class="container">

<h3>Contact</h3>

<div class="contact-box mt-3">

<p>📧 {{ $user->profile->email ?? '-' }}</p>
<p>📞 {{ $user->profile->no_telepon ?? '-' }}</p>
<p>📍 {{ $user->profile->location ?? '-' }}</p>

</div>

</div>
</section>

<footer class="text-center py-3 bg-dark text-white">
© 2026 Amel Septiyani
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>