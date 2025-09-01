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

/* @web/dist/css/channel-voltage-aberrations.6306ec74.css */
class __TwigTemplate_31d9d035e629c718a8230f7f2909005c extends Template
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
        yield ".dl-grid{width:100%;display:grid;grid-template-columns:max-content auto}.dl-grid dd,.dl-grid dt{display:inline-block;border-bottom:1px solid #eaeaea;padding:2px 0}.dl-grid dd:last-of-type,.dl-grid dt:last-of-type{border-bottom:0}.dl-grid dt{padding-right:10px}.dl-grid dt:after{content:\":\"}.voltage-logs-list-container{min-height:500px}.voltage-day-stat{border-radius:5px;display:block;padding:5px;color:#000;text-align:center;transition:background-color .2s linear,border-color .2s linear;border:2px solid #eaeaea}.voltage-day-stat:hover{color:#000;border-color:#606060}.voltage-day-stat.selected{border-color:#000}.voltage-day-stat p{margin:0}.voltage-day-stat p.day{font-weight:700}.day-parts{display:flex;justify-content:space-between;gap:10px}.day-parts .voltage-day-stat{flex:1}.gradient-10{background-color:#ffecdc}.gradient-10:hover{background-color:#fffaf5}.gradient-20{background-color:#ffe1c6}.gradient-20:hover{background-color:#ffeee0}.gradient-30{background-color:#ffd5b1}.gradient-30:hover{background-color:#ffe3ca}.gradient-40{background-color:#ffca9c}.gradient-40:hover{background-color:#ffd7b5}.gradient-50{background-color:#ffbe86}.gradient-50:hover{background-color:#ffcca0}.gradient-60{background-color:#ffb371}.gradient-60:hover{background-color:#ffc08a}.gradient-70{background-color:#ffa75b}.gradient-70:hover{background-color:#ffb575}.gradient-80{background-color:#ff9c46}.gradient-80:hover{background-color:#ffaa5f}.gradient-90{background-color:#ff9030}.gradient-90:hover{background-color:#ff9e4a}.gradient-100{background-color:#ff851b}.gradient-100:hover{background-color:#ff9335}.below-threshold-indicator{color:#1b6d85}.above-threshold-indicator{color:#761c19}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/channel-voltage-aberrations.6306ec74.css";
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
        return new Source("", "@web/dist/css/channel-voltage-aberrations.6306ec74.css", "/var/www/cloud/web/dist/css/channel-voltage-aberrations.6306ec74.css");
    }
}
