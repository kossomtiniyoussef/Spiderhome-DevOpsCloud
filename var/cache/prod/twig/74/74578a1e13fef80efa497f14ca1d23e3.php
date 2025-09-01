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

/* @web/dist/js/478.249a3907.js */
class __TwigTemplate_d47292823b0784ab3283c8c093326d08 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[478,103,847],{478:function(t,e,s){s.r(e),s.d(e,{default:function(){return H}});var r=function(){var t=this,e=t._self._c;return e(\"page-container\",{attrs:{error:t.error}},[e(\"div\",{staticClass:\"container\"},[e(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(\" SUPLA Apps \"),t.app?e(\"span\",[t._v(\" — \"),e(\"span\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.app.name))])]):t._e()])]),e(\"loading-cover\",{attrs:{loading:void 0===t.apps}},[t.apps&&t.apps.length?e(\"div\",[e(\"transition\",{attrs:{name:\"fade-router\"}},[t.id||t.app?t._e():e(\"div\",[t.filteredApps.length?e(\"div\",[e(\"square-links-grid\",{attrs:{count:t.filteredApps.length}},t._l(t.filteredApps,(function(t){return e(\"div\",{key:t.id},[e(\"public-app-tile\",{attrs:{app:t}})],1)})),0)],1):e(\"empty-list-placeholder\")],1)]),e(\"transition\",{attrs:{name:\"fade-router\"}},[t.app?e(\"div\",[e(\"div\",{staticClass:\"container form-group\"},[e(\"router-link\",{attrs:{to:{name:\"publicApps\"}}},[t._v(\" « \"+t._s(t.\$t(\"Back to apps list\"))+\" \")])],1),e(\"public-app-details\",{attrs:{app:t.app}})],1):t._e()])],1):t._e(),t.apps&&!t.apps.length?e(\"div\",{staticClass:\"container\"},[e(\"public-apps-catalog-not-registered-message\")],1):t._e()])],1)},i=[],a=function(){var t=this,e=t._self._c,s=t._self._setupProxy;return e(s.WholeScreenMessage,{attrs:{icon:\"pe-7s-mouse\",\"header-i18n\":\"Your private SUPLA Cloud is not registered.\"}},[e(\"i18n-t\",{attrs:{keypath:\"If you want to integrate your Cloud with public OAuth applications, you must {registerYourSuplaCloudLink}.\",tag:\"p\"},scopedSlots:t._u([{key:\"registerYourSuplaCloudLink\",fn:function(){return[e(\"a\",{attrs:{href:\"https://cloud.supla.org/register-cloud\"}},[t._v(t._s(t.\$t(\"Register your SUPLA Cloud\")))])]},proxy:!0}])}),e(\"i18n-t\",{attrs:{keypath:\"If you wish to see the available integrations, go to {0}.\",tag:\"p\"}},[e(\"a\",{attrs:{href:\"https://cloud.supla.org/apps\"}},[t._v(\"cloud.supla.org/apps\")])]),e(\"p\",[t._v(\" \"+t._s(t.\$t(\"Otherwise go to the homepage.\"))+\" \"),e(\"router-link\",{attrs:{to:\"/\"}},[t._v(t._s(t.\$t(\"Start from the homepage.\")))])],1)],1)},n=[],o=s(5341),l={__name:\"public-apps-catalog-not-registered-message\",setup(t){return{__sfc:!0,WholeScreenMessage:o.A}}},p=l,u=s(1656),c=(0,u.A)(p,a,n,!1,null,null,null),d=c.exports,f=function(){var t=this,e=t._self._c;return e(\"square-link\",{staticClass:\"clearfix pointer blue public-app\"},[e(\"router-link\",{attrs:{to:t.linkSpec}},[e(\"img\",{staticClass:\"app-icon\",attrs:{alt:\"Logo\",src:`https://www.supla.org/assets/img/AD/\${t.app.id}.webp`}}),e(\"h3\",[t._v(t._s(t.app.name))]),e(\"p\",[e(\"i18n-text\",{attrs:{text:t.app.description}})],1)])],1)},h=[],_=function(){var t=this,e=t._self._c;return e(\"span\",[t.html?e(\"span\",{domProps:{innerHTML:t._s(t.translatedText)}}):e(\"span\",[t._v(t._s(t.translatedText))])])},v=[],g={props:[\"text\",\"html\"],computed:{translatedText(){if(this.text){if(\"string\"===typeof this.text)return this.text;const t=this.\$i18n.locale;return this.text[t]||this.text[\"en\"]||this.text[\"pl\"]||this.text[Object.keys(this.text)[0]]}return\"\"}}},x=g,m=(0,u.A)(x,_,v,!1,null,null,null),b=m.exports,w={components:{I18nText:b},props:[\"app\",\"noLink\"],computed:{linkSpec(){return this.noLink?{}:{name:\"publicApps\",params:{id:this.app.id}}}}},A=w,C=(0,u.A)(A,f,h,!1,null,null,null),k=C.exports,y=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"container app-details-page\"},[e(\"div\",{staticClass:\"row\"},[e(\"div\",{staticClass:\"col-sm-3\"},[e(\"img\",{staticClass:\"app-image\",attrs:{src:\"https://www.supla.org/assets/img/AD/\"+t.app.id}})]),e(\"div\",{staticClass:\"col-sm-9\"},[e(\"i18n-text\",{attrs:{text:t.app.longDescription||t.app.description,html:\"true\"}})],1)]),t.app.defaultScope?e(\"div\",{staticClass:\"row\"},[e(\"div\",{staticClass:\"col-xs-12\"},[e(\"h3\",[t._v(t._s(t.\$t(\"Application requirements\")))]),e(\"oauth-scope-preview\",{attrs:{\"desired-scopes\":t.app.defaultScope}})],1)]):t._e(),e(\"div\",{staticClass:\"row\"},[e(\"div\",{staticClass:\"col-sm-12 text-center\"},[t.app.websiteUrl?e(\"a\",{staticClass:\"btn btn-lg btn-white\",attrs:{href:t.app.websiteUrl}},[e(\"i\",{staticClass:\"pe-7s-global\"}),t._v(\" \"+t._s(t.\$t(\"Visit app webpage\"))+\" \")]):t._e()])])])},S=[],\$=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"form-group clearfix\"},[e(\"div\",{staticClass:\"list-group scope-selector\"},t._l(t.desiredAvailableScopes,(function(s){return e(\"div\",{key:s.label,staticClass:\"list-group-item col-xs-12 col-sm-6\"},[e(\"h4\",[t._v(t._s(t.\$t(s.label)))]),e(\"div\",{staticClass:\"permissions\"},t._l(s.suffixes,(function(s){return e(\"div\",{key:s},[e(\"i\",{class:\"pe-7s-\"+t.icons[s]}),t._v(\" \"+t._s(t.\$t(t.scopeSuffixLabels[s]))+\" \")])})),0)])})),0)])},I=[],T=s(2628),M=s(2543),L={props:[\"desiredScopes\"],data(){return{desiredAvailableScopes:[],scopeSuffixLabels:T.x0,icons:{r:\"look\",rw:\"edit\",ea:\"power\",access:\"moon\",webhook:\"call\"}}},mounted(){const t=(0,T.wA)((0,T.o0)(this.desiredScopes)),e=(0,M.cloneDeep)(T.nF);e.forEach((e=>e.suffixes=e.suffixes.filter((s=>-1!==t.indexOf((0,T.IW)(e,s)))))),this.desiredAvailableScopes=e.filter((t=>t.suffixes.length>0))},methods:{scopeId:T.IW}},P=L,E=(0,u.A)(P,\$,I,!1,null,null,null),O=E.exports,q={props:[\"app\"],components:{I18nText:b,OauthScopePreview:O},data(){return{error:void 0}},methods:{},computed:{oauthLink(){const t=\"https://cloud.supla.org\";return`\${t}/oauth/v2/auth?client_id=\${this.app.clientId}&redirect_uri=\${this.app.defaultRedirectUri}&scope=\${this.app.defaultScope}&response_type=code`}}},D=q,R=(0,u.A)(D,y,S,!1,null,null,null),U=R.exports,z=s(1366),V={props:[\"id\"],components:{PageContainer:z.A,PublicAppDetails:U,PublicAppTile:k,PublicAppsCatalogNotRegisteredMessage:d},data(){return{app:void 0,apps:void 0,error:void 0,loadedApp:void 0}},computed:{filteredApps(){return this.apps}},mounted(){this.\$http.get(\"public-oauth-apps\",{skipErrorHandler:[406]}).then((({body:t})=>this.apps=t)).then((()=>this.displayRequestedApp())).catch((t=>this.apps=t.status))},methods:{displayRequestedApp(){this.id?(this.app=this.apps.filter((t=>t.id==this.id))[0],this.app||(this.error=404)):this.app=void 0}},watch:{id(){this.displayRequestedApp()}}},W=V,B=(0,u.A)(W,r,i,!1,null,null,null),H=B.exports},847:function(t,e,s){s.r(e),s.d(e,{default:function(){return u}});var r=function(){var t=this,e=t._self._c;return e(\"error-page\",{attrs:{\"header-i18n\":\"Are you lost?\",\"message-i18n\":\"The server has returned an HTTP 404 Error. It means that the item you are looking for does not exist.\",icon:\"pe-7s-way\"}})},i=[],a=s(103),n={components:{ErrorPage:a[\"default\"]}},o=n,l=s(1656),p=(0,l.A)(o,r,i,!1,null,null,null),u=p.exports},103:function(t,e,s){s.r(e),s.d(e,{default:function(){return p}});var r=function(){var t=this,e=t._self._c;return e(\"div\",[e(\"div\",{staticClass:\"container text-center\"},[e(\"h1\",{staticClass:\"nocapitalize\"},[t._v(t._s(t.\$t(t.headerI18n)))]),e(\"i\",{class:[t.icon,\"error-page-icon\"],staticStyle:{\"font-size\":\"160px\"}}),e(\"div\",{staticClass:\"my-3\"},[e(\"h5\",[t._v(t._s(t.\$t(t.messageI18n)))])]),t.guruMeditation?e(\"div\",[t.guruMeditationVisible?t._e():e(\"button\",{staticClass:\"btn btn-link\",attrs:{type:\"button\"},on:{click:function(e){t.guruMeditationVisible=!0}}},[t._v(\" Guru Meditation \"),e(\"i\",{staticClass:\"pe-7s-help1\"})]),t.guruMeditationVisible?e(\"div\",{staticClass:\"well\",staticStyle:{\"max-width\":\"600px\",margin:\"0 auto\"}},[e(\"h3\",{staticClass:\"no-margin-top\"},[t._v(t._s(t.\$t(\"Guru Meditation\")))]),e(\"pre\",[e(\"code\",[t._v(t._s(t.guruMeditation))])])]):t._e()]):t._e(),e(\"div\",{staticClass:\"my-3\"},[e(\"router-link\",{attrs:{to:\"/\"}},[t._v(t._s(t.\$t(\"Start from the homepage.\")))])],1),t._t(\"default\")],2)])},i=[],a={props:[\"headerI18n\",\"messageI18n\",\"icon\",\"guruMeditation\"],data(){return{guruMeditationVisible:!1}}},n=a,o=s(1656),l=(0,o.A)(n,r,i,!1,null,null,null),p=l.exports},1366:function(t,e,s){s.d(e,{A:function(){return v}});var r=function(){var t=this,e=t._self._c;return e(\"div\",[403==t.error?e(\"error-403\"):404==t.error?e(\"error-404\"):t._t(\"default\")],2)},i=[],a=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"container text-center\"},[e(\"h1\",{staticClass:\"nocapitalize\"},[t._v(t._s(t.\$t(\"Seems like a secret place\")))]),e(\"i\",{staticClass:\"pe-7s-door-lock error-page-icon\",staticStyle:{\"font-size\":\"160px\"}}),e(\"h5\",[t._v(t._s(t.\$t(\"The server has returned an HTTP 403 Error. It means that you are not authorized to display the item you are looking for.\")))])])},n=[],o={},l=o,p=s(1656),u=(0,p.A)(l,a,n,!1,null,null,null),c=u.exports,d=s(847),f={props:[\"error\"],components:{Error403:c,Error404:d[\"default\"]},watch:{error(){this.error?document.body.setAttribute(\"class\",\"red\"):document.body.removeAttribute(\"class\")}}},h=f,_=(0,p.A)(h,r,i,!1,null,null,null),v=_.exports},5341:function(t,e,s){s.d(e,{A:function(){return p}});var r=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"message\"},[e(\"i\",{class:t.icon}),e(\"h1\",[t._v(t._s(t.\$t(t.headerI18n)))]),t.message?e(\"p\",[t._v(t._s(t.message))]):t._e(),t._t(\"default\")],2)},i=[],a={props:[\"icon\",\"headerI18n\",\"message\"]},n=a,o=s(1656),l=(0,o.A)(n,r,i,!1,null,\"19b91b71\",null),p=l.exports},2628:function(t,e,s){s.d(e,{IW:function(){return i},nF:function(){return r},o0:function(){return o},wA:function(){return l},x0:function(){return a}});s(8743);const r=[{prefix:\"account\",suffixes:[\"r\",\"rw\"],label:\"Account\"},{prefix:\"channels\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Channels\"},{prefix:\"channelgroups\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Channel groups\"},{prefix:\"scenes\",suffixes:[\"r\",\"rw\",\"ea\"],label:\"Scenes\"},{prefix:\"directlinks\",suffixes:[\"r\",\"rw\"],label:\"Direct links\"},{prefix:\"iodevices\",suffixes:[\"r\",\"rw\"],label:\"I/O Devices\"},{prefix:\"clientapps\",suffixes:[\"r\",\"rw\"],label:\"Client’s Apps\"},{prefix:\"accessids\",suffixes:[\"r\",\"rw\"],label:\"Access Identifiers\"},{prefix:\"locations\",suffixes:[\"r\",\"rw\"],label:\"Locations\"},{prefix:\"schedules\",suffixes:[\"r\",\"rw\"],label:\"Schedules\"},{prefix:\"offline\",suffixes:[\"access\"],label:\"Offline access\"},{prefix:\"state\",suffixes:[\"webhook\"],label:\"State webhook\"},{prefix:\"mqtt\",suffixes:[\"broker\"],label:\"MQTT Broker\"}];function i(t,e){return`\${t.prefix}\${e?\"_\"+e:\"\"}`}const a={r:\"Read\",rw:\"Modification\",ea:\"Action execution\",access:\"Account access when you are unavailable\",webhook:\"Be notified when your channels change state\",broker:\"Access to all of your devices through MQTT Broker\"},n=\" \";function o(t){return t.split(n)}function l(t){const e=t.filter((t=>t.match(/.+_rw\$/)));return e.forEach((e=>{const s=e.substr(0,e.length-1);-1===t.indexOf(s)&&t.push(s)})),t}}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/478.249a3907.js";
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
        return new Source("", "@web/dist/js/478.249a3907.js", "/var/www/cloud/web/dist/js/478.249a3907.js");
    }
}
