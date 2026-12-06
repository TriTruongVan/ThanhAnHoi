<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info("Start seeding a Supplier");

        $suppliers = [
            [
                'name' => 'Đại lý thịt bò A',
                'phone' => '0900000001',
                'street' => 'Lê Lợi',
                'ward' => 1,
                'city' => 1,
                'ingredient_id' => 3,
            ],
            [
                'name' => 'Đại lý rau củ B',
                'phone' => '0900000002',
                'street' => 'Trần Phú',
                'ward' => 1,
                'city' => 1,
                'ingredient_id' => 102,
            ],
            [
                'name' => 'Đại lý hải sản C',
                'phone' => '0900000003',
                'street' => 'Đường Nguyễn Huệ',
                'ward' => 1,
                'city' => 1,
                'ingredient_id' => 97,
            ],
        ];

        foreach ($suppliers as $item) {
            $ingredientId = $item['ingredient_id'];

            unset($item['ingredient_id']);

            $supplier = Supplier::create($item);

            $supplier->ingredients()->attach($ingredientId);
        }

        $this->command->info("Finish seeding a Supplier");
    }
}
