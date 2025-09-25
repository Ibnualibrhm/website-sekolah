@extends('layout-dashboard.app')

@section('content')
    <div class="container py-5" style="background: linear-gradient(135deg, #e3f2fd 0%, #fff 100%); min-height: 100vh;">
        <div class="row mb-4">
            <div class="col-md-10 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-3 text-primary" style="letter-spacing:2px;text-shadow:1px 2px 8px #7c4dff;">Prestasi Sekolah</h1>
                <p class="lead text-secondary" style="font-size:1.1rem;">Berikut adalah beberapa prestasi membanggakan yang telah diraih oleh siswa dan sekolah kami di berbagai bidang akademik maupun non-akademik.</p>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <div class="col">
                <div class="card h-100 shadow border-0 achievement-card text-center p-4">
                    <div class="display-3 mb-2"><i class="bi bi-easel2-fill text-info"></i></div>
                    <div class="card-body">
                        <h5 class="card-title">Juara 1 Olimpiade Sains Kota</h5>
                        <p class="card-text">Tim sains sekolah meraih juara 1 tingkat kota dalam ajang olimpiade sains antarsekolah.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow border-0 achievement-card text-center p-4">
                    <div class="display-3 mb-2"><i class="bi bi-flask text-success"></i></div>
                    <div class="card-body">
                        <h5 class="card-title">Juara Umum Cerdas Cermat Kabupaten</h5>
                        <p class="card-text">Siswa kami membuktikan keunggulan akademik dengan menjadi juara umum lomba cerdas cermat tingkat kabupaten.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow border-0 achievement-card text-center p-4">
                    <div class="display-3 mb-2"><i class="bi bi-book text-warning"></i></div>
                    <div class="card-body">
                        <h5 class="card-title">Medali Emas Musik Klasik Provinsi</h5>
                        <p class="card-text">Prestasi gemilang dalam lomba musik klasik tingkat provinsi, membuktikan bakat seni siswa kami.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow border-0 achievement-card text-center p-4">
                    <div class="display-3 mb-2"><i class="bi bi-trophy text-danger"></i></div>
                    <div class="card-body">
                        <h5 class="card-title">Juara 2 Tari Tradisional Nasional</h5>
                        <p class="card-text">Siswa kami meraih juara 2 dalam festival tari tradisional tingkat nasional.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow border-0 achievement-card text-center p-4">
                    <div class="display-3 mb-2"><i class="bi bi-moon-stars text-primary"></i></div>
                    <div class="card-body">
                        <h5 class="card-title">Penghargaan Sekolah Adiwiyata</h5>
                        <p class="card-text">Pengakuan atas komitmen sekolah dalam menjaga lingkungan dan keberlanjutan.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-10 mx-auto text-center">
                <p class="fs-5 text-dark">Prestasi-prestasi ini menjadi motivasi bagi seluruh warga sekolah untuk terus berinovasi, berkompetisi dengan integritas, dan meraih pencapaian yang lebih tinggi di masa depan.</p>
            </div>
        </div>
    </div>
    <style>
    .achievement-card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 8px 32px rgba(33,150,243,.15);
    }
    </style>
@endsection