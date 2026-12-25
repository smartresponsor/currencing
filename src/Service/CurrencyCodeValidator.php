<?php

declare(strict_types=1);

namespace App\Currencing\Service;

use App\Currencing\Exception\CurrencyUnsupportedCodeException;
use App\Currencing\ServiceInterface\CurrencyCodeValidatorInterface;
use App\Currencing\ServiceInterface\CurrencyMetadataProviderInterface;

final class CurrencyCodeValidator implements CurrencyCodeValidatorInterface
{
    public function __construct(private readonly CurrencyMetadataProviderInterface $currencyMetadataProvider)
    {
    }

    public function supports(string $currencyCode): bool
    {
        return in_array($this->canonical($currencyCode), $this->currencyMetadataProvider->knownCodes(), true);
    }

    public function assertSupported(string $currencyCode): void
    {
        $code = $this->canonical($currencyCode);
        if (!in_array($code, $this->currencyMetadataProvider->knownCodes(), true)) {
            throw CurrencyUnsupportedCodeException::forCode($code);
        }
    }

    private function canonical(string $currencyCode): string
    {
        return strtoupper(trim($currencyCode));
    }
}
