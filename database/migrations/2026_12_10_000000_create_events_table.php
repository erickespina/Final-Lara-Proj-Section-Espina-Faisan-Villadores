<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('event_name');
            $table->text('description')->nullable();
            $table->string('venue');
            $table->date('event_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('max_participants');
            $table->string('status', 20)->default('upcoming')->index();
            $table->timestamps();
            $table->index(['event_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
