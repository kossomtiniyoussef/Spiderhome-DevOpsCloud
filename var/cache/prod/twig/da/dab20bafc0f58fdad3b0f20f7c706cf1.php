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

/* @web/dist/css/8388.c5eb819d.css */
class __TwigTemplate_23370b73059d92838630f18499bfe3e1 extends Template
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
        yield ".btn-filters .btn-group-filters{margin-left:.5em}.VueCarousel{margin:0 -5px}.VueCarousel .VueCarousel-navigation--disabled{visibility:hidden}.VueCarousel .VueCarousel-navigation-button{background-color:#000!important;border-radius:50%;width:50px;height:50px;color:#fff!important;text-align:center;font-size:2em;line-height:1.1em;font-family:Quicksand!important;padding-top:3px!important}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-prev{left:-5px}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-next{right:-5px}.VueCarousel .VueCarousel-slide{padding:5px}.VueCarousel .VueCarousel-slide a:focus{color:inherit}.VueCarousel h2{margin-top:3px}.modal-body .VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.modal-body .VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}@media only screen and (max-width:995px){.VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}}.square-modal-chooser .modal-container{max-width:none}.reaction-condition-threshold input[type=number]{width:95px}[data-v-1a42188e]{will-change:height;backface-visibility:hidden}.expand-enter-active,.expand-leave-active{transition:height .1s ease-in-out;overflow:hidden}.expand-enter,.expand-leave-to{height:0}.bg-green{margin-top:-21px;padding:20px 0 10px;color:#fff;background-color:#00d151}.bg-green.bg-red{background-color:#606060!important}.bg-green .square-link{border-color:#000}.bg-green .list-group .list-group-item{background:transparent;color:#fff;border-color:#fff}.bg-green .list-group .list-group-item:hover{background:hsla(0,0%,100%,.1)}.bg-green .hover-editable .form-control{color:#fff!important;background:transparent!important}.bg-green .hover-editable:hover .form-control{border:1px solid #fff}.original-location{display:block;padding:5px;background:rgba(193,209,81,.75);color:#fff;margin-bottom:10px}.original-location strong{display:block}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/8388.c5eb819d.css";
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
        return new Source("", "@web/dist/css/8388.c5eb819d.css", "/var/www/cloud/web/dist/css/8388.c5eb819d.css");
    }
}
