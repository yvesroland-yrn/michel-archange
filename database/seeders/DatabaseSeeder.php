<?php

namespace Database\Seeders;

use App\Models\{
    User, Ceb, Clerge, ConseilParoissial, MouvementParoissial, Mouvement,
    Fidele, Bapteme, Sacrement, AnneeCatechetique, ClasseCate, Catechiste,
    Catechumene, Evenement, Intention, Annonce, Recette, Depense, DenierCulte, Casuel
};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $allPermissions = [
            'fideles', 'sacrements', 'cebs', 'mouvements', 'clerge',
            'conseil_paroissial', 'mouvement_paroissial', 'evenements',
            'intentions', 'annonces', 'annees_catechetiques', 'classes_cate',
            'catechistes', 'catechumenes', 'finances', 'users', 'contacts'
        ];

        // 1. UTILISATEURS
        $admin = User::updateOrCreate(['email' => 'admin@paroisse.test'], [
            'name' => 'Administrateur Général',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'permissions' => $allPermissions
        ]);

        User::updateOrCreate(['email' => 'admin@saintvincent-abobodoume.ci'], [
            'name' => 'Secrétariat Numérique St Vincent',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'permissions' => $allPermissions
        ]);

        $cureUser = User::updateOrCreate(['email' => 'cure@saintvincent-abobodoume.ci'], [
            'name' => 'Père Jean-Baptiste AKÉ (Curé)',
            'password' => Hash::make('password'),
            'role' => 'cure',
            'permissions' => array_diff($allPermissions, ['users'])
        ]);

        User::updateOrCreate(['email' => 'vicaire@saintvincent-abobodoume.ci'], [
            'name' => 'Père Vincent de Paul KOUASSI (Vicaire)',
            'password' => Hash::make('password'),
            'role' => 'cure',
            'permissions' => array_diff($allPermissions, ['users'])
        ]);

        $secretaireUser = User::updateOrCreate(['email' => 'secretaire@saintvincent-abobodoume.ci'], [
            'name' => 'Secrétaire Paroissiale',
            'password' => Hash::make('password'),
            'role' => 'secretaire',
            'permissions' => ['fideles', 'sacrements', 'cebs', 'mouvements', 'clerge', 'conseil_paroissial', 'mouvement_paroissial', 'evenements', 'intentions', 'annonces', 'annees_catechetiques', 'classes_cate', 'catechistes', 'catechumenes', 'contacts']
        ]);

        $tresorierUser = User::updateOrCreate(['email' => 'tresorier@saintvincent-abobodoume.ci'], [
            'name' => 'Trésorier Paroissial',
            'password' => Hash::make('password'),
            'role' => 'tresorier',
            'permissions' => ['finances', 'intentions']
        ]);

        User::updateOrCreate(['email' => 'catechiste@saintvincent-abobodoume.ci'], [
            'name' => 'Responsable Catéchèse',
            'password' => Hash::make('password'),
            'role' => 'catechiste',
            'permissions' => ['annees_catechetiques', 'classes_cate', 'catechistes', 'catechumenes']
        ]);

        // 2. CLERGÉ
        $clergesData = [
            [
                'nom' => 'AKÉ',
                'prenom' => 'Jean-Baptiste',
                'role' => 'cure',
                'biographie' => 'Curé de la Paroisse Saint Vincent de Paul d\'Abobo Doumé. Pasteur au grand cœur, dévoué à l\'évangélisation, au soutien des familles et aux œuvres de charité envers les plus fragiles.',
                'telephone' => '+225 25 20 00 00 00',
                'email' => 'cure@saintvincent-abobodoume.ci',
                'photo' => null,
                'actif' => true,
            ],
            [
                'nom' => 'KOUASSI',
                'prenom' => 'Vincent de Paul',
                'role' => 'vicaire',
                'biographie' => 'Vicaire paroissial, chargé de la pastorale des jeunes, des vocations sacerdotales et de l\'animation liturgique.',
                'telephone' => '+225 07 00 00 00 01',
                'email' => 'vicaire@saintvincent-abobodoume.ci',
                'photo' => null,
                'actif' => true,
            ],
            [
                'nom' => 'BROU',
                'prenom' => 'Emmanuel',
                'role' => 'resident',
                'biographie' => 'Prêtre accompagnateur spirituel des Communautés Ecclésiales de Base (CEB) et aumônier des mouvements de piété.',
                'telephone' => '+225 05 00 00 00 02',
                'email' => 'emmanuel.brou@saintvincent-abobodoume.ci',
                'photo' => null,
                'actif' => true,
            ]
        ];
        foreach ($clergesData as $c) {
            Clerge::updateOrCreate(['nom' => $c['nom'], 'prenom' => $c['prenom']], $c);
        }

        // 3. CONSEIL PAROISSIAL
        $conseilData = [
            ['nom' => 'YAO', 'prenom' => 'François-Xavier', 'role' => 'Vice-Président du Conseil Pastoral', 'telephone' => '+225 07 08 12 34 56', 'actif' => true],
            ['nom' => 'KOUADIO', 'prenom' => 'Marie-Chantal', 'role' => 'Secrétaire Générale du Conseil', 'telephone' => '+225 05 44 21 89 70', 'actif' => true],
            ['nom' => 'BAMBA', 'prenom' => 'Augustin', 'role' => 'Trésorier Général', 'telephone' => '+225 01 02 33 44 55', 'actif' => true],
            ['nom' => 'N\'GUESSAN', 'prenom' => 'Bernadette', 'role' => 'Responsable Commission Liturgie', 'telephone' => '+225 07 58 69 10 20', 'actif' => true],
            ['nom' => 'N\'DRI', 'prenom' => 'Vincent', 'role' => 'Responsable Commission Caritas & Charité', 'telephone' => '+225 05 12 78 90 11', 'actif' => true],
            ['nom' => 'KOFFI', 'prenom' => 'Thérèse', 'role' => 'Responsable Catéchèse & Formation', 'telephone' => '+225 07 45 67 89 01', 'actif' => true],
            ['nom' => 'KONAN', 'prenom' => 'Jean-Eudes', 'role' => 'Délégué de la Jeunesse paroissiale', 'telephone' => '+225 01 23 45 67 89', 'actif' => true],
        ];
        foreach ($conseilData as $cp) {
            ConseilParoissial::updateOrCreate(['nom' => $cp['nom'], 'prenom' => $cp['prenom']], $cp);
        }

        // 4. CEB (COMMUNAUTÉS ECCLÉSIALES DE BASE)
        $cebsData = [
            ['nom' => 'CEB Sainte Louise de Marillac', 'responsable' => 'M. Joseph Brou', 'zone_couverture' => 'Abobo-Doumé Secteur Lagune & Port', 'numero_responsable' => '+225 07 11 22 33 44'],
            ['nom' => 'CEB Saint Vincent de Paul', 'responsable' => 'Mme Hélène Akissi', 'zone_couverture' => 'Abobo-Doumé Centre (Autour de la Paroisse)', 'numero_responsable' => '+225 05 22 33 44 55'],
            ['nom' => 'CEB Notre-Dame de la Miséricorde', 'responsable' => 'M. Daniel Kouamé', 'zone_couverture' => 'Abobo-Doumé Secteur Rail et Marché', 'numero_responsable' => '+225 01 33 44 55 66'],
            ['nom' => 'CEB Saint Joseph Artisan', 'responsable' => 'M. Pierre Touré', 'zone_couverture' => 'Abobo-Doumé Extension Nord', 'numero_responsable' => '+225 07 44 55 66 77'],
            ['nom' => 'CEB Sainte Thérèse de l\'Enfant Jésus', 'responsable' => 'Mme Rose Koné', 'zone_couverture' => 'Abobo-Doumé Quartier Bel-Air', 'numero_responsable' => '+225 05 55 66 77 88'],
            ['nom' => 'CEB Sacré-Cœur de Jésus', 'responsable' => 'M. Michel Yao', 'zone_couverture' => 'Abobo-Doumé Grand Carrefour', 'numero_responsable' => '+225 01 66 77 88 99'],
            ['nom' => 'CEB Saint Jean-Paul II', 'responsable' => 'Mme Christine Bamba', 'zone_couverture' => 'Abobo-Doumé Plateau Résidentiel', 'numero_responsable' => '+225 07 77 88 99 00'],
        ];
        $cebModels = [];
        foreach ($cebsData as $c) {
            $cebModels[] = Ceb::updateOrCreate(['nom' => $c['nom']], $c);
        }

        // 5. MOUVEMENTS PAROISSIAUX & GROUPES
        $mouvementsData = [
            ['nom' => 'Société de Saint-Vincent-de-Paul', 'responsable' => 'M. Vincent N\'Dri', 'telephone_responsable' => '+225 05 12 78 90 11', 'icone' => 'bi-heart-fill'],
            ['nom' => 'Grande Chorale Saint-Vincent-de-Paul', 'responsable' => 'M. Christian Amani', 'telephone_responsable' => '+225 07 88 99 00 11', 'icone' => 'bi-music-note-beamed'],
            ['nom' => 'Chœur des Anges (Sainte-Cécile)', 'responsable' => 'Mme Patricia Yao', 'telephone_responsable' => '+225 05 99 00 11 22', 'icone' => 'bi-soundwave'],
            ['nom' => 'Légion de Marie (Notre-Dame de Grâce)', 'responsable' => 'Mme Philomène Koffi', 'telephone_responsable' => '+225 01 00 11 22 33', 'icone' => 'bi-flower1'],
            ['nom' => 'Servants de Messe (Saint Tarcisius)', 'responsable' => 'Frère David Konan', 'telephone_responsable' => '+225 07 12 23 34 45', 'icone' => 'bi-bell-fill'],
            ['nom' => 'Association des Femmes Catholiques (AFEC)', 'responsable' => 'Mme Viviane Kouadio', 'telephone_responsable' => '+225 05 23 34 45 56', 'icone' => 'bi-people-fill'],
            ['nom' => 'Association des Hommes Catholiques (AHC)', 'responsable' => 'M. Norbert Boka', 'telephone_responsable' => '+225 01 34 45 56 67', 'icone' => 'bi-person-badge-fill'],
            ['nom' => 'Renouveau Charismatique (Source d\'Eau Vive)', 'responsable' => 'M. Paulin N\'Goran', 'telephone_responsable' => '+225 07 45 56 67 78', 'icone' => 'bi-fire'],
            ['nom' => 'Jeunesse Mariale Vincentienne (JMV)', 'responsable' => 'Mlle Estelle Gnahoré', 'telephone_responsable' => '+225 05 56 67 78 89', 'icone' => 'bi-stars'],
            ['nom' => 'Scouts et Guides de Côte d\'Ivoire', 'responsable' => 'Chef Éric Diabaté', 'telephone_responsable' => '+225 01 67 78 89 90', 'icone' => 'bi-compass-fill'],
        ];
        $mvtModels = [];
        foreach ($mouvementsData as $m) {
            MouvementParoissial::updateOrCreate(['nom' => $m['nom']], $m);
            $mvtModels[] = Mouvement::updateOrCreate(['nom' => $m['nom']], [
                'responsable' => $m['responsable'],
                'date_creation' => Carbon::now()->subYears(5),
                'description' => 'Mouvement engagé dans la prière, le service et la vie fraternelle de la Paroisse Saint Vincent de Paul d\'Abobo Doumé.'
            ]);
        }

        // 6. ANNONCES
        $now = Carbon::now();
        $annonces = [
            [
                'titre' => 'Solennité patronale de Saint Vincent de Paul d\'Abobo Doumé',
                'contenu' => "La communauté paroissiale a la joie d'annoncer la grande fête patronale de Saint Vincent de Paul, Apôtre de la Charité. Au programme : Triduum préparatoire de prière et d'enseignements, veillée de louange et messe solennelle d'action de grâce présidée par les autorités diocésaines. Une grande collecte de dons et vivres est ouverte pour les démunis.",
                'publie_le' => $now->copy()->subDays(3),
                'expire_le' => $now->copy()->addMonths(1),
            ],
            [
                'titre' => 'Inscriptions et Réinscriptions à la Catéchèse 2026-2027',
                'contenu' => "Les inscriptions pour l'année catéchétique 2026-2027 sont ouvertes au secrétariat paroissial pour toutes les sections : Éveil à la foi (4-6 ans), Première Communion, Profession de foi, Confirmation et Catéchuménat des Adultes. Pièces à fournir : Extrait d'acte de naissance et certificat de baptême (pour les déjà baptisés).",
                'publie_le' => $now->copy()->subDays(5),
                'expire_le' => $now->copy()->addMonths(2),
            ],
            [
                'titre' => 'Opération Caritas Saint-Vincent : « Un cœur pour mon frère »',
                'contenu' => "Fidèles à la parole de notre patron : « Que tout se fasse dans la charité », la commission Caritas lance une vaste collecte de denrées de première nécessité (riz, huile, lait, savon, fournitures) pour soutenir 150 familles vulnérables d'Abobo-Doumé. Déposez vos dons au bureau d'accueil paroissial.",
                'publie_le' => $now->copy()->subDays(7),
                'expire_le' => $now->copy()->addWeeks(3),
            ],
            [
                'titre' => 'Adoration Eucharistique & Permanence des Confessions',
                'contenu' => "L'Adoration du Très Saint Sacrement se tient chaque jeudi de 18h30 à 20h00, suivie d'une prière pour les malades. Les prêtres reçoivent pour le sacrement de réconciliation tous les samedis de 16h00 à 18h00 dans l'église.",
                'publie_le' => $now->copy()->subDays(10),
                'expire_le' => $now->copy()->addMonths(3),
            ],
            [
                'titre' => 'Service d\'Intention de Messe en Ligne désormais disponible',
                'contenu' => "Les paroissiens d'Abobo Doumé et de la diaspora peuvent dès à présent demander des messes (Action de grâce, Défunt, Santé, Succès aux examens) directement en ligne sur ce site avec paiement instantané et sécurisé via GeniusPay (Wave, Orange, MTN, Moov, Carte bancaire).",
                'publie_le' => $now->copy()->subDays(12),
                'expire_le' => $now->copy()->addMonths(6),
            ]
        ];
        foreach ($annonces as $a) {
            Annonce::updateOrCreate(['titre' => $a['titre']], $a);
        }

        // 7. ÉVÉNEMENTS
        $evenements = [
            [
                'titre' => 'Grande Messe dominicale des Familles',
                'type' => 'messe',
                'date_heure' => $now->copy()->next(Carbon::SUNDAY)->setTime(9, 0),
                'lieu' => 'Église paroissiale Saint Vincent de Paul',
                'celebrant' => 'Père Jean-Baptiste AKÉ (Curé)',
                'description' => 'Animation assurée par la Grande Chorale Saint Vincent de Paul. Bénédiction des couples et des enfants.'
            ],
            [
                'titre' => 'Messe de l\'Aurore en semaine',
                'type' => 'messe',
                'date_heure' => $now->copy()->addDay()->setTime(6, 30),
                'lieu' => 'Église paroissiale',
                'celebrant' => 'Père Vincent de Paul KOUASSI',
                'description' => 'Messe quotidienne pour confier la journée de labeur au Seigneur.'
            ],
            [
                'titre' => 'Adoration Eucharistique du Jeudi',
                'type' => 'priere',
                'date_heure' => $now->copy()->next(Carbon::THURSDAY)->setTime(18, 30),
                'lieu' => 'Chœur de l\'Église',
                'celebrant' => 'Père Emmanuel BROU',
                'description' => 'Temps de silence, de méditation et d\'intercession communautaire.'
            ],
            [
                'titre' => 'Récollection paroissiale des Mouvements et CEB',
                'type' => 'formation',
                'date_heure' => $now->copy()->addWeeks(2)->setTime(8, 30),
                'lieu' => 'Salle polyvalente Saint Vincent',
                'celebrant' => 'Équipe pastorale',
                'description' => 'Thème : « Être apôtres de la charité au cœur de notre cité ».'
            ]
        ];
        $evModels = [];
        foreach ($evenements as $e) {
            $evModels[] = Evenement::updateOrCreate(['titre' => $e['titre']], $e);
        }

        // 8. ANNÉES CATÉCHÉTIQUES & CLASSES
        $anneeActive = AnneeCatechetique::updateOrCreate(['libelle' => '2026-2027'], [
            'date_debut' => '2026-10-01',
            'date_fin' => '2027-06-30',
            'statut' => 'actif',
            'observations' => 'Année pastorale de la Charité et de l\'Espérance.'
        ]);

        AnneeCatechetique::updateOrCreate(['libelle' => '2025-2026'], [
            'date_debut' => '2025-10-01',
            'date_fin' => '2026-06-30',
            'statut' => 'cloture',
            'observations' => 'Année clôturée avec succès.'
        ]);

        // Catéchistes
        $catechistes = [
            ['nom' => 'KOFFI', 'prenoms' => 'Thérèse', 'telephone' => '+225 07 45 67 89 01', 'section' => 'ENFANT', 'statut' => 'actif'],
            ['nom' => 'KOUAMÉ', 'prenoms' => 'Sylvain', 'telephone' => '+225 05 56 78 90 12', 'section' => 'ENFANT', 'statut' => 'actif'],
            ['nom' => 'BROU', 'prenoms' => 'Félicité', 'telephone' => '+225 01 67 89 01 23', 'section' => 'ENFANT', 'statut' => 'actif'],
            ['nom' => 'KONAN', 'prenoms' => 'Roger', 'telephone' => '+225 07 78 90 12 34', 'section' => 'JEUNE', 'statut' => 'actif'],
            ['nom' => 'N\'GUESSAN', 'prenoms' => 'Bernadette', 'telephone' => '+225 05 89 01 23 45', 'section' => 'JEUNE', 'statut' => 'actif'],
            ['nom' => 'YAO', 'prenoms' => 'François-Xavier', 'telephone' => '+225 01 90 12 34 56', 'section' => 'ADULTE', 'statut' => 'actif'],
        ];
        $catModels = [];
        foreach ($catechistes as $cat) {
            $catModels[] = Catechiste::updateOrCreate(['telephone' => $cat['telephone']], $cat);
        }

        $classes = [
            ['niveau' => 'Éveil à la foi', 'section' => 'ENFANT', 'code' => 'EVEIL-01', 'catechiste_id' => $catModels[0]->id, 'annee_catechetique_id' => $anneeActive->id],
            ['niveau' => '1ère Année Initiation', 'section' => 'ENFANT', 'code' => 'INIT-01', 'catechiste_id' => $catModels[1]->id, 'annee_catechetique_id' => $anneeActive->id],
            ['niveau' => '2ème Année Communion', 'section' => 'ENFANT', 'code' => 'COMM-01', 'catechiste_id' => $catModels[2]->id, 'annee_catechetique_id' => $anneeActive->id],
            ['niveau' => '3ème Année Approfondissement', 'section' => 'JEUNE', 'code' => 'APPRO-01', 'catechiste_id' => $catModels[3]->id, 'annee_catechetique_id' => $anneeActive->id],
            ['niveau' => '4ème Année Confirmation', 'section' => 'JEUNE', 'code' => 'CONF-01', 'catechiste_id' => $catModels[4]->id, 'annee_catechetique_id' => $anneeActive->id],
            ['niveau' => 'Catéchuménat Adultes', 'section' => 'ADULTE', 'code' => 'ADULTE-01', 'catechiste_id' => $catModels[5]->id, 'annee_catechetique_id' => $anneeActive->id],
        ];
        $classeModels = [];
        foreach ($classes as $cl) {
            $classeModels[] = ClasseCate::updateOrCreate(['code' => $cl['code']], $cl);
        }

        // 9. FIDÈLES
        $fidelesData = [
            ['nom' => 'KOUASSI', 'prenoms' => 'Jean-Luc', 'sexe' => 'M', 'date_naissance' => '1985-04-12', 'lieu_naissance' => 'Abidjan', 'telephone' => '+225 07 10 20 30 40', 'email' => 'jl.kouassi@gmail.com', 'profession' => 'Ingénieur Réseaux', 'quartier' => 'Abobo-Doumé Lagune', 'situation_matrimoniale' => 'Marié', 'ceb_id' => $cebModels[0]->id, 'statut' => 'actif'],
            ['nom' => 'KOUASSI', 'prenoms' => 'Marie-Claire', 'sexe' => 'F', 'date_naissance' => '1988-08-22', 'lieu_naissance' => 'Bouaké', 'telephone' => '+225 05 11 22 33 44', 'email' => 'mc.kouassi@gmail.com', 'profession' => 'Enseignante', 'quartier' => 'Abobo-Doumé Lagune', 'situation_matrimoniale' => 'Mariée', 'ceb_id' => $cebModels[0]->id, 'statut' => 'actif'],
            ['nom' => 'AMANI', 'prenoms' => 'Christian', 'sexe' => 'M', 'date_naissance' => '1979-11-05', 'lieu_naissance' => 'Yamoussoukro', 'telephone' => '+225 01 22 33 44 55', 'email' => 'c.amani@gmail.com', 'profession' => 'Comptable', 'quartier' => 'Abobo-Doumé Centre', 'situation_matrimoniale' => 'Marié', 'ceb_id' => $cebModels[1]->id, 'statut' => 'actif'],
            ['nom' => 'N\'DRI', 'prenoms' => 'Vincent', 'sexe' => 'M', 'date_naissance' => '1974-03-19', 'lieu_naissance' => 'Tiassalé', 'telephone' => '+225 07 33 44 55 66', 'email' => 'v.ndri@gmail.com', 'profession' => 'Agent Maritime', 'quartier' => 'Abobo-Doumé Centre', 'situation_matrimoniale' => 'Marié', 'ceb_id' => $cebModels[1]->id, 'statut' => 'actif'],
            ['nom' => 'KOUADIO', 'prenoms' => 'Viviane', 'sexe' => 'F', 'date_naissance' => '1982-06-15', 'lieu_naissance' => 'Dimbokro', 'telephone' => '+225 05 44 55 66 77', 'email' => 'v.kouadio@gmail.com', 'profession' => 'Commerçante', 'quartier' => 'Abobo-Doumé Bel-Air', 'situation_matrimoniale' => 'Mariée', 'ceb_id' => $cebModels[4]->id, 'statut' => 'actif'],
            ['nom' => 'BOKA', 'prenoms' => 'Norbert', 'sexe' => 'M', 'date_naissance' => '1970-12-01', 'lieu_naissance' => 'Agboville', 'telephone' => '+225 01 55 66 77 88', 'email' => 'n.boka@gmail.com', 'profession' => 'Cadre d\'Administration', 'quartier' => 'Abobo-Doumé Extension Nord', 'situation_matrimoniale' => 'Marié', 'ceb_id' => $cebModels[3]->id, 'statut' => 'actif'],
            ['nom' => 'GNAHORÉ', 'prenoms' => 'Estelle', 'sexe' => 'F', 'date_naissance' => '2001-09-14', 'lieu_naissance' => 'Gagnoa', 'telephone' => '+225 07 66 77 88 99', 'email' => 'e.gnahore@gmail.com', 'profession' => 'Étudiante', 'quartier' => 'Abobo-Doumé Rail', 'situation_matrimoniale' => 'Célibataire', 'ceb_id' => $cebModels[2]->id, 'statut' => 'actif'],
            ['nom' => 'KONAN', 'prenoms' => 'David', 'sexe' => 'M', 'date_naissance' => '2003-02-18', 'lieu_naissance' => 'Abidjan', 'telephone' => '+225 05 77 88 99 00', 'email' => 'd.konan@gmail.com', 'profession' => 'Étudiant', 'quartier' => 'Abobo-Doumé Centre', 'situation_matrimoniale' => 'Célibataire', 'ceb_id' => $cebModels[1]->id, 'statut' => 'actif'],
            ['nom' => 'DIABATÉ', 'prenoms' => 'Éric', 'sexe' => 'M', 'date_naissance' => '1995-07-29', 'lieu_naissance' => 'Bouaké', 'telephone' => '+225 01 88 99 00 11', 'email' => 'e.diabate@gmail.com', 'profession' => 'Technicien Supérieur', 'quartier' => 'Abobo-Doumé Grand Carrefour', 'situation_matrimoniale' => 'Célibataire', 'ceb_id' => $cebModels[5]->id, 'statut' => 'actif'],
            ['nom' => 'BROU', 'prenoms' => 'Joseph', 'sexe' => 'M', 'date_naissance' => '1968-05-10', 'lieu_naissance' => 'Daoukro', 'telephone' => '+225 07 99 00 11 22', 'email' => 'j.brou@gmail.com', 'profession' => 'Retraité Portuaire', 'quartier' => 'Abobo-Doumé Lagune', 'situation_matrimoniale' => 'Marié', 'ceb_id' => $cebModels[0]->id, 'statut' => 'actif'],
            ['nom' => 'KOUASSI', 'prenoms' => 'Emmanuel Junior', 'sexe' => 'M', 'date_naissance' => '2018-03-25', 'lieu_naissance' => 'Abidjan', 'telephone' => '+225 07 10 20 30 40', 'profession' => 'Élève', 'quartier' => 'Abobo-Doumé Lagune', 'situation_matrimoniale' => 'Enfant', 'ceb_id' => $cebModels[0]->id, 'statut' => 'actif'],
            ['nom' => 'KOUASSI', 'prenoms' => 'Grace Emmanuelle', 'sexe' => 'F', 'date_naissance' => '2021-10-14', 'lieu_naissance' => 'Abidjan', 'telephone' => '+225 07 10 20 30 40', 'profession' => 'Enfant', 'quartier' => 'Abobo-Doumé Lagune', 'situation_matrimoniale' => 'Enfant', 'ceb_id' => $cebModels[0]->id, 'statut' => 'actif'],
        ];

        $fideleModels = [];
        foreach ($fidelesData as $f) {
            $fideleModels[] = Fidele::updateOrCreate(
                ['nom' => $f['nom'], 'prenoms' => $f['prenoms']],
                $f
            );
        }

        // Attachement aux mouvements
        if (isset($fideleModels[3]) && isset($mvtModels[0])) {
            $fideleModels[3]->mouvements()->syncWithoutDetaching([$mvtModels[0]->id => ['fonction' => 'Président']]);
        }
        if (isset($fideleModels[2]) && isset($mvtModels[1])) {
            $fideleModels[2]->mouvements()->syncWithoutDetaching([$mvtModels[1]->id => ['fonction' => 'Maître de Chœur']]);
        }
        if (isset($fideleModels[4]) && isset($mvtModels[5])) {
            $fideleModels[4]->mouvements()->syncWithoutDetaching([$mvtModels[5]->id => ['fonction' => 'Présidente AFEC']]);
        }

        // 10. BAPTÊMES & SACREMENTS
        Bapteme::updateOrCreate(['fidele_id' => $fideleModels[10]->id], [
            'numero_acte' => 'BAPT-2024-0012',
            'date_bapteme' => '2024-04-06',
            'lieu' => 'Église Paroissiale Saint Vincent de Paul d\'Abobo Doumé',
            'ministre' => 'Père Jean-Baptiste AKÉ',
            'parrain' => 'Christian Amani',
            'marraine' => 'Viviane Kouadio',
            'pere' => 'Jean-Luc KOUASSI',
            'mere' => 'Marie-Claire KOUASSI',
            'livre' => '2024',
            'folio' => '048'
        ]);

        Bapteme::updateOrCreate(['fidele_id' => $fideleModels[11]->id], [
            'numero_acte' => 'BAPT-2025-0005',
            'date_bapteme' => '2025-01-12',
            'lieu' => 'Église Paroissiale Saint Vincent de Paul d\'Abobo Doumé',
            'ministre' => 'Père Vincent de Paul KOUASSI',
            'parrain' => 'Norbert Boka',
            'marraine' => 'Thérèse Koffi',
            'pere' => 'Jean-Luc KOUASSI',
            'mere' => 'Marie-Claire KOUASSI',
            'livre' => '2025',
            'folio' => '012'
        ]);

        // Mariage
        Sacrement::updateOrCreate(['numero_acte' => 'MAR-2015-0018'], [
            'type' => 'mariage',
            'fidele_id' => $fideleModels[0]->id,
            'conjoint_id' => $fideleModels[1]->id,
            'date_celebration' => '2015-08-22',
            'lieu' => 'Église Saint Vincent de Paul d\'Abobo Doumé',
            'ministre' => 'Père Jean-Baptiste AKÉ',
            'temoin1' => 'Christian Amani',
            'temoin2' => 'Viviane Kouadio',
            'observations' => 'Mariage célébré en présence des familles et de la communauté chrétienne.'
        ]);

        // Confirmation
        Sacrement::updateOrCreate(['numero_acte' => 'CONF-2023-0045'], [
            'type' => 'confirmation',
            'fidele_id' => $fideleModels[6]->id,
            'date_celebration' => '2023-05-28',
            'lieu' => 'Église Saint Vincent de Paul d\'Abobo Doumé',
            'ministre' => 'Monseigneur Jean Salomon Lezoutié, Évêque de Yopougon',
            'temoin1' => 'Marie-Chantal Kouadio',
            'observations' => 'Sacrement de la Confirmation reçu avec ferveur.'
        ]);

        // 11. CATÉCHUMÈNES
        Catechumene::updateOrCreate(['fidele_id' => $fideleModels[10]->id, 'classe_cate_id' => $classeModels[2]->id], [
            'statut' => 'inscrit',
            'observation' => 'Préparation active à la Première Communion.'
        ]);

        // 12. INTENTIONS DE MESSE (dont intentions reçues en ligne et au guichet)
        $prochainDimanche = $now->copy()->next(Carbon::SUNDAY)->toDateString();
        $prochainSamedi = $now->copy()->next(Carbon::SATURDAY)->toDateString();
        $mardiProchain = $now->copy()->next(Carbon::TUESDAY)->toDateString();
        $jeudiProchain = $now->copy()->next(Carbon::THURSDAY)->toDateString();

        $intentionsData = [
            [
                'recu_numero' => 'INT-2026-0001',
                'demandeur' => 'Famille KOUASSI Jean-Luc',
                'telephone' => '+225 07 10 20 30 40',
                'intention' => 'Action de grâce pour les 10 ans de mariage et bénédiction divine sur les enfants.',
                'offrande' => 6000,
                'date_messe' => $prochainDimanche,
                'jour_messe' => 'dimanche',
                'heure_messe' => '09h00',
                'jour_messe_detaille' => 'dimanche_9h',
                'type' => 'action_grace',
                'evenement_id' => $evModels[0]->id,
                'statut' => 'recue',
                'origine' => 'en_ligne',
                'paiement_statut' => 'paye',
                'paiement_reference' => 'GP-SV-2026-1011',
                'recu_token' => 'tok_sv_001_grace',
                'user_id' => $admin->id
            ],
            [
                'recu_numero' => 'INT-2026-0002',
                'demandeur' => 'Mme Viviane KOUADIO',
                'telephone' => '+225 05 44 55 66 77',
                'intention' => 'Repos éternel de l\'âme de Papa Kouadio et consolation pour toute la famille éprouvée.',
                'offrande' => 3000,
                'date_messe' => $mardiProchain,
                'jour_messe' => 'mardi',
                'heure_messe' => '19h00',
                'jour_messe_detaille' => 'mardi_19h',
                'type' => 'repos_eternel',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'en_ligne',
                'paiement_statut' => 'paye',
                'paiement_reference' => 'GP-SV-2026-1012',
                'recu_token' => 'tok_sv_002_repos',
                'user_id' => $admin->id
            ],
            [
                'recu_numero' => 'INT-2026-0003',
                'demandeur' => 'M. Christian AMANI',
                'telephone' => '+225 01 22 33 44 55',
                'intention' => 'Action de grâce pour la protection reçue et prière pour la paix et l\'unité en Côte d\'Ivoire.',
                'offrande' => 5000,
                'date_messe' => $prochainDimanche,
                'jour_messe' => 'dimanche',
                'heure_messe' => '09h00',
                'jour_messe_detaille' => 'dimanche_9h',
                'type' => 'action_grace',
                'evenement_id' => $evModels[0]->id,
                'statut' => 'recue',
                'origine' => 'en_ligne',
                'paiement_statut' => 'paye',
                'user_id' => $secretaireUser->id
            ],
            [
                'recu_numero' => 'INT-2026-0004',
                'demandeur' => 'M. et Mme KONAN Michel',
                'telephone' => '+225 07 55 66 77 88',
                'intention' => 'Action de grâce fervente pour une guérison inespérée et action de grâce au Sacré-Cœur.',
                'offrande' => 10000,
                'date_messe' => $prochainDimanche,
                'jour_messe' => 'dimanche',
                'heure_messe' => '07h00',
                'jour_messe_detaille' => 'dimanche_7h',
                'type' => 'action_grace',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'guichet',
                'paiement_statut' => 'paye',
                'user_id' => $secretaireUser->id
            ],
            [
                'recu_numero' => 'INT-2026-0005',
                'demandeur' => 'Famille BÉDIÉ & Alliés',
                'telephone' => '+225 05 12 34 56 78',
                'intention' => 'Pour le repos de l\'âme de nos très chers défunts de la famille et des âmes du Purgatoire.',
                'offrande' => 5000,
                'date_messe' => $prochainDimanche,
                'jour_messe' => 'dimanche',
                'heure_messe' => '07h00',
                'jour_messe_detaille' => 'dimanche_7h',
                'type' => 'repos_eternel',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'guichet',
                'paiement_statut' => 'paye',
                'user_id' => $secretaireUser->id
            ],
            [
                'recu_numero' => 'INT-2026-0006',
                'demandeur' => 'Jeunesse Paroissiale SVDP',
                'telephone' => '+225 01 44 88 99 00',
                'intention' => 'Prière spéciale pour le succès aux examens et concours de tous les élèves et étudiants.',
                'offrande' => 5000,
                'date_messe' => $prochainDimanche,
                'jour_messe' => 'dimanche',
                'heure_messe' => '11h00',
                'jour_messe_detaille' => 'dimanche_11h',
                'type' => 'autre',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'guichet',
                'paiement_statut' => 'paye',
                'user_id' => $secretaireUser->id
            ],
            [
                'recu_numero' => 'INT-2026-0007',
                'demandeur' => 'Mme Clotilde YAO',
                'telephone' => '+225 07 33 22 11 00',
                'intention' => 'Action de grâce pour la naissance du petit-fils et bénédiction sur toute la lignée familiale.',
                'offrande' => 5000,
                'date_messe' => $prochainDimanche,
                'jour_messe' => 'dimanche',
                'heure_messe' => '11h00',
                'jour_messe_detaille' => 'dimanche_11h',
                'type' => 'action_grace',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'en_ligne',
                'paiement_statut' => 'paye',
                'recu_token' => 'tok_sv_007_grace',
                'user_id' => $admin->id
            ],
            [
                'recu_numero' => 'INT-2026-0008',
                'demandeur' => 'Fraternité Saint Vincent de Paul',
                'telephone' => '+225 05 99 88 77 66',
                'intention' => 'Action de grâce pour tous les bienfaiteurs de la charité et secours aux familles démunies.',
                'offrande' => 5000,
                'date_messe' => $prochainDimanche,
                'jour_messe' => 'dimanche',
                'heure_messe' => '18h30',
                'jour_messe_detaille' => 'dimanche_18h30',
                'type' => 'action_grace',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'guichet',
                'paiement_statut' => 'paye',
                'user_id' => $admin->id
            ],
            [
                'recu_numero' => 'INT-2026-0009',
                'demandeur' => 'Mme Jeanne d\'Arc N\'GUESSAN',
                'telephone' => '+225 01 77 66 55 44',
                'intention' => 'Messe anticipée du Dimanche : Repos éternel de notre mère chérie et paix divine.',
                'offrande' => 5000,
                'date_messe' => $prochainSamedi,
                'jour_messe' => 'samedi',
                'heure_messe' => '18h30',
                'jour_messe_detaille' => 'samedi_18h30',
                'type' => 'repos_eternel',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'en_ligne',
                'paiement_statut' => 'paye',
                'recu_token' => 'tok_sv_009_samedi',
                'user_id' => $secretaireUser->id
            ],
            [
                'recu_numero' => 'INT-2026-0010',
                'demandeur' => 'M. Paulin TOURE',
                'telephone' => '+225 07 44 11 22 33',
                'intention' => 'Intention particulière : demande d\'ouverture professionnelle et délivrance divine.',
                'offrande' => 3000,
                'date_messe' => $prochainSamedi,
                'jour_messe' => 'samedi',
                'heure_messe' => '06h30',
                'jour_messe_detaille' => 'samedi_6h30',
                'type' => 'autre',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'guichet',
                'paiement_statut' => 'paye',
                'user_id' => $secretaireUser->id
            ],
            [
                'recu_numero' => 'INT-2026-0011',
                'demandeur' => 'Communauté des Catéchistes',
                'telephone' => '+225 05 66 44 22 11',
                'intention' => 'Intention particulière pour les vocations sacerdotales et religieuses dans la paroisse.',
                'offrande' => 4000,
                'date_messe' => $jeudiProchain,
                'jour_messe' => 'jeudi',
                'heure_messe' => '19h00',
                'jour_messe_detaille' => 'jeudi_19h',
                'type' => 'autre',
                'evenement_id' => null,
                'statut' => 'recue',
                'origine' => 'guichet',
                'paiement_statut' => 'paye',
                'user_id' => $secretaireUser->id
            ],
            [
                'recu_numero' => 'INT-2026-0012',
                'demandeur' => 'Famille ÉHOUMAN & Enfants',
                'telephone' => '+225 07 88 99 11 22',
                'intention' => 'Pour le repos de l\'âme de Papa Éhouman et réconfort spirituel de la famille.',
                'offrande' => 5000,
                'date_messe' => $prochainDimanche,
                'jour_messe' => 'dimanche',
                'heure_messe' => '09h00',
                'jour_messe_detaille' => 'dimanche_9h',
                'type' => 'repos_eternel',
                'evenement_id' => $evModels[0]->id,
                'statut' => 'recue',
                'origine' => 'guichet',
                'paiement_statut' => 'paye',
                'user_id' => $admin->id
            ],
        ];

        foreach ($intentionsData as $data) {
            Intention::updateOrCreate(['recu_numero' => $data['recu_numero']], $data);
        }

        // 13. FINANCES (RECETTES, DÉPENSES, DENIERS DU CULTE)
        Recette::updateOrCreate(['recu_numero' => 'REC-2026-001'], [
            'date' => $now->copy()->subDays(2)->toDateString(),
            'type' => 'Quête dominicale',
            'montant' => 385000,
            'fidele_id' => null,
            'ceb_id' => null,
            'donateur_nom' => 'Assemblée dominicale paroissiale',
            'note' => 'Quêtes combinées des 3 messes dominicales.',
            'user_id' => $tresorierUser->id
        ]);

        Recette::updateOrCreate(['recu_numero' => 'REC-2026-002'], [
            'date' => $now->copy()->subDays(4)->toDateString(),
            'type' => 'Don Caritas',
            'montant' => 150000,
            'fidele_id' => $fideleModels[3]->id,
            'ceb_id' => $cebModels[1]->id,
            'donateur_nom' => 'Vincent N\'DRI',
            'note' => 'Don spécial pour la cantine de solidarité Saint Vincent de Paul.',
            'user_id' => $tresorierUser->id
        ]);

        Recette::updateOrCreate(['recu_numero' => 'REC-2026-003'], [
            'date' => $now->copy()->subDays(6)->toDateString(),
            'type' => 'Offrandes de messe',
            'montant' => 75000,
            'fidele_id' => null,
            'ceb_id' => null,
            'donateur_nom' => 'Fidèles divers',
            'note' => 'Intentions de messe de la semaine.',
            'user_id' => $tresorierUser->id
        ]);

        Depense::updateOrCreate(['libelle' => 'Fournitures liturgiques (Hosties, vin de messe, cierges)'], [
            'date' => $now->copy()->subDays(5)->toDateString(),
            'categorie' => 'Culte & Liturgie',
            'montant' => 65000,
            'user_id' => $tresorierUser->id
        ]);

        Depense::updateOrCreate(['libelle' => 'Colis alimentaires et assistance Caritas aux familles démunies'], [
            'date' => $now->copy()->subDays(3)->toDateString(),
            'categorie' => 'Charité & Solidarité',
            'montant' => 120000,
            'user_id' => $tresorierUser->id
        ]);

        Depense::updateOrCreate(['libelle' => 'Factures électricité et eau de l\'Église et du presbytère'], [
            'date' => $now->copy()->subDays(8)->toDateString(),
            'categorie' => 'Fonctionnement',
            'montant' => 95000,
            'user_id' => $tresorierUser->id
        ]);

        // Denier de culte
        DenierCulte::updateOrCreate(['fidele_id' => $fideleModels[0]->id, 'date_paiement' => $now->copy()->subDays(10)->toDateString()], [
            'montant' => 50000,
            'periode' => 'annuelle',
            'note' => 'Contribution annuelle au Denier du Culte.',
            'user_id' => $tresorierUser->id
        ]);

        DenierCulte::updateOrCreate(['fidele_id' => $fideleModels[2]->id, 'date_paiement' => $now->copy()->subDays(12)->toDateString()], [
            'montant' => 40000,
            'periode' => 'annuelle',
            'note' => 'Contribution annuelle au Denier du Culte.',
            'user_id' => $tresorierUser->id
        ]);

        // Casuels
        Casuel::updateOrCreate(['fidele_id' => $fideleModels[0]->id, 'type' => 'bapteme'], [
            'nom' => $fideleModels[0]->nom,
            'prenoms' => $fideleModels[0]->prenoms,
            'profession' => $fideleModels[0]->profession,
            'numero' => 'CAS-2026-001',
            'montant' => 5000,
            'date_paiement' => $now->copy()->subMonths(1)->toDateString(),
            'note' => 'Casuel d\'enregistrement de baptême pour Emmanuel Junior.',
            'user_id' => $tresorierUser->id
        ]);
    }
}
