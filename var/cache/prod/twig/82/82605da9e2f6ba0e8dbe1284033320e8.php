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

/* @web/dist/js/690.cd4a7d51.js */
class __TwigTemplate_ba11f11468ba3ffb6ac44f0c8b3cc5ab extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[690],{3029:function(e,t,i){i.d(t,{A:function(){return l}});var n=function(){var e=this,t=e._self._c;return t(\"div\",{staticClass:\"alert alert-danger\"},[t(\"p\",[t(\"strong\",[e._v(e._s(e.\$t(\"Settings have not been saved!\")))])]),t(\"p\",[e._v(\" \"+e._s(e.\$t(\"The configuration has been changed from another source (e.g. another browser tab, mobile app, device). In order to prevent data loss, you have to refresh the configuration first.\"))+\" \")]),t(\"p\",[e._v(\" \"+e._s(e.\$t(\"Refreshing the configuration will overwrite the changes you made here.\"))+\" \")]),t(\"p\",{staticClass:\"text-center\"},[t(\"a\",{on:{click:function(t){return e.\$emit(\"refresh\")}}},[t(\"fa\",{attrs:{icon:\"refresh\"}}),e._v(\" \"+e._s(e.\$t(\"Refresh the config\"))+\" \")],1)])])},r=[],s=i(1656),a={},u=(0,s.A)(a,n,r,!1,null,null,null),l=u.exports},1921:function(e,t,i){i.d(t,{A:function(){return c}});var n=function(){var e=this,t=e._self._c;return t(\"VueNumber\",e._b({staticClass:\"form-control text-center mt-2\",attrs:{max:e.max},on:{change:function(t){return e.onChange()},blur:function(t){return e.onBlur()}},model:{value:e.theValue,callback:function(t){e.theValue=t},expression:\"theValue\"}},\"VueNumber\",{decimal:\".\",separator:\" \",precision:e.precision,suffix:e.suffix},!1))},r=[],s=i(7827),a={components:{VueNumber:s.s9},props:{value:{type:Number,default:0},min:Number,max:Number,suffix:String,precision:{type:Number,default:0}},data(){return{theValue:0}},beforeMount(){this.theValue=this.value||0},methods:{onChange(){(void 0===this.min||this.theValue>=this.min)&&this.\$emit(\"input\",+this.theValue)},onBlur(){\"\"===this.theValue&&void 0!==this.min&&(this.theValue=0),void 0!==this.min&&this.theValue<this.min&&(this.theValue=this.min),this.onChange()}},watch:{value(e){e!==this.theValue&&(this.theValue=e)}}},u=a,l=i(1656),o=(0,l.A)(u,n,r,!1,null,null,null),c=o.exports},2350:function(e,t,i){var n=i(2893);const r=new n[\"default\"];t.A=r},7827:function(e,t,i){i.d(t,{s9:function(){return \$}});var n=i(2893),r={prefix:\"\",suffix:\"\",separator:\",\",decimal:\".\",precision:2,minimumFractionDigits:null,prefill:!0,reverseFill:!1,min:null,max:null,nullValue:\"\"};
/**
 * Vue Number Format 2.20.0
 * (c) 2021-2023 Dipak Sarkar <hello@dipaksarkar.in> (https://dipaksarkar.in/)
 * @license MIT
 */function s(e,t,i){return Math.max(e,Math.min(t,i))}function a(e){return s(0,e,20)}class u{constructor(e){this.options=Object.assign(r,e);const{prefix:t,suffix:i,decimal:n,reverseFill:s}=this.options;this.input=\"\",this.number=\"\",this.isClean=!s,this.preSurRegExp=new RegExp(`\${t}|\${i}`,\"g\"),this.numberRegExp=new RegExp(`[^0-9\\\\\${n}]+`,\"gi\"),this.cleanRegExp=new RegExp(\"[^0-9]+\",\"gi\"),this.negativeRegExp=new RegExp(\"[^0-9\\\\-]+\",\"gi\"),this.isCustomDecimal=\".\"!==n}isNull(){return!this.numberOnly(this.isClean?this.cleanRegExp:this.negativeRegExp)}clean(e=!1){return this.isClean=e,this}sign(){if(null===this.input||void 0===this.input)return\"\";const e=this.input.toString().indexOf(\"-\")>=0;return this.isClean?e&&this.realNumber()>0?\"-\":\"\":e?\"-\":\"\"}toFixed(){const e=Math.pow(10,this.options.precision),t=parseFloat(this.numberOnly(/\\D+/g))/e||0;return t.toFixed(a(this.options.precision))}toNumber(e){return Number(e)}numberOnly(e){var t;return null===(t=this.input)||void 0===t?void 0:t.toString().replace(this.preSurRegExp,\"\").replace(e||this.numberRegExp,\"\")}isNegative(){return\"-\"===this.sign()}numbers(){const{reverseFill:e,decimal:t}=this.options,i=this.input.toString().indexOf(t)>=0,n=!i&&this.isCustomDecimal?this.input+t:this.input;return e?this.number=this.toFixed().replace(\".\",t):\"number\"===typeof this.input?this.number=this.parts(this.input.toString().replace(\"-\",\"\"),\".\").join(t):isNaN(this.toNumber(n))?this.number=this.parts(this.numberOnly()).join(t):this.number=this.parts(this.input.replace(\"-\",\"\"),\".\").join(t),this.number}unformatNumber(){return this.numbers().toString().replace(this.options.decimal,\".\")}realNumber(){return parseFloat(this.unformatNumber())}parts(e,t){const{precision:i,minimumFractionDigits:n,decimal:r}=this.options;let s=e.toString().split(t||r);if(s.length>1&&(s[0]=this.toNumber(s[0])||0,s[1]=s.slice(1,s.length).join(\"\"),s=s.slice(0,2)),this.isClean){const e=this.toNumber(s.join(\".\")).toFixed(i),t=this.toNumber(e),r=t.toFixed(n),a=n>=0&&t.toString().length<r.length;s=a?r.toString().split(\".\"):t.toString().split(\".\")}return s.slice(0,2)}addSeparator(){const{decimal:e,separator:t}=this.options,i=this.numbers().split(e);return i[0]=i[0].toString().replace(/(\\d)(?=(?:\\d{3})+\\b)/gm,`\$1\${t}`),i.join(e)}format(e){this.input=e;const{reverseFill:t,nullValue:i,prefix:n,suffix:r}=this.options;return this.isNull()&&!t?i:this.sign()+n+this.addSeparator()+r}unformat(e){this.input=e;const{reverseFill:t,nullValue:i}=this.options;return this.isNull()||t&&0===this.realNumber()?i:this.sign()+this.realNumber()}}const l=\"-\";function o(e){return JSON.parse(JSON.stringify(e))}function c(e){return new CustomEvent(e,{bubbles:!0,cancelable:!0,detail:{facade:!0}})}function p(e){const t=e instanceof HTMLInputElement?e:e.querySelector(\"input\");if(!t)throw new Error(\"facade directive requires an input element\");return t}function h(e,t){const i=()=>{e.setSelectionRange(t,t)};i(),setTimeout(i,1)}function m(e,t,{emit:i=!0,force:n=!1,clean:r=!1}={}){const{options:s,oldValue:a}=e,{reverseFill:l,max:o,min:p}=s,h=t&&t.data&&t.data.domProps?t.data.domProps.value:e.value;if(n||a!==h){const t=new u(s).clean(r&&!l);let n=t.format(h),a=t.clean(!l).unformat(h);return r&&(Number(o)===o&&Number(a)>o?(n=t.format(o),a=t.unformat(o)):Number(p)===p&&Number(a)<p&&(n=t.format(p),a=t.unformat(p))),e.oldValue=n,e.unmasked=a,e.value!==n&&(e.value=n),i&&e.dispatchEvent(c(\"input\"))}}function f(e){const{target:t,detail:i}=e;if(i&&i.facade)return!1;e.stopPropagation();let n=t.value.length;const{oldValue:r,options:s}=t;t.selectionEnd&&(n=t.value.length-t.selectionEnd),m(t,null,{emit:!1,clean:!s.precision}),s.suffix&&(n=Math.max(n,s.suffix.length)),n=t.value.length-n,s.prefix&&(n=Math.max(n,s.prefix.length)),h(t,n),r!==t.value&&t.dispatchEvent(c(\"input\"))}function d(e){const{target:t,detail:i}=e;if(i&&i.facade)return!1;const{oldValue:n}=t;m(t,null,{force:!0,emit:!1,clean:!0}),n!==t.value&&t.dispatchEvent(c(\"input\"))}function v(e,t){const{options:i}=t,{prefix:n,suffix:r,decimal:s,min:a,separator:u}=i,{key:o}=e,c=new RegExp(`\${n}|\${r}`,\"g\"),p=t.value.replace(c,\"\"),m=void 0===a||Number(a)<0||Number(a)!==a;if(o===s)p.includes(s)?e.preventDefault():p||(t.value=\"0\"+s,t.dispatchEvent(new Event(\"input\")));else if(o!==l||m){if(\"Backspace\"===o){const i=t.selectionEnd||0,s=t.value.slice(i-1,i),a=t.value.slice(i-2,i);let o=t.value.length-i;[n,l,u].includes(s)&&(e.preventDefault(),t.value=s===u?t.value.replace(a,\"\"):t.value.replace(new RegExp(`[\${n}\${l}]`,\"g\"),\"\"),o=Math.max(o,r.length),o=t.value.length-o,o=Math.max(o,n.length),h(t,o),t.dispatchEvent(new Event(\"input\")))}}else e.preventDefault()}var g={bind:(e,{value:t,modifiers:i},n)=>{e=p(e);const s=Object.assign(o(r),t,i),{reverseFill:a,precision:l,decimal:c}=s;e.options=s,a&&e.value?(e.value=parseFloat(new u({...s,reverseFill:!1}).unformat(e.value)).toFixed(l),n&&n.data&&n.data.domProps&&(n.data.domProps.value=e.value)):e.value&&!isNaN(Number(e.value))&&(e.value=e.value.replace(\".\",c)),m(e,n,{force:s.prefill,clean:!0,emit:!1})},inserted:e=>{e=p(e);const t=e.parentElement||e,i=t=>{t.target===e&&f(t)};t.addEventListener(\"input\",i,!0),e.onblur=e=>d(e),e.onkeydown=t=>v(t,e),e.cleanup=()=>t.removeEventListener(\"input\",i,!0)},update:(e,{value:t,oldValue:i,modifiers:n},r)=>{e=p(e);const s=e.options;e.options=Object.assign(s,t,n),t!==i?m(e,r,{force:!0,clean:!0}):m(e,r)},unbind:e=>{p(e).cleanup()}};n[\"default\"].directive(\"number\",g);const b=o(r);var x=n[\"default\"].extend({name:\"VueNumber\",props:{value:{required:!0,type:[Number,String]},nullValue:{type:[Number,String],default:b.nullValue},masked:Boolean,reverseFill:{type:Boolean,default:b.reverseFill},prefill:{type:Boolean,default:b.prefill},precision:{type:Number,default:b.precision},minimumFractionDigits:{type:Number,default:b.minimumFractionDigits},decimal:{type:String,default:b.decimal},min:{type:Number,default:b.min},max:{type:Number,default:b.max},separator:{type:String,default:b.separator},prefix:{type:String,default:b.prefix},suffix:{type:String,default:b.suffix}},data(){return{maskedValue:this.value,unmaskedValue:this.value}},computed:{emittedValue(){return this.masked?this.maskedValue:this.unmaskedValue},config(){return{nullValue:this.nullValue,masked:this.masked,reverseFill:this.reverseFill,prefill:this.prefill,precision:this.precision,minimumFractionDigits:this.minimumFractionDigits,decimal:this.decimal,min:this.min,max:this.max,separator:this.separator,prefix:this.prefix,suffix:this.suffix}}},watch:{value(e){this.unmaskedValue!==e&&(this.maskedValue=e)}},methods:{input(e){const{target:t}=e;this.maskedValue=t.value,this.unmaskedValue=t.unmasked,this.\$emit(\"input\",this.emittedValue)},change(){this.\$emit(\"change\",this.emittedValue)}}});function N(e,t,i,n,r,s,a,u,l,o){\"boolean\"!==typeof a&&(l=u,u=a,a=!1);const c=\"function\"===typeof i?i.options:i;let p;if(e&&e.render&&(c.render=e.render,c.staticRenderFns=e.staticRenderFns,c._compiled=!0,r&&(c.functional=!0)),n&&(c._scopeId=n),s?(p=function(e){e=e||this.\$vnode&&this.\$vnode.ssrContext||this.parent&&this.parent.\$vnode&&this.parent.\$vnode.ssrContext,e||\"undefined\"===typeof __VUE_SSR_CONTEXT__||(e=__VUE_SSR_CONTEXT__),t&&t.call(this,l(e)),e&&e._registeredComponents&&e._registeredComponents.add(s)},c._ssrRegister=p):t&&(p=a?function(e){t.call(this,o(e,this.\$root.\$options.shadowRoot))}:function(e){t.call(this,u(e))}),p)if(c.functional){const e=c.render;c.render=function(t,i){return p.call(i),e(t,i)}}else{const e=c.beforeCreate;c.beforeCreate=e?[].concat(e,p):[p]}return i}const V=x;var _=function(){var e=this,t=e.\$createElement,i=e._self._c||t;return i(\"input\",{directives:[{name:\"number\",rawName:\"v-number\",value:e.config,expression:\"config\"}],staticClass:\"v-number\",attrs:{type:\"text\",autocomplete:\"off\"},domProps:{value:e.maskedValue},on:{change:e.change,input:e.input,blur:function(t){return e.\$emit(\"blur\",t)},focus:function(t){return e.\$emit(\"focus\",t)}}})},E=[];_._withStripped=!0;const S=void 0,F=void 0,y=void 0,w=!1,\$=N({render:_,staticRenderFns:E},S,V,F,w,y,!1,void 0,void 0,void 0)}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/690.cd4a7d51.js";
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
        return new Source("", "@web/dist/js/690.cd4a7d51.js", "/var/www/cloud/web/dist/js/690.cd4a7d51.js");
    }
}
