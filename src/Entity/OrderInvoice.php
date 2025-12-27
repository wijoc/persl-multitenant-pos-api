<?php

namespace App\Entity;

use App\Repository\OrderInvoiceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: OrderInvoiceRepository::class)]
class OrderInvoice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'uuid')]
    private ?Uuid $uuid = null;

    #[ORM\Column(type: 'uuid')]
    private ?Uuid $order_id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $invoiced_price = null;

    #[ORM\Column]
    private ?\DateTime $due_date = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUuid(): ?Uuid
    {
        return $this->uuid;
    }

    public function setUuid(Uuid $uuid): static
    {
        $this->uuid = $uuid;

        return $this;
    }

    public function getOrderId(): ?Uuid
    {
        return $this->order_id;
    }

    public function setOrderId(Uuid $order_id): static
    {
        $this->order_id = $order_id;

        return $this;
    }

    public function getInvoicedPrice(): ?string
    {
        return $this->invoiced_price;
    }

    public function setInvoicedPrice(string $invoiced_price): static
    {
        $this->invoiced_price = $invoiced_price;

        return $this;
    }

    public function getDueDate(): ?\DateTime
    {
        return $this->due_date;
    }

    public function setDueDate(\DateTime $due_date): static
    {
        $this->due_date = $due_date;

        return $this;
    }
}
