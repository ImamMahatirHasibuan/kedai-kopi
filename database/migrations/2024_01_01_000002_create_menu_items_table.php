<?php
// database/migrations/2024_01_01_000002_create_menu_items_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('price');
            $table->integer('original_price')->nullable();
            $table->enum('category', ['coffee', 'noncoffee', 'snack', 'dessert']);
            $table->string('image')->nullable(); // stored filename
            $table->string('image_url')->nullable(); // external URL fallback
            $table->decimal('rating', 3, 1)->default(5.0);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('menu_items'); }
};
