<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Export PDF</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            padding: 40px;
            background: #fff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #00a859;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #00a859;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        .date {
            font-size: 12px;
            color: #999;
            margin-top: 10px;
        }
        
        .stats-summary {
            display: flex;
            justify-content: space-around;
            margin-bottom: 40px;
            gap: 20px;
        }
        
        .stat-card {
            flex: 1;
            background: linear-gradient(135deg, rgba(0, 168, 89, 0.1), rgba(0, 133, 66, 0.05));
            border-left: 4px solid #00a859;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-card h3 {
            color: #00a859;
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #666;
            font-size: 12px;
        }
        
        .section {
            margin-bottom: 40px;
            page-break-inside: avoid;
        }
        
        .section h2 {
            color: #00a859;
            font-size: 20px;
            margin-bottom: 15px;
            border-bottom: 2px solid #00a859;
            padding-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        table thead {
            background: #f5f5f5;
        }
        
        table th {
            background: #00a859;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #ddd;
        }
        
        table td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
        }
        
        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        table tbody tr:hover {
            background: #f0f0f0;
        }
        
        .empty-message {
            padding: 20px;
            text-align: center;
            color: #999;
            font-style: italic;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête -->
        <div class="header">
            <h1>📊 Statistiques de la Plateforme</h1>
            <p>Rapport complet des publications et professeurs</p>
            <div class="date">Généré le {{ now()->format('d/m/Y à H:i') }}</div>
        </div>
        
        <!-- Résumé des statistiques -->
        <div class="stats-summary">
            <div class="stat-card">
                <h3>{{ $stats['totalPublications'] }}</h3>
                <p>Publications</p>
            </div>
            <div class="stat-card">
                <h3>{{ $stats['totalProfesseurs'] }}</h3>
                <p>Professeurs</p>
            </div>
            <div class="stat-card">
                <h3>{{ $stats['totalEquipes'] }}</h3>
                <p>Équipes</p>
            </div>
        </div>
        
        <!-- Section Publications par Type -->
        <div class="section">
            <h2>📄 Publications par Type</h2>
            @if($stats['publicationsByType']->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Type de Publication</th>
                            <th style="text-align: right; width: 100px;">Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['publicationsByType'] as $item)
                            <tr>
                                <td>{{ $item->type }}</td>
                                <td style="text-align: right; font-weight: 600;">{{ $item->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-message">Aucune donnée disponible</div>
            @endif
        </div>
        
        <!-- Section Professeurs par Grade -->
        <div class="section">
            <h2>👨‍🎓 Professeurs par Grade</h2>
            @if($stats['professeursByGrade']->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Grade Académique</th>
                            <th style="text-align: right; width: 100px;">Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['professeursByGrade'] as $item)
                            <tr>
                                <td>{{ $item->grade }}</td>
                                <td style="text-align: right; font-weight: 600;">{{ $item->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-message">Aucune donnée disponible</div>
            @endif
        </div>
        
        <!-- Pied de page -->
        <div class="footer">
            <p>Plateforme de Gestion des Publications Scientifiques | © {{ now()->year }}</p>
        </div>
    </div>
</body>
</html>
