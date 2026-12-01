@extends('template')

@section('content')
{{-- Halaman daftar pengguna. Data $rows dikirim dari PenggunaController method pengguna() --}}

    <?php $canWrite = \App\Support\RolePermission::boleh('write:pengguna'); ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0">Manajemen Pengguna</h5>
            <div class="d-flex gap-2 flex-wrap no-print">
                <?php if ($canWrite) { ?>
                <a href="/tambah_users" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
                <?php } ?>
            </div>
        </div>

        <div class="card-body">
            {{-- Tabel daftar pengguna --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Foto</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>No HP</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php $roleBadges = ['owner' => 'bg-danger', 'admin' => 'bg-warning', 'mekanik' => 'bg-dark', 'kasir' => 'bg-success']; ?>
                        {{-- $rows = kumpulan data pengguna dari controller, $value = satu baris data di setiap putaran --}}
                        @foreach ($rows as $value)
                            <tr>
                                <td class="text-center">{{ $no }}</td>
                                <?php $no++; ?>
                                <td class="text-center">
                                    <?php if ($value->foto != null && $value->foto != '' && file_exists(public_path('uploads/' . $value->foto))) { ?>
                                        <img src="{{ asset('uploads/' . $value->foto) }}" width="42" height="42" class="rounded-circle object-fit-cover shadow-sm">
                                    <?php } else { ?>
                                        <img src="{{ asset('assets/img/profile-img.jpg') }}" width="42" height="42" class="rounded-circle object-fit-cover shadow-sm">
                                    <?php } ?>
                                </td>
                                <td>{{ $value->nama }}</td>
                                <td>{{ $value->email }}</td>
                                <td><span class="badge px-3 py-2 {{ $roleBadges[strtolower($value->role)] ?? 'bg-secondary' }}">{{ ucfirst($value->role) }}</span></td>
                                <td>{{ $value->no_hp }}</td>
                                <?php if ($value->is_active == 1) { ?>
                                    <td class="text-center"><span class="badge bg-success px-3 py-2">Aktif</span></td>
                                <?php } else { ?>
                                    <td class="text-center"><span class="badge bg-secondary px-3 py-2">Tidak Aktif</span></td>
                                <?php } ?>
                                <td class="text-center">
                                    <?php if ($canWrite) { ?>
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <a href="/edit_users/{{ $value->id }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    </div>
                                    <?php } ?>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
