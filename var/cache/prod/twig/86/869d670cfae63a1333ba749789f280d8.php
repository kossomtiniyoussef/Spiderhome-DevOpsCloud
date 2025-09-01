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

/* @web/dist/css/2508.d1b80b68.css */
class __TwigTemplate_3078e65fc021cdb3626dff982909fb2d extends Template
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
        yield "@media only screen and (min-width:992px){.home-page{margin-top:50px}}.home-page h1{font-size:72px;line-height:72px;margin-bottom:25px}@media only screen and (max-width:768px){.home-page h1{font-size:48px}}.home-page .step{margin-top:20px}.home-page .step .roof{height:110px;overflow:hidden}.home-page .step .basement{background:#ffe836;padding:20px;padding-top:0;border-bottom-left-radius:15px;border-bottom-right-radius:15px}.home-page .step .basement h2{margin-top:-35px;text-align:center}@media only screen and (min-width:500px){.home-page .step .basement h2{margin-top:-30px}}@media only screen and (min-width:560px){.home-page .step .basement h2{margin-top:-25px}}@media only screen and (min-width:600px){.home-page .step .basement h2{margin-top:-20px}}@media only screen and (min-width:670px){.home-page .step .basement h2{margin-top:0}}@media only screen and (min-width:992px){.home-page .step .basement h2{margin-top:-30px}}@media only screen and (min-width:1200px){.home-page .step .basement h2{margin-top:-20px}}.home-page .step .basement input[type=text]{background:transparent;border:none;border-bottom:1px solid rgba(0,2,4,.25);width:calc(100% + 40px);line-height:36px;padding:0 20px;margin-left:-20px;margin-top:8px;font-size:16px}.home-page .step .basement label{font-size:13px;font-weight:400;color:rgba(0,2,4,.6);line-height:26px}.home-page .step:last-child .basement{background:#00d151;color:#fff}.home-page .step:last-child .basement input[type=text]{border-color:hsla(0,0%,100%,.8)}.home-page .step:last-child .basement label{color:hsla(0,0%,100%,.9)}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/2508.d1b80b68.css";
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
        return new Source("", "@web/dist/css/2508.d1b80b68.css", "/var/www/cloud/web/dist/css/2508.d1b80b68.css");
    }
}
