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
        Schema::create('installed_apps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('app_id');
            $table->unsignedBigInteger('user_id'); 
            $table->tinyInteger('is_install')->default(1);
            $table->timestamps();

            // --- Indexing ---
            $table->index('app_id');
            $table->index('user_id');
            // Composite index: Useful if you frequently check "Does user X have app Y installed?"
            $table->index(['user_id', 'app_id']);

            // Foreign Key Constraints (keeps data clean)
            $table->foreign('app_id')->references('id')->on('manage_apps')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installed_apps');
    }
};
