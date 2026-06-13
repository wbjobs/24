<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns 404 JSON when showing a non-existent task', function () {
    $this->getJson('/task/999')
        ->assertStatus(404)
        ->assertExactJson(['error' => 'Task not found']);
});

it('returns 404 JSON when updating a non-existent task', function () {
    $this->putJson('/updatetask/999', ['title' => 'Updated'])
        ->assertStatus(404)
        ->assertExactJson(['error' => 'Task not found']);
});

it('returns 404 JSON when deleting a non-existent task', function () {
    $this->deleteJson('/task/999')
        ->assertStatus(404)
        ->assertExactJson(['error' => 'Task not found']);
});

it('returns 200 when updating an existing task', function () {
    $user = User::factory()->create();
    $task = $user->tasks()->create([
        'title' => 'Original title',
        'description' => 'Original description',
    ]);

    $this->putJson("/updatetask/{$task->id}", ['title' => 'Updated title'])
        ->assertStatus(200)
        ->assertJson(['title' => 'Updated title']);
});
