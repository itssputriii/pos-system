<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogHistory extends Model
{
    use HasFactory;

    protected $table = 'log_histories';
    protected $fillable = [
        'table_name',
        'entity_id',
        'action',
        'user',
        'old_data',
        'new_data',
        'timestamp',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    public function userData()
    {
        return $this->belongsTo(User::class, 'user', 'id');
    }
}
