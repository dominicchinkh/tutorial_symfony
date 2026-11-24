<?php

namespace App\Formatter;

use Symfony\Component\DependencyInjection\Attribute\AsAlias;

//------------------------------------------------------------------
// You can use the #[AsAlias] attribute on the class of the service

// When using the #[AsAlias] attribute, you may omit passing the id argument if the 
// class implements exactly one interface. In that case, the interface name becomes 
// the alias of the service:
//   #[AsAlias]
//   class TextFormatter implements FormatterInterface

// The #[AsAlias] attribute can also be limited to one or more specific config 
// environments using the when argument:
//   #[AsAlias(id: 'app.text_formatter', when: 'dev')]
//   #[AsAlias(id: 'app.text_formatter', when: ['dev', 'test'])]

//-----------------------------------------------------------------------------------
// You can also use the target parameter to wire a specific implementation via named
// autowiring

//   #[AsAlias(FormatterInterface::class, target: 'htmlFormatter')]
//   class HtmlFormatter implements FormatterInterface

//   public function __construct(
//       #[Target('htmlFormatter')]
//       private FormatterInterface $formatter,
//   ) {
//   }

#[AsAlias('app.text_formatter')]
class TextFormatter
{
    public function format(string $message): string
    {
        return $message;
    }
}
