<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class NewsletterSubscriber
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 180, unique: true)]
    private string $email;
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $name = null;
    #[ORM\Column]
    private bool $consentGiven = false;
    #[ORM\Column]
    private \DateTimeImmutable $createdAt;
    public function __construct(){ $this->createdAt = new \DateTimeImmutable(); }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self { $this->email = strtolower($email); return $this; }
    public function setName(?string $name): self { $this->name = $name; return $this; }
    public function setConsentGiven(bool $consent): self { $this->consentGiven = $consent; return $this; }
}
