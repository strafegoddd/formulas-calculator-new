<?php

namespace App\Entity;

use App\Repository\EntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EntityRepository::class)]
class Entity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 64)]
    private ?string $name = null;

    /**
     * @var Collection<int, IndustryEntity>
     */
    #[ORM\OneToMany(targetEntity: IndustryEntity::class, mappedBy: 'entity')]
    private Collection $industryEntities;

    /**
     * @var Collection<int, IndicatorValue>
     */
    #[ORM\OneToMany(targetEntity: IndicatorValue::class, mappedBy: 'entity')]
    private Collection $indicatorValues;

    /**
     * @var Collection<int, FormulaResult>
     */
    #[ORM\OneToMany(targetEntity: FormulaResult::class, mappedBy: 'entity')]
    private Collection $formulaResults;

    public function __construct()
    {
        $this->industryEntities = new ArrayCollection();
        $this->indicatorValues = new ArrayCollection();
        $this->formulaResults = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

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
            $industryEntity->setEntity($this);
        }

        return $this;
    }

    public function removeIndustryEntity(IndustryEntity $industryEntity): static
    {
        if ($this->industryEntities->removeElement($industryEntity)) {
            // set the owning side to null (unless already changed)
            if ($industryEntity->getEntity() === $this) {
                $industryEntity->setEntity(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, IndicatorValue>
     */
    public function getIndicatorValues(): Collection
    {
        return $this->indicatorValues;
    }

    public function addIndicatorValue(IndicatorValue $indicatorValue): static
    {
        if (!$this->indicatorValues->contains($indicatorValue)) {
            $this->indicatorValues->add($indicatorValue);
            $indicatorValue->setEntity($this);
        }

        return $this;
    }

    public function removeIndicatorValue(IndicatorValue $indicatorValue): static
    {
        if ($this->indicatorValues->removeElement($indicatorValue)) {
            // set the owning side to null (unless already changed)
            if ($indicatorValue->getEntity() === $this) {
                $indicatorValue->setEntity(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, FormulaResult>
     */
    public function getFormulaResults(): Collection
    {
        return $this->formulaResults;
    }

    public function addFormulaResult(FormulaResult $formulaResult): static
    {
        if (!$this->formulaResults->contains($formulaResult)) {
            $this->formulaResults->add($formulaResult);
            $formulaResult->setEntity($this);
        }

        return $this;
    }

    public function removeFormulaResult(FormulaResult $formulaResult): static
    {
        if ($this->formulaResults->removeElement($formulaResult)) {
            // set the owning side to null (unless already changed)
            if ($formulaResult->getEntity() === $this) {
                $formulaResult->setEntity(null);
            }
        }

        return $this;
    }
}
