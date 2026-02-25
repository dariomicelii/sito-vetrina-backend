@extends("layouts.projects")

@section("title", "Tutti i progetti")

@section("content")
    <table class="container">
        <thead>
            <tr>
                <th>Titolo</th>
                <th>Categoria</th>
                <th>Contenuto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
                <tr>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->category->name }}</td>
                    <td>
                        <a href="{{ route("projects.show", $project) }}">Visualizza</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="container mt-3">
        <a href="{{ route("projects.create") }}" class="btn btn-primary">Aggiungi Progetto</a>
    </div>
@endsection