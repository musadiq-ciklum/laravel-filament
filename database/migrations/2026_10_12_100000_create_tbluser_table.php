<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Table Name
    protected string $tableName = 'tbluser';

    // Column Names
    protected string $columnUserId = 'UserId';
    protected string $columnUsername = 'Username';
    protected string $columnUserEmail = 'UserEmail';
    protected string $columnUserPwd = 'UserPwd';

    // Key Names
    protected string $uniqueUserEmailName = 'uq_user_useremail';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable($this->tableName)) {
            Schema::create($this->tableName, function (Blueprint $table) {
                $table->increments($this->columnUserId);
                $table->string($this->columnUsername)->nullable(false);
                $table->string($this->columnUserEmail)->nullable(false);
                $table->string($this->columnUserPwd)->nullable(false);
                $table->boolean('is_admin')->default(0);
                $table->timestamp('email_verified_at')->nullable();
                $table->rememberToken();
                $table->string('avatar_url')->nullable();
                $table->timestamps();

                $table->unique($this->columnUserEmail, $this->uniqueUserEmailName);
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
