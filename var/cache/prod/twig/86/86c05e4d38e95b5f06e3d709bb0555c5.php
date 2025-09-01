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

/* @Supla/Help/de/iodevicehelp.html.twig */
class __TwigTemplate_3ca1c7dc4104b76319185729a39f69d2 extends Template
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
        yield "<h1>Eingabe -/Ausgabegeräte Geräte</h1>

<p><strong>E/A Geräte</strong> ermöglichen die Steuerung und das Überwachen des Zustandes der Ausrüstung zu Hause oder im Büro. Diese Geräte basieren auf der bekannten und weit verbreiteten Plattformen wie Raspberry Pi, Arduino oder ESP8266. Jedes Gerät hat die sog. Kanäle, ihre Menge und Bestimmungsort ist abhängig von der Geräte Konfiguration. Jeder Kanal kann als \"Eingang\" oder \"Ausgang\" verwendet werden und hat einen gewissen \"Typ\". <br /><br />
<strong>Eingabe</strong> – der Kanal kann die Daten erfassen, z. B. die Temperatur ablesen, den Status des Sensors überprüfen<br />
<strong>Ausgabe</strong> – der Kanal ermöglicht die Steuerung<br />
<strong>Typ</strong> – bestimmt die Art der verfügbaren Baugruppen, z.B. Relais, Thermometer<br />
<br /><br />
Kanal-Typ bestimmt den Bereich der verfügbaren Funktionen, z. B. Kanal \"Relais\" kann die Funktionen haben \"Pforte öffnen\" oder \"Tür öffnen\". Jeder Kanal kann von Ihnen je nach Ihren Bedürfnissen konfiguriert werden oder vollständig ausgeschaltet. Welche Funktionen wurden automatisch ausgewählt, beeinflusst welche Funktionen aus den installierten Client-Apps auf Smartphones und Tablets zur Verfügung stehen. <br/><br />Ausschalten des Gerätes wird automatisch alle Funktionen, die von diesem Gerät in Client-Apps zur Verfügung stehen, verstecken. Das Gerät einschalten wird Entstehung von Funktionen, die von diesem Gerät zur Verfügung stehen, einschalten. <br /><br />Gerätstatus legt fest, ob das Gerät gerade mit dem Server verbunden ist, und das Datum der letzten Verbindung beschreibt den Moment, wo die letzte Verbindung hergesstellt worden ist. <br /><br />Jede Funktion hat einen Bildunterschrift, z. B. \"Rolladen\", \"Tür\". Der Bildunterschrift kann geändert werden, um den Zweck der Funktion genau zu bestimmen, z. B. \"Balkon Rolladen\", \"Haustür\". Änderungen des Bildunterschriftes kannst du in den Eigenschaften des Kanales machen. Um bei dem standard Bildunterschrift zu bleiben, lass den Feld für den Bildunterschrift unerfüllt bleiben.<br /><br />
Um das E/A Gerät mit dem System verbinden, soll man in den Einstellungen Lokalisierung ID und Kennwort einfügen. Nach dem Anschluss an das Netzwerk und nach korrekter Authentifizierung, wird das Gerät automatisch in der Liste der Geräte angezeigt.<br /><br /><br /><br /></p>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/de/iodevicehelp.html.twig";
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
        return new Source("", "@Supla/Help/de/iodevicehelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/de/iodevicehelp.html.twig");
    }
}
