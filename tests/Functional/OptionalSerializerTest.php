<?php

declare(strict_types=1);

namespace SpomkyLabs\CborBundle\Tests\Functional;

use function dirname;
use function escapeshellarg;
use function exec;
use function implode;
use const JSON_THROW_ON_ERROR;
use const PHP_BINARY;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SpomkyLabs\CborBundle\CBORDecoder;

/**
 * symfony/serializer is optional: an application that does not install it, as 3.1 allowed, still gets a container
 * with the decoder, and no Serializer encoder.
 *
 * @internal
 */
final class OptionalSerializerTest extends TestCase
{
    #[Test]
    public function theBundleCompilesWithoutTheSerializer(): void
    {
        // Given
        $script = dirname(__DIR__) . '/Fixtures/Scripts/compile-without-serializer.php';

        // When
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($script) . ' 2>&1', $output, $exitCode);

        // Then
        static::assertSame(0, $exitCode, implode("\n", $output));
        static::assertSame(
            json_encode([
                'serializer' => false,
                'encoder' => false,
                'decoder' => CBORDecoder::class,
            ], JSON_THROW_ON_ERROR),
            implode("\n", $output)
        );
    }
}
