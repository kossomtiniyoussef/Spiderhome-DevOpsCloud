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

/* @web/dist/js/1492.5606e741.js */
class __TwigTemplate_030de801554437d95e5c55550be8fdab extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[1492],{1492:function(e,t,n){n.r(t),n.d(t,{default:function(){return p}});var a=function(){var e=this,t=e._self._c;return t(\"loading-cover\",{staticClass:\"container text-center\",attrs:{loading:e.loading}},[t(\"h1\",{staticClass:\"nocapitalize\"},[e._v(e._s(e.\$t(\"The Terms and Conditions have changed\")))]),t(\"i\",{staticClass:\"pe-7s-note2 error-page-icon\",staticStyle:{\"font-size\":\"160px\"}}),t(\"h5\",[e._v(e._s(e.\$t(\"The Terms and Conditions have changed – please read them and accept.\")))]),t(\"regulations-checkbox\",{attrs:{\"implicit-agreement\":!0}}),t(\"div\",{staticClass:\"form-group\"},[t(\"a\",{staticClass:\"btn btn-yellow\",on:{click:function(t){return e.disagree()}}},[t(\"i\",{staticClass:\"pe-7s-back\"}),e._v(\" \"+e._s(e.\$t(\"I do not agree, get me out of here\"))+\" \")]),t(\"button\",{staticClass:\"btn btn-green\",attrs:{type:\"submit\"},on:{click:function(t){return e.agree()}}},[t(\"i\",{staticClass:\"pe-7s-check\"}),e._v(\" \"+e._s(e.\$t(\"I agree, take me to the app\"))+\" \")])])],1)},s=[],r=(n(8743),n(3043)),o=n(3651),i=n(5295),c={components:{RegulationsCheckbox:r.A},data(){return{loading:!1}},mounted(){this.userData.agreements.rules&&this.\$router.push(\"/\")},methods:{agree(){this.loading=!0,this.\$http.patch(\"users/current\",{action:\"agree:rules\"}).finally((()=>window.location.assign(window.location.toString())))},disagree(){document.getElementById(\"logoutButton\").dispatchEvent(new MouseEvent(\"click\"))}},computed:{...(0,o.aH)(i.\$,[\"userData\"])}},l=c,d=n(1656),u=(0,d.A)(l,a,s,!1,null,null,null),p=u.exports},3043:function(e,t,n){n.d(t,{A:function(){return d}});var a=function(){var e=this,t=e._self._c;return t(\"div\",[e.implicitAgreement?t(\"div\",{staticClass:\"form-group\"},[e._v(\" \"+e._s(e.\$t(\"I accept the Terms and Conditions and hereby agree for processing of my personal data for the purposes included in the said Terms and Conditions.\"))+\" \"),t(\"a\",{on:{click:function(t){t.preventDefault(),e.rulesShown=!0}}},[e._v(e._s(e.\$t(\"Please read the Terms and Conditions.\")))])]):t(\"label\",{staticClass:\"checkbox2\"},[t(\"input\",{directives:[{name:\"model\",rawName:\"v-model\",value:e.agreed,expression:\"agreed\"}],attrs:{type:\"checkbox\"},domProps:{checked:Array.isArray(e.agreed)?e._i(e.agreed,null)>-1:e.agreed},on:{change:[function(t){var n=e.agreed,a=t.target,s=!!a.checked;if(Array.isArray(n)){var r=null,o=e._i(n,r);a.checked?o<0&&(e.agreed=n.concat([r])):o>-1&&(e.agreed=n.slice(0,o).concat(n.slice(o+1)))}else e.agreed=s},function(t){return e.\$emit(\"input\",e.agreed)}]}}),t(\"span\",[e._v(\" \"+e._s(e.\$t(\"I accept the Terms and Conditions and hereby agree for processing of my personal data for the purposes included in the said Terms and Conditions.\"))+\" \"),t(\"a\",{on:{click:function(t){t.preventDefault(),e.rulesShown=!0}}},[e._v(e._s(e.\$t(\"Please read the Terms and Conditions.\")))])])]),e.rulesShown?t(\"regulations-modal\",{on:{confirm:function(t){e.rulesShown=!1}}}):e._e()],1)},s=[],r=n(7456),o={props:[\"value\",\"implicitAgreement\"],components:{RegulationsModal:r.A},data(){return{agreed:!1,rulesShown:!1}}},i=o,c=n(1656),l=(0,c.A)(i,a,s,!1,null,null,null),d=l.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/1492.5606e741.js";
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
        return new Source("", "@web/dist/js/1492.5606e741.js", "/var/www/cloud/web/dist/js/1492.5606e741.js");
    }
}
