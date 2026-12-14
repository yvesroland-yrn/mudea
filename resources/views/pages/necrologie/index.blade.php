@extends('layouts.app')

@section('title', 'Nécrologie - MUDEA')

@push('styles')
    @include('pages.necrologie._styles')
@endpush

@section('content')
    <section class="hero-split">
        <div class="hero-left">
            <h1 class="hero-title">Nécrologie</h1>
            <p class="hero-subtitle">In memoriam</p>
            <div class="hero-accent-line"></div>
            <p class="hero-desc">La MUDEA s'associe à la douleur des familles d'Andé et rend hommage aux fils et filles du village qui nous ont quittés.</p>
        </div>
        <div class="hero-right">
            <img src="{{ asset('images/hero-ande.png') }}" alt="Village d'Andé" onerror="this.style.display='none'">
            <div class="hero-right-overlay"></div>
        </div>
    </section>

    <div class="necro-wrap">
        @if ($avis->isEmpty())
            <div class="necro-empty-public">
                <i class="fas fa-dove"></i>
                Aucun avis de décès publié pour le moment.<br>
                <a href="{{ route('contact') }}">Signaler un décès à la MUDEA</a>
            </div>
        @else
            <h2 class="sec-title"><i class="fas fa-dove"></i> Avis de décès</h2>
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
