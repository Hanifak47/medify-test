<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\MasterItem;
use App\Models\Category;

class ItemCategory extends Model
{
    use HasFactory;

    protected $table = 'item_category';

    public function MasterItem()
    {
        return $this->BelongsTo(MasterItem::class);
    }


    public function Category()
    {
        return $this->BelongsTo(Category::class);
    }
}
