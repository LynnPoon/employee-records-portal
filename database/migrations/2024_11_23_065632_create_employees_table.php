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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 150)->unique();
            $table->string('position', 100);
            $table->bigInteger('department_id')->unsigned();
            $table->string('employment_type', 50)->default('Full-Time'); // e.g. Full-Time, Part-Time
            $table->string('contract_type', 50)->default('Permanent'); // e.g. Permanent, Contract, Intern
            $table->string('status', 50)->default('Active'); // e.g. Active, On-board, Terminated
            $table->date('date_of_birth')->nullable();
            $table->date('date_of_employment');
            $table->decimal('salary', 10, 2);
            $table->string('phone', 20)->nullable(); // Renamed from phone_num to phone as requested
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Kept user_id from previously but made nullable
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
