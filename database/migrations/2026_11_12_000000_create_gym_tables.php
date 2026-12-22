<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gym_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('owner')->nullable();
            $table->date('opened_on')->nullable();
            $table->unsignedInteger('staff_count')->nullable();
            $table->text('services')->nullable();
            $table->json('interview_answers')->nullable();
            $table->timestamps();
        });

        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 25);
            $table->string('email')->nullable();
            $table->date('joined_on');
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedSmallInteger('duration_days');
            $table->unsignedInteger('price');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('request_id')->unique();
            $table->foreignId('member_id')->constrained()->restrictOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('package_name');
            $table->unsignedInteger('amount');
            $table->string('method', 20);
            $table->date('paid_on')->index();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->index(['member_id', 'ends_on']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('members');
        Schema::dropIfExists('gym_profiles');
    }
};
