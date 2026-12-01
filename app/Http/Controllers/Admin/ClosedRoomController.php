<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Room;
use App\Http\Controllers\Controller;
use App\Models\ClosedRoom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClosedRoomController extends Controller
{
    /**
     * List the closed rooms.
     */
    public function index(): View
    {
        return view('admin.closed-rooms', [
            'closedRooms' => ClosedRoom::query()->orderBy('room')->get(),
            'rooms' => Room::cases(),
        ]);
    }

    /**
     * Close a room with a reason.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room' => ['required', 'string', Rule::in(Room::values()), 'unique:closed_rooms,room'],
            'reason' => ['required', 'string', 'max:100'],
        ], [
            'room.required' => 'Choisissez la salle à fermer.',
            'room.in' => 'Choisissez une salle valide.',
            'room.unique' => 'Cette salle est déjà fermée.',
            'reason.required' => 'Indiquez le motif de la fermeture.',
            'reason.max' => 'Le motif ne peut pas dépasser 100 caractères.',
        ]);

        ClosedRoom::query()->create([
            ...$validated,
            'created_by' => $request->user()?->id,
        ]);

        return to_route('admin.closed-rooms')->with('status', 'Salle fermée.');
    }

    /**
     * Reopen a room.
     */
    public function destroy(ClosedRoom $closedRoom): RedirectResponse
    {
        $closedRoom->delete();

        return to_route('admin.closed-rooms')->with('status', 'Salle rouverte.');
    }
}
