<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Profile::firstOrCreate(
            ['profile_name' => 'Sakura Kitchen'],
            [
                'alias'              => 'Sk',
                'identity_number'    => '2025-0001',
                'address'            => 'Jl. Sakura No.88, Little Tokyo District, Seoul–Jakarta',
                'phone_number'       => '+62 21 5678 999',
                'whatsapp_number'    => '+62 812 3456 7890',
                'email'              => 'info@sakurakitchen.com',
                'website'            => 'https://sakura-kitchen.com',
                'description_1'      => 'Restoran fusion Korea–Jepang dengan sentuhan modern.',
                'description_2'      => 'Menyajikan Kimchi, Bulgogi, Sushi, dan Ramen dalam satu meja.',
                'description_3'      => 'Menggabungkan cita rasa tradisional dengan suasana elegan.',
                'logo'               => null,
                'logo_dark'          => null,
                'favicon'            => null,
                'banner'             => null,
                'login_background'   => null,
                'theme'              => 'modern',
                'theme_color'        => '#E63946', 
                'boxed_layout'       => false,
                'sidebar_type'       => 'compact',
                'card_border'        => true,
                'direction'          => 'ltr',
                'embed_youtube'      => 'https://www.youtube.com/embed/abcd1234',
                'embed_map'          => 'https://goo.gl/maps/xyz123',
                'keyword'            => 'Korean food, Japanese food, Fusion restaurant, Kimchi, Sushi',
                'keyword_description'=> 'Sakura Kitchen adalah restoran unik yang memadukan cita rasa Korea dan Jepang dalam satu pengalaman kuliner.',
            ]
        );
    }
}
