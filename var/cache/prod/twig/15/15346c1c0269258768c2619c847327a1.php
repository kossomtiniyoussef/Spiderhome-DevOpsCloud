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

/* @web/dist/css/332.1669a44f.css */
class __TwigTemplate_ce2ae10b904780da0946f16cb04f2484 extends Template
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
        yield ".reaction-condition-threshold input[type=number]{width:95px}[data-v-1a42188e]{will-change:height;backface-visibility:hidden}.expand-enter-active,.expand-leave-active{transition:height .1s ease-in-out;overflow:hidden}.expand-enter,.expand-leave-to{height:0}.active>h3[data-v-84a99ab6]:before{content:\" \";width:20px;float:right;height:5px}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/332.1669a44f.css";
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
        return new Source("", "@web/dist/css/332.1669a44f.css", "/var/www/cloud/web/dist/css/332.1669a44f.css");
    }
}
