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

/* @web/dist/js/safety.c9681315.js */
class __TwigTemplate_c99bb557c5e6667ea80fc743c7bb6745 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[8533],{6771:function(t,s,a){a.r(s),a.d(s,{default:function(){return c}});var e=function(){var t=this,s=t._self._c;return s(\"div\",[s(\"div\",{staticClass:\"container\"},[s(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(\"Security\")))]),s(\"div\",{staticClass:\"form-group\"},[s(\"div\",{staticClass:\"btn-filters\"},[s(\"div\",{staticClass:\"btn-group btn-group-filters\"},[s(\"router-link\",{staticClass:\"btn\",attrs:{to:{name:\"safety.log\"}}},[t._v(\" \"+t._s(t.\$t(\"Security log\"))+\" \")]),s(\"router-link\",{staticClass:\"btn\",attrs:{to:{name:\"safety.accessTokens\"}}},[t._v(\" \"+t._s(t.\$t(\"Active sessions\"))+\" \")]),s(\"router-link\",{staticClass:\"btn\",attrs:{to:{name:\"safety.authorizedOAuthApps\"}}},[t._v(\" \"+t._s(t.\$t(\"Applications with access\"))+\" \")]),s(\"router-link\",{staticClass:\"btn\",attrs:{to:{name:\"safety.personalTokens\"}}},[t._v(\" \"+t._s(t.\$t(\"Personal access tokens\"))+\" \")]),s(\"router-link\",{staticClass:\"btn\",attrs:{to:{name:\"safety.changePassword\"}}},[t._v(\" \"+t._s(t.\$t(\"Change Password\"))+\" \")])],1)])])]),s(\"router-view\")],1)},n=[],r={},i=r,l=a(1656),o=(0,l.A)(i,e,n,!1,null,null,null),c=o.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/safety.c9681315.js";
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
        return new Source("", "@web/dist/js/safety.c9681315.js", "/var/www/cloud/web/dist/js/safety.c9681315.js");
    }
}
