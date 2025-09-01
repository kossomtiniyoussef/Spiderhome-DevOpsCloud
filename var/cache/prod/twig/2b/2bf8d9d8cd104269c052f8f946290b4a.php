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

/* @web/dist/js/6653.01166676.js */
class __TwigTemplate_cb0c58682e53862cecb208de8cdfa351 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[6653],{6653:function(e,t,s){s.r(t),s.d(t,{default:function(){return c}});var i=function(){var e=this,t=e._self._c;return e.device.locked?t(\"div\",{staticClass:\"container\"},[t(\"div\",{staticClass:\"row\"},[t(\"div\",{staticClass:\"col-lg-6 col-lg-offset-3\"},[t(\"h2\",{staticClass:\"no-margin-top\"},[e._v(e._s(e.\$t(\"The device is locked\")))]),t(\"p\",[e._v(e._s(e.\$t(\"This device should be distributed and installed by the authorized installers only. If you are not an installer of the SUPLA devices and you do not own a valid installer certificate, please return this device to the seller.\")))]),t(\"p\",[e._v(e._s(e.\$t(\"Please provide the installer e-mail address to request the device unlock.\")))]),e.unlockPending?t(\"div\",{staticClass:\"alert alert-info\"},[e._v(\" \"+e._s(e.\$t(\"You have requested the device to be unlocked by the installer. We will notify you when they confirm your request.\"))+\" \")]):t(\"form\",{on:{submit:function(t){return t.preventDefault(),e.sendUnlockRequest()}}},[t(\"div\",{staticClass:\"form-group form-group-lg\"},[t(\"label\",{attrs:{for:\"\"}},[e._v(e._s(e.\$t(\"Installer e-mail address\")))]),t(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:e.email,expression:\"email\"}],staticClass:\"form-control form-control-lg text-center\",attrs:{type:\"email\",required:\"\"},domProps:{value:e.email},on:{input:function(t){t.target.composing||(e.email=t.target.value)}}})]),t(\"div\",{staticClass:\"form-group\"},[t(\"button\",{staticClass:\"btn btn-green\",attrs:{type:\"submit\",disabled:e.unlocking}},[e.unlocking?t(\"button-loading-dots\"):t(\"span\",[t(\"fa\",{attrs:{icon:\"unlock\"}}),e._v(\" \"+e._s(e.\$t(\"Request device unlock\"))+\" \")],1)],1)])])])])]):e._e()},l=[],n={props:{device:Object},data(){return{email:\"\",unlocking:!1,unlockPending:!1}},methods:{sendUnlockRequest(){this.unlocking=!0,this.\$http.patch(`iodevices/\${this.device.id}`,{action:\"unlock\",email:this.email}).then((()=>this.unlockPending=!0)).finally((()=>this.unlocking=!1))}}},a=n,o=s(1656),r=(0,o.A)(a,i,l,!1,null,null,null),c=r.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/6653.01166676.js";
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
        return new Source("", "@web/dist/js/6653.01166676.js", "/var/www/cloud/web/dist/js/6653.01166676.js");
    }
}
