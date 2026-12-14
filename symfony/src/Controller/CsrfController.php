<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;

#[Route('/csrf', name: 'csrf-')]
class CsrfController extends AbstractController
{
    #[Route('/token', name: 'show-token', methods: ['GET'])]
    public function getCsrfToken(): Response
    {
        // The token is not generated here. It is generated in the template by the
        // Twig function csrf_token('update-item-' ~ id), which asks Symfony's
        // CsrfTokenManager for a token bound to that token ID. The manager creates
        // a random value, stores it in the session, and returns a masked version
        // (randomized per call) that is embedded in the form's hidden "_token" field.
        // On POST, isCsrfTokenValid() / #[IsCsrfTokenValid] unmask the submitted
        // value and compare it with the one stored in the session for the same ID.
        return $this->render(
            'security/csrf_token.html.twig', ['id' => 1]
        );
    }

    #[Route('/token', name: 'check-token', methods: ['POST'])]
    #[IsCsrfTokenValid(new Expression('"update-item-" ~ request.query.get("id")'))]
    public function checkCsrfToken(Request $request): Response
    {
        $id             = $request->query->get('id');
        $submittedToken = $request->request->get('_token');

        if (!$this->isCsrfTokenValid('update-item-' . $id, $submittedToken)) {
            return new Response(
                '<html><body>Invalid CSRF token</body></html>'
            );            
        }

        return new Response(
            '<html><body>Valid CSRF token</body></html>'
        );
    }
}
