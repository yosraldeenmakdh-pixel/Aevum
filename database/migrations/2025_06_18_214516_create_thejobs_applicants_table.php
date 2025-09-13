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
        Schema::create('thejobs_applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('thejobs') ;
            $table->foreignId('freelancer_id')->constrained('freelancers') ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs_applicants');
    }
};
