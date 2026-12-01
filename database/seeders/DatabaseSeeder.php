<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $users = [
            ['nama'=>'Admin','email'=>'admin@garage.test','password'=>Hash::make('password'),'role'=>'admin','no_hp'=>'0811111111','is_active'=>0,'foto'=>null,'created_at'=>$now,'updated_at'=>$now],
            ['nama'=>'Kasir','email'=>'kasir@garage.test','password'=>Hash::make('password'),'role'=>'kasir','no_hp'=>'0812222222','is_active'=>0,'foto'=>null,'created_at'=>$now,'updated_at'=>$now],
            ['nama'=>'Mekanik Budi','email'=>'mekanik@garage.test','password'=>Hash::make('password'),'role'=>'mekanik','no_hp'=>'0813333333','is_active'=>0,'foto'=>null,'created_at'=>$now,'updated_at'=>$now],
            ['nama'=>'Owner','email'=>'owner@garage.test','password'=>Hash::make('password'),'role'=>'owner','no_hp'=>'0814444444','is_active'=>0,'foto'=>null,'created_at'=>$now,'updated_at'=>$now],
        ];
        foreach ($users as $u) {
            DB::table('users')->updateOrInsert(['email'=>$u['email']], $u);
        }

        $adminId = DB::table('users')->where('email','admin@garage.test')->value('id');
        $mekanikUserId = DB::table('users')->where('email','mekanik@garage.test')->value('id');

        $pelanggan = [
            ['kode_pelanggan'=>'PLG-0001','nama'=>'Andi Saputra','alamat'=>'Jl. Merdeka 1','email'=>'andi@test.com','no_hp'=>'0821000001','created_at'=>$now,'updated_at'=>$now],
            ['kode_pelanggan'=>'PLG-0002','nama'=>'Siti Aminah','alamat'=>'Jl. Mawar 2','email'=>'siti@test.com','no_hp'=>'0821000002','created_at'=>$now,'updated_at'=>$now],
        ];
        foreach ($pelanggan as $p) {
            DB::table('pelanggan')->updateOrInsert(['kode_pelanggan'=>$p['kode_pelanggan']], $p);
        }
        $plg1 = DB::table('pelanggan')->where('kode_pelanggan','PLG-0001')->value('id');

        DB::table('mekanik')->updateOrInsert(
            ['nama'=>'Budi Mekanik'],
            ['user_id'=>$mekanikUserId,'nama'=>'Budi Mekanik','no_hp'=>'0813333333','spesialisasi'=>'Mesin','status'=>'aktif','created_at'=>$now,'updated_at'=>$now]
        );
        $mekanikId = DB::table('mekanik')->where('nama','Budi Mekanik')->value('id');

        $jasa = [
            ['kode_jasa'=>'JS_001','nama_jasa'=>'Ganti Oli','harga'=>75000,'estimasi_menit'=>30,'deskripsi'=>'Ganti oli mesin','created_at'=>$now,'updated_at'=>$now],
            ['kode_jasa'=>'JS_002','nama_jasa'=>'Servis Ringan','harga'=>150000,'estimasi_menit'=>60,'deskripsi'=>'Pengecekan & tune up ringan','created_at'=>$now,'updated_at'=>$now],
        ];
        foreach ($jasa as $j) {
            DB::table('jasa_servis')->updateOrInsert(['kode_jasa'=>$j['kode_jasa']], $j);
        }
        $jasa1 = DB::table('jasa_servis')->where('kode_jasa','JS_001')->value('id');
        $jasa2 = DB::table('jasa_servis')->where('kode_jasa','JS_002')->value('id');

        DB::table('kendaraan')->updateOrInsert(
            ['no_polisi'=>'BP 1234 AA'],
            ['pelanggan_id'=>$plg1,'no_polisi'=>'BP 1234 AA','merk'=>'Honda','model'=>'Vario 150','tahun'=>2022,'warna'=>'Hitam','no_rangka'=>'RANGKA001','no_mesin'=>'MESIN001','created_at'=>$now,'updated_at'=>$now]
        );
        $kend1 = DB::table('kendaraan')->where('no_polisi','BP 1234 AA')->value('id');

        DB::table('supplier')->updateOrInsert(
            ['nama_supplier'=>'PT Suku Cadang Jaya','nama_barang'=>'Oli Mesin'],
            ['nama_supplier'=>'PT Suku Cadang Jaya','nama_barang'=>'Oli Mesin','stok'=>0,'harga'=>50000,'harga_jual'=>75000,'tanggal_masuk'=>$now->toDateString(),'kontak_person'=>'Rudi','no_hp'=>'0831000001','email'=>'supplier@test.com','alamat'=>'Jl. Industri 1','created_at'=>$now,'updated_at'=>$now]
        );
        $supplierId = DB::table('supplier')->where('nama_supplier','PT Suku Cadang Jaya')->where('nama_barang','Oli Mesin')->value('id');
        if ($supplierId && !DB::table('stok_barang')->where('supplier_id',$supplierId)->exists()) {
            DB::table('stok_barang')->insert(['supplier_id'=>$supplierId,'jenis'=>'masuk','jumlah'=>10,'tanggal'=>$now->toDateString(),'created_at'=>$now,'updated_at'=>$now]);
        }

        DB::table('servis')->updateOrInsert(
            ['no_servis'=>'SRV001'],
            ['no_servis'=>'SRV001','pelanggan_id'=>$plg1,'kendaraan_id'=>$kend1,'mekanik_id'=>$mekanikId,'user_id'=>$adminId,'keluhan'=>'Oli bocor','catatan'=>null,'status'=>'antri','tanggal_masuk'=>$now,'created_at'=>$now,'updated_at'=>$now]
        );
        $servisId = DB::table('servis')->where('no_servis','SRV001')->value('id');
        if ($servisId && !DB::table('servis_jasa')->where('servis_id',$servisId)->exists()) {
            DB::table('servis_jasa')->insert([
                ['servis_id'=>$servisId,'jasa_servis_id'=>$jasa1,'jumlah'=>1,'harga'=>75000],
                ['servis_id'=>$servisId,'jasa_servis_id'=>$jasa2,'jumlah'=>1,'harga'=>150000],
            ]);
        }
        if ($servisId && !DB::table('pembayaran')->where('servis_id',$servisId)->exists()) {
            DB::table('pembayaran')->insert([
                'no_pembayaran'=>'PAY-'.$servisId.'-1','servis_id'=>$servisId,'user_id'=>$adminId,'tanggal'=>$now,'metode'=>'tunai','jumlah_bayar'=>225000,'no_referensi'=>null,'catatan'=>'Pembayaran awal','created_at'=>$now,'updated_at'=>$now
            ]);
        }
    }
}
