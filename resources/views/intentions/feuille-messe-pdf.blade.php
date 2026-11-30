<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Feuille d'Intentions de Messe - Paroisse Saint Vincent de Paul d'Abobo Doumé</title>
    <style>
        @page {
            margin: 15mm 15mm 20mm 15mm;
            @bottom-right {
                content: "Page " counter(page) " / " counter(pages);
                font-size: 9pt;
                color: #666;
            }
        }
        body {
            font-family: 'DejaVu Serif', Georgia, 'Times New Roman', serif;
            color: #1a1a1a;
            background: #ffffff;
            margin: 0;
            padding: 0;
            font-size: 11pt;
            line-height: 1.4;
        }

        /* En-tête officiel diocésain */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #7A1515;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .header-logo {
            width: 75px;
            text-align: left;
            vertical-align: middle;
        }
        .header-logo img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 2px solid #C59B27;
        }
        .header-text {
            text-align: center;
            vertical-align: middle;
        }
        .diocese {
            font-size: 11pt;
            font-weight: bold;
            color: #7A1515;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin: 0;
        }
        .paroisse {
            font-size: 15pt;
            font-weight: bold;
            color: #1a1a1a;
            margin: 3px 0 2px 0;
            letter-spacing: 0.5px;
        }
        .devise {
            font-size: 9pt;
            font-style: italic;
            color: #555555;
            margin: 0;
        }
        .header-meta {
            width: 90px;
            text-align: right;
            vertical-align: middle;
            font-size: 8.5pt;
            color: #666666;
        }

        /* Bannière de célébration */
        .banner {
            background-color: #7A1515;
            color: #ffffff;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            text-align: center;
        }
        .banner-title {
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 0 0 4px 0;
            color: #FFFFFF;
        }
        .banner-subtitle {
            font-size: 12pt;
            font-weight: normal;
            color: #F8E7B2;
            margin: 0;
        }
        .banner-stats {
            margin-top: 6px;
            font-size: 9pt;
            color: #FFFFFF;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            padding-top: 4px;
        }

        /* Sections liturgiques */
        .section-box {
            margin-bottom: 18px;
            page-break-inside: auto;
        }
        .section-header {
            background-color: #F4EEDD;
            border-left: 4px solid #7A1515;
            padding: 6px 10px;
            margin-bottom: 6px;
        }
        .section-title {
            font-size: 12pt;
            font-weight: bold;
            color: #7A1515;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .section-count {
            float: right;
            font-size: 10pt;
            color: #333333;
            font-weight: normal;
        }

        /* Tableaux de lecture au pupitre / ambon */
        .table-intentions {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .table-intentions th {
            background-color: #ECEAE4;
            color: #333333;
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 8px;
            border: 1px solid #D0C9BA;
            text-align: left;
        }
        .table-intentions td {
            padding: 8px 8px;
            border: 1px solid #E5E0D5;
            vertical-align: top;
            font-size: 11pt;
            line-height: 1.35;
        }
        .table-intentions tr:nth-child(even) td {
            background-color: #FAFAF7;
        }
        .col-num {
            width: 30px;
            text-align: center;
            font-weight: bold;
            color: #7A1515;
        }
        .col-demandeur {
            width: 28%;
            font-weight: bold;
            color: #1a1a1a;
        }
        .col-intention {
            width: 58%;
            color: #222222;
        }
        .col-recu {
            width: 14%;
            font-size: 8.5pt;
            color: #666;
            text-align: right;
            font-family: sans-serif;
        }

        .empty-alert {
            font-style: italic;
            color: #777777;
            padding: 8px 12px;
            background: #FDFBF7;
            border: 1px dashed #DDD5C7;
            border-radius: 4px;
            font-size: 10pt;
            margin-bottom: 10px;
        }

        /* Pied de page et signatures */
        .footer-signatures {
            margin-top: 24px;
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        .footer-signatures td {
            width: 50%;
            vertical-align: top;
            padding: 10px;
        }
        .signature-box {
            border: 1px solid #C59B27;
            border-radius: 4px;
            padding: 10px;
            min-height: 65px;
            background-color: #FCFBF8;
        }
        .signature-title {
            font-size: 9.5pt;
            font-weight: bold;
            color: #7A1515;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .signature-sub {
            font-size: 8.5pt;
            color: #666666;
        }

        .liturgical-note {
            font-size: 8.5pt;
            color: #666666;
            text-align: center;
            margin-top: 15px;
            border-top: 1px solid #E5E0D5;
            padding-top: 6px;
            font-style: italic;
        }
    </style>
</head>
<body>

    <!-- En-tête officiel diocésain -->
    <table class="header-table">
        <tr>
            <td class="header-logo">
                @if($logoSrc)
                    <img src="{{ $logoSrc }}" alt="Logo">
                @endif
            </td>
            <td class="header-text">
                <div class="diocese">DIOCÈSE DE YOPOUGON</div>
                <div class="paroisse">PAROISSE SAINT VINCENT DE PAUL D'ABOBO DOUMÉ</div>
                <div class="devise">« Tout ce que vous faites, faites-le avec charité » &bull; Apôtre de la Charité</div>
            </td>
            <td class="header-meta">
                Édité le :<br>
                <strong>{{ now()->locale('fr')->isoFormat('DD/MM/YYYY') }}</strong><br>
                à {{ now()->format('H:i') }}
            </td>
        </tr>
    </table>

    <!-- Bannière de la messe sélectionnée -->
    <div class="banner">
        <div class="banner-title">FEUILLE DES INTENTIONS DE MESSE</div>
        <div class="banner-subtitle">{{ $titreMesse }}</div>
        <div class="banner-stats">
            Nombre total d'intentions : <strong>{{ $intentions->count() }}</strong> &bull;
            Offrandes enregistrées : <strong>{{ number_format($totalOffrandes, 0, ',', ' ') }} FCFA</strong>
        </div>
    </div>

    @if($intentions->isEmpty())
        <div class="empty-alert" style="text-align: center; padding: 25px;">
            Aucune intention de prière trouvée pour les critères de célébration sélectionnés ({{ $titreMesse }}).
        </div>
    @else

        <!-- SECTION 1 : ACTIONS DE GRÂCE -->
        @if($actionsDeGrace->isNotEmpty())
            <div class="section-box">
                <div class="section-header">
                    <span class="section-title">✨ 1. Actions de Grâce & Remerciements au Seigneur</span>
                    <span class="section-count">{{ $actionsDeGrace->count() }} intention(s)</span>
                </div>
                <table class="table-intentions">
                    <thead>
                        <tr>
                            <th class="col-num">N°</th>
                            <th class="col-demandeur">Demandeur</th>
                            <th class="col-intention">Intention de prière</th>
                            <th class="col-recu">Réf. Reçu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($actionsDeGrace as $idx => $item)
                            <tr>
                                <td class="col-num">{{ $loop->iteration }}</td>
                                <td class="col-demandeur">{{ $item->demandeur }}</td>
                                <td class="col-intention">{{ $item->intention }}</td>
                                <td class="col-recu">{{ $item->recu_numero ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- SECTION 2 : REPOS ÉTERNEL (MEMENTO DES DÉFUNTS) -->
        @if($reposEternel->isNotEmpty())
            <div class="section-box">
                <div class="section-header">
                    <span class="section-title">🕊️ 2. Repos Éternel & Pour nos Défunts</span>
                    <span class="section-count">{{ $reposEternel->count() }} intention(s)</span>
                </div>
                <table class="table-intentions">
                    <thead>
                        <tr>
                            <th class="col-num">N°</th>
                            <th class="col-demandeur">Demandeur</th>
                            <th class="col-intention">Pour le repos de l'âme de / Prière</th>
                            <th class="col-recu">Réf. Reçu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reposEternel as $idx => $item)
                            <tr>
                                <td class="col-num">{{ $loop->iteration }}</td>
                                <td class="col-demandeur">{{ $item->demandeur }}</td>
                                <td class="col-intention">{{ $item->intention }}</td>
                                <td class="col-recu">{{ $item->recu_numero ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- SECTION 3 : INTENTIONS PARTICULIÈRES & AUTRES -->
        @if($autres->isNotEmpty())
            <div class="section-box">
                <div class="section-header">
                    <span class="section-title">🙏 3. Intentions Particulières & Demandes de Grâces</span>
                    <span class="section-count">{{ $autres->count() }} intention(s)</span>
                </div>
                <table class="table-intentions">
                    <thead>
                        <tr>
                            <th class="col-num">N°</th>
                            <th class="col-demandeur">Demandeur</th>
                            <th class="col-intention">Objet de la demande / Prière</th>
                            <th class="col-recu">Réf. Reçu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($autres as $idx => $item)
                            <tr>
                                <td class="col-num">{{ $loop->iteration }}</td>
                                <td class="col-demandeur">{{ $item->demandeur }}</td>
                                <td class="col-intention">{{ $item->intention }}</td>
                                <td class="col-recu">{{ $item->recu_numero ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    @endif

    <!-- Visas et signatures pour la célébration liturgique -->
    <table class="footer-signatures">
        <tr>
            <td>
                <div class="signature-box">
                    <div class="signature-title">Le Secrétariat Paroissial</div>
                    <div class="signature-sub">Date & Émargement de conformité :</div>
                </div>
            </td>
            <td>
                <div class="signature-box">
                    <div class="signature-title">Le Prêtre Célébrant</div>
                    <div class="signature-sub">Vu pour la célébration de la Sainte Messe :</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="liturgical-note">
        « La célébration eucharistique est le cœur vivant de la communauté chrétienne » &bull; Paroisse Saint Vincent de Paul d'Abobo Doumé (Diocèse de Yopougon)
    </div>

</body>
</html>
