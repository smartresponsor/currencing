<?php

declare(strict_types=1);

namespace App\Currencing\Tests\Service;

use App\Currencing\Exception\CurrencyUnsupportedCodeException;
use App\Currencing\Service\CurrencyCodeValidator;
use App\Currencing\ServiceInterface\CurrencyMetadataProviderInterface;
use PHPUnit\Framework\TestCase;

final class CurrencyCodeValidatorTest extends TestCase
{
    public function testTrimmedCodeUsesTheSameCatalogEntryAsTheCanonicalCode(): void
    {
        $validator = new CurrencyCodeValidator(new class implements CurrencyMetadataProviderInterface {
            public function metadataFor(string $code, ?string $locale = null): array
            {
                return [
                    'code' => $code,
                    'numericCode' => null,
                    'minorUnit' => 0,
                    'symbol' => null,
                    'displayName' => null,
                ];
            }

            public function knownCodes(): array
            {
                return ['JPY', 'USD'];
            }
        });

        self::assertTrue($validator->supports(' jpy '));
        self::assertTrue($validator->supports('usd'));
        self::assertFalse($validator->supports('US'));

        try {
            $validator->assertSupported(' eur ');
            self::fail('An unknown currency must be rejected.');
        } catch (CurrencyUnsupportedCodeException $exception) {
            self::assertSame('Unsupported currency code: "EUR".', $exception->getMessage());
        }
    }
}
