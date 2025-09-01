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

/* @Supla/Help/fr/iodevicehelp.html.twig */
class __TwigTemplate_46f2cc1151cab078be520c51e1a06a18 extends Template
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
        yield "<h1>Dispositifs Entrée/Sortie</h1>

<p><strong>Les dispositifs entrée/sortie</strong> permettent de gérer ou suivre l'état d'équipement de votre maison ou bureau. Les dispositifs sont basés sur les disponibles plateformes populaires telles que Raspberry Pl, Arduino ou ESP8266. Chaque dispositif possède les soi-disant chaînes dont la quantité et destination dépendent de la configuration donnée d'un dispositif. Chaque chaîne peut servir comme „Entrée” ou „Sortie” et possède un „Type” déterminé. <br /><br />
<strong>Entrée</strong> - la chaîne peut mettre à jour des données, p.ex lire la température, vérifier l'état de capteur<br />
<strong>Sortie</strong> - la chaîne possibilite la gestion<br />
<strong>Type</strong> - il détermine le type de composant d'exécution, p.ex capteur, thermomètre<br />
<br /><br />
Le type de chaîne détermine aussi le champ de fonctions disponibles p.ex. La chaîne type „Relais” peut posséder la fonction „Ouverture portillon”, „Ouverture porte”, etc. Chaque chaîne peut être proprement configuré par vous en fonction de besoin ou complètement désactivé. Le type de fonctions choisies affecte automatiquement la disponibilité des fonctions à partir des applications client-side installés sur smartphones ou tablettes. <br/><br />La désactivation d'un dispositif fera disparaître automatiquement toutes le fonctions prises en charge par ce dispositif et cela sur toutes les applications client-side. L'activation d'un dispositif fera apparaître à nouveau des fonctions prises en charge par ce dispositif. <br /><br />Le status d'un dispositif détermine si ce dispositif est actuellement connecté au serveur et la date de dernière connexion détermine le moment où la dernière connexion a été entamée. <br /><br />Chaque fonction possède sa propre signature par défaut, p.ex. „Volet”, „Porte”. La signature peut être modifiée afin de définir précisemment la destination de la fonction donnée, p.ex. „Volet balcon”, „Porte entrée”. Vous pouvez modifier la signature dans les propriétés de chaque chaîne. Pour restaurer la signature par défaut, laissez le champ de signature vide.<br /><br />
Pour connecter un dispositif entrée/sortie au système, il faut saisir identifiant de lieu et mot de passe dans ses paramètres. Une fois connecté au réseau et autorisé avec succès, le dispositif apparaît automatiquement sur la liste de dispositifs.<br /><br /><br /><br /></p>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/fr/iodevicehelp.html.twig";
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
        return new Source("", "@Supla/Help/fr/iodevicehelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/fr/iodevicehelp.html.twig");
    }
}
