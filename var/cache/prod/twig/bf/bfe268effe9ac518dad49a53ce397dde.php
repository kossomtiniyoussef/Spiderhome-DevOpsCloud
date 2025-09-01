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

/* @Supla/Email/new_io_device.txt.twig */
class __TwigTemplate_06827fc10894d0166855c8f5d490e070 extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "@Supla/Email/template.txt.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("@Supla/Email/template.txt.twig", "@Supla/Email/new_io_device.txt.twig", 1);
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
        yield " ";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA – new device has been added to your account", [], "messages", ($context["userLocale"] ?? null));
        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Welcome!", [], "messages", ($context["userLocale"] ?? null));
        // line 9
        yield "

";
        // line 11
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("A new device has been added to your SUPLA-Cloud account.", [], "messages", ($context["userLocale"] ?? null));
        // line 12
        yield "

";
        // line 14
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device ID: %deviceId%", ["%deviceId%" => CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "id", [], "any", false, false, false, 14)], "messages", ($context["userLocale"] ?? null));
        // line 15
        yield "
";
        // line 16
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device name: %deviceName%", ["%deviceName%" => CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "name", [], "any", false, false, false, 16)], "messages", ($context["userLocale"] ?? null));
        // line 17
        yield "
";
        // line 18
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device software version: %deviceSoftwareVersion%", ["%deviceSoftwareVersion%" => CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "softwareVersion", [], "any", false, false, false, 18)], "messages", ($context["userLocale"] ?? null));
        // line 19
        yield "
";
        // line 20
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Registered from IP address: %deviceRegIp%", ["%deviceRegIp%" => CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "regIp", [], "any", false, false, false, 20)], "messages", ($context["userLocale"] ?? null));
        // line 21
        yield "
";
        // line 22
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudUrl($context, ("devices/" . CoreExtension::getAttribute($this->env, $this->source, ($context["device"] ?? null), "id", [], "any", false, false, false, 22)));
        yield "

";
        // line 24
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Manage your new device in the SUPLA-Cloud or with your smartphone SUPLA app.", [], "messages", ($context["userLocale"] ?? null));
        // line 25
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Email/new_io_device.txt.twig";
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
        return array (  111 => 25,  109 => 24,  104 => 22,  101 => 21,  99 => 20,  96 => 19,  94 => 18,  91 => 17,  89 => 16,  86 => 15,  84 => 14,  80 => 12,  78 => 11,  74 => 9,  72 => 8,  65 => 7,  59 => 4,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/new_io_device.txt.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/new_io_device.txt.twig");
    }
}
