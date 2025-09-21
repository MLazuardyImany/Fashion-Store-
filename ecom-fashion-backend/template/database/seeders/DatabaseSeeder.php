<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\{Category,Product,ProductImage,Inventory,Cart,Address,User};
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );
        if (method_exists($admin,'assignRole')) $admin->assignRole($adminRole);

        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'User', 'password' => Hash::make('password')]
        );
        if (method_exists($user,'assignRole')) $user->assignRole($customerRole);

        $cats = collect(['Tops','Bottoms','Shoes','Accessories'])->map(function($c){
            return Category::firstOrCreate(['slug'=>Str::slug($c)], ['name'=>$c]);
        });

        foreach ($cats as $cat) {
            for ($i=1;$i<=6;$i++) {
                $name = $cat->name.' Sample '.$i;
                $p = Product::create([
                    'category_id'=>$cat->id,
                    'name'=>$name,
                    'slug'=>Str::slug($name.'-'.Str::random(5)),
                    'description'=>'Deskripsi singkat '.$name,
                    'price'=>rand(99000,399000),
                    'discount_price'=>rand(0,1) ? rand(79000,289000) : null,
                    'status'=>'published',
                ]);
                ProductImage::create(['product_id'=>$p->id,'url'=>'https://picsum.photos/seed/'.$p->id.'/600/800','is_primary'=>true]);
                foreach (['S','M','L'] as $sz) {
                    Inventory::create([
                        'product_id'=>$p->id,
                        'sku'=> strtoupper(Str::random(8)),
                        'size'=>$sz,
                        'color'=>['Black','White','Navy'][array_rand(['a','b','c'])],
                        'stock'=>rand(5,20),
                    ]);
                }
            }
        }
        Cart::firstOrCreate(['user_id'=>$user->id]);
        Address::firstOrCreate([
            'user_id'=>$user->id,
            'recipient'=>'User Example',
            'phone'=>'08123456789',
            'line1'=>'Jl. Contoh 123',
            'city'=>'Malang',
            'province'=>'Jawa Timur',
            'postal_code'=>'65145',
            'is_default'=>true,
        ]);
    }
}