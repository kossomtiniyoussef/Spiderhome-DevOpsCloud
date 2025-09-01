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

/* @web/dist/css/8402.10a9c879.css */
class __TwigTemplate_a49a30b9f53f025e7f331cd35f3d329f extends Template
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
        yield ".devices-registration-button{min-height:62px}.devices-registration-button .table{margin:0}.devices-registration-button i{font-size:3em;margin-right:10px}.devices-registration-button label{vertical-align:super;margin:0}.devices-registration-button .vue-switcher{vertical-align:text-top}.devices-registration-button .help-block{font-size:.7em}.btn-filters .btn-group-filters{margin-left:.5em}.VueCarousel{margin:0 -5px}.VueCarousel .VueCarousel-navigation--disabled{visibility:hidden}.VueCarousel .VueCarousel-navigation-button{background-color:#000!important;border-radius:50%;width:50px;height:50px;color:#fff!important;text-align:center;font-size:2em;line-height:1.1em;font-family:Quicksand!important;padding-top:3px!important}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-prev{left:-5px}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-next{right:-5px}.VueCarousel .VueCarousel-slide{padding:5px}.VueCarousel .VueCarousel-slide a:focus{color:inherit}.VueCarousel h2{margin-top:3px}.modal-body .VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.modal-body .VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}@media only screen and (max-width:995px){.VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}}.square-modal-chooser .modal-container{max-width:none}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/8402.10a9c879.css";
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
        return new Source("", "@web/dist/css/8402.10a9c879.css", "/var/www/cloud/web/dist/css/8402.10a9c879.css");
    }
}
