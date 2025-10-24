<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // $table->id();
    // $table->json('origin');
    // $table->json('destination');
    // $table->int('distance');
    // $table->enum('status', ['UNASSIGNED', 'TAKEN', 'FINISHED'])->default('UNASSIGNED');
    // $table->timestamps();
    protected $fillable = [
        'origin',
        'destination',
        'distance',
        'status',
    ];
    protected $casts = [
        'origin' => 'json',
        'destination' => 'json',
    ];
}
