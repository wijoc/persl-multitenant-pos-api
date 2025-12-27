<?php

namespace App\Entity;

use DateTime;
use Symfony\Component\Uid\Uuid;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\UserRepository;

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
    private ?DateTime $created_at = NULL;

    #[ORM\Column(name: 'updated_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $updated_at = NULL;

    #[ORM\Column(name: 'is_deleted', type: 'boolean', nullable: true, options: ['default' => false])]
    private ?Bool $is_deleted = false;

    #[ORM\Column(name: 'deleted_at', type: 'datetimetz', nullable: true)]
    private ?DateTime $deleted_at = NULL;

    #[ORM\OneToOne(inversedBy: "shops", targetEntity: Shop::class)]
    #[ORM\JoinColumn(name: 'shop_id', referencedColumnName: 'uid', nullable: true)]
    private ?Shop $shop = NULL;

    #[ORM\OneToOne(mappedBy: 'users', targetEntity: UserDetail::class)]
    private ?UserDetail $user_detail = NULL;

    #[ORM\OneToMany(mappedBy: 'users', targetEntity: UserMeta::class)]
    private ?UserMeta $user_meta = NULL;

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

    public function getShop(): ?Shop
    {
        return $this->shop;
    }

    public function setShop(Shop $shop): static
    {
        $this->shop = $shop;

        return $this;
    }

    public function getUserDetail(): ?UserDetail
    {
        return $this->user_detail;
    }

    public function getUserMeta(): ?UserMeta
    {
        return $this->user_meta;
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
}
