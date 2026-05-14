<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
#[ORM\Entity]
class User implements UserInterface, PasswordAuthenticatedUserInterface {
 #[ORM\Id, ORM\GeneratedValue, ORM\Column] public ?int $id=null;
 #[ORM\Column(length:180, unique:true)] public string $email;
 #[ORM\Column(length:255, nullable:true)] public ?string $name=null;
 #[ORM\Column] private string $password='';
 #[ORM\Column(type:'json')] public array $roles=['ROLE_USER'];
 #[ORM\Column(length:50)] public string $membershipStatus='free';
 #[ORM\Column(length:255, nullable:true)] public ?string $stripeCustomerId=null;
 #[ORM\Column(length:255, nullable:true)] public ?string $stripeSubscriptionId=null;
 #[ORM\Column] public \DateTimeImmutable $createdAt;
 public function __construct(){ $this->createdAt=new \DateTimeImmutable(); }
 public function getUserIdentifier(): string { return $this->email; }
 public function getRoles(): array { return array_unique([...$this->roles,'ROLE_USER']); }
 public function eraseCredentials(): void {}
 public function getPassword(): string { return $this->password; }
 public function setPassword(string $password): void { $this->password=$password; }
}
