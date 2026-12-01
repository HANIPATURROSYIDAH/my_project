
@extends('layouts.app')

@section('content')

<style>
    .profile-page {
        background: #f8f7ed;
        color: #173d30;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    .profile-hero {
        background: linear-gradient(rgba(10, 55, 38, .72), rgba(10, 55, 38, .72)),
                    url('https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        padding: 75px 20px;
        color: white;
    }

    .profile-hero h1 {
        font-size: 42px;
        font-weight: 700;
    }

    .profile-container {
        max-width: 1150px;
        margin: 45px auto;
        padding: 0 20px;
    }

    .profile-menu {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
    }

    .profile-menu a {
        display: block;
        padding: 12px;
        color: #245b43;
        text-decoration: none;
        border-radius: 8px;
        margin-bottom: 5px;
    }

    .profile-menu a:hover {
        background: #e8f1e9;
    }

    .profile-content {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
    }

    .profile-content h2 {
        color: #176b4b;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .profile-content p {
        color: #555;
        line-height: 1.8;
    }

    .profile-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 12px;
        margin-top: 15px;
    }

    .profile-section {
        margin-bottom: 45px;
        scroll-margin-top: 30px;
    }
</style>

<div class="profile-page">

    <section class="profile-hero">
        <div class="container">
            <h1>Profil Sekolah</h1>
            <p>Beranda / Profil</p>
            <p>Mengenal lebih dekat SMP Alam NWDI Sembalun</p>
        </div>
    </section>

    <div class="profile-container">
        <div class="row g-4">

            <div class="col-md-3">
                <div class="profile-menu">
                    <h5 class="mb-3">Profil Sekolah</h5>
                    <a href="#sejarah">Sejarah Sekolah</a>
                    <a href="#visi-misi">Visi & Misi</a>
                    <a href="#identitas">Identitas Sekolah</a>
                    <a href="#tujuan">Tujuan Sekolah</a>
                </div>
            </div>

            <div class="col-md-9">
                <div class="profile-content">

                    <section class="profile-section" id="sejarah">
                        <h2>Sejarah Sekolah</h2>
                        <p> 
                            Mengingat pendidikan itu adalah tanggung jawab bersama antara keluarga, sekolah, masyarakat dan pemerintah maka dalam berpartisipasi dalam menyediakan pendidikan berkualitas, Yayasan Syukur Asyhari Sembalun Lawang yang didirikan sejak tahun 2020 akan mengusulkan kepada pemerintah untuk pendirian SMP ALAM NWDI SEMBALUN. Pada prinsipnya SMP Alam NWDI Sembalun akan mulai beroperasi pada Juli 2026 tahun pelajaran 2026-2027.
                        </p>
                        <p>
                            Wilayah Sembalun merupakan kawasan strategis dengan karakteristik unik berupa lembah subur, pegunungan, serta destinasi wisata internasional. Kondisi ini menuntut hadirnya lembaga pendidikan yang tidak hanya berorientasi akademik, tetapi juga mampu menguatkan nilai-nilai keislaman (iman & akhlak), membekali keterampilan bahasa asing, mengembangkan kecintaan terhadap alam dan lingkungan, menyiapkan generasi yang mampu bersaing di era global tanpa kehilangan identitas lokal.
                        </p>
                        <p>
                            Di sisi lain, masyarakat Sembalun dikenal religius dengan keberagaman pemahaman keagamaan serta budaya lokal yang kuat. Oleh karena itu, diperlukan sebuah sekolah yang mampu menjadi titik temu nilai agama, budaya, dan kemajuan zaman. Berdasarkan hal tersebut, direncanakan pendirian SMP ALAM NWDI SEMBALUN sebagai lembaga pendidikan berbasis Pesantren (nilai ke-NWDI-an), Alam, lingkungan, Bahasa, global skil dan kewirausahaan.
                        </p>
                        <p>

                    </section>

                    <section class="profile-section" id="visi-misi">
                        <h2>Visi dan Misi</h2>

                        <h5>Visi</h5>
                        <p>
                            "Terwujudnya generasi beriman, berakhlak, cerdas, dan 
                            berwawasan global berbasis alam dan nilai-nilai NWDI."
                        </p>

                        <h5>Misi</h5>
                        <p>
                            1. Menanamkan nilai keislaman (iman, akhlak, dan ibadah)
                            2. Mengemangkan pembelajaran berbasis alam dan lingkungan
                            3. Meningkatkan kemampuan ahasa asing (Inggris & Arab)
                            4. Menumbuhkan jiwa kewirausahaan sejak Dilindungi
                            5. Mengintegrasikan teknologi dalam pembelajaran
                        </p>
                    </section>

                    <section class="profile-section" id="identitas">
                        <h2>Identitas Sekolah</h2>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="35%">Nama Sekolah</th>
                                    <td>SMP Alam NWDI Sembalun</td>
                                </tr>
                                <tr>
                                    <th>Jenjang Pendidikan</th>
                                    <td>Sekolah Menengah Pertama</td>
                                </tr>
                                <tr>
                                    <th>Kepala Sekolah</th>
                                    <td>Abd. Sabur, S.pd</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>Jalan Raya Sembalun Lawang, Kecamatan Sembalun, Kabupaten Lombok Timur, Provinsi Nusa Tenggara Barat</td>
                                </tr>
                            </table>
                        </div>
                    </section>

                    <section class="profile-section" id="tujuan">
                        <h2>Keunggulan Sekolah</h2>
                        <p>
                            1. Tahfiz & Pembinaan akhlak
                            2. Kelas berbasis alam (outdoor learning)
                            3. Bahasa Inggris & arab
                            4. Aktif kewirausahaan berbasis potensi lokal, digital, dan kreativitas
                        </p>
                    </section>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
