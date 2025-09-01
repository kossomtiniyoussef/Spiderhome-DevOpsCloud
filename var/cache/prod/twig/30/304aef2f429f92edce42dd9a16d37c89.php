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

/* @Supla/Email/template.html.twig */
class __TwigTemplate_f5d157c48c95e1c37ccbdf9658f92f9e extends Template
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
            'subject' => [$this, 'block_subject'],
            'preheader' => [$this, 'block_preheader'],
            'body' => [$this, 'block_body'],
            'footer' => [$this, 'block_footer'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!doctype html>
<html>
<head>
    <meta name=\"viewport\"
            content=\"width=device-width\">
    <meta http-equiv=\"Content-Type\"
            content=\"text/html; charset=UTF-8\">
    <title>";
        // line 8
        yield from $this->unwrap()->yieldBlock('subject', $context, $blocks);
        yield "</title>
    <style>
        /* @formatter:off */
        /* -------------------------------------
            INLINED WITH htmlemail.io/inline
        ------------------------------------- */
        /* -------------------------------------
            RESPONSIVE AND MOBILE FRIENDLY STYLES
        ------------------------------------- */
        @media only screen and (max-width: 620px) {
            table.body h1 {
                font-size: 28px !important;
                margin-bottom: 10px !important;
            }

            table.body p,
            table.body ul,
            table.body ol,
            table.body td,
            table.body span,
            table.body a {
                font-size: 16px !important;
            }

            table.body td, table.body th {
                padding: 0;
            }

            table.body .wrapper,
            table.body .article {
                padding: 10px !important;
            }

            table.body .content {
                padding: 0 !important;
            }

            table.body .container {
                padding: 0 !important;
                width: 100% !important;
            }

            table.body .main {
                border-left-width: 0 !important;
                border-radius: 0 !important;
                border-right-width: 0 !important;
            }

            table.body .butn table {
                width: 100% !important;
            }

            table.body .butn a {
                width: 100% !important;
            }

            table.body .img-responsive {
                height: auto !important;
                max-width: 100% !important;
                width: auto !important;
            }
        }

        @media all {
            .ExternalClass {
                width: 100%;
            }

            .ExternalClass,
            .ExternalClass p,
            .ExternalClass span,
            .ExternalClass font,
            .ExternalClass td,
            .ExternalClass div {
                line-height: 100%;
            }

            .apple-link a {
                color: inherit !important;
                font-family: inherit !important;
                font-size: inherit !important;
                font-weight: inherit !important;
                line-height: inherit !important;
                text-decoration: none !important;
            }

            #MessageViewBody a {
                color: inherit;
                text-decoration: none;
                font-size: inherit;
                font-family: inherit;
                font-weight: inherit;
                line-height: inherit;
            }

            .butn-primary table td:hover {
                background-color: #00d151 !important;
            }

            .butn-primary a:hover {
                background-color: #00ab42 !important;
                border-color: #00ab42 !important;
            }

            .butn-danger table td:hover {
                background-color: #d9534f !important;
            }

            .butn-danger a:hover {
                background-color: #c73f3b !important;
                border-color: #c73f3b !important;
            }
        }
    </style>
</head>
<body class=\"\" style=\"background-color: #f6f6f6; font-family: sans-serif; -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.4; margin: 0; padding: 0; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;\">
<span class=\"preheader\" style=\"color: transparent; display: none; height: 0; max-height: 0; max-width: 0; opacity: 0; overflow: hidden; mso-hide: all; visibility: hidden; width: 0;\">";
        // line 124
        yield from $this->unwrap()->yieldBlock('preheader', $context, $blocks);
        yield "</span>
<table role=\"presentation\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"body\" style=\"border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; background-color: #f6f6f6;\">
    <tr>
        <td style=\"font-family: sans-serif; font-size: 14px; vertical-align: top;\">&nbsp;</td>
        <td class=\"container\" style=\"font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; Margin: 0 auto; max-width: 580px; padding: 10px; width: 580px;\">
            <div class=\"content\" style=\"box-sizing: border-box; display: block; Margin: 0 auto; max-width: 580px; padding: 10px;\">
                <div style=\"width: 75px; height: 75px; border-radius: 50%; background-color: #FFFFFF; text-align: center; padding-top: 10px; box-sizing: border-box; margin-left: auto; margin-right: auto; margin-bottom: 10px; margin-top: 5px\"><img src=\"cid:logo@supla.org\" width=\"56\" height=\"56\" border=\"0\" style=\"width: 56px; height: 56px\" alt=\"SUPLA\"></div>
                <table role=\"presentation\" class=\"main\" style=\"border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; background: #ffffff; border-radius: 3px;\">
                    <tr>
                        <td class=\"wrapper\" style=\"font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; padding: 20px;\">
                            <table role=\"presentation\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;\">
                                <tr>
                                    <td style=\"font-family: sans-serif; font-size: 14px; vertical-align: top;\">
                                        ";
        // line 137
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 138
        yield "                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <div class=\"footer\" style=\"clear: both; Margin-top: 10px; text-align: center; width: 100%;\">
                    <table role=\"presentation\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;\">
                        <tr>
                            <td class=\"content-block\" style=\"font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; font-size: 12px; color: #999999; text-align: center;\">
                                ";
        // line 148
        yield from $this->unwrap()->yieldBlock('footer', $context, $blocks);
        // line 153
        yield "                            </td>
                        </tr>
                        <tr>
                            <td class=\"content-block powered-by\" style=\"font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; font-size: 12px; color: #999999; text-align: center;\">
                                <a target=\"_blank\" class=\"apple-link\" style=\"text-decoration: underline; color: #999999; font-size: 12px; text-align: center;\" href=\"https://www.supla.org\">supla.org</a> |
                                <a target=\"_blank\" class=\"apple-link\" style=\"text-decoration: underline; color: #999999; font-size: 12px; text-align: center;\" href=\"";
        // line 158
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudUrl($context), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['SuplaBundle\Message\EmailTwigExtension']->getCloudHost(), "html", null, true);
        yield "</a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </td>
        <td style=\"font-family: sans-serif; font-size: 14px; vertical-align: top;\">&nbsp;</td>
    </tr>
</table>
</body>
</html>
";
        yield from [];
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_subject(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 124
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preheader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 137
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 148
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_footer(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 149
        yield "                                    ";
        $_v0 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 150
            yield "                                        ";
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("If you wish not to receive such messages, change it in your account settings [here].", [], "messages", ($context["userLocale"] ?? null));
            // line 151
            yield "                                    ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 149
        yield $this->extensions['SuplaBundle\Message\EmailTwigExtension']->generateUnsubscribeLink($context, $_v0);
        // line 152
        yield "                                ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Email/template.html.twig";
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
        return array (  282 => 152,  280 => 149,  276 => 151,  273 => 150,  270 => 149,  263 => 148,  253 => 137,  243 => 124,  233 => 8,  213 => 158,  206 => 153,  204 => 148,  192 => 138,  190 => 137,  174 => 124,  55 => 8,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Email/template.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Email/template.html.twig");
    }
}
