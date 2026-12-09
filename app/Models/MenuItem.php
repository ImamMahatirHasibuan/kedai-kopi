<?php
// app/Models/MenuItem.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'name','description','price','original_price','category',
        'image','image_url','rating','is_available','is_featured','sort_order'
    ];

    protected $casts = ['is_available'=>'boolean','is_featured'=>'boolean'];

    // Always return a working image URL
    public function getImageUrlAttribute($value): string
    {
        if ($this->image && file_exists(public_path('uploads/menu/'.$this->image))) {
            return asset('uploads/menu/'.$this->image);
        }
        return $value ?: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400&q=80';
    }

    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function cartItems()  { return $this->hasMany(CartItem::class); }

    public function scopeAvailable($q)   { return $q->where('is_available', true); }
    public function scopeFeatured($q)    { return $q->where('is_featured', true); }
    public function scopeCategory($q, $cat) { return $q->where('category', $cat); }
}
