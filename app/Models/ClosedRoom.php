<?php

namespace App\Models;

use Database\Factories\ClosedRoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $room
 * @property string $reason
 * @property int|null $created_by
 */
#[Fillable(['room', 'reason', 'created_by'])]
class ClosedRoom extends Model
{
    /** @use HasFactory<ClosedRoomFactory> */
    use HasFactory;
}
