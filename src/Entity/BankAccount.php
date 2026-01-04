<?php

namespace App\Entity;

use App\Repository\BankAccountRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: BankAccountRepository::class)]
class BankAccount
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'uid', type: 'uuid', nullable: false, unique: true)]
    private ?Uuid $uid = null;

    #[ORM\Column(name: 'account_name', type: 'string', length: 255, nullable: false)]
    private ?string $account_name = null;

    #[ORM\Column(name: 'account_number', type: 'string', length: 255, nullable: false)]
    private ?string $account_number = null;

    #[ORM\Column(name: 'bank_name', type: 'string', length: 255, nullable: false)]
    private ?string $bank_name = null;

    #[ORM\Column(name: 'bank_code', type: 'string', length: 50, nullable: false)]
    private ?string $bank_code = null;

    #[ORM\OneToOne(inversedBy: "media_libraries", targetEntity: EWalletAccount::class)]
    #[ORM\JoinColumn(name: 'static_qris_image_id', referencedColumnName: 'uid', nullable: true)]
    private ?MediaLibrary $static_qris_image = NULL;

    #[ORM\OneToOne(inversedBy: 'shops', targetEntity: Shop::class)]
    #[ORM\JoinColumn(name: 'shop_id', referencedColumnName: 'uid', nullable: false)]
    private ?Shop $shop = null;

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

    public function getAccountName(): ?string
    {
        return $this->account_name;
    }

    public function setAccountName(string $account_name): static
    {
        $this->account_name = $account_name;

        return $this;
    }

    public function getAccountNumber(): ?string
    {
        return $this->account_number;
    }

    public function setAccountNumber(string $account_number): static
    {
        $this->account_number = $account_number;

        return $this;
    }

    public function getBankName(): ?string
    {
        return $this->bank_name;
    }

    public function setBankName(string $bank_name): static
    {
        $this->bank_name = $bank_name;

        return $this;
    }

    public function getBankCode(): ?string
    {
        return $this->bank_code;
    }

    public function setBankCode(string $bank_code): static
    {
        $this->bank_code = $bank_code;

        return $this;
    }

    public function getStaticQrisImage(): ?MediaLibrary
    {
        return $this->static_qris_image;
    }

    public function setStaticQrisImage(MediaLibrary $static_qris_image): static
    {
        $this->static_qris_image = $static_qris_image;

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
}
