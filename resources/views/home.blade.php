@extends('layouts.home')
@section('content')
<div class="content-container">
    <!-- Home section -->
    <section id="home-content" class="content-section active-section">
        <div class="hero d-flex align-items-center">
            <div class="container text-center">
                <h1 class="display-4 fw-bold mb-4">SELAMAT DATANG DI TANI<span style="color: #3CB371;">SMART</span></h1>
                <p class="lead mb-4">Platfrom Kami sebagai penyedia berbagai pestisida terbaik untuk membantu Anda mencapai
                    hasil maksimal. Ingin tahu lebih banyak? Cek artikel-artikel kami yang penuh dengan tips dan
                    informasi terbaru di dunia pertanian!</p>
                <a href="#about" class="btn btn-primary btn-lg nav-btn" data-target="about-content">Mulai</a>
            </div>
        </div>

        <footer class="section-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="mb-0">&copy; 2025 TANISMART. Created by kelompok4</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </section>

    <!-- About section -->
    <section id="about-content" class="content-section">
        <div class="about-container container">
            <h2 class="text-center section-title">TENTANG</h2>
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="assets/img/about.png" alt="Tentang kami" class="img-fluid rounded shadow">
                </div>
                <div class="col-md-6">
                    <h3 class="mb-4">Apa itu TaniSmart?</h3>
                    <p>TaniSmart adalah suatu sistem web yang mendukung modernisasi transaksi dan berita pertanian di Indonesia.</p>
                    <p>Melalui TaniSmart, kami berkomitmen untuk mendorong petani Indonesia untuk berteman dengan teknologi, mendapatkan berita ter-update,
                        membantu meningkatkan efisiensi, mengoptimalkan hasil panen, dan menciptakan modernisasi pertanian yang berkelanjutan.</p>
                </div>
            </div>
        </div>

        <footer class="section-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="mb-0">&copy; 2025 TANISMART. Created by kelompok4</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </section>

    <!-- Artikel section -->
    <section id="artikel-content" class="content-section">
        <div class="container" style="padding-top: 80px;">
            <h2 class="text-center section-title">ARTIKEL</h2>
            <div class="row" id="artikel-container">
                @forelse ($artikel as $key => $value)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('uploads/' . $value->gambar) }}" class="card-img-top" alt="Gambar Artikel">
                            <div class="card-body">
                                <h5 class="card-title">{{ $value->judul }}</h5>
                                <p class="card-text">{{ Str::limit($value->konten, 100) }}</p>
                                <a href="{{ url('artikeldetail', $value->idartikel) }}" class="btn btn-primary">Baca
                                    Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">Belum ada artikel yang ditambahkan.</p>
                @endforelse
            </div>
            <div id="artikel-pagination" class="text-center mt-4"></div>
        </div>

        <footer class="section-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="mb-0">&copy; 2025 TANISMART. Created by kelompok4</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </section>

    <!-- TokoTani section -->
    <section id="tokotani-content" class="content-section">
        <div class="container" style="padding-top: 80px;">
            <h2 class="text-center section-title text-success">TOKOTANI</h2>
            <div class="row" id="produk-container">
                @forelse ($produk as $item)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <a href="{{ url('produkdetail/' . $item->idproduk) }}"
                                style="text-decoration: none; color: inherit;">
                                <img src="{{ asset('uploads/' . $item->gambar) }}" class="card-img-top" alt="Produk">
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <h6 class="card-title fw-bold text-uppercase">{{ $item->nama_produk }}</h6>
                                    <p class="card-text text-muted small">
                                        {{ \Illuminate\Support\Str::limit($item->deskripsi, 35) }}</p>
                                </div>
                            </a>

                            @php
                                $harga_array = $item->produkdetail->pluck('harga')->toArray();

                                if (count($harga_array) > 0) {
                                    $min = min($harga_array);
                                    $max = max($harga_array);
                                    $price_display =
                                        $min === $max
                                            ? 'Rp ' . number_format($min, 0, ',', '.')
                                            : 'Rp ' .
                                                number_format($min, 0, ',', '.') .
                                                ' - Rp ' .
                                                number_format($max, 0, ',', '.');
                                } else {
                                    $price_display = 'Harga tidak tersedia';
                                }
                            @endphp

                            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                                <span class="text-success fw-bold">{{ $price_display }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">Belum ada produk yang tersedia.</p>
                @endforelse
            </div>
            <div id="produk-pagination" class="text-center mt-4"></div>
        </div>

        <footer class="section-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="mb-0">&copy; 2025 TANISMART. Created by kelompok4</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </section>

    <!-- Team section -->
    <section id="team-content" class="content-section">
        <div class="container" style="padding-top: 80px;">
            <h2 class="text-center section-title">TEAM</h2>
            <div class="row justify-content-center">
                <!-- Anggota 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card team-card h-100 border-0 shadow-sm">
                        <div class="img-container">
                            <img src="assets/img/anggota1.jpg" class="card-img-top" alt="Anggota 1">
                        </div>
                        <div class="card-body text-center p-4">
                            <h5 class="card-title mb-2">Ifran Maulana</h5>
                            <span class="badge bg-success mb-3">mobile development</span>
                            <p class="text-muted"><i class="bi bi-envelope-fill me-2"></i>-</p>
                        </div>
                    </div>
                </div>

                <!-- Anggota 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card team-card h-100 border-0 shadow-sm">
                        <div class="img-container">
                            <img src="assets/img/anggota2.jpg" class="card-img-top" alt="Anggota 2">
                        </div>
                        <div class="card-body text-center p-4">
                            <h5 class="card-title mb-2">Nurul Badriyah</h5>
                            <span class="badge bg-success mb-3">database engineer</span>
                            <p class="text-muted"><i class="bi bi-envelope-fill me-2"></i>Nurulbdryh@gmail.com</p>
                        </div>
                    </div>
                </div>

                <!-- Anggota 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card team-card h-100 border-0 shadow-sm">
                        <div class="img-container">
                            <img src="assets/img/anggotajendi.jpeg" class="card-img-top" alt="Anggota 3">
                        </div>
                        <div class="card-body text-center p-4">
                            <h5 class="card-title mb-2">Jendi Laksamana Putra</h5>
                            <span class="badge bg-success mb-3">web development</span>
                            <p class="text-muted"><i class="bi bi-envelope-fill me-2"></i>Jendilaksamana@gmail.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="section-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="mb-0">&copy; 2025 TANISMART. Created by kelompok4</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </section>
</div>
@endsection
