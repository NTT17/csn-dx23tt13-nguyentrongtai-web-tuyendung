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
    Schema::create('applications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('job_post_id')->constrained('job_posts')->cascadeOnDelete();
        $table->string('student_name');
        $table->string('student_email');
        $table->string('student_phone');
        $table->string('cv_path'); // Đường dẫn lưu file CV PDF
        $table->text('cover_letter')->nullable();
        $table->string('status')->default('pending'); // pending, reviewed, interviewed, rejected
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
