<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesan Kontak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Daftar Pesan Kontak</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $index => $c)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $c->nama }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->telepon }}</td>
                <td>{{ $c->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    <a href="{{ route('contact.show', $c->id) }}" class="btn btn-info btn-sm">Detail</a>

                    <form action="{{ route('contact.delete', $c->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus pesan ini?')" 
                                class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
