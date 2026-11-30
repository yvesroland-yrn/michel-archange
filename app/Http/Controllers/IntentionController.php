<?php
namespace App\Http\Controllers;
use App\Models\{Intention, Evenement};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
class IntentionController extends CrudController {
    protected string $model = Intention::class; protected string $route = 'intentions';
    protected string $titre = 'Intentions de messe'; protected string $singulier = 'Intention';
    protected array $with = ['user']; protected array $searchable = ['demandeur', 'telephone', 'email', 'intention', 'recu_numero', 'paiement_reference'];

    protected function fields(): array {
        return [
            'demandeur' => ['Demandeur', 'text', true],
            'telephone' => ['Téléphone', 'text'],
            'email' => ['Email', 'email'],
            'type' => ['Type d\'intention', 'select', true, Intention::TYPES],
            'intention' => ['Intention', 'textarea', true],
            'offrande' => ['Offrande (FCFA)', 'number', true],
            'date_messe' => ['Date de la messe', 'date', true],
            'jour_messe' => ['Jour', 'select', false, Intention::JOURS_MESSE],
            'heure_messe' => ['Heure de messe', 'select', false, Intention::HEURES_MESSE],
            'jour_messe_detaille' => ['Créneau détaillé', 'select', false, Intention::JOURS_MESSE_DETAILLES],
            'statut' => ['Statut', 'select', true, Intention::STATUTS],
        ];
    }

    protected function columns(): array {
        return [
            'Reçu' => 'recu_numero',
            'Origine' => fn ($i) => $i->origine === 'en_ligne'
                ? '<span class="badge bg-info text-dark"><i class="bi bi-globe me-1"></i>En ligne</span>'
                : '<span class="badge bg-secondary"><i class="bi bi-building me-1"></i>Guichet</span>',
            'Demandeur' => fn ($i) => '<div><strong>' . e($i->demandeur) . '</strong>' . ($i->telephone ? '<br><small class="text-muted"><i class="bi bi-telephone"></i> ' . e($i->telephone) . '</small>' : '') . '</div>',
            'Type' => fn ($i) => '<span class="badge bg-light text-dark border">' . e($i->type_libelle) . '</span>',
            'Intention' => fn ($i) => e(str($i->intention)->limit(45)),
            'Messe (Jour & Heure)' => function ($i) {
                $date = $i->date_messe ? $i->date_messe->format('d/m/Y') : '-';
                $heure = $i->heure_messe;
                $jour = $i->jour_messe_libelle !== '-' ? $i->jour_messe_libelle : '';
                $creneau = $i->jour_messe_detaille_libelle !== '-' ? $i->jour_messe_detaille_libelle : '';
                
                $html = '<div><strong>' . $date . '</strong>';
                if ($heure) {
                    $html .= '<br><span class="badge bg-primary text-white"><i class="bi bi-clock me-1"></i>' . e($heure) . '</span>';
                } elseif ($creneau) {
                    $html .= '<br><span class="badge bg-light text-dark border">' . e($creneau) . '</span>';
                } elseif ($jour) {
                    $html .= '<br><span class="badge bg-light text-dark border">' . e($jour) . '</span>';
                }
                $html .= '</div>';
                return $html;
            },
            'Offrande' => fn ($i) => '<strong>' . number_format($i->offrande, 0, ',', ' ') . ' F</strong>' . ($i->origine === 'en_ligne' ? '<br>' . ($i->paiement_statut === 'paye' ? '<span class="badge bg-success" style="font-size:0.72rem"><i class="bi bi-check-circle"></i> Payé</span>' : '<span class="badge bg-warning text-dark" style="font-size:0.72rem"><i class="bi bi-hourglass-split"></i> ' . e($i->paiement_statut_libelle) . '</span>') : ''),
            'Statut' => fn ($i) => '<span class="badge ' . match($i->statut) { 'tiree' => 'bg-primary', 'celebree' => 'bg-success', default => 'bg-secondary' } . '">' . e($i->statut_libelle) . '</span>',
        ];
    }

    protected function links($item): array {
        $links = ['Reçu PDF' => route('intentions.recu', $item->id)];
        if ($item->origine === 'en_ligne' && $item->recu_token) {
            $links['Page reçu web'] = route('intentions.en-ligne.recu', $item->recu_token);
        }
        if ($item->origine === 'en_ligne' && $item->paiement_reference && $item->paiement_statut !== 'paye') {
            $links['Vérifier paiement'] = route('intentions.verifier-paiement', $item->id);
        }
        if ($item->statut === 'tiree') {
            $links['Marquer célébrée'] = route('intentions.celebrer', $item->id);
        }
        return $links;
    }

    protected function prepare(array $d, $item = null): array {
        if (!$item) {
            $d += [
                'recu_numero' => Intention::prochainRecu(),
                'user_id' => auth()->id(),
                'statut' => 'en_attente',
                'origine' => 'guichet',
                'paiement_statut' => 'paye',
                'numero_semaine' => Intention::getNumeroSemaine(),
            ];
        }
        return $d;
    }

    public function recu(Intention $intention) {
        $logoPath = public_path('images/saint.jpg');
        $logoData = base64_encode(file_get_contents($logoPath));
        $logoSrc = 'data:image/jpeg;base64,' . $logoData;

        return Pdf::loadView('pdf.recu', [
            'numero' => $intention->recu_numero,
            'date' => $intention->created_at,
            'de' => $intention->demandeur,
            'motif' => 'Offrande de messe — ' . $intention->intention,
            'montant' => $intention->offrande,
            'logoSrc' => $logoSrc,
            'categorie' => 'Intention de messe'
        ])->stream("recu-{$intention->recu_numero}.pdf");
    }

    // Marquer une intention comme célébrée
    public function celebrer(Intention $intention) {
        $intention->marquerCelebree();
        return back()->with('ok', 'Intention marquée comme célébrée.');
    }

    // Page de tirage des intentions
    public function tirage() {
        $numeroSemaine = request()->get('semaine', Intention::getNumeroSemaine());
        $intentionsEnAttente = Intention::getIntentionsEnAttente($numeroSemaine);
        $intentionsTirees = Intention::getIntentionsTirees($numeroSemaine);

        // Séparer par jour
        $samediIntentions = $intentionsTirees->where('jour_messe', 'samedi');
        $dimancheIntentions = $intentionsTirees->where('jour_messe', 'dimanche');

        return view('intentions.tirage', compact(
            'numeroSemaine',
            'intentionsEnAttente',
            'intentionsTirees',
            'samediIntentions',
            'dimancheIntentions'
        ));
    }

    // Effectuer le tirage des intentions
    public function effectuerTirage(Request $request) {
        $numeroSemaine = $request->get('semaine', Intention::getNumeroSemaine());
        $tirees = Intention::tirerIntentions($numeroSemaine);

        return redirect()->route('intentions.tirage', ['semaine' => $numeroSemaine])
            ->with('ok', count($tirees) . ' intention(s) tirée(s) pour la semaine ' . $numeroSemaine);
    }

    // Générer la liste des intentions pour impression
    public function listeSemaine(Request $request) {
        $numeroSemaine = $request->get('semaine', Intention::getNumeroSemaine());
        $intentionsTirees = Intention::getIntentionsTirees($numeroSemaine);

        $samediIntentions = $intentionsTirees->where('jour_messe', 'samedi');
        $dimancheIntentions = $intentionsTirees->where('jour_messe', 'dimanche');

        return Pdf::loadView('intentions.liste-pdf', compact(
            'numeroSemaine',
            'samediIntentions',
            'dimancheIntentions'
        ))->stream("intentions-semaine-{$numeroSemaine}.pdf");
    }

    // Override index pour utiliser la vue personnalisée avec filtres par jour et heure
    public function index(Request $r)
    {
        $filtre = $r->get('filtre', 'tous');
        $date = $r->get('date');
        $jour = $r->get('jour', 'tous');
        $heure = $r->get('heure', 'tous');
        $type = $r->get('type', 'tous');
        $statutFiltre = $r->get('statut_filtre', 'tous');

        $q = ($this->model)::with($this->with);

        // Appliquer le filtre par messe (Date, Jour, Heure, Type, Statut, Origine)
        $q->filtrerMesse([
            'date' => $date,
            'jour' => $jour,
            'heure' => $heure,
            'type' => $type,
            'statut' => $statutFiltre,
            'origine' => $filtre,
        ]);

        if ($r->filled('q') && $this->searchable) {
            $term = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_substr(trim((string) $r->get('q')), 0, 100));
            $q->where(fn ($w) => collect($this->searchable)->each(fn ($c) => $w->orWhere($c, 'like', '%'.$term.'%')));
        }

        // Calcul des totaux sur la sélection filtrée
        $totalFiltreCount = (clone $q)->count();
        $totalFiltreOffrandes = (clone $q)->sum('offrande');

        $items = $q->orderBy($this->order, $this->dir)->paginate(20)->withQueryString();

        $countTous = Intention::count();
        $countEnLigne = Intention::where('origine', 'en_ligne')->count();
        $countEnLignePayees = Intention::where('origine', 'en_ligne')->where('paiement_statut', 'paye')->count();
        $countGuichet = Intention::where('origine', 'guichet')->count();

        // Dates distinctes disponibles pour sélection rapide
        $datesDisponibles = Intention::whereNotNull('date_messe')
            ->selectRaw('DISTINCT date_messe')
            ->orderBy('date_messe', 'desc')
            ->pluck('date_messe')
            ->map(fn($d) => $d->format('Y-m-d'));

        return $this->view('intentions.index', [
            'items' => $items,
            'columns' => $this->columns(),
            'controller' => $this,
            'searchable' => (bool) $this->searchable,
            'filtre' => $filtre,
            'date' => $date,
            'jour' => $jour,
            'heure' => $heure,
            'type' => $type,
            'statutFiltre' => $statutFiltre,
            'totalFiltreCount' => $totalFiltreCount,
            'totalFiltreOffrandes' => $totalFiltreOffrandes,
            'datesDisponibles' => $datesDisponibles,
            'countTous' => $countTous,
            'countEnLigne' => $countEnLigne,
            'countEnLignePayees' => $countEnLignePayees,
            'countGuichet' => $countGuichet,
        ]);
    }

    // Tirer la liste des intentions de messe au format PDF officiel pour la célébration
    public function tirerMessePdf(Request $request)
    {
        $date = $request->get('date');
        $jour = $request->get('jour', 'tous');
        $heure = $request->get('heure', 'tous');
        $type = $request->get('type', 'tous');
        $statut = $request->get('statut_filtre', $request->get('statut', 'tous'));
        $filtre = $request->get('filtre', 'tous');

        $query = Intention::query();

        $query->filtrerMesse([
            'date' => $date,
            'jour' => $jour,
            'heure' => $heure,
            'type' => $type,
            'statut' => $statut,
            'origine' => $filtre,
        ]);

        if ($request->filled('q')) {
            $term = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_substr(trim((string) $request->get('q')), 0, 100));
            $query->where(function ($w) use ($term) {
                foreach (['demandeur', 'telephone', 'email', 'intention', 'recu_numero'] as $c) {
                    $w->orWhere($c, 'like', '%'.$term.'%');
                }
            });
        }

        $intentions = $query->orderBy('created_at', 'asc')->get();

        // Répartir par catégorie pour le célébrant
        $actionsDeGrace = $intentions->where('type', 'action_grace');
        $reposEternel = $intentions->where('type', 'repos_eternel');
        $autres = $intentions->where('type', 'autre');

        $totalOffrandes = $intentions->sum('offrande');

        $logoPath = public_path('images/saint-vincent-logo.jpg');
        $logoData = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
        $logoSrc = $logoData ? 'data:image/jpeg;base64,' . $logoData : '';

        // Formater le titre de la messe
        $titreMesse = 'Messe ' . ($date ? 'du ' . \Carbon\Carbon::parse($date)->locale('fr')->isoFormat('dddd D MMMM YYYY') : ($jour !== 'tous' ? 'du ' . ucfirst($jour) : ''));
        if ($heure !== 'tous') {
            $titreMesse .= ' à ' . $heure;
        }
        if (!$date && $jour === 'tous' && $heure === 'tous') {
            $titreMesse = 'Toutes les intentions sélectionnées';
        }

        return Pdf::loadView('intentions.feuille-messe-pdf', compact(
            'intentions',
            'actionsDeGrace',
            'reposEternel',
            'autres',
            'totalOffrandes',
            'date',
            'jour',
            'heure',
            'titreMesse',
            'logoSrc'
        ))->stream('feuille-intentions-' . ($date ?: ($jour !== 'tous' ? $jour : 'selection')) . ($heure !== 'tous' ? "-{$heure}" : '') . '.pdf');
    }

    // Tirer la liste des intentions de messe au format Word (.docx)
    public function tirerMesseWord(Request $request)
    {
        $date = $request->get('date');
        $jour = $request->get('jour', 'tous');
        $heure = $request->get('heure', 'tous');
        $type = $request->get('type', 'tous');
        $statut = $request->get('statut_filtre', $request->get('statut', 'tous'));
        $filtre = $request->get('filtre', 'tous');

        $query = Intention::query();

        $query->filtrerMesse([
            'date' => $date,
            'jour' => $jour,
            'heure' => $heure,
            'type' => $type,
            'statut' => $statut,
            'origine' => $filtre,
        ]);

        $intentions = $query->orderBy('created_at', 'asc')->get();

        $titreMesse = 'Messe ' . ($date ? 'du ' . \Carbon\Carbon::parse($date)->locale('fr')->isoFormat('dddd D MMMM YYYY') : ($jour !== 'tous' ? 'du ' . ucfirst($jour) : ''));
        if ($heure !== 'tous') {
            $titreMesse .= ' à ' . $heure;
        }

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText('PAROISSE SAINT VINCENT DE PAUL D\'ABOBO DOUMÉ', ['bold' => true, 'size' => 14, 'color' => '7A1515'], ['alignment' => 'center']);
        $section->addText('DIOCÈSE DE YOPOUGON', ['size' => 10, 'italic' => true], ['alignment' => 'center']);
        $section->addText('FEUILLE DES INTENTIONS DE MESSE', ['bold' => true, 'size' => 16, 'color' => 'C59B27'], ['alignment' => 'center']);
        $section->addText($titreMesse, ['bold' => true, 'size' => 12], ['alignment' => 'center']);
        $section->addTextBreak();

        // Tableau
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '7A1515', 'cellMargin' => 80]);
        $table->addRow();
        $table->addCell(1500)->addText('Reçu', ['bold' => true]);
        $table->addCell(2500)->addText('Demandeur', ['bold' => true]);
        $table->addCell(2000)->addText('Type', ['bold' => true]);
        $table->addCell(4500)->addText('Intention de prière', ['bold' => true]);

        foreach ($intentions as $i) {
            $table->addRow();
            $table->addCell(1500)->addText($i->recu_numero);
            $table->addCell(2500)->addText($i->demandeur);
            $table->addCell(2000)->addText($i->type_libelle);
            $table->addCell(4500)->addText($i->intention);
        }

        $filename = 'feuille-intentions-' . ($date ?: ($jour !== 'tous' ? $jour : 'selection')) . ($heure !== 'tous' ? "-{$heure}" : '') . '.docx';
        $tempPath = storage_path('app/temp/' . $filename);
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempPath);

        return response()->download($tempPath, $filename)->deleteFileAfterSend();
    }

    // Vérifier l'état d'un paiement en ligne directement auprès de GeniusPay
    public function verifierPaiement(Intention $intention, \App\Services\GeniusPayService $geniusPay)
    {
        if (!$intention->paiement_reference) {
            return back()->with('error', 'Aucune référence GeniusPay associée à cette intention.');
        }

        $payment = $geniusPay->getPayment($intention->paiement_reference);
        if ($payment) {
            $status = strtolower($payment['status'] ?? '');
            if (in_array($status, ['completed', 'successful', 'paid'])) {
                $intention->update([
                    'paiement_statut' => 'paye',
                    'paiement_methode' => $payment['payment_method'] ?? 'GeniusPay',
                    'paiement_payload' => $payment,
                ]);
                return back()->with('ok', 'Paiement GeniusPay vérifié avec succès : Confirmé et Payé.');
            } elseif (in_array($status, ['failed', 'cancelled'])) {
                $intention->update([
                    'paiement_statut' => 'echoue',
                    'paiement_payload' => $payment,
                ]);
                return back()->with('error', 'Le paiement GeniusPay est marqué comme échoué ou annulé.');
            } else {
                return back()->with('ok', 'Statut actuel GeniusPay : ' . ($payment['status'] ?? 'en cours'));
            }
        }

        return back()->with('error', 'Impossible de contacter l\'API GeniusPay pour cette transaction.');
    }

    // Exporter la liste simple (nom + intention) par type
    public function exportListe(Request $request) {
        $type = $request->get('type', 'tous'); // action_grace, repos_eternel, tous
        $numeroSemaine = $request->get('semaine', null);

        $query = Intention::query();

        // Filtrer par type si spécifié
        if ($type !== 'tous') {
            $query->where('type', $type);
        }

        // Filtrer par semaine si spécifié
        if ($numeroSemaine) {
            $query->where('numero_semaine', $numeroSemaine);
        }

        $intentions = $query->orderBy('created_at', 'desc')->get();

        // Créer un fichier CSV simple
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=intentions-{$type}" . ($numeroSemaine ? "-{$numeroSemaine}" : "") . ".csv",
        ];

        $callback = function () use ($intentions) {
            $file = fopen('php://output', 'w');
            // Ajouter BOM pour UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // En-têtes
            fputcsv($file, ['Demandeur', 'Intention', 'Type', 'Offrande (FCFA)'], ';');

            // Données
            foreach ($intentions as $intention) {
                fputcsv($file, [
                    $intention->demandeur,
                    $intention->intention,
                    $intention->type_libelle,
                    $intention->offrande,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Exporter en PDF simple
    public function exportPdf(Request $request) {
        $type = $request->get('type', 'tous');
        $numeroSemaine = $request->get('semaine', null);

        $query = Intention::query();

        if ($type !== 'tous') {
            $query->where('type', $type);
        }

        if ($numeroSemaine) {
            $query->where('numero_semaine', $numeroSemaine);
        }

        $intentions = $query->orderBy('created_at', 'desc')->get();

        $logoPath = public_path('images/saint.jpg');
        $logoData = base64_encode(file_get_contents($logoPath));
        $logoSrc = 'data:image/jpeg;base64,' . $logoData;

        return Pdf::loadView('intentions.export-pdf', compact(
            'intentions',
            'type',
            'numeroSemaine',
            'logoSrc'
        ))->stream("intentions-{$type}" . ($numeroSemaine ? "-{$numeroSemaine}" : "") . ".pdf");
    }

    // Exporter en Word
    public function exportWord(Request $request) {
        $type = $request->get('type', 'tous');
        $numeroSemaine = $request->get('semaine', null);

        $query = Intention::query();

        if ($type !== 'tous') {
            $query->where('type', $type);
        }

        if ($numeroSemaine) {
            $query->where('numero_semaine', $numeroSemaine);
        }

        $intentions = $query->orderBy('created_at', 'desc')->get();

        $phpWord = new PhpWord();

        // Ajouter une section
        $section = $phpWord->addSection();

        // Titre
        $section->addText('Liste des Intentions de Messe', ['bold' => true, 'size' => 16], ['alignment' => 'center']);
        $section->addTextBreak();

        if ($numeroSemaine) {
            $section->addText('Semaine : ' . $numeroSemaine, ['size' => 12], ['alignment' => 'center']);
            $section->addTextBreak();
        }

        if ($type !== 'tous') {
            $typeLibelle = Intention::TYPES[$type] ?? 'Tous';
            $section->addText('Type : ' . $typeLibelle, ['size' => 12], ['alignment' => 'center']);
            $section->addTextBreak();
        }

        // Tableau
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 80]);

        // En-têtes
        $table->addRow();
        $table->addCell(2000)->addText('Demandeur', ['bold' => true]);
        $table->addCell(5000)->addText('Intention', ['bold' => true]);
        $table->addCell(2000)->addText('Type', ['bold' => true]);

        // Données
        foreach ($intentions as $intention) {
            $table->addRow();
            $table->addCell(2000)->addText($intention->demandeur);
            $table->addCell(5000)->addText($intention->intention);
            $table->addCell(2000)->addText($intention->type_libelle);
        }

        // Sauvegarder
        $filename = "intentions-{$type}" . ($numeroSemaine ? "-{$numeroSemaine}" : "") . ".docx";
        $tempPath = storage_path('app/temp/' . $filename);

        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempPath);

        return response()->download($tempPath, $filename)->deleteFileAfterSend();
    }
}
