<?php declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

final class ColumnInspection
{
    public function hasColumn(string $table, string $column): bool
    {
        return Schema::hasColumn($table, $column);
    }
}

return new class extends Migration {
    public function up(): void
    {
        Schema::table('verifier_devices', static function (Blueprint $table): void {
            $table->string('label')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('verifier_devices', static function (Blueprint $table): void {
            $table->dropColumn('label');
        });
    }

    public function inspect(ColumnInspection $inspection): bool
    {
        return $inspection->hasColumn('verifier_devices', 'label');
    }
};
