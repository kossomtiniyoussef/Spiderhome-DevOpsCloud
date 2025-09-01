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

/* @web/dist/css/478.802a6b95.css */
class __TwigTemplate_1bed7ca82c54e33e06c63a5c310fe14f extends Template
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
        yield ".message[data-v-19b91b71]{padding-top:5%;text-align:center}.message i[data-v-19b91b71]{font-size:200px;display:inline-block;margin-bottom:40px}.message p[data-v-19b91b71]{font-size:17px;font-weight:300;margin-top:10px;opacity:.9}.public-app .app-icon{max-width:100px;max-height:60px;float:right;margin-left:3px;margin-bottom:3px}.public-app h3{white-space:normal!important}.scope-selector .list-group-item{border-radius:0!important}.scope-selector .list-group-item h4{margin-top:0}.scope-selector .list-group-item:nth-child(2n){border-left:0}.scope-selector .list-group-item:last-child:nth-child(odd){width:100%}.scope-selector .list-group-item .permissions{display:flex;justify-content:space-evenly}.scope-selector .list-group-item .permissions i{display:block;text-align:center;font-size:2em;margin-bottom:5px;color:#00d151}.app-details-page img{max-width:100%}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/478.802a6b95.css";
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
        return new Source("", "@web/dist/css/478.802a6b95.css", "/var/www/cloud/web/dist/css/478.802a6b95.css");
    }
}
