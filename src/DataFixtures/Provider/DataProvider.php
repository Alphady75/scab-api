<?php

namespace App\DataFixtures\Provider;

class DataProvider
{
  public function getSystemUsers(): array
  {
    return [
      'DFC' => [
        'username' => 'victoire',
        'email' => 'victoire.bayindoula@next-evolution.fr',
        'telephone' => '+33 685749137',
        'nom' => 'BAYINDOULA',
        'prenom' => 'Victoire'
      ],
      'CG' => [
        'username' => 'briggen',
        'email' => 'briggen.mouanga@next-evolution.it.com',
        'telephone' => '+24206 824 54 95',
        'nom' => 'MOUANGA',
        'prenom' => 'Briggen'
      ],
      'DGA' => [
        'username' => 'sarah',
        'email' => 'sarah.mbouaka@next-evolution.it.com',
        'telephone' => '+242 06 616 66 93',
        'nom' => 'MBOUAKA',
        'prenom' => 'Sarah'
      ],
      'CC' => [
        'username' => 'chabrey',
        'email' => 'chabrey.makita@next-evolution.it.com',
        'telephone' => '+242 06 546 6079',
        'nom' => 'MAKITA',
        'prenom' => 'Chabrey'
      ],
    ];
  }
  
  public function getDepartements(): array
  {
    return [
      [
        'name' => 'Département des opérations',
        'description' => 'Gère toutes les activités de sécurité terrain : gardiennage, interventions et supervision des sites.',
        'services' => [
          [
            'name' => 'Gardiennage',
            'description' => 'Surveillance des sites par des agents de sécurité.'
          ],
          [
            'name' => 'Intervention rapide',
            'description' => 'Équipes mobiles prêtes à intervenir en cas d’alerte.'
          ],
          [
            'name' => 'Brigade cynophile',
            'description' => 'Unités de sécurité utilisant des chiens dressés.'
          ],
          [
            'name' => 'Supervision terrain',
            'description' => 'Contrôle et suivi des agents sur le terrain.'
          ],
        ]
      ],
      [
        'name' => 'Département transport de fonds',
        'description' => 'Assure le transport sécurisé de fonds et valeurs entre différents points.',
        'services' => [
          [
            'name' => 'Convoyage de fonds',
            'description' => 'Transport sécurisé d’argent et de valeurs.'
          ],
          [
            'name' => 'Gestion des véhicules blindés',
            'description' => 'Maintenance et gestion des véhicules sécurisés.'
          ],
          [
            'name' => 'Sécurisation des transferts',
            'description' => 'Protection des opérations de transfert financier.'
          ],
          [
            'name' => 'Centre de traitement des fonds',
            'description' => 'Comptage, tri et gestion des fonds.'
          ],
        ]
      ],
      [
        'name' => 'Département sécurité électronique',
        'description' => 'Met en place des solutions technologiques de sécurité.',
        'services' => [
          [
            'name' => 'Installation CCTV',
            'description' => 'Mise en place de systèmes de vidéosurveillance.'
          ],
          [
            'name' => 'Systèmes d’alarme',
            'description' => 'Installation d’alarmes anti-intrusion.'
          ],
          [
            'name' => 'Contrôle d’accès',
            'description' => 'Gestion des accès par badge ou biométrie.'
          ],
          [
            'name' => 'Télésurveillance',
            'description' => 'Surveillance à distance des sites sécurisés.'
          ],
        ]
      ],
      [
        'name' => 'Département formation',
        'description' => 'Forme les agents aux techniques de sécurité et aux procédures.',
        'services' => [
          [
            'name' => 'Formation des agents',
            'description' => 'Formation initiale des agents de sécurité.'
          ],
          [
            'name' => 'Formation maîtres-chiens',
            'description' => 'Formation spécialisée pour les unités cynophiles.'
          ],
          [
            'name' => 'Recyclage',
            'description' => 'Mise à niveau des compétences des agents.'
          ],
          [
            'name' => 'Sensibilisation clients',
            'description' => 'Formation des clients aux bonnes pratiques de sécurité.'
          ],
        ]
      ],
      [
        'name' => 'Département administratif & financier',
        'description' => 'Gère les finances, la comptabilité et les obligations administratives.',
        'services' => [
          [
            'name' => 'Comptabilité',
            'description' => 'Gestion des comptes et écritures comptables.'
          ],
          [
            'name' => 'Facturation',
            'description' => 'Émission et suivi des factures clients.'
          ],
          [
            'name' => 'Paie',
            'description' => 'Gestion des salaires du personnel.'
          ],
          [
            'name' => 'Juridique',
            'description' => 'Gestion des aspects légaux et contractuels.'
          ],
        ]
      ],
      [
        'name' => 'Ressources humaines',
        'description' => 'Gère le personnel et les relations humaines.',
        'services' => [
          [
            'name' => 'Recrutement',
            'description' => 'Processus d’embauche des agents.'
          ],
          [
            'name' => 'Gestion des contrats',
            'description' => 'Suivi administratif des contrats.'
          ],
          [
            'name' => 'Suivi disciplinaire',
            'description' => 'Gestion des sanctions et comportements.'
          ],
          [
            'name' => 'Planification',
            'description' => 'Organisation des plannings des agents.'
          ],
        ]
      ],
      [
        'name' => 'Département logistique & technique',
        'description' => 'Gère les équipements, véhicules et ressources matérielles.',
        'services' => [
          [
            'name' => 'Gestion des équipements',
            'description' => 'Suivi des matériels utilisés.'
          ],
          [
            'name' => 'Maintenance véhicules',
            'description' => 'Entretien des véhicules.'
          ],
          [
            'name' => 'Approvisionnement',
            'description' => 'Gestion des achats et stocks.'
          ],
          [
            'name' => 'Gestion des stocks',
            'description' => 'Suivi des entrées et sorties de matériel.'
          ],
        ]
      ],
      [
        'name' => 'Département commercial & marketing',
        'description' => 'Développe les activités commerciales et la relation client.',
        'services' => [
          [
            'name' => 'Prospection',
            'description' => 'Recherche de nouveaux clients.'
          ],
          [
            'name' => 'Appels d’offres',
            'description' => 'Réponse aux marchés publics et privés.'
          ],
          [
            'name' => 'Suivi clients',
            'description' => 'Gestion des relations clients existants.'
          ],
          [
            'name' => 'Relation client',
            'description' => 'Amélioration de la satisfaction client.'
          ],
        ]
      ],
      [
        'name' => 'Systèmes d’information',
        'description' => 'Gère les outils informatiques et la sécurité des données.',
        'services' => [
          [
            'name' => 'Gestion des logiciels',
            'description' => 'Maintenance des applications internes.'
          ],
          [
            'name' => 'Sécurité informatique',
            'description' => 'Protection des systèmes et données.'
          ],
          [
            'name' => 'Support technique',
            'description' => 'Assistance aux utilisateurs.'
          ],
          [
            'name' => 'Base de données',
            'description' => 'Gestion et optimisation des données.'
          ],
        ]
      ],
    ];
  }

  public function getAnnees(): array
  {
    return [
      [
        'name' => '2024',
        'start_at' => '2024-01-01',
        'objectif' => '...'
      ],
      [
        'name' => '2025',
        'start_at' => '2025-01-01',
        'objectif' => '...'
      ],
      [
        'name' => '2026',
        'start_at' => '2026-01-01',
        'objectif' => '...'
      ],
    ];
  }

  public function getArticles(): array
  {
    return [
      [
        'name' => 'Équipements des agents',
        'description' => 'Articles utilisés par les agents de sécurité pour leurs missions quotidiennes.',
        'articles' => [
          [
            'name' => 'Uniforme de sécurité',
            'description' => 'Tenue complète des agents',
            'type' => 'durable'
          ],
          [
            'name' => 'Chaussures de sécurité',
            'description' => 'Chaussures renforcées',
            'type' => 'durable'
          ],
          [
            'name' => 'Gilet de sécurité',
            'description' => 'Gilet haute visibilité',
            'type' => 'durable'
          ],
          [
            'name' => 'Badge agent',
            'description' => 'Carte d’identification',
            'type' => 'durable'
          ],
          [
            'name' => 'Lampe torche',
            'description' => 'Éclairage pour patrouille nocturne',
            'type' => 'durable'
          ],
        ]
      ],
      [
        'name' => 'Communication',
        'description' => 'Équipements de communication entre agents et centre de contrôle.',
        'articles' => [
          [
            'name' => 'Talkie-walkie',
            'description' => 'Radio de communication courte distance',
            'type' => 'durable'
          ],
          [
            'name' => 'Oreillette',
            'description' => 'Accessoire discret pour communication',
            'type' => 'durable'
          ],
          [
            'name' => 'Radio mobile',
            'description' => 'Radio embarquée dans les véhicules',
            'type' => 'durable'
          ],
        ]
      ],
      [
        'name' => 'Sécurité électronique',
        'description' => 'Matériel de surveillance et de protection électronique.',
        'articles' => [
          [
            'name' => 'Caméra CCTV',
            'description' => 'Caméra de surveillance vidéo',
            'type' => 'durable'
          ],
          [
            'name' => 'Enregistreur DVR',
            'description' => 'Stockage des vidéos de surveillance',
            'type' => 'durable'
          ],
          [
            'name' => 'Alarme anti-intrusion',
            'description' => 'Système d’alerte en cas d’intrusion',
            'type' => 'durable'
          ],
          [
            'name' => 'Badgeuse',
            'description' => 'Contrôle d’accès par badge',
            'type' => 'durable'
          ],
          [
            'name' => 'Capteur de mouvement',
            'description' => 'Détection de présence',
            'type' => 'durable'
          ],
        ]
      ],
      [
        'name' => 'Transport de fonds',
        'description' => 'Matériel utilisé pour la sécurisation des valeurs.',
        'articles' => [
          [
            'name' => 'Sac de transport sécurisé',
            'description' => 'Sac scellé pour argent',
            'type' => 'durable'
          ],
          [
            'name' => 'Mallette blindée',
            'description' => 'Protection des fonds sensibles',
            'type' => 'durable'
          ],
          [
            'name' => 'Traceur GPS',
            'description' => 'Suivi des véhicules',
            'type' => 'durable'
          ],
          [
            'name' => 'Coffre sécurisé mobile',
            'description' => 'Stockage temporaire de fonds',
            'type' => 'durable'
          ],
        ]
      ],
      [
        'name' => 'Cynophilie',
        'description' => 'Équipements pour les unités avec chiens de sécurité.',
        'articles' => [
          [
            'name' => 'Harnais chien',
            'description' => 'Équipement de contrôle du chien',
            'type' => 'durable'
          ],
          [
            'name' => 'Laisse renforcée',
            'description' => 'Laisse de sécurité',
            'type' => 'durable'
          ],
          [
            'name' => 'Muselière',
            'description' => 'Protection et contrôle',
            'type' => 'durable'
          ],
          [
            'name' => 'Nourriture chien',
            'description' => 'Alimentation des chiens de service',
            'type' => 'consommable'
          ],
        ]
      ],
      [
        'name' => 'Logistique et maintenance',
        'description' => 'Matériel de support et d’entretien des opérations.',
        'articles' => [
          [
            'name' => 'Batterie rechargeable',
            'description' => 'Alimentation des équipements',
            'type' => 'consommable'
          ],
          [
            'name' => 'Groupe électrogène',
            'description' => 'Source d’énergie autonome',
            'type' => 'durable'
          ],
          [
            'name' => 'Kit de réparation',
            'description' => 'Outils de maintenance',
            'type' => 'consommable'
          ],
          [
            'name' => 'Carburant',
            'description' => 'Alimentation des véhicules',
            'type' => 'consommable'
          ],
        ]
      ],
      [
        'name' => 'Fournitures administratives',
        'description' => 'Matériel de bureau et administratif.',
        'articles' => [
          [
            'name' => 'Ordinateur',
            'description' => 'Poste de travail',
            'type' => 'durable'
          ],
          [
            'name' => 'Imprimante',
            'description' => 'Impression de documents',
            'type' => 'durable'
          ],
          [
            'name' => 'Papier A4',
            'description' => 'Support d’impression',
            'type' => 'consommable'
          ],
          [
            'name' => 'Stylos',
            'description' => 'Écriture administrative',
            'type' => 'consommable'
          ],
        ]
      ],
    ];
  }
}