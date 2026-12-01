@extends('template')

@section('content')
{{-- Halaman daftar transaksi servis. Data $rows dikirim dari ServisController method servis() --}}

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

    <?php $canWrite = \App\Support\RolePermission::boleh('write:servis'); ?>
    <?php $canExport = \App\Support\RolePermission::boleh('export:servis'); ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0">Transaksi Servis</h5>
            <div class="d-flex gap-2 flex-wrap no-print">
                <?php if ($canWrite) { ?>
                <a href="/tambah_servis" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Servis</a>
                <?php } ?>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
                <?php if ($canExport) { ?>
                <a href="/servis/pdf" target="_blank" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                <a href="/servis/excel" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <?php } ?>
            </div>
        </div>

        <div class="card-body">
            {{-- Tabel daftar transaksi servis --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Pelanggan</th>
                            <th>Kendaraan</th>
                            <th>Jasa Servis</th>
                            <th class="text-end">Harga</th>
                            <th>Mekanik</th>
                            <th>Metode Pembayaran</th>
                            <th>Tanggal</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        {{-- $rows = kumpulan data servis dari controller, $value = satu baris data di setiap putaran --}}
                        @foreach ($rows as $value)
                            <tr>
                                <td class="text-center">{{ $no }}</td>
                                <?php $no++; ?>
                                <td>{{ $value->nama_pelanggan }}</td>
                                <td>{{ $value->no_polisi }}</td>
                                <td>{{ $value->daftar_jasa }}</td>
                                <td class="text-end">Rp{{ number_format($value->total_jasa, 0, ',', '.') }}</td>
                                <?php if ($value->nama_mekanik == '') { ?>
                                    <td>-</td>
                                <?php } else { ?>
                                    <td>{{ $value->nama_mekanik }}</td>
                                <?php } ?>
                                <?php if ($value->metode_pembayaran == '') { ?>
                                    <td>-</td>
                                <?php } else { ?>
                                    <td>{{ $value->metode_pembayaran }}</td>
                                <?php } ?>
                                <td>{{ $value->tanggal_masuk }}</td>
                                <td class="text-center"><span class="badge px-3 py-2 {{ $statusBadge[$value->status] ?? 'bg-secondary' }}">{{ ucfirst($value->status) }}</span></td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <?php if ($canWrite) { ?>
                                        <a href="/edit_servis/{{ $value->id }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                        <form action="/hapus_servis/{{ $value->id }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
    //----- Warna badge untuk pilihan status di form tambah
    $statusOpsi = [
        'antri' => 'Antri',
        'dikerjakan' => 'Dikerjakan',
        'selesai' => 'Selesai',
        'diambil' => 'Diambil',
        'batal' => 'Batal',
    ];
    ?>

@endsection
