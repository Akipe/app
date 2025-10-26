<?php

declare(strict_types=1);

namespace Akipe\LdapCarddavNew;

use Akipe\LdapCarddavNew\Utils\SSHA;

final class Contact
{
    public function __construct(
        public string $id {
            get => $this->id;
            set {$this->id = $value; }
        },
        public string $firstName {
            get => $this->firstName;
            set {$this->firstName = $value; }
        },
        public string $lastName {
            get => $this->lastName;
            set {$this->lastName = $value; }
        },
        public ?string $email {
            get => $this->email;
            set {$this->email = $value; }
        },
        public ?string $photo {
            get => $this->photo;
            set {$this->photo = $value; }
        },
        public ?string $title {
            get => $this->title;
            set {$this->title = $value; }
        },
        public ?string $description {
            get => $this->description;
            set {$this->description = $value; }
        },
        public ?string $displayName {
            get => $this->displayName;
            set {$this->displayName = $value; }
        },
        public ?string $objectclass {
            get => $this->objectclass;
            set {$this->objectclass = $value; }
        },
        public ?string $employeetype {
            get => $this->employeetype;
            set {$this->employeetype = $value; }
        },
        public ?string $ou {
            get => $this->ou;
            set {$this->ou = $value; }
        },
        public ?string $uid {
            get => $this->uid;
            set {$this->uid = $value; }
        },
        public ?string $entryuuid {
            get => $this->entryuuid;
            set {$this->entryuuid = $value; }
        },
        public ?string $userpassword {
            get => $this->userpassword;
            set {$this->userpassword = $value; }
        },
        public ?string $createtimestamp {
            get => $this->createtimestamp;
            set {$this->createtimestamp = $value; }
        },
        public ?string $modifytimestamp {
            get => $this->modifytimestamp;
            set {$this->modifytimestamp = $value; }
        },
    ) {
    }

    public function isPasswordCorrect(string $password): bool
    {
        if (empty($this->userpassword)) {
            return false;
        }

        return SSHA::check($password, $this->userpassword);
    }
}
