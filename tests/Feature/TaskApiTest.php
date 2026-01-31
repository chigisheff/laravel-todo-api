<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;  // ← вот это
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]  // ← вместо /** @test */
    public function it_creates_a_task_with_valid_data()
    {
        $response = $this->postJson('/api/tasks', [
            'title'       => 'Купить хлеб',
            'description' => 'Срочно, кончилась',
            'status'      => 'pending',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'data' => ['id', 'title', 'description', 'status', 'created_at', 'updated_at'],
                 ])
                 ->assertJsonPath('data.title', 'Купить хлеб')
                 ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('tasks', [
            'title'  => 'Купить хлеб',
            'status' => 'pending',
        ]);
    }

    #[Test]
    public function it_requires_title_when_creating_task()
    {
        $response = $this->postJson('/api/tasks', [
            'description' => 'Без заголовка',
            'status'      => 'pending',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title'])           // проверяет наличие ключа 'title' в errors
            ->assertJsonMissingValidationErrors(['description', 'status']); // опционально: других ошибок нет
    }

    #[Test]
    public function it_returns_paginated_list_of_tasks()
    {
        Task::factory()->count(15)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertOk()
                 ->assertJsonStructure([
                     'data'  => [['id', 'title', 'status']],
                     'links' => ['first', 'last', 'prev', 'next'],
                     'meta'  => ['current_page', 'last_page', 'total'],
                 ])
                 ->assertJsonCount(10, 'data');
    }
    #[Test] // для одной задачи
    public function it_shows_a_single_task()
    {
        $task = Task::factory()->create([
            'title'  => 'Проверить тесты',
            'status' => 'completed',
        ]);

        $response = $this->getJson("/api/tasks/{$task->id}");
        

        $response->assertOk()
                 ->assertJsonStructure([
                     'data' => ['id', 'title', 'description', 'status', 'created_at', 'updated_at'],
                 ])
                 ->assertJsonPath('data.id', $task->id)
                 ->assertJsonPath('data.title', 'Проверить тесты')
                 ->assertJsonPath('data.status', 'completed');
    }
    #[Test]
    public function it_updates_a_task() // обновление задачи
    {
        $task = Task::factory()->create(['status' => 'pending']);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Обновлённая задача',
            'status' => 'completed',
        ]);

        $response->assertOk()
                 ->assertJsonPath('data.status', 'completed');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'completed',
        ]);
    }
    #[Test]
    public function it_soft_deletes_a_task()
    {
        $task = Task::factory()->create();

        $this->deleteJson("/api/tasks/{$task->id}")
             ->assertNoContent();  // 204 No Content

        // Не видна в обычном списке
        $this->getJson('/api/tasks')
             ->assertJsonCount(0, 'data');  // если была только одна, или скорректируй под count

        // Но осталась в БД с deleted_at
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);

        // Или через модель
        $this->assertNotNull(Task::withTrashed()->find($task->id)->deleted_at);
    }
    
}