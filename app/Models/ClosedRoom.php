<?php

namespace App\Models;

use Database\Factories\ClosedRoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $room
 * @property string $reason
 * @property int|null $closed_by
 * @property User|null $closedBy
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['room', 'reason', 'closed_by'])]
class ClosedRoom extends Model
{
    /** @use HasFactory<ClosedRoomFactory> */
    use HasFactory;

    /**
     * Get the administrator who closed the room.
     *
     * @return BelongsTo<User, $this>
     */
    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }
}
