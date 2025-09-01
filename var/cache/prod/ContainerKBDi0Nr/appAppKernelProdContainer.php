<?php

namespace ContainerKBDi0Nr;

use Symfony\Component\DependencyInjection\Argument\RewindableGenerator;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\DependencyInjection\Exception\InvalidArgumentException;
use Symfony\Component\DependencyInjection\Exception\LogicException;
use Symfony\Component\DependencyInjection\Exception\RuntimeException;
use Symfony\Component\DependencyInjection\ParameterBag\FrozenParameterBag;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

/*
 * This class has been auto-generated
 * by the Symfony Dependency Injection Component.
 *
 * @final
 */
class appAppKernelProdContainer extends Container
{
    private $buildParameters;
    private $containerDir;
    private $targetDir;
    private $parameters = [];
    private $getService;

    public function __construct(array $buildParameters = [], $containerDir = __DIR__)
    {
        $this->getService = \Closure::fromCallable([$this, 'getService']);
        $this->buildParameters = $buildParameters;
        $this->containerDir = $containerDir;
        $this->targetDir = \dirname($containerDir);
        $this->parameters = $this->getDefaultParameters();

        $this->services = $this->privates = [];
        $this->syntheticIds = [
            'kernel' => true,
        ];
        $this->methodMap = [
            'doctrine' => 'getDoctrineService',
            'doctrine.dbal.default_connection' => 'getDoctrine_Dbal_DefaultConnectionService',
            'doctrine.orm.default_entity_listener_resolver' => 'getDoctrine_Orm_DefaultEntityListenerResolverService',
            'doctrine.orm.default_entity_manager' => 'getDoctrine_Orm_DefaultEntityManagerService',
            'event_dispatcher' => 'getEventDispatcherService',
            'fos_rest.view_handler' => 'getFosRest_ViewHandlerService',
            'http_kernel' => 'getHttpKernelService',
            'message_bus' => 'getMessageBusService',
            'monolog.logger.supla_api_rate_limit' => 'getMonolog_Logger_SuplaApiRateLimitService',
            'monolog.logger.supla_autodiscover' => 'getMonolog_Logger_SuplaAutodiscoverService',
            'monolog.logger.supla_http_client' => 'getMonolog_Logger_SuplaHttpClientService',
            'monolog.logger.supla_server' => 'getMonolog_Logger_SuplaServerService',
            'request_stack' => 'getRequestStackService',
            'router' => 'getRouterService',
            'security.authorization_checker' => 'getSecurity_AuthorizationCheckerService',
            'security.token_storage' => 'getSecurity_TokenStorageService',
            'serializer' => 'getSerializerService',
            'translator' => 'getTranslatorService',
            'twig' => 'getTwigService',
        ];
        $this->fileMap = [
            'SuplaBundle\\Controller\\Api\\AccessIDController' => 'getAccessIDControllerService.php',
            'SuplaBundle\\Controller\\Api\\ChannelController' => 'getChannelControllerService.php',
            'SuplaBundle\\Controller\\Api\\ChannelGroupController' => 'getChannelGroupControllerService.php',
            'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController' => 'getChannelMeasurementLogsControllerService.php',
            'SuplaBundle\\Controller\\Api\\ClientAppController' => 'getClientAppControllerService.php',
            'SuplaBundle\\Controller\\Api\\DirectLinkController' => 'getDirectLinkControllerService.php',
            'SuplaBundle\\Controller\\Api\\EnumController' => 'getEnumControllerService.php',
            'SuplaBundle\\Controller\\Api\\IODeviceController' => 'getIODeviceControllerService.php',
            'SuplaBundle\\Controller\\Api\\IntegrationsController' => 'getIntegrationsControllerService.php',
            'SuplaBundle\\Controller\\Api\\LocationController' => 'getLocationControllerService.php',
            'SuplaBundle\\Controller\\Api\\MqttSettingsController' => 'getMqttSettingsControllerService.php',
            'SuplaBundle\\Controller\\Api\\NotificationController' => 'getNotificationControllerService.php',
            'SuplaBundle\\Controller\\Api\\OAuthController' => 'getOAuthControllerService.php',
            'SuplaBundle\\Controller\\Api\\ReactionController' => 'getReactionControllerService.php',
            'SuplaBundle\\Controller\\Api\\ScenesController' => 'getScenesControllerService.php',
            'SuplaBundle\\Controller\\Api\\ScheduleController' => 'getScheduleControllerService.php',
            'SuplaBundle\\Controller\\Api\\ServerController' => 'getServerControllerService.php',
            'SuplaBundle\\Controller\\Api\\StateWebhookController' => 'getStateWebhookControllerService.php',
            'SuplaBundle\\Controller\\Api\\TokenController' => 'getTokenControllerService.php',
            'SuplaBundle\\Controller\\Api\\UserController' => 'getUserControllerService.php',
            'SuplaBundle\\Controller\\Api\\UserIconController' => 'getUserIconControllerService.php',
            'SuplaBundle\\Controller\\DefaultController' => 'getDefaultControllerService.php',
            'SuplaBundle\\Controller\\ExecuteDirectLinkController' => 'getExecuteDirectLinkControllerService.php',
            'SuplaBundle\\Controller\\OAuth\\AuthorizeOAuthController' => 'getAuthorizeOAuthControllerService.php',
            'SuplaBundle\\Controller\\OAuth\\BrokerAuthorizeController' => 'getBrokerAuthorizeControllerService.php',
            'SuplaBundle\\Controller\\OAuth\\BrokerTokenController' => 'getBrokerTokenControllerService.php',
            'SuplaBundle\\Controller\\OAuth\\OAuthReauthenticateException' => 'getOAuthReauthenticateExceptionService.php',
            'Symfony\\Bundle\\FrameworkBundle\\Controller\\RedirectController' => 'getRedirectControllerService.php',
            'Symfony\\Bundle\\FrameworkBundle\\Controller\\TemplateController' => 'getTemplateControllerService.php',
            'cache.app' => 'getCache_AppService.php',
            'cache.app_clearer' => 'getCache_AppClearerService.php',
            'cache.global_clearer' => 'getCache_GlobalClearerService.php',
            'cache.system' => 'getCache_SystemService.php',
            'cache.system_clearer' => 'getCache_SystemClearerService.php',
            'cache_clearer' => 'getCacheClearerService.php',
            'cache_warmer' => 'getCacheWarmerService.php',
            'console.command.public_alias.SuplaBundle\\Command\\CheckDbConnectionCommand' => 'getCheckDbConnectionCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\ClearObsoleteAuditEntriesCommand' => 'getClearObsoleteAuditEntriesCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\ClearPassedRegistrationDatesCommand' => 'getClearPassedRegistrationDatesCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteBrokerCloudsCacheCommand' => 'getDeleteBrokerCloudsCacheCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteNotConfirmedUsersCommand' => 'getDeleteNotConfirmedUsersCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteObsoleteOauthTokensCommand' => 'getDeleteObsoleteOauthTokensCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteOldMeasurementLogsCommand' => 'getDeleteOldMeasurementLogsCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteOrphanedMeasurementLogsCommand' => 'getDeleteOrphanedMeasurementLogsCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DisableBrokenSchedulesCommand' => 'getDisableBrokenSchedulesCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DisableDemoClientAppsCommand' => 'getDisableDemoClientAppsCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DispatchCyclicTasksCommand' => 'getDispatchCyclicTasksCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\GenerateSchedulesExecutionsCommand' => 'getGenerateSchedulesExecutionsCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\ResendActivationEmailsCommand' => 'getResendActivationEmailsCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\SendSuplaServerMessagesCommand' => 'getSendSuplaServerMessagesCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\SynchronizeEspUpdatesCommand' => 'getSynchronizeEspUpdatesCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\SynchronizeOcrAuthKeysCommand' => 'getSynchronizeOcrAuthKeysCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Debug\\DebugAutodiscoverCommand' => 'getDebugAutodiscoverCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Debug\\DebugBrokerCommunicationCommand' => 'getDebugBrokerCommunicationCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Initialization\\CreateSqlProceduresAndViewsInitializationCommand' => 'getCreateSqlProceduresAndViewsInitializationCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Initialization\\InitializeCommand' => 'getInitializeCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Initialization\\MoveDependentChannelsToTheSameLocationCommand' => 'getMoveDependentChannelsToTheSameLocationCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Initialization\\OAuthCreateWebappClientInitializationCommand' => 'getOAuthCreateWebappClientInitializationCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\Initialization\\UpdateChannelConfigsInitializationCommand' => 'getUpdateChannelConfigsInitializationCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\OAuthCreateClientCommand' => 'getOAuthCreateClientCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\RegisterTargetCloudCommand' => 'getRegisterTargetCloudCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\SetAutodiscoverIpsCommand' => 'getSetAutodiscoverIpsCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\User\\ApiInfoCommand' => 'getApiInfoCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\User\\ChangeUserLimitsCommand' => 'getChangeUserLimitsCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\User\\CreateConfirmedUserCommand' => 'getCreateConfirmedUserCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\User\\DeleteUserCommand' => 'getDeleteUserCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\User\\SynchronizeUsersWithAutodiscoverCommand' => 'getSynchronizeUsersWithAutodiscoverCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\User\\UserInfoCommand' => 'getUserInfoCommandService.php',
            'console.command.public_alias.SuplaBundle\\Command\\User\\UserWebhookCommand' => 'getUserWebhookCommandService.php',
            'console.command_loader' => 'getConsole_CommandLoaderService.php',
            'container.env_var_processors_locator' => 'getContainer_EnvVarProcessorsLocatorService.php',
            'doctrine.dbal.measurement_logs_connection' => 'getDoctrine_Dbal_MeasurementLogsConnectionService.php',
            'doctrine.orm.measurement_logs_entity_manager' => 'getDoctrine_Orm_MeasurementLogsEntityManagerService.php',
            'error_controller' => 'getErrorControllerService.php',
            'filesystem' => 'getFilesystemService.php',
            'form.factory' => 'getForm_FactoryService.php',
            'form.type.file' => 'getForm_Type_FileService.php',
            'fos_oauth_server.controller.authorize' => 'getFosOauthServer_Controller_AuthorizeService.php',
            'fos_oauth_server.controller.token' => 'getFosOauthServer_Controller_TokenService.php',
            'monolog.logger.supla_cli' => 'getMonolog_Logger_SuplaCliService.php',
            'monolog.logger.supla_debug' => 'getMonolog_Logger_SuplaDebugService.php',
            'monolog.logger.supla_direct_links' => 'getMonolog_Logger_SuplaDirectLinksService.php',
            'monolog.logger.supla_migrations' => 'getMonolog_Logger_SuplaMigrationsService.php',
            'routing.loader' => 'getRouting_LoaderService.php',
            'security.authentication_utils' => 'getSecurity_AuthenticationUtilsService.php',
            'security.csrf.token_manager' => 'getSecurity_Csrf_TokenManagerService.php',
            'security.password_encoder' => 'getSecurity_PasswordEncoderService.php',
            'services_resetter' => 'getServicesResetterService.php',
            'session' => 'getSessionService.php',
            'twig.controller.exception' => 'getTwig_Controller_ExceptionService.php',
            'twig.controller.preview_error' => 'getTwig_Controller_PreviewErrorService.php',
            'validator' => 'getValidatorService.php',
        ];
        $this->aliases = [
            'database_connection' => 'doctrine.dbal.default_connection',
            'doctrine.orm.entity_manager' => 'doctrine.orm.default_entity_manager',
            'messenger.default_bus' => 'message_bus',
        ];
    }

    public function compile(): void
    {
        throw new LogicException('You cannot compile a dumped container that was already compiled.');
    }

    public function isCompiled(): bool
    {
        return true;
    }

    public function getRemovedIds(): array
    {
        return require $this->containerDir.\DIRECTORY_SEPARATOR.'removed-ids.php';
    }

    protected function load($file, $lazyLoad = true)
    {
        return require $this->containerDir.\DIRECTORY_SEPARATOR.$file;
    }

    protected function createProxy($class, \Closure $factory)
    {
        class_exists($class, false) || $this->load("{$class}.php");

        return $factory();
    }

    /*
     * Gets the public 'doctrine' shared service.
     *
     * @return \Doctrine\Bundle\DoctrineBundle\Registry
     */
    protected function getDoctrineService()
    {
        return $this->services['doctrine'] = new \Doctrine\Bundle\DoctrineBundle\Registry($this, $this->parameters['doctrine.connections'], $this->parameters['doctrine.entity_managers'], 'default', 'default');
    }

    /*
     * Gets the public 'doctrine.dbal.default_connection' shared service.
     *
     * @return \Doctrine\DBAL\Connection
     */
    protected function getDoctrine_Dbal_DefaultConnectionService()
    {
        $a = new \Doctrine\DBAL\Configuration();
        $a->setSchemaAssetsFilter(new \Doctrine\Bundle\DoctrineBundle\Dbal\SchemaAssetsFilterManager([0 => new \Doctrine\Bundle\DoctrineBundle\Dbal\RegexSchemaAssetFilter('~^(?!(esp_|supla_email_notifications|supla_(.+)_log))~')]));
        $a->setMiddlewares([]);
        $b = new \Symfony\Bridge\Doctrine\ContainerAwareEventManager(new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'doctrine.orm.default_listeners.attach_entity_listeners' => ['privates', 'doctrine.orm.default_listeners.attach_entity_listeners', 'getDoctrine_Orm_DefaultListeners_AttachEntityListenersService.php', true],
        ], [
            'doctrine.orm.default_listeners.attach_entity_listeners' => '?',
        ]));
        $b->addEventListener([0 => 'loadClassMetadata'], 'doctrine.orm.default_listeners.attach_entity_listeners');

        return $this->services['doctrine.dbal.default_connection'] = ($this->privates['doctrine.dbal.connection_factory'] ?? $this->getDoctrine_Dbal_ConnectionFactoryService())->createConnection(['driver' => 'pdo_mysql', 'dbname' => 'supla', 'host' => 'supla-db', 'password' => 'pass', 'port' => NULL, 'user' => 'supla', 'charset' => 'utf8mb4', 'driverOptions' => [], 'defaultTableOptions' => ['charset' => 'utf8', 'collate' => 'utf8_unicode_ci']], $a, $b, []);
    }

    /*
     * Gets the public 'doctrine.orm.default_entity_listener_resolver' shared service.
     *
     * @return \Doctrine\Bundle\DoctrineBundle\Mapping\ContainerEntityListenerResolver
     */
    protected function getDoctrine_Orm_DefaultEntityListenerResolverService()
    {
        $this->services['doctrine.orm.default_entity_listener_resolver'] = $instance = new \Doctrine\Bundle\DoctrineBundle\Mapping\ContainerEntityListenerResolver(new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'SuplaBundle\\Entity\\Main\\Listeners\\IODeviceChannelEntityListener' => ['privates', 'SuplaBundle\\Entity\\Main\\Listeners\\IODeviceChannelEntityListener', 'getIODeviceChannelEntityListenerService.php', true],
            'SuplaBundle\\Entity\\Main\\Listeners\\IODeviceEntityListener' => ['privates', 'SuplaBundle\\Entity\\Main\\Listeners\\IODeviceEntityListener', 'getIODeviceEntityListenerService.php', true],
            'SuplaBundle\\Entity\\Main\\Listeners\\SceneEntityListener' => ['privates', 'SuplaBundle\\Entity\\Main\\Listeners\\SceneEntityListener', 'getSceneEntityListenerService.php', true],
            'SuplaBundle\\Entity\\Main\\Listeners\\SceneOperationEntityListener' => ['privates', 'SuplaBundle\\Entity\\Main\\Listeners\\SceneOperationEntityListener', 'getSceneOperationEntityListenerService.php', true],
            'SuplaBundle\\Entity\\Main\\Listeners\\ValueBasedTriggerEntityListener' => ['privates', 'SuplaBundle\\Entity\\Main\\Listeners\\ValueBasedTriggerEntityListener', 'getValueBasedTriggerEntityListenerService.php', true],
        ], [
            'SuplaBundle\\Entity\\Main\\Listeners\\IODeviceChannelEntityListener' => '?',
            'SuplaBundle\\Entity\\Main\\Listeners\\IODeviceEntityListener' => '?',
            'SuplaBundle\\Entity\\Main\\Listeners\\SceneEntityListener' => '?',
            'SuplaBundle\\Entity\\Main\\Listeners\\SceneOperationEntityListener' => '?',
            'SuplaBundle\\Entity\\Main\\Listeners\\ValueBasedTriggerEntityListener' => '?',
        ]));

        $instance->registerService('SuplaBundle\\Entity\\Main\\Listeners\\IODeviceChannelEntityListener', 'SuplaBundle\\Entity\\Main\\Listeners\\IODeviceChannelEntityListener');
        $instance->registerService('SuplaBundle\\Entity\\Main\\Listeners\\IODeviceEntityListener', 'SuplaBundle\\Entity\\Main\\Listeners\\IODeviceEntityListener');
        $instance->registerService('SuplaBundle\\Entity\\Main\\Listeners\\SceneEntityListener', 'SuplaBundle\\Entity\\Main\\Listeners\\SceneEntityListener');
        $instance->registerService('SuplaBundle\\Entity\\Main\\Listeners\\SceneOperationEntityListener', 'SuplaBundle\\Entity\\Main\\Listeners\\SceneOperationEntityListener');
        $instance->registerService('SuplaBundle\\Entity\\Main\\Listeners\\ValueBasedTriggerEntityListener', 'SuplaBundle\\Entity\\Main\\Listeners\\ValueBasedTriggerEntityListener');

        return $instance;
    }

    /*
     * Gets the public 'doctrine.orm.default_entity_manager' shared service.
     *
     * @return \Doctrine\ORM\EntityManager
     */
    protected function getDoctrine_Orm_DefaultEntityManagerService($lazyLoad = true)
    {
        if ($lazyLoad) {
            return $this->services['doctrine.orm.default_entity_manager'] = $this->createProxy('EntityManager_9a5be93', function () {
                return \EntityManager_9a5be93::staticProxyConstructor(function (&$wrappedInstance, \ProxyManager\Proxy\LazyLoadingInterface $proxy) {
                    $wrappedInstance = $this->getDoctrine_Orm_DefaultEntityManagerService(false);

                    $proxy->setProxyInitializer(null);

                    return true;
                });
            });
        }

        $a = new \Doctrine\ORM\Configuration();

        $b = new \Doctrine\Persistence\Mapping\Driver\MappingDriverChain();

        $c = new \Doctrine\ORM\Mapping\Driver\SimplifiedXmlDriver([(\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/config/doctrine') => 'FOS\\OAuthServerBundle\\Entity']);
        $c->setGlobalBasename('mapping');

        $b->addDriver($c, 'FOS\\OAuthServerBundle\\Entity');
        $b->addDriver(new \Doctrine\ORM\Mapping\Driver\AnnotationDriver(($this->privates['annotations.cached_reader'] ?? $this->getAnnotations_CachedReaderService()), [0 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Entity/Main')]), 'SuplaBundle\\Entity\\Main');

        $a->setEntityNamespaces(['FOSOAuthServerBundle' => 'FOS\\OAuthServerBundle\\Entity', 'Main' => 'SuplaBundle\\Entity\\Main']);
        $a->setMetadataCache(new \Symfony\Component\Cache\Adapter\PhpArrayAdapter(($this->targetDir.''.'/doctrine/orm/default_metadata.php'), new \Symfony\Component\Cache\Adapter\ArrayAdapter()));
        $a->setQueryCache(($this->privates['cache.doctrine.orm.default.query'] ?? ($this->privates['cache.doctrine.orm.default.query'] = new \Symfony\Component\Cache\Adapter\ArrayAdapter())));
        $a->setResultCache(($this->privates['cache.doctrine.orm.default.result'] ?? ($this->privates['cache.doctrine.orm.default.result'] = new \Symfony\Component\Cache\Adapter\ArrayAdapter())));
        $a->setMetadataDriverImpl($b);
        $a->setProxyDir(($this->targetDir.''.'/doctrine/orm/Proxies'));
        $a->setProxyNamespace('Proxies');
        $a->setAutoGenerateProxyClasses(false);
        $a->setSchemaIgnoreClasses([]);
        $a->setClassMetadataFactoryName('Doctrine\\ORM\\Mapping\\ClassMetadataFactory');
        $a->setDefaultRepositoryClassName('Doctrine\\ORM\\EntityRepository');
        $a->setNamingStrategy(($this->privates['doctrine.orm.naming_strategy.default'] ?? ($this->privates['doctrine.orm.naming_strategy.default'] = new \Doctrine\ORM\Mapping\DefaultNamingStrategy())));
        $a->setQuoteStrategy(($this->privates['doctrine.orm.quote_strategy.default'] ?? ($this->privates['doctrine.orm.quote_strategy.default'] = new \Doctrine\ORM\Mapping\DefaultQuoteStrategy())));
        $a->setEntityListenerResolver(($this->services['doctrine.orm.default_entity_listener_resolver'] ?? $this->getDoctrine_Orm_DefaultEntityListenerResolverService()));
        $a->setRepositoryFactory(($this->privates['doctrine.orm.container_repository_factory'] ?? $this->getDoctrine_Orm_ContainerRepositoryFactoryService()));
        $a->addCustomNumericFunction('supla_is_now_active', 'SuplaBundle\\Model\\Doctrine\\IsNowActive');

        $instance = new \Doctrine\ORM\EntityManager(($this->services['doctrine.dbal.default_connection'] ?? $this->getDoctrine_Dbal_DefaultConnectionService()), $a);

        (new \Doctrine\Bundle\DoctrineBundle\ManagerConfigurator([], []))->configure($instance);

        return $instance;
    }

    /*
     * Gets the public 'event_dispatcher' shared service.
     *
     * @return \Symfony\Component\EventDispatcher\EventDispatcher
     */
    protected function getEventDispatcherService()
    {
        $this->services['event_dispatcher'] = $instance = new \Symfony\Component\EventDispatcher\EventDispatcher();

        $instance->addListener('security.authentication.failure', [0 => function () {
            return ($this->privates['SuplaBundle\\Auth\\UserLoginAttemptListener'] ?? $this->load('getUserLoginAttemptListenerService.php'));
        }, 1 => 'onInteractiveAuthenticationFailure'], 0);
        $instance->addListener('security.interactive_login', [0 => function () {
            return ($this->privates['SuplaBundle\\Auth\\UserLoginAttemptListener'] ?? $this->load('getUserLoginAttemptListenerService.php'));
        }, 1 => 'onInteractiveAuthenticationSuccess'], 0);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\ApiRateLimitListener'] ?? $this->getApiRateLimitListenerService());
        }, 1 => 'onKernelRequest'], 0);
        $instance->addListener('kernel.response', [0 => function () {
            return ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\ApiRateLimitListener'] ?? $this->getApiRateLimitListenerService());
        }, 1 => 'onKernelResponse'], 0);
        $instance->addListener('kernel.controller', [0 => function () {
            return ($this->privates['SuplaBundle\\EventListener\\UnavailableInMaintenanceRequestListener'] ?? $this->getUnavailableInMaintenanceRequestListenerService());
        }, 1 => 'onKernelController'], 0);
        $instance->addListener('kernel.response', [0 => function () {
            return ($this->privates['SuplaBundle\\EventListener\\ResponseContentLengthListener'] ?? ($this->privates['SuplaBundle\\EventListener\\ResponseContentLengthListener'] = new \SuplaBundle\EventListener\ResponseContentLengthListener()));
        }, 1 => '__invoke'], 0);
        $instance->addListener('kernel.response', [0 => function () {
            return ($this->privates['SuplaBundle\\EventListener\\FlushSuplaServerCommandsOnResponseListener'] ?? $this->getFlushSuplaServerCommandsOnResponseListenerService());
        }, 1 => '__invoke'], 0);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['fos_rest.body_listener'] ?? $this->getFosRest_BodyListenerService());
        }, 1 => 'onKernelRequest'], 10);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['fos_rest.versioning.listener'] ?? $this->getFosRest_Versioning_ListenerService());
        }, 1 => 'onKernelRequest'], 33);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['fos_rest.versioning.exclusion_listener'] ?? $this->getFosRest_Versioning_ExclusionListenerService());
        }, 1 => 'onKernelRequest'], 31);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['nelmio_cors.cors_listener'] ?? $this->getNelmioCors_CorsListenerService());
        }, 1 => 'onKernelRequest'], 250);
        $instance->addListener('FOS\\OAuthServerBundle\\Event\\PreAuthorizationEvent', [0 => function () {
            return ($this->privates['SuplaBundle\\Auth\\OAuthEventListener'] ?? $this->load('getOAuthEventListenerService.php'));
        }, 1 => 'onPreAuthorization'], 0);
        $instance->addListener('FOS\\OAuthServerBundle\\Event\\PostAuthorizationEvent', [0 => function () {
            return ($this->privates['SuplaBundle\\Auth\\OAuthEventListener'] ?? $this->load('getOAuthEventListenerService.php'));
        }, 1 => 'onPostAuthorization'], 0);
        $instance->addListener('kernel.exception', [0 => function () {
            return ($this->privates['SuplaBundle\\EventListener\\ApiExceptionHandler'] ?? $this->load('getApiExceptionHandlerService.php'));
        }, 1 => 'onException'], 0);
        $instance->addListener('kernel.response', [0 => function () {
            return ($this->privates['response_listener'] ?? ($this->privates['response_listener'] = new \Symfony\Component\HttpKernel\EventListener\ResponseListener('UTF-8')));
        }, 1 => 'onKernelResponse'], 0);
        $instance->addListener('kernel.response', [0 => function () {
            return ($this->privates['streamed_response_listener'] ?? ($this->privates['streamed_response_listener'] = new \Symfony\Component\HttpKernel\EventListener\StreamedResponseListener()));
        }, 1 => 'onKernelResponse'], -1024);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['locale_listener'] ?? $this->getLocaleListenerService());
        }, 1 => 'setDefaultLocale'], 100);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['locale_listener'] ?? $this->getLocaleListenerService());
        }, 1 => 'onKernelRequest'], 16);
        $instance->addListener('kernel.finish_request', [0 => function () {
            return ($this->privates['locale_listener'] ?? $this->getLocaleListenerService());
        }, 1 => 'onKernelFinishRequest'], 0);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['validate_request_listener'] ?? ($this->privates['validate_request_listener'] = new \Symfony\Component\HttpKernel\EventListener\ValidateRequestListener()));
        }, 1 => 'onKernelRequest'], 256);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['.legacy_resolve_controller_name_subscriber'] ?? $this->get_LegacyResolveControllerNameSubscriberService());
        }, 1 => 'resolveControllerName'], 24);
        $instance->addListener('kernel.controller_arguments', [0 => function () {
            return ($this->privates['exception_listener'] ?? $this->getExceptionListenerService());
        }, 1 => 'onControllerArguments'], 0);
        $instance->addListener('kernel.exception', [0 => function () {
            return ($this->privates['exception_listener'] ?? $this->getExceptionListenerService());
        }, 1 => 'logKernelException'], 0);
        $instance->addListener('kernel.exception', [0 => function () {
            return ($this->privates['exception_listener'] ?? $this->getExceptionListenerService());
        }, 1 => 'onKernelException'], -128);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['locale_aware_listener'] ?? $this->getLocaleAwareListenerService());
        }, 1 => 'onKernelRequest'], 15);
        $instance->addListener('kernel.finish_request', [0 => function () {
            return ($this->privates['locale_aware_listener'] ?? $this->getLocaleAwareListenerService());
        }, 1 => 'onKernelFinishRequest'], -15);
        $instance->addListener('console.error', [0 => function () {
            return ($this->privates['console.error_listener'] ?? $this->load('getConsole_ErrorListenerService.php'));
        }, 1 => 'onConsoleError'], -128);
        $instance->addListener('console.terminate', [0 => function () {
            return ($this->privates['console.error_listener'] ?? $this->load('getConsole_ErrorListenerService.php'));
        }, 1 => 'onConsoleTerminate'], -128);
        $instance->addListener('console.error', [0 => function () {
            return ($this->privates['console.suggest_missing_package_subscriber'] ?? ($this->privates['console.suggest_missing_package_subscriber'] = new \Symfony\Bundle\FrameworkBundle\EventListener\SuggestMissingPackageSubscriber()));
        }, 1 => 'onConsoleError'], 0);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['session_listener'] ?? $this->getSessionListenerService());
        }, 1 => 'onKernelRequest'], 128);
        $instance->addListener('kernel.response', [0 => function () {
            return ($this->privates['session_listener'] ?? $this->getSessionListenerService());
        }, 1 => 'onKernelResponse'], -1000);
        $instance->addListener('kernel.finish_request', [0 => function () {
            return ($this->privates['session_listener'] ?? $this->getSessionListenerService());
        }, 1 => 'onFinishRequest'], 0);
        $instance->addListener('Symfony\\Component\\Messenger\\Event\\WorkerMessageFailedEvent', [0 => function () {
            return ($this->privates['messenger.retry.send_failed_message_for_retry_listener'] ?? $this->load('getMessenger_Retry_SendFailedMessageForRetryListenerService.php'));
        }, 1 => 'onMessageFailed'], 100);
        $instance->addListener('Symfony\\Component\\Messenger\\Event\\WorkerStartedEvent', [0 => function () {
            return ($this->privates['messenger.listener.stop_worker_on_restart_signal_listener'] ?? $this->load('getMessenger_Listener_StopWorkerOnRestartSignalListenerService.php'));
        }, 1 => 'onWorkerStarted'], 0);
        $instance->addListener('Symfony\\Component\\Messenger\\Event\\WorkerRunningEvent', [0 => function () {
            return ($this->privates['messenger.listener.stop_worker_on_restart_signal_listener'] ?? $this->load('getMessenger_Listener_StopWorkerOnRestartSignalListenerService.php'));
        }, 1 => 'onWorkerRunning'], 0);
        $instance->addListener('Symfony\\Component\\Mailer\\Event\\MessageEvent', [0 => function () {
            return ($this->privates['mailer.envelope_listener'] ?? ($this->privates['mailer.envelope_listener'] = new \Symfony\Component\Mailer\EventListener\EnvelopeListener(NULL, NULL)));
        }, 1 => 'onMessage'], -255);
        $instance->addListener('Symfony\\Component\\Mailer\\Event\\MessageEvent', [0 => function () {
            return ($this->privates['mailer.logger_message_listener'] ?? ($this->privates['mailer.logger_message_listener'] = new \Symfony\Component\Mailer\EventListener\MessageLoggerListener()));
        }, 1 => 'onMessage'], -255);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['fragment.listener'] ?? $this->getFragment_ListenerService());
        }, 1 => 'onKernelRequest'], 48);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['debug.debug_handlers_listener'] ?? $this->getDebug_DebugHandlersListenerService());
        }, 1 => 'configure'], 2048);
        $instance->addListener('console.command', [0 => function () {
            return ($this->privates['debug.debug_handlers_listener'] ?? $this->getDebug_DebugHandlersListenerService());
        }, 1 => 'configure'], 2048);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['router_listener'] ?? $this->getRouterListenerService());
        }, 1 => 'onKernelRequest'], 32);
        $instance->addListener('kernel.finish_request', [0 => function () {
            return ($this->privates['router_listener'] ?? $this->getRouterListenerService());
        }, 1 => 'onKernelFinishRequest'], 0);
        $instance->addListener('kernel.exception', [0 => function () {
            return ($this->privates['router_listener'] ?? $this->getRouterListenerService());
        }, 1 => 'onKernelException'], -64);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['security.firewall'] ?? $this->getSecurity_FirewallService());
        }, 1 => 'configureLogoutUrlGenerator'], 8);
        $instance->addListener('kernel.request', [0 => function () {
            return ($this->privates['security.firewall'] ?? $this->getSecurity_FirewallService());
        }, 1 => 'onKernelRequest'], 8);
        $instance->addListener('kernel.finish_request', [0 => function () {
            return ($this->privates['security.firewall'] ?? $this->getSecurity_FirewallService());
        }, 1 => 'onKernelFinishRequest'], 0);
        $instance->addListener('kernel.response', [0 => function () {
            return ($this->privates['security.rememberme.response_listener'] ?? ($this->privates['security.rememberme.response_listener'] = new \Symfony\Component\Security\Http\RememberMe\ResponseListener()));
        }, 1 => 'onKernelResponse'], 0);
        $instance->addListener('Symfony\\Component\\Mailer\\Event\\MessageEvent', [0 => function () {
            return ($this->privates['twig.mailer.message_listener'] ?? $this->load('getTwig_Mailer_MessageListenerService.php'));
        }, 1 => 'onMessage'], 0);
        $instance->addListener('Symfony\\Component\\Messenger\\Event\\WorkerMessageHandledEvent', [0 => function () {
            return ($this->privates['doctrine.orm.messenger.event_subscriber.doctrine_clear_entity_manager'] ?? $this->load('getDoctrine_Orm_Messenger_EventSubscriber_DoctrineClearEntityManagerService.php'));
        }, 1 => 'onWorkerMessageHandled'], 0);
        $instance->addListener('Symfony\\Component\\Messenger\\Event\\WorkerMessageFailedEvent', [0 => function () {
            return ($this->privates['doctrine.orm.messenger.event_subscriber.doctrine_clear_entity_manager'] ?? $this->load('getDoctrine_Orm_Messenger_EventSubscriber_DoctrineClearEntityManagerService.php'));
        }, 1 => 'onWorkerMessageFailed'], 0);
        $instance->addListener('kernel.controller', [0 => function () {
            return ($this->privates['sensio_framework_extra.controller.listener'] ?? $this->getSensioFrameworkExtra_Controller_ListenerService());
        }, 1 => 'onKernelController'], 0);
        $instance->addListener('kernel.controller', [0 => function () {
            return ($this->privates['sensio_framework_extra.converter.listener'] ?? $this->getSensioFrameworkExtra_Converter_ListenerService());
        }, 1 => 'onKernelController'], 0);
        $instance->addListener('kernel.controller', [0 => function () {
            return ($this->privates['sensio_framework_extra.view.listener'] ?? $this->getSensioFrameworkExtra_View_ListenerService());
        }, 1 => 'onKernelController'], -128);
        $instance->addListener('kernel.view', [0 => function () {
            return ($this->privates['sensio_framework_extra.view.listener'] ?? $this->getSensioFrameworkExtra_View_ListenerService());
        }, 1 => 'onKernelView'], 0);
        $instance->addListener('kernel.controller', [0 => function () {
            return ($this->privates['sensio_framework_extra.cache.listener'] ?? ($this->privates['sensio_framework_extra.cache.listener'] = new \Sensio\Bundle\FrameworkExtraBundle\EventListener\HttpCacheListener()));
        }, 1 => 'onKernelController'], 0);
        $instance->addListener('kernel.response', [0 => function () {
            return ($this->privates['sensio_framework_extra.cache.listener'] ?? ($this->privates['sensio_framework_extra.cache.listener'] = new \Sensio\Bundle\FrameworkExtraBundle\EventListener\HttpCacheListener()));
        }, 1 => 'onKernelResponse'], 0);
        $instance->addListener('kernel.controller_arguments', [0 => function () {
            return ($this->privates['sensio_framework_extra.security.listener'] ?? $this->getSensioFrameworkExtra_Security_ListenerService());
        }, 1 => 'onKernelControllerArguments'], 0);
        $instance->addListener('kernel.controller_arguments', [0 => function () {
            return ($this->privates['framework_extra_bundle.event.is_granted'] ?? $this->getFrameworkExtraBundle_Event_IsGrantedService());
        }, 1 => 'onKernelControllerArguments'], 0);
        $instance->addListener('kernel.view', [0 => function () {
            return ($this->privates['fos_rest.view_response_listener'] ?? $this->load('getFosRest_ViewResponseListenerService.php'));
        }, 1 => 'onKernelView'], 30);

        return $instance;
    }

    /*
     * Gets the public 'fos_rest.view_handler' shared service.
     *
     * @return \FOS\RestBundle\View\ViewHandler
     */
    protected function getFosRest_ViewHandlerService()
    {
        return $this->services['fos_rest.view_handler'] = new \FOS\RestBundle\View\ViewHandler(($this->services['router'] ?? $this->getRouterService()), ($this->privates['fos_rest.serializer.symfony'] ?? $this->getFosRest_Serializer_SymfonyService()), ($this->services['twig'] ?? $this->getTwigService()), ($this->services['request_stack'] ?? ($this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack())), ['json' => false, 'xml' => false, 'html' => true], 400, 204, false, ['html' => 302], 'twig', ['exclusionStrategyGroups' => [0 => 'basic'], 'serializeNullStrategy' => true], false);
    }

    /*
     * Gets the public 'http_kernel' shared service.
     *
     * @return \Symfony\Component\HttpKernel\HttpKernel
     */
    protected function getHttpKernelService()
    {
        return $this->services['http_kernel'] = new \Symfony\Component\HttpKernel\HttpKernel(($this->services['event_dispatcher'] ?? $this->getEventDispatcherService()), new \Symfony\Bundle\FrameworkBundle\Controller\ControllerResolver($this, ($this->privates['monolog.logger.request'] ?? $this->getMonolog_Logger_RequestService()), ($this->privates['.legacy_controller_name_converter'] ?? ($this->privates['.legacy_controller_name_converter'] = new \Symfony\Bundle\FrameworkBundle\Controller\ControllerNameParser(($this->services['kernel'] ?? $this->get('kernel', 1)), false)))), ($this->services['request_stack'] ?? ($this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack())), new \Symfony\Component\HttpKernel\Controller\ArgumentResolver(($this->privates['argument_metadata_factory'] ?? ($this->privates['argument_metadata_factory'] = new \Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadataFactory())), new RewindableGenerator(function () {
            yield 0 => ($this->privates['argument_resolver.request_attribute'] ?? ($this->privates['argument_resolver.request_attribute'] = new \Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestAttributeValueResolver()));
            yield 1 => ($this->privates['argument_resolver.request'] ?? ($this->privates['argument_resolver.request'] = new \Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestValueResolver()));
            yield 2 => ($this->privates['argument_resolver.session'] ?? ($this->privates['argument_resolver.session'] = new \Symfony\Component\HttpKernel\Controller\ArgumentResolver\SessionValueResolver()));
            yield 3 => ($this->privates['security.user_value_resolver'] ?? $this->load('getSecurity_UserValueResolverService.php'));
            yield 4 => ($this->privates['argument_resolver.service'] ?? $this->load('getArgumentResolver_ServiceService.php'));
            yield 5 => ($this->privates['argument_resolver.default'] ?? ($this->privates['argument_resolver.default'] = new \Symfony\Component\HttpKernel\Controller\ArgumentResolver\DefaultValueResolver()));
            yield 6 => ($this->privates['argument_resolver.variadic'] ?? ($this->privates['argument_resolver.variadic'] = new \Symfony\Component\HttpKernel\Controller\ArgumentResolver\VariadicValueResolver()));
        }, 7)));
    }

    /*
     * Gets the public 'message_bus' shared service.
     *
     * @return \Symfony\Component\Messenger\MessageBus
     */
    protected function getMessageBusService()
    {
        return $this->services['message_bus'] = new \Symfony\Component\Messenger\MessageBus(new RewindableGenerator(function () {
            yield 0 => ($this->privates['messenger.bus.default.middleware.add_bus_name_stamp_middleware'] ?? ($this->privates['messenger.bus.default.middleware.add_bus_name_stamp_middleware'] = new \Symfony\Component\Messenger\Middleware\AddBusNameStampMiddleware('messenger.bus.default')));
            yield 1 => ($this->privates['messenger.middleware.reject_redelivered_message_middleware'] ?? ($this->privates['messenger.middleware.reject_redelivered_message_middleware'] = new \Symfony\Component\Messenger\Middleware\RejectRedeliveredMessageMiddleware()));
            yield 2 => ($this->privates['messenger.middleware.dispatch_after_current_bus'] ?? ($this->privates['messenger.middleware.dispatch_after_current_bus'] = new \Symfony\Component\Messenger\Middleware\DispatchAfterCurrentBusMiddleware()));
            yield 3 => ($this->privates['messenger.middleware.failed_message_processing_middleware'] ?? ($this->privates['messenger.middleware.failed_message_processing_middleware'] = new \Symfony\Component\Messenger\Middleware\FailedMessageProcessingMiddleware()));
            yield 4 => ($this->privates['messenger.middleware.send_message'] ?? $this->load('getMessenger_Middleware_SendMessageService.php'));
            yield 5 => ($this->privates['messenger.bus.default.middleware.handle_message'] ?? $this->load('getMessenger_Bus_Default_Middleware_HandleMessageService.php'));
        }, 6));
    }

    /*
     * Gets the public 'monolog.logger.supla_api_rate_limit' shared service.
     *
     * @return \Symfony\Bridge\Monolog\Logger
     */
    protected function getMonolog_Logger_SuplaApiRateLimitService()
    {
        $this->services['monolog.logger.supla_api_rate_limit'] = $instance = new \Symfony\Bridge\Monolog\Logger('supla_api_rate_limit');

        $instance->pushHandler(($this->privates['monolog.handler.api_rate_limit'] ?? $this->getMonolog_Handler_ApiRateLimitService()));

        return $instance;
    }

    /*
     * Gets the public 'monolog.logger.supla_autodiscover' shared service.
     *
     * @return \Symfony\Bridge\Monolog\Logger
     */
    protected function getMonolog_Logger_SuplaAutodiscoverService()
    {
        $this->services['monolog.logger.supla_autodiscover'] = $instance = new \Symfony\Bridge\Monolog\Logger('supla_autodiscover');

        $instance->pushHandler(($this->privates['monolog.handler.autodiscover'] ?? $this->getMonolog_Handler_AutodiscoverService()));
        $instance->pushHandler(($this->privates['monolog.handler.main'] ?? $this->getMonolog_Handler_MainService()));

        return $instance;
    }

    /*
     * Gets the public 'monolog.logger.supla_http_client' shared service.
     *
     * @return \Symfony\Bridge\Monolog\Logger
     */
    protected function getMonolog_Logger_SuplaHttpClientService()
    {
        $this->services['monolog.logger.supla_http_client'] = $instance = new \Symfony\Bridge\Monolog\Logger('supla_http_client');

        $instance->pushHandler(($this->privates['monolog.handler.supla_http_client'] ?? $this->getMonolog_Handler_SuplaHttpClientService()));
        $instance->pushHandler(($this->privates['monolog.handler.main'] ?? $this->getMonolog_Handler_MainService()));

        return $instance;
    }

    /*
     * Gets the public 'monolog.logger.supla_server' shared service.
     *
     * @return \Symfony\Bridge\Monolog\Logger
     */
    protected function getMonolog_Logger_SuplaServerService()
    {
        $this->services['monolog.logger.supla_server'] = $instance = new \Symfony\Bridge\Monolog\Logger('supla_server');

        $instance->pushHandler(($this->privates['monolog.handler.supla_server'] ?? $this->getMonolog_Handler_SuplaServerService()));

        return $instance;
    }

    /*
     * Gets the public 'request_stack' shared service.
     *
     * @return \Symfony\Component\HttpFoundation\RequestStack
     */
    protected function getRequestStackService()
    {
        return $this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack();
    }

    /*
     * Gets the public 'router' shared service.
     *
     * @return \Symfony\Bundle\FrameworkBundle\Routing\Router
     */
    protected function getRouterService()
    {
        $a = new \Symfony\Bridge\Monolog\Logger('router');
        $a->pushHandler(($this->privates['monolog.handler.main'] ?? $this->getMonolog_Handler_MainService()));

        $this->services['router'] = $instance = new \Symfony\Bundle\FrameworkBundle\Routing\Router((new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'routing.loader' => ['services', 'routing.loader', 'getRouting_LoaderService.php', true],
        ], [
            'routing.loader' => 'Symfony\\Component\\Config\\Loader\\LoaderInterface',
        ]))->withContext('router.default', $this), (\dirname(__DIR__, 4).'/app/config/routing.yml'), ['cache_dir' => $this->targetDir.'', 'debug' => false, 'generator_class' => 'Symfony\\Component\\Routing\\Generator\\CompiledUrlGenerator', 'generator_dumper_class' => 'Symfony\\Component\\Routing\\Generator\\Dumper\\CompiledUrlGeneratorDumper', 'matcher_class' => 'Symfony\\Bundle\\FrameworkBundle\\Routing\\RedirectableCompiledUrlMatcher', 'matcher_dumper_class' => 'Symfony\\Component\\Routing\\Matcher\\Dumper\\CompiledUrlMatcherDumper', 'strict_requirements' => NULL], ($this->privates['router.request_context'] ?? $this->getRouter_RequestContextService()), ($this->privates['parameter_bag'] ?? ($this->privates['parameter_bag'] = new \Symfony\Component\DependencyInjection\ParameterBag\ContainerBag($this))), $a, 'en');

        $instance->setConfigCacheFactory(($this->privates['config_cache_factory'] ?? ($this->privates['config_cache_factory'] = new \Symfony\Component\Config\ResourceCheckerConfigCacheFactory())));

        return $instance;
    }

    /*
     * Gets the public 'security.authorization_checker' shared service.
     *
     * @return \Symfony\Component\Security\Core\Authorization\AuthorizationChecker
     */
    protected function getSecurity_AuthorizationCheckerService()
    {
        return $this->services['security.authorization_checker'] = new \Symfony\Component\Security\Core\Authorization\AuthorizationChecker(($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService()), ($this->privates['security.authentication.manager'] ?? $this->getSecurity_Authentication_ManagerService()), ($this->privates['security.access.decision_manager'] ?? $this->getSecurity_Access_DecisionManagerService()), false);
    }

    /*
     * Gets the public 'security.token_storage' shared service.
     *
     * @return \Symfony\Component\Security\Core\Authentication\Token\Storage\UsageTrackingTokenStorage
     */
    protected function getSecurity_TokenStorageService()
    {
        return $this->services['security.token_storage'] = new \Symfony\Component\Security\Core\Authentication\Token\Storage\UsageTrackingTokenStorage(($this->privates['security.untracked_token_storage'] ?? ($this->privates['security.untracked_token_storage'] = new \Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorage())), new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'session' => ['services', 'session', 'getSessionService.php', true],
        ], [
            'session' => '?',
        ]));
    }

    /*
     * Gets the public 'serializer' shared service.
     *
     * @return \Symfony\Component\Serializer\Serializer
     */
    protected function getSerializerService()
    {
        $a = new \SuplaBundle\Serialization\AccessIdSerializer(($this->privates['SuplaBundle\\Repository\\AccessIdRepository'] ?? $this->getAccessIdRepositoryService()));

        $b = ($this->privates['property_accessor'] ?? $this->getPropertyAccessorService());
        $c = new \Symfony\Component\Serializer\Mapping\Factory\CacheClassMetadataFactory(new \Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory(new \Symfony\Component\Serializer\Mapping\Loader\LoaderChain([0 => new \Symfony\Component\Serializer\Mapping\Loader\AnnotationLoader(($this->privates['annotations.cached_reader'] ?? $this->getAnnotations_CachedReaderService()))])), \Symfony\Component\Cache\Adapter\PhpArrayAdapter::create(($this->targetDir.''.'/serialization.php'), ($this->privates['cache.serializer'] ?? $this->getCache_SerializerService())));

        $d = new \Symfony\Component\Serializer\NameConverter\MetadataAwareNameConverter($c);

        $a->setPropertyAccessor($b);
        $a->setNameConverter($d);
        $a->setClassMetadataFactory($c);
        $e = new \SuplaBundle\Serialization\AccessTokenSerializer();
        $e->setPropertyAccessor($b);
        $e->setNameConverter($d);
        $e->setClassMetadataFactory($c);
        $f = new \SuplaBundle\Serialization\AuditEntrySerializer();
        $f->setPropertyAccessor($b);
        $f->setNameConverter($d);
        $f->setClassMetadataFactory($c);
        $g = new \SuplaBundle\Serialization\ClientAppSerializer();

        $h = ($this->privates['SuplaBundle\\Supla\\SuplaServerReal'] ?? $this->getSuplaServerRealService());
        $i = ($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService());
        $j = ($this->privates['fos_oauth_server.access_token_manager.default'] ?? $this->getFosOauthServer_AccessTokenManager_DefaultService());

        $g->setPropertyAccessor($b);
        $g->setNameConverter($d);
        $g->setClassMetadataFactory($c);
        $g->setSuplaServer($h);
        $g->setTokenStorage($i);
        $g->setAccessTokenManager($j);
        $k = new \SuplaBundle\Serialization\DirectLinkSerializer(($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] ?? ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] = new \SuplaBundle\Model\LocalSuplaCloud('https://spider-home.local'))));
        $k->setPropertyAccessor($b);
        $k->setNameConverter($d);
        $k->setClassMetadataFactory($c);
        $l = ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\ChannelStateGetter'] ?? $this->getChannelStateGetterService());

        $m = new \SuplaBundle\Serialization\IODeviceChannelGroupSerializer($l, ($this->privates['SuplaBundle\\Repository\\ChannelGroupRepository'] ?? $this->getChannelGroupRepositoryService()));
        $m->setPropertyAccessor($b);
        $m->setNameConverter($d);
        $m->setClassMetadataFactory($c);
        $n = ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\SubjectConfigTranslator'] ?? $this->getSubjectConfigTranslatorService());

        $o = new \SuplaBundle\Serialization\IODeviceChannelSerializer($l, ($this->privates['SuplaBundle\\Repository\\IODeviceChannelRepository'] ?? $this->getIODeviceChannelRepositoryService()), $n);
        $o->setPropertyAccessor($b);
        $o->setNameConverter($d);
        $o->setClassMetadataFactory($c);
        $o->setTokenStorage($i);
        $o->setAccessTokenManager($j);
        $o->setSuplaServer($h);
        $p = ($this->privates['SuplaBundle\\Model\\Schedule\\ScheduleManager'] ?? $this->getScheduleManagerService());
        $q = ($this->privates['SuplaBundle\\Model\\TimeProvider'] ?? ($this->privates['SuplaBundle\\Model\\TimeProvider'] = new \SuplaBundle\Model\TimeProvider()));

        $r = new \SuplaBundle\Serialization\IODeviceSerializer($p, ($this->privates['SuplaBundle\\Repository\\IODeviceRepository'] ?? $this->getIODeviceRepositoryService()), ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\IODeviceConfigTranslator'] ?? $this->getIODeviceConfigTranslatorService()), $q);
        $r->setPropertyAccessor($b);
        $r->setNameConverter($d);
        $r->setClassMetadataFactory($c);
        $r->setSuplaServer($h);
        $r->setTokenStorage($i);
        $r->setAccessTokenManager($j);
        $s = new \SuplaBundle\Serialization\LocationSerializer(($this->privates['SuplaBundle\\Repository\\LocationRepository'] ?? $this->getLocationRepositoryService()));
        $s->setPropertyAccessor($b);
        $s->setNameConverter($d);
        $s->setClassMetadataFactory($c);
        $t = new \SuplaBundle\Serialization\SceneOperationSerializer();

        $u = ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ChannelActionExecutor'] ?? $this->getChannelActionExecutorService());

        $t->setPropertyAccessor($b);
        $t->setNameConverter($d);
        $t->setClassMetadataFactory($c);
        $t->setChannelActionExecutor($u);
        $v = new \SuplaBundle\Serialization\SceneSerializer(($this->privates['SuplaBundle\\Repository\\SceneRepository'] ?? $this->getSceneRepositoryService()), ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\SceneStateGetter'] ?? $this->getSceneStateGetterService()), $n);
        $v->setPropertyAccessor($b);
        $v->setNameConverter($d);
        $v->setClassMetadataFactory($c);
        $w = new \SuplaBundle\Serialization\ScheduleSerializer($p, $u);
        $w->setPropertyAccessor($b);
        $w->setNameConverter($d);
        $w->setClassMetadataFactory($c);
        $w->setSuplaServer($h);
        $w->setTokenStorage($i);
        $w->setAccessTokenManager($j);
        $x = new \SuplaBundle\Serialization\ScheduledExecutionSerializer();
        $x->setPropertyAccessor($b);
        $x->setNameConverter($d);
        $x->setClassMetadataFactory($c);
        $y = new \SuplaBundle\Serialization\SubDeviceSerializer();
        $y->setPropertyAccessor($b);
        $y->setNameConverter($d);
        $y->setClassMetadataFactory($c);
        $z = new \SuplaBundle\Serialization\UserIconSerializer();
        $z->setPropertyAccessor($b);
        $z->setNameConverter($d);
        $z->setClassMetadataFactory($c);
        $aa = new \SuplaBundle\Serialization\UserSerializer(($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\ApiRateLimitStorage'] ?? $this->getApiRateLimitStorageService()), ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\DefaultUserApiRateLimit'] ?? ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\DefaultUserApiRateLimit'] = new \SuplaBundle\EventListener\ApiRateLimit\DefaultUserApiRateLimit('1000/3600'))), $q, ($this->privates['SuplaBundle\\Repository\\UserRepository'] ?? $this->getUserRepositoryService()), true);
        $aa->setPropertyAccessor($b);
        $aa->setNameConverter($d);
        $aa->setClassMetadataFactory($c);
        $aa->setSuplaServer($h);
        $ba = new \SuplaBundle\Serialization\ValueBasedTriggerSerializer();
        $ba->setPropertyAccessor($b);
        $ba->setNameConverter($d);
        $ba->setClassMetadataFactory($c);
        $ba->setChannelActionExecutor($u);

        return $this->services['serializer'] = new \Symfony\Component\Serializer\Serializer([0 => $a, 1 => $e, 2 => $f, 3 => $g, 4 => $k, 5 => $m, 6 => $o, 7 => $r, 8 => $s, 9 => $t, 10 => $v, 11 => $w, 12 => $x, 13 => $y, 14 => $z, 15 => $aa, 16 => $ba, 17 => new \FOS\RestBundle\Serializer\Normalizer\FormErrorNormalizer(), 18 => new \Symfony\Component\Serializer\Normalizer\ProblemNormalizer(false), 19 => new \Symfony\Component\Serializer\Normalizer\DateTimeNormalizer(), 20 => new \Symfony\Component\Serializer\Normalizer\ConstraintViolationListNormalizer([], $d), 21 => new \Symfony\Component\Serializer\Normalizer\DateTimeZoneNormalizer(), 22 => new \Symfony\Component\Serializer\Normalizer\DateIntervalNormalizer(), 23 => new \Symfony\Component\Serializer\Normalizer\DataUriNormalizer(($this->privates['mime_types'] ?? $this->getMimeTypesService())), 24 => new \Symfony\Component\Serializer\Normalizer\JsonSerializableNormalizer(), 25 => new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), 26 => new \Symfony\Component\Serializer\Normalizer\ObjectNormalizer($c, $d, $b, NULL, new \Symfony\Component\Serializer\Mapping\ClassDiscriminatorFromClassMetadata($c), NULL, ['circular_reference_handler' => new \SuplaBundle\Serialization\ObjectIdCircularReferenceHandler()])], [0 => new \Symfony\Component\Serializer\Encoder\XmlEncoder(), 1 => new \Symfony\Component\Serializer\Encoder\JsonEncoder(), 2 => new \Symfony\Component\Serializer\Encoder\YamlEncoder(), 3 => new \Symfony\Component\Serializer\Encoder\CsvEncoder()]);
    }

    /*
     * Gets the public 'translator' shared service.
     *
     * @return \Symfony\Bundle\FrameworkBundle\Translation\Translator
     */
    protected function getTranslatorService()
    {
        $this->services['translator'] = $instance = new \Symfony\Bundle\FrameworkBundle\Translation\Translator(new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'translation.loader.csv' => ['privates', 'translation.loader.csv', 'getTranslation_Loader_CsvService.php', true],
            'translation.loader.dat' => ['privates', 'translation.loader.dat', 'getTranslation_Loader_DatService.php', true],
            'translation.loader.ini' => ['privates', 'translation.loader.ini', 'getTranslation_Loader_IniService.php', true],
            'translation.loader.json' => ['privates', 'translation.loader.json', 'getTranslation_Loader_JsonService.php', true],
            'translation.loader.mo' => ['privates', 'translation.loader.mo', 'getTranslation_Loader_MoService.php', true],
            'translation.loader.php' => ['privates', 'translation.loader.php', 'getTranslation_Loader_PhpService.php', true],
            'translation.loader.po' => ['privates', 'translation.loader.po', 'getTranslation_Loader_PoService.php', true],
            'translation.loader.qt' => ['privates', 'translation.loader.qt', 'getTranslation_Loader_QtService.php', true],
            'translation.loader.res' => ['privates', 'translation.loader.res', 'getTranslation_Loader_ResService.php', true],
            'translation.loader.xliff' => ['privates', 'translation.loader.xliff', 'getTranslation_Loader_XliffService.php', true],
            'translation.loader.yml' => ['privates', 'translation.loader.yml', 'getTranslation_Loader_YmlService.php', true],
        ], [
            'translation.loader.csv' => '?',
            'translation.loader.dat' => '?',
            'translation.loader.ini' => '?',
            'translation.loader.json' => '?',
            'translation.loader.mo' => '?',
            'translation.loader.php' => '?',
            'translation.loader.po' => '?',
            'translation.loader.qt' => '?',
            'translation.loader.res' => '?',
            'translation.loader.xliff' => '?',
            'translation.loader.yml' => '?',
        ]), new \Symfony\Component\Translation\Formatter\MessageFormatter(new \Symfony\Component\Translation\IdentityTranslator()), 'en', ['translation.loader.php' => [0 => 'php'], 'translation.loader.yml' => [0 => 'yaml', 1 => 'yml'], 'translation.loader.xliff' => [0 => 'xlf', 1 => 'xliff'], 'translation.loader.po' => [0 => 'po'], 'translation.loader.mo' => [0 => 'mo'], 'translation.loader.qt' => [0 => 'ts'], 'translation.loader.csv' => [0 => 'csv'], 'translation.loader.res' => [0 => 'res'], 'translation.loader.dat' => [0 => 'dat'], 'translation.loader.ini' => [0 => 'ini'], 'translation.loader.json' => [0 => 'json']], ['cache_dir' => ($this->targetDir.''.'/translations'), 'debug' => false, 'resource_files' => ['af' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.af.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.af.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.af.xlf')], 'ar' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.ar.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.ar.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.ar.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.ar.yml')], 'az' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.az.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.az.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.az.xlf')], 'be' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.be.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.be.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.be.xlf')], 'bg' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.bg.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.bg.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.bg.xlf')], 'bs' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.bs.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.bs.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.bs.xlf')], 'ca' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.ca.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.ca.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.ca.xlf')], 'cs' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.cs.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.cs.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.cs.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.cs.yml')], 'cy' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.cy.xlf')], 'da' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.da.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.da.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.da.xlf')], 'de' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.de.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.de.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.de.xlf'), 3 => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/translations/FOSOAuthServerBundle.de.yml'), 4 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.de.yml')], 'el' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.el.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.el.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.el.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.el.yml')], 'en' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.en.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.en.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.en.xlf'), 3 => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/translations/FOSOAuthServerBundle.en.yml'), 4 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.en.yml')], 'es' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.es.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.es.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.es.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.es.yml')], 'et' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.et.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.et.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.et.xlf')], 'eu' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.eu.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.eu.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.eu.xlf')], 'fa' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.fa.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.fa.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.fa.xlf')], 'fi' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.fi.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.fi.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.fi.xlf')], 'fr' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.fr.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.fr.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.fr.xlf'), 3 => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/translations/FOSOAuthServerBundle.fr.yml'), 4 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.fr.yml')], 'gl' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.gl.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.gl.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.gl.xlf')], 'he' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.he.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.he.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.he.xlf')], 'hr' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.hr.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.hr.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.hr.xlf')], 'hu' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.hu.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.hu.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.hu.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.hu.yml')], 'hy' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.hy.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.hy.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.hy.xlf')], 'id' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.id.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.id.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.id.xlf')], 'it' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.it.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.it.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.it.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.it.yml')], 'ja' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.ja.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.ja.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.ja.xlf')], 'lb' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.lb.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.lb.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.lb.xlf')], 'lt' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.lt.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.lt.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.lt.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.lt.yml')], 'lv' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.lv.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.lv.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.lv.xlf')], 'mn' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.mn.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.mn.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.mn.xlf')], 'my' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.my.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.my.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.my.xlf')], 'nb' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.nb.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.nb.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.nb.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.nb.yml')], 'nl' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.nl.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.nl.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.nl.xlf'), 3 => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/translations/FOSOAuthServerBundle.nl.yml'), 4 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.nl.yml')], 'nn' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.nn.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.nn.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.nn.xlf')], 'no' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.no.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.no.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.no.xlf')], 'pl' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.pl.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.pl.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.pl.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.pl.yml')], 'pt' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.pt.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.pt.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.pt.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.pt.yml')], 'pt_BR' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.pt_BR.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.pt_BR.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.pt_BR.xlf')], 'ro' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.ro.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.ro.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.ro.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.ro.yml')], 'ru' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.ru.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.ru.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.ru.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.ru.yml')], 'sk' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.sk.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.sk.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.sk.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.sk.yml')], 'sl' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.sl.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.sl.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.sl.xlf'), 3 => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/translations/FOSOAuthServerBundle.sl.yml'), 4 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.sl.yml')], 'sq' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.sq.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.sq.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.sq.xlf')], 'sr_Cyrl' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.sr_Cyrl.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.sr_Cyrl.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.sr_Cyrl.xlf')], 'sr_Latn' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.sr_Latn.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.sr_Latn.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.sr_Latn.xlf')], 'sv' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.sv.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.sv.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.sv.xlf')], 'th' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.th.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.th.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.th.xlf')], 'tl' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.tl.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.tl.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.tl.xlf')], 'tr' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.tr.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.tr.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.tr.xlf')], 'uk' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.uk.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.uk.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.uk.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.uk.yml')], 'ur' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.ur.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.ur.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.ur.xlf')], 'uz' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.uz.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.uz.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.uz.xlf')], 'vi' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.vi.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.vi.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.vi.xlf'), 3 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations/messages.vi.yml')], 'zh_CN' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.zh_CN.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.zh_CN.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.zh_CN.xlf')], 'zh_TW' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations/validators.zh_TW.xlf'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations/validators.zh_TW.xlf'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations/security.zh_TW.xlf')]], 'scanned_directories' => [0 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations'), 1 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations'), 2 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations'), 3 => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/translations'), 4 => (\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/translations'), 5 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/FrameworkBundle/translations'), 6 => (\dirname(__DIR__, 4).'/app/Resources/FrameworkBundle/translations'), 7 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/SecurityBundle/translations'), 8 => (\dirname(__DIR__, 4).'/app/Resources/SecurityBundle/translations'), 9 => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/TwigBundle/translations'), 10 => (\dirname(__DIR__, 4).'/app/Resources/TwigBundle/translations'), 11 => (\dirname(__DIR__, 4).'/vendor/symfony/monolog-bundle/translations'), 12 => (\dirname(__DIR__, 4).'/app/Resources/MonologBundle/translations'), 13 => (\dirname(__DIR__, 4).'/vendor/doctrine/doctrine-bundle/translations'), 14 => (\dirname(__DIR__, 4).'/app/Resources/DoctrineBundle/translations'), 15 => (\dirname(__DIR__, 4).'/vendor/doctrine/doctrine-migrations-bundle/translations'), 16 => (\dirname(__DIR__, 4).'/app/Resources/DoctrineMigrationsBundle/translations'), 17 => (\dirname(__DIR__, 4).'/vendor/sensio/framework-extra-bundle/src/translations'), 18 => (\dirname(__DIR__, 4).'/app/Resources/SensioFrameworkExtraBundle/translations'), 19 => (\dirname(__DIR__, 4).'/app/Resources/FOSOAuthServerBundle/translations'), 20 => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/rest-bundle/translations'), 21 => (\dirname(__DIR__, 4).'/app/Resources/FOSRestBundle/translations'), 22 => (\dirname(__DIR__, 4).'/vendor/nelmio/cors-bundle/translations'), 23 => (\dirname(__DIR__, 4).'/app/Resources/NelmioCorsBundle/translations'), 24 => (\dirname(__DIR__, 4).'/app/Resources/SuplaBundle/translations'), 25 => (\dirname(__DIR__, 4).'/translations'), 26 => (\dirname(__DIR__, 4).'/app/Resources/translations')], 'cache_vary' => ['scanned_directories' => [0 => 'vendor/symfony/symfony/src/Symfony/Component/Validator/Resources/translations', 1 => 'vendor/symfony/symfony/src/Symfony/Component/Form/Resources/translations', 2 => 'vendor/symfony/symfony/src/Symfony/Component/Security/Core/Resources/translations', 3 => 'vendor/friendsofsymfony/oauth-server-bundle/Resources/translations', 4 => 'src/SuplaBundle/Resources/translations', 5 => 'vendor/symfony/symfony/src/Symfony/Bundle/FrameworkBundle/translations', 6 => 'app/Resources/FrameworkBundle/translations', 7 => 'vendor/symfony/symfony/src/Symfony/Bundle/SecurityBundle/translations', 8 => 'app/Resources/SecurityBundle/translations', 9 => 'vendor/symfony/symfony/src/Symfony/Bundle/TwigBundle/translations', 10 => 'app/Resources/TwigBundle/translations', 11 => 'vendor/symfony/monolog-bundle/translations', 12 => 'app/Resources/MonologBundle/translations', 13 => 'vendor/doctrine/doctrine-bundle/translations', 14 => 'app/Resources/DoctrineBundle/translations', 15 => 'vendor/doctrine/doctrine-migrations-bundle/translations', 16 => 'app/Resources/DoctrineMigrationsBundle/translations', 17 => 'vendor/sensio/framework-extra-bundle/src/translations', 18 => 'app/Resources/SensioFrameworkExtraBundle/translations', 19 => 'app/Resources/FOSOAuthServerBundle/translations', 20 => 'vendor/friendsofsymfony/rest-bundle/translations', 21 => 'app/Resources/FOSRestBundle/translations', 22 => 'vendor/nelmio/cors-bundle/translations', 23 => 'app/Resources/NelmioCorsBundle/translations', 24 => 'app/Resources/SuplaBundle/translations', 25 => 'translations', 26 => 'app/Resources/translations']]]);

        $instance->setConfigCacheFactory(($this->privates['config_cache_factory'] ?? ($this->privates['config_cache_factory'] = new \Symfony\Component\Config\ResourceCheckerConfigCacheFactory())));
        $instance->setFallbackLocales([0 => 'en']);

        return $instance;
    }

    /*
     * Gets the public 'twig' shared service.
     *
     * @return \Twig\Environment
     */
    protected function getTwigService()
    {
        $a = new \Twig\Loader\FilesystemLoader([], \dirname(__DIR__, 4));
        $a->addPath((\dirname(__DIR__, 4).'/web'), 'web');
        $a->addPath((\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/views'), 'Supla');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/FrameworkBundle/Resources/views'), 'Framework');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/FrameworkBundle/Resources/views'), '!Framework');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/SecurityBundle/Resources/views'), 'Security');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/SecurityBundle/Resources/views'), '!Security');
        $a->addPath((\dirname(__DIR__, 4).'/app/Resources/TwigBundle/views'), 'Twig');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/TwigBundle/Resources/views'), 'Twig');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/TwigBundle/Resources/views'), '!Twig');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/doctrine/doctrine-bundle/Resources/views'), 'Doctrine');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/doctrine/doctrine-bundle/Resources/views'), '!Doctrine');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/doctrine/doctrine-migrations-bundle/Resources/views'), 'DoctrineMigrations');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/doctrine/doctrine-migrations-bundle/Resources/views'), '!DoctrineMigrations');
        $a->addPath((\dirname(__DIR__, 4).'/app/Resources/FOSOAuthServerBundle/views'), 'FOSOAuthServer');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/views'), 'FOSOAuthServer');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle/Resources/views'), '!FOSOAuthServer');
        $a->addPath((\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/views'), 'Supla');
        $a->addPath((\dirname(__DIR__, 4).'/src/SuplaBundle/Resources/views'), '!Supla');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bridge/Twig/Resources/views/Email'), 'email');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bridge/Twig/Resources/views/Email'), '!email');
        $a->addPath((\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bridge/Twig/Resources/views/Form'));

        $this->services['twig'] = $instance = new \Twig\Environment($a, ['debug' => false, 'strict_variables' => false, 'autoescape' => 'name', 'cache' => ($this->targetDir.''.'/twig'), 'charset' => 'UTF-8']);

        $b = ($this->services['translator'] ?? $this->getTranslatorService());
        $c = ($this->services['request_stack'] ?? ($this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack()));
        $d = new \Symfony\Bridge\Twig\AppVariable();
        $d->setEnvironment('prod');
        $d->setDebug(false);
        if ($this->has('security.token_storage')) {
            $d->setTokenStorage(($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService()));
        }
        if ($this->has('request_stack')) {
            $d->setRequestStack($c);
        }

        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\CsrfExtension());
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\LogoutUrlExtension(($this->privates['security.logout_url_generator'] ?? $this->getSecurity_LogoutUrlGeneratorService())));
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\SecurityExtension(($this->services['security.authorization_checker'] ?? $this->getSecurity_AuthorizationCheckerService())));
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\TranslationExtension($b));
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\CodeExtension(($this->privates['debug.file_link_formatter'] ?? ($this->privates['debug.file_link_formatter'] = new \Symfony\Component\HttpKernel\Debug\FileLinkFormatter(NULL))), \dirname(__DIR__, 4), 'UTF-8'));
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\RoutingExtension(($this->services['router'] ?? $this->getRouterService())));
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\YamlExtension());
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\StopwatchExtension(($this->privates['debug.stopwatch'] ?? ($this->privates['debug.stopwatch'] = new \Symfony\Component\Stopwatch\Stopwatch(true))), false));
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\ExpressionExtension());
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\HttpKernelExtension());
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\HttpFoundationExtension(new \Symfony\Component\HttpFoundation\UrlHelper($c, ($this->privates['router.request_context'] ?? $this->getRouter_RequestContextService()))));
        $instance->addExtension(new \Symfony\Bridge\Twig\Extension\FormExtension());
        $instance->addExtension(new \SuplaBundle\Message\EmailTwigExtension($b, ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] ?? ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] = new \SuplaBundle\Model\LocalSuplaCloud('https://spider-home.local'))), ($this->privates['SuplaBundle\\Supla\\SuplaAutodiscoverReal'] ?? $this->getSuplaAutodiscoverRealService())));
        $instance->addExtension(new \Doctrine\Bundle\DoctrineBundle\Twig\DoctrineExtension());
        $instance->addGlobal('app', $d);
        $instance->addRuntimeLoader(new \Twig\RuntimeLoader\ContainerRuntimeLoader(new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'Symfony\\Bridge\\Twig\\Extension\\CsrfRuntime' => ['privates', 'twig.runtime.security_csrf', 'getTwig_Runtime_SecurityCsrfService.php', true],
            'Symfony\\Bridge\\Twig\\Extension\\HttpKernelRuntime' => ['privates', 'twig.runtime.httpkernel', 'getTwig_Runtime_HttpkernelService.php', true],
            'Symfony\\Component\\Form\\FormRenderer' => ['privates', 'twig.form.renderer', 'getTwig_Form_RendererService.php', true],
        ], [
            'Symfony\\Bridge\\Twig\\Extension\\CsrfRuntime' => '?',
            'Symfony\\Bridge\\Twig\\Extension\\HttpKernelRuntime' => '?',
            'Symfony\\Component\\Form\\FormRenderer' => '?',
        ])));
        (new \Symfony\Bundle\TwigBundle\DependencyInjection\Configurator\EnvironmentConfigurator('F j, Y H:i', '%d days', NULL, 0, '.', ','))->configure($instance);

        return $instance;
    }

    /*
     * Gets the private '.legacy_resolve_controller_name_subscriber' shared service.
     *
     * @return \Symfony\Bundle\FrameworkBundle\EventListener\ResolveControllerNameSubscriber
     */
    protected function get_LegacyResolveControllerNameSubscriberService()
    {
        return $this->privates['.legacy_resolve_controller_name_subscriber'] = new \Symfony\Bundle\FrameworkBundle\EventListener\ResolveControllerNameSubscriber(($this->privates['.legacy_controller_name_converter'] ?? ($this->privates['.legacy_controller_name_converter'] = new \Symfony\Bundle\FrameworkBundle\Controller\ControllerNameParser(($this->services['kernel'] ?? $this->get('kernel', 1)), false))), false);
    }

    /*
     * Gets the private 'SuplaBundle\EventListener\ApiRateLimit\ApiRateLimitListener' shared autowired service.
     *
     * @return \SuplaBundle\EventListener\ApiRateLimit\ApiRateLimitListener
     */
    protected function getApiRateLimitListenerService()
    {
        $this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\ApiRateLimitListener'] = $instance = new \SuplaBundle\EventListener\ApiRateLimit\ApiRateLimitListener(true, false, ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\GlobalApiRateLimit'] ?? ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\GlobalApiRateLimit'] = new \SuplaBundle\EventListener\ApiRateLimit\GlobalApiRateLimit('320/60'))), ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\DefaultUserApiRateLimit'] ?? ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\DefaultUserApiRateLimit'] = new \SuplaBundle\EventListener\ApiRateLimit\DefaultUserApiRateLimit('1000/3600'))), ($this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\ApiRateLimitStorage'] ?? $this->getApiRateLimitStorageService()), ($this->privates['SuplaBundle\\Model\\TimeProvider'] ?? ($this->privates['SuplaBundle\\Model\\TimeProvider'] = new \SuplaBundle\Model\TimeProvider())), ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService()), ($this->services['monolog.logger.supla_api_rate_limit'] ?? $this->getMonolog_Logger_SuplaApiRateLimitService()), ($this->privates['security.encoder_factory.generic'] ?? $this->getSecurity_EncoderFactory_GenericService()));

        $instance->setTokenStorage(($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService()));
        $instance->setAccessTokenManager(($this->privates['fos_oauth_server.access_token_manager.default'] ?? $this->getFosOauthServer_AccessTokenManager_DefaultService()));

        return $instance;
    }

    /*
     * Gets the private 'SuplaBundle\EventListener\ApiRateLimit\ApiRateLimitStorage' shared autowired service.
     *
     * @return \SuplaBundle\EventListener\ApiRateLimit\ApiRateLimitStorage
     */
    protected function getApiRateLimitStorageService()
    {
        return $this->privates['SuplaBundle\\EventListener\\ApiRateLimit\\ApiRateLimitStorage'] = new \SuplaBundle\EventListener\ApiRateLimit\ApiRateLimitStorage(($this->privates['api_rate_limit'] ?? $this->getApiRateLimitService()));
    }

    /*
     * Gets the private 'SuplaBundle\EventListener\FlushSuplaServerCommandsOnResponseListener' shared autowired service.
     *
     * @return \SuplaBundle\EventListener\FlushSuplaServerCommandsOnResponseListener
     */
    protected function getFlushSuplaServerCommandsOnResponseListenerService()
    {
        $this->privates['SuplaBundle\\EventListener\\FlushSuplaServerCommandsOnResponseListener'] = $instance = new \SuplaBundle\EventListener\FlushSuplaServerCommandsOnResponseListener();

        $instance->setSuplaServer(($this->privates['SuplaBundle\\Supla\\SuplaServerReal'] ?? $this->getSuplaServerRealService()));

        return $instance;
    }

    /*
     * Gets the private 'SuplaBundle\EventListener\UnavailableInMaintenanceRequestListener' shared autowired service.
     *
     * @return \SuplaBundle\EventListener\UnavailableInMaintenanceRequestListener
     */
    protected function getUnavailableInMaintenanceRequestListenerService()
    {
        return $this->privates['SuplaBundle\\EventListener\\UnavailableInMaintenanceRequestListener'] = new \SuplaBundle\EventListener\UnavailableInMaintenanceRequestListener(($this->privates['annotations.cached_reader'] ?? $this->getAnnotations_CachedReaderService()), false);
    }

    /*
     * Gets the private 'SuplaBundle\Mailer\SuplaMailer' shared autowired service.
     *
     * @return \SuplaBundle\Mailer\SuplaMailer
     */
    protected function getSuplaMailerService()
    {
        return $this->privates['SuplaBundle\\Mailer\\SuplaMailer'] = new \SuplaBundle\Mailer\SuplaMailer(new \Symfony\Component\Mailer\Mailer(($this->privates['mailer.transports'] ?? $this->getMailer_TransportsService()), ($this->services['message_bus'] ?? $this->getMessageBusService()), ($this->services['event_dispatcher'] ?? $this->getEventDispatcherService())), NULL);
    }

    /*
     * Gets the private 'SuplaBundle\Model\AccessIdManager' shared autowired service.
     *
     * @return \SuplaBundle\Model\AccessIdManager
     */
    protected function getAccessIdManagerService()
    {
        return $this->privates['SuplaBundle\\Model\\AccessIdManager'] = new \SuplaBundle\Model\AccessIdManager(($this->services['translator'] ?? $this->getTranslatorService()));
    }

    /*
     * Gets the private 'SuplaBundle\Model\Audit\Audit' shared autowired service.
     *
     * @return \SuplaBundle\Model\Audit\Audit
     */
    protected function getAuditService()
    {
        $a = ($this->privates['SuplaBundle\\Model\\RealClientIpResolver'] ?? $this->getRealClientIpResolverService());

        if (isset($this->privates['SuplaBundle\\Model\\Audit\\Audit'])) {
            return $this->privates['SuplaBundle\\Model\\Audit\\Audit'];
        }

        $this->privates['SuplaBundle\\Model\\Audit\\Audit'] = $instance = new \SuplaBundle\Model\Audit\Audit(($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService()), ($this->privates['SuplaBundle\\Repository\\AuditEntryRepository'] ?? $this->getAuditEntryRepositoryService()), ($this->privates['SuplaBundle\\Model\\TimeProvider'] ?? ($this->privates['SuplaBundle\\Model\\TimeProvider'] = new \SuplaBundle\Model\TimeProvider())), $a);

        $instance->setTokenStorage(($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService()));
        $instance->setAccessTokenManager(($this->privates['fos_oauth_server.access_token_manager.default'] ?? $this->getFosOauthServer_AccessTokenManager_DefaultService()));

        return $instance;
    }

    /*
     * Gets the private 'SuplaBundle\Model\ChannelActionExecutor\ChannelActionExecutor' shared autowired service.
     *
     * @return \SuplaBundle\Model\ChannelActionExecutor\ChannelActionExecutor
     */
    protected function getChannelActionExecutorService()
    {
        $this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ChannelActionExecutor'] = $instance = new \SuplaBundle\Model\ChannelActionExecutor\ChannelActionExecutor(new RewindableGenerator(function () {
            yield 0 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\CloseActionExecutor'] ?? $this->load('getCloseActionExecutorService.php'));
            yield 1 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\CloseGateActionExecutor'] ?? $this->load('getCloseGateActionExecutorService.php'));
            yield 2 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\CopyActionExecutor'] ?? $this->load('getCopyActionExecutorService.php'));
            yield 3 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\DownOrStopActionExecutor'] ?? $this->load('getDownOrStopActionExecutorService.php'));
            yield 4 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ExecuteSceneActionExecutor'] ?? $this->load('getExecuteSceneActionExecutorService.php'));
            yield 5 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\HvacSetParametersActionExecutor'] ?? $this->load('getHvacSetParametersActionExecutorService.php'));
            yield 6 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\HvacSetTemperatureActionExecutor'] ?? $this->load('getHvacSetTemperatureActionExecutorService.php'));
            yield 7 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\HvacSetTemperaturesActionExecutor'] ?? $this->load('getHvacSetTemperaturesActionExecutorService.php'));
            yield 8 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\HvacSwitchToManualModeActionExecutor'] ?? $this->load('getHvacSwitchToManualModeActionExecutorService.php'));
            yield 9 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\HvacSwitchToProgramModeActionExecutor'] ?? $this->load('getHvacSwitchToProgramModeActionExecutorService.php'));
            yield 10 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\InterruptActionExecutor'] ?? $this->load('getInterruptActionExecutorService.php'));
            yield 11 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\InterruptAndExecuteActionExecutor'] ?? $this->load('getInterruptAndExecuteActionExecutorService.php'));
            yield 12 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\OpenActionExecutor'] ?? $this->load('getOpenActionExecutorService.php'));
            yield 13 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\OpenCloseActionExecutor'] ?? $this->load('getOpenCloseActionExecutorService.php'));
            yield 14 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\OpenGateActionExecutor'] ?? $this->load('getOpenGateActionExecutorService.php'));
            yield 15 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\OpenPartiallyActionExecutor'] ?? $this->load('getOpenPartiallyActionExecutorService.php'));
            yield 16 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\RevealActionExecutor'] ?? $this->load('getRevealActionExecutorService.php'));
            yield 17 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\RevealPartiallyActionExecutor'] ?? $this->load('getRevealPartiallyActionExecutorService.php'));
            yield 18 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ScheduleDisableActionExecutor'] ?? $this->load('getScheduleDisableActionExecutorService.php'));
            yield 19 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ScheduleEnableActionExecutor'] ?? $this->load('getScheduleEnableActionExecutorService.php'));
            yield 20 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\SendActionExecutor'] ?? $this->load('getSendActionExecutorService.php'));
            yield 21 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\SetDigiglassParametersActionExecutor'] ?? $this->load('getSetDigiglassParametersActionExecutorService.php'));
            yield 22 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\SetRgbwParametersActionExecutor'] ?? $this->load('getSetRgbwParametersActionExecutorService.php'));
            yield 23 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ShutActionExecutor'] ?? $this->load('getShutActionExecutorService.php'));
            yield 24 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ShutPartiallyActionExecutor'] ?? $this->load('getShutPartiallyActionExecutorService.php'));
            yield 25 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\StepByStepActionExecutor'] ?? $this->load('getStepByStepActionExecutorService.php'));
            yield 26 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\StopActionExecutor'] ?? $this->load('getStopActionExecutorService.php'));
            yield 27 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ToggleActionExecutor'] ?? $this->load('getToggleActionExecutorService.php'));
            yield 28 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\TurnOffActionExecutor'] ?? $this->load('getTurnOffActionExecutorService.php'));
            yield 29 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\TurnOffTimerActionExecutor'] ?? $this->load('getTurnOffTimerActionExecutorService.php'));
            yield 30 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\TurnOnActionExecutor'] ?? $this->load('getTurnOnActionExecutorService.php'));
            yield 31 => ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\UpOrStopActionExecutor'] ?? $this->load('getUpOrStopActionExecutorService.php'));
        }, 32));

        $instance->setSuplaServer(($this->privates['SuplaBundle\\Supla\\SuplaServerReal'] ?? $this->getSuplaServerRealService()));

        return $instance;
    }

    /*
     * Gets the private 'SuplaBundle\Model\ChannelStateGetter\ChannelStateGetter' shared autowired service.
     *
     * @return \SuplaBundle\Model\ChannelStateGetter\ChannelStateGetter
     */
    protected function getChannelStateGetterService()
    {
        return $this->privates['SuplaBundle\\Model\\ChannelStateGetter\\ChannelStateGetter'] = new \SuplaBundle\Model\ChannelStateGetter\ChannelStateGetter(new RewindableGenerator(function () {
            yield 0 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\ColorAndBrightnessChannelStateGetter'] ?? $this->load('getColorAndBrightnessChannelStateGetterService.php'));
            yield 1 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\ConnectedChannelStateGetter'] ?? $this->load('getConnectedChannelStateGetterService.php'));
            yield 2 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\DigiglassChannelStateGetter'] ?? $this->load('getDigiglassChannelStateGetterService.php'));
            yield 3 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\DistanceChannelStateGetter'] ?? $this->load('getDistanceChannelStateGetterService.php'));
            yield 4 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\DoubleChannelStateGetter'] ?? $this->load('getDoubleChannelStateGetterService.php'));
            yield 5 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\ElectricityMeterChannelStateGetter'] ?? $this->load('getElectricityMeterChannelStateGetterService.php'));
            yield 6 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\FacadeBlindChannelStateGetter'] ?? $this->load('getFacadeBlindChannelStateGetterService.php'));
            yield 7 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\GeneralPurposeMeasurementChannelStateGetter'] ?? $this->load('getGeneralPurposeMeasurementChannelStateGetterService.php'));
            yield 8 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\HiLowChannelStateGetter'] ?? $this->load('getHiLowChannelStateGetterService.php'));
            yield 9 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\HiLowRelatedChannelStateGetter'] ?? $this->load('getHiLowRelatedChannelStateGetterService.php'));
            yield 10 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\HumidityChannelStateGetter'] ?? $this->load('getHumidityChannelStateGetterService.php'));
            yield 11 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\HvacChannelStateGetter'] ?? $this->load('getHvacChannelStateGetterService.php'));
            yield 12 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\ImpulseCounterChannelStateGetter'] ?? $this->load('getImpulseCounterChannelStateGetterService.php'));
            yield 13 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\OnOffChannelStateGetter'] ?? $this->load('getOnOffChannelStateGetterService.php'));
            yield 14 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\PartialHiLowRelatedChannelStateGetter'] ?? $this->load('getPartialHiLowRelatedChannelStateGetterService.php'));
            yield 15 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\PercentageChannelStateGetter'] ?? $this->load('getPercentageChannelStateGetterService.php'));
            yield 16 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\RelayChannelStateGetter'] ?? $this->load('getRelayChannelStateGetterService.php'));
            yield 17 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\TemperatureChannelStateGetter'] ?? $this->load('getTemperatureChannelStateGetterService.php'));
            yield 18 => ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\ValveChannelStateGetter'] ?? $this->load('getValveChannelStateGetterService.php'));
        }, 19), ($this->privates['SuplaBundle\\Model\\ChannelStateGetter\\SceneStateGetter'] ?? $this->getSceneStateGetterService()), new \SuplaBundle\Model\ChannelStateGetter\ScheduleStateGetter());
    }

    /*
     * Gets the private 'SuplaBundle\Model\ChannelStateGetter\SceneStateGetter' shared autowired service.
     *
     * @return \SuplaBundle\Model\ChannelStateGetter\SceneStateGetter
     */
    protected function getSceneStateGetterService()
    {
        $this->privates['SuplaBundle\\Model\\ChannelStateGetter\\SceneStateGetter'] = $instance = new \SuplaBundle\Model\ChannelStateGetter\SceneStateGetter();

        $instance->setSuplaServer(($this->privates['SuplaBundle\\Supla\\SuplaServerReal'] ?? $this->getSuplaServerRealService()));

        return $instance;
    }

    /*
     * Gets the private 'SuplaBundle\Model\IODeviceManager' shared autowired service.
     *
     * @return \SuplaBundle\Model\IODeviceManager
     */
    protected function getIODeviceManagerService()
    {
        return $this->privates['SuplaBundle\\Model\\IODeviceManager'] = new \SuplaBundle\Model\IODeviceManager(($this->services['translator'] ?? $this->getTranslatorService()), ($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService()));
    }

    /*
     * Gets the private 'SuplaBundle\Model\LocationManager' shared autowired service.
     *
     * @return \SuplaBundle\Model\LocationManager
     */
    protected function getLocationManagerService()
    {
        return $this->privates['SuplaBundle\\Model\\LocationManager'] = new \SuplaBundle\Model\LocationManager(($this->services['translator'] ?? $this->getTranslatorService()));
    }

    /*
     * Gets the private 'SuplaBundle\Model\RealClientIpResolver' shared autowired service.
     *
     * @return \SuplaBundle\Model\RealClientIpResolver
     */
    protected function getRealClientIpResolverService()
    {
        $a = ($this->privates['SuplaBundle\\Supla\\SuplaAutodiscoverReal'] ?? $this->getSuplaAutodiscoverRealService());

        if (isset($this->privates['SuplaBundle\\Model\\RealClientIpResolver'])) {
            return $this->privates['SuplaBundle\\Model\\RealClientIpResolver'];
        }

        return $this->privates['SuplaBundle\\Model\\RealClientIpResolver'] = new \SuplaBundle\Model\RealClientIpResolver(($this->services['request_stack'] ?? ($this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack())), $a);
    }

    /*
     * Gets the private 'SuplaBundle\Model\Schedule\ScheduleManager' shared autowired service.
     *
     * @return \SuplaBundle\Model\Schedule\ScheduleManager
     */
    protected function getScheduleManagerService()
    {
        return $this->privates['SuplaBundle\\Model\\Schedule\\ScheduleManager'] = new \SuplaBundle\Model\Schedule\ScheduleManager(($this->services['doctrine'] ?? $this->getDoctrineService()), ($this->privates['SuplaBundle\\Model\\IODeviceManager'] ?? $this->getIODeviceManagerService()), new \SuplaBundle\Model\Schedule\SchedulePlanners\CompositeSchedulePlanner(new RewindableGenerator(function () {
            yield 0 => ($this->privates['SuplaBundle\\Model\\Schedule\\SchedulePlanners\\IntervalSchedulePlanner'] ?? ($this->privates['SuplaBundle\\Model\\Schedule\\SchedulePlanners\\IntervalSchedulePlanner'] = new \SuplaBundle\Model\Schedule\SchedulePlanners\IntervalSchedulePlanner()));
            yield 1 => ($this->privates['SuplaBundle\\Model\\Schedule\\SchedulePlanners\\OnceSchedulePlanner'] ?? ($this->privates['SuplaBundle\\Model\\Schedule\\SchedulePlanners\\OnceSchedulePlanner'] = new \SuplaBundle\Model\Schedule\SchedulePlanners\OnceSchedulePlanner()));
            yield 2 => ($this->privates['SuplaBundle\\Model\\Schedule\\SchedulePlanners\\SunriseSunsetSchedulePlanner'] ?? ($this->privates['SuplaBundle\\Model\\Schedule\\SchedulePlanners\\SunriseSunsetSchedulePlanner'] = new \SuplaBundle\Model\Schedule\SchedulePlanners\SunriseSunsetSchedulePlanner()));
            yield 3 => ($this->privates['SuplaBundle\\Model\\Schedule\\SchedulePlanners\\CronExpressionSchedulePlanner'] ?? ($this->privates['SuplaBundle\\Model\\Schedule\\SchedulePlanners\\CronExpressionSchedulePlanner'] = new \SuplaBundle\Model\Schedule\SchedulePlanners\CronExpressionSchedulePlanner()));
        }, 4)), ($this->privates['SuplaBundle\\Model\\TimeProvider'] ?? ($this->privates['SuplaBundle\\Model\\TimeProvider'] = new \SuplaBundle\Model\TimeProvider())), ($this->privates['SuplaBundle\\Model\\ChannelActionExecutor\\ChannelActionExecutor'] ?? $this->getChannelActionExecutorService()));
    }

    /*
     * Gets the private 'SuplaBundle\Model\TimeProvider' shared autowired service.
     *
     * @return \SuplaBundle\Model\TimeProvider
     */
    protected function getTimeProviderService()
    {
        return $this->privates['SuplaBundle\\Model\\TimeProvider'] = new \SuplaBundle\Model\TimeProvider();
    }

    /*
     * Gets the private 'SuplaBundle\Model\UserConfigTranslator\HvacThermostatConfigTranslator' shared autowired service.
     *
     * @return \SuplaBundle\Model\UserConfigTranslator\HvacThermostatConfigTranslator
     */
    protected function getHvacThermostatConfigTranslatorService()
    {
        return $this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HvacThermostatConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\HvacThermostatConfigTranslator(($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService()));
    }

    /*
     * Gets the private 'SuplaBundle\Model\UserConfigTranslator\IODeviceConfigTranslator' shared autowired service.
     *
     * @return \SuplaBundle\Model\UserConfigTranslator\IODeviceConfigTranslator
     */
    protected function getIODeviceConfigTranslatorService()
    {
        return $this->privates['SuplaBundle\\Model\\UserConfigTranslator\\IODeviceConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\IODeviceConfigTranslator(($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HvacThermostatConfigTranslator'] ?? $this->getHvacThermostatConfigTranslatorService()));
    }

    /*
     * Gets the private 'SuplaBundle\Model\UserConfigTranslator\SubjectConfigTranslator' shared autowired service.
     *
     * @return \SuplaBundle\Model\UserConfigTranslator\SubjectConfigTranslator
     */
    protected function getSubjectConfigTranslatorService()
    {
        return $this->privates['SuplaBundle\\Model\\UserConfigTranslator\\SubjectConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\SubjectConfigTranslator(new RewindableGenerator(function () {
            yield 0 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\ActionTriggerParamsTranslator'] ?? $this->load('getActionTriggerParamsTranslatorService.php'));
            yield 1 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\AlexaSettingsParamsTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\AlexaSettingsParamsTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\AlexaSettingsParamsTranslator('CHANGE_SECRET_BEFORE_FIRST_LAUNCH')));
            yield 2 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\BatteryPoweredUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\BatteryPoweredUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\BatteryPoweredUserConfigTranslator()));
            yield 3 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\DigiglassParamTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\DigiglassParamTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\DigiglassParamTranslator()));
            yield 4 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\ElectricityMeterUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\ElectricityMeterUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\ElectricityMeterUserConfigTranslator()));
            yield 5 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\FacadeBlindsUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\FacadeBlindsUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\FacadeBlindsUserConfigTranslator()));
            yield 6 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\GateClosingRuleParamTranslator'] ?? $this->load('getGateClosingRuleParamTranslatorService.php'));
            yield 7 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\GeneralPurposeMeasurementConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\GeneralPurposeMeasurementConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\GeneralPurposeMeasurementConfigTranslator()));
            yield 8 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\GeneralPurposeMeterConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\GeneralPurposeMeterConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\GeneralPurposeMeterConfigTranslator()));
            yield 9 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\GoogleHomeConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\GoogleHomeConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\GoogleHomeConfigTranslator('CHANGE_SECRET_BEFORE_FIRST_LAUNCH')));
            yield 10 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HiddenReadOnlyConfigFieldsUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HiddenReadOnlyConfigFieldsUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\HiddenReadOnlyConfigFieldsUserConfigTranslator()));
            yield 11 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HideLockedDevicesInChannelsListConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HideLockedDevicesInChannelsListConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\HideLockedDevicesInChannelsListConfigTranslator()));
            yield 12 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HumidityAdjustmentParamTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HumidityAdjustmentParamTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\HumidityAdjustmentParamTranslator()));
            yield 13 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\HvacThermostatConfigTranslator'] ?? $this->getHvacThermostatConfigTranslatorService());
            yield 14 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\ImpulseCounterUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\ImpulseCounterUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\ImpulseCounterUserConfigTranslator()));
            yield 15 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\InvertedLogicParamTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\InvertedLogicParamTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\InvertedLogicParamTranslator()));
            yield 16 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\NumberOfAttemptsToOpenOrCloseParamTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\NumberOfAttemptsToOpenOrCloseParamTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\NumberOfAttemptsToOpenOrCloseParamTranslator()));
            yield 17 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\OcrSettingsUserConfigTranslator'] ?? $this->load('getOcrSettingsUserConfigTranslatorService.php'));
            yield 18 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\OpeningClosingTimeUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\OpeningClosingTimeUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\OpeningClosingTimeUserConfigTranslator()));
            yield 19 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\RelatedChannelsConnector'] ?? $this->load('getRelatedChannelsConnectorService.php'));
            yield 20 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\RelatedMeterUserConfigTranslator'] ?? $this->load('getRelatedMeterUserConfigTranslatorService.php'));
            yield 21 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\RelayTimeMsUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\RelayTimeMsUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\RelayTimeMsUserConfigTranslator()));
            yield 22 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\RelayTimeSUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\RelayTimeSUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\RelayTimeSUserConfigTranslator()));
            yield 23 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\RollerShutterUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\RollerShutterUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\RollerShutterUserConfigTranslator()));
            yield 24 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\SubdeviceUserConfigTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\SubdeviceUserConfigTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\SubdeviceUserConfigTranslator()));
            yield 25 => ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\TemperatureAdjustmentParamTranslator'] ?? ($this->privates['SuplaBundle\\Model\\UserConfigTranslator\\TemperatureAdjustmentParamTranslator'] = new \SuplaBundle\Model\UserConfigTranslator\TemperatureAdjustmentParamTranslator()));
        }, 26));
    }

    /*
     * Gets the private 'SuplaBundle\Model\UserManager' shared autowired service.
     *
     * @return \SuplaBundle\Model\UserManager
     */
    protected function getUserManagerService()
    {
        $this->privates['SuplaBundle\\Model\\UserManager'] = $instance = new \SuplaBundle\Model\UserManager(($this->privates['SuplaBundle\\Repository\\UserRepository'] ?? $this->getUserRepositoryService()), ($this->privates['security.encoder_factory.generic'] ?? $this->getSecurity_EncoderFactory_GenericService()), ($this->privates['SuplaBundle\\Model\\AccessIdManager'] ?? $this->getAccessIdManagerService()), ($this->privates['SuplaBundle\\Model\\LocationManager'] ?? $this->getLocationManagerService()), ($this->privates['SuplaBundle\\Model\\Schedule\\ScheduleManager'] ?? $this->getScheduleManagerService()), ($this->privates['SuplaBundle\\Model\\TimeProvider'] ?? ($this->privates['SuplaBundle\\Model\\TimeProvider'] = new \SuplaBundle\Model\TimeProvider())), ($this->privates['monolog.logger'] ?? $this->getMonolog_LoggerService()), ($this->privates['SuplaBundle\\Mailer\\SuplaMailer'] ?? $this->getSuplaMailerService()), ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] ?? ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] = new \SuplaBundle\Model\LocalSuplaCloud('https://spider-home.local'))), ($this->services['message_bus'] ?? $this->getMessageBusService()), 604800, 604800);

        $instance->setAutodiscover(($this->privates['SuplaBundle\\Supla\\SuplaAutodiscoverReal'] ?? $this->getSuplaAutodiscoverRealService()));
        $instance->setAudit(($this->privates['SuplaBundle\\Model\\Audit\\Audit'] ?? $this->getAuditService()));
        $instance->setEntityManager(($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService()));
        $instance->setSuplaServer(($this->privates['SuplaBundle\\Supla\\SuplaServerReal'] ?? $this->getSuplaServerRealService()));

        return $instance;
    }

    /*
     * Gets the private 'SuplaBundle\Repository\AccessIdRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\AccessIdRepository
     */
    protected function getAccessIdRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\AccessIdRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\AccessID');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\ActionableSubjectRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\ActionableSubjectRepository
     */
    protected function getActionableSubjectRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\ActionableSubjectRepository'] = new \SuplaBundle\Repository\ActionableSubjectRepository(($this->privates['SuplaBundle\\Repository\\IODeviceChannelRepository'] ?? $this->getIODeviceChannelRepositoryService()), ($this->privates['SuplaBundle\\Repository\\ChannelGroupRepository'] ?? $this->getChannelGroupRepositoryService()), ($this->privates['SuplaBundle\\Repository\\SceneRepository'] ?? $this->getSceneRepositoryService()), ($this->privates['SuplaBundle\\Repository\\ScheduleRepository'] ?? $this->getScheduleRepositoryService()), ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\PushNotification'));
    }

    /*
     * Gets the private 'SuplaBundle\Repository\AmazonAlexaRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\AmazonAlexaRepository
     */
    protected function getAmazonAlexaRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\AmazonAlexaRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\AmazonAlexa');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\AuditEntryRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\AuditEntryRepository
     */
    protected function getAuditEntryRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\AuditEntryRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\AuditEntry');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\ChannelGroupRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\ChannelGroupRepository
     */
    protected function getChannelGroupRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\ChannelGroupRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\IODeviceChannelGroup');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\GoogleHomeRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\GoogleHomeRepository
     */
    protected function getGoogleHomeRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\GoogleHomeRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\GoogleHome');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\IODeviceChannelRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\IODeviceChannelRepository
     */
    protected function getIODeviceChannelRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\IODeviceChannelRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\IODeviceChannel');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\IODeviceRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\IODeviceRepository
     */
    protected function getIODeviceRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\IODeviceRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\IODevice');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\LocationRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\LocationRepository
     */
    protected function getLocationRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\LocationRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\Location');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\SceneRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\SceneRepository
     */
    protected function getSceneRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\SceneRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\Scene');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\ScheduleRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\ScheduleRepository
     */
    protected function getScheduleRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\ScheduleRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\Schedule');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\SettingsStringRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\SettingsStringRepository
     */
    protected function getSettingsStringRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\SettingsStringRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\SettingsString');
    }

    /*
     * Gets the private 'SuplaBundle\Repository\UserRepository' shared autowired service.
     *
     * @return \SuplaBundle\Repository\UserRepository
     */
    protected function getUserRepositoryService()
    {
        return $this->privates['SuplaBundle\\Repository\\UserRepository'] = ($this->services['doctrine.orm.default_entity_manager'] ?? $this->getDoctrine_Orm_DefaultEntityManagerService())->getRepository('SuplaBundle\\Entity\\Main\\User');
    }

    /*
     * Gets the private 'SuplaBundle\Supla\SuplaAutodiscoverReal' shared autowired service.
     *
     * @return \SuplaBundle\Supla\SuplaAutodiscoverReal
     */
    protected function getSuplaAutodiscoverRealService()
    {
        $a = ($this->privates['SuplaBundle\\Model\\UserManager'] ?? $this->getUserManagerService());

        if (isset($this->privates['SuplaBundle\\Supla\\SuplaAutodiscoverReal'])) {
            return $this->privates['SuplaBundle\\Supla\\SuplaAutodiscoverReal'];
        }

        return $this->privates['SuplaBundle\\Supla\\SuplaAutodiscoverReal'] = new \SuplaBundle\Supla\SuplaAutodiscoverReal('https://autodiscover.supla.org', ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] ?? ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] = new \SuplaBundle\Model\LocalSuplaCloud('https://spider-home.local'))), false, $a, ($this->services['monolog.logger.supla_autodiscover'] ?? $this->getMonolog_Logger_SuplaAutodiscoverService()), ($this->privates['SuplaBundle\\Repository\\SettingsStringRepository'] ?? $this->getSettingsStringRepositoryService()), ($this->privates['SuplaBundle\\Supla\\SuplaBrokerHttpClient'] ?? $this->getSuplaBrokerHttpClientService()));
    }

    /*
     * Gets the private 'SuplaBundle\Supla\SuplaBrokerHttpClient' shared autowired service.
     *
     * @return \SuplaBundle\Supla\SuplaBrokerHttpClient
     */
    protected function getSuplaBrokerHttpClientService()
    {
        return $this->privates['SuplaBundle\\Supla\\SuplaBrokerHttpClient'] = new \SuplaBundle\Supla\SuplaBrokerHttpClient(new \SuplaBundle\Supla\SuplaHttpClient(), ($this->privates['SuplaBundle\\Repository\\SettingsStringRepository'] ?? $this->getSettingsStringRepositoryService()), ($this->services['monolog.logger.supla_http_client'] ?? $this->getMonolog_Logger_SuplaHttpClientService()));
    }

    /*
     * Gets the private 'SuplaBundle\Supla\SuplaServerReal' shared autowired service.
     *
     * @return \SuplaBundle\Supla\SuplaServerReal
     */
    protected function getSuplaServerRealService()
    {
        $this->privates['SuplaBundle\\Supla\\SuplaServerReal'] = $instance = new \SuplaBundle\Supla\SuplaServerReal('/supla-server/supla-server-ctrl.sock', ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] ?? ($this->privates['SuplaBundle\\Model\\LocalSuplaCloud'] = new \SuplaBundle\Model\LocalSuplaCloud('https://spider-home.local'))), ($this->services['monolog.logger.supla_server'] ?? $this->getMonolog_Logger_SuplaServerService()));

        $instance->setTokenStorage(($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService()));
        $instance->setAccessTokenManager(($this->privates['fos_oauth_server.access_token_manager.default'] ?? $this->getFosOauthServer_AccessTokenManager_DefaultService()));

        return $instance;
    }

    /*
     * Gets the private 'annotations.cache_adapter' shared service.
     *
     * @return \Symfony\Component\Cache\Adapter\PhpArrayAdapter
     */
    protected function getAnnotations_CacheAdapterService()
    {
        return \Symfony\Component\Cache\Adapter\PhpArrayAdapter::create(($this->targetDir.''.'/annotations.php'), ($this->privates['cache.annotations'] ?? $this->getCache_AnnotationsService()));
    }

    /*
     * Gets the private 'annotations.cached_reader' shared service.
     *
     * @return \Doctrine\Common\Annotations\PsrCachedReader
     */
    protected function getAnnotations_CachedReaderService()
    {
        return $this->privates['annotations.cached_reader'] = new \Doctrine\Common\Annotations\PsrCachedReader(($this->privates['annotations.reader'] ?? $this->getAnnotations_ReaderService()), $this->getAnnotations_CacheAdapterService(), false);
    }

    /*
     * Gets the private 'annotations.reader' shared service.
     *
     * @return \Doctrine\Common\Annotations\AnnotationReader
     */
    protected function getAnnotations_ReaderService()
    {
        $this->privates['annotations.reader'] = $instance = new \Doctrine\Common\Annotations\AnnotationReader();

        $a = new \Doctrine\Common\Annotations\AnnotationRegistry();
        $a->registerUniqueLoader('class_exists');

        $instance->addGlobalIgnoredName('required', $a);

        return $instance;
    }

    /*
     * Gets the private 'api_rate_limit' shared service.
     *
     * @return \Symfony\Component\Cache\Adapter\FilesystemAdapter
     */
    protected function getApiRateLimitService()
    {
        $this->privates['api_rate_limit'] = $instance = new \Symfony\Component\Cache\Adapter\FilesystemAdapter('dbqAxd8Two', 0, ($this->targetDir.''.'/pools'), ($this->privates['cache.default_marshaller'] ?? ($this->privates['cache.default_marshaller'] = new \Symfony\Component\Cache\Marshaller\DefaultMarshaller(NULL))));

        $instance->setLogger(($this->privates['monolog.logger.cache'] ?? $this->getMonolog_Logger_CacheService()));

        return $instance;
    }

    /*
     * Gets the private 'cache.annotations' shared service.
     *
     * @return \Symfony\Component\Cache\Adapter\AdapterInterface
     */
    protected function getCache_AnnotationsService()
    {
        return $this->privates['cache.annotations'] = \Symfony\Component\Cache\Adapter\AbstractAdapter::createSystemCache('94Eg3XXSIw', 0, $this->getParameter('container.build_id'), ($this->targetDir.''.'/pools'), ($this->privates['monolog.logger.cache'] ?? $this->getMonolog_Logger_CacheService()));
    }

    /*
     * Gets the private 'cache.property_access' shared service.
     *
     * @return \Symfony\Component\Cache\Adapter\AdapterInterface
     */
    protected function getCache_PropertyAccessService()
    {
        return $this->privates['cache.property_access'] = \Symfony\Component\PropertyAccess\PropertyAccessor::createCache('pDsqCl69Hv', 0, $this->getParameter('container.build_id'), ($this->privates['monolog.logger.cache'] ?? $this->getMonolog_Logger_CacheService()));
    }

    /*
     * Gets the private 'cache.serializer' shared service.
     *
     * @return \Symfony\Component\Cache\Adapter\AdapterInterface
     */
    protected function getCache_SerializerService()
    {
        return $this->privates['cache.serializer'] = \Symfony\Component\Cache\Adapter\AbstractAdapter::createSystemCache('r8MotgX8WV', 0, $this->getParameter('container.build_id'), ($this->targetDir.''.'/pools'), ($this->privates['monolog.logger.cache'] ?? $this->getMonolog_Logger_CacheService()));
    }

    /*
     * Gets the private 'debug.debug_handlers_listener' shared service.
     *
     * @return \Symfony\Component\HttpKernel\EventListener\DebugHandlersListener
     */
    protected function getDebug_DebugHandlersListenerService()
    {
        return $this->privates['debug.debug_handlers_listener'] = new \Symfony\Component\HttpKernel\EventListener\DebugHandlersListener(NULL, NULL, NULL, 0, false, ($this->privates['debug.file_link_formatter'] ?? ($this->privates['debug.file_link_formatter'] = new \Symfony\Component\HttpKernel\Debug\FileLinkFormatter(NULL))), false);
    }

    /*
     * Gets the private 'doctrine.dbal.connection_factory' shared service.
     *
     * @return \Doctrine\Bundle\DoctrineBundle\ConnectionFactory
     */
    protected function getDoctrine_Dbal_ConnectionFactoryService()
    {
        return $this->privates['doctrine.dbal.connection_factory'] = new \Doctrine\Bundle\DoctrineBundle\ConnectionFactory($this->parameters['doctrine.dbal.connection_factory.types']);
    }

    /*
     * Gets the private 'doctrine.orm.container_repository_factory' shared service.
     *
     * @return \Doctrine\Bundle\DoctrineBundle\Repository\ContainerRepositoryFactory
     */
    protected function getDoctrine_Orm_ContainerRepositoryFactoryService()
    {
        return $this->privates['doctrine.orm.container_repository_factory'] = new \Doctrine\Bundle\DoctrineBundle\Repository\ContainerRepositoryFactory(($this->privates['.service_locator.I3K77mT'] ?? ($this->privates['.service_locator.I3K77mT'] = new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [], []))));
    }

    /*
     * Gets the private 'exception_listener' shared service.
     *
     * @return \Symfony\Component\HttpKernel\EventListener\ErrorListener
     */
    protected function getExceptionListenerService()
    {
        return $this->privates['exception_listener'] = new \Symfony\Component\HttpKernel\EventListener\ErrorListener('error_controller', ($this->privates['monolog.logger.request'] ?? $this->getMonolog_Logger_RequestService()), false);
    }

    /*
     * Gets the private 'fos_oauth_server.access_token_manager.default' shared service.
     *
     * @return \FOS\OAuthServerBundle\Entity\AccessTokenManager
     */
    protected function getFosOauthServer_AccessTokenManager_DefaultService()
    {
        return $this->privates['fos_oauth_server.access_token_manager.default'] = new \FOS\OAuthServerBundle\Entity\AccessTokenManager(($this->privates['fos_oauth_server.entity_manager'] ?? $this->getFosOauthServer_EntityManagerService()), 'SuplaBundle\\Entity\\Main\\OAuth\\AccessToken');
    }

    /*
     * Gets the private 'fos_oauth_server.entity_manager' shared service.
     *
     * @return \Doctrine\ORM\EntityManager
     */
    protected function getFosOauthServer_EntityManagerService()
    {
        return $this->privates['fos_oauth_server.entity_manager'] = ($this->services['doctrine'] ?? $this->getDoctrineService())->getManager(NULL);
    }

    /*
     * Gets the private 'fos_rest.body_listener' shared service.
     *
     * @return \FOS\RestBundle\EventListener\BodyListener
     */
    protected function getFosRest_BodyListenerService()
    {
        $this->privates['fos_rest.body_listener'] = $instance = new \FOS\RestBundle\EventListener\BodyListener(new \FOS\RestBundle\Decoder\ContainerDecoderProvider(new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'fos_rest.decoder.json' => ['privates', 'fos_rest.decoder.json', 'getFosRest_Decoder_JsonService.php', true],
            'fos_rest.decoder.xml' => ['privates', 'fos_rest.decoder.xml', 'getFosRest_Decoder_XmlService.php', true],
        ], [
            'fos_rest.decoder.json' => '?',
            'fos_rest.decoder.xml' => '?',
        ]), ['json' => 'fos_rest.decoder.json', 'xml' => 'fos_rest.decoder.xml']), false);

        $instance->setDefaultFormat(NULL);

        return $instance;
    }

    /*
     * Gets the private 'fos_rest.serializer.symfony' shared service.
     *
     * @return \FOS\RestBundle\Serializer\SymfonySerializerAdapter
     */
    protected function getFosRest_Serializer_SymfonyService($lazyLoad = true)
    {
        if ($lazyLoad) {
            return $this->privates['fos_rest.serializer.symfony'] = $this->createProxy('SymfonySerializerAdapter_0141a64', function () {
                return \SymfonySerializerAdapter_0141a64::staticProxyConstructor(function (&$wrappedInstance, \ProxyManager\Proxy\LazyLoadingInterface $proxy) {
                    $wrappedInstance = $this->getFosRest_Serializer_SymfonyService(false);

                    $proxy->setProxyInitializer(null);

                    return true;
                });
            });
        }

        return new \FOS\RestBundle\Serializer\SymfonySerializerAdapter(($this->services['serializer'] ?? $this->getSerializerService()));
    }

    /*
     * Gets the private 'fos_rest.versioning.exclusion_listener' shared service.
     *
     * @return \FOS\RestBundle\EventListener\VersionExclusionListener
     */
    protected function getFosRest_Versioning_ExclusionListenerService()
    {
        return $this->privates['fos_rest.versioning.exclusion_listener'] = new \FOS\RestBundle\EventListener\VersionExclusionListener(($this->services['fos_rest.view_handler'] ?? $this->getFosRest_ViewHandlerService()));
    }

    /*
     * Gets the private 'fos_rest.versioning.listener' shared service.
     *
     * @return \FOS\RestBundle\EventListener\VersionListener
     */
    protected function getFosRest_Versioning_ListenerService()
    {
        $a = new \FOS\RestBundle\Version\ChainVersionResolver([]);
        $a->addResolver(new \FOS\RestBundle\Version\Resolver\QueryParameterVersionResolver('version'));
        $a->addResolver(new \FOS\RestBundle\Version\Resolver\HeaderVersionResolver('X-Accept-Version'));
        $a->addResolver(new \FOS\RestBundle\Version\Resolver\MediaTypeVersionResolver('/(v|version)=(?P<version>[0-9\\.]+)/'));

        return $this->privates['fos_rest.versioning.listener'] = new \FOS\RestBundle\EventListener\VersionListener($a, NULL);
    }

    /*
     * Gets the private 'fragment.listener' shared service.
     *
     * @return \Symfony\Component\HttpKernel\EventListener\FragmentListener
     */
    protected function getFragment_ListenerService()
    {
        return $this->privates['fragment.listener'] = new \Symfony\Component\HttpKernel\EventListener\FragmentListener(($this->privates['uri_signer'] ?? ($this->privates['uri_signer'] = new \Symfony\Component\HttpKernel\UriSigner('CHANGE_SECRET_BEFORE_FIRST_LAUNCH'))), '/_fragment');
    }

    /*
     * Gets the private 'framework_extra_bundle.argument_name_convertor' shared service.
     *
     * @return \Sensio\Bundle\FrameworkExtraBundle\Request\ArgumentNameConverter
     */
    protected function getFrameworkExtraBundle_ArgumentNameConvertorService()
    {
        return $this->privates['framework_extra_bundle.argument_name_convertor'] = new \Sensio\Bundle\FrameworkExtraBundle\Request\ArgumentNameConverter(($this->privates['argument_metadata_factory'] ?? ($this->privates['argument_metadata_factory'] = new \Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadataFactory())));
    }

    /*
     * Gets the private 'framework_extra_bundle.event.is_granted' shared service.
     *
     * @return \Sensio\Bundle\FrameworkExtraBundle\EventListener\IsGrantedListener
     */
    protected function getFrameworkExtraBundle_Event_IsGrantedService()
    {
        return $this->privates['framework_extra_bundle.event.is_granted'] = new \Sensio\Bundle\FrameworkExtraBundle\EventListener\IsGrantedListener(($this->privates['framework_extra_bundle.argument_name_convertor'] ?? $this->getFrameworkExtraBundle_ArgumentNameConvertorService()), ($this->services['security.authorization_checker'] ?? $this->getSecurity_AuthorizationCheckerService()));
    }

    /*
     * Gets the private 'locale_aware_listener' shared service.
     *
     * @return \Symfony\Component\HttpKernel\EventListener\LocaleAwareListener
     */
    protected function getLocaleAwareListenerService()
    {
        return $this->privates['locale_aware_listener'] = new \Symfony\Component\HttpKernel\EventListener\LocaleAwareListener(new RewindableGenerator(function () {
            yield 0 => ($this->services['translator'] ?? $this->getTranslatorService());
        }, 1), ($this->services['request_stack'] ?? ($this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack())));
    }

    /*
     * Gets the private 'locale_listener' shared service.
     *
     * @return \Symfony\Component\HttpKernel\EventListener\LocaleListener
     */
    protected function getLocaleListenerService()
    {
        return $this->privates['locale_listener'] = new \Symfony\Component\HttpKernel\EventListener\LocaleListener(($this->services['request_stack'] ?? ($this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack())), 'en', ($this->services['router'] ?? $this->getRouterService()));
    }

    /*
     * Gets the private 'mailer.transports' shared service.
     *
     * @return \Symfony\Component\Mailer\Transport\Transports
     */
    protected function getMailer_TransportsService()
    {
        return $this->privates['mailer.transports'] = (new \Symfony\Component\Mailer\Transport(new RewindableGenerator(function () {
            yield 0 => $this->load('getMailer_TransportFactory_AmazonService.php');
            yield 1 => $this->load('getMailer_TransportFactory_GmailService.php');
            yield 2 => $this->load('getMailer_TransportFactory_MailchimpService.php');
            yield 3 => $this->load('getMailer_TransportFactory_MailgunService.php');
            yield 4 => $this->load('getMailer_TransportFactory_PostmarkService.php');
            yield 5 => $this->load('getMailer_TransportFactory_SendgridService.php');
            yield 6 => $this->load('getMailer_TransportFactory_NullService.php');
            yield 7 => $this->load('getMailer_TransportFactory_SendmailService.php');
            yield 8 => $this->load('getMailer_TransportFactory_SmtpService.php');
        }, 9)))->fromStrings(['main' => 'null://null']);
    }

    /*
     * Gets the private 'mime_types' shared service.
     *
     * @return \Symfony\Component\Mime\MimeTypes
     */
    protected function getMimeTypesService()
    {
        $this->privates['mime_types'] = $instance = new \Symfony\Component\Mime\MimeTypes();

        $instance->setDefault($instance);

        return $instance;
    }

    /*
     * Gets the private 'monolog.handler.api_rate_limit' shared service.
     *
     * @return \Monolog\Handler\RotatingFileHandler
     */
    protected function getMonolog_Handler_ApiRateLimitService()
    {
        $this->privates['monolog.handler.api_rate_limit'] = $instance = new \Monolog\Handler\RotatingFileHandler((\dirname(__DIR__, 3).'/logs/api_rate_limit.log'), 14, 300, true, NULL, false);

        $instance->pushProcessor(($this->privates['monolog.processor.psr_log_message'] ?? ($this->privates['monolog.processor.psr_log_message'] = new \Monolog\Processor\PsrLogMessageProcessor())));
        $instance->setFilenameFormat('{filename}-{date}', 'Y-m-d');

        return $instance;
    }

    /*
     * Gets the private 'monolog.handler.autodiscover' shared service.
     *
     * @return \Monolog\Handler\RotatingFileHandler
     */
    protected function getMonolog_Handler_AutodiscoverService()
    {
        $this->privates['monolog.handler.autodiscover'] = $instance = new \Monolog\Handler\RotatingFileHandler((\dirname(__DIR__, 3).'/logs/autodiscover.log'), 14, 250, true, NULL, false);

        $instance->pushProcessor(($this->privates['monolog.processor.psr_log_message'] ?? ($this->privates['monolog.processor.psr_log_message'] = new \Monolog\Processor\PsrLogMessageProcessor())));
        $instance->setFilenameFormat('{filename}-{date}', 'Y-m-d');

        return $instance;
    }

    /*
     * Gets the private 'monolog.handler.main' shared service.
     *
     * @return \Monolog\Handler\FingersCrossedHandler
     */
    protected function getMonolog_Handler_MainService()
    {
        $a = new \Monolog\Handler\RotatingFileHandler((\dirname(__DIR__, 3).'/logs/prod.log'), 14, 300, true, NULL, false);
        $a->pushProcessor(($this->privates['monolog.processor.psr_log_message'] ?? ($this->privates['monolog.processor.psr_log_message'] = new \Monolog\Processor\PsrLogMessageProcessor())));
        $a->setFilenameFormat('{filename}-{date}', 'Y-m-d');

        return $this->privates['monolog.handler.main'] = new \Monolog\Handler\FingersCrossedHandler($a, 400, 0, true, true, NULL);
    }

    /*
     * Gets the private 'monolog.handler.supla_http_client' shared service.
     *
     * @return \Monolog\Handler\RotatingFileHandler
     */
    protected function getMonolog_Handler_SuplaHttpClientService()
    {
        $this->privates['monolog.handler.supla_http_client'] = $instance = new \Monolog\Handler\RotatingFileHandler((\dirname(__DIR__, 3).'/logs/http-client.log'), 5, 250, true, NULL, false);

        $instance->pushProcessor(($this->privates['monolog.processor.psr_log_message'] ?? ($this->privates['monolog.processor.psr_log_message'] = new \Monolog\Processor\PsrLogMessageProcessor())));
        $instance->setFilenameFormat('{filename}-{date}', 'Y-m-d');

        return $instance;
    }

    /*
     * Gets the private 'monolog.handler.supla_server' shared service.
     *
     * @return \Monolog\Handler\RotatingFileHandler
     */
    protected function getMonolog_Handler_SuplaServerService()
    {
        $this->privates['monolog.handler.supla_server'] = $instance = new \Monolog\Handler\RotatingFileHandler((\dirname(__DIR__, 3).'/logs/supla-server.log'), 14, 300, true, NULL, false);

        $instance->pushProcessor(($this->privates['monolog.processor.psr_log_message'] ?? ($this->privates['monolog.processor.psr_log_message'] = new \Monolog\Processor\PsrLogMessageProcessor())));
        $instance->setFilenameFormat('{filename}-{date}', 'Y-m-d');

        return $instance;
    }

    /*
     * Gets the private 'monolog.logger' shared service.
     *
     * @return \Symfony\Bridge\Monolog\Logger
     */
    protected function getMonolog_LoggerService()
    {
        $this->privates['monolog.logger'] = $instance = new \Symfony\Bridge\Monolog\Logger('app');

        $instance->useMicrosecondTimestamps(true);
        $instance->pushHandler(($this->privates['monolog.handler.main'] ?? $this->getMonolog_Handler_MainService()));

        return $instance;
    }

    /*
     * Gets the private 'monolog.logger.cache' shared service.
     *
     * @return \Symfony\Bridge\Monolog\Logger
     */
    protected function getMonolog_Logger_CacheService()
    {
        $this->privates['monolog.logger.cache'] = $instance = new \Symfony\Bridge\Monolog\Logger('cache');

        $instance->pushHandler(($this->privates['monolog.handler.main'] ?? $this->getMonolog_Handler_MainService()));

        return $instance;
    }

    /*
     * Gets the private 'monolog.logger.request' shared service.
     *
     * @return \Symfony\Bridge\Monolog\Logger
     */
    protected function getMonolog_Logger_RequestService()
    {
        $this->privates['monolog.logger.request'] = $instance = new \Symfony\Bridge\Monolog\Logger('request');

        $instance->pushHandler(($this->privates['monolog.handler.main'] ?? $this->getMonolog_Handler_MainService()));

        return $instance;
    }

    /*
     * Gets the private 'nelmio_cors.cors_listener' shared service.
     *
     * @return \Nelmio\CorsBundle\EventListener\CorsListener
     */
    protected function getNelmioCors_CorsListenerService()
    {
        return $this->privates['nelmio_cors.cors_listener'] = new \Nelmio\CorsBundle\EventListener\CorsListener(($this->services['event_dispatcher'] ?? $this->getEventDispatcherService()), new \Nelmio\CorsBundle\Options\Resolver([0 => new \Nelmio\CorsBundle\Options\ConfigProvider($this->parameters['nelmio_cors.map'], $this->parameters['nelmio_cors.defaults'])]));
    }

    /*
     * Gets the private 'parameter_bag' shared service.
     *
     * @return \Symfony\Component\DependencyInjection\ParameterBag\ContainerBag
     */
    protected function getParameterBagService()
    {
        return $this->privates['parameter_bag'] = new \Symfony\Component\DependencyInjection\ParameterBag\ContainerBag($this);
    }

    /*
     * Gets the private 'property_accessor' shared service.
     *
     * @return \Symfony\Component\PropertyAccess\PropertyAccessor
     */
    protected function getPropertyAccessorService()
    {
        return $this->privates['property_accessor'] = new \Symfony\Component\PropertyAccess\PropertyAccessor(false, false, ($this->privates['cache.property_access'] ?? $this->getCache_PropertyAccessService()), true);
    }

    /*
     * Gets the private 'router.request_context' shared service.
     *
     * @return \Symfony\Component\Routing\RequestContext
     */
    protected function getRouter_RequestContextService()
    {
        return $this->privates['router.request_context'] = new \Symfony\Component\Routing\RequestContext('', 'GET', 'localhost', 'http', 80, 443);
    }

    /*
     * Gets the private 'router_listener' shared service.
     *
     * @return \Symfony\Component\HttpKernel\EventListener\RouterListener
     */
    protected function getRouterListenerService()
    {
        return $this->privates['router_listener'] = new \Symfony\Component\HttpKernel\EventListener\RouterListener(($this->services['router'] ?? $this->getRouterService()), ($this->services['request_stack'] ?? ($this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack())), ($this->privates['router.request_context'] ?? $this->getRouter_RequestContextService()), ($this->privates['monolog.logger.request'] ?? $this->getMonolog_Logger_RequestService()), \dirname(__DIR__, 4), false);
    }

    /*
     * Gets the private 'security.access.decision_manager' shared service.
     *
     * @return \Symfony\Component\Security\Core\Authorization\AccessDecisionManager
     */
    protected function getSecurity_Access_DecisionManagerService()
    {
        return $this->privates['security.access.decision_manager'] = new \Symfony\Component\Security\Core\Authorization\AccessDecisionManager(new RewindableGenerator(function () {
            yield 0 => ($this->privates['security.access.authenticated_voter'] ?? $this->load('getSecurity_Access_AuthenticatedVoterService.php'));
            yield 1 => ($this->privates['security.access.role_hierarchy_voter'] ?? $this->load('getSecurity_Access_RoleHierarchyVoterService.php'));
            yield 2 => ($this->privates['security.access.expression_voter'] ?? $this->load('getSecurity_Access_ExpressionVoterService.php'));
            yield 3 => ($this->privates['SuplaBundle\\Auth\\Voter\\AccessIdSecurityVoter'] ?? ($this->privates['SuplaBundle\\Auth\\Voter\\AccessIdSecurityVoter'] = new \SuplaBundle\Auth\Voter\AccessIdSecurityVoter()));
            yield 4 => ($this->privates['SuplaBundle\\Auth\\Voter\\BrokerRequestSecurityVoter'] ?? $this->load('getBrokerRequestSecurityVoterService.php'));
        }, 5), 'affirmative', false, true);
    }

    /*
     * Gets the private 'security.authentication.manager' shared service.
     *
     * @return \Symfony\Component\Security\Core\Authentication\AuthenticationProviderManager
     */
    protected function getSecurity_Authentication_ManagerService()
    {
        $this->privates['security.authentication.manager'] = $instance = new \Symfony\Component\Security\Core\Authentication\AuthenticationProviderManager(new RewindableGenerator(function () {
            yield 0 => ($this->privates['security.authentication.provider.dao.oauth_authorize'] ?? $this->load('getSecurity_Authentication_Provider_Dao_OauthAuthorizeService.php'));
            yield 1 => ($this->privates['security.authentication.provider.fos_oauth_server.api'] ?? $this->load('getSecurity_Authentication_Provider_FosOauthServer_ApiService.php'));
            yield 2 => ($this->privates['security.authentication.provider.anonymous.api'] ?? ($this->privates['security.authentication.provider.anonymous.api'] = new \Symfony\Component\Security\Core\Authentication\Provider\AnonymousAuthenticationProvider($this->getParameter('container.build_hash'))));
        }, 3), true);

        $instance->setEventDispatcher(($this->services['event_dispatcher'] ?? $this->getEventDispatcherService()));

        return $instance;
    }

    /*
     * Gets the private 'security.encoder_factory.generic' shared service.
     *
     * @return \Symfony\Component\Security\Core\Encoder\EncoderFactory
     */
    protected function getSecurity_EncoderFactory_GenericService()
    {
        return $this->privates['security.encoder_factory.generic'] = new \Symfony\Component\Security\Core\Encoder\EncoderFactory(['SuplaBundle\\Entity\\Main\\User' => ['class' => 'Symfony\\Component\\Security\\Core\\Encoder\\NativePasswordEncoder', 'arguments' => [0 => NULL, 1 => NULL, 2 => NULL, 3 => '2y']], 'SuplaBundle\\Entity\\Main\\DirectLink' => ['class' => 'Symfony\\Component\\Security\\Core\\Encoder\\NativePasswordEncoder', 'arguments' => [0 => NULL, 1 => NULL, 2 => 4, 3 => '2y']], 'legacy_encoder' => ['algorithm' => 'md5', 'migrate_from' => [], 'hash_algorithm' => 'sha512', 'key_length' => 40, 'ignore_case' => false, 'encode_as_base64' => true, 'iterations' => 5000, 'cost' => NULL, 'memory_cost' => NULL, 'time_cost' => NULL, 'threads' => NULL]]);
    }

    /*
     * Gets the private 'security.firewall' shared service.
     *
     * @return \Symfony\Bundle\SecurityBundle\EventListener\FirewallListener
     */
    protected function getSecurity_FirewallService()
    {
        return $this->privates['security.firewall'] = new \Symfony\Bundle\SecurityBundle\EventListener\FirewallListener(new \Symfony\Bundle\SecurityBundle\Security\FirewallMap(new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'security.firewall.map.context.api' => ['privates', 'security.firewall.map.context.api', 'getSecurity_Firewall_Map_Context_ApiService.php', true],
            'security.firewall.map.context.oauth_authorize' => ['privates', 'security.firewall.map.context.oauth_authorize', 'getSecurity_Firewall_Map_Context_OauthAuthorizeService.php', true],
            'security.firewall.map.context.oauth_token' => ['privates', 'security.firewall.map.context.oauth_token', 'getSecurity_Firewall_Map_Context_OauthTokenService.php', true],
        ], [
            'security.firewall.map.context.api' => '?',
            'security.firewall.map.context.oauth_authorize' => '?',
            'security.firewall.map.context.oauth_token' => '?',
        ]), new RewindableGenerator(function () {
            yield 'security.firewall.map.context.oauth_token' => ($this->privates['.security.request_matcher.buL3O9w'] ?? ($this->privates['.security.request_matcher.buL3O9w'] = new \Symfony\Component\HttpFoundation\RequestMatcher('^(/api)?(/v\\d.\\d.\\d)?/oauth/v2/token$')));
            yield 'security.firewall.map.context.oauth_authorize' => ($this->privates['.security.request_matcher.LDTCWMb'] ?? ($this->privates['.security.request_matcher.LDTCWMb'] = new \Symfony\Component\HttpFoundation\RequestMatcher('^/oauth/v2/auth')));
            yield 'security.firewall.map.context.api' => ($this->privates['.security.request_matcher.uTv4pMG'] ?? ($this->privates['.security.request_matcher.uTv4pMG'] = new \Symfony\Component\HttpFoundation\RequestMatcher('^/api/')));
        }, 3)), ($this->services['event_dispatcher'] ?? $this->getEventDispatcherService()), ($this->privates['security.logout_url_generator'] ?? $this->getSecurity_LogoutUrlGeneratorService()));
    }

    /*
     * Gets the private 'security.logout_url_generator' shared service.
     *
     * @return \Symfony\Component\Security\Http\Logout\LogoutUrlGenerator
     */
    protected function getSecurity_LogoutUrlGeneratorService()
    {
        return $this->privates['security.logout_url_generator'] = new \Symfony\Component\Security\Http\Logout\LogoutUrlGenerator(($this->services['request_stack'] ?? ($this->services['request_stack'] = new \Symfony\Component\HttpFoundation\RequestStack())), ($this->services['router'] ?? $this->getRouterService()), ($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService()));
    }

    /*
     * Gets the private 'security.role_hierarchy' shared service.
     *
     * @return \Symfony\Component\Security\Core\Role\RoleHierarchy
     */
    protected function getSecurity_RoleHierarchyService()
    {
        return $this->privates['security.role_hierarchy'] = new \Symfony\Component\Security\Core\Role\RoleHierarchy($this->parameters['security.role_hierarchy.roles']);
    }

    /*
     * Gets the private 'sensio_framework_extra.controller.listener' shared service.
     *
     * @return \Sensio\Bundle\FrameworkExtraBundle\EventListener\ControllerListener
     */
    protected function getSensioFrameworkExtra_Controller_ListenerService()
    {
        return $this->privates['sensio_framework_extra.controller.listener'] = new \Sensio\Bundle\FrameworkExtraBundle\EventListener\ControllerListener(($this->privates['annotations.cached_reader'] ?? $this->getAnnotations_CachedReaderService()));
    }

    /*
     * Gets the private 'sensio_framework_extra.converter.listener' shared service.
     *
     * @return \Sensio\Bundle\FrameworkExtraBundle\EventListener\ParamConverterListener
     */
    protected function getSensioFrameworkExtra_Converter_ListenerService()
    {
        $a = new \Sensio\Bundle\FrameworkExtraBundle\Request\ParamConverter\ParamConverterManager();

        $b = new \SuplaBundle\ParamConverter\AmazonAlexaParamConverter(($this->privates['SuplaBundle\\Repository\\AmazonAlexaRepository'] ?? $this->getAmazonAlexaRepositoryService()));

        $c = ($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService());
        $d = ($this->privates['fos_oauth_server.access_token_manager.default'] ?? $this->getFosOauthServer_AccessTokenManager_DefaultService());

        $b->setTokenStorage($c);
        $b->setAccessTokenManager($d);
        $e = new \SuplaBundle\ParamConverter\DirectLinkParamConverter(($this->privates['SuplaBundle\\Repository\\ActionableSubjectRepository'] ?? $this->getActionableSubjectRepositoryService()));
        $e->setTokenStorage($c);
        $e->setAccessTokenManager($d);
        $f = new \SuplaBundle\ParamConverter\GoogleHomeParamConverter(($this->privates['SuplaBundle\\Repository\\GoogleHomeRepository'] ?? $this->getGoogleHomeRepositoryService()));
        $f->setTokenStorage($c);
        $f->setAccessTokenManager($d);
        $g = new \SuplaBundle\ParamConverter\LocationParamConverter(($this->privates['SuplaBundle\\Repository\\AccessIdRepository'] ?? $this->getAccessIdRepositoryService()));
        $g->setTokenStorage($c);
        $g->setAccessTokenManager($d);

        $a->add($b, 0, NULL);
        $a->add(new \SuplaBundle\ParamConverter\ApiClientParamConverter(), 0, NULL);
        $a->add($e, 0, NULL);
        $a->add($f, 0, NULL);
        $a->add($g, 0, NULL);
        $a->add(new \Sensio\Bundle\FrameworkExtraBundle\Request\ParamConverter\DoctrineParamConverter(($this->services['doctrine'] ?? $this->getDoctrineService()), new \Symfony\Component\ExpressionLanguage\ExpressionLanguage()), 0, 'doctrine.orm');
        $a->add(new \Sensio\Bundle\FrameworkExtraBundle\Request\ParamConverter\DateTimeParamConverter(), 0, 'datetime');

        return $this->privates['sensio_framework_extra.converter.listener'] = new \Sensio\Bundle\FrameworkExtraBundle\EventListener\ParamConverterListener($a, true);
    }

    /*
     * Gets the private 'sensio_framework_extra.security.listener' shared service.
     *
     * @return \Sensio\Bundle\FrameworkExtraBundle\EventListener\SecurityListener
     */
    protected function getSensioFrameworkExtra_Security_ListenerService()
    {
        return $this->privates['sensio_framework_extra.security.listener'] = new \Sensio\Bundle\FrameworkExtraBundle\EventListener\SecurityListener(($this->privates['framework_extra_bundle.argument_name_convertor'] ?? $this->getFrameworkExtraBundle_ArgumentNameConvertorService()), new \Sensio\Bundle\FrameworkExtraBundle\Security\ExpressionLanguage(), ($this->privates['security.authentication.trust_resolver'] ?? ($this->privates['security.authentication.trust_resolver'] = new \Symfony\Component\Security\Core\Authentication\AuthenticationTrustResolver(NULL, NULL))), ($this->privates['security.role_hierarchy'] ?? $this->getSecurity_RoleHierarchyService()), ($this->services['security.token_storage'] ?? $this->getSecurity_TokenStorageService()), ($this->services['security.authorization_checker'] ?? $this->getSecurity_AuthorizationCheckerService()), ($this->privates['monolog.logger'] ?? $this->getMonolog_LoggerService()));
    }

    /*
     * Gets the private 'sensio_framework_extra.view.listener' shared service.
     *
     * @return \Sensio\Bundle\FrameworkExtraBundle\EventListener\TemplateListener
     */
    protected function getSensioFrameworkExtra_View_ListenerService()
    {
        $this->privates['sensio_framework_extra.view.listener'] = $instance = new \Sensio\Bundle\FrameworkExtraBundle\EventListener\TemplateListener(new \Sensio\Bundle\FrameworkExtraBundle\Templating\TemplateGuesser(($this->services['kernel'] ?? $this->get('kernel', 1))));

        $instance->setContainer((new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'twig' => ['services', 'twig', 'getTwigService', false],
        ], [
            'twig' => 'Twig\\Environment',
        ]))->withContext('sensio_framework_extra.view.listener', $this));

        return $instance;
    }

    /*
     * Gets the private 'session_listener' shared service.
     *
     * @return \Symfony\Component\HttpKernel\EventListener\SessionListener
     */
    protected function getSessionListenerService()
    {
        return $this->privates['session_listener'] = new \Symfony\Component\HttpKernel\EventListener\SessionListener(new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($this->getService, [
            'initialized_session' => ['services', 'session', NULL, true],
            'session' => ['services', 'session', 'getSessionService.php', true],
        ], [
            'initialized_session' => '?',
            'session' => '?',
        ]));
    }

    /**
     * @return array|bool|float|int|string|\UnitEnum|null
     */
    public function getParameter($name)
    {
        $name = (string) $name;
        if (isset($this->buildParameters[$name])) {
            return $this->buildParameters[$name];
        }

        if (!(isset($this->parameters[$name]) || isset($this->loadedDynamicParameters[$name]) || array_key_exists($name, $this->parameters))) {
            throw new InvalidArgumentException(sprintf('The parameter "%s" must be defined.', $name));
        }
        if (isset($this->loadedDynamicParameters[$name])) {
            return $this->loadedDynamicParameters[$name] ? $this->dynamicParameters[$name] : $this->getDynamicParameter($name);
        }

        return $this->parameters[$name];
    }

    public function hasParameter($name): bool
    {
        $name = (string) $name;
        if (isset($this->buildParameters[$name])) {
            return true;
        }

        return isset($this->parameters[$name]) || isset($this->loadedDynamicParameters[$name]) || array_key_exists($name, $this->parameters);
    }

    public function setParameter($name, $value): void
    {
        throw new LogicException('Impossible to call set() on a frozen ParameterBag.');
    }

    public function getParameterBag(): ParameterBagInterface
    {
        if (null === $this->parameterBag) {
            $parameters = $this->parameters;
            foreach ($this->loadedDynamicParameters as $name => $loaded) {
                $parameters[$name] = $loaded ? $this->dynamicParameters[$name] : $this->getDynamicParameter($name);
            }
            foreach ($this->buildParameters as $name => $value) {
                $parameters[$name] = $value;
            }
            $this->parameterBag = new FrozenParameterBag($parameters);
        }

        return $this->parameterBag;
    }

    private $loadedDynamicParameters = [
        'kernel.cache_dir' => false,
        'session.save_path' => false,
        'validator.mapping.cache.file' => false,
        'serializer.mapping.cache.file' => false,
        'doctrine.orm.proxy_dir' => false,
    ];
    private $dynamicParameters = [];

    private function getDynamicParameter(string $name)
    {
        switch ($name) {
            case 'kernel.cache_dir': $value = $this->targetDir.''; break;
            case 'session.save_path': $value = ($this->targetDir.''.'/sessions'); break;
            case 'validator.mapping.cache.file': $value = ($this->targetDir.''.'/validation.php'); break;
            case 'serializer.mapping.cache.file': $value = ($this->targetDir.''.'/serialization.php'); break;
            case 'doctrine.orm.proxy_dir': $value = ($this->targetDir.''.'/doctrine/orm/Proxies'); break;
            default: throw new InvalidArgumentException(sprintf('The dynamic parameter "%s" must be defined.', $name));
        }
        $this->loadedDynamicParameters[$name] = true;

        return $this->dynamicParameters[$name] = $value;
    }

    protected function getDefaultParameters(): array
    {
        return [
            'kernel.root_dir' => (\dirname(__DIR__, 4).'/app'),
            'kernel.project_dir' => \dirname(__DIR__, 4),
            'kernel.environment' => 'prod',
            'kernel.debug' => false,
            'kernel.name' => 'app',
            'kernel.logs_dir' => (\dirname(__DIR__, 3).'/logs'),
            'kernel.bundles' => [
                'FrameworkBundle' => 'Symfony\\Bundle\\FrameworkBundle\\FrameworkBundle',
                'SecurityBundle' => 'Symfony\\Bundle\\SecurityBundle\\SecurityBundle',
                'TwigBundle' => 'Symfony\\Bundle\\TwigBundle\\TwigBundle',
                'MonologBundle' => 'Symfony\\Bundle\\MonologBundle\\MonologBundle',
                'DoctrineBundle' => 'Doctrine\\Bundle\\DoctrineBundle\\DoctrineBundle',
                'DoctrineMigrationsBundle' => 'Doctrine\\Bundle\\MigrationsBundle\\DoctrineMigrationsBundle',
                'SensioFrameworkExtraBundle' => 'Sensio\\Bundle\\FrameworkExtraBundle\\SensioFrameworkExtraBundle',
                'FOSOAuthServerBundle' => 'FOS\\OAuthServerBundle\\FOSOAuthServerBundle',
                'FOSRestBundle' => 'FOS\\RestBundle\\FOSRestBundle',
                'NelmioCorsBundle' => 'Nelmio\\CorsBundle\\NelmioCorsBundle',
                'SuplaBundle' => 'SuplaBundle\\SuplaBundle',
            ],
            'kernel.bundles_metadata' => [
                'FrameworkBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/FrameworkBundle'),
                    'namespace' => 'Symfony\\Bundle\\FrameworkBundle',
                ],
                'SecurityBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/SecurityBundle'),
                    'namespace' => 'Symfony\\Bundle\\SecurityBundle',
                ],
                'TwigBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/symfony/symfony/src/Symfony/Bundle/TwigBundle'),
                    'namespace' => 'Symfony\\Bundle\\TwigBundle',
                ],
                'MonologBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/symfony/monolog-bundle'),
                    'namespace' => 'Symfony\\Bundle\\MonologBundle',
                ],
                'DoctrineBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/doctrine/doctrine-bundle'),
                    'namespace' => 'Doctrine\\Bundle\\DoctrineBundle',
                ],
                'DoctrineMigrationsBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/doctrine/doctrine-migrations-bundle'),
                    'namespace' => 'Doctrine\\Bundle\\MigrationsBundle',
                ],
                'SensioFrameworkExtraBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/sensio/framework-extra-bundle/src'),
                    'namespace' => 'Sensio\\Bundle\\FrameworkExtraBundle',
                ],
                'FOSOAuthServerBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/oauth-server-bundle'),
                    'namespace' => 'FOS\\OAuthServerBundle',
                ],
                'FOSRestBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/friendsofsymfony/rest-bundle'),
                    'namespace' => 'FOS\\RestBundle',
                ],
                'NelmioCorsBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/vendor/nelmio/cors-bundle'),
                    'namespace' => 'Nelmio\\CorsBundle',
                ],
                'SuplaBundle' => [
                    'path' => (\dirname(__DIR__, 4).'/src/SuplaBundle'),
                    'namespace' => 'SuplaBundle',
                ],
            ],
            'kernel.charset' => 'UTF-8',
            'kernel.container_class' => 'appAppKernelProdContainer',
            'database_driver' => 'pdo_mysql',
            'database_host' => 'supla-db',
            'database_port' => NULL,
            'database_name' => 'supla',
            'database_user' => 'supla',
            'database_password' => 'pass',
            'mailer_dsn' => 'null://null',
            'mailer_from' => NULL,
            'admin_email' => NULL,
            'supla_server' => 'spider-home.local',
            'supla_require_regulations_acceptance' => false,
            'supla_require_cookie_policy_acceptance' => false,
            'brute_force_auth_prevention_enabled' => true,
            'recaptcha_enabled' => false,
            'recaptcha_site_key' => NULL,
            'recaptcha_secret' => NULL,
            'locale' => 'en',
            'secret' => 'CHANGE_SECRET_BEFORE_FIRST_LAUNCH',
            'cors_allow_origin_regex' => [
                0 => 'supla2.+',
                1 => 'localhost.+',
            ],
            'act_as_broker_cloud' => false,
            'fos_oauth_server.security.authentication.provider.class' => 'SuplaBundle\\Auth\\SuplaOAuthProvider',
            'supla_protocol' => 'https',
            'supla_server_socket' => '/supla-server/supla-server-ctrl.sock',
            'supla_url' => 'https://spider-home.local',
            'container.autowiring.strict_mode' => true,
            'event_dispatcher.event_aliases' => [
                'Symfony\\Component\\Console\\Event\\ConsoleCommandEvent' => 'console.command',
                'Symfony\\Component\\Console\\Event\\ConsoleErrorEvent' => 'console.error',
                'Symfony\\Component\\Console\\Event\\ConsoleTerminateEvent' => 'console.terminate',
                'Symfony\\Component\\Form\\Event\\PreSubmitEvent' => 'form.pre_submit',
                'Symfony\\Component\\Form\\Event\\SubmitEvent' => 'form.submit',
                'Symfony\\Component\\Form\\Event\\PostSubmitEvent' => 'form.post_submit',
                'Symfony\\Component\\Form\\Event\\PreSetDataEvent' => 'form.pre_set_data',
                'Symfony\\Component\\Form\\Event\\PostSetDataEvent' => 'form.post_set_data',
                'Symfony\\Component\\HttpKernel\\Event\\ControllerArgumentsEvent' => 'kernel.controller_arguments',
                'Symfony\\Component\\HttpKernel\\Event\\ControllerEvent' => 'kernel.controller',
                'Symfony\\Component\\HttpKernel\\Event\\ResponseEvent' => 'kernel.response',
                'Symfony\\Component\\HttpKernel\\Event\\FinishRequestEvent' => 'kernel.finish_request',
                'Symfony\\Component\\HttpKernel\\Event\\RequestEvent' => 'kernel.request',
                'Symfony\\Component\\HttpKernel\\Event\\ViewEvent' => 'kernel.view',
                'Symfony\\Component\\HttpKernel\\Event\\ExceptionEvent' => 'kernel.exception',
                'Symfony\\Component\\HttpKernel\\Event\\TerminateEvent' => 'kernel.terminate',
                'Symfony\\Component\\Workflow\\Event\\GuardEvent' => 'workflow.guard',
                'Symfony\\Component\\Workflow\\Event\\LeaveEvent' => 'workflow.leave',
                'Symfony\\Component\\Workflow\\Event\\TransitionEvent' => 'workflow.transition',
                'Symfony\\Component\\Workflow\\Event\\EnterEvent' => 'workflow.enter',
                'Symfony\\Component\\Workflow\\Event\\EnteredEvent' => 'workflow.entered',
                'Symfony\\Component\\Workflow\\Event\\CompletedEvent' => 'workflow.completed',
                'Symfony\\Component\\Workflow\\Event\\AnnounceEvent' => 'workflow.announce',
                'Symfony\\Component\\Security\\Core\\Event\\AuthenticationSuccessEvent' => 'security.authentication.success',
                'Symfony\\Component\\Security\\Core\\Event\\AuthenticationFailureEvent' => 'security.authentication.failure',
                'Symfony\\Component\\Security\\Http\\Event\\InteractiveLoginEvent' => 'security.interactive_login',
                'Symfony\\Component\\Security\\Http\\Event\\SwitchUserEvent' => 'security.switch_user',
            ],
            'fragment.renderer.hinclude.global_template' => NULL,
            'fragment.path' => '/_fragment',
            'kernel.secret' => 'CHANGE_SECRET_BEFORE_FIRST_LAUNCH',
            'kernel.http_method_override' => true,
            'kernel.trusted_hosts' => [

            ],
            'kernel.default_locale' => 'en',
            'kernel.error_controller' => 'error_controller',
            'templating.helper.code.file_link_format' => NULL,
            'debug.file_link_format' => NULL,
            'session.metadata.storage_key' => '_sf2_meta',
            'session.storage.options' => [
                'cache_limiter' => '0',
                'cookie_lifetime' => 0,
                'cookie_httponly' => true,
                'gc_probability' => 1,
            ],
            'session.metadata.update_threshold' => 0,
            'form.type_extension.csrf.enabled' => true,
            'form.type_extension.csrf.field_name' => '_token',
            'validator.translation_domain' => 'validators',
            'translator.logging' => false,
            'translator.default_path' => (\dirname(__DIR__, 4).'/translations'),
            'data_collector.templates' => [

            ],
            'debug.error_handler.throw_at' => 0,
            'router.request_context.host' => 'localhost',
            'router.request_context.scheme' => 'http',
            'router.request_context.base_url' => '',
            'router.resource' => (\dirname(__DIR__, 4).'/app/config/routing.yml'),
            'router.cache_class_prefix' => 'appAppKernelProdContainer',
            'request_listener.http_port' => 80,
            'request_listener.https_port' => 443,
            'security.authentication.trust_resolver.anonymous_class' => NULL,
            'security.authentication.trust_resolver.rememberme_class' => NULL,
            'security.role_hierarchy.roles' => [
                'ROLE_ACCESSIDS_RW' => [
                    0 => 'ROLE_ACCESSIDS_R',
                ],
                'ROLE_ACCOUNT_RW' => [
                    0 => 'ROLE_ACCOUNT_R',
                ],
                'ROLE_CHANNELS_RW' => [
                    0 => 'ROLE_CHANNELS_R',
                ],
                'ROLE_CHANNELS_R' => [
                    0 => 'ROLE_CHANNELS_FILES',
                ],
                'ROLE_CHANNELGROUPS_RW' => [
                    0 => 'ROLE_CHANNELGROUPS_R',
                ],
                'ROLE_CLIENTAPPS_RW' => [
                    0 => 'ROLE_CLIENTAPPS_R',
                ],
                'ROLE_IODEVICES_RW' => [
                    0 => 'ROLE_IODEVICES_R',
                ],
                'ROLE_LOCATIONS_RW' => [
                    0 => 'ROLE_LOCATIONS_R',
                ],
                'ROLE_SCHEDULES_RW' => [
                    0 => 'ROLE_SCHEDULES_R',
                ],
                'ROLE_RESTAPI' => [
                    0 => 'ROLE_ACCESSIDS_RW',
                    1 => 'ROLE_ACCOUNT_RW',
                    2 => 'ROLE_CHANNELS_RW',
                    3 => 'ROLE_CHANNELGROUPS_RW',
                    4 => 'ROLE_CLIENTAPPS_RW',
                    5 => 'ROLE_IODEVICES_RW',
                    6 => 'ROLE_LOCATIONS_RW',
                    7 => 'ROLE_SCHEDULES_RW',
                    8 => 'ROLE_CHANNELS_EA',
                    9 => 'ROLE_CHANNELGROUPS_EA',
                ],
            ],
            'security.access.denied_url' => NULL,
            'security.authentication.manager.erase_credentials' => true,
            'security.authentication.session_strategy.strategy' => 'migrate',
            'security.access.always_authenticate_before_granting' => false,
            'security.authentication.hide_user_not_found' => false,
            'twig.exception_listener.controller' => 'twig.controller.exception::showAction',
            'twig.form.resources' => [
                0 => 'form_div_layout.html.twig',
            ],
            'twig.default_path' => (\dirname(__DIR__, 4).'/templates'),
            'monolog.use_microseconds' => true,
            'monolog.swift_mailer.handlers' => [

            ],
            'monolog.handlers_to_channels' => [
                'monolog.handler.supla_cli' => [
                    'type' => 'inclusive',
                    'elements' => [
                        0 => 'supla_cli',
                    ],
                ],
                'monolog.handler.supla_http_client' => [
                    'type' => 'inclusive',
                    'elements' => [
                        0 => 'supla_http_client',
                    ],
                ],
                'monolog.handler.supla_debug' => [
                    'type' => 'inclusive',
                    'elements' => [
                        0 => 'supla_debug',
                    ],
                ],
                'monolog.handler.supla_migrations' => [
                    'type' => 'inclusive',
                    'elements' => [
                        0 => 'supla_migrations',
                    ],
                ],
                'monolog.handler.supla_server' => [
                    'type' => 'inclusive',
                    'elements' => [
                        0 => 'supla_server',
                    ],
                ],
                'monolog.handler.direct_links' => [
                    'type' => 'inclusive',
                    'elements' => [
                        0 => 'supla_direct_links',
                    ],
                ],
                'monolog.handler.autodiscover' => [
                    'type' => 'inclusive',
                    'elements' => [
                        0 => 'supla_autodiscover',
                    ],
                ],
                'monolog.handler.api_rate_limit' => [
                    'type' => 'inclusive',
                    'elements' => [
                        0 => 'supla_api_rate_limit',
                    ],
                ],
                'monolog.handler.main' => [
                    'type' => 'exclusive',
                    'elements' => [
                        0 => 'supla_direct_links',
                        1 => 'supla_server',
                        2 => 'supla_api_rate_limit',
                        3 => 'supla_migrations',
                        4 => 'supla_debug',
                        5 => 'supla_cli',
                    ],
                ],
            ],
            'doctrine.dbal.logger.chain.class' => 'Doctrine\\DBAL\\Logging\\LoggerChain',
            'doctrine.dbal.logger.profiling.class' => 'Doctrine\\DBAL\\Logging\\DebugStack',
            'doctrine.dbal.logger.class' => 'Symfony\\Bridge\\Doctrine\\Logger\\DbalLogger',
            'doctrine.dbal.configuration.class' => 'Doctrine\\DBAL\\Configuration',
            'doctrine.data_collector.class' => 'Doctrine\\Bundle\\DoctrineBundle\\DataCollector\\DoctrineDataCollector',
            'doctrine.dbal.connection.event_manager.class' => 'Symfony\\Bridge\\Doctrine\\ContainerAwareEventManager',
            'doctrine.dbal.connection_factory.class' => 'Doctrine\\Bundle\\DoctrineBundle\\ConnectionFactory',
            'doctrine.dbal.events.mysql_session_init.class' => 'Doctrine\\DBAL\\Event\\Listeners\\MysqlSessionInit',
            'doctrine.dbal.events.oracle_session_init.class' => 'Doctrine\\DBAL\\Event\\Listeners\\OracleSessionInit',
            'doctrine.class' => 'Doctrine\\Bundle\\DoctrineBundle\\Registry',
            'doctrine.entity_managers' => [
                'default' => 'doctrine.orm.default_entity_manager',
                'measurement_logs' => 'doctrine.orm.measurement_logs_entity_manager',
            ],
            'doctrine.default_entity_manager' => 'default',
            'doctrine.dbal.connection_factory.types' => [
                'ipaddress' => [
                    'class' => 'SuplaBundle\\Model\\Doctrine\\IpAddressType',
                ],
                'stringdatetime' => [
                    'class' => 'SuplaBundle\\Model\\Doctrine\\StringDateTime',
                ],
                'tinyint' => [
                    'class' => 'SuplaBundle\\Model\\Doctrine\\TinyintType',
                ],
                'utcdatetime' => [
                    'class' => 'SuplaBundle\\Model\\Doctrine\\UTCDateTimeType',
                ],
            ],
            'doctrine.connections' => [
                'default' => 'doctrine.dbal.default_connection',
                'measurement_logs' => 'doctrine.dbal.measurement_logs_connection',
            ],
            'doctrine.default_connection' => 'default',
            'doctrine.orm.configuration.class' => 'Doctrine\\ORM\\Configuration',
            'doctrine.orm.entity_manager.class' => 'Doctrine\\ORM\\EntityManager',
            'doctrine.orm.manager_configurator.class' => 'Doctrine\\Bundle\\DoctrineBundle\\ManagerConfigurator',
            'doctrine.orm.cache.array.class' => 'Doctrine\\Common\\Cache\\ArrayCache',
            'doctrine.orm.cache.apc.class' => 'Doctrine\\Common\\Cache\\ApcCache',
            'doctrine.orm.cache.memcache.class' => 'Doctrine\\Common\\Cache\\MemcacheCache',
            'doctrine.orm.cache.memcache_host' => 'localhost',
            'doctrine.orm.cache.memcache_port' => 11211,
            'doctrine.orm.cache.memcache_instance.class' => 'Memcache',
            'doctrine.orm.cache.memcached.class' => 'Doctrine\\Common\\Cache\\MemcachedCache',
            'doctrine.orm.cache.memcached_host' => 'localhost',
            'doctrine.orm.cache.memcached_port' => 11211,
            'doctrine.orm.cache.memcached_instance.class' => 'Memcached',
            'doctrine.orm.cache.redis.class' => 'Doctrine\\Common\\Cache\\RedisCache',
            'doctrine.orm.cache.redis_host' => 'localhost',
            'doctrine.orm.cache.redis_port' => 6379,
            'doctrine.orm.cache.redis_instance.class' => 'Redis',
            'doctrine.orm.cache.xcache.class' => 'Doctrine\\Common\\Cache\\XcacheCache',
            'doctrine.orm.cache.wincache.class' => 'Doctrine\\Common\\Cache\\WinCacheCache',
            'doctrine.orm.cache.zenddata.class' => 'Doctrine\\Common\\Cache\\ZendDataCache',
            'doctrine.orm.metadata.driver_chain.class' => 'Doctrine\\Persistence\\Mapping\\Driver\\MappingDriverChain',
            'doctrine.orm.metadata.annotation.class' => 'Doctrine\\ORM\\Mapping\\Driver\\AnnotationDriver',
            'doctrine.orm.metadata.xml.class' => 'Doctrine\\ORM\\Mapping\\Driver\\SimplifiedXmlDriver',
            'doctrine.orm.metadata.yml.class' => 'Doctrine\\ORM\\Mapping\\Driver\\SimplifiedYamlDriver',
            'doctrine.orm.metadata.php.class' => 'Doctrine\\ORM\\Mapping\\Driver\\PHPDriver',
            'doctrine.orm.metadata.staticphp.class' => 'Doctrine\\ORM\\Mapping\\Driver\\StaticPHPDriver',
            'doctrine.orm.metadata.attribute.class' => 'Doctrine\\ORM\\Mapping\\Driver\\AttributeDriver',
            'doctrine.orm.proxy_cache_warmer.class' => 'Symfony\\Bridge\\Doctrine\\CacheWarmer\\ProxyCacheWarmer',
            'form.type_guesser.doctrine.class' => 'Symfony\\Bridge\\Doctrine\\Form\\DoctrineOrmTypeGuesser',
            'doctrine.orm.validator.unique.class' => 'Symfony\\Bridge\\Doctrine\\Validator\\Constraints\\UniqueEntityValidator',
            'doctrine.orm.validator_initializer.class' => 'Symfony\\Bridge\\Doctrine\\Validator\\DoctrineInitializer',
            'doctrine.orm.security.user.provider.class' => 'Symfony\\Bridge\\Doctrine\\Security\\User\\EntityUserProvider',
            'doctrine.orm.listeners.resolve_target_entity.class' => 'Doctrine\\ORM\\Tools\\ResolveTargetEntityListener',
            'doctrine.orm.listeners.attach_entity_listeners.class' => 'Doctrine\\ORM\\Tools\\AttachEntityListenersListener',
            'doctrine.orm.naming_strategy.default.class' => 'Doctrine\\ORM\\Mapping\\DefaultNamingStrategy',
            'doctrine.orm.naming_strategy.underscore.class' => 'Doctrine\\ORM\\Mapping\\UnderscoreNamingStrategy',
            'doctrine.orm.quote_strategy.default.class' => 'Doctrine\\ORM\\Mapping\\DefaultQuoteStrategy',
            'doctrine.orm.quote_strategy.ansi.class' => 'Doctrine\\ORM\\Mapping\\AnsiQuoteStrategy',
            'doctrine.orm.entity_listener_resolver.class' => 'Doctrine\\Bundle\\DoctrineBundle\\Mapping\\ContainerEntityListenerResolver',
            'doctrine.orm.second_level_cache.default_cache_factory.class' => 'Doctrine\\ORM\\Cache\\DefaultCacheFactory',
            'doctrine.orm.second_level_cache.default_region.class' => 'Doctrine\\ORM\\Cache\\Region\\DefaultRegion',
            'doctrine.orm.second_level_cache.filelock_region.class' => 'Doctrine\\ORM\\Cache\\Region\\FileLockRegion',
            'doctrine.orm.second_level_cache.logger_chain.class' => 'Doctrine\\ORM\\Cache\\Logging\\CacheLoggerChain',
            'doctrine.orm.second_level_cache.logger_statistics.class' => 'Doctrine\\ORM\\Cache\\Logging\\StatisticsCacheLogger',
            'doctrine.orm.second_level_cache.cache_configuration.class' => 'Doctrine\\ORM\\Cache\\CacheConfiguration',
            'doctrine.orm.second_level_cache.regions_configuration.class' => 'Doctrine\\ORM\\Cache\\RegionsConfiguration',
            'doctrine.orm.auto_generate_proxy_classes' => false,
            'doctrine.orm.proxy_namespace' => 'Proxies',
            'doctrine.migrations.preferred_em' => NULL,
            'doctrine.migrations.preferred_connection' => NULL,
            'fos_oauth_server.server.class' => 'OAuth2\\OAuth2',
            'fos_oauth_server.security.authentication.listener.class' => 'FOS\\OAuthServerBundle\\Security\\Firewall\\OAuthListener',
            'fos_oauth_server.security.entry_point.class' => 'FOS\\OAuthServerBundle\\Security\\EntryPoint\\OAuthEntryPoint',
            'fos_oauth_server.server.options' => [
                'access_token_lifetime' => 300,
                'refresh_token_lifetime' => 500,
            ],
            'fos_oauth_server.model_manager_name' => NULL,
            'fos_oauth_server.model.client.class' => 'SuplaBundle\\Entity\\Main\\OAuth\\ApiClient',
            'fos_oauth_server.model.access_token.class' => 'SuplaBundle\\Entity\\Main\\OAuth\\AccessToken',
            'fos_oauth_server.model.refresh_token.class' => 'SuplaBundle\\Entity\\Main\\OAuth\\RefreshToken',
            'fos_oauth_server.model.auth_code.class' => 'SuplaBundle\\Entity\\Main\\OAuth\\AuthCode',
            'fos_oauth_server.authorize.form.type' => 'FOS\\OAuthServerBundle\\Form\\Type\\AuthorizeFormType',
            'fos_oauth_server.authorize.form.name' => 'fos_oauth_server_authorize_form',
            'fos_oauth_server.authorize.form.validation_groups' => [
                0 => 'Authorize',
                1 => 'Default',
            ],
            'nelmio_cors.map' => [
                '^/api/' => [
                    'origin_regex' => true,
                    'allow_origin' => [
                        0 => 'supla2.+',
                        1 => 'localhost.+',
                    ],
                    'allow_headers' => true,
                    'allow_methods' => [
                        0 => 'POST',
                        1 => 'PUT',
                        2 => 'PATCH',
                        3 => 'HEAD',
                        4 => 'GET',
                        5 => 'DELETE',
                    ],
                    'expose_headers' => [
                        0 => 'X-Total-Count',
                        1 => 'X-Count',
                        2 => 'X-Min-Timestamp',
                        3 => 'X-Max-Timestamp',
                        4 => 'SUPLA-MQTT-Password',
                    ],
                    'max_age' => 3600,
                ],
            ],
            'nelmio_cors.defaults' => [
                'allow_origin' => [

                ],
                'allow_credentials' => false,
                'allow_headers' => [

                ],
                'expose_headers' => [

                ],
                'allow_methods' => [

                ],
                'max_age' => 0,
                'hosts' => [

                ],
                'origin_regex' => false,
                'forced_allow_origin_value' => NULL,
            ],
            'nelmio_cors.cors_listener.class' => 'Nelmio\\CorsBundle\\EventListener\\CorsListener',
            'nelmio_cors.options_resolver.class' => 'Nelmio\\CorsBundle\\Options\\Resolver',
            'nelmio_cors.options_provider.config.class' => 'Nelmio\\CorsBundle\\Options\\ConfigProvider',
            'supla.version' => '25.02',
            'supla.version_full' => '25.02',
            'supla.maintenance_mode' => false,
            'supla.autodiscover_url' => 'https://autodiscover.supla.org',
            'supla.accounts_registration_enabled' => true,
            'supla.clients_registration.registration_active_time.initial' => 604800,
            'supla.clients_registration.registration_active_time.manual' => 86400,
            'supla.io_devices_registration.registration_active_time.initial' => 604800,
            'supla.io_devices_registration.registration_active_time.manual' => 86400,
            'supla.brute_force_auth_prevention.enabled' => true,
            'supla.brute_force_auth_prevention.max_failed_attempts' => 3,
            'supla.brute_force_auth_prevention.block_time_seconds' => 1200,
            'supla.maintenance.delete_non_confirmed_users_older_than_hours' => 24,
            'supla.maintenance.delete_audit_entries_older_than_days' => 60,
            'supla.maintenance.delete_audit_entries_older_than_days_custom' => [
                'DIRECT_LINK_EXECUTION' => 2,
            ],
            'supla.oauth.tokens_lifetime' => [
                1 => [
                    'access' => 1200,
                    'refresh' => 5184000,
                ],
                2 => [
                    'access' => 3600,
                    'refresh' => 5184000,
                ],
                3 => [
                    'access' => 3600,
                    'refresh' => 5184000,
                ],
                4 => [
                    'access' => 3600,
                    'refresh' => 5184000,
                ],
                5 => [
                    'access' => 3600,
                    'refresh' => 5184000,
                ],
            ],
            'supla.available_languages' => [
                0 => 'ar',
                1 => 'cs',
                2 => 'de',
                3 => 'el',
                4 => 'en',
                5 => 'es',
                6 => 'fr',
                7 => 'hu',
                8 => 'it',
                9 => 'lt',
                10 => 'nb',
                11 => 'nl',
                12 => 'pl',
                13 => 'pt',
                14 => 'ro',
                15 => 'ru',
                16 => 'sk',
                17 => 'sl',
                18 => 'uk',
                19 => 'vi',
            ],
            'supla.api_rate_limit.enabled' => true,
            'supla.api_rate_limit.blocking' => false,
            'supla.api_rate_limit.global_limit' => '320/60',
            'supla.api_rate_limit.user_default_limit' => '1000/3600',
            'supla.state_webhooks.only_for_public_apps' => false,
            'supla.mqtt_broker.enabled' => false,
            'supla.mqtt_broker.host' => NULL,
            'supla.mqtt_broker.protocol' => 'mqtt',
            'supla.mqtt_broker.port' => 8883,
            'supla.mqtt_broker.tls' => true,
            'supla.mqtt_broker.integrated_auth' => false,
            'supla.mqtt_broker.username' => '',
            'supla.mqtt_broker.password' => '',
            'supla.measurement_logs_retention' => [
                'em_voltage_aberrations' => 1000,
                'em_voltage' => 1000,
                'em_current' => 1000,
                'em_power_active' => 1000,
            ],
            'supla.ocr.enabled' => false,
            'supla.ocr.url' => 'ocr.supla.org',
            'console.command.ids' => [
                0 => 'console.command.public_alias.SuplaBundle\\Command\\CheckDbConnectionCommand',
                1 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\ClearObsoleteAuditEntriesCommand',
                2 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\ClearPassedRegistrationDatesCommand',
                3 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteBrokerCloudsCacheCommand',
                4 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteNotConfirmedUsersCommand',
                5 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteObsoleteOauthTokensCommand',
                6 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteOldMeasurementLogsCommand',
                7 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DeleteOrphanedMeasurementLogsCommand',
                8 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DisableBrokenSchedulesCommand',
                9 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DisableDemoClientAppsCommand',
                10 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\DispatchCyclicTasksCommand',
                11 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\GenerateSchedulesExecutionsCommand',
                12 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\ResendActivationEmailsCommand',
                13 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\SendSuplaServerMessagesCommand',
                14 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\SynchronizeEspUpdatesCommand',
                15 => 'console.command.public_alias.SuplaBundle\\Command\\Cyclic\\SynchronizeOcrAuthKeysCommand',
                16 => 'console.command.public_alias.SuplaBundle\\Command\\Debug\\DebugAutodiscoverCommand',
                17 => 'console.command.public_alias.SuplaBundle\\Command\\Debug\\DebugBrokerCommunicationCommand',
                18 => 'console.command.public_alias.SuplaBundle\\Command\\Initialization\\CreateSqlProceduresAndViewsInitializationCommand',
                19 => 'console.command.public_alias.SuplaBundle\\Command\\Initialization\\InitializeCommand',
                20 => 'console.command.public_alias.SuplaBundle\\Command\\Initialization\\MoveDependentChannelsToTheSameLocationCommand',
                21 => 'console.command.public_alias.SuplaBundle\\Command\\Initialization\\OAuthCreateWebappClientInitializationCommand',
                22 => 'console.command.public_alias.SuplaBundle\\Command\\Initialization\\UpdateChannelConfigsInitializationCommand',
                23 => 'console.command.public_alias.SuplaBundle\\Command\\OAuthCreateClientCommand',
                24 => 'console.command.public_alias.SuplaBundle\\Command\\RegisterTargetCloudCommand',
                25 => 'console.command.public_alias.SuplaBundle\\Command\\SetAutodiscoverIpsCommand',
                26 => 'console.command.public_alias.SuplaBundle\\Command\\User\\ApiInfoCommand',
                27 => 'console.command.public_alias.SuplaBundle\\Command\\User\\ChangeUserLimitsCommand',
                28 => 'console.command.public_alias.SuplaBundle\\Command\\User\\CreateConfirmedUserCommand',
                29 => 'console.command.public_alias.SuplaBundle\\Command\\User\\DeleteUserCommand',
                30 => 'console.command.public_alias.SuplaBundle\\Command\\User\\SynchronizeUsersWithAutodiscoverCommand',
                31 => 'console.command.public_alias.SuplaBundle\\Command\\User\\UserInfoCommand',
                32 => 'console.command.public_alias.SuplaBundle\\Command\\User\\UserWebhookCommand',
            ],
        ];
    }

    protected function throw($message)
    {
        throw new RuntimeException($message);
    }
}
