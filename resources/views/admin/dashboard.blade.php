<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Dashboard Admin</h1>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger">Logout</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h3 class="mb-3">Daftar Tamu</h3>
    <div class="row">
        <div class="col-12">
            @foreach($guests as $guest)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <h5>{{ $guest->name }} <small class="text-muted">({{ $guest->email ?? '-' }})</small></h5>
                            <p>{{ $guest->message }}</p>
                            <small class="text-muted">{{ $guest->created_at->format('d M Y H:i') }}</small>
                        </div>
                        <form action="{{ route('admin.guestbook.destroy', $guest->id) }}" method="POST" class="mt-2 mt-sm-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
