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
        Schema::table('books', function (Blueprint $table) {
            $table->string('buku_seo')->nullable()->unique()->after('judul');
        });

        foreach (DB::table('books')->get() as $buku) {
            DB::table('books')->where('id', $buku->id)
                ->update(['buku_seo' => Str::slug($buku->judul) . '-' . $buku->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique(['buku_seo']);
            $table->dropColumn('buku_seo');
        });
    }
};
