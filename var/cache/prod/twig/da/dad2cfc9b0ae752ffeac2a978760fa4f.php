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

/* @web/dist/css/6114.c7a169be.css */
class __TwigTemplate_264f87c38d907d419d234515b518f469 extends Template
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
        yield ".btn-filters .btn-group-filters{margin-left:.5em}.channel-icon{line-height:0}.channel-icon img{max-width:100%}.action-trigger-indicator{width:16px;height:16px;border-radius:4px;border:1px solid #606060}.action-trigger-indicator .action-trigger-indicator-button{border:1px solid #606060;width:8px;height:8px;border-radius:50%;margin-top:3px;margin-left:3px}.reaction-condition-threshold input[type=number]{width:95px}[data-v-1a42188e]{will-change:height;backface-visibility:hidden}.expand-enter-active,.expand-leave-active{transition:height .1s ease-in-out;overflow:hidden}.expand-enter,.expand-leave-to{height:0}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/6114.c7a169be.css";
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
        return new Source("", "@web/dist/css/6114.c7a169be.css", "/var/www/cloud/web/dist/css/6114.c7a169be.css");
    }
}
