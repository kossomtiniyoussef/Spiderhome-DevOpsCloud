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

/* @web/dist/js/4701.68a49561.js */
class __TwigTemplate_d3f7559cba8d88d894376a88971e2914 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[4701],{4701:function(e,s,t){t.r(s),t.d(s,{default:function(){return p}});var i=function(){var e=this,s=e._self._c;return s(\"div\",{directives:[{name:\"title\",rawName:\"v-title\",value:e.\$t(\"OAuth authorization\"),expression:\"\$t('OAuth authorization')\"}]},[s(\"div\",{staticClass:\"authorize-form\"},[s(\"div\",{staticClass:\"authorization-logo\"},[s(\"span\",{staticClass:\"app-name\"},[e._v(e._s(e.clientName))]),e._m(0),s(\"img\",{attrs:{src:t(7503),alt:\"SUPLA\"}})]),s(\"h3\",{staticClass:\"text-center\"},[e._v(e._s(e.\$t(\"Authorize the application, so that it can access your account.\")))]),s(\"div\",{staticClass:\"form-group clearfix\"},[s(\"div\",{staticClass:\"list-group scope-selector\"},e._l(e.desiredAvailableScopes,(function(t){return s(\"div\",{key:t.label,staticClass:\"list-group-item\"},[s(\"h4\",[e._v(e._s(e.\$t(t.label)))]),s(\"div\",{staticClass:\"permissions\"},e._l(t.suffixes,(function(i){return s(\"div\",{key:`\${t.prefix}_\${i}`,staticClass:\"text-center mx-1\"},[s(\"i\",{class:\"pe-7s-\"+e.icons[i]}),e._v(\" \"+e._s(e.\$t(e.scopeSuffixLabels[i]))+\" \"),e.additionalInfo[`\${t.prefix}_\${i}`]?s(\"div\",{staticClass:\"small\"},[e._v(\" \"+e._s(e.\$t(e.additionalInfo[`\${t.prefix}_\${i}`]))+\" \")]):e._e()])})),0)])})),0)]),s(\"div\",{staticClass:\"alert alert-info\"},[s(\"span\",{staticClass:\"pe-7s-info\"}),e._v(\" \"+e._s(e.\$t(\"After granting the access, you can always remove it by adjusting the settings in your account settings section.\"))+\" \")]),s(\"div\",{staticClass:\"buttons\"},[e._t(\"default\")],2)])])},a=[function(){var e=this,s=e._self._c;return s(\"span\",{staticClass:\"arrow\"},[s(\"span\",{staticClass:\"pe-7s-link\"})])}],r=t(2628),n=t(2543),l=t(4549),o={props:[\"desiredScopes\",\"clientName\",\"locale\"],data(){return{desiredAvailableScopes:[],scopeSuffixLabels:r.x0,additionalInfo:{account_r:\"access to your e-mail address\"},icons:{r:\"look\",rw:\"edit\",ea:\"power\",access:\"moon\",webhook:\"call\",broker:\"speaker\"}}},mounted(){const e=(0,r.wA)((0,r.o0)(this.desiredScopes)),s=(0,n.cloneDeep)(r.nF);s.forEach((s=>s.suffixes=s.suffixes.filter((t=>-1!==e.indexOf((0,r.IW)(s,t)))))),this.desiredAvailableScopes=s.filter((e=>e.suffixes.length>0)),this.locale&&(0,l.A1)(this.locale)},methods:{scopeId:r.IW}},c=o,f=t(1656),u=(0,f.A)(c,i,a,!1,null,null,null),p=u.exports},2628:function(e,s,t){t.d(s,{IW:function(){return a},nF:function(){return i},o0:function(){return l},wA:function(){return o},x0:function(){return r}});t(8743);const i=[{prefix:\"account\",suffixes:[\"r\",\"rw\"],label:\"Account\"},{prefix:\"channels\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Channels\"},{prefix:\"channelgroups\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Channel groups\"},{prefix:\"scenes\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Scenes\"},{prefix:\"directlinks\",suffixes:[\"r\",\"rw\"],label:\"Direct links\"},{prefix:\"iodevices\",suffixes:[\"r\",\"rw\"],label:\"I/O Devices\"},{prefix:\"clientapps\",suffixes:[\"r\",\"rw\"],label:\"Client’s Apps\"},{prefix:\"accessids\",suffixes:[\"r\",\"rw\"],label:\"Access Identifiers\"},{prefix:\"locations\",suffixes:[\"r\",\"rw\"],label:\"Locations\"},{prefix:\"schedules\",suffixes:[\"r\",\"rw\"],label:\"Schedules\"},{prefix:\"offline\",suffixes:[\"access\"],label:\"Offline access\"},{prefix:\"state\",suffixes:[\"webhook\"],label:\"State webhook\"},{prefix:\"mqtt\",suffixes:[\"broker\"],label:\"MQTT Broker\"}];function a(e,s){return`\${e.prefix}\${s?\"_\"+s:\"\"}`}const r={r:\"Read\",rw:\"Modification\",ea:\"Action execution\",access:\"Account access when you are unavailable\",webhook:\"Be notified when your channels change state\",broker:\"Access to all of your devices through MQTT Broker\"},n=\" \";function l(e){return e.split(n)}function o(e){const s=e.filter((e=>e.match(/.+_rw\$/)));return s.forEach((s=>{const t=s.substr(0,s.length-1);-1===e.indexOf(t)&&e.push(t)})),e}},7503:function(e,s,t){e.exports=t.p+\"img/logo.b68428ad.svg\"}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/4701.68a49561.js";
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
        return new Source("", "@web/dist/js/4701.68a49561.js", "/var/www/cloud/web/dist/js/4701.68a49561.js");
    }
}
