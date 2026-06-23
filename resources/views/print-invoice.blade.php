<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture #{{ $sale->numero_facture }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            color: #1e293b;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: white;
                font-size: 12px;
            }
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen py-10">

    @php
        $settings = \App\Models\Setting::getSettings($sale->entreprise_id);
    @endphp

    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-slate-100 relative">
        
        <!-- Print Header (no-print) -->
        <div class="flex justify-between items-center border-b border-slate-100 pb-6 mb-8 no-print">
            <span class="text-sm font-semibold text-slate-400">Aperçu avant Impression</span>
            <div class="flex space-x-3">
                <button onclick="window.print()" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-6 py-2 rounded-full transition shadow-md">
                    Imprimer la Facture
                </button>
                <button onclick="window.close()" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold px-4 py-2 rounded-full transition">
                    Fermer
                </button>
            </div>
        </div>

        <!-- Invoice Body -->
        <div class="flex justify-between items-start mb-10">
            <div class="flex items-center space-x-4">
                @if($settings->logo)
                    <img src="{{ asset('storage/' . $settings->logo) }}" class="h-16 w-auto object-contain rounded" alt="{{ $settings->nom_entreprise }} Logo">
                @else
                    <img src="{{ asset('images/logo.png') }}" class="h-16 w-auto object-contain rounded" alt="{{ $settings->nom_entreprise }} Logo">
                @endif
                <div>
                    <h1 class="font-extrabold text-2xl tracking-tight text-emerald-600 uppercase">{{ $settings->nom_entreprise }}</h1>
                    @if($settings->adresse)
                        <p class="text-xs text-slate-400 mt-1">{{ $settings->adresse }}</p>
                    @endif
                    @if($settings->telephone)
                        <p class="text-xs text-slate-400">Téléphone : {{ $settings->telephone }}</p>
                    @endif
                </div>
            </div>
            <div class="text-right">
                <h2 class="font-bold text-lg text-slate-700">FACTURE</h2>
                <p class="text-sm font-semibold text-slate-500">N° {{ $sale->numero_facture }}</p>
                <p class="text-xs text-slate-400 mt-1">Date : {{ \Carbon\Carbon::parse($sale->created_at)->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <!-- Client Info -->
        <div class="bg-slate-50 rounded-xl p-4 mb-8 flex justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 block mb-1">FACTURÉ À</span>
                <span class="font-bold text-slate-700 block">{{ $sale->client ? $sale->client->nom : 'Client de passage' }}</span>
                @if($sale->client && $sale->client->telephone)
                    <span class="text-xs text-slate-500 block">{{ $sale->client->telephone }}</span>
                @endif
            </div>
            <div class="text-right">
                <span class="text-xs font-semibold text-slate-400 block mb-1">STATUT DU PAIEMENT</span>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold 
                    {{ $sale->statut_paiement === 'PAYE' ? 'bg-emerald-100 text-emerald-700' : '' }}
                    {{ $sale->statut_paiement === 'CREDIT' ? 'bg-red-100 text-red-700' : '' }}
                    {{ $sale->statut_paiement === 'PARTIEL' ? 'bg-amber-100 text-amber-700' : '' }}
                    {{ $sale->statut_paiement === 'ANNULE' ? 'bg-slate-100 text-slate-600' : '' }}
                ">
                    {{ $sale->statut_paiement === 'PAYE' ? 'RÉGLÉ' : '' }}
                    {{ $sale->statut_paiement === 'CREDIT' ? 'À CRÉDIT' : '' }}
                    {{ $sale->statut_paiement === 'PARTIEL' ? 'PARTIEL' : '' }}
                    {{ $sale->statut_paiement === 'ANNULE' ? 'ANNULÉ' : '' }}
                </span>
            </div>
        </div>

        <!-- Items Table -->
        <table class="w-full mb-8">
            <thead>
                <tr class="border-b border-slate-200 text-left text-xs font-bold text-slate-400 tracking-wider">
                    <th class="pb-3 w-1/2">DESIGNATION</th>
                    <th class="pb-3 text-center">QUANTITÉ</th>
                    <th class="pb-3 text-right">PRIX UNITAIRE</th>
                    <th class="pb-3 text-right">TOTAL</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                @foreach($sale->items as $item)
                    <tr>
                        <td class="py-4">
                            <span class="font-semibold text-slate-700 block">{{ $item->product->designation }}</span>
                            <span class="text-[10px] text-slate-400 block">Code: {{ $item->product->code_article }} - Unité: {{ $item->nom_unite_vendu }}</span>
                        </td>
                        <td class="py-4 text-center">{{ number_format($item->quantite, 0) }}</td>
                        <td class="py-4 text-right">{{ number_format($item->prix_unitaire_facture, 0, ',', ' ') }} F</td>
                        <td class="py-4 text-right font-semibold text-slate-700">{{ number_format($item->quantite * $item->prix_unitaire_facture, 0, ',', ' ') }} F</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Block -->
        <div class="flex justify-end mb-10">
            <div class="w-72 bg-slate-50 rounded-xl p-4 space-y-2 text-sm">
                <div class="flex justify-between text-slate-500">
                    <span>Total Brut :</span>
                    <span>{{ number_format($sale->total_brut, 0, ',', ' ') }} FCFA</span>
                </div>
                @if($sale->remise > 0)
                    <div class="flex justify-between text-red-500">
                        <span>Remise :</span>
                        <span>- {{ number_format($sale->remise, 0, ',', ' ') }} FCFA</span>
                    </div>
                @endif
                <div class="flex justify-between font-bold text-slate-700 border-t border-slate-200 pt-2 text-base">
                    <span>Total Net :</span>
                    <span class="text-emerald-600">{{ number_format($sale->total_net, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between text-xs text-slate-400">
                    <span>Dont TVA (18%) :</span>
                    <span>{{ number_format($sale->total_net * 0.18, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between font-semibold text-slate-600 border-t border-dashed border-slate-200 pt-2">
                    <span>Montant Encaissé :</span>
                    <span>{{ number_format($sale->montant_paye, 0, ',', ' ') }} FCFA</span>
                </div>
                @if($sale->total_net - $sale->montant_paye > 0)
                    <div class="flex justify-between font-bold text-red-500">
                        <span>Reste à Payer :</span>
                        <span>{{ number_format($sale->total_net - $sale->montant_paye, 0, ',', ' ') }} FCFA</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer terms -->
        <div class="text-center border-t border-slate-100 pt-6">
            @if($settings->pied_page_facture)
                <p class="text-xs font-bold text-slate-400">{{ $settings->pied_page_facture }}</p>
            @else
                <p class="text-xs font-bold text-slate-400">Merci de votre fidélité !</p>
            @endif
            <p class="text-[10px] text-slate-400 mt-1">Reçu imprimable numériquement. Édité par {{ $settings->nom_entreprise }} POS V1.</p>
        </div>

    </div>

</body>
</html>
