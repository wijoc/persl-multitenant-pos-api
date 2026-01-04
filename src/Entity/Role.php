<?php

namespace App\Entity;

use App\Repository\RoleRepository;
use DateTime;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: RoleRepository::class)]
class Role
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'uid', type: 'uuid', nullable: false, unique: true)]
    private ?Uuid $uid = null;

    #[ORM\Column(name: 'name', type: 'string', length: 50, nullable: false)]
    private ?string $name = null;

    #[ORM\Column(name: 'description', type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(name: 'created_at', type: 'datetimetz', nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?DateTime $created_at = NULL;

    #[ORM\Column(name: 'updated_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $updated_at = NULL;

    #[ORM\Column(name: 'is_deleted', type: 'boolean', nullable: true, options: ['default' => false])]
    private ?Bool $is_deleted = false;

    #[ORM\Column(name: 'deleted_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $deleted_at = NULL;

    #[ORM\OneToMany(mappedBy: 'role', targetEntity: RolePermissionRelationship::class)]
    private Collection $rolePermissions;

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

    public function getRolePermissions(): Collection
    {
        return $this->rolePermissions;
    }
}
