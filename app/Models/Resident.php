<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resident extends Model
{
    use HasFactory, SoftDeletes;

    public const SEXES = ['Male', 'Female'];

    public const CIVIL_STATUSES = ['Single', 'Married', 'Widowed', 'Separated', 'Annulled'];

    public const RELATIONSHIPS = ['Head', 'Spouse', 'Child', 'Parent', 'Sibling', 'Grandchild', 'Relative', 'Other'];

    public const SENIOR_AGE = 60;

    protected $fillable = [
        'first_name', 'middle_name', 'last_name', 'suffix', 'sex', 'birthdate', 'civil_status',
        'phone', 'email', 'house_no', 'street', 'purok',
        'occupation', 'is_voter', 'is_pwd', 'is_4ps', 'is_indigent',
        'household_id', 'relationship_to_head',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'is_voter' => 'boolean',
            'is_pwd' => 'boolean',
            'is_4ps' => 'boolean',
            'is_indigent' => 'boolean',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function getFullNameAttribute(): string
    {
        $middle = $this->middle_name ? ' '.mb_substr($this->middle_name, 0, 1).'.' : '';

        return trim("{$this->last_name}, {$this->first_name}{$middle} {$this->suffix}");
    }

    public function getAgeAttribute(): int
    {
        return $this->birthdate->age;
    }

    public function getIsSeniorAttribute(): bool
    {
        return $this->age >= self::SENIOR_AGE;
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! $term = trim((string) $term)) {
            return $q;
        }

        return $q->where(fn ($q) => $q
            ->where('last_name', 'like', "%{$term}%")
            ->orWhere('first_name', 'like', "%{$term}%")
            ->orWhere('middle_name', 'like', "%{$term}%"));
    }

    public function scopeSeniors(Builder $q): Builder
    {
        return $q->whereDate('birthdate', '<=', now()->subYears(self::SENIOR_AGE));
    }
}
