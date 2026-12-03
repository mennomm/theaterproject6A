<x-layout title="genre detail">
    <h1>{{ $genre->genre }}</h1>
    <p>{{ $genre->beschrijving }}</p>

    <h2>voorstellingen in deze genre</h2>

@if($genre->voorstellingen->isEmpty())
    <p>Er zijn nog geen voorstellingen in deze genre.</p>
@else
    <ul>
        @foreach($genre->voorstellingen as $voorstelling)
            <li>
                <a href="/voorstellingen/{{ $voorstelling->id }}">{{ $voorstelling->titel }}</a>
            </li>
        @endforeach
    </ul>
@endif

    <a href="/genres">Terug naar alle genres</a>
</x-layout>