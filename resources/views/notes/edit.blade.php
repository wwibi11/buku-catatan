<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Catatan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1 class="mb-4">Edit Catatan</h1>

    <form action="/notes/{{ $note->id }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Judul</label>

            <input
                type="text"
                name="title"
                value="{{ $note->title }}"
                class="form-control">

        </div>

        <div class="mb-3">

            <label>Isi Catatan</label>

            <textarea
                name="content"
                class="form-control"
                rows="5">{{ $note->content }}</textarea>

        </div>

        <button type="submit" class="btn btn-warning">
            Update
        </button>

        <a href="/notes" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>