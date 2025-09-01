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

/* @web/dist/css/6609.39a692a8.css */
class __TwigTemplate_b26cf71f8038da538e2729eaef3ee6d1 extends Template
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
        yield ".reaction-condition-threshold input[type=number]{width:95px}.subject-dropdown .nav-tabs{border:0;z-index:2;position:relative;top:1px}.subject-dropdown .nav-tabs li>a{padding:3px 5px}.subject-dropdown .nav-tabs li>a:hover{background:inherit;border-bottom-color:transparent}.subject-dropdown .nav-tabs li.active>a{border-color:#00d151;border-bottom:0;background:#fff}.subject-dropdown.first-selected .btn.dropdown-toggle{border-top-left-radius:0}.subject-dropdown .btn.dropdown-toggle{background:#fff!important;box-shadow:none!important}.subject-dropdown .btn.dropdown-toggle:focus{outline-color:#00d151!important}table.week-schedule-selector{-webkit-user-select:none;-moz-user-select:none;user-select:none;table-layout:fixed;width:100%}@media only screen and (max-width:768px){table.week-schedule-selector{max-width:90%}}table.week-schedule-selector .weekday-header{text-align:center}table.week-schedule-selector .hour-header{text-align:right;padding-right:5px;white-space:nowrap}table.week-schedule-selector th{font-weight:400}table.week-schedule-selector tr{height:1px}table.week-schedule-selector td{height:100%;width:100%;padding:1px;vertical-align:middle}table.week-schedule-selector .time-slot{cursor:pointer;display:block;height:100%;background:#eaeaea;border-left:1px dotted #eee}@media(hover:hover){table.week-schedule-selector .time-slot:hover{background:#d1d1d1}}table.week-schedule-selector .time-slot:first-child{border-left:0;border-top-left-radius:4px;border-bottom-left-radius:4px}table.week-schedule-selector .time-slot:last-child{border-top-right-radius:4px;border-bottom-right-radius:4px}table.week-schedule-selector .copy-buttons{font-size:1.3em;padding-top:.3em}table.week-schedule-selector .copy-buttons a{color:#606060}table.week-schedule-selector .copy-buttons a .copy-from{font-weight:700}table.week-schedule-selector.mobile-weekday-1 .hidden-xs.weekday-column-1,table.week-schedule-selector.mobile-weekday-2 .hidden-xs.weekday-column-2,table.week-schedule-selector.mobile-weekday-3 .hidden-xs.weekday-column-3,table.week-schedule-selector.mobile-weekday-4 .hidden-xs.weekday-column-4,table.week-schedule-selector.mobile-weekday-5 .hidden-xs.weekday-column-5,table.week-schedule-selector.mobile-weekday-6 .hidden-xs.weekday-column-6,table.week-schedule-selector.mobile-weekday-7 .hidden-xs.weekday-column-7{display:table-cell!important}table.week-schedule-selector .short-weekday-name{display:none}.narrow table.week-schedule-selector .hour-header{width:90px}.narrow table.week-schedule-selector .short-weekday-name{display:inline}.narrow table.week-schedule-selector .full-weekday-name{display:none}.mode-1-green table.week-schedule-selector .time-slot.time-slot-mode-1{background:#00d151}@media(hover:hover){.mode-1-green table.week-schedule-selector .time-slot.time-slot-mode-1:hover{background:#38ff85}}.selection-mode-false .time-slot{cursor:default!important}.vue-slider-disabled .vue-slider-process{background-color:#a7a7a7}.vue-slider-disabled .vue-slider-dot-handle{border-color:#a7a7a7}.vue-slider-disabled .vue-slider-mark-step-active{box-shadow:0 0 0 2px #a7a7a7}.vue-slider-rail{background-color:#f5f5f5;border-radius:15px;transition:background-color .3s}.vue-slider:hover .vue-slider-rail{background-color:#e1e1e1}.vue-slider-process{background-color:#9cd5ff;border-radius:15px;transition:background-color .3s}.vue-slider:hover .vue-slider-process{background-color:#69c0ff}.vue-slider-mark-step{width:100%;height:100%;border-radius:50%;box-shadow:0 0 0 2px #e8e8e8;background-color:#fff}.vue-slider-mark-step-active{box-shadow:0 0 0 2px #9cd5ff}.vue-slider:hover .vue-slider-mark-step-active{box-shadow:0 0 0 2px #69c0ff}.vue-slider-mark-label{font-size:12px;white-space:nowrap}.vue-slider-dot-handle{cursor:pointer;width:100%;height:100%;border-radius:50%;background-color:#fff;border:2px solid #9cd5ff;box-sizing:border-box;transition:box-shadow .3s,border-color .3s}.vue-slider:hover .vue-slider-dot-handle{border-color:#69c0ff}.vue-slider-dot-handle-focus{border-color:#36abff;box-shadow:0 0 0 5px rgba(54,171,255,.2)}.vue-slider-dot-handle:hover,.vue-slider:hover .vue-slider-dot-handle-focus,.vue-slider:hover .vue-slider-dot-handle:hover{border-color:#36abff}.vue-slider-dot-handle-disabled{cursor:not-allowed;border-color:#ddd!important}.vue-slider-dot-tooltip{opacity:0;visibility:hidden;transition:all .3s}.vue-slider-dot-tooltip-inner{font-size:14px;white-space:nowrap;padding:6px 8px;color:#fff;border-radius:5px;border-color:rgba(0,0,0,.75);background-color:rgba(0,0,0,.75);box-shadow:0 2px 8px rgba(0,0,0,.15);transform:scale(.9);transition:transform .3s}.vue-slider-dot-tooltip-inner:after{content:\"\";position:absolute}.vue-slider-dot-tooltip-inner-top:after{top:100%;left:50%;transform:translate(-50%);height:0;width:0;border-color:transparent;border-style:solid;border-width:5px;border-top-color:inherit}.vue-slider-dot-tooltip-inner-bottom:after{bottom:100%;left:50%;transform:translate(-50%);height:0;width:0;border-color:transparent;border-style:solid;border-width:5px;border-bottom-color:inherit}.vue-slider-dot-tooltip-inner-left:after{left:100%;top:50%;transform:translateY(-50%);height:0;width:0;border-color:transparent;border-style:solid;border-width:5px;border-left-color:inherit}.vue-slider-dot-tooltip-inner-right:after{right:100%;top:50%;transform:translateY(-50%);height:0;width:0;border-color:transparent;border-style:solid;border-width:5px;border-right-color:inherit}.vue-slider-dot-tooltip-inner-top{transform-origin:50% 100%}.vue-slider-dot-tooltip-inner-bottom{transform-origin:50% 0}.vue-slider-dot-tooltip-inner-left{transform-origin:100% 50%}.vue-slider-dot-tooltip-inner-right{transform-origin:0 50%}.vue-slider-dot-tooltip-show,.vue-slider-dot:hover .vue-slider-dot-tooltip{opacity:1;visibility:visible}.vue-slider-dot-tooltip-show .vue-slider-dot-tooltip-inner,.vue-slider-dot:hover .vue-slider-dot-tooltip .vue-slider-dot-tooltip-inner{transform:scale(1)}.vue-slider .vue-slider-rail{background-color:#d1d1d1}.vue-slider .vue-slider-process{background-color:#00d151}.vue-slider .vue-slider-dot-handle{border-color:#00d151}.vue-slider .vue-slider-mark-step{box-shadow:0 0 0 2px #d1d1d1}.vue-slider .vue-slider-mark-step.midday{position:relative;width:18px;box-shadow:none;border-radius:0}.vue-slider .vue-slider-mark-step.midday>span{display:block;position:absolute;width:18px;text-align:center;color:#606060;top:-12px}.vue-slider .vue-slider-mark-label img{max-height:28px}.vue-slider:hover .vue-slider-process{background-color:#00eb5b}.vue-slider:hover .vue-slider-dot-handle,.vue-slider:hover .vue-slider-dot-handle:hover{border-color:#00eb5b}.vue-slider:hover .vue-slider-mark-step{box-shadow:0 0 0 2px #d1d1d1}.vue-slider:hover .vue-slider-mark-step.midday{box-shadow:none;border-radius:0}.night .vue-slider .vue-slider-rail{background-color:#00d151}.night .vue-slider .vue-slider-process{background-color:#d1d1d1}.night:hover .vue-slider-rail{background-color:#00eb5b}.night:hover .vue-slider-process{background-color:#d1d1d1}.step-link[data-v-cbd68692]{font-size:1.3em;text-align:center;display:block}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/6609.39a692a8.css";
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
        return new Source("", "@web/dist/css/6609.39a692a8.css", "/var/www/cloud/web/dist/css/6609.39a692a8.css");
    }
}
