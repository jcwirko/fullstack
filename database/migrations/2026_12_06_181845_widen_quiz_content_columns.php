<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table): void {
            $table->longText('text')->change();
            $table->longText('explanation')->change();
        });
        Schema::table('options', function (Blueprint $table): void {
            $table->longText('text')->change();
        });
    }

    public function down(): void
    {
        /** Keep the wider columns to avoid truncating content on rollback. */
    }
};
