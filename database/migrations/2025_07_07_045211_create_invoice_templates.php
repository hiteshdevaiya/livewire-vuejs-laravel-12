<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoice_templates', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['order'])->nullable();
            $table->string('name');
            $table->enum('support_fee_type', ['fixed', 'percentage'])->default('fixed');
            $table->decimal('support_fee_value', 10, 2);
            $table->json('canvas_data')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_templates');
    }
};
