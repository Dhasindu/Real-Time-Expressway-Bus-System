<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LivePayment extends Model
{
    use HasFactory;

    protected $table = 'LivePayment';  // Keep this as-is, since your table name is not plural

    protected $primaryKey = 'PaymentId';  // Primary key

    // Allow mass assignment for the listed fields
    protected $fillable = [
        'PaymentDate',   // Added PaymentDate here
        'PaymentType',
        'Amount',
        'Pstatus',
        'PaymentCode',
        'ReservationCode',
        'CusId',
        'RouteId',
    ];

    public $timestamps = false;  // As you have no 'created_at' or 'updated_at' fields

    // Each payment belongs to one passenger (Passenger is related via CusId)
    public function passenger()  // Relationship names should follow camelCase convention
    {
        return $this->belongsTo(Passenger::class, 'CusId', 'CusId');
    }

    // Each payment belongs to one route (Route is related via RouteId)
    public function route()
    {
        return $this->belongsTo(Route::class, 'RouteId', 'RouteId');
    }

    // If each payment belongs to a seat
    public function seat()
    {
        return $this->belongsTo(SeatTable::class, 'PaymentId', 'PaymentId');  // Assuming SeatTable has PaymentId as a foreign key
    }
}
