<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add profile fields to users table for Flutter mobile app compatibility
        Schema::table('users', function (Blueprint $table) {
            $table->string('position')->nullable()->after('jabatan');    // Flutter: UserModel.position
            $table->string('department')->nullable()->after('position'); // Flutter: UserModel.department
            $table->date('join_date')->nullable()->after('department');  // Flutter: UserModel.join_date
            $table->decimal('rating', 3, 1)->default(5.0)->after('join_date'); // Flutter: UserModel.rating
        });

        // Add emoji & gradient to categories table for Flutter dashboard UI
        Schema::table('categories', function (Blueprint $table) {
            $table->string('emoji')->nullable()->after('icon');       // Flutter: emoji icon display
            $table->string('gradient')->nullable()->after('color');   // Flutter: gradient color name
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['position', 'department', 'join_date', 'rating']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['emoji', 'gradient']);
        });
    }
};
