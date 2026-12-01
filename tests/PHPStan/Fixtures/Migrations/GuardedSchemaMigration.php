<?php declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema as DatabaseSchema;
use LaraStrict\ConventionsTests\PHPStan\Fixtures\Migrations\SchemaMigration;

return new class extends SchemaMigration {
    public function up(): void
    {
        $this->schema->table('verifier_devices', function (Blueprint $table): void {
            if (! $this->schema->hasColumn($table->getTable(), 'active_public_key_fingerprint')) {
                $table->string('active_public_key_fingerprint')->nullable();
            }
        });

        DatabaseSchema::whenTableDoesntHaveColumn('verifier_devices', 'label', static function (Blueprint $table): void {
            $table->string('label')->nullable();
        });
    }

    public function down(): void
    {
        DatabaseSchema::connection('tenant')->hasIndex('verifier_devices', ['label']);
        $this->optionalSchema?->hasTable('verifier_devices');
    }
};
