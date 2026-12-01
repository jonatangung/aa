@extends('template')

@section('content')
{{-- Halaman laporan servis dengan filter tanggal (role lain) atau kode servis+no polisi (tamu). Data $rows dikirim dari LaporanController method laporanServis() --}}

    <?php $canExport = \App\Support\RolePermission::boleh('export:laporan_servis'); ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0">Laporan Servis</h5>
            <div class="d-flex gap-2 flex-wrap no-print">
                <?php if (!$isTamu && $canExport) { ?>
                <a href="/laporan-servis?from={{ request('from') }}&to={{ request('to') }}&export=pdf" target="_blank" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                <a href="/laporan-servis?from={{ request('from') }}&to={{ request('to') }}&export=excel" target="_blank" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <?php } ?>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>

        <div class="card-body">
            {{-- Form filter berbeda untuk tamu vs role lain --}}
            <?php if ($isTamu) { ?>
                {{-- Form filter untuk tamu: kode servis + no polisi --}}
                <form class="no-print row g-3 align-items-end mb-3" action="{{ url('/laporan-servis') }}" method="GET">
                    <div class="col-md-5 col-sm-6">
                        <label for="no_servis" class="form-label">Kode Servis</label>
                        <input type="text" id="no_servis" name="no_servis" value="{{ request('no_servis') }}" class="form-control" placeholder="Contoh: SRV001">
                    </div>
                    <div class="col-md-5 col-sm-6">
                        <label for="no_polisi" class="form-label">Nomor Polisi</label>
                        <input type="text" id="no_polisi" name="no_polisi" value="{{ request('no_polisi') }}" class="form-control" placeholder="Contoh: B 1234 ABC">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-warning"><i class="bi bi-search"></i> Cari</button>
                        <a href="/laporan-servis" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                    </div>
                </form>
            <?php } else { ?>
                {{-- Form filter tanggal untuk role lain --}}
                <form class="no-print row g-3 align-items-end mb-3" action="{{ url('/laporan-servis') }}" method="GET">
                    <div class="col-md-3 col-sm-6">
                        <label for="from" class="form-label">Dari Tanggal</label>
                        <input type="date" id="from" name="from" value="{{ request('from') }}" class="form-control">
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label for="to" class="form-label">Sampai Tanggal</label>
                        <input type="date" id="to" name="to" value="{{ request('to') }}" class="form-control">
                    </div>
                    <div class="col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-warning"><i class="bi bi-funnel"></i> Filter</button>
                        <a href="/laporan-servis" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                    </div>
                </form>
            <?php } ?>

            {{-- Tabel laporan servis --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>No Servis</th>
                            <th>Pelanggan</th>
                            <th>No Polisi</th>
                            <th>Mekanik</th>
                            <th>Tanggal Masuk</th>
                            <th>Keluhan</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php
                        //----- Warna badge untuk status servis
                        $statusBadge = [
                            'antri' => 'bg-warning',
                            'dikerjakan' => 'bg-info',
                            'selesai' => 'bg-success',
                            'diambil' => 'bg-primary',
                            'batal' => 'bg-danger',
                        ];
                        ?>
                        {{-- $rows = kumpulan data laporan dari controller, $value = satu baris data di setiap putaran --}}
                        @foreach ($rows as $value)
                            <tr>
                                <td class="text-center">{{ $no }}</td>
                                <?php $no++; ?>
                                <td>{{ $value->no_servis }}</td>
                                <td>{{ $value->nama_pelanggan }}</td>
                                <td>{{ $value->no_polisi }}</td>
                                <?php if ($value->nama_mekanik == null || $value->nama_mekanik == '') { ?>
                                    <td>-</td>
                                <?php } else { ?>
                                    <td>{{ $value->nama_mekanik }}</td>
                                <?php } ?>
                                <td>{{ $value->tanggal_masuk }}</td>
                                <?php if ($value->keluhan == null || $value->keluhan == '') { ?>
                                    <td>-</td>
                                <?php } else { ?>
                                    <td>{{ $value->keluhan }}</td>
                                <?php } ?>
                                <td class="text-center"><span class="badge px-3 py-2 {{ $statusBadge[$value->status] ?? 'bg-secondary' }}">{{ ucfirst($value->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

