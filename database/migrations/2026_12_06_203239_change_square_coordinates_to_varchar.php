<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE squares
            ALTER COLUMN letter TYPE VARCHAR(1)
            USING TRIM(letter)::VARCHAR(1)
        ");

        DB::statement("
            ALTER TABLE squares
            ALTER COLUMN digit TYPE VARCHAR(1)
            USING TRIM(digit)::VARCHAR(1)
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE squares
            ALTER COLUMN letter TYPE CHAR(1)
            USING letter::CHAR(1)
        ");

        DB::statement("
            ALTER TABLE squares
            ALTER COLUMN digit TYPE CHAR(1)
            USING digit::CHAR(1)
        ");
    }
};
