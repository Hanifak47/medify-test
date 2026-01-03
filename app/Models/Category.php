<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['code', 'name']; // phpcs:ignore Zend.NamingConventions.ValidVariableName.PrivateNoUnderscore

    public function masters()
    {
        return $this->belongsToMany(MasterItem::class, 'item_category');
    }
}
