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

/* @Supla/Email/confirm_device_unlock.txt.twig */
class __TwigTemplate_e0bd9c6cd5d2d46b1950689d8eb1134b extends Template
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
        $this->parent = $this->loadTemplate("@Supla/Email/template.txt.twig", "@Supla/Email/confirm_device_unlock.txt.twig", 1);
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
        yield "  ";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA - Confirm unlocking device for authorized installers", [], "messages", ($context["userLocale"] ?? null));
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("We received an attempt to unlock a SUPLA device distributed for authorized installers only. The request came from the %deviceUserEmail% user from the SUPLA Cloud instance at %targetCloudUrl%.", ["%targetCloudUrl%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getSvrUrl($context), "%deviceUserEmail%" => ($context["deviceUserEmail"] ?? null)], "messages", ($context["userLocale"] ?? null));
        // line 12
        yield "

";
        // line 14
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Please find the device details below.", [], "messages", ($context["userLocale"] ?? null));
        // line 15
        yield "

";
        // line 17
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device name: %deviceName%", ["%deviceName%" => ($context["deviceName"] ?? null)], "messages", ($context["userLocale"] ?? null));
        // line 18
        yield "
";
        // line 19
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Device GUID: %deviceGuid%", ["%deviceGuid%" => ($context["deviceGuid"] ?? null)], "messages", ($context["userLocale"] ?? null));
        // line 20
        yield "

";
        // line 22
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you confirm the installation and wish to unlock this device, please click the link below.", [], "messages", ($context["userLocale"] ?? null));
        // line 23
        yield "

";
        // line 25
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getSvrUrl($context, ($context["confirmationUrl"] ?? null));
        yield "


";
        // line 28
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If the link is not working, please copy and paste it or enter manually in a new browser window.", [], "messages", ($context["userLocale"] ?? null));
        // line 29
        yield "

";
        // line 31
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("NOTICE!", [], "messages", ($context["userLocale"] ?? null));
        // line 32
        yield "
";
        // line 33
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you do not want to unlock this device, please do not click the link. It will automatically expire after 24 hours.", [], "messages", ($context["userLocale"] ?? null));
        // line 34
        yield "
";
        // line 35
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Please note, that the device mentioned in this message should be installed by certified SUPLA installers only.", [], "messages", ($context["userLocale"] ?? null));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Email/confirm_device_unlock.txt.twig";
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
        return array (  129 => 35,  126 => 34,  124 => 33,  121 => 32,  119 => 31,  115 => 29,  113 => 28,  107 => 25,  103 => 23,  101 => 22,  97 => 20,  95 => 19,  92 => 18,  90 => 17,  86 => 15,  84 => 14,  80 => 12,  78 => 11,  74 => 9,  72 => 8,  65 => 7,  59 => 4,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/confirm_device_unlock.txt.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/confirm_device_unlock.txt.twig");
    }
}
