<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\CategorieRepository;
use App\Repository\ProduitRepository;

/**
 * TechStore - Controller à compléter
 * 
 * Votre mission : Rendre ce site dynamique en complétant les 3 méthodes ci-dessous.
 * 
 * Rappels :
 * - Utilisez l'injection de dépendance pour les Repositories
 * - La méthode findAll() retourne tous les éléments
 * - La méthode find($id) retourne un élément par son ID (ou null)
 * - $this->createNotFoundException() génère une erreur 404
 */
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
     * - Injecter le CategorieRepository en paramètre de la méthode
     * - Récupérer TOUTES les catégories avec findAll()
     * - Passer les catégories à la vue avec la clé 'categories'
     */
    #[Route('', name: 'categories')]
    public function categories(CategorieRepository $categorieRepository): Response
    {
        // TODO: Injecter CategorieRepository et récupérer les catégories
        {
            // On utilise le repository injecté en paramètre pour récupérer toutes les catégories
            $categories = $categorieRepository->findAll();
            return $this->render('store/categories.html.twig', [
                'categories' => $categories,
            ]);
        }
    }

    /**
     * Consigne 2 : La liste des produits d'une catégorie
     * 
     * Route : /store/categorie/{id}
     * Nom de la route : app_store_produits
     * 
     * TODO:
     * - Injecter le CategorieRepository en paramètre
     * - Récupérer la catégorie grâce à son ID avec find($id)
     * - Si la catégorie n'existe pas, lancer une erreur 404
     * - Passer la catégorie à la vue avec la clé 'categorie'
     */
    #[Route('/categorie/{id}', name: 'produits')]
    public function produitsByCategorie(int $id, CategorieRepository $categorieReposity): Response
    {
        // On utilise le repository injecté en paramètre pour récupérer la catégorie par son ID avec find($id)
        
        // Si la catégorie n'existe pas, on lance une erreur 404
        $categorie = $categorieReposity->find($id);
        if (!$categorie) {
            throw $this->createNotFoundException('La catégorie n\'existe pas');
        }
        return $this->render('store/produits_par_categorie.html.twig', [
            // TODO: Passer la catégorie à la vue avec la clé 'categorie'
            'categorie' => $categorie,
        ]);
    }

    /**
     * Consigne 3 : Le détail d'un produit
     * 
     * Route : /store/produit/{id}
     * Nom de la route : app_store_detail
     * 
     * TODO:
     * - Injecter le ProduitRepository en paramètre
     * - Récupérer le produit grâce à son ID avec find($id)
     * - Si le produit n'existe pas, lancer une erreur 404
     * - Passer le produit à la vue avec la clé 'produit'
     */
    #[Route('/produit/{id}', name: 'detail')]
    public function detail(int $id, ProduitRepository $produitRepository): Response
    {
        // TODO: Récupérer le produit par son ID
        
        // TODO: Gérer le cas où le produit n'existe pas (404)
        $produit = $produitRepository->findProduitById($id);
        if (!$produit) {
            throw $this->createNotFoundException('Le produit n\'existe pas');
        }
        return $this->render('store/detail_produit.html.twig', [
            // TODO: Passer le produit à la vue avec la clé 'produit'
            'produit' => $produit,
        ]);
    }
}
