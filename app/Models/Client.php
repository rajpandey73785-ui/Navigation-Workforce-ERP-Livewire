<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'company_name',
        'contact_person',
        'mobile',
        'email',
        'address',
        'gst_number',
    ];

    public function offerLetters(): HasMany
    {
        return $this->hasMany(OfferLetter::class);
    }
}
