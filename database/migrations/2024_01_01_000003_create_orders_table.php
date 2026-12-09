<?php
// database/migrations/2024_01_01_000003_create_orders_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // KK-20240101-001
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name')->nullable();
            $table->integer('table_number');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending','processing','ready','completed','cancelled'])->default('pending');
            $table->enum('payment_method', ['ewallet','bank_transfer','credit_card','cash'])->nullable();
            $table->enum('payment_status', ['unpaid','paid','refunded'])->default('unpaid');
            $table->integer('subtotal')->default(0);
            $table->integer('tax')->default(0);
            $table->integer('total')->default(0);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
            $table->string('item_name'); // snapshot name at time of order
            $table->integer('item_price'); // snapshot price
            $table->integer('quantity');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
