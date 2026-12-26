<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_todo_crud_and_toggle_lifecycle(): void
    {
        $created = $this->postJson('/api/todos', [
            'title' => 'Ship portfolio',
            'description' => 'Clean up GitHub repos',
        ])->assertCreated()
            ->assertJsonFragment(['title' => 'Ship portfolio', 'is_completed' => false]);

        $id = $created->json('id');

        $this->getJson('/api/todos')
            ->assertOk()
            ->assertJsonCount(1);

        $this->patchJson("/api/todos/{$id}/toggle")
            ->assertOk()
            ->assertJsonFragment(['is_completed' => true]);

        $this->putJson("/api/todos/{$id}", [
            'title' => 'Shipped portfolio',
        ])->assertOk()
            ->assertJsonFragment(['title' => 'Shipped portfolio']);

        $this->deleteJson("/api/todos/{$id}")
            ->assertOk();

        $this->deleteJson("/api/todos/{$id}")
            ->assertNotFound();
    }
}
