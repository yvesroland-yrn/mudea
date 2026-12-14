@extends('admin.layouts.app')
@php $edition = $avis->exists; @endphp
@section('title', $edition ? 'Modifier un avis de décès' : 'Nouvel avis de décès')
@section('page-title', 'Nécrologie')
@section('page-subtitle', $edition ? 'Modifier un avis de décès' : 'Publier un nouvel avis de décès')

@push('styles')
    @include('admin.necrologie._styles')
@endpush

@section('content')
    <div class="necro-toolbar">
        <h1>{{ $edition ? 'Modifier : ' . $avis->nom_complet : 'Nouvel avis de décès' }}</h1>
        <a href="{{ route('admin.necrologie.index') }}" class="necro-btn necro-btn--ghost"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>

    @if ($errors->any())
        <div class="necro-flash necro-flash--ko">
            <i class="fas fa-exclamation-circle"></i> Merci de corriger les champs signalés ci-dessous.
        </div>
    @endif

    @unless (Auth::user()->canPublish())
        <div class="necro-flash necro-flash--info">
            <i class="fas fa-circle-info"></i>
            L'avis sera publié sur le site après validation par le Responsable éditorial.
            @if ($edition && $avis->statut === 'publie')
                Toute modification d'un avis déjà publié le repasse en attente de validation.
            @endif
        </div>
    @endunless

    <form method="POST" enctype="multipart/form-data" class="necro-form"
        action="{{ $edition ? route('admin.necrologie.update', $avis->id) : route('admin.necrologie.store') }}">
        @csrf
        @if ($edition)
            @method('PUT')
        @endif

        <div class="necro-grid">
            <div class="necro-field necro-field--full">
                <label for="nom_complet">Nom et prénoms du (de la) défunt(e) *</label>
                <input type="text" id="nom_complet" name="nom_complet" required maxlength="150"
                    value="{{ old('nom_complet', $avis->nom_complet) }}">
                @error('nom_complet') <span class="necro-error">{{ $message }}</span> @enderror
            </div>

            <div class="necro-field">
                <label for="date_naissance">Date de naissance</label>
                <input type="date" id="date_naissance" name="date_naissance"
                    value="{{ old('date_naissance', $avis->date_naissance?->format('Y-m-d')) }}">
                @error('date_naissance') <span class="necro-error">{{ $message }}</span> @enderror
            </div>

            <div class="necro-field">
                <label for="date_deces">Date du décès *</label>
                <input type="date" id="date_deces" name="date_deces" required
                    value="{{ old('date_deces', $avis->date_deces?->format('Y-m-d')) }}">
                @error('date_deces') <span class="necro-error">{{ $message }}</span> @enderror
            </div>

            <div class="necro-field">
                <label for="lieu_deces">Lieu du décès</label>
                <input type="text" id="lieu_deces" name="lieu_deces" maxlength="150"
                    value="{{ old('lieu_deces', $avis->lieu_deces) }}" placeholder="Ex : Abidjan">
            </div>

            <div class="necro-field">
                <label for="famille">Famille / quartier</label>
                <input type="text" id="famille" name="famille" maxlength="200"
                    value="{{ old('famille', $avis->famille) }}" placeholder="Ex : Famille X, quartier Y d'Andé">
            </div>

            <div class="necro-field necro-field--full">
                <label for="annonce">Texte de l'avis (faire-part) *</label>
                <textarea id="annonce" name="annonce" required>{{ old('annonce', $avis->annonce) }}</textarea>
                @error('annonce') <span class="necro-error">{{ $message }}</span> @enderror
            </div>

            <div class="necro-field necro-field--full">
                <label for="programme">Programme des obsèques</label>
                <textarea id="programme" name="programme" placeholder="Ex : Veillée le vendredi, levée de corps le samedi à 8h, inhumation à Andé...">{{ old('programme', $avis->programme) }}</textarea>
            </div>

            <div class="necro-field">
                <label for="date_obseques">Date des obsèques</label>
                <input type="date" id="date_obseques" name="date_obseques"
                    value="{{ old('date_obseques', $avis->date_obseques?->format('Y-m-d')) }}">
                @error('date_obseques') <span class="necro-error">{{ $message }}</span> @enderror
            </div>

            <div class="necro-field">
                <label for="lieu_obseques">Lieu des obsèques</label>
                <input type="text" id="lieu_obseques" name="lieu_obseques" maxlength="150"
                    value="{{ old('lieu_obseques', $avis->lieu_obseques) }}" placeholder="Ex : Andé">
            </div>

            <div class="necro-field">
                <label for="contact">Contact de la famille</label>
                <input type="text" id="contact" name="contact" maxlength="150"
                    value="{{ old('contact', $avis->contact) }}" placeholder="Téléphone ou nom d'un proche">
            </div>

            <div class="necro-field">
                <label for="photo">Photo du (de la) défunt(e)</label>
                @if ($avis->photo)
                    <img src="{{ asset($avis->photo) }}" alt="" style="width:80px; height:80px; object-fit:cover; border-radius:10px;">
                @endif
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                <small>JPG, PNG ou WEBP, 2 Mo maximum.{{ $avis->photo ? ' Laissez vide pour garder la photo actuelle.' : '' }}</small>
                @error('photo') <span class="necro-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="necro-footer">
            <button type="submit" name="statut" value="brouillon" class="necro-btn necro-btn--ghost">
                <i class="fas fa-save"></i> Enregistrer en brouillon
            </button>
            @if (Auth::user()->canPublish())
                <button type="submit" name="statut" value="publie" class="necro-btn necro-btn--primary">
                    <i class="fas fa-paper-plane"></i> Publier sur le site
                </button>
            @else
                <button type="submit" name="statut" value="en_attente" class="necro-btn necro-btn--primary">
                    <i class="fas fa-paper-plane"></i> Soumettre pour validation
                </button>
            @endif
        </div>
    </form>
@endsection
