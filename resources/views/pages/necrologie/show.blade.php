@extends('layouts.app')

@section('title', 'Avis de décès : ' . $avis->nom_complet . ' - MUDEA')

@push('styles')
    @include('pages.necrologie._styles')
@endpush

@section('content')
    <section class="hero-split">
        <div class="hero-left">
            <p class="hero-subtitle">Avis de décès</p>
            <h1 class="hero-title">{{ $avis->nom_complet }}</h1>
            <div class="hero-accent-line"></div>
            <p class="hero-desc">@if ($avis->date_naissance)
                {{ $avis->date_naissance->locale('fr')->translatedFormat('d F Y') }} – {{ $avis->date_deces->locale('fr')->translatedFormat('d F Y') }}
                @if ($avis->age !== null) ({{ $avis->age }} ans) @endif
            @else
                Décédé(e) le {{ $avis->date_deces->locale('fr')->translatedFormat('d F Y') }}
            @endif</p>
        </div>
        <div class="hero-right">
            <img src="{{ asset('images/hero-ande.png') }}" alt="Village d'Andé" onerror="this.style.display='none'">
            <div class="hero-right-overlay"></div>
        </div>
    </section>

    <div class="necro-wrap">
        <a href="{{ route('necrologie') }}" class="necro-back"><i class="fas fa-arrow-left"></i> Tous les avis de décès</a>

        <div class="necro-detail">
            <div class="necro-detail-photo">
                @if ($avis->photo)
                    <img src="{{ asset($avis->photo) }}" alt="{{ $avis->nom_complet }}">
                @else
                    <i class="fas fa-user"></i>
                @endif
            </div>

            <div>
                <div class="necro-text">{{ $avis->annonce }}</div>

                <ul class="necro-infos">
                    @if ($avis->lieu_deces)
                        <li><i class="fas fa-location-dot"></i> Décédé(e) à {{ $avis->lieu_deces }}</li>
                    @endif
                    @if ($avis->famille)
                        <li><i class="fas fa-people-roof"></i> {{ $avis->famille }}</li>
                    @endif
                    @if ($avis->contact)
                        <li><i class="fas fa-phone"></i> Contact : {{ $avis->contact }}</li>
                    @endif
                </ul>

                @if ($avis->programme || $avis->date_obseques || $avis->lieu_obseques)
                    <h2>Programme des obsèques</h2>
                    @if ($avis->date_obseques || $avis->lieu_obseques)
                        <ul class="necro-infos" style="margin-bottom:12px;">
                            @if ($avis->date_obseques)
                                <li><i class="fas fa-calendar-day"></i> {{ $avis->date_obseques->locale('fr')->translatedFormat('l d F Y') }}</li>
                            @endif
                            @if ($avis->lieu_obseques)
                                <li><i class="fas fa-church"></i> {{ $avis->lieu_obseques }}</li>
                            @endif
                        </ul>
                    @endif
                    @if ($avis->programme)
                        <div class="necro-text">{{ $avis->programme }}</div>
                    @endif
                @endif
            </div>
        </div>

        @if ($autres->isNotEmpty())
            <h2 class="sec-title" style="margin-top:48px;"><i class="fas fa-dove"></i> Autres avis</h2>
            <div class="necro-grid-public">
                @foreach ($autres as $a)
                    <a href="{{ route('necrologie.detail', $a->slug) }}" class="necro-tile">
                        <div class="necro-tile-body">
                            <h2>{{ $a->nom_complet }}</h2>
                            <div class="necro-dates">Décédé(e) le {{ $a->date_deces->locale('fr')->translatedFormat('d F Y') }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
