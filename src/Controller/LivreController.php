<?php

namespace App\Controller;

use App\Entity\Livre;
use App\Form\LivreType;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LivreController extends AbstractController
{

    #[Route('/livres', name: 'app_livres')]
    public function index(LivreRepository $repository): Response
    {
        $livres = $repository->findAll();

        return $this->render('livre/index.html.twig', [
            'livres' => $livres,
        ]);
    }

    #[Route('/livres/{id}', name: 'app_livre_detail')]
    public function detail(int $id, LivreRepository $repository): Response
    {
        $livre = $repository->find($id);

        if (!$livre) {
            throw $this->createNotFoundException('Ce livre n\'existe pas.');
        }

        return $this->render('livre/detail.html.twig', [
            'livre' => $livre,
        ]);
    }
    
    #[Route('/livre/nouveau', name: 'app_livre_nouveau')]
    public function nouveau(Request $request, EntityManagerInterface $em): Response {
        $livre = new Livre();

        $form = $this->createForm(LivreType::class, $livre);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $em->persist($livre);
            $em->flush();

            return $this->redirectToRoute('app_livres');
        }

        return $this->render('livre/nouveau.html.twig', [
            'form' => $form
        ]);

    }
}
