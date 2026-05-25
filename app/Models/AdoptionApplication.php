<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdoptionApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pet_id',
        'message',
        'status',
        'admin_notes',
        'submitted_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    // Status badge class helper
    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-gray-200 text-gray-800',
            'processing' => 'bg-orange-200 text-orange-800',
            'approved' => 'bg-green-200 text-green-800',
            'rejected' => 'bg-red-200 text-red-800',
            'completed' => 'bg-blue-200 text-blue-800',
            default => 'bg-gray-200 text-gray-800',
        };
    }
}
?>
