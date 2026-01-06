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
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('title');        // Име на курса
        $table->date('start_date');     // Дата на провеждане
        $table->integer('duration');    // Времетраене (примерно цяло число за часове)
        $table->string('image_path')->nullable(); // Път към качения файл/снимка

        // Връзки (Foreign Keys)
        // constrained() създава връзката автоматично
        // cascadeOnDelete() означава: ако изтриеш преподавател, курсовете му също се трият (за да не гърми базата)
        $table->foreignId('instructor_id')->constrained()->cascadeOnDelete();
        $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
        $table->foreignId('location_id')->constrained()->cascadeOnDelete();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
