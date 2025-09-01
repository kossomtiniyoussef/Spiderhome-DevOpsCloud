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

/* @web/dist/js/847.c9f52bac.js */
class __TwigTemplate_cc89b53dd439df4f02869ad4ecddf153 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[847,103],{847:function(t,e,i){i.r(e),i.d(e,{default:function(){return c}});var a=function(){var t=this,e=t._self._c;return e(\"error-page\",{attrs:{\"header-i18n\":\"Are you lost?\",\"message-i18n\":\"The server has returned an HTTP 404 Error. It means that the item you are looking for does not exist.\",icon:\"pe-7s-way\"}})},s=[],n=i(103),r={components:{ErrorPage:n[\"default\"]}},u=r,o=i(1656),l=(0,o.A)(u,a,s,!1,null,null,null),c=l.exports},103:function(t,e,i){i.r(e),i.d(e,{default:function(){return l}});var a=function(){var t=this,e=t._self._c;return e(\"div\",[e(\"div\",{staticClass:\"container text-center\"},[e(\"h1\",{staticClass:\"nocapitalize\"},[t._v(t._s(t.\$t(t.headerI18n)))]),e(\"i\",{class:[t.icon,\"error-page-icon\"],staticStyle:{\"font-size\":\"160px\"}}),e(\"div\",{staticClass:\"my-3\"},[e(\"h5\",[t._v(t._s(t.\$t(t.messageI18n)))])]),t.guruMeditation?e(\"div\",[t.guruMeditationVisible?t._e():e(\"button\",{staticClass:\"btn btn-link\",attrs:{type:\"button\"},on:{click:function(e){t.guruMeditationVisible=!0}}},[t._v(\" Guru Meditation \"),e(\"i\",{staticClass:\"pe-7s-help1\"})]),t.guruMeditationVisible?e(\"div\",{staticClass:\"well\",staticStyle:{\"max-width\":\"600px\",margin:\"0 auto\"}},[e(\"h3\",{staticClass:\"no-margin-top\"},[t._v(t._s(t.\$t(\"Guru Meditation\")))]),e(\"pre\",[e(\"code\",[t._v(t._s(t.guruMeditation))])])]):t._e()]):t._e(),e(\"div\",{staticClass:\"my-3\"},[e(\"router-link\",{attrs:{to:\"/\"}},[t._v(t._s(t.\$t(\"Start from the homepage.\")))])],1),t._t(\"default\")],2)])},s=[],n={props:[\"headerI18n\",\"messageI18n\",\"icon\",\"guruMeditation\"],data(){return{guruMeditationVisible:!1}}},r=n,u=i(1656),o=(0,u.A)(r,a,s,!1,null,null,null),l=o.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/847.c9f52bac.js";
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
        return new Source("", "@web/dist/js/847.c9f52bac.js", "/var/www/cloud/web/dist/js/847.c9f52bac.js");
    }
}
