@extends('template')

@section('content')
{{-- Halaman form edit mekanik. Data $row dikirim dari MekanikController method editMekanik(). Data dikirim ke method updateMekanik() --}}

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Mekanik</h5>
        </div>

        <div class="card-body">
            <form action="/edit_mekanik_aksi/{{ $row->id }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="{{ $row->nama }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" value="{{ $row->no_hp }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Spesialisasi</label>
                    <input type="text" name="spesialisasi" value="{{ $row->spesialisasi }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" @selected($row->status == 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($row->status == 'nonaktif')>Nonaktif</option>
                    </select>
                </div>

                <div class="col-12 d-flex gap-2 mt-2">
                    <button class="btn btn-warning" type="submit"><i class="bi bi-check-lg-circle"></i> Perbarui</button>
                    <a href="/mekanik" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>

@endsection
