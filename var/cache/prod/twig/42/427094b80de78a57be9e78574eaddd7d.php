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

/* @web/dist/js/6854.1f9ba257.js */
class __TwigTemplate_a326e4b7dc30e62fffa06af81cedb5af extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[6854],{2787:function(e,t,s){s.d(t,{A:function(){return u}});var i=function(){var e=this,t=e._self._c;return t(\"span\",[e.scopesLabel?t(\"span\",[e._v(e._s(e.scopesLabel))]):t(\"em\",{staticClass:\"text-muted\"},[e._v(e._s(e.\$t(\"None\")))])])},n=[],o=(s(8743),s(2628)),a={props:[\"scope\"],computed:{scopes(){return(0,o.wA)((0,o.o0)(this.scope))},scopesLabel(){const e=this.scopes,t=[];for(let s of o.nF){const i=[];for(let t of s.suffixes)-1!==e.indexOf((0,o.IW)(s,t))&&i.push(o.x0[t]);if(i.includes(\"Read\")&&i.includes(\"Modification\")&&i.splice(i.indexOf(\"Read\"),1),i.length){let e=i.map((e=>this.\$t(e))).join(\", \");t.push(`\${this.\$t(s.label)} (\${e})`)}}return t.join(\", \")}}},r=a,c=s(1656),l=(0,c.A)(r,i,n,!1,null,null,null),u=l.exports},6854:function(e,t,s){s.r(t),s.d(t,{default:function(){return u}});var i=function(){var e=this,t=e._self._c;return t(\"div\",{staticClass:\"container\"},[t(\"h5\",[e._v(e._s(e.\$t(\"This is the list of applications you have granted access to your account.\")))]),t(\"loading-cover\",{attrs:{loading:!e.authorizedApps}},[e.authorizedApps&&e.authorizedApps.length?t(\"table\",{staticClass:\"table table-striped\"},[t(\"thead\",[t(\"tr\",[t(\"th\",[e._v(e._s(e.\$t(\"Name\")))]),t(\"th\",[e._v(e._s(e.\$t(\"Scope\")))]),t(\"th\",[e._v(e._s(e.\$t(\"Authorized\")))]),t(\"th\")])]),t(\"tbody\",e._l(e.authorizedApps,(function(s){return t(\"tr\",{key:s.id},[t(\"td\",[e._v(e._s(s.apiClient.name))]),t(\"td\",[t(\"oauth-scope-label\",{attrs:{scope:s.scope}})],1),t(\"td\",[e._v(e._s(e._f(\"formatDateTime\")(s.authorizationDate)))]),t(\"td\",{staticClass:\"text-right\"},[t(\"button\",{staticClass:\"btn btn-red btn-xs\",attrs:{type:\"button\"},on:{click:function(t){e.appToRevoke=s}}},[t(\"fa\",{attrs:{icon:\"times-circle\"}}),e._v(\" \"+e._s(e.\$t(\"Revoke\"))+\" \")],1)])])})),0)]):e.authorizedApps?t(\"empty-list-placeholder\"):e._e()],1),e.appToRevoke?t(\"modal-confirm\",{staticClass:\"modal-warning\",attrs:{header:e.\$t(\"Are you sure you want to revoke permissions granted to this OAuth application?\"),loading:e.revoking},on:{confirm:function(t){return e.revokeApp(e.appToRevoke)},cancel:function(t){e.appToRevoke=void 0}}},[e._v(\" \"+e._s(e.\$t(\"{applicationName} will not be able to interact with your account until you grant the access again.\",{applicationName:e.appToRevoke.apiClient.name}))+\" \")]):e._e()],1)},n=[],o=s(2787),a={components:{OauthScopeLabel:o.A},data(){return{authorizedApps:void 0,appToRevoke:void 0,revoking:!1}},mounted(){this.\$http.get(\"oauth-authorized-clients?include=client\").then((e=>{this.authorizedApps=e.body}))},methods:{revokeApp(e){this.revoking=!0,this.\$http.delete(\"oauth-authorized-clients/\"+e.id).then((()=>this.authorizedApps.splice(this.authorizedApps.indexOf(e),1))).then((()=>this.appToRevoke=void 0)).finally((()=>this.revoking=!1))}}},r=a,c=s(1656),l=(0,c.A)(r,i,n,!1,null,null,null),u=l.exports},2628:function(e,t,s){s.d(t,{IW:function(){return n},nF:function(){return i},o0:function(){return r},wA:function(){return c},x0:function(){return o}});s(8743);const i=[{prefix:\"account\",suffixes:[\"r\",\"rw\"],label:\"Account\"},{prefix:\"channels\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Channels\"},{prefix:\"channelgroups\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Channel groups\"},{prefix:\"scenes\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Scenes\"},{prefix:\"directlinks\",suffixes:[\"r\",\"rw\"],label:\"Direct links\"},{prefix:\"iodevices\",suffixes:[\"r\",\"rw\"],label:\"I/O Devices\"},{prefix:\"clientapps\",suffixes:[\"r\",\"rw\"],label:\"Client’s Apps\"},{prefix:\"accessids\",suffixes:[\"r\",\"rw\"],label:\"Access Identifiers\"},{prefix:\"locations\",suffixes:[\"r\",\"rw\"],label:\"Locations\"},{prefix:\"schedules\",suffixes:[\"r\",\"rw\"],label:\"Schedules\"},{prefix:\"offline\",suffixes:[\"access\"],label:\"Offline access\"},{prefix:\"state\",suffixes:[\"webhook\"],label:\"State webhook\"},{prefix:\"mqtt\",suffixes:[\"broker\"],label:\"MQTT Broker\"}];function n(e,t){return`\${e.prefix}\${t?\"_\"+t:\"\"}`}const o={r:\"Read\",rw:\"Modification\",ea:\"Action execution\",access:\"Account access when you are unavailable\",webhook:\"Be notified when your channels change state\",broker:\"Access to all of your devices through MQTT Broker\"},a=\" \";function r(e){return e.split(a)}function c(e){const t=e.filter((e=>e.match(/.+_rw\$/)));return t.forEach((t=>{const s=t.substr(0,t.length-1);-1===e.indexOf(s)&&e.push(s)})),e}}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/6854.1f9ba257.js";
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
        return new Source("", "@web/dist/js/6854.1f9ba257.js", "/var/www/cloud/web/dist/js/6854.1f9ba257.js");
    }
}
