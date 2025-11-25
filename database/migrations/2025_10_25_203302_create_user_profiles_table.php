<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nik', 16)->unique();
            $table->string('full_name');
            $table->text('address');
            $table->enum('gender', ['Laki-laki', 'Perempuan']);
            $table->string('phone_number', 15)->unique();
            $table->string('photo')->nullable();
            $table->timestamps();
            
            $table->index(['user_id']);
            $table->index(['nik']);
            $table->index(['phone_number']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_profiles');
    }
};