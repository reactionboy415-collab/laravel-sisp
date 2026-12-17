<?php

declare(strict_types=1);

namespace Akira\Sisp\Actions;

use Akira\Sisp\Support\SispAmount;

final readonly class GenerateFingerprintAction
{
    public function __construct(private PostAutCode $postAutCode) {}

    public function handle(array $data): string
    {
        $content = $this->buildFingerprintContent($data);

        return base64_encode(hash('sha512', $content, true));
    }

    private function buildFingerprintContent(array $data): string
    {
        $parsedAmount = SispAmount::toThousandths($data['amount']);

        return $this->postAutCode->handle()
            .$this->normalize($data['timeStamp'] ?? '')
            .$this->normalize($parsedAmount)
            .$this->normalize($data['merchantRef'] ?? '')
            .$this->normalize($data['merchantSession'] ?? '')
            .$this->normalize($data['posID'] ?? '')
            .$this->normalize($data['currency'] ?? '')
            .$this->normalize($data['transactionCode'] ?? '')
            .$this->normalize($data['entityCode'] ?? '')
            .$this->normalize($data['referenceNumber'] ?? '');
    }

    private function normalize(mixed $value): string
    { 
        $trimmed = trim((string) ($value ?? ''));

        if ($trimmed === '') {
            return '';
        }

        if (ctype_digit(ltrim($trimmed, '+'))) {
            $normalized = ltrim(ltrim($trimmed, '+'), '0');

            return $normalized === '' ? '0' : $normalized;
        }

        return $trimmed;
    }
}
