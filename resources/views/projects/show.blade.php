@extends("layouts.projects")

@section("title", $project->title)

@section("content")

    <section class="container mt-5">
        @if ($project->image)
            <div class="mt-2">
                <img src="{{ asset("storage/" . $project->image) }}" alt="{{ $project->title }}" style="max-width: 400px;">
            </div>
        @endif

    <section class="container">
        {{ $project->description }}
    </section>
    <section class="container mt-3">
        {{ $project->category->name }}
    </section>
        <section class="container mt-3">
            Tag:
            @forelse ($project->tags as $tag)
                <span class="badge" style="background-color: {{ $tag->color }};">{{ $tag->name }}</span>
            @empty
                Nessun tag associato
            @endforelse
        </section>
    <div class="container my-3">
        <a href="{{ route("projects.edit", $project) }}" class="btn btn-outline-warning">Modifica</a>
        <form action="{{ route("projects.destroy", $project) }}" method="POST" class="d-inline">
            @csrf
            @method("DELETE")
            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Elimina
            </button>
    </div>
    

    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Conferma eliminazione</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Sei sicuro di voler eliminare il progetto "{{ $project->title }}"?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-outline-danger">Elimina definitivamente</button>
      </div>
    </div>
  </div>
</div>

@endsection