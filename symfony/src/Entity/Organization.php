<?php

namespace App\Entity;

use App\Repository\OrganizationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: OrganizationRepository::class)]
class Organization
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255, nullable: false)]

    #[Assert\NotBlank(
        message: 'Название не может быть пустым'
    )]

    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: 'Должно быть хотя бы {{ limit }} символа',
        maxMessage: 'Название не может быть длиннее {{ limit }} символов'
    )]
    private string $name;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'organization')]
    private Collection $users;

    /**
     * @var Collection<int, Industry>
     */
    #[ORM\OneToMany(targetEntity: Industry::class, mappedBy: 'organization_id')]
    private Collection $industries;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->industries = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setOrganization($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getOrganization() === $this) {
                $user->setOrganization(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Industry>
     */
    public function getIndustries(): Collection
    {
        return $this->industries;
    }

    public function addIndustry(Industry $industry): static
    {
        if (!$this->industries->contains($industry)) {
            $this->industries->add($industry);
            $industry->setOrganizationId($this);
        }

        return $this;
    }

    public function removeIndustry(Industry $industry): static
    {
        if ($this->industries->removeElement($industry)) {
            // set the owning side to null (unless already changed)
            if ($industry->getOrganizationId() === $this) {
                $industry->setOrganizationId(null);
            }
        }

        return $this;
    }
}
