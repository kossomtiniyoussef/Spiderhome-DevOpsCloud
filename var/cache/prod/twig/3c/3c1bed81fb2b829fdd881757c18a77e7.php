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

/* @web/dist/js/3163.49073db5.js */
class __TwigTemplate_71664851d25f02ced08769fb8949e2f6 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[3163],{5784:function(e,t,i){i.r(t),i.d(t,{default:function(){return f}});var s=function(){var e=this,t=e._self._c;return t(\"carousel-page\",{attrs:{\"header-i18n\":\"Channel groups\",tile:\"channel-group-tile\",filters:\"channel-group-filters\",endpoint:\"channel-groups\",\"create-new-label-i18n\":\"Add new channel group\",limit:e.userData.limits.channelGroup,\"details-route\":\"channelGroup\"}})},n=[],l=i(7496),r=i(3394),a=i(5672),o=i(2893),d=i(3651),c=i(5295);o[\"default\"].component(\"ChannelGroupTile\",r.A),o[\"default\"].component(\"ChannelGroupFilters\",a.A);var u={components:{CarouselPage:l.A},computed:{...(0,d.aH)(c.\$,[\"userData\"])}},m=u,h=i(1656),p=(0,h.A)(m,s,n,!1,null,null,null),f=p.exports},7496:function(e,t,i){i.d(t,{A:function(){return h}});var s=function(){var e=this,t=e._self._c;return t(\"div\",[e.item||e.permanentCarouselView?t(\"div\",[t(\"div\",{staticClass:\"container\"},[t(\"div\",{staticClass:\"row\"},[t(\"div\",{staticClass:\"col-xs-12\"},[t(\"h1\",{staticClass:\"carousel-title\"},[t(\"router-link\",{attrs:{to:{name:e.listRouteName}}},[(e.dontSetPageTitle,t(\"span\",[e._v(e._s(e.\$t(e.headerI18n)))]))])],1),t(\"loading-cover\",{attrs:{loading:!e.items}},[e.items?t(\"div\",[t(\"square-links-carousel-with-filters\",{attrs:{filters:e.filters,tile:e.tile,items:e.items,selected:e.item,\"new-item-tile\":e.createNewLabelI18n},on:{select:e.itemChanged}})],1):e._e()])],1)])]),e.item?t(\"div\",[t(\"hr\"),e.items?t(\"router-view\",{key:`carousel_page_details_\${e.item.id||\"noid\"}`,attrs:{item:e.item},on:{add:function(t){return e.onItemAdded(t)},delete:function(t){return e.onItemDeleted()},update:function(t){return e.onItemUpdated(t)}}}):e._e()],1):e._e()]):t(\"div\",[t(\"list-page\",{attrs:{\"header-i18n\":e.headerI18n,tile:e.tile,endpoint:e.endpoint,\"create-new-label-i18n\":e.createNewLabelI18n,limit:e.limit,filters:e.filters,\"details-route\":e.detailsRoute}})],1)])},n=[],l=(i(8743),i(4271)),r=i(4131),a=i(6083),o=i(1964),d={props:{headerI18n:String,tile:String,filters:String,endpoint:String,createNewLabelI18n:String,detailsRoute:String,listRoute:String,limit:Number,permanentCarouselView:Boolean,dontSetPageTitle:Boolean,idParamName:{type:String,default:\"id\"},newItemFactory:{type:Function,default:()=>({})}},components:{ListPage:a.A,SquareLinksCarouselWithFilters:l.A},data(){return{item:void 0,items:void 0}},mounted(){this.\$http.get(this.endpoint).then((({body:e})=>{if(this.items=e,this.\$route.params[this.idParamName]){const e=this.items.find((e=>e.id==this.\$route.params[this.idParamName]));e?this.itemChanged(e):\"new\"===this.\$route.params[this.idParamName]&&this.itemChanged(this.newItemFactory())}}))},methods:{itemChanged(e){if(!e.id){if(this.limit&&this.items.length>=this.limit)return(0,r.Ul)(\"Error\",\"Limit has been exceeded\");e=this.newItemFactory(),this.\$router.push({name:this.detailsRoute,params:{[this.idParamName]:\"new\"}}).catch((()=>{}))}this.item=e},onItemAdded(e){this.items.push(e),this.item=e,this.\$router.push({name:this.detailsRoute,params:{[this.idParamName]:e.id}})},onItemUpdated(e){const t=this.items.find((t=>e.id==t.id));(0,o.C5)(t,e)},onItemDeleted(){this.items.splice(this.items.indexOf(this.item),1),this.item=void 0,this.\$router.push({name:this.listRouteName})}},computed:{listRouteName(){return this.listRoute||this.detailsRoute+\"s\"}},watch:{\"\$route.params\":{handler(){if(this.\$route.params[this.idParamName]){let e=this.items.find((e=>e.id==this.\$route.params[this.idParamName]));e||(e={}),this.itemChanged(e)}else this.item=void 0},deep:!0}}},c=d,u=i(1656),m=(0,u.A)(c,s,n,!1,null,null,null),h=m.exports},4271:function(e,t,i){i.d(t,{A:function(){return _}});var s=function(){var e=this,t=e._self._c;return t(\"div\",[e.filters&&e.items?t(e.filters,{tag:\"component\",attrs:{items:e.items},on:{\"filter-function\":function(t){e.filterFunction=t,e.filter()},\"compare-function\":function(t){e.compareFunction=t,e.filter()},filter:function(t){return e.filter()}}}):e._e(),e.filteredItems?t(\"square-links-carousel\",{attrs:{tile:e.tile,items:e.filteredItems,selected:e.selected,\"no-links\":e.noLinks,\"new-item-tile\":e.filteredItems.length===e.items.length?e.newItemTile:\"\"},on:{select:function(t){return e.\$emit(\"select\",t)}}}):e._e()],1)},n=[],l=function(){var e=this,t=e._self._c;return e.items?t(\"div\",{staticClass:\"square-links-carousel\"},[e.newItemTile&&!e.frontendConfig.maintenanceMode?t(\"a\",{staticClass:\"btn btn-block btn-black text-center visible-xs\",on:{click:function(t){return e.onItemClick(e.newItem)}}},[t(\"span\",[t(\"i\",{staticClass:\"pe-7s-plus\"}),e._v(\" \"+e._s(e.\$t(e.newItemTile))+\" \")])]):e._e(),e.newItemTile||e.items.length>0?t(\"carousel\",{ref:\"carousel\",attrs:{\"navigation-enabled\":!0,\"pagination-enabled\":!1,\"scroll-per-page\":!1,\"navigation-next-label\":\">\",\"navigation-prev-label\":\"<\",\"per-page-custom\":[[1024,4],[768,3],[600,2],[1,1]]}},[e.showNewItemTile?t(\"slide\",[t(\"square-link\",{staticClass:\"clearfix pointer lift-up black\"},[t(\"a\",{staticClass:\"valign-center text-center\",on:{click:function(t){return e.onItemClick(e.newItem)}}},[t(\"span\",[t(\"i\",{staticClass:\"pe-7s-plus\"}),e._v(\" \"+e._s(e.\$t(e.newItemTile))+\" \")])])])],1):e._e(),e._l(e.items,(function(i){return t(\"slide\",{key:i.id},[t(e.tile,{tag:\"component\",class:e.isSelected(i)?\"selected\":\"\",attrs:{\"no-link\":e.noLinks,model:i},on:{click:function(t){return e.onItemClick(i)}}})],1)}))],2):t(\"empty-list-placeholder\")],1):e._e()},r=[],a=(i(8743),i(7742)),o=i(96),d=i(2893),c=i(7786),u=i(3651),m=i(527),h={components:{Carousel:a.Carousel,Slide:a.Slide,EmptyListPlaceholder:o.A},props:[\"items\",\"selected\",\"tile\",\"newItemTile\",\"noLinks\"],data(){return{selectedIds:[],newItem:{},isXs:(0,c.Ubj)(\"(max-width: 768px)\")}},mounted(){this.updateSelectedItem(),Object.defineProperty(this.\$refs.carousel,\"pageCount\",{get:function(){const e=this.scrollPerPage?Math.ceil(this.slideCount/this.currentPerPage):this.slideCount-this.currentPerPage+1;return e>0?e:this.slideCount>0?1:0}})},computed:{multiple(){return Array.isArray(this.selected)},showNewItemTile(){return this.newItemTile&&!this.isXs&&!this.frontendConfig.maintenanceMode},selectedItemIndex(){return!this.multiple&&this.selected&&this.items.findIndex((e=>this.isSelected(e)))},...(0,u.aH)(m.f,{frontendConfig:\"config\"})},methods:{onItemClick(e){this.multiple?this.isSelected(e)?this.selectedIds.splice(this.selectedIds.indexOf(e.id),1):this.selectedIds.push(e.id):this.selectedIds=[e.id];const t=this.items.filter((e=>this.isSelected(e)));this.\$emit(\"select\",e==this.newItem?{}:this.multiple?t:t[0])},isSelected(e){return this.selectedIds.indexOf(e.id)>=0},updateSelectedItem(){this.multiple?this.selectedIds=this.selected.map((e=>e.id||e)):this.selected&&!this.isSelected(this.selected)?this.selectedIds=[this.selected.id]:this.selected||(this.selectedIds=[])}},watch:{selected(){this.updateSelectedItem()},items(){this.updateSelectedItem()},selectedItemIndex(){this.selected&&!this.multiple&&d[\"default\"].nextTick((()=>{if(this.\$refs.carousel){const e=this.items.findIndex((e=>this.isSelected(e)));let t=e-this.\$refs.carousel.perPage+2;this.showNewItemTile&&++t,t=Math.max(0,Math.min(this.\$refs.carousel.pageCount-1,t)),this.\$refs.carousel.goToPage(t)}}))}}},p=h,f=i(1656),I=(0,f.A)(p,l,r,!1,null,null,null),g=I.exports,w=i(2543),C={components:{SquareLinksCarousel:g},props:[\"items\",\"selected\",\"tile\",\"newItemTile\",\"filters\",\"noLinks\"],data(){return{filteredItems:void 0,filterFunction:()=>!0,compareFunction:()=>-1}},mounted(){this.filter()},methods:{filter:(0,w.debounce)((function(){this.filteredItems=this.items?this.items.filter(this.filterFunction):this.items,this.filteredItems&&(this.filteredItems=this.filteredItems.sort(this.compareFunction))}),50)},watch:{items(){this.filter()}}},v=C,k=(0,f.A)(v,s,n,!1,null,null,null),_=k.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/3163.49073db5.js";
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
        return new Source("", "@web/dist/js/3163.49073db5.js", "/var/www/cloud/web/dist/js/3163.49073db5.js");
    }
}
