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

/* @web/dist/css/3709.574646b0.css */
class __TwigTemplate_0dc5e26de045829ec2f4548b5b54ea5f extends Template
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
        yield ".channel-icon{line-height:0}.channel-icon img{max-width:100%}.channel-state-table-hvac[data-v-0326d6aa]{font-size:1.3em}.arrow-container[data-v-0326d6aa]{display:inline-block;margin:0 5px}.arrow-container .arrow[data-v-0326d6aa]{color:#00d151}.arrow-container .arrow.cooling[data-v-0326d6aa]{animation:passing-down-0326d6aa 2s linear infinite;color:#003c77}.arrow-container .arrow.heating[data-v-0326d6aa]{animation:passing-up-0326d6aa 2s linear infinite;color:#f30}.progress[data-v-0326d6aa]{height:2px;max-width:50%;margin:10px auto}@keyframes passing-down-0326d6aa{0%{transform:translateY(-50%);opacity:0}50%{transform:translateY(0);opacity:1}to{transform:translateY(50%);opacity:0}}@keyframes passing-up-0326d6aa{0%{transform:translateY(50%);opacity:0}50%{transform:translateY(0);opacity:1}to{transform:translateY(-50%);opacity:0}}.channel-state-table dl{margin-bottom:0}.channel-state-table dl dd,.channel-state-table dl dt{display:inline}.channel-state-table dl dt:after{display:block;content:\"\"}.channel-state-table .rgb-color-preview{display:inline-block;height:10px;width:40px;border-radius:5px}.channel-state-table .channel-state-labels .label{display:inline-block;margin-top:5px}.channel-state-table .channel-state-icons>span{display:inline-block;padding:0 5px;font-size:1.3em}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/3709.574646b0.css";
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
        return new Source("", "@web/dist/css/3709.574646b0.css", "/var/www/cloud/web/dist/css/3709.574646b0.css");
    }
}
