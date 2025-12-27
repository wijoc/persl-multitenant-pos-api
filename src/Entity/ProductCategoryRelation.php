<?php

namespace App\Entity;

use App\Repository\ProductCategoryRelationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ProductCategoryRelationRepository::class)]
class ProductCategoryRelation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'products', targetEntity: Product::class)]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'uid', nullable: false)]
    private ?Product $product = null;

    #[ORM\OneToOne(inversedBy: 'product_categories', targetEntity: ProductCategory::class)]
    #[ORM\JoinColumn(name: 'category_id', referencedColumnName: 'uid', nullable: false)]
    private ?ProductCategory $category = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): static
    {
        $this->product = $product;

        return $this;
    }

    public function getCategoryId(): ?ProductCategory
    {
        return $this->category;
    }

    public function setCategoryId(ProductCategory $category): static
    {
        $this->category = $category;

        return $this;
    }
}
