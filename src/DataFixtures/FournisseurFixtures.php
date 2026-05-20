<?php

namespace App\DataFixtures;

use App\Entity\Fournisseur;
use App\Enum\FournisseurStatut;
use App\Enum\FournisseurType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker;

class FournisseurFixtures extends Fixture
{
  public function load(ObjectManager $manager): void
  {
    ;
    $faker = Faker\Factory::create('fr_FR');
    $file = __DIR__ . '/../../public/data/FOURNISSEUR.csv';

    if (!file_exists($file)) {
      throw new \Exception('Fichier fournisseur introuvable');
    }

    $handle = fopen($file, 'r');

    // Ignorer l'entête
    fgetcsv($handle, 0, ';');
    while (($row = fgetcsv($handle, 0, ';')) !== false) {
      if (count($row) < 2) {
        continue;
      }
      $fournisseur = new Fournisseur();
      $fournisseur->setCompte(trim($row[0]));
      $fournisseur->setRaisonSociale(trim($row[1]));
      $fournisseur->setStatut(FournisseurStatut::ACTIF);
      $fournisseur->setType(FournisseurType::LOCAL);
      $manager->persist($fournisseur);
    }

    fclose($handle);

    $manager->flush();
  }
}