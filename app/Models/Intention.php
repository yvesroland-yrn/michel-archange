<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Intention extends Model {
    protected $guarded = [];
    protected $casts = [
        'date_messe' => 'date',
        'date_tirage' => 'date',
        'offrande' => 'integer',
        'paiement_payload' => 'array',
    ];

    const TYPES = [
        'action_grace' => 'Action de grâce',
        'repos_eternel' => 'Repos éternel (Défunts)',
        'autre' => 'Intention particulière',
    ];

    const JOURS_MESSE = [
        'dimanche' => 'Dimanche',
        'samedi' => 'Samedi',
        'lundi' => 'Lundi',
        'mardi' => 'Mardi',
        'mercredi' => 'Mercredi',
        'jeudi' => 'Jeudi',
        'vendredi' => 'Vendredi',
    ];

    const HEURES_MESSE = [
        '06h30' => '06h30',
        '07h00' => '07h00',
        '09h00' => '09h00',
        '11h00' => '11h00',
        '18h30' => '18h30',
        '19h00' => '19h00',
    ];

    const JOURS_MESSE_DETAILLES = [
        // Messes dominicales (Dimanche)
        'dimanche_7h' => 'Dimanche 07h00 (1ère Messe)',
        'dimanche_9h' => 'Dimanche 09h00 (Messe des Familles)',
        'dimanche_11h' => 'Dimanche 11h00 (Messe des Jeunes)',
        'dimanche_18h30' => 'Dimanche 18h30 (Messe du Soir)',
        // Samedi
        'samedi_6h30' => 'Samedi 06h30 (Messe du Matin)',
        'samedi_18h30' => 'Samedi 18h30 (Messe anticipée du Dimanche)',
        'samedi' => 'Samedi',
        // Messes de semaine (Mardi au Vendredi)
        'semaine_6h30' => 'Semaine (Mar-Ven) 06h30',
        'semaine_19h' => 'Semaine (Mar-Ven) 19h00',
        // Jours individuels
        'lundi_6h30' => 'Lundi 06h30',
        'lundi' => 'Lundi',
        'mardi_6h30' => 'Mardi 06h30',
        'mardi_19h' => 'Mardi 19h00',
        'mardi' => 'Mardi',
        'mercredi_6h30' => 'Mercredi 06h30',
        'mercredi_19h' => 'Mercredi 19h00',
        'mercredi' => 'Mercredi',
        'jeudi_6h30' => 'Jeudi 06h30',
        'jeudi_19h' => 'Jeudi 19h00',
        'jeudi' => 'Jeudi',
        'vendredi_6h30' => 'Vendredi 06h30',
        'vendredi_19h' => 'Vendredi 19h00',
        'vendredi' => 'Vendredi',
    ];

    const STATUTS = [
        'en_attente' => 'En attente de tirage',
        'tiree' => 'Tirée',
        'celebree' => 'Célébrée',
    ];

    const ORIGINES = [
        'guichet' => 'Au guichet',
        'en_ligne' => 'En ligne',
    ];

    const PAIEMENT_STATUTS = [
        'non_requis' => 'Non requis',
        'en_attente' => 'En attente',
        'paye' => 'Payé',
        'echoue' => 'Échoué',
        'annule' => 'Annulé',
    ];

    protected static function booted()
    {
        static::saving(function ($intention) {
            // Déterminer jour et heure à partir de jour_messe_detaille si présent
            if ($intention->jour_messe_detaille) {
                $detail = $intention->jour_messe_detaille;
                if (str_starts_with($detail, 'dimanche')) {
                    $intention->jour_messe = 'dimanche';
                    if (!$intention->heure_messe) {
                        if (str_contains($detail, '7h')) $intention->heure_messe = '07h00';
                        elseif (str_contains($detail, '9h')) $intention->heure_messe = '09h00';
                        elseif (str_contains($detail, '11h')) $intention->heure_messe = '11h00';
                        elseif (str_contains($detail, '18h30')) $intention->heure_messe = '18h30';
                    }
                } elseif (str_starts_with($detail, 'samedi')) {
                    $intention->jour_messe = 'samedi';
                    if (!$intention->heure_messe) {
                        if (str_contains($detail, '6h30')) $intention->heure_messe = '06h30';
                        elseif (str_contains($detail, '18h30')) $intention->heure_messe = '18h30';
                    }
                } elseif (str_starts_with($detail, 'lundi')) {
                    $intention->jour_messe = 'lundi';
                    if (!$intention->heure_messe && str_contains($detail, '6h30')) $intention->heure_messe = '06h30';
                } elseif (str_starts_with($detail, 'mardi')) {
                    $intention->jour_messe = 'mardi';
                    if (!$intention->heure_messe) {
                        if (str_contains($detail, '6h30')) $intention->heure_messe = '06h30';
                        elseif (str_contains($detail, '19h')) $intention->heure_messe = '19h00';
                    }
                } elseif (str_starts_with($detail, 'mercredi')) {
                    $intention->jour_messe = 'mercredi';
                    if (!$intention->heure_messe) {
                        if (str_contains($detail, '6h30')) $intention->heure_messe = '06h30';
                        elseif (str_contains($detail, '19h')) $intention->heure_messe = '19h00';
                    }
                } elseif (str_starts_with($detail, 'jeudi')) {
                    $intention->jour_messe = 'jeudi';
                    if (!$intention->heure_messe) {
                        if (str_contains($detail, '6h30')) $intention->heure_messe = '06h30';
                        elseif (str_contains($detail, '19h')) $intention->heure_messe = '19h00';
                    }
                } elseif (str_starts_with($detail, 'vendredi')) {
                    $intention->jour_messe = 'vendredi';
                    if (!$intention->heure_messe) {
                        if (str_contains($detail, '6h30')) $intention->heure_messe = '06h30';
                        elseif (str_contains($detail, '19h')) $intention->heure_messe = '19h00';
                    }
                } elseif (str_starts_with($detail, 'semaine')) {
                    if (!$intention->heure_messe) {
                        if (str_contains($detail, '6h30')) $intention->heure_messe = '06h30';
                        elseif (str_contains($detail, '19h')) $intention->heure_messe = '19h00';
                    }
                }
            }

            // Si date_messe est présente mais jour_messe est vide, calculer le jour de la semaine
            if ($intention->date_messe && empty($intention->jour_messe)) {
                $days = [
                    0 => 'dimanche',
                    1 => 'lundi',
                    2 => 'mardi',
                    3 => 'mercredi',
                    4 => 'jeudi',
                    5 => 'vendredi',
                    6 => 'samedi',
                ];
                $dayNum = $intention->date_messe->dayOfWeek;
                $intention->jour_messe = $days[$dayNum] ?? 'dimanche';
            }
        });
    }

    public function user() { return $this->belongsTo(User::class); }

    public static function prochainRecu(): string {
        $year = now()->year;
        $lastNumero = static::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->value('recu_numero');

        if ($lastNumero) {
            $parts = explode('-', $lastNumero);
            $lastSequence = (int) end($parts);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }

        return sprintf('I-%d-%05d', $year, $newSequence);
    }

    public static function genererRecuToken(): string {
        do {
            $token = Str::random(32);
        } while (static::where('recu_token', $token)->exists());

        return $token;
    }

    // Obtenir le numéro de semaine actuel
    public static function getNumeroSemaine(): string {
        return now()->format('o-\WW');
    }

    // Scopes
    public function scopeEnLigne($query) {
        return $query->where('origine', 'en_ligne');
    }

    public function scopeGuichet($query) {
        return $query->where('origine', 'guichet');
    }

    // Obtenir les intentions en attente pour une semaine donnée
    public static function getIntentionsEnAttente(?string $numeroSemaine = null): \Illuminate\Database\Eloquent\Collection
    {
        $numeroSemaine = $numeroSemaine ?? self::getNumeroSemaine();
        return self::where('statut', 'en_attente')
            ->where(function ($q) {
                $q->where('origine', 'guichet')
                  ->orWhere('paiement_statut', 'paye');
            })
            ->where('numero_semaine', $numeroSemaine)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    // Obtenir les intentions tirées pour une semaine donnée
    public static function getIntentionsTirees(?string $numeroSemaine = null): \Illuminate\Database\Eloquent\Collection
    {
        $numeroSemaine = $numeroSemaine ?? self::getNumeroSemaine();
        return self::where('statut', 'tiree')
            ->where('numero_semaine', $numeroSemaine)
            ->orderBy('jour_messe', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    // Tirer les intentions pour une semaine (utiliser les jours détaillés si spécifiés)
    public static function tirerIntentions(?string $numeroSemaine = null): array
    {
        $numeroSemaine = $numeroSemaine ?? self::getNumeroSemaine();
        $intentions = self::getIntentionsEnAttente($numeroSemaine);
        $tirees = [];

        if ($intentions->isEmpty()) {
            return $tirees;
        }

        // Répartir en utilisant les jours détaillés spécifiés ou répartition automatique
        foreach ($intentions as $intention) {
            $jourDetaille = $intention->jour_messe_detaille;

            // Si un jour détaillé est spécifié, l'utiliser
            if ($jourDetaille) {
                $jourMesse = str_starts_with($jourDetaille, 'dimanche') ? 'dimanche' : $jourDetaille;
            } else {
                // Répartition automatique entre samedi et dimanche
                $countSamedi = self::where('statut', 'tiree')
                    ->where('numero_semaine', $numeroSemaine)
                    ->where('jour_messe', 'samedi')
                    ->count();
                $countDimanche = self::where('statut', 'tiree')
                    ->where('numero_semaine', $numeroSemaine)
                    ->where('jour_messe', 'dimanche')
                    ->count();

                $jourMesse = $countSamedi <= $countDimanche ? 'samedi' : 'dimanche';
                $jourDetaille = $jourMesse === 'samedi' ? 'samedi' : 'dimanche_9h';
            }

            $intention->update([
                'statut' => 'tiree',
                'date_tirage' => now(),
                'jour_messe' => $jourMesse,
                'jour_messe_detaille' => $jourDetaille,
                'numero_semaine' => $numeroSemaine,
            ]);
            $tirees[] = $intention;
        }

        return $tirees;
    }

    // Marquer une intention comme célébrée
    public function marquerCelebree(): void
    {
        $this->update(['statut' => 'celebree']);
    }

    // Obtenir le type d'intention formaté
    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES[$this->type] ?? 'Autre';
    }

    // Obtenir le jour de messe formaté
    public function getJourMesseLibelleAttribute(): string
    {
        return self::JOURS_MESSE[$this->jour_messe] ?? '-';
    }

    // Obtenir le jour de messe détaillé formaté
    public function getJourMesseDetailleLibelleAttribute(): string
    {
        return self::JOURS_MESSE_DETAILLES[$this->jour_messe_detaille] ?? '-';
    }

    // Obtenir le statut formaté
    public function getStatutLibelleAttribute(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    // Obtenir l'origine formatée
    public function getOrigineLibelleAttribute(): string
    {
        return self::ORIGINES[$this->origine] ?? $this->origine;
    }

    // Obtenir le statut de paiement formaté
    public function getPaiementStatutLibelleAttribute(): string
    {
        return self::PAIEMENT_STATUTS[$this->paiement_statut] ?? $this->paiement_statut;
    }

    // Vérifier si l'intention est payée en ligne
    public function isPayeeEnLigne(): bool
    {
        return $this->origine === 'en_ligne' && $this->paiement_statut === 'paye';
    }

    // Obtenir l'heure de messe formatée
    public function getHeureMesseLibelleAttribute(): string
    {
        return $this->heure_messe ?? (self::HEURES_MESSE[$this->heure_messe] ?? '-');
    }

    // Filtrer les intentions par date, jour, heure, type, statut, etc.
    public function scopeFiltrerMesse($query, array $filtres = [])
    {
        // 1. Filtre par date exacte
        if (!empty($filtres['date'])) {
            $query->whereDate('date_messe', $filtres['date']);
        }

        // 2. Filtre par jour (dimanche, samedi, etc.)
        if (!empty($filtres['jour']) && $filtres['jour'] !== 'tous') {
            $jour = strtolower(trim($filtres['jour']));
            $query->where(function ($q) use ($jour) {
                $q->where('jour_messe', $jour)
                  ->orWhere('jour_messe_detaille', 'like', $jour . '%');
            });
        }

        // 3. Filtre par heure (06h30, 07h00, 09h00, 11h00, 18h30, 19h00)
        if (!empty($filtres['heure']) && $filtres['heure'] !== 'tous') {
            $heure = trim($filtres['heure']);
            $cleaned = str_replace([':', 'H'], ['h', 'h'], $heure);
            $short = preg_replace('/^0?(\d+)h00?$/', '$1h', $cleaned);
            $query->where(function ($q) use ($heure, $cleaned, $short) {
                $q->where('heure_messe', $heure)
                  ->orWhere('heure_messe', $cleaned)
                  ->orWhere('jour_messe_detaille', 'like', '%' . $heure . '%')
                  ->orWhere('jour_messe_detaille', 'like', '%' . $short . '%');
            });
        }

        // 4. Filtre par type (action_grace, repos_eternel, autre)
        if (!empty($filtres['type']) && $filtres['type'] !== 'tous') {
            $query->where('type', $filtres['type']);
        }

        // 5. Filtre par statut
        if (!empty($filtres['statut']) && $filtres['statut'] !== 'tous') {
            $query->where('statut', $filtres['statut']);
        }

        // 6. Filtre par origine
        if (!empty($filtres['origine']) && $filtres['origine'] !== 'tous') {
            if ($filtres['origine'] === 'en_ligne_paye') {
                $query->where('origine', 'en_ligne')->where('paiement_statut', 'paye');
            } else {
                $query->where('origine', $filtres['origine']);
            }
        }

        return $query;
    }
}
