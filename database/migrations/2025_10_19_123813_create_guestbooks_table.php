<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guestbooks', function (Blueprint $table) {
            $table->id();                       // primary key
            $table->string('name');             // nama pengunjung
            $table->string('email')->nullable(); // email opsional
            $table->text('message');            // pesan tamu
            $table->timestamps();               // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guestbooks');
    }
};