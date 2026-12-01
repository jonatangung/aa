@extends('template')

@section('content')
{{-- Halaman daftar mekanik. Data $karyawan dikirim dari MekanikController method karyawan() --}}

    <?php $canWrite = \App\Support\RolePermission::boleh('write:mekanik'); ?>
    <?php $canExport = \App\Support\RolePermission::boleh('export:mekanik'); ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0">Data Mekanik</h5>
            <div class="d-flex gap-2 flex-wrap no-print">
                <?php if ($canWrite) { ?>
                <a href="/tkry" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Mekanik</a>
                <?php } ?>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
                <?php if ($canExport) { ?>
                <a href="/mekanik/pdf" target="_blank" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                <a href="/mekanik/excel" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <?php } ?>
            </div>
        </div>

        <div class="card-body">
            {{-- Tabel daftar mekanik --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th>Spesialisasi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- $no = variabel nomor urut, dimulai dari 1 --}}
                        <?php $no = 1; ?>
                        {{-- $karyawan = kumpulan data mekanik dari controller, $value = satu baris data di setiap putaran --}}
                        @foreach ($karyawan as $value)
                            <tr>
                                {{-- Tampilkan nomor urut --}}
                                <td class="text-center">{{ $no }}</td>
                                <?php $no++; ?>
                                <td>{{ $value->nama }}</td>
                                {{-- Tampilkan no HP, jika kosong tampilkan tanda - --}}
                                <td>
                                    <?php if ($value->no_hp == '') { ?>
                                        -
                                    <?php } else { ?>
                                        {{ $value->no_hp }}
                                    <?php } ?>
                                </td>
                                {{-- Tampilkan spesialisasi, jika kosong tampilkan tanda - --}}
                                <td>
                                    <?php if ($value->spesialisasi == '') { ?>
                                        -
                                    <?php } else { ?>
                                        {{ $value->spesialisasi }}
                                    <?php } ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($value->status == 'aktif') { ?>
                                        <span class="badge bg-success px-3 py-2">Aktif</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary px-3 py-2">Nonaktif</span>
                                    <?php } ?>
                                </td>
                                {{-- Tombol edit dan hapus --}}
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <?php if ($canWrite) { ?>
                                        <a href="/edit_mekanik/{{ $value->id }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                        <form action="/hapus_mekanik/{{ $value->id }}" method="POST" class="d-inline">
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
