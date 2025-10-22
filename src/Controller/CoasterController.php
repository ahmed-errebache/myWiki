<?php

namespace App\Controller;

use App\Entity\Coaster;
use App\Form\CoasterType;
use Doctrine\DBAL\Driver\Mysqli\Connection;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CoasterController extends AbstractController
{
    #[Route(path: '/coaster')]
    public function index(): Response
    {
        return $this->render('coaster/index.html.twig', [

        ]);
    }

    #[Route(path: '/coaster/add')]
    public function add(EntityManagerInterface $em, Request $request): Response
    {
        $coaster = new Coaster();

        // Création d'un formulaire CoasterType avec l'entité comme donnée
        $form = $this->createForm(CoasterType::class, $coaster);

        // Envoi des données $_POST
        $form->handleRequest($request);

        // On s'assure que le formulaire est envoyé et valide
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($coaster);
            $em->flush();

            // Redirection
        }
        

        return $this->render('coaster/add.html.twig', [
            'coasterForm' => $form,
        ]);


        /*$coaster->setName('Space Mountains');
        $coaster->setLength(600);
        $coaster->setMaxHeight(50);
        $coaster->setMaxSpeed(70);
        $coaster->setOperating(true);

        // Demande à doctrine d'observer l'entité
        $em->persist($coaster);

        // Met à jour la DB
        $em->flush();

        return new Response('Coaster créé');*/
    }
}
