<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Business extends Model
{
    protected fillable = [
        'name',
        'slug',
        'description',
        'tagline',
        'logo',
        'cover_image',
        'email',
        'phone',
        'whatsapp_number',
        'website',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'postal_code',
        'country',
        'latitude',
        'longitude',
        'category_id',
        'sub_category_id',
        'opening_hours',
        'facebook',
        'instagram',
        'twitter',
        'linkedin',
        'youtube',
        'is_featured',
        'verified',
        'status',
        'user_id',
        'created_at',
        'updated_at',
    ];
    public function user():belongsTo
    {
        return $this->belongsTo(User::class, 'foriegn_key', 'other_key');
    }






        


}
