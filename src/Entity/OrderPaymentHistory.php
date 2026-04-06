<?php

namespace App\Entity;

use DateTime;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use App\Enum\Order\InvoiceStatusEnum;
use App\Repository\OrderPaymentHistoryRepository;

#[ORM\Entity(repositoryClass: OrderPaymentHistoryRepository::class)]
class OrderPaymentHistory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'uid', type: 'uuid', nullable: false, unique: true)]
    private ?Uuid $uid = null;

    #[ORM\OneToOne(inversedBy: 'orders', targetEntity: Order::class)]
    #[ORM\JoinColumn(name: 'order_id', referencedColumnName: 'uid', nullable: false)]
    private ?Order $order = null;

    #[ORM\Column(name: 'invoice_id', type: 'uuid', nullable: false, unique: true)]
    private ?Uuid $invoiceId = null;

    #[ORM\Column(name: 'invoice_status', type: 'string', length: 255, enumType: InvoiceStatusEnum::class)]
    private ?string $invoiceStatus = null;

    #[ORM\OneToOne(inversedBy: 'payment_methods', targetEntity: PaymentMethod::class)]
    #[ORM\JoinColumn(name: 'payment_method_id', referencedColumnName: 'uid', nullable: false)]
    private ?PaymentMethod $paymentMethod = null;

    #[ORM\OneToOne(inversedBy: 'bank_accounts', targetEntity: BankAccount::class)]
    #[ORM\JoinColumn(name: 'bank_account_id', referencedColumnName: 'uid', nullable: false)]
    private ?BankAccount $bankAccount = null;

    #[ORM\OneToOne(inversedBy: 'ewallet_accounts', targetEntity: EWalletAccount::class)]
    #[ORM\JoinColumn(name: 'ewallet_account_id', referencedColumnName: 'uid', nullable: false)]
    private ?EWalletAccount $ewalletAccount = null;

    #[ORM\Column(name: 'is_refund', type: 'boolean', nullable: true, options: ['default' => false])]
    private ?bool $isRefund = false;

    #[ORM\Column(name: 'paid', type: Types::DECIMAL, precision: 10, scale: 2, nullable: true, options: ['default' => 0])]
    private ?string $paid = null;

    #[ORM\Column(name: 'paid_at', type: 'datetimetz', nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?DateTime $paidAt = NULL;

    #[ORM\Column(name: 'created_at', type: 'datetimetz', nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?DateTime $createdAt = NULL;

    #[ORM\Column(name: 'updated_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $updatedAt = NULL;

    #[ORM\Column(name: 'deleted_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $deletedAt = NULL;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUid(): ?Uuid
    {
        return $this->uid;
    }

    public function setUid(Uuid $uid): static
    {
        $this->uid = $uid;

        return $this;
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function setOrder(Order $order): static
    {
        $this->order = $order;

        return $this;
    }

    public function getInvoiceId(): ?Uuid
    {
        return $this->invoiceId;
    }

    public function setInvoiceId(Uuid $invoiceId): static
    {
        $this->invoiceId = $invoiceId;

        return $this;
    }

    public function getInvoiceStatus(): ?string
    {
        return $this->invoiceStatus;
    }

    public function setInvoiceStatus(string $invoiceStatus): static
    {
        $this->invoiceStatus = $invoiceStatus;

        return $this;
    }

    public function isRefund(): ?bool
    {
        return $this->isRefund;
    }

    public function setIsRefund(bool $isRefund): static
    {
        $this->isRefund = $isRefund;

        return $this;
    }

    public function getPaid(): ?string
    {
        return $this->paid;
    }

    public function setPaid(string $paid): static
    {
        $this->paid = $paid;

        return $this;
    }

    public function getPaidAt(): ?\DateTime
    {
        return $this->paidAt;
    }

    public function setPaidAt(\DateTime $paidAt): static
    {
        $this->paidAt = $paidAt;

        return $this;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTime $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?DateTime $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getDeletedAt(): ?DateTime
    {
        return $this->deletedAt;
    }

    public function setDeletedAt(?DateTime $deletedAt): static
    {
        $this->deletedAt = $deletedAt;

        return $this;
    }
}
