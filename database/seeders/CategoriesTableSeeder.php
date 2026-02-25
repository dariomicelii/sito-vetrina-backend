<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;
use App\Models\Category;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $categories = ['Ristorazione','E-commerce', 'Blog', 'Portfolio', 'Sito vetrina', 'Sito istituzionale', 'Sito di servizi', 'Sito di prenotazione', 'Sito di eventi', 'Sito di formazione', 'Sito di intrattenimento', 'Sito di notizie', 'Sito di social media', 'Sito di crowdfunding', 'Sito di giochi', 'Sito di musica', 'Sito di video', 'Sito di fotografia', 'Sito di arte', 'Sito di moda', 'Web app'];
        
        foreach($categories as $category) {
            $newCategory = new Category();
            $newCategory->name = $category;
            $newCategory->description = $faker->sentence();

            $newCategory->save();
        }
    
    }
}
