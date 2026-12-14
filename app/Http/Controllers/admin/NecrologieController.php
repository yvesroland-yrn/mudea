<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Necrologie;
use App\Support\Editorial;
use App\Support\PublicUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NecrologieController extends Controller
{
    public function index(Request $request)
    {
        $query = Necrologie::query()->latest('date_deces')->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('search')) {
            $query->where('nom_complet', 'like', '%' . $request->search . '%');
        }

        return view('admin.necrologie.index', [
            'avis' => $query->paginate(15)->withQueryString(),
            'enAttente' => Necrologie::enAttente()->count(),
        ]);
    }

    public function create()
    {
        return view('admin.necrologie.form', ['avis' => new Necrologie()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['slug'] = $this->slug($data['nom_complet']);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('photo')) {
            $data['photo'] = PublicUpload::store($request->file('photo'), 'necrologie');
        }

        $data = array_merge($data, Editorial::statutPayload($data['statut']));
        $avis = Necrologie::create($data);

        return redirect()->route('admin.necrologie.index')->with('success', $this->message($avis->statut, 'enregistré'));
    }

    public function edit(int $id)
    {
        return view('admin.necrologie.form', ['avis' => Necrologie::findOrFail($id)]);
    }

    public function update(Request $request, int $id)
    {
        $avis = Necrologie::findOrFail($id);
        $data = $this->validated($request, false);

        if ($request->hasFile('photo')) {
            PublicUpload::delete($avis->photo);
            $data['photo'] = PublicUpload::store($request->file('photo'), 'necrologie');
        }

        if ($data['nom_complet'] !== $avis->nom_complet) {
            $data['slug'] = $this->slug($data['nom_complet'], $avis->id);
        }

        $data = array_merge($data, Editorial::statutPayload($data['statut']));
        $avis->update($data);

        return redirect()->route('admin.necrologie.index')->with('success', $this->message($avis->statut, 'mis à jour'));
    }

    public function destroy(int $id)
    {
        $avis = Necrologie::findOrFail($id);
        PublicUpload::delete($avis->photo);
        $avis->delete();

        return redirect()->route('admin.necrologie.index')->with('success', "L'avis de décès a été supprimé.");
    }

    /** Responsable éditorial uniquement (middleware « editorial »). */
    public function valider(int $id)
    {
        $avis = Necrologie::findOrFail($id);
        $avis->update(Editorial::statutPayload(Editorial::PUBLIE));

        return back()->with('success', "L'avis de décès a été validé et publié sur le site.");
    }

    /** Responsable éditorial uniquement (middleware « editorial »). */
    public function rejeter(int $id)
    {
        $avis = Necrologie::findOrFail($id);
        $avis->update(Editorial::statutPayload('brouillon'));

        return back()->with('success', "L'avis de décès a été renvoyé en brouillon pour correction.");
    }

    private function validated(Request $request, bool $creating): array
    {
        return $request->validate([
            'nom_complet' => 'required|string|max:150',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'date_naissance' => 'nullable|date|before_or_equal:date_deces',
            'date_deces' => 'required|date|before_or_equal:today',
            'lieu_deces' => 'nullable|string|max:150',
            'famille' => 'nullable|string|max:200',
            'annonce' => 'required|string',
            'programme' => 'nullable|string',
            'date_obseques' => 'nullable|date|after_or_equal:date_deces',
            'lieu_obseques' => 'nullable|string|max:150',
            'contact' => 'nullable|string|max:150',
            'statut' => 'required|in:brouillon,en_attente,publie,archive',
        ], [
            'nom_complet.required' => 'Le nom du défunt est obligatoire.',
            'date_deces.required' => 'La date du décès est obligatoire.',
            'date_deces.before_or_equal' => 'La date du décès ne peut pas être dans le futur.',
            'date_naissance.before_or_equal' => 'La date de naissance doit précéder la date du décès.',
            'annonce.required' => "Le texte de l'avis (faire-part) est obligatoire.",
            'date_obseques.after_or_equal' => 'La date des obsèques doit être postérieure à la date du décès.',
            'photo.image' => 'La photo doit être une image.',
            'photo.max' => 'La photo ne peut pas dépasser 2 Mo.',
        ]);
    }

    private function slug(string $nom, ?int $ignoreId = null): string
    {
        $base = Str::slug($nom) ?: 'avis';
        $slug = $base;
        $i = 1;

        while (Necrologie::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function message(string $statut, string $action): string
    {
        return $statut === Editorial::EN_ATTENTE
            ? "L'avis de décès a été {$action} et transmis au Responsable éditorial pour validation."
            : "L'avis de décès a été {$action}.";
    }
}
