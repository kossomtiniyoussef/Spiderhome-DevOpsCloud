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

/* @web/dist/css/7420.6e31f7c2.css */
class __TwigTemplate_7df9aa3c9f92f2b7c68fe6e41619ec76 extends Template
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
        yield "table.week-schedule-selector{-webkit-user-select:none;-moz-user-select:none;user-select:none;table-layout:fixed;width:100%}@media only screen and (max-width:768px){table.week-schedule-selector{max-width:90%}}table.week-schedule-selector .weekday-header{text-align:center}table.week-schedule-selector .hour-header{text-align:right;padding-right:5px;white-space:nowrap}table.week-schedule-selector th{font-weight:400}table.week-schedule-selector tr{height:1px}table.week-schedule-selector td{height:100%;width:100%;padding:1px;vertical-align:middle}table.week-schedule-selector .time-slot{cursor:pointer;display:block;height:100%;background:#eaeaea;border-left:1px dotted #eee}@media(hover:hover){table.week-schedule-selector .time-slot:hover{background:#d1d1d1}}table.week-schedule-selector .time-slot:first-child{border-left:0;border-top-left-radius:4px;border-bottom-left-radius:4px}table.week-schedule-selector .time-slot:last-child{border-top-right-radius:4px;border-bottom-right-radius:4px}table.week-schedule-selector .copy-buttons{font-size:1.3em;padding-top:.3em}table.week-schedule-selector .copy-buttons a{color:#606060}table.week-schedule-selector .copy-buttons a .copy-from{font-weight:700}table.week-schedule-selector.mobile-weekday-1 .hidden-xs.weekday-column-1,table.week-schedule-selector.mobile-weekday-2 .hidden-xs.weekday-column-2,table.week-schedule-selector.mobile-weekday-3 .hidden-xs.weekday-column-3,table.week-schedule-selector.mobile-weekday-4 .hidden-xs.weekday-column-4,table.week-schedule-selector.mobile-weekday-5 .hidden-xs.weekday-column-5,table.week-schedule-selector.mobile-weekday-6 .hidden-xs.weekday-column-6,table.week-schedule-selector.mobile-weekday-7 .hidden-xs.weekday-column-7{display:table-cell!important}table.week-schedule-selector .short-weekday-name{display:none}.narrow table.week-schedule-selector .hour-header{width:90px}.narrow table.week-schedule-selector .short-weekday-name{display:inline}.narrow table.week-schedule-selector .full-weekday-name{display:none}.mode-1-green table.week-schedule-selector .time-slot.time-slot-mode-1{background:#00d151}@media(hover:hover){.mode-1-green table.week-schedule-selector .time-slot.time-slot-mode-1:hover{background:#38ff85}}.selection-mode-false .time-slot{cursor:default!important}[data-v-1a42188e]{will-change:height;backface-visibility:hidden}.expand-enter-active,.expand-leave-active{transition:height .1s ease-in-out;overflow:hidden}.expand-enter,.expand-leave-to{height:0}.thermostat-program-buttons{display:flex}.thermostat-program-buttons .thermostat-program-button{border-radius:5px;padding:5px 0;cursor:pointer;transition:background-color .2s linear;width:20%}.thermostat-program-buttons .thermostat-program-button.chosen{font-weight:700}.thermostat-program-buttons.editing .thermostat-program-button{cursor:default}.week-schedule-selector-thermostat table.week-schedule-selector .time-slot.time-slot-mode-0{background:#b4b7ba}@media(hover:hover){.week-schedule-selector-thermostat table.week-schedule-selector.selection-mode-0 .time-slot:hover{background:#cfd1d2}}.thermostat-program-button-0{border:2px solid #b4b7ba}.thermostat-program-button-0.chosen{background:#cfd1d2}.week-schedule-selector-thermostat table.week-schedule-selector .time-slot.time-slot-mode-1{background:#8c9dff}@media(hover:hover){.week-schedule-selector-thermostat table.week-schedule-selector.selection-mode-1 .time-slot:hover{background:#bfc8ff}}.thermostat-program-button-1{border:2px solid #8c9dff}.thermostat-program-button-1.chosen{background:#bfc8ff}.week-schedule-selector-thermostat table.week-schedule-selector .time-slot.time-slot-mode-2{background:#b0e0a8}@media(hover:hover){.week-schedule-selector-thermostat table.week-schedule-selector.selection-mode-2 .time-slot:hover{background:#d2edce}}.thermostat-program-button-2{border:2px solid #b0e0a8}.thermostat-program-button-2.chosen{background:#d2edce}.week-schedule-selector-thermostat table.week-schedule-selector .time-slot.time-slot-mode-3{background:#ffd19a}@media(hover:hover){.week-schedule-selector-thermostat table.week-schedule-selector.selection-mode-3 .time-slot:hover{background:#ffe8cd}}.thermostat-program-button-3{border:2px solid #ffd19a}.thermostat-program-button-3.chosen{background:#ffe8cd}.week-schedule-selector-thermostat table.week-schedule-selector .time-slot.time-slot-mode-4{background:#ffaa8c}@media(hover:hover){.week-schedule-selector-thermostat table.week-schedule-selector.selection-mode-4 .time-slot:hover{background:#ffd0bf}}.thermostat-program-button-4{border:2px solid #ffaa8c}.thermostat-program-button-4.chosen{background:#ffd0bf}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/7420.6e31f7c2.css";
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
        return new Source("", "@web/dist/css/7420.6e31f7c2.css", "/var/www/cloud/web/dist/css/7420.6e31f7c2.css");
    }
}
