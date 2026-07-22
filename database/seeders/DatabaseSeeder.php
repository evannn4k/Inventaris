<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'status' => 'active',
        ]);

        $staff = User::create([
            'name' => 'staff',
            'email' => 'staff@gmail.com',
            'password' => Hash::make('staff123'),
            'status' => 'active',
        ]);

        // membuat role
        $roleAdmin = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $roleStaff = Role::create(['name' => 'staff', 'guard_name' => 'api']);

        // membuat perizinan
        Permission::create(['name' => 'module.transaction', 'guard_name' => 'api']);
        Permission::create(['name' => 'module.dashboard', 'guard_name' => 'api']);
        Permission::create(['name' => 'module.category', 'guard_name' => 'api']);
        Permission::create(['name' => 'module.supplier', 'guard_name' => 'api']);
        Permission::create(['name' => 'module.product', 'guard_name' => 'api']);
        Permission::create(['name' => 'module.order', 'guard_name' => 'api']);
        Permission::create(['name' => 'module.user', 'guard_name' => 'api']);

        // memberi perizinan ke role
        $roleAdmin->syncPermissions(Permission::all());
        $roleStaff->syncPermissions([
            'module.transaction',
            'module.dashboard',
            'module.category',
            'module.product',
            'module.order',
            'module.user',
        ]);

        // memberi role ke akun admin dan staff
        $admin->assignRole($roleAdmin);
        $staff->assignRole($roleStaff);

        // generate ai ini
        $faker = \Faker\Factory::create('id_ID');

        $categoriesList = [
            'Pakaian Pria',
            'Pakaian Wanita',
            'Aksesoris',
            'Sepatu & Sandal',
            'Peralatan Olahraga',
        ];

        $categories = [];
        foreach ($categoriesList as $categoryName) {
            $categories[] = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);
        }

        for ($i = 1; $i <= 5; $i++) {
            Supplier::create([
                'name'    => 'PT ' . $faker->company(),
                'address' => $faker->address(),
                'phone'   => $faker->phoneNumber(),
                'email'   => $faker->unique()->safeEmail(),
            ]);
        }

        $productNames = [
            'Kemeja Polos Slimfit', 'Celana Chino Panjang', 'Kaos Polos Cotton Combed 30s',
            'Jaket Bomber Casual', 'Jaket Hoodie Fleece', 'Gaun Malam Elegance',
            'Blouse Wanita Kasual', 'Rok Plisket Panjang', 'Topi Snapback Distro',
            'Dompet Kulit Asli', 'Sabuk Kulit Pria', 'Kacamata Hitam Anti UV',
            'Sepatu Sneaker Casual', 'Sepatu Pantofel Formal', 'Sandal Gunung Outdoor',
            'Sandal Slop Santai', 'Matras Yoga Premium', 'Raket Badminton Carbon',
            'Bola Sepak Size 5', 'Dumbbell Set 5kg'
        ];

        foreach ($productNames as $name) {
            $randomCategory = $faker->randomElement($categories);

            $purchasePrice = $faker->numberBetween(20, 200) * 1000;
            $sellingPrice  = $purchasePrice + ($faker->numberBetween(10, 50) * 1000);

            Product::create([
                'category_id'    => $randomCategory->id,
                'name'           => $name,
                'code'           => 'PRD-' . strtoupper(Str::random(8)),
                'stock'          => $faker->numberBetween(10, 100),
                'purchase_price' => $purchasePrice,
                'selling_price'  => $sellingPrice,
                'description'    => 'Ini adalah contoh deskripsi untuk produk ' . $name,
            ]);
        }
    }
}
