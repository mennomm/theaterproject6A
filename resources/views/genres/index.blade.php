<x-layout title="genres overzicht">
    <h1>genres overzicht</h1>

    @if($genres->isEmpty())
        <p>Geen genres gevonden.</p>
    @else
        @foreach($genres as $genre)
            <div>
                <h2>
                   <a href="/genres/{{ $genre->id }}">{{ $genre->genre }}</a>
                </h2>
                <p>
                    grenre: <a href="/genres/{{ $genre->id }}">{{ $genre->genre }}</a>
                </p>
            </div>
        @endforeach
    @endif
</x-layout>