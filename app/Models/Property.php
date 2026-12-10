<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Property extends Model
{
    use SoftDeletes;
    protected $fillable = ['title','slug','short_description','description','area','city','address','property_type','bedrooms','bathrooms','max_guests','price_per_night','airbnb_url','map_embed_url','amenities','house_rules','cover_image','gallery','is_featured','status','sort_order','meta_title','meta_description'];
    protected $casts = ['amenities'=>'array','gallery'=>'array','is_featured'=>'boolean','price_per_night'=>'decimal:2'];
    public function scopePublished($query) { return $query->where('status','published'); }
}
