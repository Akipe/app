<?php

declare(strict_types=1);

namespace Akipe\DirectoryWays;

use Sabre\VObject\Component\VCard;

final class VCardBuilder
{
    public function fromContact(Contact $contact): VCard
    {
        $vCardAttributes = [
            'FN' => $contact->getDisplayName(),
            'EMAIL' => $contact->getEmail(),
            'N' => [
                $contact->getFirstName(),
                $contact->getLastName(),
                '',
                '',
                ''
            ],
            'TITLE' => $contact->getTitle(),
            'NOTE' => $contact->getDescription(),
            'UID' => $contact->getEntryuuid(),
        ];

        $card = new VCard($vCardAttributes);

        if (!empty($contact->getPhoto())) {
            $card->add(
                'PHOTO',
                $contact->getPhoto(),
                [
                    'ENCODING' => 'b',
                    'TYPE' => 'JPEG',
                    'VALUE' => 'BINARY',
                ]
            );
        }

        return $card;
    }
}
