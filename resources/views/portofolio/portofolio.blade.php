<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portofolio</title>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #e5e5e5;
        }

        .container {
            width: 75%;
            margin: auto;
            background-color: #bcd7df;
        }

        /* NAVBAR */
        .navbar {
            background-color: #7fa9b8;
            padding: 15px 30px;
            display: flex;
            align-items: center;
        }

        .logo {
    font-size: 22px;   
    font-weight: bold;
    color: white;
}
        .navbar {
    background-color: #7fa9b8;
    padding: 12px 25px;
    display: flex;
    align-items: center;
}

     menu {
    margin-left: auto;
}

.menu a {
    color: white;
    text-decoration: none;
    font-size: 14px;
    margin-left: 25px;  
}

.menu a:hover {
    text-decoration: underline;
}

        /* SECTION */
        .section {
            padding: 40px;
        }

        /* PROFILE */
        .profile {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
            background-color: #bcd7df;
            padding: 60px 40px;
        }

        .foto {
            width: 200px;
            height: 200px;
            background-color: #6f9fb2;
            overflow: hidden;
            border-radius: 10px;
            border: 5px solid white;
        }

        .profile-text {
            text-align: left;
        }

        .profile-text h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .profile-text h3 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        /* WARNA SECTION */
        .about {
            background-color: #c9d6e3;
            text-align: center;
        }

        .experience {
            background-color: #bcd7df;
            text-align: center;
        }

        .skills {
            background-color: #8fb9cc;
            text-align: center;
        }

        .project {
            background-color: #a7cfd8;
            text-align: center;
        }

        .contact {
            text-align: center;
        }

        ul {
            display: inline-block;
            text-align: left;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- NAVBAR -->
   <div class="navbar">
    <div class="logo">Portofolio</div>

    <div class="menu">
        <a href="#home">Home</a>
        <a href="#about">About Me</a>
        <a href="#experience">Experience</a>
        <a href="#skills">Skills</a>
        <a href="#project">Project</a>
        <a href="#contact">Contact</a>
    </div>
</div>
    <!-- PROFILE -->
    @if($profile && $profile->foto_profile)
    <img src="{{ asset('storage/' . $profile->foto_profile) }}" width="200">
    @else
    <p>Foto belum ada</p>
    @endif

        <div class="profile-text">
            <h2>My Portofolio</h2>
            <h3>Arini Fitria Wulandari</h3>
            <p>Aktif - Disiplin - Kreatif - Semangat</p>
        </div>
    </div>

    <!-- ABOUT -->
    <div class="section about" id="about">
        <h3>About Me</h3>
        <p>
            Saya adalah pribadi yang aktif, disiplin, dan senang mencoba hal baru.
            Saya memiliki minat dalam kegiatan positif seperti memasak, berenang, dan olahraga.
            Saya suka belajar hal baru dan terus mengembangkan diri.
        </p>
    </div>

    <!-- EXPERIENCE -->
    <div class="section experience" id="experience">
        <h3>Experience</h3>
        <ul>
            <li>Memiliki pengalaman memasak makanan sederhana di rumah</li>
            <li>Berenang sebagai olahraga favorit</li>
            <li>Melakukan olahraga untuk menjaga kesehatan</li>
            <li>Pernah mengikuti kegiatan kelompok di sekolah yang melatih kerja sama dan tanggung jawab</li>
            <li>Pernah mengikuti PAM RED GUARD di Bandara Wiriadinata Tasikmalaya 
     yang melatih kedisiplinan, tanggung jawab, kerja sama tim, dan kesiapsiagaan</li>
        </ul>
    </div>

    <!-- SKILLS -->
    <div class="section skills" id="skills">
        <h3>Skills</h3>
        <ul>
            <li>Memasak</li>
            <li>Berenang</li>
            <li>Olahraga</li>
            <li>Disiplin</li>
            <li>Tanggung Jawab</li>
            <li>Kerja Sama Tim</li>
            <li>Komunikasi</li>
            <li>Kreatif</li>
        </ul>
    </div>

    <!-- PROJECT -->
    <div class="section project" id="project">
        <h3>Project</h3>
        <ul>
            <li>Membuat makanan sederhana seperti nasi goreng, mie goreng, dan cemilan ringan</li>
            <li>Melakukan latihan berenang</li>
            <li>Menjalankan kegiatan olahraga mingguan</li>
            <li>Mengikuti kegiatan sekolah yang melatih kerja sama</li>
            <li>Mengikuti PAM RED GUARD di Bandara Wiriadinata Tasikmalaya
     sebagai pengalaman kegiatan yang membangun disiplin dan tanggung jawab</li>
        </ul>
    </div>

    <!-- CONTACT -->
    <div class="section contact" id="contact">
        <h3>Contact</h3>
        <p>Nama : Arini Fitria Wulandari</p>
        <p>Instagram : @username</p>
        <p>WhatsApp : 08xxxxxxxxxx</p>
        <p>Email : email@gmail.com</p>
    </div>

</div>

</body>
</html>