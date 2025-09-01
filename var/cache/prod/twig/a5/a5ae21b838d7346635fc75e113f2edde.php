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

/* @web/dist/css/3451.18ca322e.css */
class __TwigTemplate_c3b04e7b57c6b6f3d6ce0a421a2398ad extends Template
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
        yield ".scope-selector{display:flex;flex-flow:row wrap}.scope-selector>div{flex-grow:1;border-radius:0!important}.scope-selector>div h4{margin-top:0}.scope-selector>div .togglers{display:flex;justify-content:space-evenly}.scope-selector>div .togglers>div{padding:0 3px}.scope-selector>div .togglers>div:first-child{padding-left:0}.scope-selector>div .togglers>div:last-child{padding-right:0}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/3451.18ca322e.css";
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
        return new Source("", "@web/dist/css/3451.18ca322e.css", "/var/www/cloud/web/dist/css/3451.18ca322e.css");
    }
}
