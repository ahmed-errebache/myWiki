<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AppController extends AbstractController
{
    #[Route(path: '/', name: 'app_home')]
    public function index(): Response
    {
        // Comptes de démonstration pour découvrir le site
        $demoAccounts = [
            [
                'username' => 'demo',
                'password' => 'demo',
                'role' => 'Visiteur',
                'description' => 'Découvrez les coasters en mode lecture',
                'permissions' => ['Voir les coasters publiés', 'Filtrer et rechercher'],
            ],
            [
                'username' => 'user',
                'password' => 'user',
                'role' => 'Utilisateur',
                'description' => 'Créez et gérez vos propres coasters',
                'permissions' => ['Toutes les permissions du Visiteur', 'Créer des coasters', 'Modifier ses propres coasters', 'Uploader des images'],
            ],
            [
                'username' => 'admin',
                'password' => 'admin',
                'role' => 'Administrateur',
                'description' => 'Gérez vos coasters et données',
                'permissions' => ['Toutes les permissions de l\'Utilisateur', 'Gérer les parcs et catégories', 'Publier/dépublier ses coasters'],
            ],
        ];

        return $this->render('app/index.html.twig', [
            'demoAccounts' => $demoAccounts,
        ]);
    }
}
