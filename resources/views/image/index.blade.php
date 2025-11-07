<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Upload Image</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Upload Image</h1>
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('images.upload') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="image" class="form-label">Default file input example</label>
                <input class="form-control" type="file" id="image" name="image" accept="image/jpeg, image/png" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
        <h2>Gambar Terupload</h2>
        <div class="row">
            @foreach ($images as $i)
                <div class="col-md-3">
                    <img src="{{ asset('storage/' . $i->path) }}" alt="Gambar" class="img-fluid mb-3">
                </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
