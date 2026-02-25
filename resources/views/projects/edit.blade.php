@extends("layouts.projects")

@section("title", "Modifica questo progetto")

@section("content")
    <form action="{{ route("projects.update", $project) }}" class="container mt-5" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $project->title }}">
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Immagine</label>
            <input class="form-control" type="file" id="image" name="image" accept="image/*">
                @if ($project->image)
                    <div class="mt-2">
                        <img src="{{ asset("storage/" . $project->image) }}" alt="{{ $project->title }}" style="max-width: 200px;">
                    </div>
                @endif
        </div>
        <select name="category_id" id="category_id" class="form-select mb-3">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $category->id == $project->category_id ? "selected" : "" }}>{{ $category->name }}</option>
            @endforeach
        </select>
        <div class="form-control mb-3 d-flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="{{ $tag->id }}" id="tag-{{ $tag->id }}"  name="tags[]" {{ $project->tags->contains($tag) ? "checked" : "" }}>
                    <label class="form-check-label" for="tag-{{ $tag->id }}">
                        {{ $tag->name }}
                    </label>
                </div>
            @endforeach
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Descrizione</label>
            <textarea class="form-control" id="description" name="description">{{ $project->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Salva</button>
    </form>
@endsection