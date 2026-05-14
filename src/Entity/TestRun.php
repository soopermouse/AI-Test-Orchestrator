<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class TestRun
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\ManyToOne(targetEntity: Project::class)] private Project $project;
    #[ORM\Column(length: 50)] private string $status = 'queued';
    #[ORM\Column(type: 'json', nullable: true)] private ?array $requestPayload = null;
    #[ORM\Column(type: 'json', nullable: true)] private ?array $report = null;
    #[ORM\Column] private \DateTimeImmutable $createdAt;
    public function __construct(){ $this->createdAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $v): self { $this->status=$v; return $this; }
    public function setProject(Project $p): self { $this->project=$p; return $this; }
    public function getProject(): Project { return $this->project; }
    public function setRequestPayload(?array $v): self { $this->requestPayload=$v; return $this; }
    public function setReport(?array $v): self { $this->report=$v; return $this; }
    public function getReport(): ?array { return $this->report; }
}
