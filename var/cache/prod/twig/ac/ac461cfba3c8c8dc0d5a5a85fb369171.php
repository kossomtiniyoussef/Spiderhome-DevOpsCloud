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

/* @web/dist/js/4610.69d34053.js */
class __TwigTemplate_ff7bb79cd917ea828357d19e93825a18 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[4610],{4610:function(t,e,s){s.r(e),s.d(e,{default:function(){return c}});var a=function(){var t=this,e=t._self._c;return e(\"form\",{staticClass:\"centered-form-container\",on:{submit:function(e){return e.preventDefault(),t.remind()}}},[e(\"div\",{staticClass:\"centered-form recovery-form\"},[e(\"h1\",{directives:[{name:\"title\",rawName:\"v-title\"}]},[t._v(t._s(t.\$t(\"Password Reset\")))]),e(\"div\",{staticClass:\"form-group form-group-lg\"},[e(\"input\",{directives:[{name:\"focus\",rawName:\"v-focus\",value:!0,expression:\"true\"},{name:\"model\",rawName:\"v-model\",value:t.email,expression:\"email\"}],staticClass:\"form-control\",attrs:{autocomplete:\"off\",required:\"\",type:\"email\",placeholder:t.\$t(\"Enter your email address\")},domProps:{value:t.email},on:{input:function(e){e.target.composing||(t.email=e.target.value)}}})]),e(\"div\",{staticClass:\"form-group text-right\"},[e(\"button\",{staticClass:\"btn btn-black\",attrs:{type:\"submit\"}},[t.loading?e(\"button-loading-dots\"):e(\"span\",[t._v(t._s(t.\$t(\"RESET\")))])],1)]),t.sent?e(\"p\",[e(\"strong\",[t._v(t._s(t.\$t(\"Check your email box\")))])]):t.sentProblem?e(\"p\",[e(\"strong\",[t._v(t._s(t.\$t(\"Could not reset the password. Please try again later.\")))])]):t._e(),e(\"div\",{staticClass:\"text-center\"},[e(\"router-link\",{staticClass:\"back\",attrs:{to:\"/\"}},[e(\"i\",{staticClass:\"pe-7s-left-arrow\"})])],1)])])},o=[],r=s(730),i={components:{ButtonLoadingDots:r.A},data(){return{loading:!1,email:\"\",sent:!1,sentProblem:!1}},methods:{remind(){this.loading||(this.loading=!0,this.sent=this.sentProblem=!1,this.\$http.patch(\"forgotten-password\",{email:this.email}).then((()=>{this.email=\"\",this.sent=!0})).catch((()=>this.sentProblem=!0)).finally((()=>this.loading=!1)))}}},n=i,l=s(1656),u=(0,l.A)(n,a,o,!1,null,\"7dfa2c73\",null),c=u.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/4610.69d34053.js";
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
        return new Source("", "@web/dist/js/4610.69d34053.js", "/var/www/cloud/web/dist/js/4610.69d34053.js");
    }
}
