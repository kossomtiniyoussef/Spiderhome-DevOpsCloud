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

/* @Supla/ExecuteDirectLink/directLinkHtmlResponse.html.twig */
class __TwigTemplate_da26f50a247de0700a699f6d227a65af extends Template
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
            'beforeVue' => [$this, 'block_beforeVue'],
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
        $this->parent = $this->loadTemplate("@web/dist/index.html", "@Supla/ExecuteDirectLink/directLinkHtmlResponse.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_beforeVue(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "    <script>
        window.directLink = ";
        // line 5
        yield json_encode(($context["directLink"] ?? null));
        yield ";
    </script>
";
        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_vue(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 10
        yield "    <div class=\"page-content\">
        <direct-link-execution-result ";
        // line 11
        if (($context["failureReason"] ?? null)) {
            yield "failure-reason=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["failureReason"] ?? null), "value", [], "any", false, false, false, 11), "html", null, true);
            yield "\"";
        }
        // line 12
        yield "                action=\"";
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "name", [], "any", true, true, false, 12)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["action"] ?? null), "name", [], "any", false, false, false, 12), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["action"] ?? null), "html", null, true)));
        yield "\"></direct-link-execution-result>
    </div>
    <page-footer></page-footer>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/ExecuteDirectLink/directLinkHtmlResponse.html.twig";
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
        return array (  86 => 12,  80 => 11,  77 => 10,  70 => 9,  62 => 5,  59 => 4,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/ExecuteDirectLink/directLinkHtmlResponse.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/ExecuteDirectLink/directLinkHtmlResponse.html.twig");
    }
}
