<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    private function createBuku(int $index): Buku
    {
        return Buku::create([
            'judul' => "Buku Test {$index}",
            'penulis' => "Penulis {$index}",
            'penerbit' => "Penerbit {$index}",
            'tahun_terbit' => 2024,
            'harga' => 100000 + ($index * 1000),
        ]);
    }

    public function test_unauthenticated_user_cannot_access_favorites(): void
    {
        $this->getJson('/api/favorites')->assertStatus(401);
        $this->postJson('/api/favorites', ['buku_id' => 1])->assertStatus(401);
        $this->deleteJson('/api/favorites/1')->assertStatus(401);
    }

    public function test_authenticated_user_can_add_and_list_favorite(): void
    {
        $user = User::factory()->create();
        $buku = $this->createBuku(1);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/favorites', ['buku_id' => $buku->id])
            ->assertStatus(201);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/favorites')
            ->assertStatus(200)
            ->assertJsonFragment(['buku_id' => $buku->id]);
    }

    public function test_user_cannot_favorite_same_book_twice(): void
    {
        $user = User::factory()->create();
        $buku = $this->createBuku(1);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/favorites', ['buku_id' => $buku->id])
            ->assertStatus(201);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/favorites', ['buku_id' => $buku->id])
            ->assertStatus(422);
    }

    public function test_fourth_favorite_is_rejected_with_422(): void
    {
        $user = User::factory()->create();
        $books = collect([1, 2, 3, 4])->map(fn (int $i) => $this->createBuku($i));

        foreach ($books->take(3) as $buku) {
            $this->actingAs($user, 'sanctum')
                ->postJson('/api/favorites', ['buku_id' => $buku->id])
                ->assertStatus(201);
        }

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/favorites', ['buku_id' => $books[3]->id])
            ->assertStatus(422);
    }

    public function test_user_can_remove_favorite_and_reclaim_quota(): void
    {
        $user = User::factory()->create();
        $books = collect([1, 2, 3, 4])->map(fn (int $i) => $this->createBuku($i));

        foreach ($books->take(3) as $buku) {
            $this->actingAs($user, 'sanctum')
                ->postJson('/api/favorites', ['buku_id' => $buku->id])
                ->assertStatus(201);
        }

        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/favorites/{$books[0]->id}")
            ->assertStatus(200);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/favorites', ['buku_id' => $books[3]->id])
            ->assertStatus(201);
    }
}
