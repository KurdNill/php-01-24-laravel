<?php

namespace App\Models;

use App\Services\Contract\FileServiceContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Kyslik\ColumnSortable\Sortable;


class Product extends Model
{
    use HasFactory, Sortable;

    protected $fillable = ['slug', 'title', 'description', 'SKU', 'price', 'new_price', 'quantity', 'thumbnail'];

    public $sortable = ['id', 'title', 'SKU', 'quantity', 'price', 'created_at', 'finalPrice'];

//    protected $with = ['weekly-discount'];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function getRouteKeyName(): string
    {
//        return 'slug';
        return request()->wantsJson() ? 'id' : 'slug';
    }

    public function images()
    {
    }

    public function scopeAvailable(Builder $query): void
    {
        $this->where('quantity', '>', 0);
    }

    /*public function setThumbnailAttribute($image)
    {
        $fileService = app(FileServiceContract::class);

        if (! empty($this->attributes['thumbnail'])) {
            $fileService->delete($this->attributes['thumbnail']);
        }

        if (request()->expectsJson()) {
            $this->attributes['thumbnail'] = $fileService->upload(
                $image,
                $this->attributes['slug']
            );
        } else {
            $this->attributes['thumbnail'] = $fileService->upload(
                $image,
                $this->attributes['slug']
            );
        }

    }*/

    public function finalPrice(): Attribute
    {
        return Attribute::get(function() {
//            $price = $this->attributes['new_price'] && $this->attributes['new_price'] > 0 ? $this->attributes['new_price'] : $this->attributes['price'];
//            $wdRow = $this->weekly-discount;
        });
    }

    public function thumbnailUrl(): Attribute
    {
        return Attribute::get(function () {
            $key = "products.thumbnail." . $this->getAttribute('id');

            if (! Storage::has($this->attributes['thumbnail'])) {
                return $this->attributes['thumbnail'];
            }

            if (!Cache::has($key)) {

            }
        });
    }

//    public function weekly_discount(): HasOne
//    {
//
//    }
    public function discount(): Attribute
    {
        return Attribute::get(function() {
            $price = $this->getAttribute('price');
            $newPrice = $this->getAttribute('new_price');

//            if(! $newPrice) {
//
//            }           ]
        });
    }
}
