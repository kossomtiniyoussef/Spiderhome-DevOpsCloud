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

/* @web/dist/js/5186.d0a9ff8c.js */
class __TwigTemplate_c4b40fa83ee6cd73caa98aca35b55b38 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[5186],{5186:function(e,n,o){o.r(n),o.d(n,{default:function(){return p}});var u=function(){var e=this,n=e._self._c;return n(\"div\",{staticClass:\"terms-page\"},[n(\"div\",{staticClass:\"wrapper\"},[e.rulesShown?e._e():n(\"regulations-modal\",{on:{confirm:function(n){return e.goToLoginPage()}}})],1)])},s=[],a=(o(8743),o(7456)),t={props:[\"value\"],components:{RegulationsModal:a.A},data(){return{rulesShown:!1}},methods:{goToLoginPage(){this.\$router.push({name:\"login\"})}}},l=t,r=o(1656),i=(0,r.A)(l,u,s,!1,null,null,null),p=i.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/5186.d0a9ff8c.js";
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
        return new Source("", "@web/dist/js/5186.d0a9ff8c.js", "/var/www/cloud/web/dist/js/5186.d0a9ff8c.js");
    }
}
