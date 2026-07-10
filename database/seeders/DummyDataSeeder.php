<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Generate Dummy Items
        $items = [
            ['kode' => 'Komatsu SAE 10', 'name_part' => 'Oil Hidrolik', 'brand' => 'Komatsu', 'stok' => 208, 'satuan' => 'Liter', 'min_stok' => 20],
            ['kode' => '15W40 Scania', 'name_part' => 'Oil Engine', 'brand' => 'Scania', 'stok' => 208, 'satuan' => 'Liter', 'min_stok' => 10],
            ['kode' => 'ITM-003', 'name_part' => 'Sarung Tangan Las', 'brand' => 'Krisbow', 'stok' => 5, 'satuan' => 'Pasang', 'min_stok' => 15],
            ['kode' => 'ITM-004', 'name_part' => 'Kacamata Safety Hitam', 'brand' => '3M', 'stok' => 120, 'satuan' => 'Pcs', 'min_stok' => 50],
            ['kode' => 'ITM-005', 'name_part' => 'Masker N95', 'brand' => '3M', 'stok' => 300, 'satuan' => 'Box', 'min_stok' => 100],
            ['kode' => 'ITM-006', 'name_part' => 'Rompi Safety Hijau', 'brand' => 'Krisbow', 'stok' => 8, 'satuan' => 'Pcs', 'min_stok' => 15],
            ['kode' => 'ITM-007', 'name_part' => 'Oli Mesin Diesel 10W-40', 'brand' => 'Pertamina', 'stok' => 50, 'satuan' => 'Liter', 'min_stok' => 20],
            ['kode' => 'ITM-008', 'name_part' => 'Filter Udara Excavator', 'brand' => 'Komatsu', 'stok' => 12, 'satuan' => 'Pcs', 'min_stok' => 10],
            ['kode' => 'ITM-009', 'name_part' => 'Busi Iridium', 'brand' => 'NGK', 'stok' => 45, 'satuan' => 'Pcs', 'min_stok' => 20],
            ['kode' => 'ITM-010', 'name_part' => 'Lampu Sorot LED 50W', 'brand' => 'Philips', 'stok' => 4, 'satuan' => 'Pcs', 'min_stok' => 10],
        ];

        foreach ($items as $itemData) {
            Item::create($itemData);
        }

        // Generate Dummy Stock Transactions
        $userIds = User::pluck('id')->toArray();
        if (empty($userIds)) {
            $userIds = [1];
        }

        $itemIds = Item::pluck('id')->toArray();

        // Create random transactions for the past 12 months
        $types = ['IN', 'OUT'];
        
        for ($i = 0; $i < 150; $i++) {
            $type = $types[array_rand($types)];
            // Let's bias slightly towards more IN than OUT so we have stock
            if (rand(1, 100) <= 60) {
                $type = 'IN';
            } else {
                $type = 'OUT';
            }

            // Generate a random date within the last 12 months (or the current year)
            $randomMonthIndex = rand(1, 12);
            $randomDay = rand(1, 28);
            $tgl = Carbon::create(date('Y'), $randomMonthIndex, $randomDay);
            
            // To prevent creating events in the future
            if ($tgl->gt(Carbon::now())) {
                $tgl = Carbon::now()->subDays(rand(1, 30));
            }

            StockTransaction::create([
                'item_id' => $itemIds[array_rand($itemIds)],
                'user_id' => $userIds[array_rand($userIds)],
                'no_wrs' => 'WRS-' . date('Ymd') . '-' . rand(1000, 9999),
                'type' => $type,
                'qty' => rand(1, 50),
                'tgl' => $tgl->format('Y-m-d'),
                'dept' => 'PLANT',
                'keterangan' => 'Dummy transaction ' . $i,
                'created_at' => $tgl,
                'updated_at' => $tgl,
            ]);
        }
    }
}
