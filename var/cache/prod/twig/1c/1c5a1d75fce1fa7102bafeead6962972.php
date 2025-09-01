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

/* @web/dist/css/2152.50f38bc3.css */
class __TwigTemplate_fdc1ae084142d9d4d4a2d73f5ffe23cb extends Template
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
        yield ".devices-registration-button{min-height:62px}.devices-registration-button .table{margin:0}.devices-registration-button i{font-size:3em;margin-right:10px}.devices-registration-button label{vertical-align:super;margin:0}.devices-registration-button .vue-switcher{vertical-align:text-top}.devices-registration-button .help-block{font-size:.7em}.btn-filters .btn-group-filters{margin-left:.5em}.possible-device a{text-align:center}.possible-device a img{width:70px;height:auto;margin-top:8px}.possible-device a i{font-size:70px}.possible-device a p{color:#606060}.channel-icon{line-height:0}.channel-icon img{max-width:100%}.action-trigger-indicator{width:16px;height:16px;border-radius:4px;border:1px solid #606060}.action-trigger-indicator .action-trigger-indicator-button{border:1px solid #606060;width:8px;height:8px;border-radius:50%;margin-top:3px;margin-left:3px}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/2152.50f38bc3.css";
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
        return new Source("", "@web/dist/css/2152.50f38bc3.css", "/var/www/cloud/web/dist/css/2152.50f38bc3.css");
    }
}
