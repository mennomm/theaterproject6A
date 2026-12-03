<x-layout title="Voorstelling detail">
    <h1>{{ $voorstelling->titel }}</h1>
    <p><strong>Beschrijving:</strong> {{ $voorstelling->beschrijving }}</p>
    <p><strong>Genre:</strong> {{ $voorstelling->genre->genre }}</p>

    <h2>Speeldatums</h2>
    @forelse ($voorstelling->speeldatums as $speeldatum)
        <p>{{ $speeldatum->datum }} om {{ $speeldatum->begintijd }}</p>
    @empty
        <p>Er zijn nog geen speeldatums bekend.</p>
    @endforelse
 @if($speeldatum->uitverkocht == 1)
        <p>uitverkocht</p>
    @else
        <p>beschikbaar</p>
    @endif
    <a href="/voorstellingen">Terug naar alle voorstellingen</a>
</x-layout>