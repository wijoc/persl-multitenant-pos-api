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
    private ?Uuid $invoice_id = null;

    #[ORM\Column(name: 'invoice_status', type: 'string', length: 255, enumType: InvoiceStatusEnum::class)]
    private ?string $invoice_status = null;

    #[ORM\OneToOne(inversedBy: 'payment_methods', targetEntity: PaymentMethod::class)]
    #[ORM\JoinColumn(name: 'payment_method_id', referencedColumnName: 'uid', nullable: false)]
    private ?PaymentMethod $payment_method = null;

    #[ORM\OneToOne(inversedBy: 'bank_accounts', targetEntity: BankAccount::class)]
    #[ORM\JoinColumn(name: 'bank_account_id', referencedColumnName: 'uid', nullable: false)]
    private ?BankAccount $bank_account = null;

    #[ORM\OneToOne(inversedBy: 'ewallet_accounts', targetEntity: EWalletAccount::class)]
    #[ORM\JoinColumn(name: 'ewallet_account_id', referencedColumnName: 'uid', nullable: false)]
    private ?EWalletAccount $ewallet_account = null;

    #[ORM\Column(name: 'is_refund', type: 'boolean', nullable: true, options: ['default' => false])]
    private ?bool $is_refund = false;

    #[ORM\Column(name: 'paid', type: Types::DECIMAL, precision: 10, scale: 2, nullable: true, options: ['default' => 0])]
    private ?string $paid = null;

    #[ORM\Column(name: 'paid_at', type: 'datetimetz', nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?DateTime $paid_at = NULL;

    #[ORM\Column(name: 'created_at', type: 'datetimetz', nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?DateTime $created_at = NULL;

    #[ORM\Column(name: 'updated_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $updated_at = NULL;

    #[ORM\Column(name: 'is_deleted', type: 'boolean', nullable: true, options: ['default' => false])]
    private ?Bool $is_deleted = false;

    #[ORM\Column(name: 'deleted_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $deleted_at = NULL;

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
        return $this->invoice_id;
    }

    public function setInvoiceId(Uuid $invoiceId): static
    {
        $this->invoice_id = $invoiceId;

        return $this;
    }

    public function getInvoiceStatus(): ?string
    {
        return $this->invoice_status;
    }

    public function setInvoiceStatus(string $invoiceStatus): static
    {
        $this->invoice_status = $invoiceStatus;

        return $this;
    }

    public function isRefund(): ?bool
    {
        return $this->is_refund;
    }

    public function setIsRefund(bool $isRefund): static
    {
        $this->is_refund = $isRefund;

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
        return $this->paid_at;
    }

    public function setPaidAt(\DateTime $paidAt): static
    {
        $this->paid_at = $paidAt;

        return $this;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->created_at;
    }

    public function setCreatedAt(DateTime $createdAt): static
    {
        $this->created_at = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(?DateTime $updatedAt): static
    {
        $this->updated_at = $updatedAt;

        return $this;
    }

    public function getIsDeleted(): ?Bool
    {
        return $this->is_deleted;
    }

    public function setIsDeleted(Bool $isDeleted): static
    {
        $this->is_deleted = $isDeleted;

        return $this;
    }

    public function getDeletedAt(): ?DateTime
    {
        return $this->deleted_at;
    }

    public function setDeletedAt(?DateTime $deletedAt): static
    {
        $this->deleted_at = $deletedAt;

        return $this;
    }
}
