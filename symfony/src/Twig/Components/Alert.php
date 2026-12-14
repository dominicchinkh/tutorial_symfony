<?php

namespace App\Twig\Components;

use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\Attribute\PreReRender;
use Symfony\UX\TwigComponent\Attribute\FromMethod;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\ValidatableComponentTrait;
use Symfony\UX\TwigComponent\Attribute\PostMount;
use Symfony\UX\TwigComponent\Attribute\PreMount;

#[AsLiveComponent(
    // It is possible to reference a component method by passing FromMethod to the template option
    template: new FromMethod('getTemplate')
)]

// You can disable exposing public properties for a component. When disabled, 
// `this.property` must be used
// #[AsTwigComponent(exposePublicProps: false)]

// The component now extends AbstractController! That is totally allowed, and 
// gives you access to all of your normal controller shortcuts.

final class Alert extends AbstractController
{
    use DefaultActionTrait;
    use ValidatableComponentTrait;

    /*
        The component will now be automatically validated on each render, but in a smart way: a property will 
        only be validated once its "model" has been updated on the frontend. 

        Use [Assert\Valid] on nested objects
     */
    #[Assert\Choice(choices: ['success', 'danger'])]
    public string $type = 'success';

    /*
        If you want to run custom code after a specific LiveProp is updated, you can do it by adding an onUpdated 
        option set to a public method name on the component (e.g. onMessageUpdated)

        If you're allowing object properties to be writable, you can also listen to the change of one specific key
          #[LiveProp(writable: ['title', 'content'], onUpdated: ['title' => 'onTitleUpdated'])]
          
     */
    #[LiveProp(writable: true, onUpdated: 'onMessageUpdated')]
    #[Assert\NotBlank]
    public string $message = '';

    /*
        #[ExposeInTemplate('alert_type')]
        private string $type = 'success'; // available as `{{ alert_type }}` in the template

        // Required to access $this->type
        public function getType(): string
        {
            return $this->type;
        }
    */

    /*
        #[ExposeInTemplate]
        private string $message; // available as `{{ message }}` in the template

        // Required to access $this->message
        public function getMessage(): string
        {
            return $this->message;
        }
    */

    /*
        #[ExposeInTemplate(name: 'ico', getter: 'fetchIcon')]
        private string $icon = 'ico-warning'; // available as `{{ ico }}` in the template using `fetchIcon()` as the getter

        // Required to access $this->icon
        public function fetchIcon(): string
        {
            return $this->icon;
        }
    */

    /*
        #[ExposeInTemplate]
        public function getActions(): array // available as `{{ actions }}` in the template
        {
            return [];
        }

        #[ExposeInTemplate('dismissable')]
        public function canBeDismissed(): bool // available as `{{ dismissable }}` in the template
        {
            return false;
        }
    */

    public function getTemplate(): string
    {
        return 'components/Alert.html.twig';
    }

    #[PreReRender]
    public function simulateSlowRender(): void
    {
        // Artificial delay so the defer/lazy placeholder is visible
        usleep(2_000_000);
    }

    // Component actions are real Symfony controllers. Internally, they are processed 
    // identically to a normal controller method that you would create with a route.

    // For example, you can use action autowiring

    /*
     * saveForm() is not called from PHP. It is triggered from the browser by the "Save form"
     * button in templates/components/Alert.html.twig:
     *
     * - data-action="live#action" makes a click call the Live Components Stimulus controller.
     *
     * - data-live-action-param="debounce(300)|saveForm" names this method, after a 300ms debounce.
     *
     * - data-live-id-param="123" maps to `#[LiveArg] int $id`.
     *
     * - data-live-message-param="" maps to `#[LiveArg('message')] string $message`. It is empty
     *   on purpose, to trigger the validation error.
     *
     * - data-loading="action(saveForm)|..." shows/disables elements only while this action runs.
     *
     * On click, the frontend sends a POST to the Live Component endpoint. Symfony finds the
     * #[LiveAction] method named saveForm, resolves the LiveArg values and LoggerInterface,
     * then re-renders the component.
     */

    #[LiveAction]
    public function saveForm(LoggerInterface $logger, #[LiveArg] int $id, #[LiveArg('message')] string $message): void
    {
        $logger->info("ID: {$id} Message: {$message}");

        // Artificial delay so the action-specific loading indicator is visible
        usleep(1_000_000);

        // You can also trigger validation of your entire object manually in an action
        $this->message = $message;
        $this->validate();

        // If you want to reset the validation errors, you can use the resetValidation() method
        // $this->resetValidation();
    }

    // If you need to modify/validate data before it's mounted on the component use a 
    // PreMount hook

    #[PreMount]
    public function preMount(array $data): array
    {
        // `OptionsResolver` is a component used to configure, validate, and apply default values 
        // to arrays of options.
        $resolver = new OptionsResolver();

        // In its default configuration, the OptionsResolver treats all props. However, 
        // if more props are passed than the options defined in the OptionsResolver, an 
        // error will be prompted, indicating that one or more options do not exist. To 
        // avoid this, use the ignoreUndefined() method with true. 
        $resolver->setIgnoreUndefined(true);

        $resolver->setDefaults(['type' => 'success']);
        $resolver->setAllowedValues('type', ['success', 'danger']);
        $resolver->setRequired('message');
        $resolver->setAllowedTypes('message', 'string');

        // The major drawback of this configuration is that the OptionsResolver will remove 
        // every non-defined option when resolving data. To maintain props that have not been 
        // defined within the OptionsResolver, combine the data from the hook with the resolved 
        // data.
        return $resolver->resolve($data) + $data;
    }

    // `mount` is called once, immediately after the component is instantiated, 
    // but before the component system assigns the props you passed when rendering.

    // Note: mount() can also receive props even when no matching public property exists.

    /*
     * Where $type comes from
     *
     * It is the `type` prop from the template. There are two sources:
     *
     * 1. Passed explicitly. templates/components/SuccessAlert.html.twig has:
     *
     *        <twig:Alert type="success" :message="name">
     *
     *    Here $type = 'success'.
     *
     * 2. Filled in by preMount(). Most usages in templates/template/component/index.html.twig
     *    don't pass `type`, e.g. <twig:Alert message="hello!" ... /> and
     *    {{ component('Alert', {message: 'Hello Twig Components!'}) }}. In those cases
     *    preMount() adds it:
     *
     *        $resolver->setDefaults(['type' => 'success']);
     *        $resolver->setAllowedValues('type', ['success', 'danger']);
     *
     *    `$resolver->resolve($data) + $data` then returns the data with type => 'success'
     *    included, so mount() always gets a value. Without that default, a missing `type`
     *    would throw an error, because mount() has no default for $type.
     *
     * preMount() also restricts `type` to 'success' or 'danger'. That means the
     * 'error' === $type check in mount() can never be true: passing type="error" would
     * throw an exception in preMount() before mount() runs.
     */

    public function mount(string $type): void
    {
        // ❌ This won't work: at this point $type still has its default value.
        // Passed values are not yet available in props.
        if ('error' === $this->type) {
        }

        // ✅ this works as expected: the $type argument in PHP has the value
        // passed to the 'type' prop in the Twig template
        if ('error' === $type) {
        }
    }

    // After a component is instantiated and its data mounted, you can run extra code 
    // via the PostMount hook

    // A PostMount method can also receive an array $data argument, which will contain 
    // any props passed to the component that have not yet been processed, (i.e. they 
    // don't correspond to any property and weren't an argument to the mount() method). 
    // You can handle these props, remove them from the $data and return the array.

    #[PostMount]
    public function postMount(array $data): array
    {
        if ($data['autoChooseType'] ?? false) {
            if (str_contains($this->message, 'danger')) {
                $this->type = 'danger';
            }

            // remove the autoChooseType prop from the data array
            unset($data['autoChooseType']);
        }

        // Any remaining data will become attributes on the component
        return $data;
    }

    /*
     * Who is the "client"?
     *   The "client" is the user's browser (the front-end JavaScript running on the page).
     *   The "server" is the Symfony PHP app. This applies to Symfony UX Live Components.
     *
     * How the round trip works:
     *   1. Initial render: the server renders the HTML and serializes ("dehydrates") the 
     *      component's #[LiveProp] state into it (data-live-props-value attribute).
     *
     *   2. The browser (Stimulus controller) holds that state. The server stores nothing 
     *      between requests.
     * 
     *   3. When the user types in a data-model input or triggers a LiveAction, the browser 
     *      sends an AJAX request containing the stored props, a checksum and the changes.
     * 
     *   4. The server builds a fresh component and fills it with the props from the request 
     *      ("hydration"). PostHydrate runs right after this, hence "loaded from the client".
     * 
     *   5. The server runs the action and PreReRender, then re-renders the template. 
     *      PreDehydrate runs just before the state is serialized into the response, hence 
     *      "sent back to the client".
     * 
     *   6. The browser receives the new HTML and the updated state, then patches the DOM.
     *
     * Only #[LiveProp] properties travel through this cycle; plain properties are rebuilt 
     * on every request. The state is signed with a checksum so users can't tamper with 
     * non-writable props.
     */

    /*
     *   PostHydrate Hook
     *     Called immediately after the component's state is loaded from the client. This 
     *     is useful if you need to process or adjust the data once it's been hydrated.
     *
     *   PreDehydrate Hook
     *     Triggered just before your component's state is sent back to the client. You can 
     *     use this to modify or clean up the data before it's serialized and returned to the 
     *     client.
     *
     *   PreReRender Hook
     *     Called before your component is re-rendered during an HTTP request. It does not run 
     *     during the initial render but is helpful when you need to adjust the state before 
     *     sending it back to the client for re-rendering.
     */

    public function onMessageUpdated($previousValue): void
    {
        // $this->message already contains a new value
        // and its previous value is passed as an argument
    }
}
