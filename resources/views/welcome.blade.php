<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hadirfkip</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* Reset dan Basic Styling */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif; /* Menggunakan font Poppins */
    background-color: #ffffff; /* Latar belakang putih */
    color: #333;
    line-height: 1.6;
    overflow-x: hidden; /* Mencegah scroll horizontal karena gelombang */
    position: relative; /* Dibutuhkan agar z-index wave bekerja */
    min-height: 100vh; /* Pastikan body minimal setinggi viewport */
}

/* Container Utama */
.container {
    display: flex;
    align-items: center; /* Konten vertikal di tengah */
    justify-content: space-between; /* Beri jarak antara kiri dan kanan */
    max-width: 1200px; /* Lebar maksimum konten */
    margin: 0 auto; /* Pusatkan container */
    padding: 60px 40px; /* Padding atas/bawah dan kiri/kanan */
    position: relative; /* Agar konten di atas wave */
    z-index: 1;
    /* Menggunakan min-height agar footer wave tidak menutupi konten terlalu banyak */
    min-height: calc(100vh - 150px); /* 150px adalah tinggi wave */
}

/* Konten Kiri (Teks dan Tombol) */
.content-left {
    flex-basis: 45%; /* Lebar area kiri */
    padding-right: 30px; /* Jarak dari konten kanan */
}

.content-left h1 {
    font-size: 2.8rem; /* Ukuran font judul */
    font-weight: 700; /* Ketebalan font judul */
    color: orange; /* Warna biru keunguan */
    margin-bottom: 20px;
    line-height: 1.2; /* Jarak antar baris judul */
}

.content-left p {
    font-size: 1rem; /* Ukuran font paragraf */
    color: #555; /* Warna abu-abu untuk teks */
    margin-bottom: 35px;
}

/* Tombol */
.buttons {
    display: flex; /* Susun tombol berdampingan */
    gap: 15px; /* Jarak antar tombol */
}

.btn {
    padding: 12px 30px; /* Ukuran padding tombol */
    border: none; /* Hapus border default */
    border-radius: 25px; /* Buat sudut tombol melengkung */
    font-size: 0.95rem; /* Ukuran font tombol */
    font-weight: 600; /* Ketebalan font tombol */
    cursor: pointer; /* Ubah kursor saat hover */
    transition: background-color 0.3s ease, transform 0.2s ease; /* Animasi halus */
    text-transform: uppercase; /* Huruf besar */
    letter-spacing: 0.5px; /* Jarak antar huruf */
    text-decoration: none; /* Hapus underline default pada link tombol */
}

.btn:hover {
    transform: translateY(-2px); /* Efek sedikit naik saat hover */
}

.btn-admin {
    background-color: orange; /* Warna biru tua untuk Admin */
    color: #ffffff; /* Teks putih */
}
.btn-admin:hover {
    background-color: orange; /* Warna lebih gelap saat hover */
}

.btn-staff {
    background-color:rgb(255, 215, 146); /* Warna biru muda/abu untuk Staff */
    color: orange; /* Teks biru tua */
    border: 1px solidrgb(0, 0, 0); /* Border tipis */
}
.btn-staff:hover {
    background-color:rgb(255, 215, 146); /* Warna sedikit lebih gelap saat hover */
}

/* Konten Kanan (Sekarang Teks "Rekamfkip") */
.content-right {
    flex-basis: 55%; /* Lebar area kanan */
    text-align: center; /* Pusatkan teks */
    padding-left: 30px; /* Beri jarak dari konten kiri */
}

/* Style untuk H1 di content-right */
.content-right h1 {
    font-size: 2.8rem; /* Ukuran font sama dengan H1 kiri */
    font-weight: 700; /* Ketebalan font sama */
    color: orange; /* Warna sama */
    line-height: 1.2; /* Jarak baris sama */
    /* font-family diwarisi dari body */
}

/* Menghilangkan underline pada link di content-right */
.content-right a {
  text-decoration: none; /* Hapus garis bawah */
}


/* Wadah Gelombang */
.wave-container {
    position: absolute; /* Posisi absolut relatif terhadap body */
    bottom: 0;
    left: 0;
    width: 100%;
    overflow: hidden; /* Sembunyikan bagian SVG yang keluar */
    line-height: 0; /* Hapus spasi ekstra dari SVG */
    z-index: 0; /* Taruh di belakang konten */
}

.wave-container svg {
    position: relative;
    display: block;
    width: calc(100% + 1.3px); /* Sedikit lebih lebar untuk menghindari celah */
    height: 150px; /* Tinggi gelombang */
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        flex-direction: column; /* Tumpuk konten */
        text-align: center; /* Pusatkan teks */
        padding: 40px 20px;
        min-height: calc(100vh - 100px); /* Sesuaikan tinggi minimal untuk wave yg lebih kecil */
    }

    .content-left {
        padding-right: 0; /* Hapus padding */
        margin-bottom: 40px; /* Jarak bawah */
        flex-basis: auto; /* Hapus lebar tetap */
        order: 2; /* Teks di bawah */
    }

    .content-left h1 {
        font-size: 2.2rem; /* Perkecil font judul kiri */
    }

    .content-right {
        flex-basis: auto; /* Hapus lebar tetap */
        margin-bottom: 30px; /* Jarak bawah */
        order: 1; /* Teks "Rekamfkip" di atas */
        padding-left: 0; /* Hapus padding */
    }

    /* Sesuaikan H1 kanan di mobile */
    .content-right h1 {
        font-size: 2.2rem; /* Perkecil font judul kanan */
    }


    .buttons {
        justify-content: center; /* Pusatkan tombol */
    }

    .wave-container svg {
        height: 100px; /* Perkecil tinggi gelombang */
    }
}

</style>
</head>

<body>
    <div class="container">
        <div class="content-left">
            <h1>PRESENSI<br>FAKULTAS KIP</h1>
            <p>
            Sistem Presensi Online ini dirancang khusus untuk dosen dan staff
            Fakultas Keguruan dan Ilmu Pendidikan (FKIP) Universitas Dehasen Bengkulu
            </p>
            <div class="buttons">
                <a href="/login" class="btn btn-admin">Admin</a>
                <a href="/login-staff" class="btn btn-staff">Staff</a>
            </div>
        </div>
        <div class="content-right">
           <a href="https://hadirfkip.site/"><h1>hadirfkip.site</h1></a>
        </div>
    </div>

</body>
</html>