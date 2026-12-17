<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('attended_on');
            $table->dateTime('checked_in_at');
            $table->timestamps();

            $table->unique(['member_id', 'attended_on']);
            $table->index('attended_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};