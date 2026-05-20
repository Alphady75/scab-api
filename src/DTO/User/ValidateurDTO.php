<?php

namespace App\DTO\User;

use Symfony\Component\Validator\Constraints as Assert;

class ValidateurDTO
{
    #[Assert\NotBlank(message: 'Le validateur est obligatoire')]
    #[Assert\Length(min: 2)]
    public string $user_id;

    public int $delegate_to_id;
}
