@extends('template')

@section('content')
    <div class="pagetitle">
      <h1>Pengaturan Usaha</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/home">Home</a></li>
          <li class="breadcrumb-item active">Pengaturan Usaha</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Identitas Usaha</h5>

              <?php if ($errors->any()) { ?>
                <div class="alert alert-danger">{{ $errors->first() }}</div>
              <?php } ?>

              <form action="/setting" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-12">
                  <label class="form-label">Nama Usaha</label>
                  <input type="text" name="nama_usaha" class="form-control" value="{{ old('nama_usaha', $setting->nama_usaha ?? '') }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label">Nama Pemilik</label>
                  <input type="text" name="nama_pemilik" class="form-control" value="{{ old('nama_pemilik', $setting->nama_pemilik ?? '') }}">
                </div>
                <div class="col-12">
                  <label class="form-label">Alamat</label>
                  <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $setting->alamat ?? '') }}</textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Logo Usaha (header)</label>
                  <input type="file" name="logo" class="form-control" accept="image/*">
                  <?php if (!empty($setting->logo) && file_exists(public_path($setting->logo))) { ?>
                    <img src="{{ asset($setting->logo) }}" alt="Logo" class="mt-2" style="height:50px;">
                  <?php } ?>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Ikon Usaha (favicon)</label>
                  <input type="file" name="ikon" class="form-control" accept="image/*">
                  <?php if (!empty($setting->ikon) && file_exists(public_path($setting->ikon))) { ?>
                    <img src="{{ asset($setting->ikon) }}" alt="Ikon" class="mt-2" style="height:40px;">
                  <?php } ?>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
