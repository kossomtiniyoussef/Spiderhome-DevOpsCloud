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

/* @web/dist/js/332.8b9e414a.js */
class __TwigTemplate_89147d4293e40dae17d74ff9e6c4df5b extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[332],{6643:function(t,e,i){i.r(e),i.d(e,{default:function(){return T}});var n=function(){var t=this,e=t._self._c;return e(\"list-page\",{attrs:{\"header-i18n\":\"Reactions\",tile:\"reaction-tile\",\"subtitle-i18n\":\"This is the list of configured reactions. If you want to add a new reaction, go to the channel details that should trigger it.\",endpoint:\"reactions?include=owningChannel,subject\"}})},s=[],l=i(2893),o=i(6083),a=i(1427);l[\"default\"].component(\"ReactionTile\",a.A);var r={components:{ListPage:o.A}},E=r,c=i(1656),u=(0,c.A)(E,n,s,!1,null,null,null),T=u.exports},1427:function(t,e,i){i.d(e,{A:function(){return R}});var n=function(){var t=this,e=t._self._c;return e(\"square-link\",{class:\"clearfix pointer lift-up \"+(t.model.enabled?\"green\":\"grey\"),on:{click:function(e){return t.\$emit(\"click\")}}},[e(\"router-link\",{staticClass:\"text-center\",attrs:{to:{name:\"channel.reactions.details\",params:{id:this.model.owningChannel.id,reactionId:this.model.id}}}},[e(\"h2\",{staticClass:\"owning-channel-caption\"},[t._v(t._s(t.owningChannelCaption))]),e(\"h3\",[t._v(t._s(t.triggerCaption))]),e(\"fa\",{attrs:{icon:\"chevron-down\"}}),e(\"h4\",[t._v(\" \"+t._s(t.actionCaption(t.model.action,t.model))+\" \"+t._s(t.subjectCaption)+\" \")])],1)],1)},s=[],l=i(7498),o=i(7802),a=i(198),r=i(2379),E={methods:{actionCaption:r.r},props:[\"model\"],computed:{triggerCaption(){return(0,o.qk)(this.model)},owningChannelCaption(){return(0,a.oK)(this.model.owningChannel)},subjectCaption(){return this.model.subject.ownSubjectType===l.A.NOTIFICATION?\"\":this.model.subject.caption||`ID\${this.model.subject.id} \${this.\$t(this.model.subject.function.caption)}`}}},c=E,u=i(1656),T=(0,u.A)(c,n,s,!1,null,\"84a99ab6\",null),R=T.exports},6645:function(t,e,i){i.d(e,{A:function(){return E}});var n,s,l={name:\"TransitionExpand\",functional:!0,render(t,e){const i={props:{name:\"expand\"},on:{afterEnter(t){t.style.height=\"auto\"},enter(t){const{width:e}=getComputedStyle(t);t.style.width=e,t.style.position=\"absolute\",t.style.visibility=\"hidden\",t.style.height=\"auto\";const{height:i}=getComputedStyle(t);t.style.width=null,t.style.position=null,t.style.visibility=null,t.style.height=0,setTimeout((()=>{t.style.height=i}))},leave(t){const{height:e}=getComputedStyle(t);t.style.height=e,setTimeout((()=>{t.style.height=0}))}}};return t(\"transition\",i,e.children)}},o=l,a=i(1656),r=(0,a.A)(o,n,s,!1,null,\"1a42188e\",null),E=r.exports},6083:function(t,e,i){i.d(e,{A:function(){return T}});var n=function(){var t=this,e=t._self._c;return e(\"div\",[e(\"div\",{staticClass:\"container\"},[e(\"div\",{staticClass:\"clearfix left-right-header\"},[e(\"div\",[t.subject?t._e():e(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(t.headerI18n)))]),t.subtitleI18n?e(\"h4\",[t._v(t._s(t.\$t(t.subtitleI18n)))]):t._e()]),e(\"div\",{class:t.subject?\"mt-0\":\"\"},[t.createNewLabelI18n?e(\"a\",{staticClass:\"btn btn-green btn-lg btn-wrapped\",on:{click:function(e){return t.createNewItem()}}},[e(\"i\",{staticClass:\"pe-7s-plus\"}),t._v(\" \"+t._s(t.\$t(t.createNewLabelI18n))+\" \")]):t._e()])]),t.filters&&t.items?e(t.filters,{tag:\"component\",staticClass:\"mt-3\",attrs:{items:t.items},on:{\"filter-function\":function(e){t.filterFunction=e,t.filter()},\"compare-function\":function(e){t.compareFunction=e,t.filter()},filter:function(e){return t.filter()}}}):t._e()],1),e(\"loading-cover\",{attrs:{loading:!t.items}},[t.filteredItems?e(\"div\",[t.filteredItems.length?e(\"square-links-grid\",{attrs:{count:t.filteredItems.length}},t._l(t.filteredItems,(function(i){return e(\"div\",{key:i.id},[e(t.tile,{tag:\"component\",attrs:{model:i}})],1)})),0):e(\"empty-list-placeholder\")],1):t._e()])],1)},s=[],l=(i(8743),i(983)),o=i(9094),a=i(2543),r={props:[\"subject\",\"headerI18n\",\"subtitleI18n\",\"tile\",\"filters\",\"endpoint\",\"createNewLabelI18n\",\"detailsRoute\",\"limit\"],data(){return{items:void 0,filteredItems:void 0,filterFunction:()=>!0,compareFunction:()=>-1}},mounted(){let t=this.endpoint;this.subject&&(t=`\${l.paramCase(this.subject.ownSubjectType)}s/\${this.subject.id}/\${t}`),this.\$http.get(t).then((t=>this.items=t.body)).then((()=>this.filter()))},computed:{subjectId(){return this.subject.id}},methods:{createNewItem(){this.detailsRoute?(this.subject&&o.A.addTask(this.detailsRoute+\"Create\",this.subject),this.\$router.push({name:this.detailsRoute,params:{id:\"new\"}})):this.\$emit(\"add\")},filter:(0,a.debounce)((function(){this.filteredItems=this.items?this.items.filter(this.filterFunction):this.items,this.filteredItems&&(this.filteredItems=this.filteredItems.sort(this.compareFunction))}),50)}},E=r,c=i(1656),u=(0,c.A)(E,n,s,!1,null,null,null),T=u.exports},7498:function(t,e){const i=Object.freeze({CHANNEL:\"channel\",CHANNEL_GROUP:\"channelGroup\",SCENE:\"scene\",SCHEDULE:\"schedule\",NOTIFICATION:\"notification\",OTHER:\"other\"});e.A=i},5064:function(t,e){const i=Object.freeze({UNSUPPORTED:-1,NONE:0,SCENE:2e3,SCHEDULE:2010,NOTIFICATION:2020,CONTROLLINGTHEGATEWAYLOCK:10,CONTROLLINGTHEGATE:20,CONTROLLINGTHEGARAGEDOOR:30,THERMOMETER:40,HUMIDITY:42,HUMIDITYANDTEMPERATURE:45,OPENINGSENSOR_GATEWAY:50,OPENINGSENSOR_GATE:60,OPENINGSENSOR_GARAGEDOOR:70,NOLIQUIDSENSOR:80,CONTROLLINGTHEDOORLOCK:90,OPENINGSENSOR_DOOR:100,CONTROLLINGTHEROLLERSHUTTER:110,CONTROLLINGTHEROOFWINDOW:115,OPENINGSENSOR_ROLLERSHUTTER:120,OPENINGSENSOR_ROOFWINDOW:125,POWERSWITCH:130,LIGHTSWITCH:140,DIMMER:180,RGBLIGHTING:190,DIMMERANDRGBLIGHTING:200,DEPTHSENSOR:210,DISTANCESENSOR:220,OPENINGSENSOR_WINDOW:230,HOTELCARDSENSOR:235,ALARM_ARMAMENT_SENSOR:236,MAILSENSOR:240,WINDSENSOR:250,PRESSURESENSOR:260,RAINSENSOR:270,WEIGHTSENSOR:280,WEATHER_STATION:290,STAIRCASETIMER:300,ELECTRICITYMETER:310,IC_ELECTRICITYMETER:315,IC_GASMETER:320,IC_WATERMETER:330,IC_HEATMETER:340,THERMOSTAT:400,THERMOSTATHEATPOLHOMEPLUS:410,HVAC_THERMOSTAT:420,HVAC_THERMOSTAT_HEAT_COOL:422,HVAC_THERMOSTAT_DIFFERENTIAL:425,HVAC_DOMESTIC_HOT_WATER:426,VALVEOPENCLOSE:500,VALVEPERCENTAGE:510,GENERAL_PURPOSE_MEASUREMENT:520,GENERAL_PURPOSE_METER:530,ACTION_TRIGGER:700,DIGIGLASS_HORIZONTAL:800,DIGIGLASS_VERTICAL:810,CONTROLLINGTHEFACADEBLIND:900,TERRACE_AWNING:910,PROJECTOR_SCREEN:920,CURTAIN:930,VERTICAL_BLIND:940,ROLLER_GARAGE_DOOR:950,PUMPSWITCH:960,HEATORCOLDSOURCESWITCH:970});e.A=i}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/332.8b9e414a.js";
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
        return new Source("", "@web/dist/js/332.8b9e414a.js", "/var/www/cloud/web/dist/js/332.8b9e414a.js");
    }
}
