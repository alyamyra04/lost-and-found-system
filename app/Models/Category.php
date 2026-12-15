<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Columns that can be filled from the form
    protected $fillable = [
        'category_name',
        'description',
    ];

    // One category has many item reports
    public function itemReports(): HasMany
    {
        return $this->hasMany(ItemReport::class);
    }
}
