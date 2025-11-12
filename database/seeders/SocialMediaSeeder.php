<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SocialMedia;
use App\Models\Profile;

class SocialMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profile = Profile::where('profile_name', 'Sakura Kitchen')->first();

        $socialMedias = [ 
            [ 
                'name' => 'Instagram', 
                'description' => 'Galeri menu aesthetic, behind the scene dapur, dan promo terbaru', 
                'link' => 'https://instagram.com/sakurakitchen', 
                'image' => null,  
            ],
            [ 
                'name' => 'TikTok', 
                'description' => 'Konten seru: plating ramen, tutorial sushi roll, dan vibes tentram', 
                'link' => 'https://tiktok.com/@sakurakitchen', 
                'image' => null, 
            ],
            [
                'name' => 'YouTube',
                'description' => 'Video resep, cooking tips, dan suasana restoran fusion Korea–Jepang',
                'link' => 'https://youtube.com/@sakurakitchen',
                'image' => null,
            ]
        ];

        foreach ($socialMedias as $data) { 
            SocialMedia::firstOrCreate( 
                [ 
                    'profile_id' => $profile->id, 
                    'name'       => $data['name'], 
                ], 
                array_merge($data, ['profile_id' => $profile->id])
            ); 
        }
    }
}
