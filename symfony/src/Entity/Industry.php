<?php

namespace App\Entity;

use App\Repository\IndustryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: IndustryRepository::class)]
class Industry
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'industries')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Organization $organization_id = null;

    #[ORM\Column(length: 64)]
    private ?string $name = null;

    /**
     * @var Collection<int, IndustryEntity>
     */
    #[ORM\OneToMany(targetEntity: IndustryEntity::class, mappedBy: 'industry')]
    private Collection $industryEntities;

    public function __construct()
    {
        $this->industryEntities = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrganizationId(): ?Organization
    {
        return $this->organization_id;
    }

    public function setOrganizationId(?Organization $organization_id): static
    {
        $this->organization_id = $organization_id;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, IndustryEntity>
     */
    public function getIndustryEntities(): Collection
    {
        return $this->industryEntities;
    }

    public function addIndustryEntity(IndustryEntity $industryEntity): static
    {
        if (!$this->industryEntities->contains($industryEntity)) {
            $this->industryEntities->add($industryEntity);
            $industryEntity->setIndustry($this);
        }

        return $this;
    }

    public function removeIndustryEntity(IndustryEntity $industryEntity): static
    {
        if ($this->industryEntities->removeElement($industryEntity)) {
            // set the owning side to null (unless already changed)
            if ($industryEntity->getIndustry() === $this) {
                $industryEntity->setIndustry(null);
            }
        }

        return $this;
    }
}
