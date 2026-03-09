<?php

namespace App\Controller;
// Comme les imports dans Angular, on inclut ici tout ce dont Symfony a besoin
// Abstract Controller est un contrôleur "généraliste" qui n'est jamais instancié mais qui
// contient des méthodes que tous les controlleurs "enfants" peuvent utiliser
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// HttpFoundation est plus ou moins l'équivalent de HttpClient chez Angular. On utilise sa classe "Response"
// pour typer la valeur de retour de la fonction index()
use Symfony\Component\HttpFoundation\Response;
// Ici on importe la classe Route pour typer les attributs de la méthode. 
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    // Dans d'anciennes versions de Symfony, on décrivait toutes les routes de l'Appli dans un fichier YAML
    // Bien que toujours supporté, maintenant Symfony préconise de décrire les routes comme ceci directement dans les contrôleurs
    // Voyez ça un peu comme un décorateur Angular
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        // On appelle la méthode render de AbstractController pour orienter vers la vue en question. 
        return $this->render('accueil/index.html.twig', [
            'controller_name' => 'AccueilController',
            'message_accueil' => 'Salut la classe 8) et bienvenue !'
        ]);
    }
}
