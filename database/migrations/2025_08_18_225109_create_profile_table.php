<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profile', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('job_title');
            $table->string('upload_img')->nullable();
            $table->text('bio')->nullable();
            $table->string('gmail_icon')->nullable();
            $table->string('github_icon')->nullable();
            $table->integer('year_experience')->nullable();
            $table->integer('technical_skills')->nullable();
            $table->integer('complete_projects')->nullable();
            $table->integer('satisfy_client')->nullable();
            $table->string('cv_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('profile');
    }
};
