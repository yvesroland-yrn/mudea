@extends('admin.layouts.app')
@section('title', 'Nécrologie')
@section('page-title', 'Nécrologie')
@section('page-subtitle', 'Gérer les avis de décès publiés sur le site')

@push('styles')
    @include('admin.necrologie._styles')
@endpush

@section('content')
    @if (session('success'))
        <div class="necro-flash necro-flash--ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="necro-flash necro-flash--ko"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    @if ($enAttente > 0)
        <div class="necro-flash necro-flash--info">
            <i class="fas fa-hourglass-half"></i>
            {{ $enAttente }} avis {{ $enAttente > 1 ? 'sont' : 'est' }} en attente de validation
            @if (Auth::user()->canPublish())
                : vous pouvez les valider avec le bouton <i class="fas fa-check"></i>.
            @else
                par le Responsable éditorial.
            @endif
        </div>
    @endif

    <div class="necro-toolbar">
        <h1>Avis de décès <span>({{ $avis->total() }})</span></h1>
        <a href="{{ route('admin.necrologie.create') }}" class="necro-btn necro-btn--primary">
            <i class="fas fa-plus"></i> Nouvel avis de décès
        </a>
    </div>

    <form method="GET" class="necro-filters">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un nom...">
        <select name="statut">
            <option value="">Tous statuts</option>
            @foreach (['en_attente', 'publie', 'brouillon', 'archive'] as $s)
                <option value="{{ $s }}" @selected(request('statut') === $s)>{{ \App\Support\Editorial::label($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="necro-btn necro-btn--ghost"><i class="fas fa-filter"></i> Filtrer</button>
        @if (request()->hasAny(['search', 'statut']))
            <a href="{{ route('admin.necrologie.index') }}" class="necro-btn necro-btn--ghost">Réinitialiser</a>
        @endif
    </form>

    <div class="necro-card">
        <table class="necro-table">
            <thead>
                <tr>
                    <th>Défunt(e)</th>
                    <th>Décès</th>
                    <th>Obsèques</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($avis as $a)
                    <tr>
                        <td>
                            <div class="necro-person">
                                @if ($a->photo)
                                    <img src="{{ asset($a->photo) }}" alt="" class="necro-photo">
                                @else
                                    <span class="necro-photo"><i class="fas fa-user"></i></span>
                                @endif
                                <div>
                                    <strong>{{ $a->nom_complet }}</strong>
                                    @if ($a->famille)
                                        <div style="font-size:.75rem; color:var(--text-light);">{{ $a->famille }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $a->date_deces?->format('d/m/Y') }}</td>
                        <td>{{ $a->date_obseques?->format('d/m/Y') ?? '—' }}</td>
                        <td>
                            <span class="necro-status necro-status--{{ $a->statut }}">{{ \App\Support\Editorial::label($a->statut) }}</span>
                            @if ($a->statut === 'publie' && $a->validateur)
                                <div style="font-size:.7rem; color:var(--text-light); margin-top:4px;">
                                    Validé par {{ $a->validateur->nom_complet ?? $a->validateur->email }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="necro-actions">
                                @if ($a->statut === 'publie')
                                    <a href="{{ route('necrologie.detail', $a->slug) }}" target="_blank" class="necro-icon necro-icon--view" title="Voir sur le site"><i class="fas fa-eye"></i></a>
                                @endif
                                <a href="{{ route('admin.necrologie.edit', $a->id) }}" class="necro-icon necro-icon--edit" title="Modifier"><i class="fas fa-pen"></i></a>
                                @if ($a->statut === 'en_attente' && Auth::user()->canPublish())
                                    <form action="{{ route('admin.necrologie.valider', $a->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="necro-icon necro-icon--ok" title="Valider et publier"><i class="fas fa-check"></i></button>
                                    </form>
                                    <form action="{{ route('admin.necrologie.rejeter', $a->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="necro-icon necro-icon--ko" title="Refuser (renvoyer en brouillon)"
                                            onclick="return confirm('Renvoyer cet avis en brouillon ?')"><i class="fas fa-xmark"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.necrologie.destroy', $a->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="necro-icon necro-icon--del" title="Supprimer"
                                        onclick="return confirm('Supprimer cet avis de décès ?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="necro-empty">
                            <i class="fas fa-dove" style="font-size:2rem; display:block; margin-bottom:10px;"></i>
                            Aucun avis de décès pour le moment
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($avis->hasPages())
        <div style="margin-top:16px;">{{ $avis->links() }}</div>
    @endif
@endsection
