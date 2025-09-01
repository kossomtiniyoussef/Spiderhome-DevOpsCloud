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

/* @web/dist/css/9853.e5302c70.css */
class __TwigTemplate_3eb8e4d316a350926db23db4133e9a8b extends Template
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
        yield ".mqtt-state-header{font-size:2em}.mqtt-state-header span{font-weight:700}.mqtt-settings input[type=text]{background:transparent;border:none;border-bottom:1px solid rgba(0,2,4,.25);width:100%;line-height:36px;padding:0 5px;margin-top:8px;font-size:16px}.mqtt-settings label{font-size:13px;font-weight:400;color:rgba(0,2,4,.6);line-height:26px}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/9853.e5302c70.css";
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
        return new Source("", "@web/dist/css/9853.e5302c70.css", "/var/www/cloud/web/dist/css/9853.e5302c70.css");
    }
}
