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

/* @web/assets/img/functions/900.svg */
class __TwigTemplate_f50d707cab2484e5736dec9e7a2848c0 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"48\" height=\"48\" viewBox=\"0 0 512 512\">
    <path fill=\"#00000000\" stroke=\"#1F211F\" stroke-linejoin=\"round\" stroke-width=\"20\" d=\"M11 32h490v56H11zM27 88h458l16 56H11l16-56Z\"/>
    <path fill=\"#00000000\" stroke=\"#1F211F\" stroke-linecap=\"round\" stroke-width=\"19\" d=\"M68 88v23.25M444 88v23.25\"/>
    <path fill=\"#00000000\" stroke=\"#1F211F\" stroke-width=\"20\"
          d=\"M40 144h432a4 4 0 0 1 4 4v318a4 4 0 0 1-4 4H40a4 4 0 0 1-4-4V148a4 4 0 0 1 4-4z\"/>
    <path fill=\"#00000000\" stroke=\"#1F211F\" stroke-linejoin=\"round\" stroke-width=\"20\" d=\"M80 144h156v286H80zM276 144h156v286H276z\"/>
</svg>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/assets/img/functions/900.svg";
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
        return new Source("", "@web/assets/img/functions/900.svg", "/var/www/cloud/web/assets/img/functions/900.svg");
    }
}
