<?php

namespace App\Controller;

use App\Attribute\RequiresPerson;
use App\Dto\Person;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/custom-attribute', name: 'custom-attribute-')]
class CustomAttributeController extends AbstractController
{
    // No attribute: reachable without a person.

    #[Route('/public', name: 'public', methods: ['GET'])]
    public function publicPage(): JsonResponse
    {
        return $this->json(['message' => 'No person required.']);
    }

    // Method-level attribute.
    //   /custom-attribute/profile            -> 403
    //   /custom-attribute/profile?person=bob -> 200

    #[Route('/profile', name: 'profile', methods: ['GET'])]
    #[RequiresPerson]
    public function profile(Person $person): JsonResponse
    {
        // $person comes from the "person" request attribute set by the listener.
        return $this->json(['message' => 'Hello ' . $person->name]);
    }
}
