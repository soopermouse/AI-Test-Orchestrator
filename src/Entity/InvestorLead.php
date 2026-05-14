<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class InvestorLead
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 255)] private string $name;
    #[ORM\Column(length: 180)] private string $email;
    #[ORM\Column(length: 255, nullable: true)] private ?string $company = null;
    #[ORM\Column(length: 100)] private string $investorType = 'angel';
    #[ORM\Column(length: 100, nullable: true)] private ?string $ticketSizeRange = null;
    #[ORM\Column(length: 255, nullable: true)] private ?string $interestArea = null;
    #[ORM\Column(type: 'text', nullable: true)] private ?string $message = null;
    #[ORM\Column] private bool $ndaRequested = false;
    #[ORM\Column] private bool $consentGiven = false;
    #[ORM\Column(length: 50)] private string $status = 'new';
    #[ORM\Column] private \DateTimeImmutable $createdAt;
    public function __construct(){ $this->createdAt = new \DateTimeImmutable(); }
    public function setName(string $v): self { $this->name=$v; return $this; }
    public function setEmail(string $v): self { $this->email=strtolower($v); return $this; }
    public function setCompany(?string $v): self { $this->company=$v; return $this; }
    public function setInvestorType(string $v): self { $this->investorType=$v; return $this; }
    public function setTicketSizeRange(?string $v): self { $this->ticketSizeRange=$v; return $this; }
    public function setInterestArea(?string $v): self { $this->interestArea=$v; return $this; }
    public function setMessage(?string $v): self { $this->message=$v; return $this; }
    public function setNdaRequested(bool $v): self { $this->ndaRequested=$v; return $this; }
    public function setConsentGiven(bool $v): self { $this->consentGiven=$v; return $this; }
}
