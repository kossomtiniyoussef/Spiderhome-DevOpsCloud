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

/* @Supla/Email/confirmation_after_device_unlock.txt.twig */
class __TwigTemplate_f570796886e9306e5f872828dca0747a extends Template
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
        $this->parent = $this->loadTemplate("@Supla/Email/template.txt.twig", "@Supla/Email/confirmation_after_device_unlock.txt.twig", 1);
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA – your device has been unlocked!", [], "messages", ($context["userLocale"] ?? null));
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Your device has been unlocked by the installer.", [], "messages", ($context["userLocale"] ?? null));
        // line 12
        yield "

";
        // line 14
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device ID: %deviceId%", ["%deviceId%" => ($context["deviceId"] ?? null)], "messages", ($context["userLocale"] ?? null));
        // line 15
        yield "
";
        // line 16
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device name: %deviceName%", ["%deviceName%" => ($context["deviceLabel"] ?? null)], "messages", ($context["userLocale"] ?? null));
        // line 17
        yield "

";
        // line 19
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudUrl($context, ("devices/" . ($context["deviceId"] ?? null)));
        yield "

";
        // line 21
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Manage your new device in the SUPLA-Cloud or with your smartphone SUPLA app.", [], "messages", ($context["userLocale"] ?? null));
        // line 22
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Email/confirmation_after_device_unlock.txt.twig";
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
        return array (  102 => 22,  100 => 21,  95 => 19,  91 => 17,  89 => 16,  86 => 15,  84 => 14,  80 => 12,  78 => 11,  74 => 9,  72 => 8,  65 => 7,  59 => 4,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/confirmation_after_device_unlock.txt.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/confirmation_after_device_unlock.txt.twig");
    }
}
