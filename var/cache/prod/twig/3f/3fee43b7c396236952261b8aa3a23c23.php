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

/* @web/dist/js/2152.b148c4c1.js */
class __TwigTemplate_69938fe5ae6293da35af6deb38b5362a extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[2152],{2021:function(e,t,i){i.d(t,{A:function(){return h}});var n=function(){var e=this,t=e._self._c;return t(\"square-link\",{class:`clearfix pointer with-label \${e.backgroundColor}`},[t(\"router-link\",{attrs:{to:e.linkSpec}},[t(\"h3\",[e._v(e._s(e.caption))]),t(\"dl\",[t(\"dd\",[e._v(e._s(e.device.gUIDString))]),t(\"dt\")]),t(\"div\",{staticClass:\"separator invisible\"}),t(\"dl\",[t(\"dd\",[e._v(\"ID\")]),t(\"dt\",[e._v(e._s(e.device.id))]),e.device.comment?t(\"dd\",[e._v(e._s(e.\$t(\"Name\")))]):e._e(),e.device.comment?t(\"dt\",[e._v(e._s(e.device.name))]):e._e(),t(\"dd\",[e._v(e._s(e.\$t(\"SoftVer\")))]),t(\"dt\",[e._v(e._s(e.device.softwareVersion))])]),e.device.locked?e._e():t(\"dl\",{staticClass:\"ellipsis\"},[t(\"dd\",[e._v(e._s(e.\$t(\"Location\")))]),t(\"dt\",[e._v(\"ID\"+e._s(e.device.locationId)+\" \"+e._s(e.location.caption||\"\"))])]),e.device.locked?t(\"div\",{staticClass:\"square-link-label\"},[t(\"span\",{staticClass:\"label label-warning\"},[e._v(e._s(e.\$t(\"Locked\")))])]):t(\"div\",{staticClass:\"square-link-label\"},[e.device.relationsCount&&e.device.relationsCount.channelsWithConflict>0?t(\"span\",{staticClass:\"label label-danger\"},[e._v(e._s(e.\$t(\"Conflict\")))]):e._e(),t(\"ConnectionStatusLabel\",{attrs:{model:e.device}})],1)])],1)},s=[],l=i(3651),a=i(1551),o=i(7982),r=i(4549),c={components:{ConnectionStatusLabel:o.A},props:[\"device\",\"noLink\"],computed:{...(0,l.aH)(a.J,{locations:\"all\"}),location(){return this.locations[this.device.locationId]||{}},caption(){return this.device.comment||this.\$t((0,r.ME)(this.device.name))},linkSpec(){return this.noLink?{}:{name:\"device\",params:{id:this.device.id}}},backgroundColor(){return this.device.relationsCount?.channelsWithConflict>0?\"yellow\":!this.device.enabled||this.device.locked?\"grey\":\"green\"}}},d=c,u=i(1656),v=(0,u.A)(d,n,s,!1,null,null,null),h=v.exports},1846:function(e,t,i){i.d(t,{A:function(){return u}});var n=function(){var e=this,t=e._self._c;return t(\"div\",[t(\"button\",{class:\"devices-registration-button btn btn-outline btn-\"+(e.enabledUntil?\"orange\":\"grey\"),attrs:{type:\"button\",disabled:e.saving},on:{click:function(t){return e.toggle()}}},[t(\"table\",{staticClass:\"table\"},[t(\"tr\",[t(\"td\",[e.saving?t(\"button-loading-dots\"):t(\"i\",{class:e.enabledUntil?\"pe-7s-attention\":\"pe-7s-close-circle\"})],1),t(\"td\",[e.saving?t(\"span\",[e._v(e._s(e.\$t(e.captionI18n)))]):t(\"span\",[e._v(e._s(e.\$t(e.captionI18n))+\": \"),t(\"span\",{staticClass:\"big\"},[e._v(e._s(e.enabledUntil?e.\$t(\"ACTIVE\"):e.\$t(\"INACTIVE\")))])]),e.enabledUntil?t(\"div\",[e._v(e._s(e.\$t(\"valid until\"))+\": \"+e._s(e.enabledUntilCalendar))]):e._e(),e.saving?e._e():t(\"div\",{staticClass:\"small text-muted\"},[e._v(e._s(e.enabledUntil?e.\$t(\"CLICK TO DISABLE\"):e.\$t(\"CLICK TO ENABLE\"))+\" \")])])])])])])},s=[],l=i(730),a=i(4641),o={props:[\"field\",\"captionI18n\"],components:{ButtonLoadingDots:l.A},data(){return{saving:!1,enabledUntil:!1}},computed:{enabledUntilCalendar(){return this.enabledUntil?a.c9.fromISO(this.enabledUntil).toLocaleString(a.c9.DATETIME_SHORT):\"\"}},mounted(){this.loadUserInfo()},methods:{toggle(){this.saving=!0,this.\$http.patch(\"users/current\",{action:\"change:\"+this.field,enable:!this.enabledUntil}).then((({body:e})=>this.enabledUntil=e[this.field])).finally((()=>this.saving=!1))},loadUserInfo(){this.saving=!0,this.\$http.get(\"users/current\").then((({body:e})=>this.enabledUntil=e[this.field])).finally((()=>this.saving=!1))}}},r=o,c=i(1656),d=(0,c.A)(r,n,s,!1,null,null,null),u=d.exports},1083:function(e,t,i){i.r(t),i.d(t,{default:function(){return M}});var n=function(){var e=this,t=e._self._c;return t(\"div\",[t(\"div\",{staticClass:\"container\"},[t(\"div\",{staticClass:\"clearfix left-right-header\"},[t(\"div\",[t(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[e._v(e._s(e.\$t(\"My SUPLA\")))]),t(\"div\",{staticClass:\"form-group\"},[t(\"btn-filters\",{attrs:{id:\"mySuplaListType\",filters:[{label:e.\$t(\"I/O Devices\"),value:\"devices\"},{label:e.\$t(\"Channels\"),value:\"channels\"}]},model:{value:e.listType,callback:function(t){e.listType=t},expression:\"listType\"}})],1)]),t(\"devices-registration-button\",{directives:[{name:\"show\",rawName:\"v-show\",value:!e.frontendConfig.maintenanceMode,expression:\"!frontendConfig.maintenanceMode\"}],attrs:{field:\"ioDevicesRegistrationEnabled\",\"caption-i18n\":\"I/O devices registration\"}})],1)]),\"devices\"===e.listType?t(\"devices-list-page\"):t(\"channel-list-page\")],1)},s=[],l=i(1846),a=function(){var e=this,t=e._self._c;return t(\"div\",[t(\"loading-cover\",{attrs:{loading:!e.devices}},[t(\"div\",{directives:[{name:\"show\",rawName:\"v-show\",value:e.devices&&e.devices.length,expression:\"devices && devices.length\"}],staticClass:\"container\"},[t(\"device-filters\",{on:{\"filter-function\":function(t){e.filterFunction=t},\"compare-function\":function(t){e.compareFunction=t}}})],1),e.filteredDevices&&e.filteredDevices.length||e.showPossibleDevices&&!e.devices.length?t(\"square-links-grid\",{attrs:{count:e.filteredDevices.length+(e.showPossibleDevices?e.possibleDevices.length:0)}},[e._l(e.filteredDevices,(function(e){return t(\"div\",{key:e.id,ref:\"device-tile-\"+e.id,refInFor:!0},[t(\"device-tile\",{attrs:{device:e}})],1)})),e.showPossibleDevices?e._l(e.possibleDevices,(function(i){return t(\"div\",{key:\"possible\"+i.title},[t(\"square-link\",{staticClass:\"grey possible-device\"},[t(\"a\",{staticClass:\"valign-center\",attrs:{href:\"https://www.supla.org\",target:\"_blank\"}},[t(\"span\",[i.icon?t(\"i\",{class:i.icon}):t(\"img\",{attrs:{src:\"/assets/img/\"+i.image,alt:e.\$t(i.title)}}),t(\"h3\",[e._v(e._s(e.\$t(i.title)))]),t(\"p\",[e._v(e._s(e.\$t(i.description)))])])])])],1)})):e._e()],2):e.devices?t(\"empty-list-placeholder\"):e._e()],1)],1)},o=[],r=i(2021),c=i(96),d=function(){var e=this,t=e._self._c;return t(\"div\",{staticClass:\"grid-filters\"},[t(\"btn-filters\",{attrs:{id:\"deviceFiltersSort\",filters:[{label:\"A-Z\",value:\"az\"},{label:e.\$t(\"Last access\"),value:\"lastAccess\"},{label:e.\$t(\"Registered\"),value:\"regDate\"},{label:e.\$t(\"Location\"),value:\"location\"}]},on:{input:function(t){return e.filter()}},model:{value:e.sort,callback:function(t){e.sort=t},expression:\"sort\"}}),t(\"btn-filters\",{attrs:{filters:[{label:e.\$t(\"All\"),value:void 0},{label:e.\$t(\"Enabled\"),value:!0},{label:e.\$t(\"Disabled\"),value:!1}]},on:{input:function(t){return e.filter()}},model:{value:e.enabled,callback:function(t){e.enabled=t},expression:\"enabled\"}}),t(\"btn-filters\",{attrs:{filters:[{label:e.\$t(\"All\"),value:void 0},{label:e.\$t(\"Connected\"),value:!0},{label:e.\$t(\"Disconnected\"),value:!1}]},on:{input:function(t){return e.filter()}},model:{value:e.connected,callback:function(t){e.connected=t},expression:\"connected\"}}),t(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:e.search,expression:\"search\"}],staticClass:\"form-control\",attrs:{type:\"text\",placeholder:e.\$t(\"Search\")},domProps:{value:e.search},on:{input:[function(t){t.target.composing||(e.search=t.target.value)},function(t){return e.filter()}]}})],1)},u=[],v=i(4653),h=i(249),f=i.n(h),p=i(4641),m=i(3651),g=i(1551),b={components:{BtnFilters:v.A},data(){return{sort:\"az\",enabled:void 0,connected:void 0,search:\"\"}},mounted(){this.filter()},methods:{filter(){this.\$emit(\"filter-function\",(e=>this.matches(e))),this.\$emit(\"compare-function\",((e,t)=>this.compare(e,t)))},matches(e){if(void 0!==this.enabled&&this.enabled!=e.enabled)return!1;if(void 0!==this.connected&&this.connected!=e.connected)return!1;if(this.search){const t=this.locations[e.locationId],i=f()([e.id,e.name,e.gUIDString,e.softwareVersion,e.comment,t.id,t.caption].join(\" \")).toLowerCase();return i.indexOf(f()(this.search).toLowerCase())>=0}return!0},compare(e,t){if(\"lastAccess\"===this.sort)return p.c9.fromISO(t.lastConnected).diff(p.c9.fromISO(e.lastConnected)).milliseconds;if(\"regDate\"===this.sort)return p.c9.fromISO(t.regDate).diff(p.c9.fromISO(e.regDate)).milliseconds;if(\"location\"===this.sort){const i=this.locations[e.locationId]||{},n=this.locations[t.locationId]||{};return this.captionForSort(i)<this.captionForSort(n)?-1:1}return this.captionForSort(e)<this.captionForSort(t)?-1:1},captionForSort(e){return f()(e.comment||e.caption||e.name||\"\").toLowerCase().trim()}},computed:{...(0,m.aH)(g.J,{locations:\"all\"})}},_=b,C=i(1656),w=(0,C.A)(_,d,u,!1,null,null,null),y=w.exports,D=i(9729),\$={components:{DeviceFilters:y,DeviceTile:r.A,EmptyListPlaceholder:c.A},data(){return{filterFunction:()=>!0,compareFunction:()=>-1,possibleDevices:[{icon:\"pe-7s-light\",title:\"Lighting\",description:\"With SUPLA you can operate the lights in your home or office\"},{image:\"thermometer.svg\",title:\"Temperature\",description:\"...you can monitor temperature\"},{image:\"gate.svg\",title:\"Doors and gates\",description:\"...open gateways, gates or doors\"},{image:\"window-rollers.svg\",title:\"Roller shutters\",description:\"...open and shut roller shutters\"},{icon:\"pe-7s-radio\",title:\"Home appliances\",description:\"...or control home appliances\"},{icon:\"pe-7s-smile\",title:\"And more\",description:\"All the above and many more can be done from your phone or tablet\"},{icon:\"pe-7s-plane\",title:\"From anywhere\",description:\"SUPLA is available from anywhere at any time, so do not worry, if you forget to turn the lights off next time\"}]}},beforeMount(){this.devicesStore.fetchAll(!0)},computed:{showPossibleDevices(){return this.filteredDevices&&this.devices.length<3&&this.filteredDevices.length===this.devices.length},...(0,m.n2)(D.s),...(0,m.aH)(D.s,{devices:\"list\"}),filteredDevices(){const e=this.devices?this.devices.filter(this.filterFunction):this.devices;return e&&e.sort(this.compareFunction),e}}},A=\$,k=(0,C.A)(A,a,o,!1,null,null,null),I=k.exports,S=function(){var e=this,t=e._self._c;return t(\"div\",[t(\"loading-cover\",{attrs:{loading:!e.channels}},[t(\"div\",{directives:[{name:\"show\",rawName:\"v-show\",value:e.channels&&e.channels.length,expression:\"channels && channels.length\"}],staticClass:\"container\"},[t(\"channel-filters\",{on:{\"filter-function\":function(t){e.filterFunction=t},\"compare-function\":function(t){e.compareFunction=t}}})],1),e.channels&&e.channels.length?t(\"div\",[e.filteredChannels.length?t(\"square-links-grid\",{attrs:{count:e.filteredChannels.length}},e._l(e.filteredChannels,(function(e){return t(\"div\",{key:e.id},[t(\"channel-tile\",{attrs:{model:e}})],1)})),0):t(\"empty-list-placeholder\")],1):e.channels?t(\"empty-list-placeholder\"):e._e()],1)],1)},L=[],F=i(398),x=i(1741),U=i(6126),T={components:{ChannelTile:x.A,ChannelFilters:F.A},data(){return{filterFunction:()=>!0,compareFunction:()=>-1}},computed:{...(0,m.aH)(U.p,{channels:\"list\"}),filteredChannels(){const e=this.channels.filter(this.filterFunction).filter((e=>!e.config.hideInChannelsList));return e.sort(this.compareFunction),e}}},E=T,O=(0,C.A)(E,S,L,!1,null,null,null),P=O.exports,N=i(527),H={components:{ChannelListPage:P,BtnFilters:v.A,DevicesListPage:I,DevicesRegistrationButton:l.A},data(){return{listType:\"devices\"}},computed:{...(0,m.aH)(N.f,{frontendConfig:\"config\"})}},q=H,B=(0,C.A)(q,n,s,!1,null,null,null),M=B.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/2152.b148c4c1.js";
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
        return new Source("", "@web/dist/js/2152.b148c4c1.js", "/var/www/cloud/web/dist/js/2152.b148c4c1.js");
    }
}
