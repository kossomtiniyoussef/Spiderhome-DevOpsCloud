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

/* @web/dist/index.html */
class __TwigTemplate_8ebc563fa24680a5f519704cf94cb692 extends Template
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
            'beforeVue' => [$this, 'block_beforeVue'],
            'vue' => [$this, 'block_vue'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!doctype html><html lang=\"\"><head><meta charset=\"utf-8\"><meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\"><meta name=\"viewport\" content=\"width=device-width,initial-scale=1\"><meta name=\"theme-color\" content=\"#00732C\"><link rel=\"apple-touch-icon\" sizes=\"180x180\" href=\"/apple-touch-icon.png\"><link rel=\"icon\" type=\"image/png\" sizes=\"32x32\" href=\"/favicon-32x32.png\"><link rel=\"icon\" type=\"image/png\" sizes=\"16x16\" href=\"/favicon-16x16.png\"><link rel=\"icon\" href=\"/favicon.ico\"><title>SUPLA Cloud</title><style>@media (min-height: 500px) and (min-width: 768px) {  html, body {height: 100%;}  }
        #page-preloader {display: flex;flex-direction: column;justify-content: center;height: 100%;text-align: center;font-family: 'Quicksand', sans-serif;}
        #page-preloader img {width: 90%;max-width: 200px;margin: 0 auto;}
        #page-preloader .if-too-long {opacity: 0;transition: opacity 1s linear;padding-top: 30px;}
        #page-preloader.too-long .if-too-long {opacity: 1;}
        #page-preloader noscript {color: #F60;}
        .invisible { visibility: hidden; }
        .hidden { display: none; }</style><script defer=\"defer\" src=\"/dist/js/chunk-vendors.46cf8d01.js\"></script><script defer=\"defer\" src=\"/dist/js/app.f27224c7.js\"></script><link href=\"/dist/css/chunk-vendors.b32f8653.css\" rel=\"stylesheet\"><link href=\"/dist/css/app.e2e1ab0a.css\" rel=\"stylesheet\"></head><body><span class=\"hidden\">";
        // line 8
        yield from $this->unwrap()->yieldBlock('beforeVue', $context, $blocks);
        yield "</span><div id=\"vue-container\" class=\"hidden\">";
        yield from $this->unwrap()->yieldBlock('vue', $context, $blocks);
        yield "</div><div id=\"page-preloader\"><img src=\"/assets/img/preloaders/loader_1c_200.gif\"><noscript><h3>SUPLA-Cloud will not work without Javascript</h3></noscript><p class=\"if-too-long text-muted\">if it takes too long, try refreshing the page</p></div><script>setTimeout(function () {
        var preloader = document.getElementById('page-preloader');
        if (preloader) {
            preloader.className = 'too-long';
        }
    }, 8000);</script></body></html>";
        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_beforeVue(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_vue(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/dist/index.html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  53 => 8,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@web/dist/index.html", "/var/www/cloud/web/dist/index.html");
    }
}
