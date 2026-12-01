@extends('template')

@section('content')
{{-- Halaman rekap stok barang. Data $rows dikirim dari StokBarangController method stokBarang() --}}

    <?php $canWrite = \App\Support\RolePermission::boleh('write:stok_barang'); ?>
    <?php $canExport = \App\Support\RolePermission::boleh('export:stok_barang'); ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0">Stok Barang</h5>
            <div class="d-flex gap-2 flex-wrap no-print">
                <?php if ($canWrite) { ?>
                <a href="/input_stok_barang" class="btn btn-primary btn-sm"><i class="bi bi-boxes"></i> Kelola Stok</a>
                <button type="button" class="btn btn-info btn-sm text-white" id="btnQr"><i class="bi bi-qr-code"></i> Generate QR Data Masuk</button>
                <?php } ?>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
                <?php if ($canExport) { ?>
                <a href="/stok-barang/pdf" target="_blank" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                <a href="/stok-barang/excel" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <?php } ?>
            </div>
        </div>

        <div class="card-body">
            {{-- Tabel rekap stok per barang --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Supplier</th>
                            <th>Nama Barang</th>
                            <th class="text-end">Harga</th>
                            <th>Stok Sekarang</th>
                            <th>Stok Masuk</th>
                            <th>Tanggal Masuk</th>
                            <th>Stok Keluar</th>
                            <th>Tanggal Keluar</th>
                            <th class="text-end">Harga Jual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        {{-- $rows = rekap stok dari controller, $row = satu baris data di setiap putaran --}}
                        @foreach ($rows as $row)
                            <tr>
                                <td class="text-center">{{ $no }}</td>
                                <?php $no++; ?>
                                <td>{{ $row->nama_supplier }}</td>
                                <?php if ($row->nama_barang == null || $row->nama_barang == '') { ?>
                                    <td>-</td>
                                <?php } else { ?>
                                    <td>{{ $row->nama_barang }}</td>
                                <?php } ?>
                                <td class="text-end">Rp{{ number_format($row->harga, 0, ',', '.') }}</td>
                                <td>{{ $row->stok }}</td>
                                <td>{{ $row->stok_masuk }}</td>
                                <td>{{ $row->tanggal_masuk }}</td>
                                <td>{{ $row->stok_keluar }}</td>
                                <td>{{ $row->tanggal_keluar }}</td>
                                <td class="text-end">Rp{{ number_format($row->harga_jual, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="card mt-3 d-none" id="qrCard">
        <div class="card-body text-center">
            <h5 class="card-title">QR Code Data Masuk</h5>
            <div id="qrCodeContainer"></div>
            <div id="qrCodeInfo" class="mt-2 text-muted small" style="display:none;">
                <p class="mb-1">Berlaku 5 menit. Kadaluarsa dalam: <span id="countdown" class="fw-bold text-danger">05:00</span></p>
            </div>
        </div>
    </div>

    <script>
    let countdownInterval;
    document.getElementById('btnQr')?.addEventListener('click', function(){
        const card=document.getElementById('qrCard');
        card.classList.remove('d-none');
        document.getElementById('qrCodeContainer').innerHTML='<div class="spinner-border text-primary" role="status"></div>';
        document.getElementById('qrCodeInfo').style.display='none';
        if(countdownInterval) clearInterval(countdownInterval);
        fetch('/stok-barang/generate-qr').then(r=>r.json()).then(data=>{
            if(data.type==='svg'){ document.getElementById('qrCodeContainer').innerHTML=data.qr_code; }
            else { document.getElementById('qrCodeContainer').innerHTML='<img src="data:image/png;base64,'+data.qr_code+'" alt="QR" class="img-fluid" style="max-width:250px;">'; }
            document.getElementById('qrCodeInfo').style.display='block';
            let s=data.expires_in_seconds;
            const tick=()=>{ let m=Math.floor(s/60),r=s%60; document.getElementById('countdown').textContent=String(m).padStart(2,'0')+':'+String(r).padStart(2,'0'); };
            tick();
            countdownInterval=setInterval(()=>{ s--; if(s<=0){clearInterval(countdownInterval); document.getElementById('countdown').textContent='00:00';} else tick(); },1000);
        }).catch(()=>{ document.getElementById('qrCodeContainer').innerHTML='<div class="alert alert-danger">Gagal generate QR Code.</div>'; });
    });
    </script>

@endsection
