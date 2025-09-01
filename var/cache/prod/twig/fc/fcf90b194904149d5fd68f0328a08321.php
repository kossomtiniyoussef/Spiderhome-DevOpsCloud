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

/* @web/dist/css/8620.3f92cc51.css */
class __TwigTemplate_26a29df12417fa997deac87821299a54 extends Template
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
        yield ".register-slider a.register-slider-next,.register-slider a.register-slider-prev{position:absolute;display:block;font-size:60px;color:hsla(0,0%,100%,.7);padding:0;background:transparent;transition:all .3s;top:47%}.register-slider a.register-slider-next:active,.register-slider a.register-slider-next:focus,.register-slider a.register-slider-next:hover,.register-slider a.register-slider-prev:active,.register-slider a.register-slider-prev:focus,.register-slider a.register-slider-prev:hover{color:#fff;background:transparent}.register-slider a.register-slider-next.register-slider-prev,.register-slider a.register-slider-prev.register-slider-prev{left:20px}.register-slider a.register-slider-next.register-slider-next,.register-slider a.register-slider-prev.register-slider-next{right:20px}.grecaptcha-badge{margin-bottom:50px}[data-v-1a42188e]{will-change:height;backface-visibility:hidden}.expand-enter-active,.expand-leave-active{transition:height .1s ease-in-out;overflow:hidden}.expand-enter,.expand-leave-to{height:0}.message[data-v-19b91b71]{padding-top:5%;text-align:center}.message i[data-v-19b91b71]{font-size:200px;display:inline-block;margin-bottom:40px}.message p[data-v-19b91b71]{font-size:17px;font-weight:300;margin-top:10px;opacity:.9}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/css/8620.3f92cc51.css";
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
        return new Source("", "@web/dist/css/8620.3f92cc51.css", "/var/www/cloud/web/dist/css/8620.3f92cc51.css");
    }
}
