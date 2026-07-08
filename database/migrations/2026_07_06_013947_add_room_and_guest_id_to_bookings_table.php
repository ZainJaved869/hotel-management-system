<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Add columns if they don't exist
            if (!Schema::hasColumn('bookings', 'room_id')) {
                $table->unsignedBigInteger('room_id')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'guest_id')) {
                $table->unsignedBigInteger('guest_id')->nullable();
            }

            // Add foreign keys
            if (!Schema::hasColumn('bookings', 'room_id') || !Schema::hasColumn('bookings', 'guest_id')) {
                // Only add foreign keys if columns are new
                // But we can add them anyway – they will succeed if columns exist.
                $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
                $table->foreign('guest_id')->references('id')->on('guests')->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropForeign(['guest_id']);
            $table->dropColumn(['room_id', 'guest_id']);
        });
    }
};