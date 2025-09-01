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

/* @web/dist/js/2127.3eda1703.js */
class __TwigTemplate_80231182096da096df1c0a8610378a99 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[2127],{2127:function(e,t,c){c.r(t),c.d(t,{default:function(){return d}});var n=function(){var e=this,t=e._self._c;return t(\"loading-cover\",{staticClass:\"pt-5\",attrs:{loading:!0}})},s=[],u=(c(8743),c(4131)),i={props:{deviceId:String,unlockCode:String},mounted(){this.\$http.patch(\"confirm-device-unlock/\"+this.deviceId,{code:this.unlockCode},{skipErrorHandler:[400,404]}).then((()=>(0,u.v0)(this.\$t(\"Success\"),this.\$t(\"The device has been unlocked.\")))).catch((()=>(0,u.A2)(this.\$t(\"Error\"),this.\$t(\"The device could not be unlocked.\")))).finally((()=>this.\$router.push(\"/\").catch((()=>{}))))}},l=i,o=c(1656),r=(0,o.A)(l,n,s,!1,null,null,null),d=r.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/2127.3eda1703.js";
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
        return new Source("", "@web/dist/js/2127.3eda1703.js", "/var/www/cloud/web/dist/js/2127.3eda1703.js");
    }
}
