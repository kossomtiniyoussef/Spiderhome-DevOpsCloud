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

/* @web/dist/js/5268.7d73e4d4.js */
class __TwigTemplate_cd7e6590fd839fae4e97ea1967aba56b extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[5268],{7120:function(e,n,l){l.r(n),l.d(n,{default:function(){return g}});var a=function(){var e=this,n=e._self._c;return n(\"div\",[n(\"list-page\",{attrs:{\"header-i18n\":\"Channel groups\",tile:\"channel-group-tile\",filters:\"channel-group-filters\",endpoint:\"channel-groups\",\"create-new-label-i18n\":\"Add new channel group\",limit:e.userData.limits.channelGroup,\"details-route\":\"channelGroup\",subject:e.channel}})],1)},t=[],u=l(6083),r=l(3394),p=l(5672),o=l(2893),s=l(3651),c=l(5295);o[\"default\"].component(\"ChannelGroupTile\",r.A),o[\"default\"].component(\"ChannelGroupFilters\",p.A);var i={props:[\"channel\"],components:{ListPage:u.A},computed:{...(0,s.aH)(c.\$,[\"userData\"])}},h=i,d=l(1656),f=(0,d.A)(h,a,t,!1,null,null,null),g=f.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/5268.7d73e4d4.js";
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
        return new Source("", "@web/dist/js/5268.7d73e4d4.js", "/var/www/cloud/web/dist/js/5268.7d73e4d4.js");
    }
}
