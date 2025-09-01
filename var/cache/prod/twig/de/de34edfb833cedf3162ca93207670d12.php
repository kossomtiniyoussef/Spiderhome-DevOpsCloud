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

/* @web/dist/js/6609.4150d38e.js */
class __TwigTemplate_c2cea426b4520c4d949657e39288b783 extends Template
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
        yield "\"use strict\";(self[\"webpackChunksupla_cloud_webapp\"]=self[\"webpackChunksupla_cloud_webapp\"]||[]).push([[6609],{9170:function(t,n,i){i.r(n),i.d(n,{default:function(){return w}});var e=function(){var t=this,n=t._self._c;return n(\"PendingChangesPage\",{attrs:{header:t.item.id?t.\$t(\"Edit reaction\"):t.\$t(\"New reaction\"),\"is-pending\":t.hasPendingChanges,\"dont-set-page-title\":\"\",deletable:!!t.item.id,cancellable:!!t.item.id},on:{delete:function(n){t.deleteConfirm=!0},cancel:function(n){return t.cancelChanges()},save:function(n){return t.submitForm()}}},[n(\"div\",{staticClass:\"channel-reaction row mt-3\"},[n(\"div\",{staticClass:\"col-sm-6\"},[n(\"transition-expand\",[t.displayValidationErrors&&!t.trigger?n(\"div\",{staticClass:\"alert alert-danger\"},[t._v(\" \"+t._s(t.\$t(\"Please select a condition\"))+\" \")]):t._e()]),n(\"ChannelReactionConditionChooser\",{staticClass:\"mb-3\",attrs:{subject:t.owningChannel},on:{input:function(n){return t.onChanged()}},model:{value:t.trigger,callback:function(n){t.trigger=n},expression:\"trigger\"}}),n(\"div\",{staticClass:\"or-hr\"},[t._v(t._s(t.\$t(\"THEN\")))]),n(\"transition-expand\",[!t.displayValidationErrors||t.action&&t.targetSubject?t._e():n(\"div\",{staticClass:\"alert alert-danger\"},[t._v(\" \"+t._s(t.\$t(\"Please select and configure the action\"))+\" \")])]),n(\"SubjectDropdown\",{staticClass:\"mb-3\",attrs:{\"channels-dropdown-params\":\"io=output&hasFunction=1\"},model:{value:t.targetSubject,callback:function(n){t.targetSubject=n},expression:\"targetSubject\"}},[t.targetSubject?n(\"div\",{staticClass:\"mt-3\"},[n(\"ChannelActionChooser\",{attrs:{subject:t.targetSubject,alwaysSelectFirstAction:!0,contextSubject:t.owningChannel},on:{input:function(n){return t.onChanged()}},model:{value:t.action,callback:function(n){t.action=n},expression:\"action\"}})],1):t._e()])],1),n(\"div\",{staticClass:\"col-sm-6\"},[n(\"div\",{staticClass:\"details-page-block\"},[n(\"h3\",{staticClass:\"text-center\"},[t._v(t._s(t.\$t(\"Settings\")))]),n(\"div\",{staticClass:\"hover-editable text-left\"},[n(\"dl\",[n(\"dd\",[t._v(t._s(t.\$t(\"Enabled\")))]),n(\"dt\",[n(\"toggler\",{on:{input:function(n){return t.onChanged()}},model:{value:t.enabled,callback:function(n){t.enabled=n},expression:\"enabled\"}})],1)])])]),n(\"div\",{staticClass:\"details-page-block\"},[n(\"ActivityConditionsForm\",{on:{input:function(n){return t.onChanged()}},model:{value:t.activityConditions,callback:function(n){t.activityConditions=n},expression:\"activityConditions\"}})],1)])]),t.deleteConfirm?n(\"modal-confirm\",{staticClass:\"modal-warning\",attrs:{header:t.\$t(\"Are you sure you want to delete this reaction?\"),loading:t.loading},on:{confirm:function(n){return t.deleteReaction()},cancel:function(n){t.deleteConfirm=!1}}}):t._e()],1)},o=[],a=function(){var t=this,n=t._self._c;return n(\"div\",[n(\"div\",{staticClass:\"panel-group panel-accordion m-0\"},t._l(t.possibleConditions,(function(i,e){return n(\"div\",{key:e},[n(\"div\",{class:[\"panel panel-default\",{\"panel-success\":t.isSelected(i)}]},[t.possibleConditions.length>1?n(\"div\",{staticClass:\"panel-heading d-flex\",on:{click:function(n){return t.changeCondition(i)}}},[n(\"a\",{staticClass:\"text-inherit flex-grow-1\",attrs:{role:\"button\",tabindex:\"0\"},on:{keydown:function(n){return!n.type.indexOf(\"key\")&&t._k(n.keyCode,\"enter\",13,n.key,\"Enter\")?null:(n.stopPropagation(),t.changeCondition(i))}}},[t._v(\" \"+t._s(t.\$t(i.caption(t.subject)))+\" \")]),n(\"div\",[t.isSelected(i)?n(\"span\",{staticClass:\"glyphicon glyphicon-ok\"}):t._e()])]):t._e(),t.isSelected(i)&&i.component?n(\"div\",[n(\"transition-expand\",[t.isSelected(i)?n(\"div\",{staticClass:\"panel-body\"},[n(i.component,t._b({tag:\"Component\",attrs:{subject:t.subject},model:{value:t.currentConditionJson,callback:function(n){t.currentConditionJson=n},expression:\"currentConditionJson\"}},\"Component\",i.props||{},!1))],1):t._e()])],1):t._e()])])})),0)])},s=[],c=i(6645),r=i(7802),d={components:{TransitionExpand:c.A},props:{subject:Object,value:Object},data(){return{currentCondition:void 0}},beforeMount(){!this.currentCondition&&this.value&&(this.currentCondition=(0,r.FZ)(this.subject.functionId,this.value)),this.currentCondition||1!==this.possibleConditions.length||this.changeCondition(this.possibleConditions[0])},methods:{isSelected(t){return t&&t.caption===this.currentCondition?.caption},changeCondition(t){(this.possibleConditions.length>1||!this.currentCondition)&&(this.currentCondition=t,this.currentConditionJson=this.currentCondition?.def?this.currentCondition.def():void 0)}},computed:{currentConditionJson:{get(){return this.value},set(t){this.\$emit(\"input\",t)}},possibleConditions(){return(r.zl[this.subject.functionId]||[]).filter((t=>!t.canBeSetForChannel||t.canBeSetForChannel(this.subject)))}},watch:{value(){this.value&&(this.currentCondition=(0,r.FZ)(this.subject.functionId,this.value))}}},l=d,h=i(1656),u=(0,h.A)(l,a,s,!1,null,null,null),g=u.exports,C=i(2318),p=i(5629),b=i(7498),v=i(4131),m=i(2752),f=i(1964),j=i(2350),y=i(7638),S={components:{ActivityConditionsForm:y.A,TransitionExpand:c.A,PendingChangesPage:m.A,ChannelActionChooser:p.A,SubjectDropdown:C.A,ChannelReactionConditionChooser:g},props:{item:Object},data(){return{trigger:void 0,targetSubject:void 0,action:void 0,enabled:void 0,hasPendingChanges:!1,deleteConfirm:!1,loading:!1,displayValidationErrors:!1,activityConditions:{},showConditionsHelp:!1}},beforeMount(){this.initFromItem()},methods:{onChanged(){this.hasPendingChanges=!0},cancelChanges(){this.initFromItem()},initFromItem(){this.displayValidationErrors=!1;const t=(0,f.A4)(this.item);this.trigger=t.trigger||void 0,this.targetSubject=t.subject,this.action=t.actionId?{id:t.actionId,param:t.actionParam}:void 0,this.enabled=t.enabled,this.activityConditions={activeFrom:t.activeFrom,activeTo:t.activeTo,activeHours:t.activeHours,activityConditions:t.activityConditions},this.\$nextTick((()=>this.hasPendingChanges=!1))},submitForm(){if(this.displayValidationErrors=!0,this.reaction.isValid){const t=this.item.id?\"updateReaction\":\"addNewReaction\";this.loading=!0,this[t]().then((()=>this.hasPendingChanges=!1)).then((()=>this.displayValidationErrors=!1)).finally((()=>this.loading=!1))}},addNewReaction(){return this.\$http.post(`channels/\${this.owningChannel.id}/reactions?include=subject,owningChannel`,this.reaction).then((t=>{this.\$emit(\"add\",t.body),j.A.\$emit(\"channel-updated\"),(0,v.v0)(this.\$t(\"Success\"),this.\$t(\"The reaction has been added\"))}))},updateReaction(){return this.\$http.put(`channels/\${this.owningChannel.id}/reactions/\${this.item.id}?include=subject,owningChannel`,this.reaction).then((t=>{this.\$emit(\"update\",t.body),(0,v.v0)(this.\$t(\"Success\"),this.\$t(\"The reaction has been changed\"))}))},deleteReaction(){this.loading=!0,this.\$http.delete(`channels/\${this.owningChannel.id}/reactions/\${this.item.id}`).then((()=>this.\$emit(\"delete\"))).then((()=>j.A.\$emit(\"channel-updated\"))).finally((()=>this.loading=!1))}},computed:{subjectCaption(){return this.targetSubject.ownSubjectType===b.A.NOTIFICATION?\"\":this.targetSubject.caption||`ID\${this.targetSubject.id} \${this.\$t(this.targetSubject.function.caption)}`},owningChannel(){return this.item?.owningChannel},reaction(){return{trigger:this.trigger,subjectId:this.targetSubject?.id,subjectType:this.targetSubject?.ownSubjectType,actionId:this.action?.id,actionParam:this.action?.param,enabled:this.enabled,isValid:!!(this.trigger&&this.action&&this.targetSubject),...this.activityConditions}}}},\$=S,_=(0,h.A)(\$,e,o,!1,null,\"cbd68692\",null),w=_.exports},2350:function(t,n,i){var e=i(2893);const o=new e[\"default\"];n.A=o}}]);";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/js/6609.4150d38e.js";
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
        return new Source("", "@web/dist/js/6609.4150d38e.js", "/var/www/cloud/web/dist/js/6609.4150d38e.js");
    }
}
