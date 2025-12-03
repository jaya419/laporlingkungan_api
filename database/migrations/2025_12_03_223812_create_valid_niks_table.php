<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('valid_niks')) {
            Schema::create('valid_niks', function (Blueprint $table) {
                $table->id();
                $table->string('nik', 16)->unique();
                $table->string('full_name', 100);
                $table->unsignedBigInteger('added_by')->nullable();
                $table->timestamps();
                
                $table->foreign('added_by')->references('id')->on('admins')->onDelete('set null');
                $table->index('nik');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('valid_niks');
    }
};