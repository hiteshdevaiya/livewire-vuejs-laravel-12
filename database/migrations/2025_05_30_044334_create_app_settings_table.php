<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_label');
            $table->string('app_type');
            $table->string('app_version');
            $table->integer('force_updates')->default(0);
            $table->boolean('maintenance_mode')->default(0);
            $table->timestamps();
        });

        Schema::create('app_variables', function (Blueprint $table) {
            $table->id();
            $table->string('key')->nullable();
            $table->string('title');
            $table->string('value');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('app_menu_links', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->enum('for', ['user'])->default('user');
            $table->enum('type', ['ckeditor', 'normal', 'file'])->default('ckeditor');
            $table->string('title');
            $table->longText('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('app_variables');
        Schema::dropIfExists('app_menu_links');
    }
};
