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

/* @web/dist/css/schedules-form.c269b576.css */
class __TwigTemplate_5b50e154a463da982bac1817a88b6108 extends Template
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
        yield ".daily-checkboxes{text-align:center}.daily-checkboxes .checkbox-inline.disabled{opacity:.5}.new-group-button{font-weight:700}.btn-group-flex{display:flex}.btn-group-flex .btn{flex-grow:1}.btn-group-flex .btn.btn-no-grow{flex-grow:0}.daily-checkboxes{display:flex;justify-content:space-between}.schedule-mode-daily-header input{background:transparent!important;border:0;font-size:1.3em;color:#000}.crontab-input{font-size:1.3em;font-weight:700}.opacity60{opacity:.6}.next-run-dates-preview .label{margin-left:.5em}.subject-dropdown .nav-tabs{border:0;z-index:2;position:relative;top:1px}.subject-dropdown .nav-tabs li>a{padding:3px 5px}.subject-dropdown .nav-tabs li>a:hover{background:inherit;border-bottom-color:transparent}.subject-dropdown .nav-tabs li.active>a{border-color:#00d151;border-bottom:0;background:#fff}.subject-dropdown.first-selected .btn.dropdown-toggle{border-top-left-radius:0}.subject-dropdown .btn.dropdown-toggle{background:#fff!important;box-shadow:none!important}.subject-dropdown .btn.dropdown-toggle:focus{outline-color:#00d151!important}.schedule-action{border-bottom:1px solid #00d151;padding-bottom:1em;margin-bottom:1.3em}.schedule-action .schedule-action-row{display:flex;gap:1em}.schedule-action .schedule-action-row .schedule-action-time-chooser{width:33%}.schedule-action .schedule-action-row .schedule-action-actions{flex:1}.schedule-action .schedule-action-row .remove-item-button{font-weight:700;font-size:1.3em;color:#f30}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/schedules-form.c269b576.css";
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
        return new Source("", "@web/dist/css/schedules-form.c269b576.css", "/var/www/cloud/web/dist/css/schedules-form.c269b576.css");
    }
}
