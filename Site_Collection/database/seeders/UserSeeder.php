<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Seeder;
use App\Models\Collection;
use App\Models\Objet;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $imagesPath = storage_path('app/private/images/');
        $sourceImagesPath = base_path('Images_Seeder/');

        $images = [
            '1998-heimlich-06.jpg',
            'AALIYAH_WROTE_JAY_AN_APOLOGY_LETTER__MARK_WANT_DESIREE_AND_HANNAH_4-32_screenshot_1.jpg',
            'c81.jpeg',
            'Capture_decran_2025-03-24_a_15.53.21.png',
            'FBA2ezbVQAc7LNN-1200x675.jpg',
            'full.png',
            'squeezie-greffe.png',
            'telechargement_2.jpeg',
            
        ];

        foreach ($images as $image) {
            $source = $sourceImagesPath . $image;
            $destination = $imagesPath . $image;
    
            if (File::exists($source)) {
                File::copy($source, $destination);
            }
        }

		$password = Hash::make('password');
		
        $user = User::create([
            'name' => 'Admin',
            'f_name' => 'Istrateur',
            'email' => 'admin@istrateur.fr',
			'password' => $password,
        ]);
        $user->assignRole('admin');

        $collection = Collection::create([
            'nom_collection' => 'Collection privée de Admin',
            'user_id' => $user->id,
            'visibilite' => false,
        ]);

        Objet::create([
            'nom_objet' => 'Spider_man',
            'description_objet' => 'C\'est spiderman mais choqué',
            'image' => 'images/c81.jpeg',
            'collection_id' => $collection->id,
        ]);

        Objet::create([
            'nom_objet' => 'Man-spider',
            'description_objet' => 'La, c\'est l\'inverse une arraignée transformée en homme ',
            'image' => 'images/AALIYAH_WROTE_JAY_AN_APOLOGY_LETTER__MARK_WANT_DESIREE_AND_HANNAH_4-32_screenshot_1.jpg',
            'collection_id' => $collection->id,
        ]);

        $collection = Collection::create([
            'nom_collection' => 'Collection public de Admin',
            'user_id' => $user->id,
            'visibilite' => true,
        ]);

        Objet::create([
            'nom_objet' => 'Limace-man',
            'description_objet' => 'Mi-homme, mi-limace',
            'image' => 'images/1998-heimlich-06.jpg',
            'collection_id' => $collection->id,
        ]);

        Objet::create([
            'nom_objet' => 'Lego-man',
            'description_objet' => 'Une sombre expérience qui a mal tournée, il ne s\'en est pas remis',
            'image' => 'images/full.png',
            'collection_id' => $collection->id,
        ]);
        
        $user = User::create([
            'name' => 'Ex',
            'f_name' => 'Pert',
            'email' => 'ex@pert.fr',
			'password' => $password,
        ]);
        $user->assignRole('expert');

        $user = User::create([
            'name' => 'Collec',
            'f_name' => 'tionneur',
            'email' => 'collec@tionneur.fr',
			'password' => $password,
        ]);
        $user->assignRole('collectionneur');

        $collection = Collection::create([
            'nom_collection' => 'Collection Privée de Collec',
            'user_id' => $user->id,
            'visibilite' => false,
        ]);

        Objet::create([
            'nom_objet' => 'BG',
            'description_objet' => 'Bah la il est juste beau gosse',
            'image' => 'images/FBA2ezbVQAc7LNN-1200x675.jpg',
            'collection_id' => $collection->id,
        ]);

        Objet::create([
            'nom_objet' => 'Petit mais très Grand ',
            'description_objet' => 'Sa maman a dit qu\'il était beau',
            'image' => 'images/telechargement_2.jpeg',
            'collection_id' => $collection->id,
        ]);

        $collection = Collection::create([
            'nom_collection' => 'Collection Public Collec',
            'user_id' => $user->id,
            'visibilite' => true,
        ]);

        Objet::create([
            'nom_objet' => '???',
            'description_objet' => 'J\'avoue la je sais pas ',
            'image' => 'images/Capture_decran_2025-03-24_a_15.53.21.png',
            'collection_id' => $collection->id,
        ]);

        Objet::create([
            'nom_objet' => 'Squeezie',
            'description_objet' => 'Bah c\'est squeezie',
            'image' => 'images/squeezie-greffe.png',
            'collection_id' => $collection->id,
        ]);
    }
}
