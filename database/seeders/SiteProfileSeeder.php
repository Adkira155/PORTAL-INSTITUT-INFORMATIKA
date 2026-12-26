<?php

namespace Database\Seeders;

use App\Models\SiteProfile;
use Illuminate\Database\Seeder;

class SiteProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profile = SiteProfile::query()->first() ?? new SiteProfile;

        $profile->fill([
            'hero_title' => 'Institut Informatika',
            'hero_tagline' => 'Mencetak talenta teknologi yang unggul dalam rekayasa perangkat lunak, kecerdasan buatan, dan inovasi digital bagi Indonesia.',
            'welcome_name' => 'Prof. Dr. Hendra Wijaya, M.Kom.',
            'welcome_message' => 'Selamat datang di Institut Informatika. Kami berkomitmen menghadirkan pendidikan komputasi yang memadukan landasan teori yang kuat dengan praktik rekayasa nyata, agar setiap lulusan mampu menjawab tantangan transformasi digital secara beretika dan berdampak.',
            'vision' => 'Menjadi perguruan tinggi teknologi informasi rujukan di Indonesia yang unggul dalam riset terapan, inovasi perangkat lunak, dan pengembangan kecerdasan buatan pada tahun 2035.',
            'mission' => "Menyelenggarakan pendidikan informatika berbasis proyek dan standar industri global.\nMengembangkan riset komputasi terapan yang memecahkan persoalan masyarakat Indonesia.\nMembangun ekosistem kolaborasi antara mahasiswa, dosen, dan mitra teknologi nasional.",
        ]);

        $profile->save();
    }
}
