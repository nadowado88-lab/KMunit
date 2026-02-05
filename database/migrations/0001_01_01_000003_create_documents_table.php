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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('filename'); // Unique stored filename
            $table->string('original_name'); // Original filename uploaded by user
            $table->string('file_path'); // Path to stored file
            $table->bigInteger('file_size')->default(0); // File size in bytes
            $table->string('mime_type')->nullable(); // MIME type
            $table->timestamps();
            $table->softDeletes(); // For soft delete functionality
            
            // Indexes for performance
            $table->index('user_id');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
