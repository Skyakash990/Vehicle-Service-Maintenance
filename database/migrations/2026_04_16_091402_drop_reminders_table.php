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
        //
        Schema::dropIfExists('reminders');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::create('reminders',function(Blueprint $table){
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('vehicle_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('type',['service','insurance','rc','custom']);
            $table->string('title');
            $table->text('message');
            $table->dateTime('reminder_date');
            $table->enum('status',['pending','sent','done'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();   
        });
    }
};
