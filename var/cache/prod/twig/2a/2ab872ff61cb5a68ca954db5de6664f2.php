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

/* @web/assets/img/functions/236_2.svg */
class __TwigTemplate_3dbab35321a440eb377e76933c863056 extends Template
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
        yield "<svg width=\"144\" height=\"144\" viewBox=\"0 0 144 144\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
    <rect x=\"8\" y=\"16\" width=\"128\" height=\"116\" rx=\"2\" stroke=\"#282828\" stroke-width=\"4\"/>
    <rect x=\"20\" y=\"28\" width=\"104\" height=\"32\" rx=\"1\" stroke=\"#282828\" stroke-width=\"4\"/>
    <path d=\"M88.6824 77.266L72 72L55.3176 77.268C54.061 77.6647 52.9676 78.4283 52.1926 79.4505C51.4175 80.4726 51.0003 81.7012 51 82.962V95.982C51 111.03 70.32 119.34 71.1474 119.686L71.8908 120L72.6636 119.756C73.4931 119.492 93 113.136 93 95.982V82.962C93.0002 81.7009 92.5831 80.4718 91.808 79.4493C91.033 78.4268 89.9393 77.6628 88.6824 77.266Z\"
          stroke=\"#282828\" stroke-width=\"4\" stroke-linejoin=\"round\"/>
    <path d=\"M64 88L80 104\" stroke=\"#EB3A28\" stroke-width=\"4\" stroke-linecap=\"round\"/>
    <path d=\"M80 88L64 104\" stroke=\"#EB3A28\" stroke-width=\"4\" stroke-linecap=\"round\"/>
</svg>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/assets/img/functions/236_2.svg";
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
        return new Source("", "@web/assets/img/functions/236_2.svg", "/var/www/cloud/web/assets/img/functions/236_2.svg");
    }
}
