<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesan Kontak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Detail Pesan Kontak</h3>

    <div class="card mt-3">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $contact->nama }}</p>
            <p><strong>Email:</strong> {{ $contact->email }}</p>
            <p><strong>Telepon:</strong> {{ $contact->telepon }}</p>
            <p><strong>Pesan:</strong> {{ $contact->pesan }}</p>
            <p><strong>Tanggal:</strong> {{ $contact->created_at->format('d-m-Y H:i') }}</p>

            <a href="{{ route('contact.list') }}" class="btn btn-secondary mt-2">Kembali</a>
        </div>
    </div>
</div>

</body>
</html>
