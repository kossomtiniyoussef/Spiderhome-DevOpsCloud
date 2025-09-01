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

/* @Supla/Help/pt/aidlisthelp.html.twig */
class __TwigTemplate_ae5a0781c2e3f54186c653ab0959f0f4 extends Template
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
        yield "<h1>Identificadores de Acesso</h1>

<p>O <strong>Identificador de Acesso</strong> constitui um tipo de chave que permite aceder ao sistema através do dispositivo do cliente (smartphones/tablets). <br /><br /> O utente usando um identificador terá acesso a todas as localizações atribuídas que estão ativas nesse momento, isto é, a todos os dispositivos de entrada/saída que funcionam dentro das localizações associadas. A política de criar identificadores e ligá-los às localizações depende exclusivamente de si. Pode criar um identificador para utentes individuais ou para grupos inteiros. Para distinguir mais facilmente o destino de cada identificador, crie denominações para cada um deles, p. ex. „Filhos”, „Pais”, „Empregados”, „Concelho de Administração”, „Rui Santos”. <br /><br /><strong> Alterar a senha requer introduzi-la novamente em todos os dispositivos de clientes que utilizam o identificador de acesso modificado. </strong><br /><br /> Desligar o Identificador de Acesso fará com que todos os dispositivos ligados ao sistema por este identificador fiquem desligados. O identificador desligado pode ligar novamente em qualquer momento.<br /><br />
Atribuir uma localização ao identificador de acesso, desligá-la bem como alterar automaticamente as configurações influencia o conteúdo e as configurações das aplicações de clientes instaladas nos smartphones e tablets.<br /><br /><br /><br /></p>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/pt/aidlisthelp.html.twig";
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
        return new Source("", "@Supla/Help/pt/aidlisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/pt/aidlisthelp.html.twig");
    }
}
