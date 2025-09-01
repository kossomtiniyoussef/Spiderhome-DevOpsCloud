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

/* @Twig/layout.html.twig */
class __TwigTemplate_d998fa690aee6fa1abae70da366f4e2e extends Template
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
            'before_html' => [$this, 'block_before_html'],
            'title' => [$this, 'block_title'],
            'head' => [$this, 'block_head'],
            'body' => [$this, 'block_body'],
            'after_html' => [$this, 'block_after_html'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        $_v0 = (("The template \"" . $this->getTemplateName()) . "\" is deprecated since Symfony 4.4, will be removed in 5.0.");
        trigger_deprecation('', '',         $_v0." in \"@Twig/layout.html.twig\" at line 1.");
        // line 2
        yield from $this->unwrap()->yieldBlock('before_html', $context, $blocks);
        // line 3
        yield "<!DOCTYPE html>
<html>
    <head>
        <meta charset=\"";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getCharset(), "html", null, true);
        yield "\" />
        <meta name=\"robots\" content=\"noindex,nofollow\" />
        <meta name=\"viewport\" content=\"width=device-width,initial-scale=1\" />
        <title>";
        // line 9
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
        <link rel=\"icon\" type=\"image/png\" href=\"";
        // line 10
        yield Twig\Extension\CoreExtension::include($this->env, $context, "@Twig/images/favicon.png.base64");
        yield "\">
        <style>";
        // line 11
        yield Twig\Extension\CoreExtension::include($this->env, $context, "@Twig/exception.css.twig");
        yield "</style>
        ";
        // line 12
        yield from $this->unwrap()->yieldBlock('head', $context, $blocks);
        // line 13
        yield "    </head>
    <body>
        <header>
            <div class=\"container\">
                <h1 class=\"logo\">";
        // line 17
        yield Twig\Extension\CoreExtension::include($this->env, $context, "@Twig/images/symfony-logo.svg");
        yield " Symfony Exception</h1>

                <div class=\"help-link\">
                    <a href=\"https://symfony.com/doc/";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::constant("Symfony\\Component\\HttpKernel\\Kernel::VERSION"), "html", null, true);
        yield "/index.html\">
                        <span class=\"icon\">";
        // line 21
        yield Twig\Extension\CoreExtension::include($this->env, $context, "@Twig/images/icon-book.svg");
        yield "</span>
                        <span class=\"hidden-xs-down\">Symfony</span> Docs
                    </a>
                </div>
            </div>
        </header>

        ";
        // line 28
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 29
        yield "        ";
        yield Twig\Extension\CoreExtension::include($this->env, $context, "@Twig/base_js.html.twig");
        yield "
    </body>
</html>
";
        // line 32
        yield from $this->unwrap()->yieldBlock('after_html', $context, $blocks);
        yield from [];
    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_before_html(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 12
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_head(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 28
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 32
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_after_html(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Twig/layout.html.twig";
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
        return array (  157 => 32,  147 => 28,  137 => 12,  127 => 9,  117 => 2,  112 => 32,  105 => 29,  103 => 28,  93 => 21,  89 => 20,  83 => 17,  77 => 13,  75 => 12,  71 => 11,  67 => 10,  63 => 9,  57 => 6,  52 => 3,  50 => 2,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Twig/layout.html.twig", "/var/www/cloud/vendor/symfony/symfony/src/Symfony/Bundle/TwigBundle/Resources/views/layout.html.twig");
    }
}
