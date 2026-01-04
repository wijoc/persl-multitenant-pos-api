<?php

namespace App\Entity;

use App\Repository\MediaLibraryRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: MediaLibraryRepository::class)]
class MediaLibrary
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'uid', type: 'uuid', nullable: true, unique: true)]
    private ?Uuid $uid = null;

    #[ORM\OneToOne(inversedBy: 'media_libraries', targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'uid', nullable: false)]
    private ?User $uploader = null;

    #[ORM\OneToOne(inversedBy: 'media_libraries', targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'shop_id', referencedColumnName: 'uid', nullable: true)]
    private ?Shop $shop = null;

    #[ORM\Column(name: 'path', type: 'string', length: 255, nullable: false)]
    private ?string $path = null;

    #[ORM\Column(name: 'mime', type: 'string', length: 255, nullable: false)]
    private ?string $mime = null;

    #[ORM\Column(name: 'title', type: 'string', length: 255, nullable: true)]
    private ?string $title = null;

    #[ORM\Column(name: 'alt', type: 'string', length: 255, nullable: true)]
    private ?string $alt = null;

    #[ORM\Column(name: 'size', type: 'integer', nullable: true, options: ['default' => 0])]
    private ?string $size = null;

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

    public function getUploader(): ?User
    {
        return $this->uploader;
    }

    public function setUploader(User $uploader): static
    {
        $this->uploader = $uploader;

        return $this;
    }

    public function getShopId(): ?Shop
    {
        return $this->shop;
    }

    public function setShopId(Shop $shop): static
    {
        $this->shop = $shop;

        return $this;
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function setPath(string $path): static
    {
        $this->path = $path;

        return $this;
    }

    public function getMime(): ?string
    {
        return $this->mime;
    }

    public function setMime(string $mime): static
    {
        $this->mime = $mime;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getAlt(): ?string
    {
        return $this->alt;
    }

    public function setAlt(?string $alt): static
    {
        $this->alt = $alt;

        return $this;
    }

    public function getSize(): ?Int
    {
        return $this->size;
    }

    public function setSize(?Int $size): static
    {
        $this->size = $size;

        return $this;
    }
}
