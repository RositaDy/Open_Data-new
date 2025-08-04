<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmailToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Periksa apakah kolom 'email' sudah ada dan apakah unik
            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email')->unique()->after('id');
            } else {
                // Untuk driver yang tidak mendukung `change`, Anda mungkin perlu solusi lain
                $table->dropUnique(['email']);
                $table->unique('email');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });
    }
}
