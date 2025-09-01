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

/* @Supla/Help/it/aidlisthelp.html.twig */
class __TwigTemplate_8f5bc553f731724dd7164583b435fa61 extends Template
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
        yield "<h1>Identificatori d’Accesso</h1>
<p><strong>L’identificatore d’accesso</strong> è una sorta di chiave che permette di ottenere l’accesso al sistema attraverso il dispositivo del cliente (smartphone/tablet). <br /><br /> L’utente che utilizza un dato identificatore avrà l’accesso a tutte le localizzazioni assegnategli, attive in un determinato momento, e di conseguenza a tutti i dispositivi di entrata/uscita che funzionano nell’ambito della localizzazione. Il modo di assegnazione degli identificatori e la loro connessione con le localizzazioni dipende solo dall’utente. Può essere creato un identificatore per i singoli utenti o per interi gruppi. Per distinguere meglio la destinazione dell’identificatore si consiglia di creare un nome per ciascuno di essi. Per esempio „Bambini”, „Genitori”, „Lavoratori”, „Consiglio di Amministrazione”, „Mario Rossi”. <br /><br /><strong>Dopo aver cambiato la password, essa va inserita di nuovo anche sui dispositivi del cliente usufruendo dell’identificatore d’accesso modificato. </strong><br /><br />Lo spegnimento dell’identificatore d’accesso provoca un’immediata disconnessione da tutti i dispositivi prima collegati al sistema attraverso quest’identificatore. L’identificatore spento può essere riavviato in ogni momento.<br /><br />
Sia l’assegnazione o la disconnessione della localizzazione dall’identificatore d’accesso che il cambiamento delle impostazioni influiscono immediatamente sul contenuto e sulle impostazioni delle applicazioni del cliente installate su smartphone e tablet.<br /><br /><br /><br /></p> 
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/it/aidlisthelp.html.twig";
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
        return new Source("", "@Supla/Help/it/aidlisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/it/aidlisthelp.html.twig");
    }
}
