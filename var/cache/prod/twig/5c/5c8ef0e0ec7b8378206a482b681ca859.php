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

/* @web/dist/js/4637.71c4797a.js */
class __TwigTemplate_68cb0dfbc6c6123dee5d6a7dfadd29ac extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[4637],{4637:function(s,t,o){o.r(t),o.d(t,{default:function(){return w}});var a=function(){var s=this,t=s._self._c;return t(\"div\",{staticClass:\"container\"},[t(\"div\",{staticClass:\"row\"},[t(\"div\",{staticClass:\"col-lg-6 col-lg-offset-3\"},[t(\"div\",{staticClass:\"alert alert-info\"},[s._v(\" \"+s._s(s.\$t(\"Password change will result in clearing all active sessions. However, apps that have access to your account will still be able to authenticate unless you withdraw their permissions.\"))+\" \")]),t(\"form\",{on:{submit:function(t){return t.preventDefault(),s.changePassword()}}},[t(\"div\",{staticClass:\"form-group\"},[t(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:s.oldPassword,expression:\"oldPassword\"}],staticClass:\"form-control\",attrs:{type:\"password\",id:\"old-password\"},domProps:{value:s.oldPassword},on:{input:function(t){t.target.composing||(s.oldPassword=t.target.value)}}}),t(\"label\",{attrs:{for:\"old-password\"}},[s._v(s._s(s.\$t(\"Current Password\")))])]),t(\"div\",{staticClass:\"form-group\"},[t(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:s.newPassword,expression:\"newPassword\"}],staticClass:\"form-control\",attrs:{type:\"password\",id:\"new-password\"},domProps:{value:s.newPassword},on:{input:function(t){t.target.composing||(s.newPassword=t.target.value)}}}),t(\"label\",{attrs:{for:\"new-password\"}},[s._v(s._s(s.\$t(\"New password\")))])]),t(\"div\",{staticClass:\"form-group\"},[t(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:s.newPasswordConfirm,expression:\"newPasswordConfirm\"}],staticClass:\"form-control\",attrs:{type:\"password\",id:\"confirm-password\"},domProps:{value:s.newPasswordConfirm},on:{input:function(t){t.target.composing||(s.newPasswordConfirm=t.target.value)}}}),t(\"label\",{attrs:{for:\"confirm-password\"}},[s._v(s._s(s.\$t(\"Confirm Password\")))])]),t(\"button\",{staticClass:\"btn btn-green\",attrs:{type:\"submit\",disabled:s.loading}},[s.loading?t(\"button-loading-dots\"):t(\"span\",[s._v(s._s(s.\$t(\"Change the password and log out\")))])],1)])])])])},r=[],e=o(4131),n={data(){return{oldPassword:\"\",newPassword:\"\",newPasswordConfirm:\"\",loading:!1}},methods:{changePassword(){return this.oldPassword?this.newPassword!=this.newPasswordConfirm?(0,e.A2)(this.\$t(\"Error\"),this.\$t(\"The password and its confirm are not the same.\")):(this.loading=!0,void this.\$http.patch(\"users/current\",{action:\"change:password\",newPassword:this.newPassword,oldPassword:this.oldPassword}).then((()=>{(0,e.v0)(this.\$t(\"Successful\"),this.\$t(\"Password has been changed\")),document.getElementById(\"logoutButton\").dispatchEvent(new MouseEvent(\"click\"))})).finally((()=>this.loading=!1))):(0,e.A2)(this.\$t(\"Error\"),this.\$t(\"Current password is incorrect\"))}}},i=n,d=o(1656),l=(0,d.A)(i,a,r,!1,null,null,null),w=l.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/4637.71c4797a.js";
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
        return new Source("", "@web/dist/js/4637.71c4797a.js", "/var/www/cloud/web/dist/js/4637.71c4797a.js");
    }
}
