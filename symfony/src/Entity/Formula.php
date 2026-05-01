<?php

namespace App\Entity;

use App\Repository\FormulaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FormulaRepository::class)]
class Formula
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 64)]
    private ?string $unit = null;

    /**
     * @var Collection<int, FormulaArgument>
     */
    #[ORM\OneToMany(targetEntity: FormulaArgument::class, mappedBy: 'formula')]
    private Collection $formulaArguments;

    /**
     * @var Collection<int, FormulaResult>
     */
    #[ORM\OneToMany(targetEntity: FormulaResult::class, mappedBy: 'formula')]
    private Collection $formulaResults;

    public function __construct()
    {
        $this->formulaArguments = new ArrayCollection();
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

    public function getUnit(): ?string
    {
        return $this->unit;
    }

    public function setUnit(string $unit): static
    {
        $this->unit = $unit;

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
            $formulaArgument->setFormula($this);
        }

        return $this;
    }

    public function removeFormulaArgument(FormulaArgument $formulaArgument): static
    {
        if ($this->formulaArguments->removeElement($formulaArgument)) {
            // set the owning side to null (unless already changed)
            if ($formulaArgument->getFormula() === $this) {
                $formulaArgument->setFormula(null);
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
            $formulaResult->setFormula($this);
        }

        return $this;
    }

    public function removeFormulaResult(FormulaResult $formulaResult): static
    {
        if ($this->formulaResults->removeElement($formulaResult)) {
            // set the owning side to null (unless already changed)
            if ($formulaResult->getFormula() === $this) {
                $formulaResult->setFormula(null);
            }
        }

        return $this;
    }
}
