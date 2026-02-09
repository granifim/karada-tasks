<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title');
            $table->longText('description')->nullable();
            $table->enum('status', ['new', 'in_progress', 'done', 'archived'])->default('new');
            $table->unsignedTinyInteger('priority');
            $table->date('due_date')->nullable();
            $table->string('karada_project');
            $table->string('karada_test_label')->default('KARADA_FULLSTACK_TEST');
            $table->unsignedInteger('importance_score');
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
