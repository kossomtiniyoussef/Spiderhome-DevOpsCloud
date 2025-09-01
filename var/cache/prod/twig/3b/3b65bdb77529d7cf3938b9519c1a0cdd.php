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

/* @web/dist/js/6947.f2eb3414.js */
class __TwigTemplate_8cca83f1e4a35b2f2fab649e9423f6a8 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[6947],{6947:function(t,n,s){s.r(n),s.d(n,{default:function(){return l}});var e=function(){var t=this,n=t._self._c;return n(\"loading-cover\",{staticClass:\"pt-5\",attrs:{loading:!0}})},o=[],a=(s(8743),s(4131)),u={props:[\"token\"],mounted(){this.\$http.patch(\"confirm/\"+this.token,{},{skipErrorHandler:[400]}).then((()=>(0,a.v0)(this.\$t(\"Success\"),this.\$t(\"Account has been activated. You can Sign In now.\")))).catch((()=>(0,a.A2)(this.\$t(\"Error\"),this.\$t(\"Token does not exist\")))).finally((()=>this.\$router.push({name:\"login\"})))}},i=u,r=s(1656),c=(0,r.A)(i,e,o,!1,null,null,null),l=c.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/6947.f2eb3414.js";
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
        return new Source("", "@web/dist/js/6947.f2eb3414.js", "/var/www/cloud/web/dist/js/6947.f2eb3414.js");
    }
}
