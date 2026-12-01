<?php

use App\Enums\Room;
use App\Enums\Weekday;
use App\Models\ClosedRoom;
use App\Models\Course;
use App\Models\Group;
use App\Models\User;

test('Un professeur ne peut pas programer de coure sur une salle fermée   ', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();
    ClosedRoom::factory()->create(['room' => Room::AmphiB->value, 'reason' => 'Travaux']);

    $response = $this->actingAs($professor)->post(route('courses.store'), [
        'title' => 'Algorithmique',
        'room' => Room::AmphiB->value,
        'day_of_week' => Weekday::Monday->value,
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'group_id' => $group->id,
    ]);

    $response->assertSessionHasErrors('room');
    $this->assertDatabaseCount('courses', 0);
});



test('un professeur ne peut pas déplacer un cours dans une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();
    $course = Course::factory()->for($professor, 'professor')->for($group)->create([
        'room' => Room::AmphiA->value,
        'day_of_week' => Weekday::Monday,
        'starts_at' => '08:00:00',
        'ends_at' => '10:00:00',
    ]);
    ClosedRoom::factory()->create(['room' => Room::AmphiB->value, 'reason' => 'Travaux']);

    $response = $this->actingAs($professor)->put(route('courses.update', $course), [
        'title' => $course->title,
        'room' => Room::AmphiB->value,
        'day_of_week' => Weekday::Monday->value,
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'group_id' => $group->id,
    ]);

    $response->assertSessionHasErrors('room');
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'room' => Room::AmphiA->value,
    ]);
});



test('Fermé une classe ne supprime pas les cours déjà programmés', function () {
    $admin = User::factory()->admin()->create();
    $course = Course::factory()->create(['room' => Room::AmphiB->value]);

    $this->actingAs($admin)->post(route('admin.closed-rooms.store'), [
        'room' => Room::AmphiB->value,
        'reason' => 'Inondation',
    ]);

    $this->assertDatabaseHas('courses', ['id' => $course->id]);
});
