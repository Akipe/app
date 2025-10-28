<?php

declare(strict_types=1);

namespace Akipe\DirectoryWays;

use Akipe\DirectoryWays\Utils\SSHA;

final class Contact
{
    public function __construct(
        private string $id,
        private string $firstName,
        private string $lastName,
        private ?string $email,
        private ?string $photo,
        private ?string $title,
        private ?string $description,
        private ?string $displayName,
        private ?string $objectclass,
        private ?string $employeetype,
        private ?string $ou,
        private ?string $uid,
        private ?string $entryuuid,
        private ?string $userpassword,
        private ?string $createtimestamp,
        private ?string $modifytimestamp,
    ) {
    }

    public function isPasswordCorrect(string $password): bool
    {
        if (empty($this->userpassword)) {
            return false;
        }

        return SSHA::check($password, $this->userpassword);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $value): self
    {
        $this->id = $value;
        return $this;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $value): self
    {
        $this->firstName = $value;
        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $value): self
    {
        $this->lastName = $value;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $value): self
    {
        $this->email = $value;
        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $value): self
    {
        $this->photo = $value;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $value): self
    {
        $this->title = $value;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $value): self
    {
        $this->description = $value;
        return $this;
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(?string $value): self
    {
        $this->displayName = $value;
        return $this;
    }

    public function getObjectClass(): ?string
    {
        return $this->objectclass;
    }

    public function setObjectClass(?string $value): self
    {
        $this->objectclass = $value;
        return $this;
    }

    public function getEmployeeType(): ?string
    {
        return $this->employeetype;
    }

    public function setEmployeeType(?string $value): self
    {
        $this->employeetype = $value;
        return $this;
    }

    public function getOu(): ?string
    {
        return $this->ou;
    }

    public function setOu(?string $value): self
    {
        $this->ou = $value;
        return $this;
    }

    public function getUid(): ?string
    {
        return $this->uid;
    }

    public function setUid(?string $value): self
    {
        $this->uid = $value;
        return $this;
    }

    public function getEntryuuid(): ?string
    {
        return $this->entryuuid;
    }

    public function setEntryuuid(?string $value): self
    {
        $this->entryuuid = $value;
        return $this;
    }

    public function getUserpassword(): ?string
    {
        return $this->userpassword;
    }

    public function setUserpassword(?string $value): self
    {
        $this->userpassword = $value;
        return $this;
    }

    public function getCreatetimestamp(): ?string
    {
        return $this->createtimestamp;
    }

    public function setCreatetimestamp(?string $value): self
    {
        $this->createtimestamp = $value;
        return $this;
    }

    public function getModifytimestamp(): ?string
    {
        return $this->modifytimestamp;
    }

    public function setModifytimestamp(?string $value): self
    {
        $this->modifytimestamp = $value;
        return $this;
    }
}
