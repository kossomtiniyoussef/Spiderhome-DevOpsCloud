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

/* @Supla/Email/confirm_deletion.html.twig */
class __TwigTemplate_cbce68f44b82ccbc62a6581cd470e57f extends Template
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
        $this->parent = $this->loadTemplate("@Supla/Email/template.html.twig", "@Supla/Email/confirm_deletion.html.twig", 1);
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA - Account Removal", [], "messages", ($context["userLocale"] ?? null));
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you really want to delete the account, here are the instructions.", [], "messages", ($context["userLocale"] ?? null));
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
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("We have been asked to delete your SUPLA Cloud account (%cloudHost%).", ["%cloudHost%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost()], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v0);
        // line 13
        yield "    ";
        $_v1 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 14
            yield "        ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Keep in mind that we will delete all your settings, configured devices, locations, schedules and all other features that you used in SUPLA along with your account.", [], "messages", ($context["userLocale"] ?? null));
            // line 15
            yield "    ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 13
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v1);
        // line 16
        yield "    ";
        $_v2 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you register yourself again in the future, some devices might need reconfiguration even if you use the same e-mail address.", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v2);
        // line 17
        yield "    ";
        $_v3 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Click the following link to confirm removal of your account on %cloudHost%.", ["%cloudHost%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost()], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v3);
        // line 18
        yield "    ";
        $_v4 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " <b>";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("THIS CANNOT BE UNDONE!", [], "messages", ($context["userLocale"] ?? null));
            yield "</b> ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v4);
        // line 19
        yield "    ";
        $_v5 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Delete my account", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateLinkButton($context, $_v5, $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getSvrUrl($context, ($context["confirmationUrl"] ?? null)), "danger");
        // line 20
        yield "    ";
        $_v6 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 21
            yield "        <b>";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("NOTICE!", [], "messages", ($context["userLocale"] ?? null));
            yield "</b>
        ";
            // line 22
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you do not want to delete your account on %cloudHost%, please do not click the link.", ["%cloudHost%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost()], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 20
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v6);
        yield from [];
    }

    // line 25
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
        return "@Supla/Email/confirm_deletion.html.twig";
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
        return array (  162 => 25,  157 => 20,  152 => 22,  147 => 21,  144 => 20,  135 => 19,  126 => 18,  117 => 17,  108 => 16,  106 => 13,  102 => 15,  99 => 14,  96 => 13,  87 => 12,  80 => 11,  74 => 8,  67 => 7,  61 => 4,  54 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/confirm_deletion.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/confirm_deletion.html.twig");
    }
}
