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

/* @web/dist/js/103.03280965.js */
class __TwigTemplate_f3350ca232a61c4fa83b864f1136982b extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[103],{103:function(t,i,e){e.r(i),e.d(i,{default:function(){return o}});var a=function(){var t=this,i=t._self._c;return i(\"div\",[i(\"div\",{staticClass:\"container text-center\"},[i(\"h1\",{staticClass:\"nocapitalize\"},[t._v(t._s(t.\$t(t.headerI18n)))]),i(\"i\",{class:[t.icon,\"error-page-icon\"],staticStyle:{\"font-size\":\"160px\"}}),i(\"div\",{staticClass:\"my-3\"},[i(\"h5\",[t._v(t._s(t.\$t(t.messageI18n)))])]),t.guruMeditation?i(\"div\",[t.guruMeditationVisible?t._e():i(\"button\",{staticClass:\"btn btn-link\",attrs:{type:\"button\"},on:{click:function(i){t.guruMeditationVisible=!0}}},[t._v(\" Guru Meditation \"),i(\"i\",{staticClass:\"pe-7s-help1\"})]),t.guruMeditationVisible?i(\"div\",{staticClass:\"well\",staticStyle:{\"max-width\":\"600px\",margin:\"0 auto\"}},[i(\"h3\",{staticClass:\"no-margin-top\"},[t._v(t._s(t.\$t(\"Guru Meditation\")))]),i(\"pre\",[i(\"code\",[t._v(t._s(t.guruMeditation))])])]):t._e()]):t._e(),i(\"div\",{staticClass:\"my-3\"},[i(\"router-link\",{attrs:{to:\"/\"}},[t._v(t._s(t.\$t(\"Start from the homepage.\")))])],1),t._t(\"default\")],2)])},s=[],n={props:[\"headerI18n\",\"messageI18n\",\"icon\",\"guruMeditation\"],data(){return{guruMeditationVisible:!1}}},u=n,l=e(1656),r=(0,l.A)(u,a,s,!1,null,null,null),o=r.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/103.03280965.js";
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
        return new Source("", "@web/dist/js/103.03280965.js", "/var/www/cloud/web/dist/js/103.03280965.js");
    }
}
