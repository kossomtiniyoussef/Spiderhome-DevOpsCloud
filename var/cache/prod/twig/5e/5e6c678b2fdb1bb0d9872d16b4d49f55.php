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

/* @web/dist/css/3043.24350c5f.css */
class __TwigTemplate_54899d36001062799e5e28fad9314172 extends Template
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
        yield ".action-trigger-indicator{width:16px;height:16px;border-radius:4px;border:1px solid #606060}.action-trigger-indicator .action-trigger-indicator-button{border:1px solid #606060;width:8px;height:8px;border-radius:50%;margin-top:3px;margin-left:3px}.channel-buttons .btn{margin-bottom:5px;display:block}.btn-filters .btn-group-filters{margin-left:.5em}.VueCarousel{margin:0 -5px}.VueCarousel .VueCarousel-navigation--disabled{visibility:hidden}.VueCarousel .VueCarousel-navigation-button{background-color:#000!important;border-radius:50%;width:50px;height:50px;color:#fff!important;text-align:center;font-size:2em;line-height:1.1em;font-family:Quicksand!important;padding-top:3px!important}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-prev{left:-5px}.VueCarousel .VueCarousel-navigation-button.VueCarousel-navigation-next{right:-5px}.VueCarousel .VueCarousel-slide{padding:5px}.VueCarousel .VueCarousel-slide a:focus{color:inherit}.VueCarousel h2{margin-top:3px}.modal-body .VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.modal-body .VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}@media only screen and (max-width:995px){.VueCarousel .VueCarousel-navigation{display:flex;justify-content:space-between;padding:0 5px;margin-top:-5px;margin-bottom:10px}.VueCarousel .VueCarousel-navigation-button{position:static!important;top:auto;height:auto;width:auto;margin:0!important;padding:0!important;background-color:transparent!important;color:#606060!important;transform:none!important}}.square-modal-chooser .modal-container{max-width:none}.icon-preview{max-width:100%;max-height:156px;padding:5px}.dropbox{outline:2px dashed #eaeaea!important;background:#fff;color:#606060;position:relative;cursor:pointer}.dropbox:hover{outline:2px dashed #00d151!important}.dropbox p{padding:10px}.input-file{opacity:0;width:100%;height:100%;position:absolute;cursor:pointer}.user-icon-preview img{max-width:100%;max-height:100px}.user-icon-preview .icon-edit-button{position:absolute;top:0;left:0;opacity:0;transition:opacity .2s}.user-icon-preview .icon-edit-button i{font-size:2em;margin:0}.user-icon-preview:hover .icon-edit-button{opacity:1}.icons-list{gap:2px}.icons-list>a{display:flex;flex-direction:column;justify-content:center;width:120px;max-height:100px;border:1px solid #606060;padding:5px;position:relative;opacity:.8}.icons-list>a .channel-icon img{max-height:100%}.icons-list>a:hover{border-color:#00d151;opacity:1}.icons-list>a.active{border-color:#000;opacity:1}.icons-list>a.active:after{content:\"\";position:absolute;width:30px;height:31px;background:url(/dist/img/checked-corner.8e2d5988.svg) no-repeat;top:-1px;right:-1px;border-top-right-radius:3px;transition:all .5s ease-in-out;animation-duration:.5s;animation-fill-mode:both;animation-name:fadeIn}.reaction-condition-threshold input[type=number]{width:95px}.channel-action-executor .channel-action-chooser .channel-action-immediate-indicator{visibility:visible}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/3043.24350c5f.css";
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
        return new Source("", "@web/dist/css/3043.24350c5f.css", "/var/www/cloud/web/dist/css/3043.24350c5f.css");
    }
}
