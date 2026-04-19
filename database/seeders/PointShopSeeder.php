<?php

namespace Database\Seeders;

use App\Models\PointShopItem;
use Illuminate\Database\Seeder;

class PointShopSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Voucher Otomatis (Akan masuk ke UserVoucher saat di-redeem)
            [
                'name' => 'Voucher Diskon 5000',
                'points_required' => 50,
                'stock' => 100,
                'description' => 'Voucher potongan harga senilai Rp 5.000 untuk laundry berikutnya.'
            ],
            [
                'name' => 'Voucher Diskon 10000',
                'points_required' => 90,
                'stock' => 50,
                'description' => 'Voucher potongan harga senilai Rp 10.000 (Lebih hemat poin!).'
            ],
            // Item Fisik (Hanya mengurangi stok & poin)
            [
                'name' => 'Detergen Cair 1L',
                'points_required' => 200,
                'stock' => 10,
                'description' => 'Detergen laundry wangi premium.'
            ],
            [
                'name' => 'Pewangi Pakaian Rose',
                'points_required' => 150,
                'stock' => 5,
                'description' => 'Pewangi mawar agar baju harum sepanjang hari.'
            ],
        ];

        foreach ($items as $i) {
            PointShopItem::create($i);
        }
    }
}