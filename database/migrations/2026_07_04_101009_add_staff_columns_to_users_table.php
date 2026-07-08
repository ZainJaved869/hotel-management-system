<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->date('hire_date')->nullable()->after('address');
            $table->decimal('salary', 10, 2)->nullable()->after('hire_date');
            $table->string('position')->nullable()->after('salary'); // job title
        });
    }
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'hire_date', 'salary', 'position']);
        });
    }
};