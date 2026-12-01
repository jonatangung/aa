{{-- Template utama: gabungkan header, sidebar (menu), isi halaman (content), dan script --}}
@include('header')

@include('menu')

<main id="main" class="main">
    @if (session('sukses'))
    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
        {{ session('sukses') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if (session('gagal'))
    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
        {{ session('gagal') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @yield('content')
</main>

@include('footer')
