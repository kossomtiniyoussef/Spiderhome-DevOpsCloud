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

/* @Supla/Email/confirm_user.txt.twig */
class __TwigTemplate_db95f4ef18d0956be3a8b95c2f16f07b extends Template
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
        $this->parent = $this->loadTemplate("@Supla/Email/template.txt.twig", "@Supla/Email/confirm_user.txt.twig", 1);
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("SUPLA - Account Activation", [], "messages", ($context["userLocale"] ?? null));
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
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Thank you for registering an account with %cloudHost%. Please click the following link to complete activation of your account.", ["%cloudHost%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost()], "messages", ($context["userLocale"] ?? null));
        // line 12
        yield "

";
        // line 14
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getSvrUrl($context, ($context["confirmationUrl"] ?? null));
        yield "


";
        // line 17
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If the link is not working, please copy and paste it or enter manually in a new browser window.", [], "messages", ($context["userLocale"] ?? null));
        // line 18
        yield "

";
        // line 20
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("NOTICE!", [], "messages", ($context["userLocale"] ?? null));
        // line 21
        yield "
";
        // line 22
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you have not used this email address with %cloudHost%, please do not click the link.", ["%cloudHost%" => $this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost()], "messages", ($context["userLocale"] ?? null));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Email/confirm_user.txt.twig";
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
        return array (  101 => 22,  98 => 21,  96 => 20,  92 => 18,  90 => 17,  84 => 14,  80 => 12,  78 => 11,  74 => 9,  72 => 8,  65 => 7,  59 => 4,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/confirm_user.txt.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/confirm_user.txt.twig");
    }
}
