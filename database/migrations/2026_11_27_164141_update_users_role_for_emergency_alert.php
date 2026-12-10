<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'employee', 'sender', 'recipient') NOT NULL DEFAULT 'recipient'");
            DB::table('users')->where('role', 'admin')->update(['role' => 'sender']);
            DB::table('users')->where('role', 'employee')->update(['role' => 'recipient']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('sender', 'recipient') NOT NULL DEFAULT 'recipient'");
        } else {
            DB::table('users')->where('role', 'admin')->update(['role' => 'sender']);
            DB::table('users')->where('role', 'employee')->update(['role' => 'recipient']);
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('recipient')->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'employee', 'sender', 'recipient') NOT NULL DEFAULT 'employee'");
            DB::table('users')->where('role', 'sender')->update(['role' => 'admin']);
            DB::table('users')->where('role', 'recipient')->update(['role' => 'employee']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'employee') NOT NULL DEFAULT 'employee'");
        } else {
            DB::table('users')->where('role', 'sender')->update(['role' => 'admin']);
            DB::table('users')->where('role', 'recipient')->update(['role' => 'employee']);
        }
    }
};