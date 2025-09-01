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

/* @web/dist/js/9600.fc423618.js */
class __TwigTemplate_305e44ff48e5b3933e68efd6dfff2581 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[9600],{9600:function(t,e,s){s.r(e),s.d(e,{default:function(){return o}});var a=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"container text-center\"},[e(\"h1\",{staticClass:\"nocapitalize\"},[t._v(t._s(t.\$t(\"Update in progress\")))]),e(\"i\",{staticClass:\"pe-7s-tools error-page-icon\",staticStyle:{\"font-size\":\"160px\"}}),e(\"h4\",[t._v(t._s(t.\$t(\"After the update, the application will be faster, more comfortable, more powerful... Just better!\")))]),e(\"h5\",[t._v(t._s(t.\$t(\"Be right back!\")))])])},l=[],r={},i=r,n=s(1656),c=(0,n.A)(i,a,l,!1,null,null,null),o=c.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/9600.fc423618.js";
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
        return new Source("", "@web/dist/js/9600.fc423618.js", "/var/www/cloud/web/dist/js/9600.fc423618.js");
    }
}
