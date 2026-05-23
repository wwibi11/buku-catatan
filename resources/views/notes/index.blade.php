<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buku Catatan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1 class="mb-4">Daftar Catatan</h1>

    <a href="/notes/create" class="btn btn-primary mb-4">
        Tambah Catatan
    </a>

    @foreach($notes as $note)

        <div class="card mb-3">

            <div class="card-body">

                <h3>{{ $note->title }}</h3>

                <p>{{ $note->content }}</p>

                <a
                    href="/notes/{{ $note->id }}/edit"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form
                    action="/notes/{{ $note->id }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </div>

        </div>

    @endforeach

</div>

</body>
</html>