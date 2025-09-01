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

/* @web/assets/img/functions/235-closed.svg */
class __TwigTemplate_4735422cb471e02e5229d241ffbb1877 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"144\" height=\"144\" fill=\"none\">
    <path stroke=\"#000\" stroke-width=\"4\" d=\"M104 28h20a2 2 0 0 1 2 2v104a2 2 0 0 1-2 2H20a2 2 0 0 1-2-2V30a2 2 0 0 1 2-2h20\"/>
    <rect width=\"54\" height=\"64\" x=\"40\" y=\"62\" stroke=\"#000\" stroke-width=\"4\" rx=\"2\" transform=\"rotate(-90 40 62)\"/>
    <path fill=\"#000\" d=\"M66 62H50V8h16z\"/>
    <rect width=\"88\" height=\"64\" x=\"28\" y=\"62\" stroke=\"#000\" stroke-width=\"4\" rx=\"1\"/>
    <g stroke=\"#00D151\" stroke-width=\"4\">
        <circle cx=\"84\" cy=\"94\" r=\"6\"/>
        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M78 94H62.25M54 100v-6h8.25m0 0v6\"/>
    </g>
</svg>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/assets/img/functions/235-closed.svg";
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
        return new Source("", "@web/assets/img/functions/235-closed.svg", "/var/www/cloud/web/assets/img/functions/235-closed.svg");
    }
}
