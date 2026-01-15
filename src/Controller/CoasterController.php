<?php

namespace App\Controller;

use App\Entity\Coaster;
use App\Form\CoasterType;
use App\Repository\CategoryRepository;
use App\Repository\CoasterRepository;
use App\Repository\ParkRepository;
use App\Security\Voter\CoasterVoter;
use App\Service\FileUploader\FileUploaderInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class CoasterController extends AbstractController
{
    public function __construct(
        private FileUploaderInterface $fileUploader,
    ) {}

    #[Route(path: '/coaster')]
    public function index(
        CoasterRepository $coasterRepository,
        ParkRepository $parkRepository,
        CategoryRepository $categoryRepository,
        Request $request,
    ): Response
    {
        // retourne toutes les entités "Coaster" de la DB
        // $entities = $coasterRepository->findAll();
        $parks = $parkRepository->findAll();
        $categories = $categoryRepository->findAll();

        // $_GET['park'] => $request->query->get('park');
        $parkId = (int) $request->query->get('park');
        $categoryId = (int) $request->query->get('category');
        $search = (string) $request->query->get('search', '');

        //dump($parkId, $categoryId);

        $count = 20;
        $page = (int) $request->query->get('p', 1);
        $entities = $coasterRepository->findFiltered($parkId, $categoryId, $search, $count, $page);
        $pageCount = max(ceil($entities->count() / $count), 1);

        return $this->render('coaster/index.html.twig', [
            'entities' => $entities, // Envoi les entités dans la vue
            'parks' => $parks,
            'categories' => $categories,
            'parkId' => $parkId,
            'categoryId' => $categoryId,
            'search' => $search,
            'pageCount' => $pageCount, // Nombre de pages
            'page' => $page, // Page courante 
        ]);
    }

    #[Route(path: '/coaster/add')]
    #[IsGranted('ROLE_USER')]
    public function add(EntityManagerInterface $em, Request $request): Response
    {
        $coaster = new Coaster();
        $coaster->setAuthor($this->getUser());

        // Création d'un formulaire CoasterType avec l'entité comme donnée
        $form = $this->createForm(CoasterType::class, $coaster);

        // Envoi des données $_POST
        $form->handleRequest($request);

        // On s'assure que le formulaire est envoyé et valide
        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $imagePath = $this->fileUploader->upload($imageFile);
                $coaster->setImageFileName($imagePath); // Enregistrement en DB
            }

            $em->persist($coaster);
            $em->flush();

            // Redirection
            return $this->redirectToRoute('app_coaster_index');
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

    // {id} est un paramètre, <\d+> indique que c'est un entier de 1 ou plusieurs chiffres
    #[Route(path: '/coaster/{id<\d+>}/edit')]
    #[IsGranted('ROLE_USER')]
    public function edit(Coaster $entity, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted(CoasterVoter::EDIT, $entity);
        // dump($entity);
        $form = $this->createForm(CoasterType::class, $entity);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                if ($entity->getImageFileName()) {
                    $this->fileUploader->remove($entity->getImageFileName());
                }

                $imagePath = $this->fileUploader->upload($imageFile);
                $entity->setImageFileName($imagePath); // Enregistrement en DB
            }

            $em->flush();

            // Redirige vers l'index
            return $this->redirectToRoute('app_coaster_index');
        }

        return $this->render('coaster/edit.html.twig', [
            'coasterForm' => $form,
        ]);
    }

    #[Route(path: 'coaster/{id<\d+>}/remove')]
    #[IsGranted('ROLE_USER')]
    public function remove(Coaster $entity, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted(CoasterVoter::EDIT, $entity);
        if ($this->isCsrfTokenValid(
            'delete'.$entity->getId(), // Génére un token depuis cette chaîne
            $request->request->get('_token') // Récupére la données $_POST['_token']
        )) {
            if ($entity->getImageFileName()) {
                $this->fileUploader->remove($entity->getImageFileName());
            }

            $em->remove($entity);
            $em->flush();

            return $this->redirectToRoute('app_coaster_index');
        }

        return $this->render('coaster/remove.html.twig', [
            'coaster' => $entity,
        ]);
    }

    #[Route('/coaster/{id<\d+>}', methods: ['GET'])]
    public function show(Coaster $entity): Response
    {
        $this->denyAccessUnlessGranted(CoasterVoter::VIEW, $entity);

        return $this->render('/coaster/show.html.twig', [
            'entity' => $entity,
        ]);
    }
}
