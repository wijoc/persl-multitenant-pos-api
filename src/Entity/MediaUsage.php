<?php

namespace App\Entity;

use App\Enum\MediaUsage\ResourceTypeEnum;
use App\Enum\MediaUsage\UsageTypeEnum;
use App\Repository\MediaUsageRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: MediaUsageRepository::class)]
class MediaUsage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Resource id variable
     *
     * This field relation can refer to many table: users, or shops
     * For that reason, relation will not handled by the ORM
     *
     * @var Uuid|null
     */
    #[ORM\Column(name: 'resource_id', type: 'uuid', nullable: false, unique: true)]
    private ?Uuid $resourceId = null;

    #[ORM\Column(name: 'resource_type', type: 'string', length: 255, enumType: ResourceTypeEnum::class)]
    private ?string $resourceType = null;

    #[ORM\Column(name: 'media_id', type: 'uuid')]
    private ?Uuid $mediaId = null;

    #[ORM\Column(name: 'type', type: 'string', length: 255, enumType: UsageTypeEnum::class)]
    private ?string $type = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getResourceId(): ?Uuid
    {
        return $this->resourceId;
    }

    public function setResourceId(Uuid $resourceId): static
    {
        $this->resourceId = $resourceId;

        return $this;
    }

    public function getResourceType(): ?string
    {
        return $this->resourceType;
    }

    public function setResourceType(string $resourceType): static
    {
        $this->resourceType = $resourceType;

        return $this;
    }

    public function getMediaId(): ?Uuid
    {
        return $this->mediaId;
    }

    public function setMediaId(Uuid $mediaId): static
    {
        $this->mediaId = $mediaId;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }
}
