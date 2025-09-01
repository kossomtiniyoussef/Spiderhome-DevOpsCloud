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

/* @web/assets/img/functions/210.svg */
class __TwigTemplate_bb7f02df6553c213dc6e699c7092f4c4 extends Template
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
        yield "<?xml version=\"1.0\" encoding=\"utf-8\"?>
<!-- Generator: Adobe Illustrator 19.0.0, SVG Export Plug-In . SVG Version: 6.00 Build 0)  -->
<svg version=\"1.1\" id=\"Layer_1\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" x=\"0px\" y=\"0px\"
\t viewBox=\"460 -461 1020 1022\" style=\"enable-background:new 460 -461 1020 1022;\" xml:space=\"preserve\">
<style type=\"text/css\">
\t.st0{fill:none;stroke:#000000;stroke-width:29;stroke-linecap:round;stroke-miterlimit:10;}
\t.st1{fill:none;stroke:#000000;stroke-width:20;stroke-linecap:round;stroke-miterlimit:10;}
\t.st2{fill:none;stroke:#000000;stroke-width:18;stroke-linecap:round;stroke-miterlimit:10;}
</style>
<g>
\t<line class=\"st0\" x1=\"959\" y1=\"-319.5\" x2=\"959\" y2=\"397\"/>
\t<line class=\"st0\" x1=\"959\" y1=\"-319.5\" x2=\"1034\" y2=\"-244.5\"/>
\t<line class=\"st0\" x1=\"1034\" y1=\"334.8\" x2=\"959\" y2=\"409.8\"/>
\t<line class=\"st0\" x1=\"959\" y1=\"-319.5\" x2=\"884\" y2=\"-244.5\"/>
\t<line class=\"st0\" x1=\"884\" y1=\"334.8\" x2=\"959\" y2=\"409.8\"/>
\t<line class=\"st1\" x1=\"1068.5\" y1=\"-331\" x2=\"857.5\" y2=\"-331\"/>
\t<line class=\"st2\" x1=\"1064.5\" y1=\"418.2\" x2=\"853.5\" y2=\"418.2\"/>
</g>
</svg>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/assets/img/functions/210.svg";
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
        return new Source("", "@web/assets/img/functions/210.svg", "/var/www/cloud/web/assets/img/functions/210.svg");
    }
}
