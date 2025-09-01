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

/* @Supla/Help/fr/aidlisthelp.html.twig */
class __TwigTemplate_4f39d153f982df58004dae3f4b0e1400 extends Template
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
        yield "<h1>Identifiants d'Accès</h1>

<p><strong>L'identifiant d'accès</strong>  constitue une sorte de clé permettant d'obtenir un accès au système par le biais des dispositifs client (smartphones/tablettes). <br /><br />L'utilisateur qui se sert d'un identifiant donné aura l'accès à tous les lieux attribués qui sont actifs à un moment donné et de même à tous les dispositifs entrée/sortie fonctionnant à l'intérieur des lieux associés. À vous de gérer la politique d'attribution des identifiants et leur connexion à des lieux donnés. Vous pouvez créer un identifiant pour simples utilisateurs ou groupes entiers. Afin de distinguer plus facilement la destination d'un identifiant, attribuez une signature pour chacun d'eux. Par exemple „Enfants”, „Parents”, „Employés”, „Administration”, „Jean Martin”. <br /><br /><strong>La modification de mot de passe nécessite une réintroduction de celui-ci dans tous les dispositifs client-side se servant de l'identifiant d'accès modifié. </strong><br /><br />La désactivation d'un identifiant d'accès entraîne immédiatement une désactivation de tous les dispositifs qui sont connectés au système avec cet identifiant. L'identifiant désactivé peut être réactivé à tout moment.<br /><br />
L'attribution ou l'enlèvement d'un lieu pour l'identifiant d'accès ainsi que la modification des paramètres affecte automatiquement le contenu et les paramètres des applications client-side installés sur smartphones et tablettes.<br /><br /><br /><br /></p>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/fr/aidlisthelp.html.twig";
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
        return new Source("", "@Supla/Help/fr/aidlisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/fr/aidlisthelp.html.twig");
    }
}
