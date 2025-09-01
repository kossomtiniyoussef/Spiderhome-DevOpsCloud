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

/* @Twig/Exception/trace.html.twig */
class __TwigTemplate_9f19e4a949a413d0adff347b89819169 extends Template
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
        yield "<div class=\"trace-line-header break-long-words ";
        yield ((((CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", true, true, false, 1)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", false, false, false, 1), false)) : (false))) ? ("sf-toggle") : (""));
        yield "\" data-toggle-selector=\"#trace-html-";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["prefix"] ?? null), "html", null, true);
        yield "-";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["i"] ?? null), "html", null, true);
        yield "\" data-toggle-initial=\"";
        yield (((($context["style"] ?? null) == "expanded")) ? ("display") : (""));
        yield "\">
    ";
        // line 2
        if (((CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", true, true, false, 2)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", false, false, false, 2), false)) : (false))) {
            // line 3
            yield "        <span class=\"icon icon-close\">";
            yield Twig\Extension\CoreExtension::include($this->env, $context, "@Twig/images/icon-minus-square.svg");
            yield "</span>
        <span class=\"icon icon-open\">";
            // line 4
            yield Twig\Extension\CoreExtension::include($this->env, $context, "@Twig/images/icon-plus-square.svg");
            yield "</span>
    ";
        }
        // line 6
        yield "
    ";
        // line 7
        if (((($context["style"] ?? null) != "compact") && CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "function", [], "any", false, false, false, 7))) {
            // line 8
            yield "        <span class=\"trace-class\">";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\CodeExtension']->abbrClass($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "class", [], "any", false, false, false, 8), "html", null, true));
            yield "</span>";
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "type", [], "any", false, false, false, 8))) {
                yield "<span class=\"trace-type\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "type", [], "any", false, false, false, 8), "html", null, true);
                yield "</span>";
            }
            yield "<span class=\"trace-method\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "function", [], "any", false, false, false, 8), "html", null, true);
            yield "</span><span class=\"trace-arguments\">(";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\CodeExtension']->formatArgs(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "args", [], "any", false, false, false, 8));
            yield ")</span>
    ";
        }
        // line 10
        yield "
    ";
        // line 11
        if (((CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", true, true, false, 11)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", false, false, false, 11), false)) : (false))) {
            // line 12
            yield "        ";
            $context["line_number"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "line", [], "any", true, true, false, 12)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "line", [], "any", false, false, false, 12), 1)) : (1));
            // line 13
            yield "        ";
            $context["file_link"] = $this->extensions['Symfony\Bridge\Twig\Extension\CodeExtension']->getFileLink(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", false, false, false, 13), ($context["line_number"] ?? null));
            // line 14
            yield "        ";
            $context["file_path"] = Twig\Extension\CoreExtension::replace(Twig\Extension\CoreExtension::striptags($this->extensions['Symfony\Bridge\Twig\Extension\CodeExtension']->formatFile(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", false, false, false, 14), ($context["line_number"] ?? null))), [(" at line " . ($context["line_number"] ?? null)) => ""]);
            // line 15
            yield "        ";
            $context["file_path_parts"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), ($context["file_path"] ?? null), Twig\Extension\CoreExtension::constant("DIRECTORY_SEPARATOR"));
            // line 16
            yield "
        <span class=\"block trace-file-path\">
            in
            <a href=\"";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["file_link"] ?? null), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(Twig\Extension\CoreExtension::slice($this->env->getCharset(), ($context["file_path_parts"] ?? null), 0,  -1), Twig\Extension\CoreExtension::constant("DIRECTORY_SEPARATOR")), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("DIRECTORY_SEPARATOR"), "html", null, true);
            yield "<strong>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::last($this->env->getCharset(), ($context["file_path_parts"] ?? null)), "html", null, true);
            yield "</strong></a>";
            // line 20
            if (((($context["style"] ?? null) == "compact") && CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "function", [], "any", false, false, false, 20))) {
                yield "<span class=\"trace-type\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "type", [], "any", false, false, false, 20), "html", null, true);
                yield "</span><span class=\"trace-method\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "function", [], "any", false, false, false, 20), "html", null, true);
                yield "</span>";
            }
            // line 21
            yield "            (line ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["line_number"] ?? null), "html", null, true);
            yield ")
        </span>
    ";
        }
        // line 24
        yield "</div>
";
        // line 25
        if (((CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", true, true, false, 25)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", false, false, false, 25), false)) : (false))) {
            // line 26
            yield "    <div id=\"trace-html-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((($context["prefix"] ?? null) . "-") . ($context["i"] ?? null)), "html", null, true);
            yield "\" class=\"trace-code sf-toggle-content\">
        ";
            // line 27
            yield Twig\Extension\CoreExtension::replace($this->extensions['Symfony\Bridge\Twig\Extension\CodeExtension']->fileExcerpt(CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "file", [], "any", false, false, false, 27), CoreExtension::getAttribute($this->env, $this->source, ($context["trace"] ?? null), "line", [], "any", false, false, false, 27), 5), ["#DD0000" => "var(--highlight-string)", "#007700" => "var(--highlight-keyword)", "#0000BB" => "var(--highlight-default)", "#FF8000" => "var(--highlight-comment)"]);
            // line 32
            yield "
    </div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Twig/Exception/trace.html.twig";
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
        return array (  143 => 32,  141 => 27,  136 => 26,  134 => 25,  131 => 24,  124 => 21,  116 => 20,  108 => 19,  103 => 16,  100 => 15,  97 => 14,  94 => 13,  91 => 12,  89 => 11,  86 => 10,  70 => 8,  68 => 7,  65 => 6,  60 => 4,  55 => 3,  53 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Twig/Exception/trace.html.twig", "/var/www/cloud/vendor/symfony/symfony/src/Symfony/Bundle/TwigBundle/Resources/views/Exception/trace.html.twig");
    }
}
