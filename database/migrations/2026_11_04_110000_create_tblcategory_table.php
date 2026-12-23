<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Table Names
    protected string $tableName = 'tblcategory';
    protected string $userTableName = 'tbluser';

    // Column Names
    protected string $columnCategoryId = 'CategoryId';
    protected string $columnName = 'Name';
    protected string $columnSlug = 'Slug';
    protected string $columnDescription = 'Description';
    protected string $columnCreatedAt = 'CreatedAt';
    protected string $columnCreatedBy = 'CreatedBy';
    protected string $columnUpdatedAt = 'UpdatedAt';
    protected string $columnUpdatedBy = 'UpdatedBy';

    // Key Names
    protected string $uniqueNameName = 'uq_category_name';
    protected string $uniqueSlugName = 'uq_category_slug';
    protected string $foreignKeyCreatedByName = 'fk_category_createdby';
    protected string $foreignKeyUpdatedByName = 'fk_category_updatedby';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable($this->tableName)) {
            Schema::create($this->tableName, function (Blueprint $table) {
                $table->increments($this->columnCategoryId);
                $table->string($this->columnName, 128)->nullable(false);
                $table->string($this->columnSlug, 160)->nullable(false);
                $table->string($this->columnDescription, 255)->nullable();
                $table->timestamp($this->columnCreatedAt)->useCurrent();
                $table->unsignedInteger($this->columnCreatedBy)->nullable();
                $table->timestamp($this->columnUpdatedAt)->useCurrent()->useCurrentOnUpdate();
                $table->unsignedInteger($this->columnUpdatedBy)->nullable();

                $table->unique($this->columnName, $this->uniqueNameName);
                $table->unique($this->columnSlug, $this->uniqueSlugName);
                $table->foreign($this->columnCreatedBy, $this->foreignKeyCreatedByName)
                    ->references('UserId')->on($this->userTableName)->onDelete('set null');
                $table->foreign($this->columnUpdatedBy, $this->foreignKeyUpdatedByName)
                    ->references('UserId')->on($this->userTableName)->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable($this->tableName)) {
            Schema::dropIfExists($this->tableName);
        }
    }
};
