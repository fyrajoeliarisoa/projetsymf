<?php
// src/Entity/Demande.php

namespace App\Entity;

use App\Repository\DemandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeRepository::class)]
class Demande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?bool $fauteuil = null;

    #[ORM\Column]
    private ?bool $accompagnant = null;

    #[ORM\Column]
    private ?bool $rampe = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $date_heure = null;

    #[ORM\OneToMany(mappedBy: 'demande', targetEntity: Course::class)]
    private Collection $courses;

    public function __construct()
    {
        $this->courses = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isFauteuil(): ?bool
    {
        return $this->fauteuil;
    }

    public function setFauteuil(bool $fauteuil): static
    {
        $this->fauteuil = $fauteuil;

        return $this;
    }

    public function isAccompagnant(): ?bool
    {
        return $this->accompagnant;
    }

    public function setAccompagnant(bool $accompagnant): static
    {
        $this->accompagnant = $accompagnant;

        return $this;
    }

    public function isRampe(): ?bool
    {
        return $this->rampe;
    }

    public function setRampe(bool $rampe): static
    {
        $this->rampe = $rampe;

        return $this;
    }

    public function getDateHeure(): ?\DateTimeImmutable
    {
        return $this->date_heure;
    }

    public function setDateHeure(\DateTimeImmutable $date_heure): static
    {
        $this->date_heure = $date_heure;

        return $this;
    }

    /**
     * @return Collection<int, Course>
     */
    public function getCourses(): Collection
    {
        return $this->courses;
    }

    public function addCourse(Course $course): static
    {
        if (!$this->courses->contains($course)) {
            $this->courses->add($course);
            $course->setDemande($this);
        }

        return $this;
    }

    public function removeCourse(Course $course): static
    {
        if ($this->courses->removeElement($course)) {
            // set the owning side to null (unless already changed)
            if ($course->getDemande() === $this) {
                $course->setDemande(null);
            }
        }

        return $this;
    }

    public function getBesoinSpecial(): string
    {
        $besoins = [];
        if ($this->fauteuil) $besoins[] = 'Fauteuil';
        if ($this->rampe) $besoins[] = 'Rampe';
        if ($this->accompagnant) $besoins[] = 'Accompagnant';
        
        return $besoins ? implode(', ', $besoins) : 'Aucun';
    }
}