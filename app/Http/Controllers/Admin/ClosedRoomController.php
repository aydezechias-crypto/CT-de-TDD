<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Room;
use App\Http\Controllers\Controller;
use App\Models\ClosedRoom;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClosedRoomController extends Controller
{
    /**
     * List the closed rooms and the rooms that can still be closed.
     */
    public function index(): View
    {
        $closedRooms = ClosedRoom::query()->orderBy('room')->get();

        $openRooms = collect(Room::cases())
            ->reject(fn (Room $room): bool => $closedRooms->contains('room', $room->value))
            ->values();

        return view('admin.closed-rooms.index', [
            'closedRooms' => $closedRooms,
            'openRooms' => $openRooms,
        ]);
    }

    /**
     * Close a room with a reason.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room' => ['required', 'string', Rule::in(Room::values()), Rule::unique('closed_rooms', 'room')],
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'room.required' => 'Choisissez la salle à fermer.',
            'room.in' => 'Choisissez une salle valide.',
            'room.unique' => 'Cette salle est déjà fermée.',
            'reason.required' => 'Indiquez le motif de la fermeture.',
            'reason.max' => 'Le motif ne peut pas dépasser 255 caractères.',
        ]);

        /** @var User $admin */
        $admin = $request->user();

        ClosedRoom::query()->create([
            'room' => $validated['room'],
            'reason' => $validated['reason'],
            'closed_by' => $admin->id,
        ]);

        return to_route('admin.closed-rooms')->with('status', 'Salle fermée. Aucun cours ne peut plus y être programmé.');
    }

    /**
     * Reopen a room so courses can be scheduled there again.
     */
    public function destroy(ClosedRoom $closedRoom): RedirectResponse
    {
        $closedRoom->delete();

        return to_route('admin.closed-rooms')->with('status', 'Salle rouverte.');
    }
}
