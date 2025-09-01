<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @web/dist/img/sunrise.787962e7.svg */
class __TwigTemplate_c9a610996f20aa7527f94bae30f6e06a extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" fill=\"none\">
    <path d=\"M37 23L31 23\" stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\"/>
    <path d=\"M9 23L3 23\" stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\"/>
    <path d=\"M11.22 15.22L7.5 11.5\" stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\"/>
    <path d=\"M28.2 15.22L31.92 11.5\" stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\"/>
    <path d=\"M24.3306 29.5C25.9563 28.2182 27 26.231 27 24C27 20.134 23.866 17 20 17C16.134 17 13 20.134 13 24C13 26.0476 13.8791 27.8898 15.2805 29.1698\"
          stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\"/>
    <path d=\"M27 35C22.1307 30.5907 12.4213 27.4548 1 27\" stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\"/>
    <path d=\"M39 27C32.0827 27 25.7737 28.5128 21 31\" stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\"/>
    <path d=\"M20 6.5L20 12.5\" stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\"/>
    <path d=\"M23 9L20 6L17 9\" stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/>
</svg>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/img/sunrise.787962e7.svg";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@web/dist/img/sunrise.787962e7.svg", "/var/www/cloud/web/dist/img/sunrise.787962e7.svg");
    }
}
