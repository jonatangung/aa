@extends('template')

@section('content')
{{-- Halaman daftar jasa servis. Data $rows dikirim dari JasaServisController method jasaServis() --}}

    <?php $canWrite = \App\Support\RolePermission::boleh('write:jasa_servis'); ?>
    <?php $canExport = \App\Support\RolePermission::boleh('export:jasa_servis'); ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0">Data Jasa Servis</h5>
            <div class="d-flex gap-2 flex-wrap no-print">
                <?php if ($canWrite) { ?>
                <a href="/tambah_jasa_servis" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Jasa Servis</a>
                <?php } ?>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
                <?php if ($canExport) { ?>
                <a href="/jasa-servis/pdf" target="_blank" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                <a href="/jasa-servis/excel" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <?php } ?>
            </div>
        </div>

        <div class="card-body">
            {{-- Tabel daftar jasa servis --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode Jasa</th>
                            <th>Nama Jasa</th>
                            <th class="text-end">Harga</th>
                            <th>Estimasi Menit</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        {{-- $rows = kumpulan data jasa servis dari controller, $value = satu baris data di setiap putaran --}}
                        @foreach ($rows as $value)
                            <tr>
                                <td class="text-center">{{ $no }}</td>
                                <?php $no++; ?>
                                <td>{{ $value->kode_jasa }}</td>
                                <td>{{ $value->nama_jasa }}</td>
                                <td class="text-end">Rp{{ number_format($value->harga, 0, ',', '.') }}</td>
                                <td>{{ $value->estimasi_menit }}</td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <?php if ($canWrite) { ?>
                                        <a href="/edit_jasa_servis/{{ $value->id }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                        <form action="/hapus_jasa_servis/{{ $value->id }}" method="POST" class="d-inline">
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

@endsection
