<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Destination, Package, PackageImage, Review, User};
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name'=>'Demo User','password'=>Hash::make('password')]
        );

        $dest = collect([
            ['name'=>'Bali','slug'=>'bali'],
            ['name'=>'Yogyakarta','slug'=>'yogyakarta'],
            ['name'=>'Komodo','slug'=>'komodo'],
            ['name'=>'Lombok','slug'=>'lombok'],
        ])->map(fn($d)=>Destination::firstOrCreate(['slug'=>$d['slug']],$d));

        foreach ($dest as $d) {
            for ($i=1;$i<=3;$i++){
                $p = Package::create([
                    'destination_id'=>$d->id,
                    'title'=> $d->name.' Paket '.$i,
                    'excerpt'=>'Liburan seru ke '.$d->name,
                    'description'=>'Itinerary singkat, transport, penginapan, guide.',
                    'price'=> random_int(1500000, 6000000),
                    'duration_days'=> random_int(2,5),
                ]);
                PackageImage::create([
                    'package_id'=>$p->id,
                    'url'=> 'https://picsum.photos/seed/'.$p->id.'/900/600'
                ]);
                Review::create([
                    'user_id'=>$user->id,
                    'package_id'=>$p->id,
                    'rating'=>random_int(4,5),
                    'content'=>'Keren! Rekomended.'
                ]);
            }
        }
    }
}
