<?php

namespace App\Resolver;

use App\Dto\Item;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

/**
 * Custom value resolver that builds an Item DTO from the JSON request payload.
 *
 * How it is triggered:
 * 
 *  - It is NOT auto-triggered for every controller argument. It is referenced explicitly by the
 *    `resolver:` option of #[MapRequestPayload] on an `Item` argument, see
 *    ControllerController::mapRequestPayloadItem():
 *
 *        #[MapRequestPayload(resolver: ItemResolver::class)] Item $item
 *
 *  - When the controller is invoked, Symfony's ArgumentResolver (via RequestPayloadValueResolver) delegates
 *    to this class instead of the default serializer-based mapping. resolve() is then called with the
 *    current Request and the ArgumentMetadata of that argument.
 * 
 *  - Arguments whose type is not Item are skipped (an empty array is returned).
 * 
 */
class ItemResolver implements ValueResolverInterface
{
    public function __construct(
        private readonly LoggerInterface $logger,
    ) {
    }

    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        // 1. (Optional but recommended) Ensure we are mapping to the correct class
        if ($argument->getType() !== Item::class) {
            return [];
        }

        // 2. Extract the JSON payload
        try {
            // toArray() safely decodes the JSON and throws an exception if it's invalid
            $payload = $request->toArray();

        } catch (\Exception $e) {
            throw new BadRequestHttpException('Invalid JSON payload.');
        }

        // 3. Validate that the required fields actually exist in the payload
        if (!isset($payload['name']) || !isset($payload['price'])) {
            throw new BadRequestHttpException('Missing required fields: name and price.');
        }

        // 4. Instantiate your DTO with the extracted data
        $item = new Item(
            (string) $payload['name'], 
            (int) $payload['price']
        );

        // 5. Log the action as you originally intended!
        $this->logger->info('Item resolved from request payload', [
            'item_name' => $item->name, 
            'item_price' => $item->price
        ]);

        // 6. Yield the final object to Symfony
        yield $item;
    }
}