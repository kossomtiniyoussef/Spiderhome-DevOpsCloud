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

/* @web/assets/img/functions/236_1.svg */
class __TwigTemplate_17826e4d9b5872238e676ee7c97dddc8 extends Template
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
        yield "<svg width=\"144\" height=\"144\" viewBox=\"0 0 144 144\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
    <rect x=\"8\" y=\"16\" width=\"128\" height=\"116\" rx=\"2\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"20\" y=\"28\" width=\"104\" height=\"32\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"20\" y=\"72\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"38\" y=\"72\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"56\" y=\"72\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"74\" y=\"72\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"20\" y=\"90\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"38\" y=\"90\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"56\" y=\"90\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"74\" y=\"90\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"20\" y=\"108\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"38\" y=\"108\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"56\" y=\"108\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"74\" y=\"108\" width=\"12\" height=\"12\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <path d=\"M121.327 93.2912L111 90L100.673 93.2925C99.8949 93.5405 99.218 94.0177 98.7383 94.6565C98.2585 95.2954 98.0002 96.0633 98 96.8512V104.989C98 114.394 109.96 119.587 110.472 119.804L110.932 120L111.411 119.847C111.924 119.682 124 115.71 124 104.989V96.8512C124 96.0631 123.742 95.2949 123.262 94.6558C122.782 94.0167 122.105 93.5393 121.327 93.2912Z\"
          stroke=\"#282828\" stroke-width=\"4\" stroke-linejoin=\"round\"/>
    <path d=\"M106 100L116 110\" stroke=\"#EB3A28\" stroke-width=\"4\" stroke-linecap=\"round\"/>
    <path d=\"M116 100L106 110\" stroke=\"#EB3A28\" stroke-width=\"4\" stroke-linecap=\"round\"/>
</svg>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/assets/img/functions/236_1.svg";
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
        return new Source("", "@web/assets/img/functions/236_1.svg", "/var/www/cloud/web/assets/img/functions/236_1.svg");
    }
}
