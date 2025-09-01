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

/* @Supla/Help/it/iodevicehelp.html.twig */
class __TwigTemplate_3bee25596865096d0d43db5c7d5dff58 extends Template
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
        yield "<h1>Dispositivo di Entrata/Uscita</h1>
<p><strong>I dispositivi di entrata/uscita</strong> permettono di manovrare o di monitorare lo stato delle attrezzature mobili della tua casa o del tuo ufficio. I dispositivi si basano sulle piattaforme diffuse e facilmente accessibili come Raspberry Pl, Arduino o ESP8266. Ciascuno di questi dispositivi è dotato di cosiddetti canali, le cui quantità e destinazione dipendono dalla singolare configurazione del dispositivo. Ogni canale può essere utilizzato sia come „Entrata” che „Uscita” ed è dotato di un „Tipo”. <br /><br /> 
<strong>Entrata</strong> – il canale può scaricare dati, ad esempio monitorare la temperatura, controllare lo stato del sensore<br /> 
<strong>Uscita</strong> – il canale permette di svolgere operazioni<br />
<strong>Tipo</strong> – determina il tipo del sottogruppo di telecomando, ad esempio il trasmettitore o il termometro<br />
<br /><br />
Il tipo del canale determina anche il campo delle funzioni disponibili, ad esempio il canale di tipo „Relè” può essere dotato di funzioni come „Apertura del cancello”, „Apertura della porta” ecc. Ciascun canale può essere impostato a tuo piacimento, a seconda delle tue esigenze oppure può essere tenuto completamente spento. La scelta delle funzioni automatiche determina le funzioni accessibili dalle applicazioni del cliente installate su smartphone e tablet. <br/><br />Lo spegnimento del dispositivo causerà il nascondersi di tutte le funzioni effettuate dal dispositivo su tutte le applicazioni del cliente. L’accensione del dispositivo causerà a sua volta la comparsa delle funzioni effettuate dal dispositivo. <br /><br /> Lo stato del dispositivo determina se esso è attualmente collegato al server e la data dell’ultimo accesso definisce il momento in cui è stato effettuato l’ultimo collegamento. <br /><br />Ogni funzione riporta una denominazione predefinita come „Avvolgibile”, „Porta”. La denominazione può essere cambiata nell’intento della specificazione più dettagliata di una data funzione, ad esempio „Tenda avvolgibile sul balcone”, „Porta di ingresso”. La rinomina va fatta nelle proprietà dei singoli canali. Per tornare alla denominazione predefinita basti lasciare vuota la casella della denominazione.<br /><br /> 
Per collegare il dispositivo di entrata/uscita al sistema bisogna mettere nelle impostazioni l’identificatore della localizzazione e la password. Dopo aver effettuato l’autorizzazione e l’accesso alla rete, il dispositivo apparirà automaticamente sull’elenco dei dispositivi. 
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/it/iodevicehelp.html.twig";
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
        return new Source("", "@Supla/Help/it/iodevicehelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/it/iodevicehelp.html.twig");
    }
}
