<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Household extends Model
{
    use HasFactory;

    protected $fillable = ['household_no', 'purok'];

    public function members(): HasMany
    {
        return $this->hasMany(Resident::class);
    }

    /** The head is the member whose relationship_to_head is "Head". */
    public function head(): HasOne
    {
        return $this->hasOne(Resident::class)->where('relationship_to_head', 'Head');
    }
}
