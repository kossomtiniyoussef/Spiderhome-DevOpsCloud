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

/* @Supla/Email/new_io_device.html.twig */
class __TwigTemplate_d620245c2ec980e9f2ebe9ee0a982fa3 extends Template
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
        $this->parent = $this->loadTemplate("@Supla/Email/template.html.twig", "@Supla/Email/new_io_device.html.twig", 1);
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA – new device has been added to your account", [], "messages", ($context["userLocale"] ?? null));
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("A confirmation upon successful device registration.", [], "messages", ($context["userLocale"] ?? null));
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
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("A new device has been added to your SUPLA-Cloud account.", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v0);
        // line 13
        yield "    ";
        $_v1 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 14
            yield "        ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device ID: %deviceId%", ["%deviceId%" => (("<b>" . CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "id", [], "any", false, false, false, 14)) . "</b>")], "messages", ($context["userLocale"] ?? null));
            // line 15
            yield "        <br>
        ";
            // line 16
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device name: %deviceName%", ["%deviceName%" => (("<b>" . CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "name", [], "any", false, false, false, 16)) . "</b>")], "messages", ($context["userLocale"] ?? null));
            // line 17
            yield "        <br>
        ";
            // line 18
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device software version: %deviceSoftwareVersion%", ["%deviceSoftwareVersion%" => (("<b>" . CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "softwareVersion", [], "any", false, false, false, 18)) . "</b>")], "messages", ($context["userLocale"] ?? null));
            // line 19
            yield "        <br>
        ";
            // line 20
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Registered from IP address: %deviceRegIp%", ["%deviceRegIp%" => (("<b>" . CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "regIp", [], "any", false, false, false, 20)) . "</b>")], "messages", ($context["userLocale"] ?? null));
            // line 21
            yield "    ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 13
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v1);
        // line 22
        yield "    ";
        $_v2 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Manage your new device in the SUPLA-Cloud or with your smartphone SUPLA app.", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateParagraph($_v2);
        // line 23
        yield "    ";
        $_v3 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            yield " ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("See in SUPLA-Cloud", [], "messages", ($context["userLocale"] ?? null));
            yield " ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateLinkButton($context, $_v3, $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudUrl($context, ("devices/" . CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "id", [], "any", false, false, false, 23))));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Email/new_io_device.html.twig";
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
        return array (  131 => 23,  122 => 22,  120 => 13,  116 => 21,  114 => 20,  111 => 19,  109 => 18,  106 => 17,  104 => 16,  101 => 15,  98 => 14,  95 => 13,  86 => 12,  79 => 11,  73 => 8,  66 => 7,  60 => 4,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/new_io_device.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/new_io_device.html.twig");
    }
}
