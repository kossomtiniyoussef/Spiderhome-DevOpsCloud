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

/* @web/dist/css/schedules-details-page.aea63b8a.css */
class __TwigTemplate_608b0beca7e3288d2f68a58098630983 extends Template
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
        yield ".action-trigger-indicator{width:16px;height:16px;border-radius:4px;border:1px solid #606060}.action-trigger-indicator .action-trigger-indicator-button{border:1px solid #606060;width:8px;height:8px;border-radius:50%;margin-top:3px;margin-left:3px}.schedule-times{list-style-type:none;padding:0;text-align:center;font-size:1.2em}.schedule-times li{margin-bottom:.7em}.schedule-times .past3{opacity:.6;font-size:.8em}.schedule-times .past2{opacity:.8;font-size:.9em}.schedule-times .past1{opacity:.9;font-size:1em}.schedule-times .past{color:#006400}.schedule-times .failed{color:#f30}.schedule-times .future0{opacity:1;font-size:1.1em;font-weight:700}.schedule-times .future1{opacity:.9;font-size:1em}.schedule-times .future2{opacity:.8;font-size:.9em}.schedule-times .future3{opacity:.6;font-size:.8em}.daily-checkboxes{text-align:center}.daily-checkboxes .checkbox-inline.disabled{opacity:.5}.new-group-button{font-weight:700}.btn-group-flex{display:flex}.btn-group-flex .btn{flex-grow:1}.btn-group-flex .btn.btn-no-grow{flex-grow:0}.daily-checkboxes{display:flex;justify-content:space-between}.schedule-mode-daily-header input{background:transparent!important;border:0;font-size:1.3em;color:#000}.crontab-input{font-size:1.3em;font-weight:700}.opacity60{opacity:.6}.next-run-dates-preview .label{margin-left:.5em}.subject-dropdown .nav-tabs{border:0;z-index:2;position:relative;top:1px}.subject-dropdown .nav-tabs li>a{padding:3px 5px}.subject-dropdown .nav-tabs li>a:hover{background:inherit;border-bottom-color:transparent}.subject-dropdown .nav-tabs li.active>a{border-color:#00d151;border-bottom:0;background:#fff}.subject-dropdown.first-selected .btn.dropdown-toggle{border-top-left-radius:0}.subject-dropdown .btn.dropdown-toggle{background:#fff!important;box-shadow:none!important}.subject-dropdown .btn.dropdown-toggle:focus{outline-color:#00d151!important}.schedule-action{border-bottom:1px solid #00d151;padding-bottom:1em;margin-bottom:1.3em}.schedule-action .schedule-action-row{display:flex;gap:1em}.schedule-action .schedule-action-row .schedule-action-time-chooser{width:33%}.schedule-action .schedule-action-row .schedule-action-actions{flex:1}.schedule-action .schedule-action-row .remove-item-button{font-weight:700;font-size:1.3em;color:#f30}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/schedules-details-page.aea63b8a.css";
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
        return new Source("", "@web/dist/css/schedules-details-page.aea63b8a.css", "/var/www/cloud/web/dist/css/schedules-details-page.aea63b8a.css");
    }
}
