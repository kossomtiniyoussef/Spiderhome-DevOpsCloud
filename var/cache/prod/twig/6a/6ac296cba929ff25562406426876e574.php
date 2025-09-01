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

/* @web/dist/css/7973.f54e9fa1.css */
class __TwigTemplate_8e4e95082419cbba70d7813a01a7955c extends Template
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
        yield ".login-form .logo{text-align:center;margin-bottom:20px}.login-form .logo img{width:150px;height:150px}.login-form .input-group-addon>span{font-size:2em}.login-form input[type=email].form-control,.login-form input[type=password].form-control,.login-form input[type=text].form-control{border:0;border-radius:0;border-bottom:1px solid #eaeaea;box-shadow:none;background:transparent;padding-left:0;padding-right:0}.login-form .additional-buttons{display:flex;justify-content:space-between}.login-form .additional-buttons>.btn{flex:1;max-width:48%;display:flex;justify-content:center;align-items:center}.login-form .additional-buttons>.btn img{float:left;height:23px;margin-right:5px}.login-form .additional-buttons>.btn .login-button-icon{color:#23a618;font-size:1.5em}.login-form .error{display:inline-block;background:#ffe836;padding:12px 20px;margin-top:15px;border-radius:3px;color:#000;margin-bottom:20px}.login-form .error p a{color:#009e3d}.login-form .error.locked{background:#f30;color:#fff}[data-v-1a42188e]{will-change:height;backface-visibility:hidden}.expand-enter-active,.expand-leave-active{transition:height .1s ease-in-out;overflow:hidden}.expand-enter,.expand-leave-to{height:0}.login-oauth-form-broker .login-password{display:none}.client-name-prompt{text-align:center;margin-bottom:25px}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/7973.f54e9fa1.css";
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
        return new Source("", "@web/dist/css/7973.f54e9fa1.css", "/var/www/cloud/web/dist/css/7973.f54e9fa1.css");
    }
}
