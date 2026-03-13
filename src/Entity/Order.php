<?php
namespace App\Entity;

class Order {
    private ?int $id = null;
    private string $clientName;
    private \DateTime $createdAt;
    private float $totalPrice;
    private array $items = [];

    public function __construct(string $clientName, float $totalPrice, ?\DateTime $createdAt = null) {
        $this->clientName = $clientName;
        $this->totalPrice = $totalPrice;
        $this->createdAt = $createdAt ?? new \DateTime();
    }

    public function getId(): ?int { return $this->id; }
    public function getClientName(): string { return $this->clientName; }
    public function getTotalPrice(): float { return $this->totalPrice; }
    public function getCreatedAt(): \DateTime { return $this->createdAt; }

    public function setId(int $id): void { $this->id = $id; }
}