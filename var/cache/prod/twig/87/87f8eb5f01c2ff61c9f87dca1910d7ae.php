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

/* @web/dist/js/6077.79e4b9f4.js */
class __TwigTemplate_ff33ff29bb3d68fe3dcac1614bb88781 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[6077],{6077:function(e,s,t){t.r(s),t.d(s,{default:function(){return d}});var n=function(){var e=this,s=e._self._c;return s(\"div\",{staticClass:\"container\"},[s(\"loading-cover\",{attrs:{loading:void 0===e.accessTokens}},[s(\"h2\",[e._v(e._s(e.\$t(\"Active web sessions\")))]),e.accessTokens?s(\"table\",{staticClass:\"table table-striped\"},[s(\"thead\",[s(\"tr\",[s(\"th\",[e._v(e._s(e.\$t(\"Device\")))]),s(\"th\",[e._v(e._s(e.\$t(\"Expires at\")))]),s(\"th\",[e._v(e._s(e.\$t(\"Actions\")))])])]),s(\"tbody\",e._l(e.webappTokens,(function(t){return s(\"tr\",{key:t.id},[s(\"td\",[t.issuerSystem?s(\"span\",[e._v(\" \"+e._s(t.issuerSystem.browserName||e.\$t(\"Unknown browser\"))+\" \"+e._s(t.issuerSystem.browserVersion||\"\")+\" \"+e._s(t.issuerSystem.os||\"\")+\" \"),\"Other\"!==t.issuerSystem.device?s(\"span\",[e._v(e._s(t.issuerSystem.device||\"\"))]):e._e()]):s(\"em\",[e._v(e._s(e.\$t(\"unknown\")))]),t.issuerIp?s(\"span\",[e._v(\"/ \"+e._s(t.issuerIp))]):e._e()]),s(\"td\",[e._v(\" \"+e._s(e._f(\"formatDateTime\")(t.expiresAt))+\" \")]),s(\"td\",[s(\"a\",{staticClass:\"btn btn-default btn-xs\",on:{click:function(s){e.accessTokenToDelete=t}}},[s(\"fa\",{attrs:{icon:\"sign-out\"}}),e._v(\" \"+e._s(e.\$t(\"Log out\"))+\" \")],1)])])})),0)]):e._e(),s(\"h2\",[e._v(e._s(e.\$t(\"Active applications\")))]),e.accessTokens&&e.applicationTokens.length>0?s(\"table\",{staticClass:\"table table-striped\"},[s(\"thead\",[s(\"tr\",[s(\"th\",[e._v(e._s(e.\$t(\"Application\")))]),s(\"th\",[e._v(e._s(e.\$t(\"Expires at\")))]),s(\"th\",[e._v(e._s(e.\$t(\"Actions\")))])])]),s(\"tbody\",e._l(e.applicationTokens,(function(t){return s(\"tr\",{key:t.id},[s(\"td\",[e._v(\" \"+e._s(t.apiClient.name)+\" \")]),s(\"td\",[e._v(\" \"+e._s(e._f(\"formatDateTime\")(t.expiresAt))+\" \")]),s(\"td\")])})),0)]):e.accessTokens?s(\"empty-list-placeholder\"):e._e()],1),e.accessTokenToDelete?s(\"modal-confirm\",{staticClass:\"modal-warning\",attrs:{header:e.\$t(\"Are you sure you want to log out this device?\"),loading:e.deleting},on:{confirm:function(s){return e.deleteAccessToken(e.accessTokenToDelete)},cancel:function(s){e.accessTokenToDelete=void 0}}},[e._v(\" \"+e._s(e.\$t(\"The device that uses this session will loose access to the SUPLA Cloud and will need to reauthenticate.\"))+\" \")]):e._e()],1)},i=[],o=t(4131),a={data(){return{accessTokens:void 0,deleting:!1,accessTokenToDelete:void 0}},mounted(){this.fetchTokens()},methods:{fetchTokens(){return this.accessTokens=void 0,this.\$http.get(\"access-tokens\").then((e=>{this.accessTokens=e.body}))},deleteAccessToken(e){this.deleting=!0,this.\$http.delete(`access-tokens/\${e.id}`).then((()=>(0,o.v0)(this.\$t(\"Success\"),this.\$t(\"Selected device has been logged out.\")))).then((()=>this.fetchTokens())).then((()=>this.accessTokenToDelete=void 0)).finally((()=>this.deleting=!1))}},computed:{webappTokens(){return this.accessTokens?.filter((e=>e.isForWebapp))},applicationTokens(){return this.accessTokens?.filter((e=>!e.isForWebapp))}}},c=a,l=t(1656),r=(0,l.A)(c,n,i,!1,null,\"ae0be674\",null),d=r.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/6077.79e4b9f4.js";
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
        return new Source("", "@web/dist/js/6077.79e4b9f4.js", "/var/www/cloud/web/dist/js/6077.79e4b9f4.js");
    }
}
