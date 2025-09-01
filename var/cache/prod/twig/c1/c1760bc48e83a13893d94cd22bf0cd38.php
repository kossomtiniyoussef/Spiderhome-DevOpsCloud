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

/* @Twig/Exception/exception.txt.twig */
class __TwigTemplate_a8f88f4feb0c940b32cb94563a7966fa extends Template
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
        $_v0 = (("The template \"" . $this->getTemplateName()) . "\" is deprecated since Symfony 4.4, will be removed in 5.0.");
        trigger_deprecation('', '',         $_v0." in \"@Twig/Exception/exception.txt.twig\" at line 1.");
        // line 2
        yield "[exception] ";
        yield ((((($context["status_code"] ?? null) . " | ") . ($context["status_text"] ?? null)) . " | ") . CoreExtension::getAttribute($this->env, $this->source, ($context["exception"] ?? null), "class", [], "any", false, false, false, 2));
        yield "
[message] ";
        // line 3
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["exception"] ?? null), "message", [], "any", false, false, false, 3);
        yield "
";
        // line 4
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["exception"] ?? null), "toarray", [], "any", false, false, false, 4));
        foreach ($context['_seq'] as $context["i"] => $context["e"]) {
            // line 5
            yield "[";
            yield ($context["i"] + 1);
            yield "] ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["e"], "class", [], "any", false, false, false, 5);
            yield ": ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["e"], "message", [], "any", false, false, false, 5);
            yield "
";
            // line 6
            yield Twig\Extension\CoreExtension::include($this->env, $context, "@Twig/Exception/traces.txt.twig", ["exception" => $context["e"]], false);
            yield "

";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['i'], $context['e'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Twig/Exception/exception.txt.twig";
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
        return array (  67 => 6,  58 => 5,  54 => 4,  50 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Twig/Exception/exception.txt.twig", "/var/www/cloud/vendor/symfony/symfony/src/Symfony/Bundle/TwigBundle/Resources/views/Exception/exception.txt.twig");
    }
}
