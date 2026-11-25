<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'image_url', 'image_public_id'])]
class Category extends Model
{
    public function restaurants(): HasMany
    {
        return $this->hasMany(Restaurant::class);
    }
}
