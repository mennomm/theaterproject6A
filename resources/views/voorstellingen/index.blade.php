<x-layout title="voorstellingen overzicht">
    <h1>Voorstellingen overzicht</h1>

    @if($voorstellingen->isEmpty())
        <p>Geen Voorstellingen gevonden.</p>
    @else
        @foreach($voorstellingen as $voorstelling)
            <div>
                <h2>
                    {{ $voorstelling->titel }}
                </h2>
                <p>
                    grenre: <a href="/voorstellingen/{{ $voorstelling->id }}">{{ $voorstelling->genre->genre }}</a>
                </p>
                <p>prijs: €{{ $voorstelling->ticketprijs }}</p>
            </div>
        @endforeach
    @endif
</x-layout>