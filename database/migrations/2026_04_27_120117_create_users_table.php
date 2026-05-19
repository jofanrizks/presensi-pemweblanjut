<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('name'); // Sesuai kodingan lu
        $table->string('email')->unique();
        $table->string('password');
        $table->uuid('id_role'); // Tipe UUID
        $table->timestamps();

        // Foreign Key
        $table->foreign('id_role')->references('id')->on('roles')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
