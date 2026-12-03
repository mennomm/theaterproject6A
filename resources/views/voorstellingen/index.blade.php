<x-layout title="voorstellingen overzicht">

    <h1>Voorstellingen overzicht</h1>

  <form method="GET" action="{{ route('voorstellingen.index') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text"
               name="zoek"
               class="form-control"
               placeholder="Zoek op naam..."
               value="{{ request('zoek') }}">
    </div>
    <div class="col-md-4">
        <select name="voorstellingen" class="form-select">
            <option value="">-- Alle voorstellingen --</option>
            @foreach($voorstellingen as $voorstelling)
                <option value="{{ $voorstelling->id }}"
                        {{ request('voorstellingen') == $voorstelling->id ? 'selected' : '' }}>
                    {{ $voorstelling->titel }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">Zoeken</button>
    </div>
</form>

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