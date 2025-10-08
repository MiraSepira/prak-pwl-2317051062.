<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f5f5f5;
        }
        .profile-card {
            text-align: center;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 300px;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            border: 3px solid #ccc;
        }
        .profile-data {
            background: #ddd;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <!-- Ganti 'profile.jpg' dengan foto asli di folder public -->
        <img src="{{ asset('images/mira.jpg') }}" alt="Profile" class="profile-img">

        <div class="profile-data">Nama: {{ $nama }}</div>
        <div class="profile-data">Kelas: {{ $kelas }}</div>
        <div class="profile-data">NPM: {{ $npm }}</div>
    </div>
</body>
</html>
