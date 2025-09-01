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

/* @Supla/Email/resetpwd.html.twig */
class __TwigTemplate_ecff63a2ffae92f97d16202ded0b2096 extends Template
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
            'subject' => [$this, 'block_subject'],
            'preheader' => [$this, 'block_preheader'],
            'body' => [$this, 'block_body'],
            'footer' => [$this, 'block_footer'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "@Supla/Email/template.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("@Supla/Email/template.html.twig", "@Supla/Email/resetpwd.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_subject(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "    ";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA - Password reset", [], "messages", ($context["userLocale"] ?? null));
        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preheader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        yield "    ";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Password reset instructions.", [], "messages", ($context["userLocale"] ?? null));
        yield from [];
    }

    // line 11
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 12
        yield "    ";
        $_v0 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Please click the following link to reset your %cloudHost% password.", ["%cloudHost%" => ($context["cloudHost"] ?? null)], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v0);
        // line 13
        yield "    ";
        $_v1 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Reset Your Password", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateLinkButton($context, $_v1, $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getSvrUrl($context, ($context["confirmationUrl"] ?? null)));
        // line 14
        yield "    ";
        $_v2 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("This link is only valid for an hour.", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v2);
        // line 15
        yield "    ";
        $_v3 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 16
            yield "        <b>";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("NOTICE!", [], "messages", ($context["userLocale"] ?? null));
            yield "</b>
        ";
            // line 17
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you did not request this password reset, please ignore this information.", [], "messages", ($context["userLocale"] ?? null));
            // line 18
            yield "        ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("It is possible that another user have entered your email address by mistake while resetting password to their own account.", [], "messages", ($context["userLocale"] ?? null));
            // line 19
            yield "    ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 15
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v3);
        yield from [];
    }

    // line 22
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_footer(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Email/resetpwd.html.twig";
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
        return array (  136 => 22,  131 => 15,  127 => 19,  124 => 18,  122 => 17,  117 => 16,  114 => 15,  105 => 14,  96 => 13,  87 => 12,  80 => 11,  74 => 8,  67 => 7,  61 => 4,  54 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/resetpwd.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/resetpwd.html.twig");
    }
}
