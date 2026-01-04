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
    private ?string $shop_order_id = null;

    #[ORM\Column(name: 'total_order', type: Types::DECIMAL, precision: 10, scale: 2, options: ['default' => '0'])]
    private ?string $total_order = null;

    #[ORM\Column(name: 'total_paid', type: Types::DECIMAL, precision: 10, scale: 2, options: ['default' => '0'])]
    private ?string $total_paid = null;

    // #[ORM\Column(name: 'payment_method_id', type: 'uuid', nullable: false)]
    // private ?Uuid $payment_method_id = null;

    #[ORM\Column(name: 'payment_status', type: 'string', length: 255, nullable: false, enumType: PaymentStatusEnum::class)]
    private ?string $payment_status = null;

    #[ORM\Column(name: 'order_status', type: 'string', length: 255, nullable: false, enumType: OrderStatusEnum::class)]
    private ?string $order_status = null;

    #[ORM\Column(name: 'created_at', type: 'datetimetz', nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?DateTime $created_at = NULL;

    #[ORM\Column(name: 'updated_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $updated_at = NULL;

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
        return $this->shop_order_id;
    }

    public function setShopOrderId(string $shop_order_id): static
    {
        $this->shop_order_id = $shop_order_id;

        return $this;
    }

    public function getTotalOrder(): ?string
    {
        return $this->total_order;
    }

    public function setTotalOrder(string $total_order): static
    {
        $this->total_order = $total_order;

        return $this;
    }

    public function getTotalPaid(): ?string
    {
        return $this->total_paid;
    }

    public function setTotalPaid(string $total_paid): static
    {
        $this->total_paid = $total_paid;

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
        return $this->payment_status;
    }

    public function setPaymentStatus(string $payment_status): static
    {
        $this->payment_status = $payment_status;

        return $this;
    }

    public function getOrderStatus(): ?string
    {
        return $this->order_status;
    }

    public function setOrderStatus(string $order_status): static
    {
        $this->order_status = $order_status;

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
}
