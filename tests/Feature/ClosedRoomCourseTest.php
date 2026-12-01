<?php

use App\Enums\Weekday;
use App\Models\ClosedRoom;
use App\Models\Course;
use App\Models\Group;
use App\Models\User;

test('un professeur ne peut pas programmer un cours dans une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();
    ClosedRoom::factory()->create(['room' => 'Amphi B', 'reason' => 'Travaux']);

    $response = $this->actingAs($professor)->post(route('courses.store'), [
        'title' => 'Algorithmique',
        'room' => 'Amphi B',
        'day_of_week' => Weekday::Monday->value,
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'group_id' => $group->id,
    ]);

    $response->assertSessionHasErrors('room');
    $this->assertDatabaseCount('courses', 0);
});

test('un professeur peut programmer un cours dans une salle ouverte', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();
    ClosedRoom::factory()->create(['room' => 'Amphi B']);

    $response = $this->actingAs($professor)->post(route('courses.store'), [
        'title' => 'Algorithmique',
        'room' => 'Amphi A',
        'day_of_week' => Weekday::Monday->value,
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'group_id' => $group->id,
    ]);

    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('courses', ['room' => 'Amphi A']);
});

test('un professeur ne peut pas déplacer un cours vers une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $course = Course::factory()->for($professor, 'professor')->create([
        'room' => 'Amphi A',
        'day_of_week' => Weekday::Monday,
        'starts_at' => '08:00:00',
        'ends_at' => '10:00:00',
    ]);
    ClosedRoom::factory()->create(['room' => 'Amphi C', 'reason' => 'Panne']);

    $response = $this->actingAs($professor)->put(route('courses.update', $course), [
        'title' => $course->title,
        'room' => 'Amphi C',
        'day_of_week' => Weekday::Monday->value,
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'group_id' => $course->group_id,
    ]);

    $response->assertSessionHasErrors('room');
    $this->assertDatabaseHas('courses', ['id' => $course->id, 'room' => 'Amphi A']);
});
