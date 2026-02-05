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
        Schema::create('video_view_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('video_id');
            $table->string('ip');
            $table->string('ua_hash');
            $table->timestamp('expires_at');
            $table->unsignedInteger('requests')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_view_sessions');
    }
};
