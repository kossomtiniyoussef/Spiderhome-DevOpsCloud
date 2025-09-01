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

/* @web/dist/js/2195.08cb60b5.js */
class __TwigTemplate_657dac5fa4dd31d607b9687ff72737d9 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[2195],{2195:function(t,s,o){o.r(s),o.d(s,{default:function(){return u}});var e=function(){var t=this,s=t._self._c;return s(\"loading-cover\",{attrs:{loading:!t.tokenValid}},[t.tokenValid?s(\"form\",{staticClass:\"centered-form-container\",on:{submit:function(s){return s.preventDefault(),t.reset()}}},[s(\"div\",{staticClass:\"recovery-form centered-form\"},[s(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(\"Password Reset\")))]),s(\"div\",{staticClass:\"form-group\"},[s(\"label\",[t._v(t._s(t.\$t(\"Enter new password\")))]),s(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.password,expression:\"password\"}],staticClass:\"form-control\",attrs:{type:\"password\"},domProps:{value:t.password},on:{input:function(s){s.target.composing||(t.password=s.target.value)}}})]),s(\"div\",{staticClass:\"form-group\"},[s(\"label\",[t._v(t._s(t.\$t(\"Repeat password\")))]),s(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:t.passwordConfirm,expression:\"passwordConfirm\"}],staticClass:\"form-control\",attrs:{type:\"password\"},domProps:{value:t.passwordConfirm},on:{input:function(s){s.target.composing||(t.passwordConfirm=s.target.value)}}})]),s(\"div\",[s(\"button\",{staticClass:\"btn btn-black\",attrs:{type:\"submit\",disabled:t.loading}},[t.loading?s(\"button-loading-dots\"):s(\"span\",[t._v(t._s(t.\$t(\"RESET\")))])],1)])])]):t._e()])},r=[],a=(o(8743),o(730)),n=o(4131),i={components:{ButtonLoadingDots:a.A},props:[\"token\"],data(){return{loading:!1,password:\"\",passwordConfirm:\"\",tokenValid:!1}},mounted(){this.\$http.head(\"forgotten-password/\"+this.token,{skipErrorHandler:[400]}).then((()=>this.tokenValid=!0)).catch((()=>{(0,n.A2)(this.\$t(\"Error\"),this.\$t(\"Token does not exist\")),this.\$router.push({name:\"login\"})}))},methods:{reset(){return this.password.length<8?(0,n.A2)(this.\$t(\"Error\"),this.\$t(\"The password should be 8 or more characters.\")):this.password!=this.passwordConfirm?(0,n.A2)(this.\$t(\"Error\"),this.\$t(\"The password and its confirm are not the same.\")):(this.loading=!0,void this.\$http.put(\"forgotten-password/\"+this.token,{password:this.password}).then((()=>{(0,n.v0)(this.\$t(\"Success\"),this.\$t(\"Password has been changed\")),this.\$router.push({name:\"login\"})})).finally((()=>this.loading=!1)))}}},d=i,p=o(1656),l=(0,p.A)(d,e,r,!1,null,\"0ce35c04\",null),u=l.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/2195.08cb60b5.js";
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
        return new Source("", "@web/dist/js/2195.08cb60b5.js", "/var/www/cloud/web/dist/js/2195.08cb60b5.js");
    }
}
