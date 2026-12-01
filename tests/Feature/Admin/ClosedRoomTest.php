<?php

use App\Enums\Room;
use App\Models\ClosedRoom;
use App\Models\User;

test('Seule les admin peuve voir la page des salles fermées', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.closed-rooms'));

    $response->assertOk();
});

test('Un professeur ne peut pas voir la page des salles fermées', function () {
    $professor = User::factory()->professor()->create();

    $response = $this->actingAs($professor)->get(route('admin.closed-rooms'));

    $response->assertForbidden();
});

test('Un étudiant ne peut pas voir la page des salles fermées', function () {
    $student = User::factory()->student()->create();

    $response = $this->actingAs($student)->get(route('admin.closed-rooms'));

    $response->assertForbidden();
});

test('Un admin peut fermer une salle avec un motif', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.closed-rooms.store'), [
        'room' => Room::AmphiB->value,
        'reason' => 'Travaux de rénovation',
    ]);

    $response->assertRedirect(route('admin.closed-rooms'));
    $this->assertDatabaseHas('closed_rooms', [
        'room' => Room::AmphiB->value,
        'reason' => 'Travaux de rénovation',
        'closed_by' => $admin->id,
    ]);
});

test('une salle fermée apparaît dans la liste', function () {
    $admin = User::factory()->admin()->create();
    ClosedRoom::factory()->create([
        'room' => Room::Salle01->value,
        'reason' => 'Inondation',
    ]);

    $response = $this->actingAs($admin)->get(route('admin.closed-rooms'));

    $response->assertOk()
        ->assertSee(Room::Salle01->value)
        ->assertSee('Inondation');
});

test('un admin peut rouvrir une salle', function () {
    $admin = User::factory()->admin()->create();
    $closedRoom = ClosedRoom::factory()->create(['room' => Room::AmphiB->value]);

    $response = $this->actingAs($admin)->delete(route('admin.closed-rooms.destroy', $closedRoom));

    $response->assertRedirect(route('admin.closed-rooms'));
    $this->assertDatabaseMissing('closed_rooms', ['id' => $closedRoom->id]);
});

test('un professeur ne peut pas fermer une salle', function () {
    $professor = User::factory()->professor()->create();

    $response = $this->actingAs($professor)->post(route('admin.closed-rooms.store'), [
        'room' => Room::AmphiB->value,
        'reason' => 'Travaux',
    ]);

    $response->assertForbidden();
    $this->assertDatabaseCount('closed_rooms', 0);
});

test('un étudiant ne peut pas rouvrir une salle', function () {
    $student = User::factory()->student()->create();
    $closedRoom = ClosedRoom::factory()->create(['room' => Room::AmphiB->value]);

    $response = $this->actingAs($student)->delete(route('admin.closed-rooms.destroy', $closedRoom));

    $response->assertForbidden();
    $this->assertDatabaseHas('closed_rooms', ['id' => $closedRoom->id]);
});
