@extends('layouts.app')

@section('title', 'Nécrologie - MUDEA')

@push('styles')
    @include('pages.necrologie._styles')
@endpush

@section('content')
    <section class="necro-hero">
        <div class="necro-eyebrow"><i class="fas fa-dove"></i> In memoriam</div>
        <h1>Nécrologie</h1>
        <p>La MUDEA s'associe à la douleur des familles d'Andé et rend hommage aux fils et filles du village qui nous ont quittés.</p>
    </section>

    <div class="necro-wrap">
        @if ($avis->isEmpty())
            <div class="necro-empty-public">
                <i class="fas fa-dove" style="font-size:2.4rem; display:block; margin-bottom:12px;"></i>
                Aucun avis de décès publié pour le moment.
            </div>
        @else
            <div class="necro-grid-public">
                @foreach ($avis as $a)
                    <a href="{{ route('necrologie.detail', $a->slug) }}" class="necro-tile">
                        <div class="necro-tile-photo">
                            @if ($a->photo)
                                <img src="{{ asset($a->photo) }}" alt="{{ $a->nom_complet }}" loading="lazy">
                            @else
                                <i class="fas fa-user"></i>
                            @endif
                        </div>
                        <div class="necro-tile-body">
                            <h2>{{ $a->nom_complet }}</h2>
                            <div class="necro-dates">
                                @if ($a->date_naissance)
                                    {{ $a->date_naissance->format('Y') }} – {{ $a->date_deces->format('Y') }}
                                @else
                                    Décédé(e) le {{ $a->date_deces->locale('fr')->translatedFormat('d F Y') }}
                                @endif
                            </div>
                            <span class="necro-more">Lire l'avis &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($avis->hasPages())
                <div style="margin-top:32px;">{{ $avis->links() }}</div>
            @endif
        @endif
    </div>
@endsection
