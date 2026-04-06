<?php

namespace App\Entity;

use App\Repository\ShopRepository;
use DateTime;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ShopRepository::class)]
class Shop
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'uid', type: 'uuid', nullable: false, unique: true)]
    private ?Uuid $uid = null;

    #[ORM\Column(name: 'name', type: 'string', length: 50, nullable: false)]
    private ?string $name = null;

    #[ORM\Column(name: 'slug', type: 'string', length: 255, nullable: false)]
    private ?string $slug = null;

    #[ORM\OneToOne(inversedBy: "media_libraries", targetEntity: Shop::class)]
    #[ORM\JoinColumn(name: 'logo_id', referencedColumnName: 'uid', nullable: true)]
    private ?MediaLibrary $logo = NULL;

    #[ORM\OneToOne(inversedBy: 'shops', targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'owner_id', referencedColumnName: 'uid', nullable: false)]
    private ?User $owner = null;

    #[ORM\Column(name: 'province_code', type: 'string', length: 255, nullable: false)]
    private ?String $provinceCode = null;

    #[ORM\Column(name: 'province_name', type: 'string', length: 255, nullable: false)]
    private ?String $provinceName = null;

    #[ORM\Column(name: 'city_code', type: 'string', length: 255, nullable: false)]
    private ?String $cityCode = null;

    #[ORM\Column(name: 'city_name', type: 'string', length: 255, nullable: false)]
    private ?String $cityName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getLogo(): ?MediaLibrary
    {
        return $this->logo;
    }

    public function setLogo(MediaLibrary $logo): static
    {
        $this->logo = $logo;

        return $this;
    }

    public function getOwner(): ?int
    {
        return $this->owner;
    }

    public function setOwner(User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function getProvinceCode(): ?string
    {
        return $this->provinceCode;
    }

    public function setProvinceCode(String $provinceCode): static
    {
        $this->provinceCode = $provinceCode;

        return $this;
    }

    public function getProvinceName(): ?string
    {
        return $this->provinceName;
    }

    public function setProvinceName(String $provinceName): static
    {
        $this->provinceName = $provinceName;

        return $this;
    }

    public function getCityCode(): ?string
    {
        return $this->cityCode;
    }

    public function setCityCode(String $cityCode): static
    {
        $this->cityCode = $cityCode;

        return $this;
    }

    public function getCityName(): ?string
    {
        return $this->cityName;
    }

    public function setCityName(String $cityName): static
    {
        $this->cityName = $cityName;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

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
