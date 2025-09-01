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

/* @web/dist/js/7973.58901413.js */
class __TwigTemplate_0f9c4eec79d9961fa09542e72e22746d extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[7973],{6645:function(t,e,o){o.d(e,{A:function(){return u}});var n,a,s={name:\"TransitionExpand\",functional:!0,render(t,e){const o={props:{name:\"expand\"},on:{afterEnter(t){t.style.height=\"auto\"},enter(t){const{width:e}=getComputedStyle(t);t.style.width=e,t.style.position=\"absolute\",t.style.visibility=\"hidden\",t.style.height=\"auto\";const{height:o}=getComputedStyle(t);t.style.width=null,t.style.position=null,t.style.visibility=null,t.style.height=0,setTimeout((()=>{t.style.height=o}))},leave(t){const{height:e}=getComputedStyle(t);t.style.height=e,setTimeout((()=>{t.style.height=0}))}}};return t(\"transition\",o,e.children)}},r=s,i=o(1656),l=(0,i.A)(r,n,a,!1,null,\"1a42188e\",null),u=l.exports},8116:function(t,e,o){o.d(e,{A:function(){return g}});var n=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"centered-form login-form\"},[t._m(0),t._t(\"aboveForm\"),e(\"div\",{staticClass:\"form-group form-group-lg\"},[e(\"span\",{staticClass:\"input-group\"},[t._m(1),e(\"input\",{directives:[{name:\"focus\",rawName:\"v-focus\",value:!0,expression:\"true\"},{name:\"model\",rawName:\"v-model\",value:t.username,expression:\"username\"}],staticClass:\"form-control\",attrs:{type:\"email\",required:\"\",autocorrect:\"off\",autocapitalize:\"none\",placeholder:t.\$t(\"Your email\"),name:\"_username\"},domProps:{value:t.username},on:{input:function(e){e.target.composing||(t.username=e.target.value)}}})])]),e(\"div\",{staticClass:\"form-group form-group-lg login-password\"},[e(\"span\",{staticClass:\"input-group\"},[t._m(2),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.password,expression:\"password\"}],staticClass:\"form-control\",attrs:{type:\"password\",placeholder:t.\$t(\"Password\"),name:\"_password\"},domProps:{value:t.password},on:{input:function(e){e.target.composing||(t.password=e.target.value)}}})])]),e(\"div\",[t._t(\"default\")],2),e(\"div\",{staticClass:\"form-group text-right\"},[e(\"button\",{staticClass:\"btn btn-green btn-lg\",attrs:{type:\"submit\",disabled:t.authenticating},on:{click:function(e){return t.\$emit(\"input\",{username:t.username,password:t.password})}}},[t.authenticating?e(\"button-loading-dots\"):e(\"span\",[t.submitButtonText?e(\"span\",[t._v(t._s(t.submitButtonText))]):e(\"span\",[t._v(t._s(t.\$t(\"Sign In\")))])])],1)]),e(\"transition\",{attrs:{name:\"fade\"}},[\"sessionExpired\"===t.error?e(\"div\",{staticClass:\"error session-expired\"},[e(\"strong\",[t._v(t._s(t.\$t(\"Your session has been expired.\")))]),t._v(\" \"+t._s(t.\$t(\"Please log in again to proceed.\"))+\" \")]):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[\"locked\"===t.error?e(\"div\",{staticClass:\"error locked\"},[e(\"strong\",[t._v(t._s(t.\$t(\"Your account has been locked.\")))]),t._v(\" \"+t._s(t.\$t(\"Please wait a moment before the next login attempt.\"))+\" \")]):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[\"disabled\"===t.error?e(\"div\",{staticClass:\"error disabled\"},[e(\"p\",[e(\"strong\",[t._v(t._s(t.\$t(\"Your account has not been confirmed yet.\")))])]),e(\"p\",[t._v(t._s(t.\$t(\"Please click the link we have sent you after the registration to proceed.\")))]),e(\"p\",[e(\"resend-account-activation-link\",{attrs:{username:t.username}})],1)]):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[t.frontendConfig.maintenanceMode?e(\"div\",{staticClass:\"error\"},[e(\"maintenance-warning\")],1):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[\"error\"==t.error?e(\"router-link\",{staticClass:\"error\",attrs:{to:\"/forgotten-password\"}},[e(\"strong\",[t._v(t._s(t.\$t(\"Forgot your password?\")))]),t._v(\" \"+t._s(t.\$t(\"Don’t worry, you can always reset your password via email. Click here to do so.\"))+\" \")]):t._e()],1),t.oauth||t.frontendConfig.maintenanceMode||!t.frontendConfig.accountsRegistrationEnabled?t._e():e(\"div\",{staticClass:\"additional-buttons\"},[e(\"router-link\",{staticClass:\"btn btn-white btn-wrapped\",attrs:{to:\"/forgotten-password\"}},[e(\"span\",{staticClass:\"pe-7s-help1 mr-1 login-button-icon\"}),t._v(\" \"+t._s(t.\$t(\"Forgot your password?\"))+\" \")]),e(\"router-link\",{staticClass:\"btn btn-white btn-wrapped\",attrs:{to:\"/register\"}},[e(\"img\",{attrs:{src:\"/assets/img/user.png\"}}),t._v(\" \"+t._s(t.\$t(\"Create an account\"))+\" \")])],1)],2)},a=[function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"logo\"},[e(\"img\",{attrs:{src:o(7503),alt:\"SUPLA\"}})])},function(){var t=this,e=t._self._c;return e(\"span\",{staticClass:\"input-group-addon\"},[e(\"span\",{staticClass:\"pe-7s-user\"})])},function(){var t=this,e=t._self._c;return e(\"span\",{staticClass:\"input-group-addon\"},[e(\"span\",{staticClass:\"pe-7s-lock\"})])}],s=o(730),r=o(5874),i=o(2748),l=o(3651),u=o(527),c={props:[\"authenticating\",\"oauth\",\"error\",\"value\",\"intitialUsername\",\"submitButtonText\"],components:{ResendAccountActivationLink:r.A,ButtonLoadingDots:s.A,MaintenanceWarning:i.A},data(){return{username:\"\",password:\"\"}},mounted(){this.username=this.intitialUsername||\"\"},computed:{...(0,l.aH)(u.f,{frontendConfig:\"config\"})}},d=c,p=o(1656),m=(0,p.A)(d,n,a,!1,null,null,null),g=m.exports},7973:function(t,e,o){o.r(e),o.d(e,{default:function(){return d}});var n=function(){var t=this,e=t._self._c;return e(\"form\",{directives:[{name:\"title\",rawName:\"v-title\",value:t.\$t(\"Login\"),expression:\"\$t('Login')\"}],ref:\"loginForm\",class:\"centered-form-container login-oauth-form \"+(t.askForTargetCloud?\"login-oauth-form-broker\":\"\"),attrs:{action:t.askForTargetCloud?\"/oauth/v2/broker_login\":\"/oauth/v2/auth_login\",method:\"post\"},on:{submit:function(e){t.authenticating=!0}}},[e(\"login-form\",{attrs:{authenticating:t.authenticating,oauth:!0,error:t.error,\"intitial-username\":t.lastUsername,\"submit-button-text\":t.askForTargetCloud?t.\$t(\"Proceed\"):\"\"},scopedSlots:t._u([{key:\"aboveForm\",fn:function(){return[t.clientName?e(\"div\",[t.isGoogle?e(\"div\",[e(\"h4\",{staticClass:\"client-name-prompt\"},[t._v(\" \"+t._s(t.\$t(\"By signing in, you are authorizing {clientName} to control your devices.\",{clientName:t.clientName}))+\" \")])]):e(\"div\",[e(\"h4\",{staticClass:\"client-name-prompt\"},[t._v(\" \"+t._s(t.\$t(\"{clientName} wants to access your account.\",{clientName:t.clientName}))+\" \")]),e(\"h6\",{staticClass:\"mb-3 text-muted text-center\"},[t._v(\" \"+t._s(t.\$t(\"By signing in, you are authorizing {clientName} to control your devices.\",{clientName:t.clientName}))+\" \")])])]):t._e()]},proxy:!0}])},[t.askForTargetCloud?e(\"div\",[e(\"div\",{staticClass:\"form-group text-center\"},[e(\"label\",[e(\"label\",{staticClass:\"checkbox2 checkbox2-grey\"},[e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.ownCloud,expression:\"ownCloud\"}],attrs:{type:\"checkbox\"},domProps:{checked:Array.isArray(t.ownCloud)?t._i(t.ownCloud,null)>-1:t.ownCloud},on:{change:[function(e){var o=t.ownCloud,n=e.target,a=!!n.checked;if(Array.isArray(o)){var s=null,r=t._i(o,s);n.checked?r<0&&(t.ownCloud=o.concat([s])):r>-1&&(t.ownCloud=o.slice(0,r).concat(o.slice(r+1)))}else t.ownCloud=a},function(e){t.error=void 0}]}}),t._v(\" \"+t._s(t.\$t(\"Connection with a private instance of the SUPLA cloud\"))+\" \")])])]),e(\"transition-expand\",[t.ownCloud?e(\"div\",{staticClass:\"form-group form-group-lg\"},[e(\"span\",{staticClass:\"input-group\"},[e(\"span\",{staticClass:\"input-group-addon\"},[e(\"span\",{staticClass:\"pe-7s-global\"})]),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.targetCloud,expression:\"targetCloud\"}],staticClass:\"form-control\",attrs:{type:\"text\",required:\"\",autocorrect:\"off\",autocapitalize:\"none\",placeholder:t.\$t(\"Private Cloud domain name\"),name:\"targetCloud\"},domProps:{value:t.targetCloud},on:{input:function(e){e.target.composing||(t.targetCloud=e.target.value)}}})]),e(\"span\",{staticClass:\"help-block\"},[t._v(\" \"+t._s(t.\$t(\"Only domain names with an optional port number are allowed. E.g. mysupla.org or mysupla.org:88. HTTPS is required.\"))+\" \")])]):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[t.error?e(\"div\",{staticClass:\"error\"},[\"autodiscover_fail\"==t.error?e(\"div\",[t.ownCloud?e(\"div\",[e(\"strong\",[t._v(t._s(t.\$t(\"We could not connect to your SUPLA Cloud instance.\")))]),t._v(\" \"+t._s(t.\$t(\"Your instance is not registered or you are trying to authorize an application that is not public.\"))+\" \")]):e(\"div\",[e(\"strong\",[t._v(t._s(t.\$t(\"We were not able to find your account.\")))]),t._v(\" \"+t._s(t.\$t(\"If you are sure you have an account on cloud.supla.org, check if the application you are trying to authorize is public.\"))+\" \")])]):t._e(),\"private_cloud_fail\"==t.error?e(\"div\",[t._v(\" \"+t._s(t.\$t(\"Your private SUPLA Cloud instance is not available. Make sure your server is online and your https connection works properly.\"))+\" \")]):t._e()]):t._e()])],1):t._e()])],1)},a=[],s=o(8116),r=o(6645),i={props:[\"lastUsername\",\"error\",\"askForTargetCloud\",\"lastTargetCloud\",\"clientName\"],components:{TransitionExpand:r.A,LoginForm:s.A},data(){return{ownCloud:!1,authenticating:!1,displayError:!1,targetCloud:\"\"}},mounted(){this.lastTargetCloud&&(this.ownCloud=!0,this.targetCloud=this.lastTargetCloud)},computed:{isGoogle(){return-1!==this.clientName?.toLowerCase().indexOf(\"google\")}}},l=i,u=o(1656),c=(0,u.A)(l,n,a,!1,null,null,null),d=c.exports},5874:function(t,e,o){o.d(e,{A:function(){return d}});var n=function(){var t=this,e=t._self._c;return e(\"div\",[t.loading?e(\"button-loading-dots\"):t.success||t.error?t.error?e(\"span\",[t._v(\" \"+t._s(t.\$t(t.error))+\" \")]):e(\"span\",[t._v(\" \"+t._s(t.\$t(\"The activation link has been sent again. Check the inbox.\"))+\" \")]):e(\"i18n-t\",{attrs:{keypath:\"Can’t find activation email? Please check your SPAM or Junk mail folders. Alternately please {clickHereLink} to resend.\"},scopedSlots:t._u([{key:\"clickHereLink\",fn:function(){return[e(\"a\",{on:{click:function(e){return t.resendActivationLink()}}},[t._v(t._s(t.\$t(\"click here\")))])]},proxy:!0}])})],1)},a=[],s=o(730),r=o(4131),i={props:[\"username\",\"notifications\"],components:{ButtonLoadingDots:s.A},data(){return{loading:!1,success:!1,error:\"\"}},methods:{resendActivationLink(){this.loading=!0;const t=this.\$http.patch(\"register-resend\",{email:this.username},{skipErrorHandler:[400,409]}).finally((()=>this.loading=!1));this.notifications?t.then((()=>(0,r.v0)(this.\$t(\"Successful\"),this.\$t(\"The activation link has been sent again. Check the inbox.\")))).catch((t=>(0,r.A2)(this.\$t(\"Error\"),this.\$t(t.body.message)))):t.then((()=>this.success=!0)).catch((t=>this.error=t.body.message))}}},l=i,u=o(1656),c=(0,u.A)(l,n,a,!1,null,null,null),d=c.exports},7503:function(t,e,o){t.exports=o.p+\"img/logo.b68428ad.svg\"}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/7973.58901413.js";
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
        return new Source("", "@web/dist/js/7973.58901413.js", "/var/www/cloud/web/dist/js/7973.58901413.js");
    }
}
