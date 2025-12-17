<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Note: Uses raw statement because changing auto-increment via Blueprint/change()
     * can be inconsistent across MySQL versions.
     */
    public function up()
    {
        // Adjust the column definition to be an auto-increment integer primary key.
        // Ensure you have a DB backup before running this migration.
        DB::statement("ALTER TABLE `kategori` MODIFY `idkategori` INT NOT NULL AUTO_INCREMENT PRIMARY KEY;");
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Revert to an integer primary key without auto-increment (if needed).
        // WARNING: Running down may fail if there are FK constraints depending on the column.
        DB::statement("ALTER TABLE `kategori` MODIFY `idkategori` INT NOT NULL PRIMARY KEY;");
    }
};
