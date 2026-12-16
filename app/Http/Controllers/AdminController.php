<?php

namespace App\Http\Controllers;

use App\Mail\AnswerContactMail;
use App\Models\Actualite;
use App\Models\BureauMember;
use App\Models\Message;
use App\Models\Parametre;
use App\Models\Projet;
use App\Models\User;
use App\Support\PublicUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'actualitesCount' => Actualite::count(),
            'projetsCount' => Projet::count(),
            'usersCount' => User::count(),
            'messagesCount' => Message::count(),
            'recentUsers' => User::latest()->take(5)->get(),
            'recentMessages' => Message::latest()->take(5)->get(),
        ]);
    }

    public function actualites()
    {
        return redirect()->route('admin.actualites.index');
    }

    public function pages()
    {
        return view('admin.pages');
    }

    public function vieCoutumes()
    {
        return view('admin.vie-coutumes');
    }

    public function education()
    {
        return view('admin.education');
    }

    public function communaute()
    {
        return view('admin.communaute');
    }


    public function bureau()
    {
        return view('admin.bureau');
    }

    public function projets()
    {
        return view('admin.projets', [
            'projets' => Projet::latest()->get(),
        ]);
    }

    protected function validateProjet(Request $request): array
    {
        return $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'statut' => 'required|in:en-cours,realise,futur',
            'secteur' => 'nullable|in:education,sante,eau,infrastructure,energie,agriculture',
            'budget' => 'nullable|string|max:100',
            'avancement' => 'nullable|integer|min:0|max:100',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);
    }

    public function storeProjet(Request $request)
    {
        $validated = $this->validateProjet($request);
        $validated['slug'] = Str::slug($validated['titre']);
        $validated['featured'] = false;

        if ($request->hasFile('media')) {
            $validated['media'] = PublicUpload::store($request->file('media'), 'projets');
        }

        Projet::create($validated);

        return redirect()->route('admin.projets')->with('success', 'Projet ajouté avec succès.');
    }

    public function updateProjet(Request $request, Projet $projet)
    {
        $validated = $this->validateProjet($request);
        $validated['slug'] = Str::slug($validated['titre']);

        if ($request->hasFile('media')) {
            PublicUpload::delete($projet->media);
            $validated['media'] = PublicUpload::store($request->file('media'), 'projets');
        }

        $projet->update($validated);

        return redirect()->route('admin.projets')->with('success', 'Projet modifié avec succès.');
    }

    public function destroyProjet(Projet $projet)
    {
        PublicUpload::delete($projet->media);
        $projet->delete();

        return redirect()->route('admin.projets')->with('success', 'Projet supprimé avec succès.');
    }

    public function messages(Request $request)
    {
        $query = Message::latest()->orderByRaw("CASE WHEN statut = 'nouveau' THEN 0 ELSE 1 END");

        // Filtrage par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('objet', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $messages = $query->paginate(8)->appends($request->query());
        $selectedMessage = null;
        $unreadCount = Message::where('statut', 'nouveau')->count();

        // Si un ID est passé en paramètre, charger ce message
        if ($request->filled('id')) {
            $selectedMessage = Message::find($request->id);
            if ($selectedMessage && $selectedMessage->statut === 'nouveau') {
                $selectedMessage->markAsLu();
            }
        }

        return view('admin.messages', [
            'messages' => $messages,
            'selectedMessage' => $selectedMessage,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function showMessage($id)
    {
        $message = Message::findOrFail($id);

        if ($message->statut === 'nouveau') {
            $message->markAsLu();
        }

        return redirect()->route('admin.messages', ['id' => $id]);
    }

    public function updateMessageStatus(Request $request, $id)
    {
        $message = Message::findOrFail($id);

        $action = $request->input('action');

        switch ($action) {
            case 'read':
                $message->markAsLu();
                return redirect()->route('admin.messages', ['id' => $id])->with('success', 'Message marqué comme lu.');
            case 'done':
                $message->markAsTraite();
                return redirect()->route('admin.messages', ['id' => $id])->with('success', 'Message marqué comme traité.');
            case 'archive':
                $message->update(['statut' => 'archive']);
                return redirect()->route('admin.messages', ['id' => $id])->with('success', 'Message archivé.');
            default:
                return redirect()->route('admin.messages')->with('error', 'Action non reconnue.');
        }
    }

    public function replyMessage(Request $request, $id)
    {
        $validated = $request->validate([
            'reply' => 'required|string|min:10',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240',
        ], [
            'reply.required' => 'La réponse est requise.',
            'reply.min' => 'La réponse doit contenir au moins 10 caractères.',
            'attachments.*.file' => 'Le fichier doit être valide.',
            'attachments.*.max' => 'Le fichier ne doit pas dépasser 10 Mo.',
        ]);

        $message = Message::findOrFail($id);

        if (empty($message->email)) {
            return redirect()->route('admin.messages', ['id' => $id])->with('error', 'Aucune adresse email disponible pour ce message.');
        }

        // Pièces jointes : enregistrées dans public/upload/message-replies (comme les autres fichiers du site)
        $attachmentNames = [];
        $attachmentPaths = [];

        foreach ($request->file('attachments', []) as $file) {
            $attachmentNames[] = (string) $file->getClientOriginalName();
            $attachmentPaths[] = public_path(PublicUpload::store($file, 'message-replies'));
        }

        try {
            $nom = trim(($message->prenom ?? '') . ' ' . ($message->nom ?? '')) ?: 'Utilisateur';

            Mail::to($message->email)->send(new AnswerContactMail(
                $nom,
                $validated['reply'],
                'Re: ' . $message->objet,
                $attachmentNames,
                $attachmentPaths
            ));
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('admin.messages', ['id' => $id])->with('error', 'Erreur lors de l\'envoi de l\'email : ' . $e->getMessage());
        }

        $message->markAsTraite();

        return redirect()->route('admin.messages', ['id' => $id])->with('success', 'Réponse envoyée avec succès.');
    }

    public function destroyMessage($id)
    {
        $message = Message::findOrFail($id);

        $message->delete(); // suppression douce (SoftDeletes) : le fichier joint est conservé

        return redirect()->route('admin.messages')->with('success', 'Message supprimé avec succès.');
    }

    public function downloadAttachment($id, $action = 'download')
    {
        $message = Message::findOrFail($id);

        if (empty($message->fichier) || str_contains($message->fichier, '..')) {
            return redirect()->route('admin.messages', ['id' => $id])->with('error', 'Aucun fichier disponible pour ce message.');
        }

        // Nouveaux fichiers : public/upload/... ; anciens fichiers : storage/app/public/...
        $filePath = null;
        foreach ([public_path($message->fichier), storage_path('app/public/' . $message->fichier)] as $candidate) {
            if (is_file($candidate)) {
                $filePath = $candidate;
                break;
            }
        }

        if (!$filePath) {
            return redirect()->route('admin.messages', ['id' => $id])->with('error', 'Le fichier n\'existe pas.');
        }

        $fileName = basename($message->fichier);
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($action === 'view' && in_array($extension, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            return response()->file($filePath);
        }

        return response()->download($filePath, $fileName);
    }

    protected function validateUtilisateur(Request $request, ?User $user = null): array
    {
        $isUpdate = $user !== null;

        return $request->validate([
            'bureau_member_id' => 'required|exists:bureau_members,id',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'telephone' => 'nullable|string|max:25',
            'role' => 'required|in:' . implode(',', array_keys(\App\Models\User::ROLES)),
            'statut' => $isUpdate ? 'required|in:actif,inactif' : 'nullable|in:actif,inactif',
            'password' => $isUpdate ? 'nullable|string|min:8|confirmed' : 'required|string|min:8|confirmed',
        ], [
            'bureau_member_id.required' => 'Veuillez selectionner un membre svp .',
            'bureau_member_id.exists' => 'Le membre du bureau sélectionné n\'existe pas.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'role.required' => 'Le rôle est requis.',
            'statut.required' => 'Le statut est requis.',
            'password.required' => 'Le mot de passe est requis.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);
    }

    public function storeUtilisateur(Request $request)
    {
        $validated = $this->validateUtilisateur($request);

        $validated['statut'] = $validated['statut'] ?? 'actif';
        $validated['password'] = Hash::make($validated['password']);

        // Si un membre du bureau est sélectionné, utiliser son nom complet
        if (!empty($validated['bureau_member_id'])) {
            $bureauMember = BureauMember::find($validated['bureau_member_id']);
            if ($bureauMember) {
                $validated['nom_complet'] = $bureauMember->nom . ' ' . $bureauMember->prenom;
            }
        }

        User::create($validated);

        return redirect()->route('admin.utilisateurs')->with('success', 'Utilisateur créé avec succès.');
    }

    public function updateUtilisateur(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->route('admin.utilisateurs')->with('error', 'Vous ne pouvez pas modifier votre propre compte depuis cette page. Utilisez la page Paramètres.');
        }

        $validated = $this->validateUtilisateur($request, $user);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Si un membre du bureau est sélectionné, utiliser son nom complet
        if (!empty($validated['bureau_member_id'])) {
            $bureauMember = BureauMember::find($validated['bureau_member_id']);
            if ($bureauMember) {
                $validated['nom_complet'] = $bureauMember->nom . ' ' . $bureauMember->prenom;
            }
        }

        $user->update($validated);

        return redirect()->route('admin.utilisateurs')->with('success', 'Utilisateur modifié avec succès.');
    }

    public function destroyUtilisateur(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->route('admin.utilisateurs')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.utilisateurs')->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function utilisateurs(Request $request)
    {
        $query = User::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom_complet', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $users = $query->get();

        // Récupérer les IDs des membres du bureau qui ont déjà un compte
        $usedBureauMemberIds = User::whereNotNull('bureau_member_id')->pluck('bureau_member_id')->toArray();

        // Filtrer les membres du bureau pour n'afficher que ceux sans compte (pour la création)
        $availableBureauMembers = BureauMember::whereNotIn('id', $usedBureauMemberIds)->get();

        // Tous les membres du bureau pour l'édition
        $allBureauMembers = BureauMember::all();

        return view('admin.utilisateurs', [
            'users' => $users,
            'totalUsers' => User::count(),
            'activeUsers' => User::where('statut', 'actif')->count(),
            'newThisMonth' => User::whereMonth('created_at', now()->month)->count(),
            'bureauMembers' => $availableBureauMembers,
            'allBureauMembers' => $allBureauMembers,
        ]);
    }

    public function parametres()
    {
        return view('admin.parametres', [
            'currentUser' => Auth::user(),
            'whatsappGroupe' => Parametre::whatsappGroupe(),
        ]);
    }

    public function updateWhatsapp(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_groupe' => ['nullable', 'url', 'max:255', 'starts_with:https://chat.whatsapp.com/'],
        ], [
            'whatsapp_groupe.url' => 'Le lien du groupe WhatsApp doit être une adresse valide.',
            'whatsapp_groupe.starts_with' => 'Le lien doit être un lien d\'invitation de groupe (https://chat.whatsapp.com/...).',
        ]);

        Parametre::updateOrCreate(
            ['cle' => 'whatsapp_groupe'],
            [
                'valeur' => $validated['whatsapp_groupe'] ?? null,
                'type' => 'text',
                'groupe' => 'reseaux',
                'description' => 'Lien d\'invitation du groupe WhatsApp MUDEA',
            ]
        );

        return redirect()->route('admin.parametres')->with('success', 'Lien du groupe WhatsApp enregistré.');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'telephone' => 'nullable|string|max:25',
            'adresse' => 'nullable|string|max:255',
        ], [
            'nom_complet.required' => 'Le nom est requis.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
        ]);

        Auth::user()->update($validated);

        return redirect()->route('admin.parametres')->with('success', 'Informations mises à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', Password::defaults()],
        ], [
            'current_password.required' => 'Le mot de passe actuel est requis.',
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.required' => 'Le nouveau mot de passe est requis.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du nouveau mot de passe ne correspond pas.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.parametres')->with('success', 'Mot de passe modifié avec succès.');
    }

    public function statistiques()
    {
        return view('admin.statistiques');
    }
}
