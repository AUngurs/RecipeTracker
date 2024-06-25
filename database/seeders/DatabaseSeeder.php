<?php

namespace Database\Seeders;

use App\Models\Basket;
use App\Models\Favourite;
use App\Models\Ingredient;
use App\Models\IngredientsForRecipe;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin_role = Role::create(['name' => 'admin']);
        $user_role = Role::create(['name' => 'user']);
        $admin_permission = Permission::create(['name' => 'edit recipes']);

        $admin_role->givePermissionTo($admin_permission);

        User::create(['name' => 'Artūrs Ungurs', 'email' => 'test1@gmail.com', 'password' => 'test1']);
        User::create(['name' => 'Māris Lorins', 'email' => 'test2@gmail.com', 'password' => 'test2']);
        User::create(['name' => 'Sandra Lipeniece', 'email' => 'test3@gmail.com', 'password' => 'test3']);
        User::create(['name' => 'Maija Ozola', 'email' => 'test4@gmail.com', 'password' => 'test4']);
        User::create(['name' => 'Rihards Krūmiņš', 'email' => 'test5@gmail.com', 'password' => 'test5']);

        User::all()->each(function ($user) use ($user_role) {
            if (!$user->hasRole($user_role)) {
                $user->assignRole($user_role);
            }
        });

        User::where('name', 'Arturs Ungurs')->first()->assignRole($admin_role);

        Ingredient::create(['Name' => 'Kartupeļi']);
        Ingredient::create(['Name' => 'Vistas gaļa']);
        Ingredient::create(['Name' => 'Liellopa gaļa']);
        Ingredient::create(['Name' => 'Cūkgaļa']);
        Ingredient::create(['Name' => 'Paprika']);
        Ingredient::create(['Name' => 'Burkāni']);
        Ingredient::create(['Name' => 'Milti']);
        Ingredient::create(['Name' => 'Makaroni']);
        Ingredient::create(['Name' => 'Rīsi']);
        Ingredient::create(['Name' => 'Sīpoli']);
        Ingredient::create(['Name' => 'Griķi']);
        Ingredient::create(['Name' => 'Lasis']);
        Ingredient::create(['Name' => 'Banāni']);
        Ingredient::create(['Name' => 'Piens']);
        Ingredient::create(['Name' => 'Olas']);
        Ingredient::create(['Name' => 'Tomāti']);
        Ingredient::create(['Name' => 'Ķiploki']);
        Ingredient::create(['Name' => 'Sāls']);
        Ingredient::create(['Name' => 'Tomātu mērce']);
        Ingredient::create(['Name' => 'Sviests']);
        Ingredient::create(['Name' => 'Siers']);
        Ingredient::create(['Name' => 'Dilles']);
        Ingredient::create(['Name' => 'Cukurs']);
        Ingredient::create(['Name' => 'Baltmaize']);
        Ingredient::create(['Name' => 'Ķimenes']);
        Ingredient::create(['Name' => 'Pipari']);
        Ingredient::create(['Name' => 'Eļļa']);
        Ingredient::create(['Name' => 'Cukīni']);
        Ingredient::create(['Name' => 'Kabacis']);

        Recipe::create([
            'UserID' => User::where('name', 'Māris Lorins')->first()->id,
            'Country' => 'Latvia',
            'Name' => 'Cūkgaļas kotletes ar sīpolu un ķimenēm',
            'Instructions' => 'Sīpolu smalki sagriež. Liek bļodā pie maltās gaļas. Baltmaizes šķēles izmērcē pienā vai ūdenī un sasmalcinātas pievieno maltajai gaļai. Pievieno ķimenes, sāli, piparus, olu un visu ļoti labi sajauc, izveidojot viendabīgu kotlešu masu. Sakarsē pannu ar nelielu daudzumu eļļas, veido vidēja izmēra kotletes, liek cepties uz visām pusēm līdz ārpuse skaisti zeltaina un gaļa vidū izcepusies.',
            'Time' => 45,
            'Difficulty' => 1,
            'Picture' => 'images/kotletes.jpg',
        ]);
        Recipe::create([
            'UserID' => User::where('name', 'Māris Lorins')->first()->id,
            'Country' => 'Grieķija',
            'Name' => 'Cukīni vafeles ar sieru',
            'Instructions' => 'Cukīni sarīvē un kārtīgi nospiež sulu. Tiem pievieno olas, rīvētu sieru, ja garšo - ķiploku, bet var izlaist, tējkaroti bez kaudzes cepamo pulveri un miltus. Visu samaisa līdz iegūst viendabīgu masu. Uzkarsē biezo vafeļu pannu. To ietauko. Liek masu uz pannas un cep līdz vafeles zeltainas. Var cept lielas, vai arī mīklu likt tikai viducī, cepot mazas un tādējādi nedaudz samazinot arī cepšanas laiku.',
            'Time' => 40,
            'Difficulty' => 3,
            'Picture' => 'images/cukini.png',
        ]);
        Recipe::create([
            'UserID' => User::where('name', 'Maija Ozola')->first()->id,
            'Country' => 'Spānija',
            'Name' => 'Kabaču pankūkas ar sieru',
            'Instructions' => 'Kabaci sarīvē uz rupjas rīves, nedaudz nospiež sulu. Kabaču masai pieliek sasmalcinātus, eļļā apceptus sīpolus, olas, rīvētu sieru, sāli, iemaisa miltus (ja nepieciešams, pieliek vēl), veidojot pabiezu mīklu. Cep nelielas pankūkas, pasniedz ar skābo krējumu.',
            'Time' => 30,
            'Difficulty' => 1,
            'Picture' => 'images/pankukas.jpg',
        ]);
        Recipe::create([
            'UserID' => User::where('name', 'Rihards Krūmiņš')->first()->id,
            'Country' => 'Latvija',
            'Name' => 'Cūkgaļas lāpstiņas šašliks ar dillēm un sīpoliem majonēzē',
            'Instructions' => 'Gaļu sagriež kubiciņos. Sagriež biezās ripās sīpolus, sagriež dilles, liek pie gaļas. Pievieno pārējās sastāvdaļas, visu ļoti kārtīgi samaisa. Lai šašliks iemarinētos ātrāk, to neliek ledusskapī, un pēc stundas var cept. Marinādē var turēt ilgāk, būs maigāka gaļa.',
            'Time' => 80,
            'Difficulty' => 3,
            'Picture' => 'images/sasliks.jpg',
        ]);
        
        Favourite::create(['UserID' => 1, 'RecipeID' => 1]);
        Favourite::create(['UserID' => 1, 'RecipeID' => 4]);
        Favourite::create(['UserID' => 2, 'RecipeID' => 3]);
        Favourite::create(['UserID' => 4, 'RecipeID' => 2]);
        Favourite::create(['UserID' => 4, 'RecipeID' => 4]);

        Basket::create(['UserID' => 1, 'IngredientID' => 1]);
        Basket::create(['UserID' => 1, 'IngredientID' => 3]);
        Basket::create(['UserID' => 1, 'IngredientID' => 4]);
        Basket::create(['UserID' => 1, 'IngredientID' => 9]);
        Basket::create(['UserID' => 1, 'IngredientID' => 11]);
        Basket::create(['UserID' => 1, 'IngredientID' => 13]);
        Basket::create(['UserID' => 1, 'IngredientID' => 14]);
        Basket::create(['UserID' => 1, 'IngredientID' => 15]);
        Basket::create(['UserID' => 1, 'IngredientID' => 20]);
        Basket::create(['UserID' => 1, 'IngredientID' => 21]);
        Basket::create(['UserID' => 1, 'IngredientID' => 22]);

        Basket::create(['UserID' => 2, 'IngredientID' => 1]);
        Basket::create(['UserID' => 2, 'IngredientID' => 2]);
        Basket::create(['UserID' => 2, 'IngredientID' => 3]);
        Basket::create(['UserID' => 2, 'IngredientID' => 6]);
        Basket::create(['UserID' => 2, 'IngredientID' => 8]);
        Basket::create(['UserID' => 2, 'IngredientID' => 10]);
        Basket::create(['UserID' => 2, 'IngredientID' => 17]);
        Basket::create(['UserID' => 2, 'IngredientID' => 18]);
        Basket::create(['UserID' => 2, 'IngredientID' => 23]);

        Basket::create(['UserID' => 3, 'IngredientID' => 5]);
        Basket::create(['UserID' => 3, 'IngredientID' => 7]);
        Basket::create(['UserID' => 3, 'IngredientID' => 8]);
        Basket::create(['UserID' => 3, 'IngredientID' => 9]);
        Basket::create(['UserID' => 3, 'IngredientID' => 13]);
        Basket::create(['UserID' => 3, 'IngredientID' => 14]);
        Basket::create(['UserID' => 3, 'IngredientID' => 19]);
        Basket::create(['UserID' => 3, 'IngredientID' => 20]);
        Basket::create(['UserID' => 3, 'IngredientID' => 21]);
        Basket::create(['UserID' => 3, 'IngredientID' => 22]);
        Basket::create(['UserID' => 3, 'IngredientID' => 23]);

        Basket::create(['UserID' => 4, 'IngredientID' => 3]);
        Basket::create(['UserID' => 4, 'IngredientID' => 7]);
        Basket::create(['UserID' => 4, 'IngredientID' => 11]);
        Basket::create(['UserID' => 4, 'IngredientID' => 16]);
        Basket::create(['UserID' => 4, 'IngredientID' => 20]);

        Basket::create(['UserID' => 5, 'IngredientID' => 1]);
        Basket::create(['UserID' => 5, 'IngredientID' => 2]);
        Basket::create(['UserID' => 5, 'IngredientID' => 4]);
        Basket::create(['UserID' => 5, 'IngredientID' => 5]);
        Basket::create(['UserID' => 5, 'IngredientID' => 7]);
        Basket::create(['UserID' => 5, 'IngredientID' => 8]);
        Basket::create(['UserID' => 5, 'IngredientID' => 9]);
        Basket::create(['UserID' => 5, 'IngredientID' => 13]);
        Basket::create(['UserID' => 5, 'IngredientID' => 14]);
        Basket::create(['UserID' => 5, 'IngredientID' => 16]);
        Basket::create(['UserID' => 5, 'IngredientID' => 18]);
        Basket::create(['UserID' => 5, 'IngredientID' => 19]);
        Basket::create(['UserID' => 5, 'IngredientID' => 20]);
        Basket::create(['UserID' => 5, 'IngredientID' => 21]);
        Basket::create(['UserID' => 5, 'IngredientID' => 23]);

        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 4]);
        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 10]);
        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 14]);
        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 15]);
        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 18]);
        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 24]);
        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 25]);
        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 26]);
        IngredientsForRecipe::create(['RecipeID' => 1, 'IngredientID' => 27]);

        IngredientsForRecipe::create(['RecipeID' => 2, 'IngredientID' => 7]);
        IngredientsForRecipe::create(['RecipeID' => 2, 'IngredientID' => 15]);
        IngredientsForRecipe::create(['RecipeID' => 2, 'IngredientID' => 17]);
        IngredientsForRecipe::create(['RecipeID' => 2, 'IngredientID' => 21]);
        IngredientsForRecipe::create(['RecipeID' => 2, 'IngredientID' => 28]);

        IngredientsForRecipe::create(['RecipeID' => 3, 'IngredientID' => 7]);
        IngredientsForRecipe::create(['RecipeID' => 3, 'IngredientID' => 10]);
        IngredientsForRecipe::create(['RecipeID' => 3, 'IngredientID' => 15]);
        IngredientsForRecipe::create(['RecipeID' => 3, 'IngredientID' => 18]);
        IngredientsForRecipe::create(['RecipeID' => 3, 'IngredientID' => 21]);
        IngredientsForRecipe::create(['RecipeID' => 3, 'IngredientID' => 27]);
        IngredientsForRecipe::create(['RecipeID' => 3, 'IngredientID' => 29]);

        IngredientsForRecipe::create(['RecipeID' => 4, 'IngredientID' => 4]);
        IngredientsForRecipe::create(['RecipeID' => 4, 'IngredientID' => 10]);
        IngredientsForRecipe::create(['RecipeID' => 4, 'IngredientID' => 22]);

        //Recipe::factory()->count(200)->create();

    }
}
