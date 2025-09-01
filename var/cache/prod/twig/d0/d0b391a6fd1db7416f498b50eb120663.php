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

/* @Supla/Email/confirm_device_unlock.html.twig */
class __TwigTemplate_94ae79117599b70941e5879e3a09b340 extends Template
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
        $this->parent = $this->loadTemplate("@Supla/Email/template.html.twig", "@Supla/Email/confirm_device_unlock.html.twig", 1);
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA - Confirm unlocking device for authorized installers", [], "messages", ($context["userLocale"] ?? null));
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA - Confirm unlocking device for authorized installers", [], "messages", ($context["userLocale"] ?? null));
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
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("We received an attempt to unlock a SUPLA device distributed for authorized installers only. The request came from the %deviceUserEmail% user from the SUPLA Cloud instance at %targetCloudUrl%.", ["%targetCloudUrl%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getSvrUrl($context), "%deviceUserEmail%" => (("<strong>" . ($context["deviceUserEmail"] ?? null)) . "</strong>")], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v0);
        // line 13
        yield "    ";
        $_v1 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Please find the device details below.", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v1);
        // line 14
        yield "    ";
        $_v2 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 15
            yield "        ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device name: %deviceName%", ["%deviceName%" => ($context["deviceName"] ?? null)], "messages", ($context["userLocale"] ?? null));
            yield "<br>
        ";
            // line 16
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device GUID: %deviceGuid%", ["%deviceGuid%" => ($context["deviceGuid"] ?? null)], "messages", ($context["userLocale"] ?? null));
            // line 17
            yield "    ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 14
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v2);
        // line 18
        yield "    ";
        $_v3 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you confirm the installation and wish to unlock this device, please click the link below.", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v3);
        // line 19
        yield "    ";
        $_v4 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Unlock the device", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateLinkButton($context, $_v4, $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getSvrUrl($context, ($context["confirmationUrl"] ?? null)), "success");
        // line 20
        yield "    ";
        $_v5 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 21
            yield "        <b>";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("NOTICE!", [], "messages", ($context["userLocale"] ?? null));
            yield "</b>
        ";
            // line 22
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you do not want to unlock this device, please do not click the link. It will automatically expire after 24 hours.", [], "messages", ($context["userLocale"] ?? null));
            // line 23
            yield "    ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 20
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v5);
        // line 24
        yield "    ";
        $_v6 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Please note, that the device mentioned in this message should be installed by certified SUPLA installers only.", [], "messages", ($context["userLocale"] ?? null));
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v6);
        yield from [];
    }

    // line 27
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
        return "@Supla/Email/confirm_device_unlock.html.twig";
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
        return array (  166 => 27,  155 => 24,  153 => 20,  149 => 23,  147 => 22,  142 => 21,  139 => 20,  130 => 19,  121 => 18,  119 => 14,  115 => 17,  113 => 16,  108 => 15,  105 => 14,  96 => 13,  87 => 12,  80 => 11,  74 => 8,  67 => 7,  61 => 4,  54 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/confirm_device_unlock.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/confirm_device_unlock.html.twig");
    }
}
