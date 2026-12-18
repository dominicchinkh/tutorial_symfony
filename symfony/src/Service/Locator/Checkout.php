<?php

namespace App\Service\Locator;

use App\Service\Locator\CreditCardPayment;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Contracts\Service\Attribute\SubscribedService;
use Symfony\Contracts\Service\ServiceCollectionInterface;
use Symfony\Contracts\Service\ServiceMethodsSubscriberTrait;
use Symfony\Contracts\Service\ServiceSubscriberInterface;

class Checkout implements ServiceSubscriberInterface
{
    use ServiceMethodsSubscriberTrait;

    /*
     * Un-comment this if using this configuration in config/services.yaml:
     *
     *  App\Service\Locator\Checkout:
     *    arguments: [!tagged_iterator 'app.payment_handler']
     *
     *  public function __construct(
     *      private iterable $paymentHandlers,
     *  ) {
     *  }
     *
     *  public function process(int $amount): array
     *  {
     *      $results = [];
     *      foreach ($this->paymentHandlers as $handler) {
     *          $results[] = $handler->pay($amount);
     *      }
     *      return $results;
     *  }
    */
    
    public function __construct(
        #[AutowireLocator([
            
            'credit_card' => CreditCardPayment::class,

            // Optional service: no error even if PaypalPayment doesn't exist
            'paypal' => '?' . PaypalPayment::class,
        ])]
        private ServiceCollectionInterface $paymentHandlers,
    )
    {
    }

    public function process(string $paymentMethod, int $amount): string
    {
        $numberOfHandlers = count($this->paymentHandlers);
        $nameOfHandlers   = array_keys($this->paymentHandlers->getProvidedServices());

        // You can iterate through all services of the locator
        foreach ($this->paymentHandlers as $serviceId => $service) {
            // do something with the service, the service id or both
        }

        // If e.g. $paymentMethod = 'paypal', only the PaypalPayment
        // service is instantiated during this checkout
        
        $paymentHandler = $this->paymentHandlers->get($paymentMethod);
        return $paymentHandler->pay($amount);
    }

    /*
     *  A service subscriber is a class that defines the list of services included 
     *  in the locator by itself, so the list is always the same no matter where or 
     *  how the class is used
     * 
     *  use Symfony\Contracts\Service\ServiceSubscriberInterface;
     *
     *  class Checkout implements ServiceSubscriberInterface
     *  {
     *      public static function getSubscribedServices(): array
     *      {
     *          return [
     *              'credit_card' => CreditCardPayment::class,
     *          
     *              // Optional service: no error even if it doesn't exist
     *              //   omit the keys to use the type as the service key and prefix any 
     *              //   type with ?
                    '?'.PaypalPayment::class,
     *          ];
     *      }
     *  }
     * 
     */

    /*
     *  Add the SubscribedService attribute to any private method that defines a return type and the trait 
     *  will build the list of subscribed services using those return types
     * 
     *  Calling `$this->environment()` runs this private method
     * 
     *  1. The method name `environment` becomes the locator key `App\Service\Locator\Checkout::environment`. 
     *     That string is the value of __METHOD__.
     * 
     *  2. The return type string is the type of the value stored under that key
     * 
     *  3. `new Autowire('%kernel.environment%')` selects the container parameter kernel.environment. In this 
     *     app that parameter is the string dev.
     */

    #[SubscribedService(attributes: new Autowire('%kernel.environment%'))]
    private function environment(): string
    {
        return $this->container->get(__METHOD__);
    }
}
