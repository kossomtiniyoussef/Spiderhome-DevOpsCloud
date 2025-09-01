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

/* @web/dist/css/4701.25876c58.css */
class __TwigTemplate_17bb39ddefc1c65ad91daf571d410f08 extends Template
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
        yield ".authorize-form{width:90%;max-width:600px;margin:0 auto;padding-top:10px}.authorize-form .authorization-logo{text-align:center;margin-bottom:40px}.authorize-form .authorization-logo .app-name{font-size:40px;display:inline-block;max-width:55%;vertical-align:middle}.authorize-form .authorization-logo .arrow{font-size:50px;font-weight:700;display:inline-block;padding:0 20px;vertical-align:middle}.authorize-form .authorization-logo img{width:150px;height:150px}.authorize-form .buttons{margin-top:30px}.authorize-form .scope-selector{display:flex;flex-flow:row wrap}.authorize-form .scope-selector>div{flex-grow:1;border-radius:0!important}.authorize-form .scope-selector>div h4{margin-top:0}.authorize-form .scope-selector>div .permissions{display:flex;justify-content:space-evenly}.authorize-form .scope-selector>div .permissions i{display:block;text-align:center;font-size:2em;margin-bottom:5px;color:#00d151}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/4701.25876c58.css";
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
        return new Source("", "@web/dist/css/4701.25876c58.css", "/var/www/cloud/web/dist/css/4701.25876c58.css");
    }
}
