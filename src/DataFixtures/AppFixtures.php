<?php

namespace App\DataFixtures;

use App\Entity\Avis;
use App\Entity\Categorie;
use App\Entity\Produit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Données pour les catégories
        $categories_data = [
            [
                'nom' => 'Ordinateurs',
                'produits' => [
                    ['nom' => 'Laptop Gaming ASUS', 'prix' => 1299.99, 'description' => 'Ordinateur portable haute performance pour le gaming avec GPU RTX 4070'],
                    ['nom' => 'Desktop Workstation', 'prix' => 1899.99, 'description' => 'Station de travail puissante pour le design et la vidéo'],
                    ['nom' => 'MacBook Pro 16"', 'prix' => 2499.99, 'description' => 'Laptop professionnel Apple avec processeur M3 Max'],
                    ['nom' => 'Laptop Ultrabook', 'prix' => 899.99, 'description' => 'Ordinateur portable léger et performant pour le travail'],
                    ['nom' => 'Gaming Desktop RGB', 'prix' => 1599.99, 'description' => 'PC gaming avec RGB LED personnalisable'],
                ]
            ],
            [
                'nom' => 'Périphériques',
                'produits' => [
                    ['nom' => 'Souris Gamer Corsair', 'prix' => 79.99, 'description' => 'Souris optique haute précision avec 16000 DPI'],
                    ['nom' => 'Clavier Mécanique RGB', 'prix' => 159.99, 'description' => 'Clavier mécanique avec switches Cherry MX'],
                    ['nom' => 'Casque Audio Wireless', 'prix' => 299.99, 'description' => 'Casque avec réduction de bruit active et batterie 40h'],
                    ['nom' => 'Tapis Souris XXL', 'prix' => 49.99, 'description' => 'Tapis souris grande taille avec surface optimisée'],
                    ['nom' => 'Webcam 4K', 'prix' => 129.99, 'description' => 'Webcam 4K 60fps avec autofocus et micro intégré'],
                ]
            ],
            [
                'nom' => 'Écrans',
                'produits' => [
                    ['nom' => 'Écran 4K 32"', 'prix' => 599.99, 'description' => 'Moniteur 4K IPS 60Hz professionnel avec 99% Adobe RGB'],
                    ['nom' => 'Écran Gaming 240Hz', 'prix' => 449.99, 'description' => 'Moniteur 1440p 240Hz 1ms pour le gaming compétitif'],
                    ['nom' => 'Écran Ultra-Wide 34"', 'prix' => 699.99, 'description' => 'Moniteur ultra-wide IPS incurvé pour la productivité'],
                    ['nom' => 'Écran Portable 15.6"', 'prix' => 299.99, 'description' => 'Moniteur portable USB-C pour travail nomade'],
                    ['nom' => 'Écran 27" 165Hz', 'prix' => 379.99, 'description' => 'Moniteur 1440p 165Hz avec technologie FreeSync Premium'],
                ]
            ]
        ];

        // Créer les catégories, produits et avis
        foreach ($categories_data as $cat_data) {
            $categorie = new Categorie();
            $categorie->setNom($cat_data['nom']);

            foreach ($cat_data['produits'] as $prod_data) {
                $produit = new Produit();
                $produit->setNom($prod_data['nom']);
                $produit->setPrix($prod_data['prix']);
                $produit->setDescription($prod_data['description']);
                $produit->setCategorie($categorie);

                // Créer 2 avis pour chaque produit
                $avis_auteurs = ['Alice Martin', 'Bob Dupont'];
                $avis_notes = [5, 4];
                $avis_commentaires = [
                    'Excellent produit, très satisfait de mon achat! Livraison rapide et bien emballé.',
                    'Très bon rapport qualité-prix. Je recommande vivement ce produit.'
                ];

                for ($i = 0; $i < 2; $i++) {
                    $avis = new Avis();
                    $avis->setAuteur($avis_auteurs[$i]);
                    $avis->setNote($avis_notes[$i]);
                    $avis->setCommentaire($avis_commentaires[$i]);
                    $avis->setProduit($produit);

                    $manager->persist($avis);
                }

                $manager->persist($produit);
            }

            $manager->persist($categorie);
        }

        // Valider et enregistrer toutes les données
        $manager->flush();
    }
}
