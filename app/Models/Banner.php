<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use SoftDeletes;

    protected $table = 'banners';

    protected $fillable = [
        'bannername',
        'slug',
        'thumbnail',
        'link',
        'position',
        'sort_order',
        'description',
        'status',
    ];
}