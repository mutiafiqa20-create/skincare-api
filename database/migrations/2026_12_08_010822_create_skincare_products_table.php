
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skincare_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')
                  ->constrained('brands')
                  ->cascadeOnDelete();
            $table->string('name');
            $table->string('product_type');
            $table->string('skin_type');
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skincare_products');
    }
};
