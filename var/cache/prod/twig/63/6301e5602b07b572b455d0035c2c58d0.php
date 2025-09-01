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

/* @web/dist/js/9156.84493d72.js */
class __TwigTemplate_f692083801fb83223ee967409d3b68fa extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[9156],{9156:function(t,s,e){e.r(s),e.d(s,{default:function(){return p}});var a=function(){var t=this,s=t._self._c,e=t._self._setupProxy;return s(\"div\",[s(\"div\",{staticClass:\"container\"},[s(\"div\",{staticClass:\"clearfix left-right-header\"},[s(\"div\",[s(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(\"Integrations\")))]),s(\"h4\",[t._v(t._s(t.\$t(\"Thanks to integrations, you can easily add new features to your account using solutions provided by external suppliers, developers or by yourself.\")))])]),s(\"div\",[s(\"a\",{staticClass:\"btn btn-white mb-3 mt-4\",attrs:{href:\"https://cloud.supla.org/apps\",target:\"_blank\"}},[t._v(t._s(t.\$t(\"See available integrations\")))])])]),s(\"div\",{staticClass:\"form-group\"},[s(\"div\",{staticClass:\"btn-filters\"},[s(\"div\",{staticClass:\"btn-group btn-group-filters\"},[s(\"router-link\",{staticClass:\"btn\",attrs:{to:{name:\"integrations.myOauthApps\"}}},[t._v(\" \"+t._s(t.\$t(\"My OAuth apps\"))+\" \")]),e.frontendConfig.config.mqttBrokerEnabled?s(\"router-link\",{staticClass:\"btn\",attrs:{to:{name:\"integrations.mqtt\"}}},[t._v(\" \"+t._s(t.\$t(\"MQTT Broker\"))+\" \")]):t._e()],1)])])]),s(\"router-view\")],1)},n=[],r=e(527),i={__name:\"integrations-page\",setup(t){const s=(0,r.f)();return{__sfc:!0,frontendConfig:s}}},o=i,l=e(1656),u=(0,l.A)(o,a,n,!1,null,null,null),p=u.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/9156.84493d72.js";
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
        return new Source("", "@web/dist/js/9156.84493d72.js", "/var/www/cloud/web/dist/js/9156.84493d72.js");
    }
}
