<?php

namespace App\Entity;

use DateTime;
use Symfony\Component\Uid\Uuid;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`users`')]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id')]
    private ?int $id = NULL;

    #[ORM\Column(name: 'uid', type: 'uuid', unique: true, nullable: false)]
    private ?Uuid $uid = NULL;

    #[ORM\Column(name: 'email', type: 'string', length: 255, unique: true, nullable: false)]
    private ?String $email = NULL;

    #[ORM\Column(name: 'username', type: 'string', length: 255, unique: true, nullable: false)]
    private ?String $username = NULL;

    #[ORM\Column(name: 'password', type: 'string', length: 255, nullable: false)]
    private ?String $password = NULL;

    #[ORM\OneToOne(inversedBy: "media_libraries", targetEntity: Shop::class)]
    #[ORM\JoinColumn(name: 'picture_id', referencedColumnName: 'uid', nullable: true)]
    private ?MediaLibrary $picture = NULL;

    #[ORM\Column(name: 'created_at', type: 'datetimetz', nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?DateTime $createdAt = NULL;

    #[ORM\Column(name: 'updated_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $updatedAt = NULL;

    #[ORM\Column(name: 'is_deleted', type: 'boolean', nullable: true, options: ['default' => false])]
    private ?Bool $isDeleted = false;

    #[ORM\Column(name: 'deleted_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $deletedAt = NULL;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: UserShopRelation::class)]
    private Collection $shops;

    #[ORM\OneToOne(mappedBy: 'users', targetEntity: UserDetail::class)]
    private ?UserDetail $userDetail = NULL;

    #[ORM\OneToMany(mappedBy: 'users', targetEntity: UserMeta::class)]
    private ?UserMeta $userMeta = NULL;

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

    public function getEmail(): ?String
    {
        return $this->email;
    }

    public function setEmail(String $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getUsername(): ?String
    {
        return $this->username;
    }

    public function setUsername(String $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function setPassword(String $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getPicture(): ?MediaLibrary
    {
        return $this->picture;
    }

    public function setPicture(MediaLibrary $picture): static
    {
        $this->picture = $picture;

        return $this;
    }

    public function getShop(): ?Collection
    {
        return $this->shops;
    }

    public function getUserDetail(): ?UserDetail
    {
        return $this->userDetail;
    }

    public function getUserMeta(): ?UserMeta
    {
        return $this->userMeta;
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

    public function getIsDeleted(): ?Bool
    {
        return $this->isDeleted;
    }

    public function setIsDeleted(Bool $isDeleted): static
    {
        $this->isDeleted = $isDeleted;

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
