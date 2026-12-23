<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Table Name
    protected string $tableName = 'tblpost';

    // Column Names
    protected string $columnContent = 'Content';
    protected string $columnFeaturedImage = 'FeaturedImage';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable($this->tableName) && !Schema::hasColumn($this->tableName, $this->columnFeaturedImage)) {
            Schema::table($this->tableName, function (Blueprint $table) {
                $table->string($this->columnFeaturedImage)->nullable()->after($this->columnContent)
                    ->comment('Path on the public disk');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn($this->tableName, $this->columnFeaturedImage)) {
            Schema::table($this->tableName, function (Blueprint $table) {
                $table->dropColumn($this->columnFeaturedImage);
            });
        }
    }
};
