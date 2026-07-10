<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BoutiqueSeeder extends Seeder
{
    public function run(): void
    {
        // Créer Admin
        User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@boutique.mg',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Créer Client test
        User::create([
            'name'     => 'Client Test',
            'email'    => 'client@boutique.mg',
            'password' => Hash::make('password'),
            'role'     => 'client',
        ]);

        // Créer Catégories
        $categories = [
            ['nom' => 'Bijoux',    'slug' => 'bijoux',    'description' => 'Bijoux artisanaux'],
            ['nom' => 'Vannerie',  'slug' => 'vannerie',  'description' => 'Paniers et objets en osier'],
            ['nom' => 'Sculpture', 'slug' => 'sculpture', 'description' => 'Sculptures en bois'],
            ['nom' => 'Céramique', 'slug' => 'ceramique', 'description' => 'Poteries et céramiques'],
            ['nom' => 'Textile',   'slug' => 'textile',   'description' => 'Tissus et vêtements'],
        ];

        foreach ($categories as $cat) {
            Categorie::create($cat);
        }

        // Créer Produits
        $produits = [
            [
                'nom'          => 'Bracelets Colorés en Corne',
                'prix'         => 25000,
                'stock'        => 15,
                'categorie_id' => 1,
                'image'        => 'produits/collier.jpeg',
                'description'  => 'Magnifiques bracelets artisanaux en corne naturelle, colorés à la main par nos artisans malgaches.',
            ],
            [
                'nom'          => 'Bracelet Volamena',
                'prix'         => 45000,
                'stock'        => 10,
                'categorie_id' => 1,
                'image'        => 'produits/volamena.jpeg',
                'description'  => 'Bracelet traditionnel en métal doré sculpté à la main, symbole de l\'artisanat malgache.',
            ],
            [
                'nom'          => 'Bracelet Volafotsy',
                'prix'         => 38000,
                'stock'        => 8,
                'categorie_id' => 1,
                'image'        => 'produits/volafotsy.jpeg',
                'description'  => 'Élégant bracelet en argent finement travaillé selon les traditions malgaches.',
            ],
            [
                'nom'          => 'Bracelet Pierre Bleue',
                'prix'         => 42000,
                'stock'        => 6,
                'categorie_id' => 5,
                'image'        => 'produits/ao.jpeg',
                'description'  => 'Bracelet artisanal en argent orné de pierres bleues naturelles, fait à la main.',
            ],
            [
                'nom'          => 'Assiettes Peintes Madagascar',
                'prix'         => 35000,
                'stock'        => 12,
                'categorie_id' => 4,
                'image'        => 'produits/loto.jpeg',
                'description'  => 'Assiettes décoratives peintes à la main avec des motifs malgaches colorés.',
            ],
            [
                'nom'          => 'Artisanat du Bazary',
                'prix'         => 15000,
                'stock'        => 20,
                'categorie_id' => 2,
                'image'        => 'produits/bazary.jpeg',
                'description'  => 'Sélection de produits artisanaux du marché malgache — sacs, bijoux et objets décoratifs.',
            ],
            [
                'nom'          => 'Collection Tsara',
                'prix'         => 28000,
                'stock'        => 9,
                'categorie_id' => 5,
                'image'        => 'produits/tsara.jpeg',
                'description'  => 'Belle collection d\'artisanat malgache — tableaux, sacs et objets traditionnels colorés.',
            ],
        ];

        foreach ($produits as $p) {
            Produit::create([
                'nom'            => $p['nom'],
                'slug'           => Str::slug($p['nom']),
                'description'    => $p['description'],
                'prix'           => $p['prix'],
                'stock'          => $p['stock'],
                'categorie_id'   => $p['categorie_id'],
                'image'          => $p['image'],
                'est_disponible' => true,
            ]);
        }
    }
}