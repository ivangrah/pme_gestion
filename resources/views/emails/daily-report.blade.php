<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Journalier d'Activité</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: none;
            -ms-text-size-adjust: none;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e5e7eb;
        }
        .header {
            background-color: #059669; /* Emerald 600 */
            background-image: linear-gradient(135deg, #059669 0%, #0d9488 100%);
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            font-size: 22px;
            margin: 0;
            font-weight: 800;
            letter-spacing: 0.05em;
        }
        .header p {
            color: #d1fae5;
            font-size: 13px;
            margin: 5px 0 0 0;
            font-weight: 600;
        }
        .content {
            padding: 25px 20px;
        }
        .section-title {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #4b5563;
            border-bottom: 2px solid #f3f4f6;
            padding-pb: 6px;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .grid-row {
            display: table-row;
        }
        .grid-col {
            display: table-cell;
            width: 50%;
            padding: 10px;
            vertical-align: top;
        }
        .card {
            background-color: #f9fafb;
            border: 1px solid #f3f4f6;
            border-radius: 12px;
            padding: 15px;
        }
        .card h3 {
            font-size: 13px;
            color: #6b7280;
            margin: 0 0 8px 0;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .card .value {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }
        .card .subtext {
            font-size: 11px;
            color: #9ca3af;
            margin: 4px 0 0 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }
        .table th {
            background-color: #f9fafb;
            color: #4b5563;
            text-align: left;
            padding: 8px 12px;
            font-weight: 700;
            border-bottom: 1px solid #e5e7eb;
        }
        .table td {
            padding: 10px 12px;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            font-size: 11px;
            color: #9ca3af;
        }
        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>RAPPORT JOURNALIER</h1>
            <p>DLS Corporation — Activité du {{ date('d/m/Y') }}</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Ventes -->
            <div class="section-title">📈 Ventes et Caisse</div>
            <div class="grid">
                <div class="grid-row">
                    <div class="grid-col">
                        <div class="card">
                            <h3>Chiffre d'Affaires</h3>
                            <p class="value">{{ number_format($data['ventes_total_net'], 0, ',', ' ') }} FCFA</p>
                            <p class="subtext">{{ $data['ventes_count'] }} transactions effectuées</p>
                        </div>
                    </div>
                    <div class="grid-col">
                        <div class="card">
                            <h3>Ventes à Crédit</h3>
                            <p class="value" style="color: #b91c1c;">{{ number_format($data['ventes_credit'], 0, ',', ' ') }} FCFA</p>
                            <p class="subtext">Montants dus par les clients</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mode de règlement card -->
            <div class="card" style="margin-bottom: 25px;">
                <h3>Répartition des encaissements</h3>
                <table style="width: 100%; font-size: 12px; margin-top: 5px;">
                    <tr>
                        <td style="padding: 4px 0; border: none; color: #4b5563;">💵 Espèces</td>
                        <td style="padding: 4px 0; border: none; text-align: right; font-weight: 700;">{{ number_format($data['ventes_especes'], 0, ',', ' ') }} FCFA</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; border: none; color: #4b5563;">📱 Mobile Money</td>
                        <td style="padding: 4px 0; border: none; text-align: right; font-weight: 700;">{{ number_format($data['ventes_momo'], 0, ',', ' ') }} FCFA</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; border: none; color: #4b5563;">💳 Carte Bancaire</td>
                        <td style="padding: 4px 0; border: none; text-align: right; font-weight: 700;">{{ number_format($data['ventes_carte'], 0, ',', ' ') }} FCFA</td>
                    </tr>
                </table>
            </div>

            <!-- Approvisionnements -->
            <div class="section-title">🛒 Achats & Dépenses</div>
            <div class="grid">
                <div class="grid-row">
                    <div class="grid-col">
                        <div class="card">
                            <h3>Dépenses d'Achats</h3>
                            <p class="value">{{ number_format($data['achats_total'], 0, ',', ' ') }} FCFA</p>
                            <p class="subtext">{{ $data['achats_count'] }} bons d'achat enregistrés</p>
                        </div>
                    </div>
                    <div class="grid-col">
                        <div class="card">
                            <h3>Sessions de Caisse</h3>
                            <p class="value">{{ $data['sessions_ouvertes'] }} / {{ $data['sessions_fermees'] }}</p>
                            <p class="subtext">Sessions ouvertes / fermées aujourd'hui</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stocks -->
            <div class="section-title">📦 Inventaire & Alertes</div>
            @if(count($data['low_stock_details']) > 0)
                <p style="font-size: 12px; color: #b91c1c; margin: 0 0 10px 0; font-weight: 600;">
                    ⚠️ Attention : {{ count($data['low_stock_details']) }} produit(s) sont sous le seuil d'alerte de stock :
                </p>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Désignation</th>
                            <th>Stock Actuel</th>
                            <th>Seuil Alerte</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['low_stock_details'] as $item)
                            <tr>
                                <td><code>{{ $item['code_article'] }}</code></td>
                                <td>{{ $item['designation'] }}</td>
                                <td><span class="badge badge-danger">{{ number_format($item['stock_actuel'], 2) }}</span></td>
                                <td>{{ number_format($item['seuil_alerte'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="badge badge-success" style="padding: 10px 15px; display: block; text-align: center; font-size: 12px;">
                    ✅ Aucun produit sous le seuil d'alerte de stock. L'inventaire est sain !
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Ce rapport a été généré automatiquement par votre application PME Gestion.</p>
            <p>&copy; {{ date('Y') }} DLS Corporation. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
