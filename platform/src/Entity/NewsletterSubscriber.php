<?php
namespace App\Entity; use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity] class NewsletterSubscriber { #[ORM\Id, ORM\GeneratedValue, ORM\Column] public ?int $id=null; #[ORM\Column(length:180, unique:true)] public string $email; #[ORM\Column(length:255, nullable:true)] public ?string $name=null; #[ORM\Column] public bool $consentGiven=false; #[ORM\Column] public \DateTimeImmutable $createdAt; public function __construct(){ $this->createdAt=new \DateTimeImmutable(); } }
