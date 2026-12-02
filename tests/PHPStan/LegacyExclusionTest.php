<?php declare(strict_types=1);

namespace LaraStrict\ConventionsTests\PHPStan;

use Illuminate\Filesystem\Filesystem;
use PHPUnit\Framework\TestCase;
use Random\Randomizer;
use Symfony\Component\Process\Process;

final class LegacyExclusionTest extends TestCase
{
    public function testLegacyExclusionsApplyOnlyToLaraStrictDiagnostics(): void
    {
        $root = dirname(__DIR__, 2);
        $directory = sys_get_temp_dir() . '/larastrict-legacy-' . bin2hex((new Randomizer())->getBytes(8));
        $files = [
            'Classes/Actions/LegacyAction.php' => '<?php namespace App\\Classes\\Actions; final class LegacyAction { public function __construct(public readonly string $token) { missingLegacyFunction(); } }',
            'Classes/Orders/Actions/NestedAction.php' => '<?php namespace App\\Classes\\Orders\\Actions; final class NestedAction {}',
            'ClassesExtra/Actions/CurrentAction.php' => '<?php namespace App\\ClassesExtra\\Actions; final class CurrentAction {}',
            'views/legacy/page.blade.php' => '{{ $data["name"] }}',
            'views/legacyExtra/page.blade.php' => '{{ $data["name"] }}',
        ];

        try {
            foreach ($files as $file => $source) {
                mkdir(dirname($directory . '/' . $file), recursive: true);
                file_put_contents($directory . '/' . $file, $source);
            }

            foreach ([false, true] as $excludeLegacy) {
                $configuration = "includes:\n    - " . $root . "/extension.neon\nparameters:\n    level: max\n    tmpDir: " . $directory . "/cache\n    bootstrapFiles:\n        - " . $directory . "/Classes/Actions/LegacyAction.php\n";

                if ($excludeLegacy) {
                    $configuration .= "services:\n    larastrict.legacyExclusion:\n        arguments:\n            excludedNamespaces: ['App\\Classes']\n            excludedPaths: [" . $directory . "/views/legacy/]\n";
                }

                file_put_contents($directory . '/phpstan.neon', $configuration);
                $paths = array_map(static fn (string $file): string => $directory . '/' . $file, array_keys($files));
                $process = new Process([PHP_BINARY, $root . '/vendor/bin/phpstan', 'analyse', '-c', $directory . '/phpstan.neon', '--no-progress', '--error-format=json', ...$paths], $root);
                $process->setTimeout(60);
                $process->run();
                self::assertSame(1, $process->getExitCode(), $process->getErrorOutput());
                self::assertJson($process->getOutput(), $process->getErrorOutput());
                $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
                self::assertIsArray($result);
                $fileErrors = $result['files'];
                self::assertIsArray($fileErrors);

                $legacyIdentifiers = $this->identifiers($fileErrors[$directory . '/Classes/Actions/LegacyAction.php']);
                self::assertContains('function.notFound', $legacyIdentifiers);
                self::assertSame($excludeLegacy === false, in_array('larstrict.usableInContainer', $legacyIdentifiers, true));
                self::assertSame($excludeLegacy === false, in_array('larastrict.architecture.executeMethod', $legacyIdentifiers, true));
                self::assertSame($excludeLegacy === false, isset($fileErrors[$directory . '/Classes/Orders/Actions/NestedAction.php']));
                self::assertSame($excludeLegacy === false, isset($fileErrors[$directory . '/views/legacy/page.blade.php']));
                self::assertContains('larastrict.architecture.executeMethod', $this->identifiers($fileErrors[$directory . '/ClassesExtra/Actions/CurrentAction.php']));
                self::assertContains('larastrict.views.arrayAccess', $this->identifiers($fileErrors[$directory . '/views/legacyExtra/page.blade.php']));
            }
        } finally {
            (new Filesystem())->deleteDirectory($directory);
        }
    }

    /**
     * @return array<array-key, mixed>
     */
    private function identifiers(mixed $file): array
    {
        self::assertIsArray($file);
        $messages = $file['messages'];
        self::assertIsArray($messages);

        return array_column($messages, 'identifier');
    }
}
