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

/* @web/dist/js/5046.179c6f6e.js */
class __TwigTemplate_74640aed237e12d7fccf06643879ce46 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[5046],{5046:function(t,e,s){s.r(e),s.d(e,{default:function(){return h}});var a=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"container text-center\"},[e(\"loading-cover\",{staticClass:\"mt-5\",attrs:{loading:!t.tokenExists}}),t.tokenExists?e(\"div\",[e(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(\"We will miss you!\")))]),e(\"p\",{staticClass:\"text-center\"},[t._v(t._s(t.\$t(\"Deleting your account will result also in deletion of all your data, including your connected devices, configured channels, direct links and measurement history. Deleting an account is irreversible.\")))]),e(\"p\",{},[t._v(t._s(t.\$t(\"This is the final step in the deletion process. Completing the form will result in an irreversible data loss.\")))]),e(\"div\",{staticClass:\"row\"},[e(\"div\",{staticClass:\"col-sm-6\"},[e(\"div\",{staticClass:\"form-group\"},[e(\"label\",{attrs:{for:\"username\"}},[t._v(t._s(t.\$t(\"Your email\")))]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.username,expression:\"username\"}],staticClass:\"form-control\",attrs:{type:\"email\",id:\"username\",autocomplete:\"new-password\"},domProps:{value:t.username},on:{input:function(e){e.target.composing||(t.username=e.target.value)}}})])]),e(\"div\",{staticClass:\"col-sm-6\"},[e(\"div\",{staticClass:\"form-group\"},[e(\"label\",{attrs:{for:\"password\"}},[t._v(t._s(t.\$t(\"Password\")))]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.password,expression:\"password\"}],staticClass:\"form-control\",attrs:{type:\"password\",id:\"password\",autocomplete:\"new-password\"},domProps:{value:t.password},on:{input:function(e){e.target.composing||(t.password=e.target.value)}}})])])]),e(\"div\",{staticClass:\"form-group\"},[e(\"label\",{staticClass:\"checkbox2\"},[e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.understood,expression:\"understood\"}],attrs:{type:\"checkbox\"},domProps:{checked:Array.isArray(t.understood)?t._i(t.understood,null)>-1:t.understood},on:{change:function(e){var s=t.understood,a=e.target,i=!!a.checked;if(Array.isArray(s)){var n=null,o=t._i(s,n);a.checked?o<0&&(t.understood=s.concat([n])):o>-1&&(t.understood=s.slice(0,o).concat(s.slice(o+1)))}else t.understood=i}}}),e(\"span\",[t._v(\" \"+t._s(t.\$t(\"I understand that my SUPLA account will be permanently deleted.\"))+\" \")])])]),e(\"div\",{staticClass:\"row\"},[e(\"div\",{staticClass:\"col-sm-6 text-left\"},[e(\"router-link\",{staticClass:\"btn btn-green btn-lg\",attrs:{to:\"/\"}},[t._v(\" \"+t._s(t.\$t(\"No, take me back!\"))+\" \")])],1),e(\"div\",{staticClass:\"col-sm-6 text-right\"},[t.captchaEnabled?e(\"div\",[e(\"invisible-recaptcha\",{attrs:{sitekey:t.captchaSiteKey,callback:t.checkCaptcha,id:\"registerRecaptcha\",\"btn-class\":\"btn btn-danger\",disabled:t.isBusy,\"form-valid\":!!t.requestData}},[[t.isBusy?e(\"button-loading-dots\"):e(\"span\",[t._v(\" \"+t._s(t.\$t(\"Delete my account\"))+\" \")])]],2)],1):e(\"div\",[e(\"button\",{staticClass:\"btn btn-danger\",attrs:{type:\"button\",disabled:!t.requestData},on:{click:function(e){return t.confirmDeletion()}}},[t.isBusy?e(\"button-loading-dots\"):e(\"span\",[t._v(\" \"+t._s(t.\$t(\"Delete my account\"))+\" \")])],1)])])])]):t._e()],1)},i=[],n=(s(8743),s(4131)),o=s(5794),r=s(3651),d=s(527),c={components:{InvisibleRecaptcha:o.A},props:[\"token\"],data(){return{username:\"\",password:\"\",tokenExists:!0,isBusy:!1,understood:!1}},mounted(){this.\$http.get(\"account-deletion/\"+this.token,{skipErrorHandler:[400]}).then((()=>this.tokenExists=!0)).catch((()=>{(0,n.A2)(this.\$t(\"Error\"),this.\$t(\"Token does not exist\")),this.\$router.push({name:\"login\"})}))},methods:{checkCaptcha(t){this.confirmDeletion(t)},confirmDeletion(t){this.isBusy=!0;const e={...this.requestData,captchaCode:t};this.\$http.patch(\"account-deletion\",e,{skipErrorHandler:[400]}).then((()=>{(0,n.v0)(this.\$t(\"Successful\"),this.\$t(\"Your account has been deleted. We hope you will come back to us soon.\")),this.\$router.push({name:\"login\"})})).catch((()=>(0,n.A2)(this.\$t(\"Error\"),this.\$t(\"Invalid username or password\")))).finally((()=>this.isBusy=!1))}},computed:{requestData(){return this.understood&&this.username.indexOf(\"@\")>0&&this.password.length>0?{username:this.username,password:this.password,token:this.token}:void 0},...(0,r.aH)(d.f,{frontendConfig:\"config\"}),captchaEnabled(){return this.frontendConfig.recaptchaEnabled},captchaSiteKey(){return this.frontendConfig.recaptchaSiteKey}}},l=c,u=s(1656),p=(0,u.A)(l,a,i,!1,null,\"eaab7786\",null),h=p.exports},5794:function(t,e,s){s.d(e,{A:function(){return c}});var a=function(){var t=this,e=t._self._c;return e(\"div\",[e(\"button\",{directives:[{name:\"show\",rawName:\"v-show\",value:t.formValid,expression:\"formValid\"}],class:\"invisible-recaptcha \"+t.btnClass,attrs:{type:\"submit\",disabled:t.isDisabled,id:t.id}},[t._t(\"default\")],2),e(\"button\",{directives:[{name:\"show\",rawName:\"v-show\",value:!t.formValid,expression:\"!formValid\"}],class:t.btnClass,attrs:{type:\"submit\",disabled:t.isDisabled}},[t._t(\"default\")],2)])},i=[],n={props:{sitekey:{type:String,required:!0},badge:{type:String,required:!1},theme:{type:String,required:!1},formValid:{type:Boolean,required:!1,default:!0},callback:{type:Function,required:!0},disabled:{type:Boolean,required:!1},id:{type:String,required:!1},btnClass:{type:String,default:\"btn btn-block btn-lg btn-default\"}},data:function(){return{widgetId:void 0,loaded:!1}},methods:{render:function(){this.widgetId=window.grecaptcha.render(this.id,{sitekey:this.sitekey,size:\"invisible\",badge:this.badge||\"bottomright\",theme:this.theme||\"light\",callback:t=>{this.callback(t),window.grecaptcha.reset(this.widgetId)}}),this.loaded=!0},waitForRecaptcha:function(){setTimeout((()=>{\"undefined\"!==typeof window.grecaptcha?window.grecaptcha.ready((()=>this.render())):this.waitForRecaptcha()}),200)}},computed:{isDisabled(){return!this.loaded||this.disabled}},mounted:function(){if(\"undefined\"===typeof window.grecaptcha){const t=document.createElement(\"script\");t.src=\"https://www.google.com/recaptcha/api.js?render=explicit\",document.head.appendChild(t)}this.waitForRecaptcha()}},o=n,r=s(1656),d=(0,r.A)(o,a,i,!1,null,null,null),c=d.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/5046.179c6f6e.js";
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
        return new Source("", "@web/dist/js/5046.179c6f6e.js", "/var/www/cloud/web/dist/js/5046.179c6f6e.js");
    }
}
