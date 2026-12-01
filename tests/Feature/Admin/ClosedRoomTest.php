<?php

use App\Models\ClosedRoom;
use App\Models\User;

test('un administrateur ferme une salle avec un motif', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.closed-rooms.store'), [
        'room' => 'Amphi B',
        'reason' => 'Travaux',
    ]);

    $response->assertRedirect(route('admin.closed-rooms'));
    $this->assertDatabaseHas('closed_rooms', [
        'room' => 'Amphi B',
        'reason' => 'Travaux',
        'created_by' => $admin->id,
    ]);
});

test('un administrateur voit la liste des salles fermées', function () {
    $admin = User::factory()->admin()->create();
    ClosedRoom::factory()->create(['room' => 'Amphi B', 'reason' => 'Travaux']);
    ClosedRoom::factory()->create(['room' => 'Salle 12', 'reason' => 'Inondation']);

    $response = $this->actingAs($admin)->get(route('admin.closed-rooms'));

    $response->assertOk();
    $response->assertSee('Amphi B');
    $response->assertSee('Salle 12');
    $response->assertSee('Inondation');
});

test('un administrateur rouvre une salle', function () {
    $admin = User::factory()->admin()->create();
    $closedRoom = ClosedRoom::factory()->create(['room' => 'Amphi B']);

    $response = $this->actingAs($admin)->delete(route('admin.closed-rooms.destroy', $closedRoom));

    $response->assertRedirect(route('admin.closed-rooms'));
    $this->assertDatabaseMissing('closed_rooms', ['id' => $closedRoom->id]);
});

test('fermer une salle exige un motif', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.closed-rooms.store'), [
        'room' => 'Amphi B',
        'reason' => '',
    ]);

    $response->assertSessionHasErrors('reason');
    $this->assertDatabaseCount('closed_rooms', 0);
});

test('une salle ne peut pas être fermée deux fois', function () {
    $admin = User::factory()->admin()->create();
    ClosedRoom::factory()->create(['room' => 'Amphi B']);

    $response = $this->actingAs($admin)->post(route('admin.closed-rooms.store'), [
        'room' => 'Amphi B',
        'reason' => 'Panne',
    ]);

    $response->assertSessionHasErrors('room');
    $this->assertDatabaseCount('closed_rooms', 1);
});

test('un professeur ne peut pas fermer une salle', function () {
    $professor = User::factory()->professor()->create();

    $response = $this->actingAs($professor)->post(route('admin.closed-rooms.store'), [
        'room' => 'Amphi B',
        'reason' => 'Travaux',
    ]);

    $response->assertForbidden();
    $this->assertDatabaseCount('closed_rooms', 0);
});

test('un étudiant ne peut pas fermer ni rouvrir une salle', function () {
    $student = User::factory()->student()->create();
    $closedRoom = ClosedRoom::factory()->create(['room' => 'Amphi B']);

    // Il ne peut pas fermer une autre salle.
    $this->actingAs($student)->post(route('admin.closed-rooms.store'), [
        'room' => 'Salle 12',
        'reason' => 'Travaux',
    ])->assertForbidden();

    // Il ne peut pas rouvrir une salle déjà fermée.
    $this->actingAs($student)->delete(route('admin.closed-rooms.destroy', $closedRoom))->assertForbidden();

    $this->assertDatabaseCount('closed_rooms', 1);
});
