<?php

namespace App\Entity;

use App\Repository\IndicatorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: IndicatorRepository::class)]
class Indicator
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 64)]
    private ?string $name = null;

    #[ORM\Column(length: 12)]
    private ?string $unit = null;

    /**
     * @var Collection<int, IndicatorValue>
     */
    #[ORM\OneToMany(targetEntity: IndicatorValue::class, mappedBy: 'indicator')]
    private Collection $indicatorValues;

    /**
     * @var Collection<int, FormulaArgument>
     */
    #[ORM\OneToMany(targetEntity: FormulaArgument::class, mappedBy: 'indicator')]
    private Collection $formulaArguments;

    public function __construct()
    {
        $this->indicatorValues = new ArrayCollection();
        $this->formulaArguments = new ArrayCollection();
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

    public function getunit(): ?string
    {
        return $this->unit;
    }

    public function setunit(string $unit): static
    {
        $this->unit = $unit;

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
            $indicatorValue->setIndicator($this);
        }

        return $this;
    }

    public function removeIndicatorValue(IndicatorValue $indicatorValue): static
    {
        if ($this->indicatorValues->removeElement($indicatorValue)) {
            // set the owning side to null (unless already changed)
            if ($indicatorValue->getIndicator() === $this) {
                $indicatorValue->setIndicator(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, FormulaArgument>
     */
    public function getFormulaArguments(): Collection
    {
        return $this->formulaArguments;
    }

    public function addFormulaArgument(FormulaArgument $formulaArgument): static
    {
        if (!$this->formulaArguments->contains($formulaArgument)) {
            $this->formulaArguments->add($formulaArgument);
            $formulaArgument->setIndicator($this);
        }

        return $this;
    }

    public function removeFormulaArgument(FormulaArgument $formulaArgument): static
    {
        if ($this->formulaArguments->removeElement($formulaArgument)) {
            // set the owning side to null (unless already changed)
            if ($formulaArgument->getIndicator() === $this) {
                $formulaArgument->setIndicator(null);
            }
        }

        return $this;
    }
}
