<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('artists', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);
            $table->integer('age');
            $table->enum('gender', ['male', 'female', 'other']);

            $table->string('qualification', 150);
            $table->string('specialization', 150)->nullable();

            $table->text('experience')->nullable();

            $table->string('contact', 20);
            $table->text('address')->nullable();

            $table->set('certification', ['TTB','SDC','Others'])->nullable();

            $table->enum('current_status', ['own_business', 'employee', 'other']);

            $table->string('cv_path', 255)->nullable();
            $table->string('profile_photo_path', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artists');
    }
};