<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $table = 'tblcategory';

    protected $primaryKey = 'CategoryId';

    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Slug',
        'Description',
        'CreatedAt',
        'CreatedBy',
        'UpdatedAt',
        'UpdatedBy',
    ];

    protected $casts = [
        'CreatedAt' => 'datetime',
        'UpdatedAt' => 'datetime',
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'CategoryId', 'CategoryId');
    }
}
