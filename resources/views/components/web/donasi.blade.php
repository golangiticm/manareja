@section('title', 'Mari Berdonasi Bersama Kami' . $setting->sitename)
@section('meta_description', $setting->meta_description)
@section('meta_keywords', $setting->meta_keywords)
<x-layouts title="Donasi">
    <div class="page-title dark-background">
        <div class="container position-relative">
            <h1>Donasi {{ $type == 'gereja' ? 'Gereja' : 'Yayasan' }}</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li class="current">Donasi {{ $type == 'gereja' ? 'Gereja' : 'Yayasan' }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <section class="donation-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Dukungan & Donasi</h2>
                <p class="text-muted">
                    {{ $type == 'gereja' ? 'Berikan dukungan terbaik Anda untuk pelayanan dan pembangunan gereja.' : 'Berikan dukungan terbaik Anda untuk program dan misi kemanusiaan yayasan.' }}
                </p>
            </div>

            @if (session('success') === 'donation_success')
                <script>
                    Swal.fire({
                        title: 'Terima Kasih! 🙏',
                        html: `
              <p>Donasi Anda telah berhasil kami terima dan sedang dalam proses verifikasi oleh admin</p>
              <p>Tuhan akan membalas pesembahan Anda dengan berlipat kali ganda.</p>
              <p>Terima kasih atas dukungan dan kepercayaannya terhadap pelayanan kami.</p>
            `,
                        icon: 'success',
                        confirmButtonText: 'Amin',
                        confirmButtonColor: '#3085d6',
                        customClass: {
                            popup: 'rounded-4 shadow'
                        }
                    });
                </script>
            @endif
            @if ($errors->any())
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        let errorList = `
                <ul style="text-align: left;">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </ul>
            `;

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops, ada kesalahan!',
                            html: errorList,
                            confirmButtonText: 'Oke'
                        });
                    });
                </script>
            @endif


            <div class="row gy-4">
                <!-- Info Donasi -->
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 rounded-4 p-4">
                        <h5 class="mb-3">Informasi Rekening</h5>
                        @if ($banks->isNotEmpty())
                            @foreach ($banks as $bank)
                                <p>
                                    <strong>{{ $bank->nama_bank }}</strong> -
                                    <span class="text-info">{{ $bank->no_rekening }}</span>
                                    a.n. {{ $bank->atas_nama }}
                                </p>
                            @endforeach
                        @endif
                    </div>
                    <div class="card shadow-sm border-0 rounded-4 p-4 mt-2">
                        <h5 class="mb-3">Informasi QRIS</h5>

                        <div class="align-items-center">
                            <div class="portfolio-details-slider swiper init-swiper">
                                <script type="application/json" class="swiper-config">
                                {
                                    "loop": true,
                                    "speed": 600,
                                    "autoplay": {
                                      "delay": 5000
                                    },
                                    "slidesPerView": "auto",
                                    "pagination": {
                                      "el": ".swiper-pagination",
                                      "type": "bullets",
                                      "clickable": true
                                    }
                                }
                            </script>

                                <div class="swiper-wrapper align-items-center mb-2">
                                    @foreach ($qrcodes as $qc)
                                        <div class="swiper-slide text-center">
                                            <img src="{{ asset('storage/' . $qc->qr_code) }}"
                                                alt="QRIS {{ $qc->atas_nama }}" class="img-fluid rounded"
                                                style="max-width: 300px;">
                                            <p class="text-muted mt-2">{{ $qc->atas_nama }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Optional Pagination & Navigation -->
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Form Donasi -->
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 rounded-4 p-4 h-100">
                        <h5 class="mb-3">Formulir Donasi</h5>
                        <form method="POST" action="{{ route('donasi.store', ['type' => $type]) }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="donor_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Donasi (Rp)</label>
                                <input type="text" id="amount" name="amount" class="form-control" required>
                            </div>

                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const amountInput = document.getElementById("amount");

                                    // Format angka saat diketik
                                    amountInput.addEventListener("input", function(e) {
                                        let value = e.target.value.replace(/\D/g, ""); // hapus semua selain angka
                                        if (value) {
                                            e.target.value = parseInt(value, 10).toLocaleString("id-ID");
                                        } else {
                                            e.target.value = "";
                                        }
                                    });

                                    // Sebelum submit, kirim angka murni
                                    amountInput.form.addEventListener("submit", function() {
                                        amountInput.value = amountInput.value.replace(/\./g, "").replace(/,/g, "");
                                    });
                                });
                            </script>

                            <div class="mb-3">
                                <label class="form-label">Tujuan Donasi</label>
                                <select name="purpose" class="form-select" required>
                                    <option value="">-- Pilih Tujuan --</option>
                                    @foreach ($donationPurposes as $code => $name)
                                        <option value="{{ $code }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Upload Bukti Transfer</label>
                                <input type="file" name="proof_path" class="form-control" required>
                                @error('proof_path')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pesan / Ucapan</label>
                                <textarea name="message" class="form-control" rows="3"></textarea>
                            </div>
                            <div style="display:flex; justify-content:center; align-items:center">
                                <button type="submit" class="btn-get-started">Kirim Donasi</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section py-5">
        <div class="container">

            {{-- UCAPAN TERIMA KASIH DI SINI --}}
            <div class="text-center text-white mb-5">
                <h2 class="fw-bold">Terima Kasih untuk Dukungan Anda</h2>
                <p class="text-dark">
                    Donasi Anda sangat berarti bagi
                    {{ $type == 'gereja' ? 'pelayanan dan misi gereja.' : 'program dan misi kemanusiaan yayasan.' }}
                    Terima kasih atas kemurahan hati dan kepercayaannya. Tuhan memberkati. 🙏
                </p>
            </div>

            {{-- TABEL DONATUR --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped bg-white rounded-3 overflow-hidden">
                    <thead class="table-info">
                        <tr>
                            <th>No</th>
                            <th>Nama Donatur</th>
                            <th>Jumlah</th>
                            <th>Tujuan</th>
                            <th>Pesan / Ucapan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                            <tr>
                                <td>{{ ($donations->currentPage() - 1) * $donations->perPage() + $loop->iteration }}
                                </td>
                                <td>{{ $donation->donor_name ?? ($donation->user->name ?? '-') }}</td>
                                <td>Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                                <td>{{ $donationPurposes[$donation->purpose] ?? $donation->purpose }}</td>
                                <td>{{ $donation->message ?? '-' }}</td>
                                <td>{{ $donation->created_at->translatedFormat('d F Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada donasi yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $donations->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>

</x-layouts>
