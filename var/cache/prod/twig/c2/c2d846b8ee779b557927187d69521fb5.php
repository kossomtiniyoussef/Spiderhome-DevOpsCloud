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

/* @web/dist/css/2333.92c4ac81.css */
class __TwigTemplate_263a490c256d37c4a979c37da6a9fd80 extends Template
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
        yield ".subject-dropdown .nav-tabs{border:0;z-index:2;position:relative;top:1px}.subject-dropdown .nav-tabs li>a{padding:3px 5px}.subject-dropdown .nav-tabs li>a:hover{background:inherit;border-bottom-color:transparent}.subject-dropdown .nav-tabs li.active>a{border-color:#00d151;border-bottom:0;background:#fff}.subject-dropdown.first-selected .btn.dropdown-toggle{border-top-left-radius:0}.subject-dropdown .btn.dropdown-toggle{background:#fff!important;box-shadow:none!important}.subject-dropdown .btn.dropdown-toggle:focus{outline-color:#00d151!important}.other-actions-dropdown .subject-dropdown-option .icon{font-size:3em}.channel-params-action-trigger-selector .possible-action-params .well>div{clear:both;width:100%}.disable-local-operation-warning[data-v-532e6dcb]{background:#ffe836;border-radius:50%;color:#606060;display:inline-block;width:20px;height:20px;text-align:center;font-weight:700}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/2333.92c4ac81.css";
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
        return new Source("", "@web/dist/css/2333.92c4ac81.css", "/var/www/cloud/web/dist/css/2333.92c4ac81.css");
    }
}
