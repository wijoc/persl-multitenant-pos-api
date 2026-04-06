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
    private ?string $accountName = null;

    #[ORM\Column(name: 'account_number', type: 'string', length: 255, nullable: false)]
    private ?string $accountNumber = null;

    #[ORM\Column(name: 'bank_name', type: 'string', length: 255, nullable: false)]
    private ?string $bankName = null;

    #[ORM\Column(name: 'bank_code', type: 'string', length: 50, nullable: false)]
    private ?string $bankCode = null;

    #[ORM\OneToOne(inversedBy: "media_libraries", targetEntity: EWalletAccount::class)]
    #[ORM\JoinColumn(name: 'static_qris_image_id', referencedColumnName: 'uid', nullable: true)]
    private ?MediaLibrary $staticQrisImage = NULL;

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
        return $this->accountName;
    }

    public function setAccountName(string $accountName): static
    {
        $this->accountName = $accountName;

        return $this;
    }

    public function getAccountNumber(): ?string
    {
        return $this->accountNumber;
    }

    public function setAccountNumber(string $accountNumber): static
    {
        $this->accountNumber = $accountNumber;

        return $this;
    }

    public function getBankName(): ?string
    {
        return $this->bankName;
    }

    public function setBankName(string $bankName): static
    {
        $this->bankName = $bankName;

        return $this;
    }

    public function getBankCode(): ?string
    {
        return $this->bankCode;
    }

    public function setBankCode(string $bankCode): static
    {
        $this->bankCode = $bankCode;

        return $this;
    }

    public function getStaticQrisImage(): ?MediaLibrary
    {
        return $this->staticQrisImage;
    }

    public function setStaticQrisImage(MediaLibrary $staticQrisImage): static
    {
        $this->staticQrisImage = $staticQrisImage;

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
