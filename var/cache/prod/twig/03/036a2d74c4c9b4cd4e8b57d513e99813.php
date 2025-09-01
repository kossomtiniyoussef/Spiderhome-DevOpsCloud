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

/* @web/dist/js/7541.8116d0e1.js */
class __TwigTemplate_e6d15a19f56e2b5f8da38bbad5177582 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[7541],{7541:function(t,e,s){s.r(e),s.d(e,{default:function(){return h}});var a=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"container text-center\"},[e(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(\"We will miss you!\")))]),e(\"p\",{staticClass:\"text-center\"},[t._v(t._s(t.\$t(\"Deleting your account will result also in deletion of all your data, including your connected devices, configured channels, direct links and measurement history. Deleting an account is irreversible.\")))]),t.isSent?e(\"div\",[e(\"fa\",{attrs:{icon:\"check\",\"fixed-width\":\"\",size:\"xl\"}}),e(\"p\",{staticClass:\"my-3\"},[t._v(t._s(t.\$t(\"We have sent you an e-mail message with a delete confirmation link. Just to be sure!\")))]),e(\"a\",{staticClass:\"btn btn-green btn-lg\",attrs:{href:\"?ack=true\"}},[t._v(t._s(t.\$t(\"Close\")))])],1):e(\"div\",[e(\"div\",{staticClass:\"row\"},[e(\"div\",{staticClass:\"col-sm-6\"},[e(\"div\",{staticClass:\"form-group\"},[e(\"label\",{attrs:{for:\"username\"}},[t._v(t._s(t.\$t(\"Your email\")))]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.username,expression:\"username\"}],staticClass:\"form-control\",attrs:{type:\"email\",id:\"username\",autocomplete:\"new-password\"},domProps:{value:t.username},on:{input:function(e){e.target.composing||(t.username=e.target.value)}}})])]),e(\"div\",{staticClass:\"col-sm-6\"},[e(\"div\",{staticClass:\"form-group\"},[e(\"label\",{attrs:{for:\"password\"}},[t._v(t._s(t.\$t(\"Password\")))]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.password,expression:\"password\"}],staticClass:\"form-control\",attrs:{type:\"password\",id:\"password\",autocomplete:\"new-password\"},domProps:{value:t.password},on:{input:function(e){e.target.composing||(t.password=e.target.value)}}})])])]),e(\"div\",{staticClass:\"text-center mb-3\"},[t.captchaEnabled?e(\"div\",[e(\"invisible-recaptcha\",{attrs:{sitekey:t.captchaSiteKey,callback:t.checkCaptcha,id:\"registerRecaptcha\",\"btn-class\":\"btn btn-danger\",disabled:t.isBusy,\"form-valid\":!!t.requestData}},[[t.isBusy?e(\"button-loading-dots\"):e(\"span\",[t._v(t._s(t.\$t(\"Delete my account\")))])]],2)],1):e(\"div\",[e(\"button\",{staticClass:\"btn btn-danger\",attrs:{type:\"button\",disabled:!t.requestData},on:{click:function(e){return t.confirmDeletion()}}},[t.isBusy?e(\"button-loading-dots\"):e(\"span\",[t._v(t._s(t.\$t(\"Delete my account\")))])],1)])])])])},i=[],n=s(4131),r=s(5794),o=s(3651),d=s(527),c={components:{InvisibleRecaptcha:r.A},data(){return{username:\"\",password:\"\",isBusy:!1,isSent:!1}},methods:{checkCaptcha(t){this.confirmDeletion(t)},confirmDeletion(t){this.isBusy=!0;const e={...this.requestData,captchaCode:t};this.\$http.put(\"account-deletion\",e,{skipErrorHandler:[400]}).then((()=>this.isSent=!0)).catch((()=>(0,n.A2)(this.\$t(\"Error\"),this.\$t(\"Invalid username or password\")))).finally((()=>this.isBusy=!1))}},computed:{requestData(){return this.username.indexOf(\"@\")>0&&this.password.length>0?{username:this.username,password:this.password}:void 0},...(0,o.aH)(d.f,{frontendConfig:\"config\"}),captchaEnabled(){return this.frontendConfig.recaptchaEnabled},captchaSiteKey(){return this.frontendConfig.recaptchaSiteKey}}},l=c,u=s(1656),p=(0,u.A)(l,a,i,!1,null,\"1fdd0a60\",null),h=p.exports},5794:function(t,e,s){s.d(e,{A:function(){return c}});var a=function(){var t=this,e=t._self._c;return e(\"div\",[e(\"button\",{directives:[{name:\"show\",rawName:\"v-show\",value:t.formValid,expression:\"formValid\"}],class:\"invisible-recaptcha \"+t.btnClass,attrs:{type:\"submit\",disabled:t.isDisabled,id:t.id}},[t._t(\"default\")],2),e(\"button\",{directives:[{name:\"show\",rawName:\"v-show\",value:!t.formValid,expression:\"!formValid\"}],class:t.btnClass,attrs:{type:\"submit\",disabled:t.isDisabled}},[t._t(\"default\")],2)])},i=[],n={props:{sitekey:{type:String,required:!0},badge:{type:String,required:!1},theme:{type:String,required:!1},formValid:{type:Boolean,required:!1,default:!0},callback:{type:Function,required:!0},disabled:{type:Boolean,required:!1},id:{type:String,required:!1},btnClass:{type:String,default:\"btn btn-block btn-lg btn-default\"}},data:function(){return{widgetId:void 0,loaded:!1}},methods:{render:function(){this.widgetId=window.grecaptcha.render(this.id,{sitekey:this.sitekey,size:\"invisible\",badge:this.badge||\"bottomright\",theme:this.theme||\"light\",callback:t=>{this.callback(t),window.grecaptcha.reset(this.widgetId)}}),this.loaded=!0},waitForRecaptcha:function(){setTimeout((()=>{\"undefined\"!==typeof window.grecaptcha?window.grecaptcha.ready((()=>this.render())):this.waitForRecaptcha()}),200)}},computed:{isDisabled(){return!this.loaded||this.disabled}},mounted:function(){if(\"undefined\"===typeof window.grecaptcha){const t=document.createElement(\"script\");t.src=\"https://www.google.com/recaptcha/api.js?render=explicit\",document.head.appendChild(t)}this.waitForRecaptcha()}},r=n,o=s(1656),d=(0,o.A)(r,a,i,!1,null,null,null),c=d.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/7541.8116d0e1.js";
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
        return new Source("", "@web/dist/js/7541.8116d0e1.js", "/var/www/cloud/web/dist/js/7541.8116d0e1.js");
    }
}
