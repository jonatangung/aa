@extends('template')

@section('content')
{{-- Halaman laporan pendapatan dengan filter tanggal. Data $rows dan $totalPendapatan dikirim dari LaporanController method laporanPendapatan() --}}

    <?php $canExport = \App\Support\RolePermission::boleh('export:laporan_pendapatan'); ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0">Laporan Pendapatan</h5>
            <div class="d-flex gap-2 flex-wrap no-print">
                <?php if ($canExport) { ?>
                <a href="/laporan-pendapatan?from={{ request('from') }}&to={{ request('to') }}&export=pdf" target="_blank" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                <a href="/laporan-pendapatan?from={{ request('from') }}&to={{ request('to') }}&export=excel" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <?php } ?>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>

        <div class="card-body">
            {{-- Form filter tanggal --}}
            <form class="no-print row g-3 align-items-end mb-3" action="{{ url('/laporan-pendapatan') }}" method="GET">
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
                    <a href="/laporan-pendapatan" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                </div>
            </form>

            {{-- Tabel laporan pendapatan --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>No Pembayaran</th>
                            <th>No Servis</th>
                            <th>Jasa Dipilih</th>
                            <th>Tanggal</th>
                            <th class="text-end">Jumlah Bayar</th>
                            <th>Metode</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        {{-- $rows = kumpulan data pembayaran dari controller, $value = satu baris data di setiap putaran --}}
                        @foreach ($rows as $value)
                            <tr>
                                <td class="text-center">{{ $no }}</td>
                                <?php $no++; ?>
                                <td>{{ $value->no_pembayaran }}</td>
                                <?php if ($value->no_servis == null || $value->no_servis == '') { ?>
                                    <td>-</td>
                                <?php } else { ?>
                                    <td>{{ $value->no_servis }}</td>
                                <?php } ?>
                                {{-- $value->daftar_jasa = rincian jasa yang sudah dirangkai di controller --}}
                                <td>{{ $value->daftar_jasa }}</td>
                                <td>{{ $value->tanggal }}</td>
                                <td class="text-end fw-bold">Rp{{ number_format($value->total_jasa, 0, ',', '.') }}</td>
                                <td><span class="badge bg-info px-3 py-2">{{ ucfirst($value->metode) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        {{-- Baris total pendapatan keseluruhan --}}
                        <tr class="fw-bold">
                            <td colspan="5" class="text-end">Total Pendapatan</td>
                            <td class="text-end">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

@endsection

