<?php

namespace App\Entity;

use DateTime;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use App\Enum\Order\OrderStatusEnum;
use App\Enum\Order\PaymentStatusEnum;
use App\Repository\OrderRepository;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'uid', type: 'uuid', unique: true, nullable: false)]
    private ?Uuid $uid = null;

    #[ORM\OneToOne(inversedBy: 'shops', targetEntity: Shop::class)]
    #[ORM\JoinColumn(name: 'shop_id', referencedColumnName: 'uid', nullable: false)]
    private ?Shop $shop = null;

    #[ORM\OneToOne(inversedBy: 'users', targetEntity: Shop::class)]
    #[ORM\JoinColumn(name: 'customer_id', referencedColumnName: 'uid', nullable: false)]
    private ?User $customer = null;

    #[ORM\Column(name: 'shop_order_id', type: 'string', length: 255, unique: true, nullable: false)]
    private ?string $shopOrderId = null;

    #[ORM\Column(name: 'total_order', type: Types::DECIMAL, precision: 10, scale: 2, options: ['default' => '0'])]
    private ?string $totalOrder = null;

    #[ORM\Column(name: 'total_paid', type: Types::DECIMAL, precision: 10, scale: 2, options: ['default' => '0'])]
    private ?string $totalPaid = null;

    // #[ORM\Column(name: 'payment_method_id', type: 'uuid', nullable: false)]
    // private ?Uuid $payment_method_id = null;

    #[ORM\Column(name: 'payment_status', type: 'string', length: 255, nullable: false, enumType: PaymentStatusEnum::class)]
    private ?string $paymentStatus = null;

    #[ORM\Column(name: 'order_status', type: 'string', length: 255, nullable: false, enumType: OrderStatusEnum::class)]
    private ?string $orderStatus = null;

    #[ORM\Column(name: 'created_at', type: 'datetimetz', nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?DateTime $createdAt = NULL;

    #[ORM\Column(name: 'updated_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $updatedAt = NULL;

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

    public function getShop(): ?Shop
    {
        return $this->shop;
    }

    public function setShop(Shop $shop): static
    {
        $this->shop = $shop;

        return $this;
    }

    public function getCustomer(): ?User
    {
        return $this->customer;
    }

    public function setCustomerId(User $customer): static
    {
        $this->customer = $customer;

        return $this;
    }

    public function getShopOrderId(): ?string
    {
        return $this->shopOrderId;
    }

    public function setShopOrderId(string $shopOrderId): static
    {
        $this->shopOrderId = $shopOrderId;

        return $this;
    }

    public function getTotalOrder(): ?string
    {
        return $this->totalOrder;
    }

    public function setTotalOrder(string $totalOrder): static
    {
        $this->totalOrder = $totalOrder;

        return $this;
    }

    public function getTotalPaid(): ?string
    {
        return $this->totalPaid;
    }

    public function setTotalPaid(string $totalPaid): static
    {
        $this->totalPaid = $totalPaid;

        return $this;
    }

    // public function getPaymentMethodId(): ?Uuid
    // {
    //     return $this->payment_method_id;
    // }

    // public function setPaymentMethodId(Uuid $payment_method_id): static
    // {
    //     $this->payment_method_id = $payment_method_id;

    //     return $this;
    // }

    public function getPaymentStatus(): ?string
    {
        return $this->paymentStatus;
    }

    public function setPaymentStatus(string $paymentStatus): static
    {
        $this->paymentStatus = $paymentStatus;

        return $this;
    }

    public function getOrderStatus(): ?string
    {
        return $this->orderStatus;
    }

    public function setOrderStatus(string $orderStatus): static
    {
        $this->orderStatus = $orderStatus;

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
}
