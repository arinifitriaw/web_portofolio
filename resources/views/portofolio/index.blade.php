<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portofolio</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#e6e6e6;">

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#7ea1b2;">
    <div class="container">
        <a class="navbar-brand fw-bold text-white">Portofolio</a>

        <div class="ms-auto">
            <a class="text-white me-3 text-decoration-none" href="#home">Home</a>
            <a class="text-white me-3 text-decoration-none" href="#about">About Me</a>
            <a class="text-white me-3 text-decoration-none" href="#experience">Experience</a>
            <a class="text-white me-3 text-decoration-none" href="#skills">Skills</a>
            <a class="text-white me-3 text-decoration-none" href="#project">Project</a>
            <a class="text-white text-decoration-none" href="#contact">Contact</a>
        </div>
    </div>
</nav>

{{-- HOME --}}
<section id="home" class="py-5" style="background:#9fb6c0;">
    <div class="container d-flex align-items-center justify-content-center gap-5">

        {{-- FOTO --}}
       
    @if($profile && $profile->foto_profile)
    <img src="{{ asset('storage/' . $profile->foto_profile) }}" width="200">
    @else
    <p>Foto belum ada</p>
    @endif
        {{-- TEXT --}}
        <div>
            <h2 class="fw-bold">My Portofolio</h2>
            <h4>{{ $profile->username ?? '' }}</h4>
            <p>Aktif - Disiplin - Kreatif - Semangat</p>
        </div>

    </div>
</section>

{{-- ABOUT --}}
<section id="about" class="py-5 text-center" style="background:#c5d1d8;">
    <div class="container">
        <h4 class="fw-bold">About Me</h4>
        <p>
            {{ $profile->ringkasan_bio ?? '' }}
        </p>
    </div>
</section>

{{-- EXPERIENCE --}}
<section id="experience" class="py-5 text-center" style="background:#9fb6c0;">
    <div class="container">
        <h4 class="fw-bold">Experience</h4>

        @foreach($experiences as $exp)
            <div class="card p-3 mt-3">
                <h5>{{ $exp->posisi }}</h5>
                <b>{{ $exp->nama_organisasi }}</b>
                <p>{{ $exp->tanggal_mulai }} - {{ $exp->tanggal_akhir }}</p>
                <p>{{ $exp->deskripsi }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- SKILLS --}}
<section id="skills" class="py-5 text-center" style="background:#c5d1d8;">
    <div class="container">
        <h4 class="fw-bold">Skills</h4>

        <div class="row">
            @foreach($skills as $skill)
                <div class="col-md-4">
                    <div class="card p-3 mt-3">
                        <h5>{{ $skill->nama_skill }}</h5>
                        <p>{{ $skill->kategori }}</p>
                        <p>{{ $skill->tingkat_kemampuan }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PROJECT --}}
<section id="project" class="py-5 text-center" style="background:#9fb6c0;">
    <div class="container">
        <h4 class="fw-bold">Project</h4>

        @foreach($projects as $project)
            <div class="card p-3 mt-3">
                <h5>{{ $project->project_title }}</h5>
                <p>{{ $project->project_type }}</p>
                <p>{{ $project->tanggal_mulai }} - {{ $project->tanggal_akhir }}</p>
                <p>{{ $project->deskripsi }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- CONTACT --}}
<section id="contact" class="py-5 text-center" style="background:#c5d1d8;">
    <div class="container">
        <h4 class="fw-bold">Contact</h4>

        @foreach($contacts as $contact)
            <p><b>{{ $contact->jenis_kontak }}</b> : {{ $contact->kontak }}</p>
        @endforeach
    </div>
</section>

</body>
</html>