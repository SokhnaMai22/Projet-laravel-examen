<?php

namespace Tests\Feature;

use App\Models\Cours;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtudiantTest extends TestCase
{
    use RefreshDatabase;

    private function getToken()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email'    => $user->email,
            'password' => 'password123',
        ]);

        return $response->json('token');
    }

    public function test_creation_etudiant()
    {
        $token = $this->getToken();

        $response = $this->withToken($token)->postJson('/api/v1/etudiants', [
            'prenom'         => 'Moussa',
            'nom'            => 'Diallo',
            'email'          => 'moussa@example.com',
            'date_naissance' => '2000-05-15',
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('data.prenom', 'Moussa');
    }

    public function test_attach_cours()
    {
        $token = $this->getToken();

        $etudiant = Etudiant::create([
            'prenom'         => 'Fatou',
            'nom'            => 'Sall',
            'email'          => 'fatou@example.com',
            'date_naissance' => '2001-03-20',
        ]);

        $cours = Cours::create([
            'libelle'        => 'Mathematiques',
            'professeur'     => 'M. Diallo',
            'volume_horaire' => 40,
        ]);

        $response = $this->withToken($token)->postJson(
            "/api/v1/etudiants/{$etudiant->id}/cours/attach",
            ['cours' => [$cours->id]]
        );

        $response->assertStatus(200);
    }

    public function test_sync_cours()
    {
        $token = $this->getToken();

        $etudiant = Etudiant::create([
            'prenom'         => 'Amadou',
            'nom'            => 'Ba',
            'email'          => 'amadou@example.com',
            'date_naissance' => '1999-01-10',
        ]);

        $cours = Cours::create([
            'libelle'        => 'Physique',
            'professeur'     => 'Mme Faye',
            'volume_horaire' => 30,
        ]);

        $response = $this->withToken($token)->postJson(
            "/api/v1/etudiants/{$etudiant->id}/cours/sync",
            ['cours' => [$cours->id]]
        );

        $response->assertStatus(200);
    }
}