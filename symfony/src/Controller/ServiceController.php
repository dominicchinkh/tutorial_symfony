<?php
namespace App\Controller;

use App\Service\Expression\MailerInterface;
use App\Service\Locator\Checkout;
use App\Service\ServiceService;
use App\Service\Tag\CasualGreetingHandler;
use App\Service\Tag\GreetingHandlerInterface;
use App\Service\Tag\GreetingHandlerCollection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Service\Attribute\Required;

#[Route('/service', name: 'service-')]
class ServiceController extends AbstractController
{
    public function __construct(

        // Whenever you need to access the current request in a service, inject the 
        // RequestStack service and get the request from it:
        private RequestStack $requestStack,

        // Making Dependencies Optional:
        //   private ?RequestStack $requestStack = null,

        // Alternatively:
        //   services:
        //     App\Mail\NewsletterSender:
        //       arguments: ['@?logger']
            
        private ServiceService $service,
    ) {
    }

    #[Route('/dependency-injection', name: 'dependency-injection', methods: ['GET'])]
    public function getServiceConstructorArguments(): JsonResponse
    {
        return $this->json(
            $this->service->getConstructorArguments(),
            Response::HTTP_OK,
            [],
            ['json_encode_options' => JSON_PRETTY_PRINT]
        );
    }

    #[Route('/decorator', name: 'decorator', methods: ['GET'])]
    public function getDecoratorService(MailerInterface $mailer): JsonResponse
    {
        return $this->json($mailer->describe());
    }

    #[Route('/locator', name: 'locator', methods: ['GET'])]
    public function getLocatorService(Checkout $checkout): JsonResponse
    {
        return $this->json([
            'status' => $checkout->process('credit_card', 100)

            /*
             *  Un-comment this if using this config in config/services.yaml:
             * 
             *    App\Service\Locator\Checkout:
             *      arguments: [!tagged_iterator 'app.payment_handler']
             */

            // 'status' => $checkout->process(100)
        ]);
    }

    //------------------
    // Setter injection

    /*
     *  If you use autowiring, add the #[Required] attribute to the setter and the 
     *  container calls it automatically when instantiating the service
     *
     *  You can call the setter multiple times. This is particularly useful if the 
     *  method adds the dependency to a collection. You can then have a variable number
     *  of dependencies
     */

    /*
     *  You can also configure the method call explicitly using the calls key:
     *   
     *    services:
     *      # ...
     *
     *      App\Mail\NewsletterSender:
     *        calls:
     *          - setMailer: ['@mailer']
     */

    private GreetingHandlerInterface $greeter;

    #[Required]
    public function setGreeter(

        #[Autowire(service: CasualGreetingHandler::class)]
        GreetingHandlerInterface $greeter,
        
    ): void {
        $this->greeter = $greeter;
    }

    /*
     *  Expression arguments: service(), parameter(), env(), and the container variable.
     *    GET /service/expressions
     *
     *  Both mailers are instances of the demo class App\Service\Expression\Mailer (not Symfony's
     *  Mailer component). They receive the same values; only where the expressions are
     *  configured differs:
     *
     *  $attributeMailer: the default autowired Mailer service. Its expressions are declared in
     *    the constructor of src/Service/Expression/Mailer.php with #[Autowire(expression: '...')].
     *
     *  $yamlMailer: the separate service 'app.expression_mailer'. Its expressions are declared
     *    in config/services.yaml under that service id ('@=' prefix) and it is selected here
     *    with #[Autowire(service: 'app.expression_mailer')].
     */

    #[Route('/expressions', name: 'expressions', methods: ['GET'])]
    public function showExpressions(

        MailerInterface $attributeMailer,

        #[Autowire(service: 'app.expression_mailer')]
        MailerInterface $yamlMailer,
        
    ): JsonResponse {
        return $this->json(
            [
                'attribute' => $attributeMailer->describe(),
                'yaml' => $yamlMailer->describe(),
            ],
            Response::HTTP_OK,
            [],
            ['json_encode_options' => JSON_PRETTY_PRINT],
        );
    }

    // Tagged services: App\Service\Tag\GreetingHandlerInterface and its implementations.
    //   GET /service/tags
    //   GET /service/tags?name=Ada&index=formal
    
    #[Route('/tags', name: 'tags', methods: ['GET'])]
    public function showTags(Request $request, GreetingHandlerCollection $handlers): JsonResponse
    {
        $name = $request->query->getString('name', 'Symfony');
        if (1 !== preg_match('/\A[A-Za-z0-9 ._-]{1,40}\z/', $name)) {
            return $this->json(
                ['error' => 'Name must be 1-40 characters: letters, digits, spaces, dots, underscores, or hyphens.'],
                Response::HTTP_BAD_REQUEST,
            );
        }

        $index = $request->query->getString('index', 'casual');
        $selected = $handlers->greetWith($index, $name);
        if (null === $selected) {
            return $this->json(
                [
                    'error' => sprintf('No greeting handler is tagged with index "%s".', $index),
                    'indexes' => $handlers->getLocatorIndexes(),
                ],
                Response::HTTP_NOT_FOUND,
            );
        }

        return $this->json(
            [
                'iterator' => $handlers->greetAll($name),
                'indexed_iterator' => $handlers->greetByIndex($name),
                'locator' => [
                    'index' => $index,
                    'message' => $selected,
                    'indexes' => $handlers->getLocatorIndexes(),
                ],
            ],
            Response::HTTP_OK,
            [],
            ['json_encode_options' => JSON_PRETTY_PRINT],
        );
    }
}
