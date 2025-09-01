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

/* @web/dist/js/9874.5ee2342f.js */
class __TwigTemplate_a1c4af5f502e7effeeb5855d5b076c47 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[9874],{6893:function(i,t,s){s.r(t),s.d(t,{default:function(){return r}});var n=function(){var i=this,t=i._self._c;return t(\"div\",{staticClass:\"container\"},[t(\"loading-cover\",{attrs:{loading:void 0===i.notification}},[i.notification?t(\"div\",[t(\"p\",{staticClass:\"mb-5\"},[i._v(\" \"+i._s(i.\$t(\"Firmware of this device sends notifications in context of this channel. You can configure its recipients and content here. For more information consult the firmware issuer.\"))+\" \")]),t(\"div\",{staticClass:\"row\"},[t(\"div\",{staticClass:\"col-lg-offset-3 col-lg-6\"},[t(\"CustomNotificationEditForm\",{attrs:{notification:i.notification}})],1)])]):!1===i.notification?t(\"empty-list-placeholder\"):i._e()],1)],1)},o=[],e=s(286),a={components:{CustomNotificationEditForm:e.A},props:{subject:Object},data(){return{notification:void 0}},mounted(){this.\$http.get(`channels/\${this.subject.id}/notifications?onlyManaged=true&include=accessIds`).then((i=>{i.body.length>0&&(this.notification=i.body[0])})).finally((()=>{this.notification||(this.notification=!1)}))}},c=a,l=s(1656),d=(0,l.A)(c,n,o,!1,null,\"1dfaed8b\",null),r=d.exports},286:function(i,t,s){s.d(t,{A:function(){return f}});var n=function(){var i=this,t=i._self._c;return t(\"form\",{on:{submit:function(t){return t.preventDefault(),i.saveChanges()}}},[t(\"NotificationForm\",{attrs:{\"display-validation-errors\":!0,\"disable-title-message\":i.disableTitleMessage,\"disable-body-message\":i.disableBodyMessage,\"allow-no-recipients\":\"\"},model:{value:i.notificationFields,callback:function(t){i.notificationFields=t},expression:\"notificationFields\"}}),t(\"div\",{staticClass:\"text-center my-3\"},[t(\"button\",{staticClass:\"btn btn-white\",attrs:{type:\"submit\",disabled:!1===this.notificationFields.isValid||i.loading}},[t(\"i\",{staticClass:\"pe-7s-diskette\"}),i._v(\" \"+i._s(i.\$t(\"Save changes\"))+\" \")])])],1)},o=[],e=s(1713),a=s(4131),c={components:{NotificationForm:e.A},props:{notification:Object},data(){return{notificationFields:void 0,disableTitleMessage:void 0,disableBodyMessage:void 0,loading:!1}},beforeMount(){null===this.notification.title&&(this.disableTitleMessage=this.\$t(\"Notification title is set by the firmware.\")),null===this.notification.body&&(this.disableBodyMessage=this.\$t(\"Notification body is set by the firmware.\")),this.notificationFields={title:this.notification.title,body:this.notification.body,accessIds:this.notification.accessIds.map((i=>i.id))}},methods:{saveChanges(){this.loading=!0,this.\$http.put(`notifications/\${this.notification.id}`,this.notificationFields).then((()=>(0,a.v0)(this.\$t(\"Success\"),this.\$t(\"Data saved\")))).finally((()=>this.loading=!1))}}},l=c,d=s(1656),r=(0,d.A)(l,n,o,!1,null,null,null),f=r.exports}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/9874.5ee2342f.js";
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
        return new Source("", "@web/dist/js/9874.5ee2342f.js", "/var/www/cloud/web/dist/js/9874.5ee2342f.js");
    }
}
