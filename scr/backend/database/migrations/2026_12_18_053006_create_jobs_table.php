<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('job_posts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('company_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->string('job_type')->default('internship');
        $table->string('location');
        $table->string('salary')->default('Thỏa thuận');
        $table->date('deadline')->nullable();
        $table->text('description');
        $table->timestamps();
    });
}
};