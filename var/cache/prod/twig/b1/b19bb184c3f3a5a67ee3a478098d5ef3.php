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

/* @web/dist/js/2508.06d39d23.js */
class __TwigTemplate_cbebc0fe751c69ca12bb52ff6f346ee7 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[2508],{2508:function(t,e,s){s.r(e),s.d(e,{default:function(){return p}});var a=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"container home-page\"},[e(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(\"Start Here\")))]),e(\"p\",{staticClass:\"display-newlines\"},[t._v(t._s(t.\$t(\"WELCOME_MESSAGE\")))]),e(\"div\",{staticClass:\"row\"},[e(\"div\",{staticClass:\"col-md-6 step\"},[t._m(0),e(\"div\",{staticClass:\"basement\"},[e(\"h2\",[t._v(\"supla-dev\")]),e(\"p\",[t._v(t._s(t.\$t(\"Enter the data below in the settings of your control device (I/O Device).\")))]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.suplaServerHost,expression:\"suplaServerHost\"}],attrs:{type:\"text\",readonly:\"\"},domProps:{value:t.suplaServerHost},on:{input:function(e){e.target.composing||(t.suplaServerHost=e.target.value)}}}),e(\"label\",[t._v(t._s(t.\$t(\"Server address\")))]),e(\"loading-cover\",{attrs:{loading:t.loading}},[t.location?e(\"div\",[e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.location.id,expression:\"location.id\"}],attrs:{type:\"text\",readonly:\"\"},domProps:{value:t.location.id},on:{input:function(e){e.target.composing||t.\$set(t.location,\"id\",e.target.value)}}}),e(\"label\",[t._v(t._s(t.\$t(\"Location Identifier\")))]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.location.password,expression:\"location.password\"}],attrs:{type:\"text\",readonly:\"\"},domProps:{value:t.location.password},on:{input:function(e){e.target.composing||t.\$set(t.location,\"password\",e.target.value)}}}),e(\"label\",[t._v(t._s(t.\$t(\"Password\")))])]):t.loading?t._e():e(\"div\",{staticClass:\"alert alert-warning\"},[e(\"i18n-t\",{attrs:{keypath:\"No location enabled. Go to {locationsListLink} or {newLocationLink}.\"},scopedSlots:t._u([{key:\"locationsListLink\",fn:function(){return[e(\"router-link\",{attrs:{to:{name:\"locations\"}}},[t._v(t._s(t.\$t(\"Locations\")))])]},proxy:!0},{key:\"newLocationLink\",fn:function(){return[e(\"router-link\",{attrs:{to:{name:\"location\",params:{id:\"new\"}}}},[t._v(t._s(t.\$t(\"Create New Location\")))])]},proxy:!0}])})],1)])],1)]),e(\"div\",{staticClass:\"col-md-6 step\"},[t._m(1),e(\"div\",{staticClass:\"basement\"},[e(\"h2\",[t._v(\"supla-client\")]),e(\"p\",[t._v(t._s(t.\$t(\"Enter the data below in your mobile SUPLA application on your smartphone.\")))]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.suplaServerHost,expression:\"suplaServerHost\"}],attrs:{type:\"text\",readonly:\"\"},domProps:{value:t.suplaServerHost},on:{input:function(e){e.target.composing||(t.suplaServerHost=e.target.value)}}}),e(\"label\",[t._v(t._s(t.\$t(\"Server address\")))]),e(\"loading-cover\",{attrs:{loading:t.loading}},[t.accessId?e(\"div\",[e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.accessId.id,expression:\"accessId.id\"}],attrs:{type:\"text\",readonly:\"\"},domProps:{value:t.accessId.id},on:{input:function(e){e.target.composing||t.\$set(t.accessId,\"id\",e.target.value)}}}),e(\"label\",[t._v(t._s(t.\$t(\"Access Identifier\")))]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.accessId.password,expression:\"accessId.password\"}],attrs:{type:\"text\",readonly:\"\"},domProps:{value:t.accessId.password},on:{input:function(e){e.target.composing||t.\$set(t.accessId,\"password\",e.target.value)}}}),e(\"label\",{staticClass:\"password\"},[t._v(t._s(t.\$t(\"Password\")))])]):t.loading?t._e():e(\"div\",{staticClass:\"alert alert-warning\"},[e(\"i18n-t\",{attrs:{keypath:\"No access identifier enabled. Go to {accessIdsListLink} or {newAccessIdLink}.\"},scopedSlots:t._u([{key:\"accessIdsListLink\",fn:function(){return[e(\"router-link\",{attrs:{to:{name:\"accessIds\"}}},[t._v(t._s(t.\$t(\"Access Identifiers\")))])]},proxy:!0},{key:\"newAccessIdLink\",fn:function(){return[e(\"router-link\",{attrs:{to:{name:\"accessId\",params:{id:\"new\"}}}},[t._v(t._s(t.\$t(\"Create New Access Identifier\")))])]},proxy:!0}])})],1)])],1)])])])},o=[function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"roof\"},[e(\"img\",{attrs:{src:s(4374),alt:\"\"}})])},function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"roof\"},[e(\"img\",{attrs:{src:s(6149),alt:\"\"}})])}],n=s(3651),i=s(527),r={data(){return{location:void 0,accessId:void 0,loading:!0}},mounted(){this.\$http.get(\"locations?include=accessids,password\").then((t=>{const e=t.body.filter((t=>t.enabled));for(let s of e){const t=s.accessIds.filter((t=>t.enabled));if(t.length){this.location=s,this.accessId=t[0];break}}!this.location&&e.length&&(this.location=e[0])})).finally((()=>this.loading=!1))},computed:{suplaServerHost(){return this.frontendConfig.suplaUrl.replace(/https?:\\/\\//,\"\")},...(0,n.aH)(i.f,{frontendConfig:\"config\"})}},l=r,c=s(1656),d=(0,c.A)(l,a,o,!1,null,null,null),p=d.exports},4374:function(t,e,s){t.exports=s.p+\"img/step-1.760bafa7.svg\"},6149:function(t,e,s){t.exports=s.p+\"img/step-2.f836dfd7.svg\"}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/2508.06d39d23.js";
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
        return new Source("", "@web/dist/js/2508.06d39d23.js", "/var/www/cloud/web/dist/js/2508.06d39d23.js");
    }
}
