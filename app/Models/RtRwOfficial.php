<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RtRwOfficial extends Model
{
    use HasFactory;

    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'code', // e.g., RT-01, RW-01
        'type',
        'number',
        'name',
        'phone',
        'user_email',
    ];

    /**
     * Get formatted RT/RW label
     */
    public function getLabelAttribute()
    {
        return strtoupper($this->type) . ' ' . str_pad($this->number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get the user (account) for this RT/RW official
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_email', 'email');
    }

    /**
     * Get all residents under this RT/RW
     */
    public function residents()
    {
        $column = $this->type . '_code';
        return $this->hasMany(Biodata::class, $column, 'code');
    }
}
