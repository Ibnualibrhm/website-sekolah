@extends('layout-dashboard.app')

@section('content')
<div class="container py-5" style="background: linear-gradient(135deg, #f3e5f5 0%, #fff 100%); min-height: 100vh;">
    <div class="row mb-4">
        <div class="col-md-8 mx-auto text-center">
            <h1 class="display-4 fw-bold mb-3 text-purple" style="letter-spacing:2px;text-shadow:1px 2px 8px #d1c4e9;">
                <i class="bi bi-mortarboard-fill"></i> Akademi Sekolah
            </h1>
            <p class="lead text-secondary" style="font-size:1.2rem;">Akademi Sekolah adalah institusi pendidikan yang dirancang untuk mengembangkan potensi siswa secara maksimal, baik di bidang akademik maupun non-akademik. Akademi ini menawarkan kurikulum khusus untuk membangun karakter, meningkatkan keterampilan, dan memperluas wawasan siswa.</p>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">
        <div class="col">
            <div class="card shadow-lg border-0 academy-card p-4 text-center">
                <div class="display-3 mb-3"><i class="bi bi-stars text-warning"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Pengembangan Diri</h5>
                    <p class="card-text">Siswa tidak hanya belajar teori, tetapi juga aktif dalam pelatihan kepemimpinan, workshop, pengembangan bakat, dan bimbingan karir untuk membentuk pribadi yang mandiri dan kreatif.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-lg border-0 academy-card p-4 text-center">
                <div class="display-3 mb-3"><i class="bi bi-laptop text-info"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Fasilitas Modern</h5>
                    <p class="card-text">Kelas interaktif, laboratorium, perpustakaan digital, dan akses teknologi terbaru mendukung proses belajar yang inovatif dan efektif.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-lg border-0 academy-card p-4 text-center">
                <div class="display-3 mb-3"><i class="bi bi-people-fill text-success"></i></div>
                <div class="card-body">
                    <h5 class="card-title">Pendekatan Holistik</h5>
                    <p class="card-text">Akademi berkomitmen membentuk generasi yang cerdas, berkarakter kuat, dan berkontribusi positif bagi masyarakat melalui pendekatan menyeluruh.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-10 mx-auto text-center">
            <p class="fs-5 text-dark">Akademi Sekolah hadir untuk menyiapkan siswa menghadapi tantangan masa depan dengan bekal ilmu, karakter, dan keterampilan terbaik.</p>
        </div>
    </div>
    <style>
        .text-purple { color: #7c4dff; }
        .academy-card:hover {
            box-shadow: 0 8px 32px rgba(124,77,255,.15);
            transform: scale(1.02);
        }
    </style>
</div>
@endsection