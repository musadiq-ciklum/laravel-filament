<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Table Names
    protected string $tableName = 'tblpost';
    protected string $categoryTableName = 'tblcategory';
    protected string $userTableName = 'tbluser';

    // Column Names
    protected string $columnPostId = 'PostId';
    protected string $columnCategoryId = 'CategoryId';
    protected string $columnTitle = 'Title';
    protected string $columnSlug = 'Slug';
    protected string $columnContent = 'Content';
    protected string $columnStatus = 'Status';
    protected string $columnPublishedAt = 'PublishedAt';
    protected string $columnCreatedAt = 'CreatedAt';
    protected string $columnCreatedBy = 'CreatedBy';
    protected string $columnUpdatedAt = 'UpdatedAt';
    protected string $columnUpdatedBy = 'UpdatedBy';

    // Key Names
    protected string $uniqueSlugName = 'uq_post_slug';
    protected string $indexStatusPublishedName = 'idx_post_status_published';
    protected string $foreignKeyCategoryName = 'fk_post_category';
    protected string $foreignKeyCreatedByName = 'fk_post_createdby';
    protected string $foreignKeyUpdatedByName = 'fk_post_updatedby';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable($this->tableName)) {
            Schema::create($this->tableName, function (Blueprint $table) {
                $table->increments($this->columnPostId);
                $table->unsignedInteger($this->columnCategoryId)->nullable(false);
                $table->string($this->columnTitle, 255)->nullable(false);
                $table->string($this->columnSlug, 255)->nullable(false);
                $table->longText($this->columnContent)->nullable(false);
                $table->string($this->columnStatus, 16)->default('draft')
                    ->comment('values: draft, published');
                $table->timestamp($this->columnPublishedAt)->nullable();
                $table->timestamp($this->columnCreatedAt)->useCurrent();
                $table->unsignedInteger($this->columnCreatedBy)->nullable();
                $table->timestamp($this->columnUpdatedAt)->useCurrent()->useCurrentOnUpdate();
                $table->unsignedInteger($this->columnUpdatedBy)->nullable();

                $table->unique($this->columnSlug, $this->uniqueSlugName);
                $table->index([$this->columnStatus, $this->columnPublishedAt], $this->indexStatusPublishedName);
                $table->foreign($this->columnCategoryId, $this->foreignKeyCategoryName)
                    ->references($this->columnCategoryId)->on($this->categoryTableName);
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
