<?php

namespace App\Entity;

use App\Repository\RolePermissionRelationshipRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: RolePermissionRelationshipRepository::class)]
class RolePermissionRelationship
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'roles', targetEntity: Role::class)]
    #[ORM\JoinColumn(name: 'role_id', referencedColumnName: 'uid', nullable: false)]
    private ?Role $role = null;

    #[ORM\ManyToOne(inversedBy: 'permissions', targetEntity: Permission::class)]
    #[ORM\JoinColumn(name: 'permission_id', referencedColumnName: 'uid', nullable: false)]
    private ?Permission $permission = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRoleId(): ?Uuid
    {
        return $this->role;
    }

    public function setRoleId(Role $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getPermissionId(): ?Uuid
    {
        return $this->permission;
    }

    public function setPermissionId(Permission $permission): static
    {
        $this->permission = $permission;

        return $this;
    }
}
