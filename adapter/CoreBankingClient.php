<?php

declare(strict_types=1);

/** Talks to the SwiftLedger core banking system (stubbed for training). */
final class CoreBankingClient
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getBalance(string $accountNumber): int
    {
        // Stub: a real client would call the core system here.
        return 15_000_000;
    }

    public function postTransfer(string $from, string $to, int $amountKobo, string $reference): string
    {
        // Stub: returns the core system's reference.
        return 'CORE-' . $reference;
    }
}
