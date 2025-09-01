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

/* @web/dist/css/3691.713898e4.css */
class __TwigTemplate_0930d354238519147c26b6e8856fa1e7 extends Template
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
        yield ".password-display .uncover-link{display:inline-block;margin-left:5px}.password-display a.password-link{font-size:1.3em;padding:0 5px;vertical-align:middle}.btn-filters .btn-group-filters{margin-left:.5em}.VueCarousel{margin:0 -5px}.VueCarousel .VueCarousel-navigation--disabled{visibility:hidden}.VueCarousel .VueCarousel-navigation-button{background-color:#000!important;border-radius:50%;width:50px;height:50px;color:#fff!important;text-align:center;font-size:2em;line-height:1.1em;font-family:Quicksand!important;padding-top:3px!important}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-prev{left:-5px}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-next{right:-5px}.VueCarousel .VueCarousel-slide{padding:5px}.VueCarousel .VueCarousel-slide a:focus{color:inherit}.VueCarousel h2{margin-top:3px}.modal-body .VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.modal-body .VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}@media only screen and (max-width:995px){.VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}}.square-modal-chooser .modal-container{max-width:none}table.week-schedule-selector{-webkit-user-select:none;-moz-user-select:none;user-select:none;table-layout:fixed;width:100%}@media only screen and (max-width:768px){table.week-schedule-selector{max-width:90%}}table.week-schedule-selector .weekday-header{text-align:center}table.week-schedule-selector .hour-header{text-align:right;padding-right:5px;white-space:nowrap}table.week-schedule-selector th{font-weight:400}table.week-schedule-selector tr{height:1px}table.week-schedule-selector td{height:100%;width:100%;padding:1px;vertical-align:middle}table.week-schedule-selector .time-slot{cursor:pointer;display:block;height:100%;background:#eaeaea;border-left:1px dotted #eee}@media(hover:hover){table.week-schedule-selector .time-slot:hover{background:#d1d1d1}}table.week-schedule-selector .time-slot:first-child{border-left:0;border-top-left-radius:4px;border-bottom-left-radius:4px}table.week-schedule-selector .time-slot:last-child{border-top-right-radius:4px;border-bottom-right-radius:4px}table.week-schedule-selector .copy-buttons{font-size:1.3em;padding-top:.3em}table.week-schedule-selector .copy-buttons a{color:#606060}table.week-schedule-selector .copy-buttons a .copy-from{font-weight:700}table.week-schedule-selector.mobile-weekday-1 .hidden-xs.weekday-column-1,table.week-schedule-selector.mobile-weekday-2 .hidden-xs.weekday-column-2,table.week-schedule-selector.mobile-weekday-3 .hidden-xs.weekday-column-3,table.week-schedule-selector.mobile-weekday-4 .hidden-xs.weekday-column-4,table.week-schedule-selector.mobile-weekday-5 .hidden-xs.weekday-column-5,table.week-schedule-selector.mobile-weekday-6 .hidden-xs.weekday-column-6,table.week-schedule-selector.mobile-weekday-7 .hidden-xs.weekday-column-7{display:table-cell!important}table.week-schedule-selector .short-weekday-name{display:none}.narrow table.week-schedule-selector .hour-header{width:90px}.narrow table.week-schedule-selector .short-weekday-name{display:inline}.narrow table.week-schedule-selector .full-weekday-name{display:none}.mode-1-green table.week-schedule-selector .time-slot.time-slot-mode-1{background:#00d151}@media(hover:hover){.mode-1-green table.week-schedule-selector .time-slot.time-slot-mode-1:hover{background:#38ff85}}.selection-mode-false .time-slot{cursor:default!important}[data-v-1a42188e]{will-change:height;backface-visibility:hidden}.expand-enter-active,.expand-leave-active{transition:height .1s ease-in-out;overflow:hidden}.expand-enter,.expand-leave-to{height:0}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/3691.713898e4.css";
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
        return new Source("", "@web/dist/css/3691.713898e4.css", "/var/www/cloud/web/dist/css/3691.713898e4.css");
    }
}
