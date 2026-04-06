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
    private ?string $productPrice = null;

    #[ORM\Column(name: 'product_detail_history', type: 'json', nullable: true)]
    private ?array $productDetailHistory = null;

    #[ORM\Column(name: 'quantity', type: 'integer', nullable: false)]
    private ?int $quantity = null;

    #[ORM\Column(name: 'item_note', type: Types::TEXT, nullable: true)]
    private ?string $itemNote = null;

    #[ORM\Column(name: 'item_meta', type: 'json', nullable: true)]
    private ?array $itemMeta = null;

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
        return $this->productPrice;
    }

    public function setProductPrice(string $productPrice): static
    {
        $this->productPrice = $productPrice;

        return $this;
    }

    public function getProductDetailHistory(): ?array
    {
        return $this->productDetailHistory;
    }

    public function setProductDetailHistory(?array $productDetailHistory): static
    {
        $this->productDetailHistory = $productDetailHistory;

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
        return $this->itemNote;
    }

    public function setItemNote(?string $itemNote): static
    {
        $this->itemNote = $itemNote;

        return $this;
    }

    public function getItemMeta(): ?array
    {
        return $this->itemMeta;
    }

    public function setItemMeta(?array $itemMeta): static
    {
        $this->itemMeta = $itemMeta;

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
