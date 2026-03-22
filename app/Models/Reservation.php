<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;
    protected $table = 'reservations';

    /*protected $fillable = [
        'user_id',
        'table_id',
        'name',
        'email',
        'phone',
        'guests',
        'date_reservation',
        'time_reservation',
    ];*/


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the table associated with the reservation.
     */
    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }
}
