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
        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->text('staff_notes')->nullable();
            $table->unsignedBigInteger('updated_by_staff')->nullable();
            $table->timestamp('status_updated_at')->nullable();
            
            // Add foreign key constraint
            $table->foreign('updated_by_staff')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['updated_by_staff']);
            $table->dropColumn([
                'cancelled_at',
                'cancellation_reason', 
                'staff_notes',
                'updated_by_staff',
                'status_updated_at'
            ]);
        });
    }
};