<?php

namespace App\Twig\Components\Button;

use App\Dto\Item;
use App\Dto\Notification;
use App\Entity\Product;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class RandomNumber
{
    use DefaultActionTrait;

    // A property with the LiveProp attribute becomes a "stateful" property for
    // this component. In other words, each time when the component re-renders, 
    // it will remember the original values for the `$max`

    // By default, a LiveProp is "read only". For security purposes, a user cannot 
    // change the value of a LiveProp and re-render the component unless you allow 
    // it with the `writable=true` option:

    #[LiveProp(writable: true)]
    public int $max = 1000;

    public function getRandomNumber(): int
    {
        return rand(0, $this->max);
    }

    /*
        Hydration / dehydration of the Product entity

        The component lives in PHP, but the user interacts with it in the browser.
        PHP objects don't survive between requests, so on every AJAX request the
        component state travels with the page:

          - Dehydrate: each LiveProp is turned into a JSON-safe value (scalar/array),
            embedded in the HTML (data-live-props-value) with a signed checksum.

          - Hydrate: on the next request the checksum is verified, then each value is
            turned back into the real PHP value.

        Lifecycle:
          1. First render: the component is created and $product is set.

          2. Dehydration: LiveProps are serialised into the HTML.

          3. The user changes a model (data-model="product.name") or triggers an action.
             The browser sends the dehydrated props plus the changed values.

          4. The server verifies the checksum (tampered non-writable props are rejected).

          5. Hydration: a fresh component is built and its props are hydrated.

          6. Writable changes are applied (only the fields listed in `writable`).

          7. The component is re-rendered and dehydrated again.

        How $product is (de)hydrated:
          - Persisted entity (has an id):

              dehydrate -> the entity's id (e.g. 5)

              hydrate   -> fetched from the database by that id (like find(Product::class, 5)),
                           so the component always sees fresh DB data. Unsaved edits are
                           not carried by the id; edited writable fields are sent separately
                           and re-applied after hydration. Persist them explicitly
                           (e.g. in a LiveAction with $em->flush()).

          - Unpersisted entity (no id yet):

              dehydrate -> an empty array []

              hydrate   -> a blank `new Product()` (so its constructor must not require
                           arguments), then the writable fields are applied to it.

          - null: stays null (the property is nullable).

        `writable: ['name', 'price', 'description']` only allows those properties of
        the entity to be changed from the front end (applied via PropertyAccessor, so
        setters/public properties are required). `product.id` or swapping in another
        Product is rejected unless LiveProp::IDENTITY is added to the list.
    */

    // Allow setting writable to property names that should be writable. 

    #[LiveProp(writable: ['name', 'price', 'description'])]
    public ?Product $product = null;

    /* 
        `writable: ['allow_markdown']` would let the front end change only the
        `allow_markdown` key. This works through data-model bindings such as
        `data-model="options.allow_markdown"`. The `allow_html` key would stay locked
        on the server. 
        
        You can expose some array keys to the browser and keep the sensitive ones 
        server-side.

        // #[LiveProp(writable: ['allow_markdown'])]
        // public array $options = ['allow_markdown' => true, 'allow_html' => false];
    */

    // Arrays of Doctrine entities and other "simple" values like DateTime are also 
    // supported, as long as the LiveProp has proper PHPDoc that LiveComponents can 
    // read.

    /** @var Product[] */
    #[LiveProp]
    public ?array $products = [];

    // Checkbox/select
    #[LiveProp]
    public array $todoItems = ['Train tiger', 'Feed tiger', 'Pet tiger'];

    /** @var string[] */
    #[LiveProp(writable: true)]
    public array $checkedTodoItems = [];

    #[LiveProp(writable: true)]
    public ?string $selectedTodoItem = null;

    // Datetime format
    #[LiveProp(writable: true, format: 'Y-m-d')]
    public ?\DateTimeInterface $publishOn = null;

    /*
        If you want the user to be able to change the Item and certain properties, use 
        the special LiveProp::IDENTITY constant:
        
        #[LiveProp(writable: [LiveProp::IDENTITY, 'name', 'price'])]
    */
    
    // DTO
    #[LiveProp(writable: ['name', 'price'])]
    public ?Item $item1 = null;

    /**
     * @var Item[]
     */
    #[LiveProp(writable: true)]
    public array $items;

    // hydrateWith/dehydrateWith
    #[LiveProp(
        writable: ['name', 'price'], 
        hydrateWith: 'hydrateItem', 
        dehydrateWith: 'dehydrateItem')
    ]
    public ?Item $item2 = null;

    public function dehydrateItem(Item $item)
    {
        return [
            'name'  => $item->name,
            'price' => $item->price
        ];
    }

    public function hydrateItem($data): Item
    {
        return new Item($data['name'], $data['price']);
    }

    // Test hydration extension: symfony/src/Extension/NotificationHydration.php
    #[LiveProp(writable: ['message', 'type'])]
    public Notification $notification;

    // Update model manually
    #[LiveProp(writable: true)]
    public string $mode = '';
}
