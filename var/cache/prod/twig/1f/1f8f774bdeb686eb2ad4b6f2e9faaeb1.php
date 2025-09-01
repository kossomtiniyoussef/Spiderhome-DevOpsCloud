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

/* @web/dist/css/channels-details-page.5e47b990.css */
class __TwigTemplate_2f87c3e6834345f41a35cf2953f5970b extends Template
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
        yield ".btn-attempt-1.btn-green{border:1px solid #f60;outline-color:#f60!important}.btn-attempt-1.btn-green,.btn-attempt-1.btn-green:hover{background:#f60;color:#fff}table.week-schedule-selector{-webkit-user-select:none;-moz-user-select:none;user-select:none;table-layout:fixed;width:100%}@media only screen and (max-width:768px){table.week-schedule-selector{max-width:90%}}table.week-schedule-selector .weekday-header{text-align:center}table.week-schedule-selector .hour-header{text-align:right;padding-right:5px;white-space:nowrap}table.week-schedule-selector th{font-weight:400}table.week-schedule-selector tr{height:1px}table.week-schedule-selector td{height:100%;width:100%;padding:1px;vertical-align:middle}table.week-schedule-selector .time-slot{cursor:pointer;display:block;height:100%;background:#eaeaea;border-left:1px dotted #eee}@media(hover:hover){table.week-schedule-selector .time-slot:hover{background:#d1d1d1}}table.week-schedule-selector .time-slot:first-child{border-left:0;border-top-left-radius:4px;border-bottom-left-radius:4px}table.week-schedule-selector .time-slot:last-child{border-top-right-radius:4px;border-bottom-right-radius:4px}table.week-schedule-selector .copy-buttons{font-size:1.3em;padding-top:.3em}table.week-schedule-selector .copy-buttons a{color:#606060}table.week-schedule-selector .copy-buttons a .copy-from{font-weight:700}table.week-schedule-selector.mobile-weekday-1 .hidden-xs.weekday-column-1,table.week-schedule-selector.mobile-weekday-2 .hidden-xs.weekday-column-2,table.week-schedule-selector.mobile-weekday-3 .hidden-xs.weekday-column-3,table.week-schedule-selector.mobile-weekday-4 .hidden-xs.weekday-column-4,table.week-schedule-selector.mobile-weekday-5 .hidden-xs.weekday-column-5,table.week-schedule-selector.mobile-weekday-6 .hidden-xs.weekday-column-6,table.week-schedule-selector.mobile-weekday-7 .hidden-xs.weekday-column-7{display:table-cell!important}table.week-schedule-selector .short-weekday-name{display:none}.narrow table.week-schedule-selector .hour-header{width:90px}.narrow table.week-schedule-selector .short-weekday-name{display:inline}.narrow table.week-schedule-selector .full-weekday-name{display:none}.mode-1-green table.week-schedule-selector .time-slot.time-slot-mode-1{background:#00d151}@media(hover:hover){.mode-1-green table.week-schedule-selector .time-slot.time-slot-mode-1:hover{background:#38ff85}}.selection-mode-false .time-slot{cursor:default!important}.schedule-block[data-v-4c815eac]:after{content:\", \"}.schedule-block[data-v-4c815eac]:last-child:after{content:\"\"}.channel-params-closing-rule .schedule-block{display:block}.channel-params-closing-rule .schedule-block:after{content:\"\"}.blue[data-v-43bc53cf]{color:#1e90ff}.red[data-v-43bc53cf]{color:#ff4500}.green[data-v-43bc53cf]{color:green}.symbol[data-v-4905135b]{display:inline-block;padding:0 3px;font-size:1.3em}.example-measurement-input[data-v-8060ac6e]{width:40px;font-size:.8em}.with-space[data-v-8060ac6e],.without-space[data-v-8060ac6e]{position:relative;display:inline-block;height:5px;width:10px;border-left:1px solid #606060;border-right:1px solid #606060;border-bottom:1px dotted #606060}.without-space[data-v-8060ac6e]:after{display:inline-block;content:\" \";position:absolute;transform:rotate(-45deg);width:13px;left:-2px;top:2px;border-bottom:1px solid #f30}.accordion-header{color:inherit;font-size:1.1em;margin:.5em 0}.pin-input[data-v-ba2cdd9a]{max-width:130px}.btn-filters .btn-group-filters{margin-left:.5em}.VueCarousel{margin:0 -5px}.VueCarousel .VueCarousel-navigation--disabled{visibility:hidden}.VueCarousel .VueCarousel-navigation-button{background-color:#000!important;border-radius:50%;width:50px;height:50px;color:#fff!important;text-align:center;font-size:2em;line-height:1.1em;font-family:Quicksand!important;padding-top:3px!important}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-prev{left:-5px}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-next{right:-5px}.VueCarousel .VueCarousel-slide{padding:5px}.VueCarousel .VueCarousel-slide a:focus{color:inherit}.VueCarousel h2{margin-top:3px}.modal-body .VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.modal-body .VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}@media only screen and (max-width:995px){.VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}}.square-modal-chooser .modal-container{max-width:none}.icon-preview{max-width:100%;max-height:156px;padding:5px}.dropbox{outline:2px dashed #eaeaea!important;background:#fff;color:#606060;position:relative;cursor:pointer}.dropbox:hover{outline:2px dashed #00d151!important}.dropbox p{padding:10px}.input-file{opacity:0;width:100%;height:100%;position:absolute;cursor:pointer}.user-icon-preview img{max-width:100%;max-height:100px}.user-icon-preview .icon-edit-button{position:absolute;top:0;left:0;opacity:0;transition:opacity .2s}.user-icon-preview .icon-edit-button i{font-size:2em;margin:0}.user-icon-preview:hover .icon-edit-button{opacity:1}.icons-list{gap:2px}.icons-list>a{display:flex;flex-direction:column;justify-content:center;width:120px;max-height:100px;border:1px solid #606060;padding:5px;position:relative;opacity:.8}.icons-list>a .channel-icon img{max-height:100%}.icons-list>a:hover{border-color:#00d151;opacity:1}.icons-list>a.active{border-color:#000;opacity:1}.icons-list>a.active:after{content:\"\";position:absolute;width:30px;height:31px;background:url(/dist/img/checked-corner.8e2d5988.svg) no-repeat;top:-1px;right:-1px;border-top-right-radius:3px;transition:all .5s ease-in-out;animation-duration:.5s;animation-fill-mode:both;animation-name:fadeIn}.channel-state-table-hvac[data-v-0326d6aa]{font-size:1.3em}.arrow-container[data-v-0326d6aa]{display:inline-block;margin:0 5px}.arrow-container .arrow[data-v-0326d6aa]{color:#00d151}.arrow-container .arrow.cooling[data-v-0326d6aa]{animation:passing-down-0326d6aa 2s linear infinite;color:#003c77}.arrow-container .arrow.heating[data-v-0326d6aa]{animation:passing-up-0326d6aa 2s linear infinite;color:#f30}.progress[data-v-0326d6aa]{height:2px;max-width:50%;margin:10px auto}@keyframes passing-down-0326d6aa{0%{transform:translateY(-50%);opacity:0}50%{transform:translateY(0);opacity:1}to{transform:translateY(50%);opacity:0}}@keyframes passing-up-0326d6aa{0%{transform:translateY(50%);opacity:0}50%{transform:translateY(0);opacity:1}to{transform:translateY(-50%);opacity:0}}.channel-state-table dl{margin-bottom:0}.channel-state-table dl dd,.channel-state-table dl dt{display:inline}.channel-state-table dl dt:after{display:block;content:\"\"}.channel-state-table .rgb-color-preview{display:inline-block;height:10px;width:40px;border-radius:5px}.channel-state-table .channel-state-labels .label{display:inline-block;margin-top:5px}.channel-state-table .channel-state-icons>span{display:inline-block;padding:0 5px;font-size:1.3em}.reaction-condition-threshold input[type=number]{width:95px}.functions-list{list-style:none;text-align:center;display:flex;flex-wrap:wrap;gap:2px}.functions-list a{min-width:25%;flex:1;border:1px solid #606060;padding:5px;position:relative}.functions-list a img{display:block;clear:both;margin:0 auto}.functions-list a:hover{border-color:#00d151}.functions-list a.active{border-color:#000}.functions-list a.active:after{content:\"\";position:absolute;width:50px;height:51px;background:url(/dist/img/checked-corner.8e2d5988.svg) no-repeat;top:-1px;right:-1px;border-top-right-radius:3px;transition:all .5s ease-in-out;animation-duration:.5s;animation-fill-mode:both;animation-name:fadeIn}@media only screen and (max-width:768px){.functions-list a{min-width:45%}}.channel-action-executor .channel-action-chooser .channel-action-immediate-indicator{visibility:visible}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/channels-details-page.5e47b990.css";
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
        return new Source("", "@web/dist/css/channels-details-page.5e47b990.css", "/var/www/cloud/web/dist/css/channels-details-page.5e47b990.css");
    }
}
