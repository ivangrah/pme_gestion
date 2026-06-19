<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport d'Activité Journalier</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            padding: 25px 20px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            font-size: 20px;
            margin: 0;
            font-weight: 800;
        }
        .header p {
            font-size: 12px;
            margin: 5px 0 0 0;
            color: #e0e7ff;
        }
        .content {
            padding: 25px 20px;
            font-size: 13px;
            line-height: 1.6;
        }
        .log-box {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            white-space: pre-wrap;
            font-size: 11px;
            color: #374151;
            margin-top: 15px;
        }
        .footer {
            background-color: #f9fafb;
            padding: 15px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>RAPPORT D'ACTIVITÉ PERSONNEL</h1>
            <p>Collaborateur : {{ $user->name }} (Rôle : {{ ucfirst($user->role) }}) — Date : {{ $dateStr }}</p>
        </div>
        <div class="content">
            <p>Bonjour,</p>
            <p>Veuillez trouver ci-dessous le récapitulatif détaillé de toutes vos actions enregistrées aujourd'hui (ajouts, modifications, suppressions) dans le système de gestion commerciale :</p>
            
            <div class="log-box">{{ $logsText }}</div>
        </div>
        <div class="footer">
            <p>Ce rapport d'activité a été généré manuellement par l'utilisateur depuis son espace PME Gestion.</p>
            <p>&copy; {{ date('Y') }} DLS Corporation. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
