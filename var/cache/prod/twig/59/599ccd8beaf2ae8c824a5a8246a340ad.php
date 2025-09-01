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

/* @Supla/Help/de/loclisthelp.html.twig */
class __TwigTemplate_c9a851dfb2d36083855030e5a84a6bd6 extends Template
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
        yield "<h1>Lokalisierungen</h1>


<p>Um E/A Gerät mit dem System zu verbinden, soll man in seinen Einstellungen Lokalisierung ID und das Kennwort für die Authentifizierung eingeben. Auf diese Weise wird das Gerät ein Teil der Gruppe innerhalb der, durch den Benutzer, vorgegebenen Lokalisierung sein. Der Bereich der zu der bestimmten Lokalisierung gehört ist von dir abhängig. Die einzelnen Lokalisierungen soll man mit den ausgewählten <strong>Zugriffskennungen</strong> assoziieren, was ermöglicht die Beschreibung von Berechtigungen, die bestimmen, welcher Benutzer Zugriff auf diese Lokalisierungen hat.<br /><br />Lokalisierung kann jederzeit deaktiviert oder wieder aktiviert werden, wodurch die Geräte die im Bereich dieser Lokalisierung arbeiten, sichtbar  oder nicht sichtbar werden.<br /><br /><strong>Bei der Kennwort Änderung soll man das Kennwort in den Geräten, die in der modifizierten Lokalisierung arbeiten, eingeben.</strong><br /><br />Bildunterschrift der Lokalisierung beschreibt ihre Name und kann jeder Zeit geändert werden. Die neuen Einstellungen werden automatisch in den installierten auf Smartphones und Tablets Client-Apps eingetragen. 
<br /><br /><strong>Entfernung der Lokalisierung erfordert eine vorherige Entfernung aller E/A Geräte die an der entfernten Lokalisierung verbunden sind.</strong><br /><br />

Beispiele der Lokalisierungen:<br />
- Haus, Firma, Garten<br />
- Schlafzimmer, Badezimmer, Küche, Flur<br />
- Kundendienst, Servis, Buchhaltung<br />
- Garage 1, Garage 2<br /><br /><br /><br /><br />
</p>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/de/loclisthelp.html.twig";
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
        return new Source("", "@Supla/Help/de/loclisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/de/loclisthelp.html.twig");
    }
}
