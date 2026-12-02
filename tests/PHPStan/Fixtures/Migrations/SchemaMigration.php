<?php declare(strict_types=1);

namespace LaraStrict\ConventionsTests\PHPStan\Fixtures\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Builder;

abstract class SchemaMigration extends Migration
{
    protected Builder $schema;
    protected ?Builder $optionalSchema;
}
