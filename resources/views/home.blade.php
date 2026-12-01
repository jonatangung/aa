@extends('template')

@section('content')
{{-- Halaman dashboard. Kartu menu mengikuti sidebar (menu.blade.php) dan hak akses role (App\Support\RolePermission) --}}

    <?php
        $role = session('role');
        $canView = fn (string $resource) => \App\Support\RolePermission::boleh('view:' . $resource, $role);
    ?>

    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/home">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div>

    <section class="section dashboard">
      <div class="row">
        <div class="col-12">
          <div class="alert alert-primary d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>Selamat datang, <strong>{{ session('u') }}</strong> <span class="badge bg-secondary ms-1">{{ $role }}</span></div>
            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</small>
          </div>
        </div>
      </div>

      <?php if (in_array($role, ['admin', 'owner'], true)) { ?>
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Informasi Usaha</h5>
              <div class="row">
                <div class="col-md-4">
                  <div class="text-muted small">Nama Usaha</div>
                  <div class="fw-bold">{{ $appSetting->nama_usaha ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                  <div class="text-muted small">Nama Pemilik</div>
                  <div class="fw-bold">{{ $appSetting->nama_pemilik ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                  <div class="text-muted small">Alamat</div>
                  <div class="fw-bold">{{ $appSetting->alamat ?? '-' }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>

    {{-- Card ajakan khusus tamu --}}
    <?php if ($role === 'tamu') { ?>
    <div class="row">
      <div class="col-12">
        <div class="card info-card">
          <div class="card-body">
            <h5 class="card-title">Dukung Bengkel Pintar</h5>
            <p class="text-muted">Setiap servis yang Anda percayakan adalah bentuk dukungan nyata bagi bengkel lokal kami. Kami berkomitmen memberikan perawatan kendaraan yang jujur, berkualitas, dan transparan.</p>
            <div class="mb-3">
              <span class="badge bg-success me-1">Bergaransi</span>
              <span class="badge bg-info me-1">Harga Transparan</span>
              <span class="badge bg-warning text-dark">Pengerjaan Cepat</span>
            </div>
            <a href="/laporan-servis" class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Cek Status Servis Anda</a>
          </div>
        </div>
      </div>
    </div>
    <?php } ?>

    {{-- Ringkasan Statistik KPI --}}
    <?php if (collect($kpi)->contains(fn ($v) => $v !== null)) { ?>
    <div class="row">
        <?php if ($kpi['pendapatan_hari_ini'] !== null) { ?>
        <div class="col-xxl-3 col-md-6">
          <div class="card info-card sales-card">
            <div class="card-body">
              <h5 class="card-title">Pendapatan <span>| Hari Ini</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-cash-stack"></i>
                </div>
                <div class="ps-3">
                  <h6>Rp {{ number_format($kpi['pendapatan_hari_ini'], 0, ',', '.') }}</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>

        <?php if ($kpi['pendapatan_bulan_ini'] !== null) { ?>
        <div class="col-xxl-3 col-md-6">
          <div class="card info-card revenue-card">
            <div class="card-body">
              <h5 class="card-title">Pendapatan <span>| Bulan Ini</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div class="ps-3">
                  <h6>Rp {{ number_format($kpi['pendapatan_bulan_ini'], 0, ',', '.') }}</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>

        <?php if ($kpi['servis_aktif'] !== null) { ?>
        <div class="col-xxl-3 col-md-6">
          <div class="card info-card customers-card">
            <div class="card-body">
              <h5 class="card-title">Servis Aktif <span>| Unit</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-clipboard2-pulse"></i>
                </div>
                <div class="ps-3">
                  <h6>{{ $kpi['servis_aktif'] }}</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>

        <?php if ($kpi['total_pelanggan'] !== null) { ?>
        <div class="col-xxl-3 col-md-6">
          <div class="card info-card sales-card">
            <div class="card-body">
              <h5 class="card-title">Pelanggan <span>| Total</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-people"></i>
                </div>
                <div class="ps-3">
                  <h6>{{ $kpi['total_pelanggan'] }}</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
    </div>
    <?php } ?>

    {{-- Chart Statistik --}}
    <?php $adaChart = collect($chartData)->contains(fn ($v) => $v !== null); ?>
    <?php if ($adaChart) { ?>
    <div class="row">
        <?php if ($chartData['pendapatan_bulanan']) { ?>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pendapatan <span>| 6 Bulan Terakhir</span></h5>
                    <div id="chartPendapatan" style="min-height: 300px;"></div>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if ($chartData['status_servis']) { ?>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Status Servis</h5>
                    <div id="chartStatusServis" style="min-height: 300px;"></div>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if ($chartData['servis_bulanan']) { ?>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Servis Masuk <span>| per Bulan</span></h5>
                    <div id="chartServisBulanan" style="min-height: 280px;"></div>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if ($chartData['metode_pembayaran']) { ?>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Metode Pembayaran</h5>
                    <div id="chartMetode" style="min-height: 280px;"></div>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if ($chartData['pelanggan_bulanan']) { ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pelanggan Baru <span>| per Bulan</span></h5>
                    <div id="chartPelangganBulanan" style="min-height: 280px;"></div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php } ?>

    {{-- Kartu menu cepat --}}
    <div class="row">
        <?php if ($canView('pelanggan')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/pelanggan" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Data Pelanggan</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-person"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola data pelanggan</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('kendaraan')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/kendaraan" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Data Kendaraan</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-car-front"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola data kendaraan</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('mekanik')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/mekanik" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Data Mekanik</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-tools"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola data mekanik</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('jasa_servis')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/jasa-servis" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Jasa Servis</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-wrench-adjustable"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola jenis dan harga jasa</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('supplier')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/supplier" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Supplier</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-truck"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola data supplier</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('servis')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/servis" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Transaksi Servis</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-cart-check"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola transaksi bengkel</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('pembayaran')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/pembayaran" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Pembayaran</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-cash-stack"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola pembayaran servis</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('laporan_servis')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/laporan-servis" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Laporan Servis</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-file-earmark-text"></i></div>
                  <div class="ps-3"><span class="text-muted small">Lihat laporan servis</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('laporan_pendapatan')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/laporan-pendapatan" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Laporan Pendapatan</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-bar-chart"></i></div>
                  <div class="ps-3"><span class="text-muted small">Lihat laporan pendapatan</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('stok_barang')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/stok-barang" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Stok Barang</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-box-seam"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola stok barang</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <?php if ($canView('pengguna')) { ?>
        <div class="col-xxl-3 col-md-6">
          <a href="/pengguna" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Manajemen Pengguna</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-people"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola akun pengguna</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php } ?>

        <div class="col-xxl-3 col-md-6">
          <a href="/profil" class="text-decoration-none">
            <div class="card info-card">
              <div class="card-body">
                <h5 class="card-title">Profil</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-gear"></i></div>
                  <div class="ps-3"><span class="text-muted small">Kelola profil akun</span></div>
                </div>
              </div>
            </div>
          </a>
        </div>
    </div>
    </section>

    {{-- Inisialisasi chart ApexCharts --}}
    @if ($adaChart)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartData = @json($chartData);
            const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

            if (chartData.pendapatan_bulanan && document.querySelector('#chartPendapatan')) {
                new ApexCharts(document.querySelector('#chartPendapatan'), {
                    chart: { type: 'area', height: 300, toolbar: { show: false } },
                    series: [{ name: 'Pendapatan', data: chartData.pendapatan_bulanan.series[0] }],
                    xaxis: { categories: chartData.pendapatan_bulanan.labels },
                    yaxis: { labels: { formatter: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v) } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    colors: ['#4154f1']
                }).render();
            }

            if (chartData.status_servis && document.querySelector('#chartStatusServis')) {
                new ApexCharts(document.querySelector('#chartStatusServis'), {
                    chart: { type: 'donut', height: 300 },
                    series: chartData.status_servis.series,
                    labels: chartData.status_servis.labels,
                    colors: ['#ffc107', '#0dcaf0', '#198754', '#4154f1', '#dc3545'],
                    legend: { position: 'bottom' }
                }).render();
            }

            if (chartData.servis_bulanan && document.querySelector('#chartServisBulanan')) {
                new ApexCharts(document.querySelector('#chartServisBulanan'), {
                    chart: { type: 'bar', height: 280, toolbar: { show: false } },
                    series: [{ name: 'Servis', data: chartData.servis_bulanan.series[0] }],
                    xaxis: { categories: chartData.servis_bulanan.labels },
                    dataLabels: { enabled: false },
                    colors: ['#2eca6a']
                }).render();
            }

            if (chartData.metode_pembayaran && document.querySelector('#chartMetode')) {
                new ApexCharts(document.querySelector('#chartMetode'), {
                    chart: { type: 'donut', height: 280 },
                    series: chartData.metode_pembayaran.series,
                    labels: chartData.metode_pembayaran.labels,
                    colors: ['#198754', '#0d6efd', '#6f42c1', '#fd7e14', '#dc3545'],
                    legend: { position: 'bottom' },
                    tooltip: { y: { formatter: v => rupiah.format(v) } }
                }).render();
            }

            if (chartData.pelanggan_bulanan && document.querySelector('#chartPelangganBulanan')) {
                new ApexCharts(document.querySelector('#chartPelangganBulanan'), {
                    chart: { type: 'bar', height: 280, toolbar: { show: false } },
                    series: [{ name: 'Pelanggan', data: chartData.pelanggan_bulanan.series[0] }],
                    xaxis: { categories: chartData.pelanggan_bulanan.labels },
                    dataLabels: { enabled: false },
                    colors: ['#ff771d']
                }).render();
            }
        });
    </script>
    @endif

@endsection
