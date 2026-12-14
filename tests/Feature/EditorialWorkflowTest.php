<?php

namespace Tests\Feature;

use App\Models\Actualite;
use App\Models\Necrologie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EditorialWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::forceCreate([
            'nom_complet' => ucfirst($role) . ' Test',
            'email' => $role . uniqid() . '@example.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'statut' => 'actif',
        ]);
    }

    private function avisData(string $statut): array
    {
        return [
            'nom_complet' => 'Kouamé Yao Jean',
            'date_naissance' => '1950-03-12',
            'date_deces' => now()->subDays(3)->format('Y-m-d'),
            'lieu_deces' => 'Abidjan',
            'annonce' => "La famille a la profonde douleur d'annoncer le décès...",
            'statut' => $statut,
        ];
    }

    public function test_moderateur_ne_peut_pas_publier_un_avis_directement(): void
    {
        $this->actingAs($this->user('moderateur'))
            ->post(route('admin.necrologie.store'), $this->avisData('publie'))
            ->assertRedirect(route('admin.necrologie.index'));

        $avis = Necrologie::first();
        $this->assertSame('en_attente', $avis->statut);
        $this->assertNull($avis->validated_by);

        // Pas visible sur le site tant qu'il n'est pas validé
        $this->get(route('necrologie'))->assertOk()->assertDontSee('Kouamé Yao Jean');
        $this->get(route('necrologie.detail', $avis->slug))->assertNotFound();
    }

    public function test_admin_ne_peut_pas_valider(): void
    {
        $avis = Necrologie::create($this->avisData('en_attente') + ['slug' => 'kouame']);

        $this->actingAs($this->user('admin'))
            ->patch(route('admin.necrologie.valider', $avis->id))
            ->assertForbidden();

        $this->assertSame('en_attente', $avis->fresh()->statut);
    }

    public function test_responsable_editorial_valide_et_l_avis_apparait_sur_le_site(): void
    {
        $avis = Necrologie::create($this->avisData('en_attente') + ['slug' => 'kouame-yao-jean']);
        $editeur = $this->user('responsable_editorial');

        $this->actingAs($editeur)->get(route('admin.necrologie.index'))->assertOk()->assertSee('Valider et publier');

        $this->actingAs($editeur)
            ->patch(route('admin.necrologie.valider', $avis->id))
            ->assertRedirect();

        $avis->refresh();
        $this->assertSame('publie', $avis->statut);
        $this->assertSame($editeur->id, $avis->validated_by);

        $this->get(route('necrologie'))->assertOk()->assertSee('Kouamé Yao Jean');
        $this->get(route('necrologie.detail', 'kouame-yao-jean'))->assertOk()->assertSee('Abidjan');
    }

    public function test_actualite_soumise_par_admin_passe_en_attente_puis_validee(): void
    {
        $actu = Actualite::create([
            'titre' => 'Assemblée générale',
            'slug' => 'assemblee-generale',
            'categorie' => 'actualite',
            'statut' => 'brouillon',
            'auteur' => 'Admin',
            'resume' => 'Résumé',
            'contenu' => 'Contenu',
        ]);

        $this->actingAs($this->user('admin'))
            ->patchJson(route('admin.actualites.statut', $actu->id), ['statut' => 'publie'])
            ->assertForbidden();

        $this->actingAs($this->user('admin'))
            ->patchJson(route('admin.actualites.statut', $actu->id), ['statut' => 'en_attente'])
            ->assertOk();
        $this->assertSame('en_attente', $actu->fresh()->statut);

        $this->actingAs($this->user('responsable_editorial'))
            ->patch(route('admin.actualites.valider', $actu->id))
            ->assertRedirect();
        $this->assertSame('publie', $actu->fresh()->statut);
    }

    public function test_formulaires_et_menu(): void
    {
        $this->actingAs($this->user('moderateur'))
            ->get(route('admin.necrologie.create'))
            ->assertOk()
            ->assertSee('Soumettre pour validation')
            ->assertDontSee('Publier sur le site');

        $this->actingAs($this->user('responsable_editorial'))
            ->get(route('admin.necrologie.create'))
            ->assertOk()
            ->assertSee('Publier sur le site');

        $this->get(route('necrologie'))->assertOk()->assertSee('Mutuelle pour le D', false);
    }
}
