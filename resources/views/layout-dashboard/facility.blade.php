@extends('layout-dashboard.app')

@section('content')
<div class="container py-5" style="background: linear-gradient(120deg, #f8fafc 0%, #e0e7ff 100%); min-height: 100vh;">
    <div class="row mb-5">
        <div class="col-md-10 mx-auto text-center">
            <h1 class="display-4 fw-bold mb-2 text-primary" style="letter-spacing:2px;text-shadow:1px 2px 8px #7c4dff;">Fasilitas Sekolah</h1>
            <p class="lead text-secondary" style="font-size:1.15rem;">Fasilitas sekolah kami mendukung pembelajaran modern, pengembangan karakter, dan kenyamanan seluruh warga sekolah.</p>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <div class="col">
            <div class="card h-100 shadow facility-card border-0 text-center p-4">
                <div class="display-3 mb-3"><i class="bi bi-easel2-fill text-info"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Ruang Kelas Modern</h5>
                    <p class="card-text">Ruang kelas yang nyaman, pencahayaan optimal, dilengkapi proyektor dan papan tulis interaktif.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow facility-card border-0 text-center p-4">
                <div class="display-3 mb-3"><i class="bi bi-flask text-success"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Laboratorium Lengkap</h5>
                    <p class="card-text">Laboratorium IPA, komputer, dan bahasa dengan peralatan modern sesuai standar pendidikan.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow facility-card border-0 text-center p-4">
                <div class="display-3 mb-3"><i class="bi bi-book text-warning"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Perpustakaan Digital</h5>
                    <p class="card-text">Perpustakaan dengan koleksi buku dan e-book lengkap, ruang baca nyaman, serta akses internet cepat.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow facility-card border-0 text-center p-4">
                <div class="display-3 mb-3"><i class="bi bi-trophy text-danger"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Sarana Olahraga</h5>
                    <p class="card-text">Lapangan sepak bola, basket, voli, dan area olahraga indoor multifungsi tersedia untuk siswa.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow facility-card border-0 text-center p-4">
                <div class="display-3 mb-3"><i class="bi bi-moon-stars text-primary"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Mushola & Tempat Ibadah</h5>
                    <p class="card-text">Mushola dan tempat ibadah yang bersih dan nyaman untuk seluruh warga sekolah.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow facility-card border-0 text-center p-4">
                <div class="display-3 mb-3"><i class="bi bi-heart-pulse text-danger"></i></div>
                <div class="card-body">
                    <h5 class="card-title">UKS & Kesehatan</h5>
                    <p class="card-text">Unit Kesehatan Sekolah (UKS) untuk pertolongan pertama dan layanan kesehatan siswa.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow facility-card border-0 text-center p-4">
                <div class="display-3 mb-3"><i class="bi bi-cup-hot text-warning"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Kantin Sehat</h5>
                    <p class="card-text">Kantin sekolah menyediakan makanan dan minuman sehat, bersih, serta harga terjangkau.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-10 mx-auto text-center">
            <p class="fs-5 text-dark">Fasilitas kami mendukung prestasi akademik, pengembangan karakter, dan kenyamanan seluruh siswa dan guru.</p>
        </div>
    </div>
</div>
<style>
.facility-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 8px 32px rgba(33,150,243,.15);
}
</style>
@endsection