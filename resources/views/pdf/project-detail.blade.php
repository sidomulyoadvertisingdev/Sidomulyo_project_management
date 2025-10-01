<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Project</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Detail Project</h2>
    <p><strong>Nama:</strong> {{ $project->name }}</p>
    <p><strong>Client:</strong> {{ $project->client->name ?? '-' }}</p>
    <p><strong>Deskripsi:</strong> {{ $project->description }}</p>
    <p><strong>Total Offer:</strong> Rp {{ number_format($project->offer, 0, ',', '.') }}</p>
    <p><strong>Status:</strong> {{ ucfirst($project->status) }}</p>
    <p><strong>Periode:</strong> {{ $project->start_date }} - {{ $project->end_date }}</p>
</body>
</html>
