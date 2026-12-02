<x-layout title="voorstellingen overzicht">
    <h1>voorspellingen overzicht</h1>

    @if($voorstellingen->isEmpty())
        <p>Geen voorspellingen gevonden.</p>
    @else
        @foreach($voorstellingen as $voorstelling)
            <div>
                <h2>
                    <a href="/voorstellingen/{{ $voorstelling->id }}">{{ $voorstelling->titel }}</a>
                </h2>
                <p>{{ $voorstelling->beschrijving }}</p>
                <p>prijs: €{{ $voorstelling->ticketprijs }}</p>
            </div>
        @endforeach
    @endif
</x-layout>