<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leave_request_id')
                ->constrained('leave_requests');
            $table->foreignId('approver_id')
                ->constrained('users');
            $table->integer('stage');
            $table->string('decision');
            $table->string('notes')->nullable();
            $table->dateTime('decided_at')->nullable();
            $table->timestamps();

            $table->unique(['leave_request_id', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approvals');
    }
};