<?php
// app/Models/Order.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number','user_id','customer_name','table_number','notes',
        'status','payment_method','payment_status','subtotal','tax','total','paid_at'
    ];
    protected $casts = ['paid_at'=>'datetime'];

    public function user()       { return $this->belongsTo(User::class); }
    public function items()      { return $this->hasMany(OrderItem::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    // Auto-generate order number
    public static function generateNumber(): string
    {
        $date   = now()->format('Ymd');
        $last   = static::whereDate('created_at', today())->count() + 1;
        return 'KK-'.$date.'-'.str_pad($last, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'    => '<span style="background:#FEF3C7;color:#92400E;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Menunggu</span>',
            'processing' => '<span style="background:#DBEAFE;color:#1E40AF;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Diproses</span>',
            'ready'      => '<span style="background:#D1FAE5;color:#065F46;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Siap</span>',
            'completed'  => '<span style="background:#E0E7FF;color:#3730A3;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Selesai</span>',
            'cancelled'  => '<span style="background:#FEE2E2;color:#991B1B;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Dibatal</span>',
            default      => $this->status,
        };
    }
}
