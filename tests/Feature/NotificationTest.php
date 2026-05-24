<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use App\Models\Reminder;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_seeds_welcome_notifications(): void
    {
        $response = $this->post('/register', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        
        $user = User::where('email', 'john@example.com')->first();
        $this->assertNotNull($user);
        
        // Assert three notifications are seeded
        $this->assertEquals(3, $user->notifications()->count());
        $this->assertEquals('Welcome to TaskFlow!', $user->notifications()->first()->data['title']);
    }

    public function test_creating_task_dispatches_notification(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/tasks', [
            'title' => 'Important Meeting Preparation',
            'priority' => 'high',
            'due_date' => now()->addDays(2)->toDateString(),
            'description' => 'Prepare slides.',
            'status' => 'todo',
        ]);

        $response->assertStatus(302);
        
        $this->assertEquals(1, $user->notifications()->count());
        $notification = $user->notifications()->first();
        $this->assertEquals('New Task Created', $notification->data['title']);
        $this->assertStringContainsString('Important Meeting Preparation', $notification->data['desc']);
    }

    public function test_updating_task_status_dispatches_notification(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $task = Task::create([
            'user_id' => $user->id,
            'title' => 'Test Task',
            'priority' => 'medium',
            'due_date' => now()->toDateString(),
            'status' => 'todo',
        ]);

        $response = $this->put("/tasks/{$task->id}/status", [
            'status' => 'completed',
        ]);

        $response->assertJson(['success' => true]);
        
        $this->assertEquals(1, $user->notifications()->count());
        $notification = $user->notifications()->first();
        $this->assertEquals('Task Status Updated', $notification->data['title']);
        $this->assertStringContainsString('Test Task', $notification->data['desc']);
        $this->assertStringContainsString('Completed', $notification->data['desc']);
    }

    public function test_creating_reminder_dispatches_notification(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/reminders', [
            'title' => 'Call Mom',
            'priority' => 'medium',
            'due_time' => now()->addHour()->toDateTimeString(),
        ]);

        $response->assertStatus(302);
        
        $this->assertEquals(1, $user->notifications()->count());
        $notification = $user->notifications()->first();
        $this->assertEquals('Reminder Scheduled', $notification->data['title']);
    }

    public function test_completing_reminder_dispatches_notification(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $reminder = Reminder::create([
            'user_id' => $user->id,
            'title' => 'Call Mom',
            'priority' => 'medium',
            'due_time' => now()->addHour()->toDateTimeString(),
            'is_completed' => false,
        ]);

        $response = $this->patch("/reminders/{$reminder->id}/done");

        $response->assertStatus(302);
        
        $this->assertEquals(1, $user->notifications()->count());
        $notification = $user->notifications()->first();
        $this->assertEquals('Reminder Completed', $notification->data['title']);
    }

    public function test_creating_calendar_event_dispatches_notification(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/calendar', [
            'title' => 'Project Demo',
            'start_time' => now()->addDays(1)->toDateTimeString(),
        ]);

        $response->assertStatus(302);
        
        $this->assertEquals(1, $user->notifications()->count());
        $notification = $user->notifications()->first();
        $this->assertEquals('Event Scheduled', $notification->data['title']);
    }

    public function test_marking_all_read_and_clearing_notifications(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Seed 2 notifications
        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => \App\Notifications\GeneralNotification::class,
            'data' => ['title' => 'Notif 1', 'desc' => 'Desc 1', 'icon' => 'bell', 'color' => 'blue'],
        ]);
        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => \App\Notifications\GeneralNotification::class,
            'data' => ['title' => 'Notif 2', 'desc' => 'Desc 2', 'icon' => 'bell', 'color' => 'blue'],
        ]);

        $this->assertEquals(2, $user->unreadNotifications()->count());

        // Mark all read
        $response = $this->post('/notifications/mark-all-read');
        $response->assertStatus(302);
        $this->assertEquals(0, $user->unreadNotifications()->count());
        $this->assertEquals(2, $user->notifications()->count());

        // Clear all
        $response = $this->delete('/notifications/clear');
        $response->assertStatus(302);
        $this->assertEquals(0, $user->notifications()->count());
    }
}
