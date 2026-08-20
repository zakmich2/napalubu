<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use App\Entity\UserDiscount;

/**
 * @ORM\Entity(repositoryClass=UserRepository::class)
 * @UniqueEntity(fields={"email"}, message="Již existuje účet s tímto emailem.")
 */
class NaPalubu_User implements UserInterface, PasswordAuthenticatedUserInterface {

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=180, unique=true)
     */
    private $email;

    /**
     * @ORM\Column(type="json")
     */
    private $roles = [];

    /**
     * @var string The hashed password
     * @ORM\Column(type="string")
     */
    private $password;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Name;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isVerified = false;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuOrder::class, mappedBy="relation")
     */
    private $naPalubuOrders;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $surname;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $title;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $birthdate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phone;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $address;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $city;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $postalcode;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $country;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuOperatorOrganization::class, mappedBy="responsiblePerson")
     */
    private $naPalubuOperatorOrganizations;

    /**
     * @ORM\ManyToOne(targetEntity=UserDiscount::class)
     * @ORM\JoinColumn(nullable=true) // nullable=true znamená, že sleva může být nepovinná
     */
    private $userDiscount;

    public function __construct() {
        $this->setRoles($this->getRoles());
        $this->naPalubuOrders = new ArrayCollection();
        $this->naPalubuOperatorOrganizations = new ArrayCollection();
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getEmail(): ?string {
        return $this->email;
    }

    public function setEmail(string $email): self {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string {
        return (string) $this->email;
    }

    /**
     * @deprecated since Symfony 5.3, use getUserIdentifier instead
     */
    public function getUsername(): string {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): self {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string {
        return $this->password;
    }

    public function setPassword(string $password): self {
        $this->password = $password;

        return $this;
    }

    /**
     * Returning a salt is only needed, if you are not using a modern
     * hashing algorithm (e.g. bcrypt or sodium) in your security.yaml.
     *
     * @see UserInterface
     */
    public function getSalt(): ?string {
        return null;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials() {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getName(): ?string {
        return $this->Name;
    }

    public function setName(string $Name): self {
        $this->Name = $Name;

        return $this;
    }

    public function IsAdmin() {
        return in_array('ROLE_ADMIN', $this->getRoles(), true)
        || in_array('ROLE_SUPER_ADMIN', $this->getRoles(), true);
    }

    public function IsSuperAdmin() {
        if (array_search('ROLE_SUPER_ADMIN', $this->getRoles()) !== false) {
            return true;
        }
        return false;
    }
    
    public function IsOrdersAdmin() {
        if (array_search('ROLE_ADMIN_ORDERS', $this->getRoles()) !== false) {
            return true;
        }
        return false;
    }

    public function isVerified(): bool {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): self {
        $this->isVerified = $isVerified;

        return $this;
    }

    public static function CreateSuperAdminUser(): NaPalubu_User {
        $user = new NaPalubu_User();
        $user->setRoles(array('ROLE_ADMIN', 'ROLE_SUPER_ADMIN', 'ROLE_USER'));
        return $user;
    }

    public static function CreateAdminUser(): NaPalubu_User {
        $user = new NaPalubu_User();
        $user->setRoles(array('ROLE_ADMIN', 'ROLE_USER'));
        return $user;
    }

    /**
     * @return Collection<int, NaPalubuOrder>
     */
    public function getNaPalubuOrders(): Collection {
        return $this->naPalubuOrders;
    }

    public function addNaPalubuOrder(NaPalubuOrder $naPalubuOrder): self {
        if (!$this->naPalubuOrders->contains($naPalubuOrder)) {
            $this->naPalubuOrders[] = $naPalubuOrder;
            $naPalubuOrder->setRelation($this);
        }

        return $this;
    }

    public function removeNaPalubuOrder(NaPalubuOrder $naPalubuOrder): self {
        if ($this->naPalubuOrders->removeElement($naPalubuOrder)) {
            // set the owning side to null (unless already changed)
            if ($naPalubuOrder->getRelation() === $this) {
                $naPalubuOrder->setRelation(null);
            }
        }

        return $this;
    }

    public function getSurname(): ?string {
        return $this->surname;
    }

    public function setSurname(?string $surname): self {
        $this->surname = $surname;

        return $this;
    }

    public function getTitle(): ?string {
        return $this->title;
    }

    public function setTitle(?string $title): self {
        $this->title = $title;

        return $this;
    }

    public function getBirthdate(): ?\DateTimeInterface {
        return $this->birthdate;
    }

    public function setBirthdate(?\DateTimeInterface $birthdate): self {
        $this->birthdate = $birthdate;

        return $this;
    }

    public function getPhone(): ?string {
        return $this->phone;
    }

    public function setPhone(?string $phone): self {
        $this->phone = $phone;

        return $this;
    }

    public function getAddress(): ?string {
        return $this->address;
    }

    public function setAddress(?string $address): self {
        $this->address = $address;

        return $this;
    }

    public function getCity(): ?string {
        return $this->city;
    }

    public function setCity(?string $city): self {
        $this->city = $city;

        return $this;
    }

    public function getPostalcode(): ?string {
        return $this->postalcode;
    }

    public function setPostalcode(?string $postalcode): self {
        $this->postalcode = $postalcode;

        return $this;
    }

    public function getCountry(): ?string {
        return $this->country;
    }

    public function setCountry(?string $country): self {
        $this->country = $country;

        return $this;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $builder
                ->add('Name', TextareaType::class)
                ->add('htmlContent', TextareaType::class)
                ->add('showContent')
                ->add('save', SubmitType::class)
        ;
    }

    /**
     * @return Collection<int, NaPalubuOperatorOrganization>
     */
    public function getNaPalubuOperatorOrganizations(): Collection {
        return $this->naPalubuOperatorOrganizations;
    }

    public function addNaPalubuOperatorOrganization(NaPalubuOperatorOrganization $naPalubuOperatorOrganization): self {
        if (!$this->naPalubuOperatorOrganizations->contains($naPalubuOperatorOrganization)) {
            $this->naPalubuOperatorOrganizations[] = $naPalubuOperatorOrganization;
            $naPalubuOperatorOrganization->setResponsiblePerson($this);
        }

        return $this;
    }

    public function removeNaPalubuOperatorOrganization(NaPalubuOperatorOrganization $naPalubuOperatorOrganization): self {
        if ($this->naPalubuOperatorOrganizations->removeElement($naPalubuOperatorOrganization)) {
            // set the owning side to null (unless already changed)
            if ($naPalubuOperatorOrganization->getResponsiblePerson() === $this) {
                $naPalubuOperatorOrganization->setResponsiblePerson(null);
            }
        }

        return $this;
    }

    public function getUserDiscount(): ?UserDiscount {
        return $this->userDiscount;
    }

    public function setUserDiscount(?UserDiscount $userDiscount): self {
        $this->userDiscount = $userDiscount;

        return $this;
    }
}
