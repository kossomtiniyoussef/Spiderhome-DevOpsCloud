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

/* @Supla/Help/de/aidlisthelp.html.twig */
class __TwigTemplate_26dd4ea47764b4b14c14396a0f789419 extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<h1>Zugriffskennungen</h1>

<p><strong>Zugriffskennung</strong> ist ein Schlüssel, der Zugang zum System für die Client-Geräte (Smartphones / Tabletts) zur Verfügung stellt. <br /><br />Der Benutzer dieser Zugriffskennung wird Zugriff auf alle ihm zugewiesenen Lokaliesierungen haben, die im Moment aktiv sind, und somit auf alle E/ A Geräte die im Bereich der assizierten Lokalisierungen arbeiten. Die Regelung für die Zugriffskennung und ihre Verbindung mit den Lokaliesierungen liegt nur an Ihnen. Sie können eine Zugriffsennung für einzelne Benutzer oder ganze Gruppe erstellen. Um es einfacher zu machen, geben Sie jedem Benutzer einen Unterschrift. Zum Beispiel, \"Kinder\", \"Eltern\", \"Mitarbeiter\", \"Leitung\", \"Hermann Möller\". <br /><br /><strong>Kennwort Änderung erfordert die Eingabe des neuen Kennwortes für alle Client-Geräte die modifizierte Zugriffskennung nutzen. </strong><br /><br />Ausschalten der Zugriffskennung führt zur sofortigen Abschaltung aller an das System über die Zugriffskennung angeschlossenen Geräte. Die ausgeschaltene Zugriffskennung kann zu jeder Zeit wieder eingeschaltet werden.<br /><br />
Zuweisen oder auschalten der Lokalisierung zu der Zugriffskennung sowie auch Änderung der Einstellungen beeinflusst automatisch den Inhalt und die Einstellungen der Client-Apps die in Smartphones und Tabblets installiert sind.<br /><br /><br /><br /></p>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/de/aidlisthelp.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Help/de/aidlisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/de/aidlisthelp.html.twig");
    }
}
