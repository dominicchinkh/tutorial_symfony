<?php

namespace App\Controller;

use App\Attribute\RequiresPerson;
use App\Dto\Person;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/requires-person', name: 'requires-person-')]
class CustomAttributeController extends AbstractController
{
    // No attribute: reachable without a person.

    #[Route('/public', name: 'public', methods: ['GET'])]
    public function publicPage(): JsonResponse
    {
        return $this->json(['message' => 'No person required.']);
    }

    // Method-level attribute.
    //   /requires-person/profile            -> 403
    //   /requires-person/profile?person=bob -> 200

    #[Route('/profile', name: 'profile', methods: ['GET'])]
    #[RequiresPerson]
    public function profile(Person $person): JsonResponse
    {
        // $person comes from the "person" request attribute set by the listener.
        return $this->json(['message' => 'Hello ' . $person->name]);
    }
}
