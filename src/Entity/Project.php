<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Project
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\ManyToOne(targetEntity: User::class)] private User $owner;
    #[ORM\Column(length: 255)] private string $name;
    #[ORM\Column(length: 50)] private string $sourceType = 'git';
    #[ORM\Column(length: 1000)] private string $sourceUri;
    #[ORM\Column(type: 'text', nullable: true)] private ?string $specText = null;
    #[ORM\Column] private \DateTimeImmutable $createdAt;
    public function __construct(){ $this->createdAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setOwner(User $u): self { $this->owner=$u; return $this; }
    public function setName(string $v): self { $this->name=$v; return $this; }
    public function setSourceType(string $v): self { $this->sourceType=$v; return $this; }
    public function getSourceType(): string { return $this->sourceType; }
    public function setSourceUri(string $v): self { $this->sourceUri=$v; return $this; }
    public function getSourceUri(): string { return $this->sourceUri; }
    public function setSpecText(?string $v): self { $this->specText=$v; return $this; }
    public function getSpecText(): ?string { return $this->specText; }
}
