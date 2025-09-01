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

/* @web/dist/css/channel-measurements-history.7cf0be00.css */
class __TwigTemplate_2394c3627c0a028cf697350cafd76d8a extends Template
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
        yield "[data-v-1a42188e]{will-change:height;backface-visibility:hidden}.expand-enter-active,.expand-leave-active{transition:height .1s ease-in-out;overflow:hidden}.expand-enter,.expand-leave-to{height:0}[data-v-bc71a45a] .apexcharts-menu-item.exportCSV{display:none}[data-v-bc71a45a] .apexcharts-tooltip{background:#f3f3f3;border:1px solid #e3e3e3}[data-v-bc71a45a] .apexcharts-tooltip .apexcharts-tooltip-text-y-label{display:none}@media only screen and (max-width:768px){.download-buttons[data-v-bc71a45a]{text-align:center}}@media only screen and (max-width:995px){.history-date-range-picker .justify-content-end[data-v-bc71a45a]{justify-content:center}[data-v-bc71a45a] .apexcharts-toolbar{top:25px!important}}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/channel-measurements-history.7cf0be00.css";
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
        return new Source("", "@web/dist/css/channel-measurements-history.7cf0be00.css", "/var/www/cloud/web/dist/css/channel-measurements-history.7cf0be00.css");
    }
}
