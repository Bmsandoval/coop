<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('platform_id');
            $table->text('text');
            $table->unsignedBigInteger('sync_version')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'platform_id']);
            $table->index(['user_id', 'sync_version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
