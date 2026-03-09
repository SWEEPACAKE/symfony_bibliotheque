<?php
// src/DataFixtures/AppFixtures.php
namespace App\DataFixtures;

// Import de la classe Livre dont nous allons avoir besoin pour construire nos objets 
use App\Entity\Livre;
use App\Entity\Auteur;
use Doctrine\Bundle\FixturesBundle\Fixture;
// L'ObjectManager va nous permettre de persister les données
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // On crée les auteurs en premier
        $auteursData = [
            [
                'nom'           => 'Tolkien',
                'prenom'        => 'J.R.R.',
                'nationalite'   => 'Britannique',
                'dateNaissance' => new \DateTimeImmutable('1892-01-03'),
                'biographie'    => 'Romancier et philologue britannique.',
            ],
            [
                'nom'           => 'Herbert',
                'prenom'        => 'Frank',
                'nationalite'   => 'Américaine',
                'dateNaissance' => new \DateTimeImmutable('1920-10-08'),
                'biographie'    => 'Auteur de science-fiction américain.',
            ],
            [
                'nom'           => 'Orwell',
                'prenom'        => 'George',
                'nationalite'   => 'Britannique',
                'dateNaissance' => new \DateTimeImmutable('1903-06-25'),
                'biographie'    => 'Romancier et essayiste britannique.',
            ],
        ];

        foreach ($auteursData as $data) {
            $auteur = new Auteur();
            $auteur->setNom($data['nom']);
            $auteur->setPrenom($data['prenom']);
            $auteur->setNationalite($data['nationalite']);
            $auteur->setDateNaissance($data['dateNaissance']);
            $auteur->setBiographie($data['biographie']);

            $manager->persist($auteur);

            // On stocke une référence pour pouvoir la réutiliser plus bas
            $this->addReference('auteur-' . strtolower($data['nom']), $auteur);
        }

        // Ensuite les livres, en récupérant les références des auteurs
        $livresData = [
            [
                'titre'  => 'Le Seigneur des Anneaux',
                'annee'  => 1954,
                'genre'  => 'Fantasy',
                'resume' => 'Un hobbit part à l\'aventure pour détruire un anneau maléfique.',
                'auteur' => 'tolkien',
            ],
            [
                'titre'  => 'Dune',
                'annee'  => 1965,
                'genre'  => 'Science-Fiction',
                'resume' => 'Sur une planète désertique, un jeune noble affronte son destin.',
                'auteur' => 'herbert',
            ],
            [
                'titre'  => '1984',
                'annee'  => 1949,
                'genre'  => 'Dystopie',
                'resume' => 'Dans un monde totalitaire, un homme tente de résister au système.',
                'auteur' => 'orwell',
            ],
        ];

        foreach ($livresData as $data) {
            $livre = new Livre();
            $livre->setTitre($data['titre']);
            $livre->setAnnee($data['annee']);
            $livre->setGenre($data['genre']);
            $livre->setResume($data['resume']);
            $livre->setAuteur($this->getReference('auteur-' . $data['auteur'], Auteur::class));

            $manager->persist($livre);
        }

        $manager->flush();
    }
}