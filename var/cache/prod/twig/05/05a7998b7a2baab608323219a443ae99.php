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

/* @Supla/Email/confirm_deletion.txt.twig */
class __TwigTemplate_128b493d6a32e78698aa236aef11aac7 extends Template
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
        $this->parent = $this->loadTemplate("@Supla/Email/template.txt.twig", "@Supla/Email/confirm_deletion.txt.twig", 1);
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA - Account Removal", [], "messages", ($context["userLocale"] ?? null));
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("We have been asked to delete your SUPLA Cloud account (%cloudHost%).", ["%cloudHost%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost()], "messages", ($context["userLocale"] ?? null));
        // line 12
        yield "

";
        // line 14
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Keep in mind that we will delete all your settings, configured devices, locations, schedules and all other features that you used in SUPLA along with your account.", [], "messages", ($context["userLocale"] ?? null));
        // line 15
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you register yourself again in the future, some devices might need reconfiguration even if you use the same e-mail address.", [], "messages", ($context["userLocale"] ?? null));
        // line 16
        yield "

";
        // line 18
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Click the following link to confirm removal of your account on %cloudHost%.", ["%cloudHost%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost()], "messages", ($context["userLocale"] ?? null));
        // line 19
        yield "

";
        // line 21
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("THIS CANNOT BE UNDONE!", [], "messages", ($context["userLocale"] ?? null));
        // line 22
        yield "

";
        // line 24
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getSvrUrl($context, ($context["confirmationUrl"] ?? null));
        yield "


";
        // line 27
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If the link is not working, please copy and paste it or enter manually in a new browser window.", [], "messages", ($context["userLocale"] ?? null));
        // line 28
        yield "

";
        // line 30
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("NOTICE!", [], "messages", ($context["userLocale"] ?? null));
        // line 31
        yield "
";
        // line 32
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you do not want to delete your account on %cloudHost%, please do not click the link.", ["%cloudHost%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost()], "messages", ($context["userLocale"] ?? null));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Email/confirm_deletion.txt.twig";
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
        return array (  121 => 32,  118 => 31,  116 => 30,  112 => 28,  110 => 27,  104 => 24,  100 => 22,  98 => 21,  94 => 19,  92 => 18,  88 => 16,  86 => 15,  84 => 14,  80 => 12,  78 => 11,  74 => 9,  72 => 8,  65 => 7,  59 => 4,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/confirm_deletion.txt.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/confirm_deletion.txt.twig");
    }
}
