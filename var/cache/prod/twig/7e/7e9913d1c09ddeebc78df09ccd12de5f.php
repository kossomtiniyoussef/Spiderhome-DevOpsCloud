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

/* @web/dist/js/7356.ba88fbde.js */
class __TwigTemplate_6c64b34f742622f6da8c123e23063478 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[7356],{8116:function(t,e,s){s.d(e,{A:function(){return h}});var n=function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"centered-form login-form\"},[t._m(0),t._t(\"aboveForm\"),e(\"div\",{staticClass:\"form-group form-group-lg\"},[e(\"span\",{staticClass:\"input-group\"},[t._m(1),e(\"input\",{directives:[{name:\"focus\",rawName:\"v-focus\",value:!0,expression:\"true\"},{name:\"model\",rawName:\"v-model\",value:t.username,expression:\"username\"}],staticClass:\"form-control\",attrs:{type:\"email\",required:\"\",autocorrect:\"off\",autocapitalize:\"none\",placeholder:t.\$t(\"Your email\"),name:\"_username\"},domProps:{value:t.username},on:{input:function(e){e.target.composing||(t.username=e.target.value)}}})])]),e(\"div\",{staticClass:\"form-group form-group-lg login-password\"},[e(\"span\",{staticClass:\"input-group\"},[t._m(2),e(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.password,expression:\"password\"}],staticClass:\"form-control\",attrs:{type:\"password\",placeholder:t.\$t(\"Password\"),name:\"_password\"},domProps:{value:t.password},on:{input:function(e){e.target.composing||(t.password=e.target.value)}}})])]),e(\"div\",[t._t(\"default\")],2),e(\"div\",{staticClass:\"form-group text-right\"},[e(\"button\",{staticClass:\"btn btn-green btn-lg\",attrs:{type:\"submit\",disabled:t.authenticating},on:{click:function(e){return t.\$emit(\"input\",{username:t.username,password:t.password})}}},[t.authenticating?e(\"button-loading-dots\"):e(\"span\",[t.submitButtonText?e(\"span\",[t._v(t._s(t.submitButtonText))]):e(\"span\",[t._v(t._s(t.\$t(\"Sign In\")))])])],1)]),e(\"transition\",{attrs:{name:\"fade\"}},[\"sessionExpired\"===t.error?e(\"div\",{staticClass:\"error session-expired\"},[e(\"strong\",[t._v(t._s(t.\$t(\"Your session has been expired.\")))]),t._v(\" \"+t._s(t.\$t(\"Please log in again to proceed.\"))+\" \")]):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[\"locked\"===t.error?e(\"div\",{staticClass:\"error locked\"},[e(\"strong\",[t._v(t._s(t.\$t(\"Your account has been locked.\")))]),t._v(\" \"+t._s(t.\$t(\"Please wait a moment before the next login attempt.\"))+\" \")]):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[\"disabled\"===t.error?e(\"div\",{staticClass:\"error disabled\"},[e(\"p\",[e(\"strong\",[t._v(t._s(t.\$t(\"Your account has not been confirmed yet.\")))])]),e(\"p\",[t._v(t._s(t.\$t(\"Please click the link we have sent you after the registration to proceed.\")))]),e(\"p\",[e(\"resend-account-activation-link\",{attrs:{username:t.username}})],1)]):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[t.frontendConfig.maintenanceMode?e(\"div\",{staticClass:\"error\"},[e(\"maintenance-warning\")],1):t._e()]),e(\"transition\",{attrs:{name:\"fade\"}},[\"error\"==t.error?e(\"router-link\",{staticClass:\"error\",attrs:{to:\"/forgotten-password\"}},[e(\"strong\",[t._v(t._s(t.\$t(\"Forgot your password?\")))]),t._v(\" \"+t._s(t.\$t(\"Don’t worry, you can always reset your password via email. Click here to do so.\"))+\" \")]):t._e()],1),t.oauth||t.frontendConfig.maintenanceMode||!t.frontendConfig.accountsRegistrationEnabled?t._e():e(\"div\",{staticClass:\"additional-buttons\"},[e(\"router-link\",{staticClass:\"btn btn-white btn-wrapped\",attrs:{to:\"/forgotten-password\"}},[e(\"span\",{staticClass:\"pe-7s-help1 mr-1 login-button-icon\"}),t._v(\" \"+t._s(t.\$t(\"Forgot your password?\"))+\" \")]),e(\"router-link\",{staticClass:\"btn btn-white btn-wrapped\",attrs:{to:\"/register\"}},[e(\"img\",{attrs:{src:\"/assets/img/user.png\"}}),t._v(\" \"+t._s(t.\$t(\"Create an account\"))+\" \")])],1)],2)},r=[function(){var t=this,e=t._self._c;return e(\"div\",{staticClass:\"logo\"},[e(\"img\",{attrs:{src:s(7503),alt:\"SUPLA\"}})])},function(){var t=this,e=t._self._c;return e(\"span\",{staticClass:\"input-group-addon\"},[e(\"span\",{staticClass:\"pe-7s-user\"})])},function(){var t=this,e=t._self._c;return e(\"span\",{staticClass:\"input-group-addon\"},[e(\"span\",{staticClass:\"pe-7s-lock\"})])}],a=s(730),o=s(5874),i=s(2748),u=s(3651),c=s(527),l={props:[\"authenticating\",\"oauth\",\"error\",\"value\",\"intitialUsername\",\"submitButtonText\"],components:{ResendAccountActivationLink:o.A,ButtonLoadingDots:a.A,MaintenanceWarning:i.A},data(){return{username:\"\",password:\"\"}},mounted(){this.username=this.intitialUsername||\"\"},computed:{...(0,u.aH)(c.f,{frontendConfig:\"config\"})}},d=l,p=s(1656),m=(0,p.A)(d,n,r,!1,null,null,null),h=m.exports},7356:function(t,e,s){s.r(e),s.d(e,{default:function(){return g}});var n=function(){var t=this,e=t._self._c;return e(\"form\",{directives:[{name:\"title\",rawName:\"v-title\",value:t.\$t(\"Login\"),expression:\"\$t('Login')\"}],ref:\"loginForm\",staticClass:\"centered-form-container\",attrs:{method:\"post\"},on:{submit:function(e){return e.preventDefault(),t.login()}}},[e(\"login-form\",{attrs:{authenticating:t.authenticating,error:t.displayError},model:{value:t.user,callback:function(e){t.user=e},expression:\"user\"}})],1)},r=[],a=(s(8743),s(8116)),o=s(4131),i=s(9094),u=s(3651),c=s(5295),l=s(4549),d={components:{LoginForm:a.A},data(){return{authenticating:!1,user:void 0,displayError:!1}},mounted(){i.A.shiftTask(\"sessionExpired\")&&(this.displayError=\"sessionExpired\")},methods:{login(){this.authenticating||(this.authenticating=!0,this.displayError=!1,this.currentUserStore.authenticate(this.user.username,this.user.password).then((()=>{(0,l.Fz)(),this.\$router.push(this.\$router.currentRoute.query.target||\"/\").catch((()=>{}))})).catch((t=>{401==t.status?this.displayError=\"error\":409==t.status?this.displayError=\"disabled\":429==t.status?this.displayError=\"locked\":(console.warn(t),(0,o.A2)(this.\$t(\"Information\"),this.\$t(\"Sign in temporarily unavailable. Please try again later.\"))),this.authenticating=!1})))}},computed:{...(0,u.n2)(c.\$)}},p=d,m=s(1656),h=(0,m.A)(p,n,r,!1,null,null,null),g=h.exports},5874:function(t,e,s){s.d(e,{A:function(){return d}});var n=function(){var t=this,e=t._self._c;return e(\"div\",[t.loading?e(\"button-loading-dots\"):t.success||t.error?t.error?e(\"span\",[t._v(\" \"+t._s(t.\$t(t.error))+\" \")]):e(\"span\",[t._v(\" \"+t._s(t.\$t(\"The activation link has been sent again. Check the inbox.\"))+\" \")]):e(\"i18n-t\",{attrs:{keypath:\"Can’t find activation email? Please check your SPAM or Junk mail folders. Alternately please {clickHereLink} to resend.\"},scopedSlots:t._u([{key:\"clickHereLink\",fn:function(){return[e(\"a\",{on:{click:function(e){return t.resendActivationLink()}}},[t._v(t._s(t.\$t(\"click here\")))])]},proxy:!0}])})],1)},r=[],a=s(730),o=s(4131),i={props:[\"username\",\"notifications\"],components:{ButtonLoadingDots:a.A},data(){return{loading:!1,success:!1,error:\"\"}},methods:{resendActivationLink(){this.loading=!0;const t=this.\$http.patch(\"register-resend\",{email:this.username},{skipErrorHandler:[400,409]}).finally((()=>this.loading=!1));this.notifications?t.then((()=>(0,o.v0)(this.\$t(\"Successful\"),this.\$t(\"The activation link has been sent again. Check the inbox.\")))).catch((t=>(0,o.A2)(this.\$t(\"Error\"),this.\$t(t.body.message)))):t.then((()=>this.success=!0)).catch((t=>this.error=t.body.message))}}},u=i,c=s(1656),l=(0,c.A)(u,n,r,!1,null,null,null),d=l.exports},7503:function(t,e,s){t.exports=s.p+\"img/logo.b68428ad.svg\"}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/7356.ba88fbde.js";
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
        return new Source("", "@web/dist/js/7356.ba88fbde.js", "/var/www/cloud/web/dist/js/7356.ba88fbde.js");
    }
}
