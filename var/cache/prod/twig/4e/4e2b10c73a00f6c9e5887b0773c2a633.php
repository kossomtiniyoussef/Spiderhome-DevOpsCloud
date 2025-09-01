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

/* @web/dist/js/1527.8e90bfc7.js */
class __TwigTemplate_b14db3fa453b563887c57137e76028c3 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[1527],{1527:function(t,e,i){i.r(e),i.d(e,{default:function(){return _}});var s=function(){var t=this,e=t._self._c;return e(\"div\",[e(\"div\",{staticClass:\"container\"},[e(\"h5\",[t._v(t._s(t.\$t(\"If you are a developer who wants to provide additional features for SUPLA, create an OAuth application that users can authorize and use.\")))]),e(\"div\",{staticClass:\"form-group\"},[e(\"div\",{staticClass:\"btn-group\"},[e(\"a\",{staticClass:\"btn btn-white\",attrs:{href:\"https://github.com/SUPLA/supla-cloud/wiki/Integrations#oauth-apps\"}},[t._v(\" \"+t._s(t.\$t(\"Full documentation\"))+\" @ GitHub \")]),e(\"a\",{staticClass:\"btn btn-white\",attrs:{href:t._f(\"withBaseUrl\")(\"/api-docs/docs.html\"),target:\"_blank\"}},[t._v(\" \"+t._s(t.\$t(\"API documentation\"))+\" \"),e(\"i\",{staticClass:\"pe-7s-exapnd2\"})])])])]),e(\"carousel-page\",{staticClass:\"my-oauth-apps-page\",attrs:{\"header-i18n\":\"My OAuth apps\",tile:\"my-oauth-app-tile\",endpoint:\"oauth-clients\",\"create-new-label-i18n\":\"Register a new OAuth application\",\"details-route\":\"myOauthApp\",limit:t.userData.limits.oauthClient}})],1)},n=[],l=i(7496),a=function(){var t=this,e=t._self._c;return e(\"square-link\",{staticClass:\"clearfix pointer lift-up yellow\",on:{click:function(e){return t.\$emit(\"click\")}}},[e(\"router-link\",{attrs:{to:t.linkSpec}},[e(\"div\",{staticClass:\"clearfix\"},[e(\"h2\",{staticClass:\"pull-left\"},[t._v(\"ID\"),e(\"strong\",[t._v(t._s(t.model.id)+\" \")])])]),e(\"dl\",{staticClass:\"ellipsis\"},[e(\"dd\",[t._v(t._s(t.\$t(\"Public ID\")))]),e(\"dt\",[t._v(t._s(t._f(\"ellipsis\")(t.model.publicId)))])]),e(\"div\",{staticClass:\"separator\"}),t._v(\" \"+t._s(t.model.name)+\" \")])],1)},r=[],o={props:[\"model\"],computed:{linkSpec(){return this.noLink?{}:{name:\"myOauthApp\",params:{id:this.model.id}}}}},d=o,c=i(1656),u=(0,c.A)(d,a,r,!1,null,null,null),m=u.exports,h=i(2893),p=i(3651),f=i(5295);h[\"default\"].component(\"MyOauthAppTile\",m);var I={components:{CarouselPage:l.A},computed:{...(0,p.aH)(f.\$,[\"userData\"])}},g=I,v=(0,c.A)(g,s,n,!1,null,null,null),_=v.exports},7496:function(t,e,i){i.d(e,{A:function(){return h}});var s=function(){var t=this,e=t._self._c;return e(\"div\",[t.item||t.permanentCarouselView?e(\"div\",[e(\"div\",{staticClass:\"container\"},[e(\"div\",{staticClass:\"row\"},[e(\"div\",{staticClass:\"col-xs-12\"},[e(\"h1\",{staticClass:\"carousel-title\"},[e(\"router-link\",{attrs:{to:{name:t.listRouteName}}},[(t.dontSetPageTitle,e(\"span\",[t._v(t._s(t.\$t(t.headerI18n)))]))])],1),e(\"loading-cover\",{attrs:{loading:!t.items}},[t.items?e(\"div\",[e(\"square-links-carousel-with-filters\",{attrs:{filters:t.filters,tile:t.tile,items:t.items,selected:t.item,\"new-item-tile\":t.createNewLabelI18n},on:{select:t.itemChanged}})],1):t._e()])],1)])]),t.item?e(\"div\",[e(\"hr\"),t.items?e(\"router-view\",{key:`carousel_page_details_\${t.item.id||\"noid\"}`,attrs:{item:t.item},on:{add:function(e){return t.onItemAdded(e)},delete:function(e){return t.onItemDeleted()},update:function(e){return t.onItemUpdated(e)}}}):t._e()],1):t._e()]):e(\"div\",[e(\"list-page\",{attrs:{\"header-i18n\":t.headerI18n,tile:t.tile,endpoint:t.endpoint,\"create-new-label-i18n\":t.createNewLabelI18n,limit:t.limit,filters:t.filters,\"details-route\":t.detailsRoute}})],1)])},n=[],l=(i(8743),i(4271)),a=i(4131),r=i(6083),o=i(1964),d={props:{headerI18n:String,tile:String,filters:String,endpoint:String,createNewLabelI18n:String,detailsRoute:String,listRoute:String,limit:Number,permanentCarouselView:Boolean,dontSetPageTitle:Boolean,idParamName:{type:String,default:\"id\"},newItemFactory:{type:Function,default:()=>({})}},components:{ListPage:r.A,SquareLinksCarouselWithFilters:l.A},data(){return{item:void 0,items:void 0}},mounted(){this.\$http.get(this.endpoint).then((({body:t})=>{if(this.items=t,this.\$route.params[this.idParamName]){const t=this.items.find((t=>t.id==this.\$route.params[this.idParamName]));t?this.itemChanged(t):\"new\"===this.\$route.params[this.idParamName]&&this.itemChanged(this.newItemFactory())}}))},methods:{itemChanged(t){if(!t.id){if(this.limit&&this.items.length>=this.limit)return(0,a.Ul)(\"Error\",\"Limit has been exceeded\");t=this.newItemFactory(),this.\$router.push({name:this.detailsRoute,params:{[this.idParamName]:\"new\"}}).catch((()=>{}))}this.item=t},onItemAdded(t){this.items.push(t),this.item=t,this.\$router.push({name:this.detailsRoute,params:{[this.idParamName]:t.id}})},onItemUpdated(t){const e=this.items.find((e=>t.id==e.id));(0,o.C5)(e,t)},onItemDeleted(){this.items.splice(this.items.indexOf(this.item),1),this.item=void 0,this.\$router.push({name:this.listRouteName})}},computed:{listRouteName(){return this.listRoute||this.detailsRoute+\"s\"}},watch:{\"\$route.params\":{handler(){if(this.\$route.params[this.idParamName]){let t=this.items.find((t=>t.id==this.\$route.params[this.idParamName]));t||(t={}),this.itemChanged(t)}else this.item=void 0},deep:!0}}},c=d,u=i(1656),m=(0,u.A)(c,s,n,!1,null,null,null),h=m.exports},6083:function(t,e,i){i.d(e,{A:function(){return m}});var s=function(){var t=this,e=t._self._c;return e(\"div\",[e(\"div\",{staticClass:\"container\"},[e(\"div\",{staticClass:\"clearfix left-right-header\"},[e(\"div\",[t.subject?t._e():e(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(t.headerI18n)))]),t.subtitleI18n?e(\"h4\",[t._v(t._s(t.\$t(t.subtitleI18n)))]):t._e()]),e(\"div\",{class:t.subject?\"mt-0\":\"\"},[t.createNewLabelI18n?e(\"a\",{staticClass:\"btn btn-green btn-lg btn-wrapped\",on:{click:function(e){return t.createNewItem()}}},[e(\"i\",{staticClass:\"pe-7s-plus\"}),t._v(\" \"+t._s(t.\$t(t.createNewLabelI18n))+\" \")]):t._e()])]),t.filters&&t.items?e(t.filters,{tag:\"component\",staticClass:\"mt-3\",attrs:{items:t.items},on:{\"filter-function\":function(e){t.filterFunction=e,t.filter()},\"compare-function\":function(e){t.compareFunction=e,t.filter()},filter:function(e){return t.filter()}}}):t._e()],1),e(\"loading-cover\",{attrs:{loading:!t.items}},[t.filteredItems?e(\"div\",[t.filteredItems.length?e(\"square-links-grid\",{attrs:{count:t.filteredItems.length}},t._l(t.filteredItems,(function(i){return e(\"div\",{key:i.id},[e(t.tile,{tag:\"component\",attrs:{model:i}})],1)})),0):e(\"empty-list-placeholder\")],1):t._e()])],1)},n=[],l=(i(8743),i(983)),a=i(9094),r=i(2543),o={props:[\"subject\",\"headerI18n\",\"subtitleI18n\",\"tile\",\"filters\",\"endpoint\",\"createNewLabelI18n\",\"detailsRoute\",\"limit\"],data(){return{items:void 0,filteredItems:void 0,filterFunction:()=>!0,compareFunction:()=>-1}},mounted(){let t=this.endpoint;this.subject&&(t=`\${l.paramCase(this.subject.ownSubjectType)}s/\${this.subject.id}/\${t}`),this.\$http.get(t).then((t=>this.items=t.body)).then((()=>this.filter()))},computed:{subjectId(){return this.subject.id}},methods:{createNewItem(){this.detailsRoute?(this.subject&&a.A.addTask(this.detailsRoute+\"Create\",this.subject),this.\$router.push({name:this.detailsRoute,params:{id:\"new\"}})):this.\$emit(\"add\")},filter:(0,r.debounce)((function(){this.filteredItems=this.items?this.items.filter(this.filterFunction):this.items,this.filteredItems&&(this.filteredItems=this.filteredItems.sort(this.compareFunction))}),50)}},d=o,c=i(1656),u=(0,c.A)(d,s,n,!1,null,null,null),m=u.exports},4271:function(t,e,i){i.d(e,{A:function(){return C}});var s=function(){var t=this,e=t._self._c;return e(\"div\",[t.filters&&t.items?e(t.filters,{tag:\"component\",attrs:{items:t.items},on:{\"filter-function\":function(e){t.filterFunction=e,t.filter()},\"compare-function\":function(e){t.compareFunction=e,t.filter()},filter:function(e){return t.filter()}}}):t._e(),t.filteredItems?e(\"square-links-carousel\",{attrs:{tile:t.tile,items:t.filteredItems,selected:t.selected,\"no-links\":t.noLinks,\"new-item-tile\":t.filteredItems.length===t.items.length?t.newItemTile:\"\"},on:{select:function(e){return t.\$emit(\"select\",e)}}}):t._e()],1)},n=[],l=function(){var t=this,e=t._self._c;return t.items?e(\"div\",{staticClass:\"square-links-carousel\"},[t.newItemTile&&!t.frontendConfig.maintenanceMode?e(\"a\",{staticClass:\"btn btn-block btn-black text-center visible-xs\",on:{click:function(e){return t.onItemClick(t.newItem)}}},[e(\"span\",[e(\"i\",{staticClass:\"pe-7s-plus\"}),t._v(\" \"+t._s(t.\$t(t.newItemTile))+\" \")])]):t._e(),t.newItemTile||t.items.length>0?e(\"carousel\",{ref:\"carousel\",attrs:{\"navigation-enabled\":!0,\"pagination-enabled\":!1,\"scroll-per-page\":!1,\"navigation-next-label\":\">\",\"navigation-prev-label\":\"<\",\"per-page-custom\":[[1024,4],[768,3],[600,2],[1,1]]}},[t.showNewItemTile?e(\"slide\",[e(\"square-link\",{staticClass:\"clearfix pointer lift-up black\"},[e(\"a\",{staticClass:\"valign-center text-center\",on:{click:function(e){return t.onItemClick(t.newItem)}}},[e(\"span\",[e(\"i\",{staticClass:\"pe-7s-plus\"}),t._v(\" \"+t._s(t.\$t(t.newItemTile))+\" \")])])])],1):t._e(),t._l(t.items,(function(i){return e(\"slide\",{key:i.id},[e(t.tile,{tag:\"component\",class:t.isSelected(i)?\"selected\":\"\",attrs:{\"no-link\":t.noLinks,model:i},on:{click:function(e){return t.onItemClick(i)}}})],1)}))],2):e(\"empty-list-placeholder\")],1):t._e()},a=[],r=(i(8743),i(7742)),o=i(96),d=i(2893),c=i(7786),u=i(3651),m=i(527),h={components:{Carousel:r.Carousel,Slide:r.Slide,EmptyListPlaceholder:o.A},props:[\"items\",\"selected\",\"tile\",\"newItemTile\",\"noLinks\"],data(){return{selectedIds:[],newItem:{},isXs:(0,c.Ubj)(\"(max-width: 768px)\")}},mounted(){this.updateSelectedItem(),Object.defineProperty(this.\$refs.carousel,\"pageCount\",{get:function(){const t=this.scrollPerPage?Math.ceil(this.slideCount/this.currentPerPage):this.slideCount-this.currentPerPage+1;return t>0?t:this.slideCount>0?1:0}})},computed:{multiple(){return Array.isArray(this.selected)},showNewItemTile(){return this.newItemTile&&!this.isXs&&!this.frontendConfig.maintenanceMode},selectedItemIndex(){return!this.multiple&&this.selected&&this.items.findIndex((t=>this.isSelected(t)))},...(0,u.aH)(m.f,{frontendConfig:\"config\"})},methods:{onItemClick(t){this.multiple?this.isSelected(t)?this.selectedIds.splice(this.selectedIds.indexOf(t.id),1):this.selectedIds.push(t.id):this.selectedIds=[t.id];const e=this.items.filter((t=>this.isSelected(t)));this.\$emit(\"select\",t==this.newItem?{}:this.multiple?e:e[0])},isSelected(t){return this.selectedIds.indexOf(t.id)>=0},updateSelectedItem(){this.multiple?this.selectedIds=this.selected.map((t=>t.id||t)):this.selected&&!this.isSelected(this.selected)?this.selectedIds=[this.selected.id]:this.selected||(this.selectedIds=[])}},watch:{selected(){this.updateSelectedItem()},items(){this.updateSelectedItem()},selectedItemIndex(){this.selected&&!this.multiple&&d[\"default\"].nextTick((()=>{if(this.\$refs.carousel){const t=this.items.findIndex((t=>this.isSelected(t)));let e=t-this.\$refs.carousel.perPage+2;this.showNewItemTile&&++e,e=Math.max(0,Math.min(this.\$refs.carousel.pageCount-1,e)),this.\$refs.carousel.goToPage(e)}}))}}},p=h,f=i(1656),I=(0,f.A)(p,l,a,!1,null,null,null),g=I.exports,v=i(2543),_={components:{SquareLinksCarousel:g},props:[\"items\",\"selected\",\"tile\",\"newItemTile\",\"filters\",\"noLinks\"],data(){return{filteredItems:void 0,filterFunction:()=>!0,compareFunction:()=>-1}},mounted(){this.filter()},methods:{filter:(0,v.debounce)((function(){this.filteredItems=this.items?this.items.filter(this.filterFunction):this.items,this.filteredItems&&(this.filteredItems=this.filteredItems.sort(this.compareFunction))}),50)},watch:{items(){this.filter()}}},w=_,b=(0,f.A)(w,s,n,!1,null,null,null),C=b.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/1527.8e90bfc7.js";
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
        return new Source("", "@web/dist/js/1527.8e90bfc7.js", "/var/www/cloud/web/dist/js/1527.8e90bfc7.js");
    }
}
