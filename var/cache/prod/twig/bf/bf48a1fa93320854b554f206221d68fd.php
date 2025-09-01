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

/* @web/dist/img/checked-corner.8e2d5988.svg */
class __TwigTemplate_83313b51b9a3a928177f097029ac905b extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 65.5 65.5\" style=\"enable-background:new 0 0 65.5 65.5\" xml:space=\"preserve\">
  <path d=\"m0 0 65.5 65.5V0H0zm57.5 12.7L40.3 29.3c-.3.3-.7.4-1 .4-.4 0-.8-.1-1.1-.4l-6.7-6.7c-.6-.6-.6-1.5 0-2.1.6-.6 1.5-.6 2.1 0l5.6 5.6 16.1-15.6c.6-.6 1.5-.6 2.1 0 .7.6.7 1.6.1 2.2z\"/>
</svg>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/img/checked-corner.8e2d5988.svg";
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
        return new Source("", "@web/dist/img/checked-corner.8e2d5988.svg", "/var/www/cloud/web/dist/img/checked-corner.8e2d5988.svg");
    }
}
