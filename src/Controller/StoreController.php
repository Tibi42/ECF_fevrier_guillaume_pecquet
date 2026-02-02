<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/store', name: 'app_store_')]
class StoreController extends AbstractController
{
    /**
     * Consigne 1 : La page d'accueil (Liste des catégories)
     * 
     * Route : /store
     * Nom de la route : app_store_categories
     * 
     * TODO: 
     * - Injecter le CategorieRepository en paramètre
     * - Récupérer TOUTES les catégories
     * - Passer les catégories à la vue 'store/categories.html.twig'
     * - La variable doit s'appeler 'categories'
     */
    #[Route('', name: 'categories')]
    public function categories(): Response
    {
        // À compléter par les stagiaires

        return $this->render('store/categories.html.twig', [
            // Envoyer la variable au template
        ]);
    }

    /**
     * Consigne 2 : La liste des produits (Filtré par catégorie)
     * 
     * Route : /store/categorie/{id}
     * Nom de la route : app_store_produits
     * 
     * TODO:
     * - Récupérer la catégorie grâce à son ID
     * - Gérer le cas où la catégorie n'existe pas (erreur 404)
     * - Passer la catégorie à la vue 'store/produits_par_categorie.html.twig'
     * - La variable doit s'appeler 'categorie'
     * 
     * Astuce: Vous pouvez utiliser le Repository 
     */
    #[Route('/categorie/{id}', name: 'produits')]
    public function produitsByCategorie(int $id): Response
    {
        // À compléter par les stagiaires

        return $this->render('store/produits_par_categorie.html.twig', [
            // Envoyer la variable au template
        ]);
    }

    /**
     * Consigne 3 : Le détail d'un produit
     * 
     * Route : /store/produit/{id}
     * Nom de la route : app_store_detail
     * 
     * TODO:
     * - Récupérer le produit grâce à son ID
     * - Gérer le cas où le produit n'existe pas (erreur 404)
     * - Passer le produit à la vue 'store/detail_produit.html.twig'
     * - La variable doit s'appeler 'produit'
     */
    #[Route('/produit/{id}', name: 'detail')]
    public function detail(int $id): Response
    {
        // À compléter par les stagiaires

        return $this->render('store/detail_produit.html.twig', [
            // Envoyer la variable au template
        ]);
    }
}
