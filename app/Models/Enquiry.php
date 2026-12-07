<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    public const STATUSES = ['new', 'in_progress', 'completed', 'rejected'];

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'inquiry_type', 'message', 'status', 'details',
    ];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when($search, function (Builder $query, string $search): void {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('inquiry_type', 'like', "%{$search}%");
            });
        });
    }
}
