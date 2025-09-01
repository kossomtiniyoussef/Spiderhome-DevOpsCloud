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

/* @Supla/Help/pt/loclisthelp.html.twig */
class __TwigTemplate_62841e06c892ef82992650c397e57fb6 extends Template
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
        yield "<h1>Localizações</h1>

<p>Afim de ligar um dispositivo de entrada/saída ao sistema, é preciso introduzir nas configurações dele um identificador da localização e uma senha para autorizar. Assim o dispositivo torna-se uma parte do grupo situado dentro da localização definida pelo utente. A área abrangida por uma localização depende só de si. As localizações particulares devem ser associadas aos <strong>Identificadores do Acesso</strong> selecionados. Isso permite definir as competências, ou seja, as localizações às quais um utente tem acesso.<br /><br />Pode desligar ou ligar a localização em qualquer momento. Os dispositivos que funcionarão dentro da localização serão visíveis ou não.<br /><br /><strong>Alterar a senha requer introduzi-la novamente nos dispositivos funcionando dentro da localização modificada.</strong><br /><br />A denominação da localização é ao mesmo tempo o nome dela e pode ser alterada em qualquer momento. As novas configurações são introduzidas automaticamente nas aplicações dos clientes instaladas nos smartphones e tablets. 
<br /><br /><strong>Apagar uma localização requer suprimir anteriormente todos os dispositivos de entrada/saída ligados à localização suprimida.</strong><br /><br />

Exemplos das localizações:<br />
- Casa, Empresa, Jardim<br />
- Dormitório, Casa de banho, Cozinha, Corredor<br />
- Atendimento ao público, Serviço, Contabilidade<br />
- Garagem 1, Garagem 2<br /><br /><br /><br /><br />
</p>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/pt/loclisthelp.html.twig";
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
        return new Source("", "@Supla/Help/pt/loclisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/pt/loclisthelp.html.twig");
    }
}
