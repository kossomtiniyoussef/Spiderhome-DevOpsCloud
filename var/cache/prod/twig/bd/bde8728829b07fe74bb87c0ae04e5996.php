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

/* @Supla/Help/pt/iodevicehelp.html.twig */
class __TwigTemplate_8f1ae07929e10d4cbc8641a6bfaac2ad extends Template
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
        yield "<h1>Dispositivos de Entrada/Saída</h1>

<p><strong>Dispositivos de I/O</strong> permitem comandar ou controlar o estado dos equipamentos da sua casa ou do seu escritório. Os dispositivos baseiam-se nas plataformas conhecidas e disponíveis geralmente, tais com Raspberry PI, Arduino ou ESP8266. Cada dispositivo possui canais cujos números e destinos dependem da configuração do equipamento. Cada canal pode funcionar enquanto „Entrada” ou „Saída” e possui um „Tipo” específico. <br /><br />
<strong>Entrada</strong> – canal pode carregar os dados, p. ex. ler uma temperatura, verificar um sensor<br />
<strong>Saída</strong> – canal permite comandar os equipamentos<br /> 
<strong>Tipo</strong> – define um tipo do subconjunto de execução, p ex. Transmissor, Termómetro<br />
<br /><br />
O tipo do canal também determina o âmbito das funções disponíveis, p. ex. canal do tipo „Relé” pode ter as seguintes funções: „Abrir um portão”, „Abrir uma porta”, etc. Pode configurar cada canal em função das suas necessidades ou desligá-lo completamente. A seleção automática das funções influencia as funções disponíveis a partir da aplicação dos clientes instaladas nos smartphones e tablets. <br/><br /> Desligar o dispositivo fará com que todas as funções proporcionadas por este dispositivo fiquem escondidas automaticamente dentro de todas as aplicações dos clientes. As funções voltaram a ser visíveis quando ligar o dispositivo novamente. <br /><br /> O estatuto do dispositivo demonstra se ele está ligado ao server. A data da última ligação é um momento em que houve a última tentativa da ligação. <br /><br />  Cada função tem a sua denominação por defeito, p. ex. „Estore”, „Porta”. Pode mudá-la para definir com precisão o destino da função, p. ex. „Estore varanda”, „Porta de entrada”. Para alterar a denominação, aceda às propriedades de cada canal. Para voltar à denominação por defeito, deixe o campo vazio.<br /><br />
Afim de ligar um dispositivo de entrada/saída ao sistema, é preciso introduzir nas suas configurações um identificador da localização e uma senha. Logo que o dispositivo for ligado à rede e corretamente autorizado, aparecerá automaticamente na lista de dispositivos.<br /><br /><br /><br /></p>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/pt/iodevicehelp.html.twig";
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
        return new Source("", "@Supla/Help/pt/iodevicehelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/pt/iodevicehelp.html.twig");
    }
}
