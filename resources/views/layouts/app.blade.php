<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- isi title -->
    <title>@yield('title')</title>
    <!-- memanggil file css dan js dari Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="container">
    <!-- isi konten yang kita kirimkan dari views lain -->
    @yield('content')
</div>

</body>

</html>