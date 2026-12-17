<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('employe'));
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('sku')->nullable()->unique();
            $t->decimal('buy_price', 12, 2)->default(0); $t->decimal('price', 12, 2);
            $t->integer('stock')->default(0); $t->integer('alert_threshold')->default(5); $t->timestamps();
        });
        Schema::create('clients', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('phone')->nullable();
            $t->string('email')->nullable(); $t->string('address')->nullable(); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('number')->unique();
            $t->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->string('payment'); $t->decimal('discount', 5, 2)->default(0);
            $t->decimal('total', 12, 2)->default(0); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->integer('qty'); $t->decimal('price', 12, 2); $t->decimal('cost', 12, 2);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('order_items'); Schema::dropIfExists('orders');
        Schema::dropIfExists('clients'); Schema::dropIfExists('products');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
