<?php

namespace App\Entity;

use DateTime;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use App\Repository\OrderItemRepository;

#[ORM\Entity(repositoryClass: OrderItemRepository::class)]
class OrderItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'uid', type: 'uuid')]
    private ?Uuid $uid = null;

    #[ORM\OneToOne(inversedBy: 'orders', targetEntity: Order::class)]
    #[ORM\JoinColumn(name: 'order_id', referencedColumnName: 'uid', nullable: false)]
    private ?Order $order = null;

    #[ORM\OneToOne(inversedBy: 'products', targetEntity: Product::class)]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'uid', nullable: false)]
    private ?Product $product = null;

    #[ORM\Column(name: 'product_price', type: Types::DECIMAL, precision: 10, scale: 2, nullable: true, options: ['default' => 0])]
    private ?string $product_price = null;

    #[ORM\Column(name: 'product_detail_history', type: 'json', nullable: true)]
    private ?array $product_detail_history = null;

    #[ORM\Column(name: 'quantity', type: 'integer', nullable: false)]
    private ?int $quantity = null;

    #[ORM\Column(name: 'item_note', type: Types::TEXT, nullable: true)]
    private ?string $item_note = null;

    #[ORM\Column(name: 'item_meta', type: 'json', nullable: true)]
    private ?array $item_meta = null;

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

    public function getProduct(): ?Uuid
    {
        return $this->product;
    }

    public function setProduct(Product $product): static
    {
        $this->product = $product;

        return $this;
    }

    public function getProductPrice(): ?string
    {
        return $this->product_price;
    }

    public function setProductPrice(string $product_price): static
    {
        $this->product_price = $product_price;

        return $this;
    }

    public function getProductDetailHistory(): ?array
    {
        return $this->product_detail_history;
    }

    public function setProductDetailHistory(?array $product_detail_history): static
    {
        $this->product_detail_history = $product_detail_history;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getItemNote(): ?string
    {
        return $this->item_note;
    }

    public function setItemNote(?string $item_note): static
    {
        $this->item_note = $item_note;

        return $this;
    }

    public function getItemMeta(): ?array
    {
        return $this->item_meta;
    }

    public function setItemMeta(?array $item_meta): static
    {
        $this->item_meta = $item_meta;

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
