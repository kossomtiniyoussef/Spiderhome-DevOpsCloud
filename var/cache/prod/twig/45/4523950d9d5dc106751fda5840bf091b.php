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

/* @web/dist/js/1456.6288ec49.js */
class __TwigTemplate_6510270f6dec2c809d8e683e704a98d2 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[1456],{1456:function(t,e,s){s.r(e),s.d(e,{default:function(){return u}});var a=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"container\"},[e(\"loading-cover\",{attrs:{loading:void 0===t.authAttempts}},[t.authAttempts?e(\"table\",{staticClass:\"table table-striped\"},[e(\"thead\",[e(\"tr\",[e(\"th\",[t._v(t._s(t.\$t(\"Operation\")))]),e(\"th\",[t._v(t._s(t.\$t(\"Date and time\")))]),e(\"th\",[t._v(t._s(t.\$t(\"IP Address\")))])])]),e(\"tbody\",t._l(t.authAttempts,(function(s,a){return e(\"tr\",{key:a},[e(\"td\",[\"AUTHENTICATION_SUCCESS\"===s.event.name?e(\"span\",[e(\"fa\",{staticClass:\"text-success\",attrs:{icon:\"sign-in\",\"fixed-width\":\"\"}}),t._v(\" \"+t._s(t.\$t(\"Authentication successful\"))+\" \")],1):t._e(),\"AUTHENTICATION_FAILURE\"===s.event.name?e(\"span\",[e(\"fa\",{staticClass:\"text-danger\",attrs:{icon:\"sign-in\",\"fixed-width\":\"\"}}),t._v(\" \"+t._s(t.\$t(\"Authentication failure\"))+\" \")],1):t._e(),\"PASSWORD_RESET\"===s.event.name?e(\"span\",[e(\"fa\",{staticClass:\"text-warning\",attrs:{icon:\"key\",\"fixed-width\":\"\"}}),t._v(\" \"+t._s(t.\$t(\"Password reset\"))+\" \")],1):t._e(),\"PASSWORD_CHANGED\"===s.event.name?e(\"span\",[e(\"fa\",{staticClass:\"text-info\",attrs:{icon:\"key\",\"fixed-width\":\"\"}}),t._v(\" \"+t._s(t.\$t(\"Password changed\"))+\" \")],1):t._e()]),e(\"td\",[t._v(t._s(t._f(\"formatDateTime\")(s.createdAt)))]),e(\"td\",[t._v(t._s(s.ipv4))])])})),0)]):t._e()])],1)},n=[],i={data(){return{authAttempts:void 0}},mounted(){this.\$http.get(\"users/current/audit\",{params:{events:[\"AUTHENTICATION_SUCCESS\",\"AUTHENTICATION_FAILURE\",\"PASSWORD_RESET\",\"PASSWORD_CHANGED\"]}}).then((t=>{this.authAttempts=t.body}))}},_=i,r=s(1656),d=(0,r.A)(_,a,n,!1,null,\"4fde63e4\",null),u=d.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/1456.6288ec49.js";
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
        return new Source("", "@web/dist/js/1456.6288ec49.js", "/var/www/cloud/web/dist/js/1456.6288ec49.js");
    }
}
