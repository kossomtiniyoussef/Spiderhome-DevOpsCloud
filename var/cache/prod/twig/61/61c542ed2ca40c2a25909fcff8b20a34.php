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

/* @Twig/Exception/error400.html.twig */
class __TwigTemplate_2aa4a1d26a578b9c89cb2628cf4307e3 extends Template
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

        $this->blocks = [
            'vue' => [$this, 'block_vue'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "@web/dist/index.html";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("@web/dist/index.html", "@Twig/Exception/error400.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_vue(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "    <error-page header-i18n=\"Invalid request\"
            message-i18n=\"The server has returned an HTTP 400 Error. It means that the request you tried to perform is invalid.\"
            ";
        // line 6
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["exception"] ?? null), "class", [], "any", false, false, false, 6) == "SuplaBundle\\Exception\\ApiException")) {
            // line 7
            yield "                guru-meditation=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["exception"] ?? null), "message", [], "any", false, false, false, 7), "html", null, true);
            yield "\"
            ";
        }
        // line 9
        yield "            icon=\"pe-7s-shuffle\"></error-page>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Twig/Exception/error400.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  70 => 9,  64 => 7,  62 => 6,  58 => 4,  51 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Twig/Exception/error400.html.twig", "/var/www/cloud/app/Resources/TwigBundle/views/Exception/error400.html.twig");
    }
}
