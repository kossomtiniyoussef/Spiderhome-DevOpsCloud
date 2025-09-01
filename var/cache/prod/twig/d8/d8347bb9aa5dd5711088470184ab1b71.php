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

/* @Supla/Help/es/aidlisthelp.html.twig */
class __TwigTemplate_0abb7abb5027d66ea6ed3a7bb59f9427 extends Template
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
        yield "<h1>Identificadores de Acceso</h1>

<p><strong>Los identificadores de acceso</strong> constituyen una especie de clave que permite acceder al sistema a través de dispositivos de cliente (smartphones/tablets). <br /><br />El usuario que utilice un identificador dado tendrá acceso a todas las localizaciones asignadas que estén activos en un momento determinado y, por tanto, a todos los dispositivos de entrada/salida que operan dentro de las localizaciones relacionadas. La política de facilitar identificadores y conectarlos a las localizaciones depende exclusivamente de ti. Puedes crear un identificador para individuos o para grupos enteros. Añade un título para cada de ellos para poder distinguir fácilmente el uso de cada identificador, p.e. „Hijos”, „Padres”, „Trabajadores”, „Dirección”, „Antonio García”. <br /><br /><strong>El cambio de contraseña requiere que se introduzca una nueva contraseña en todos los dispositivos de cliente que usen el identificador de acceso modificado. </strong><br /><br /> La desactivación del Identificador de acceso ocasiona una inmediata desconexión de todos los dispositivos conectados al sistema a través de este identificador. No obstante, el identificador desactivado puede ser reactivado en cualquier momento.<br /><br />
La asignación de la localización al identificador de acceso, la desactivación de la misma y la modificación de los parámetros afectan automáticamente al contenido y a los ajustes de las aplicaciones de cliente instaladas en smartphones o tablets.<br /><br /><br /><br /></p>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/es/aidlisthelp.html.twig";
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
        return new Source("", "@Supla/Help/es/aidlisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/es/aidlisthelp.html.twig");
    }
}
