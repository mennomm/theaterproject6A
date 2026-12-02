<x-layout title="Voorstelling detail">
        <p><strong>Naam:</strong> {{ $voorstelling->titel }}</p>
        <p><strong>Beschrijving:</strong> {{ $voorstelling->beschrijving }}</p>
        <p><strong>genre:</strong> {{ $voorstelling->genre->genre }}</p>
        <p><strong>genre:</strong> {{ $speeldatums->datum }}</p>



    <a href="/voorstellingen">Terug naar alle voorstellingen</a>
</x-layout>