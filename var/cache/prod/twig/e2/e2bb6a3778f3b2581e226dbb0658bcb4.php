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

/* @web/dist/js/678.76373933.js */
class __TwigTemplate_11a0705b0641414563162a09c545475b extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[678],{678:function(t,e,s){s.r(e),s.d(e,{default:function(){return c}});var n=function(){var t=this,e=t._self._c;return e(\"loading-cover\",{staticClass:\"pt-5\",attrs:{loading:!0}})},r=[],u=(s(8743),s(4131)),l={props:[\"targetCloudId\",\"token\"],mounted(){this.\$http.delete(`remove-target-cloud/\${this.targetCloudId}/\${this.token}`,{skipErrorHandler:!0}).then((()=>(0,u.v0)(this.\$t(\"Success\"),this.\$t(\"Your private SUPLA Cloud instance has been unregistered.\")))).catch((()=>(0,u.A2)(this.\$t(\"Error\"),this.\$t(\"Token does not exist\")))).finally((()=>this.\$router.push({name:\"login\"})))}},o=l,a=s(1656),i=(0,a.A)(o,n,r,!1,null,null,null),c=i.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/678.76373933.js";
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
        return new Source("", "@web/dist/js/678.76373933.js", "/var/www/cloud/web/dist/js/678.76373933.js");
    }
}
