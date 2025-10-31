<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockOpname extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'opname_date',
        'finished_at',
        'total_deviation',
        'total_products',
        'total_system_stock',
        'total_opnamed_products',
        'total_unopnamed_products',
    ];

    protected $casts = [
        'opname_date' => 'date',
        'finished_at' => 'datetime',
        'total_deviation' => 'integer',
    ];

    public function stockOpnameDetails()
    {
        return $this->hasMany(StockOpnameDetail::class);
    }

    public function details()
    {
        return $this->hasMany(StockOpnameDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
