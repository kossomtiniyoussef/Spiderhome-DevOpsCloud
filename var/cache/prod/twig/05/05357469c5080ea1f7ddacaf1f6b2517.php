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

/* @web/dist/js/6302.26bb149c.js */
class __TwigTemplate_3b2a0096245d378d286beb352d61a619 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[6302],{6302:function(e,t,l){l.r(t),l.d(t,{default:function(){return _}});var s=function(){var e=this,t=e._self._c;return t(\"div\",{staticClass:\"terms-page\"},[t(\"div\",{staticClass:\"wrapper\"},[t(\"regulations-modal\")],1)])},n=[],a=(l(8743),function(){var e=this,t=e._self._c;return t(\"modal\",{staticClass:\"text-left modal-800 display-newlines\",scopedSlots:e._u([{key:\"footer\",fn:function(){},proxy:!0}])},[t(\"div\",[t(\"loading-cover\",{attrs:{loading:!e.rules}},[e.rules?t(\"div\",{domProps:{innerHTML:e._s(e.rules)}}):e._e()])],1)])}),o=[],r={data(){return{rules:\"\"}},mounted(){this.fetch()},methods:{fetch(){this.rules=\"\";let e=\"en\";[\"pl\",\"it\",\"es\",\"fr\",\"ru\",\"pt\",\"de\"].includes(this.\$i18n.locale)&&(e=this.\$i18n.locale),this.\$http.get(`/privacy/privacy_\${e}.html`).then((e=>this.rules=e.body))}},watch:{\"\$i18n.locale\"(){this.fetch()}}},u=r,i=l(1656),c=(0,i.A)(u,a,o,!1,null,null,null),p=c.exports,d={props:[\"value\"],components:{RegulationsModal:p},data(){return{rulesShown:!1}},methods:{goToLoginPage(){this.\$router.push({name:\"login\"})}}},h=d,f=(0,i.A)(h,s,n,!1,null,null,null),_=f.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/6302.26bb149c.js";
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
        return new Source("", "@web/dist/js/6302.26bb149c.js", "/var/www/cloud/web/dist/js/6302.26bb149c.js");
    }
}
