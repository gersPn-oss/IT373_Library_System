<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->text('description')->nullable();
            $table->unsignedInteger('total_copies')->default(1);
            $table->string('shelf_location', 32)->nullable();
            $table->string('condition')->default('good');
        });

        DB::table('books')->update([
            'total_copies' => DB::raw('available_copies'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['description', 'total_copies', 'shelf_location', 'condition']);
        });
    }
};
