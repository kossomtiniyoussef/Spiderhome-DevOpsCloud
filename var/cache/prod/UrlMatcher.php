<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/oauth-authorize' => [[['_route' => '_oauth_login', '_controller' => 'SuplaBundle\\Controller\\OAuth\\AuthorizeOAuthController::oAuthLoginAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/oauth/v2/auth_login' => [[['_route' => '_oauth_login_check', '_controller' => 'SuplaBundle\\Controller\\OAuth\\AuthorizeOAuthController::oAuthLoginAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/oauth/v2/broker_login' => [[['_route' => '_oauth_broker_check', '_controller' => 'SuplaBundle\\Controller\\OAuth\\AuthorizeOAuthController::oAuthLoginAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/register-target-cloud' => [[['_route' => 'supla_oauth_authorizeoauth_registertargetcloud', '_controller' => 'SuplaBundle\\Controller\\OAuth\\AuthorizeOAuthController::registerTargetCloudAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/remove-target-cloud' => [[['_route' => 'supla_oauth_authorizeoauth_issueremovaltokenfortargetcloud', '_controller' => 'SuplaBundle\\Controller\\OAuth\\AuthorizeOAuthController::issueRemovalTokenForTargetCloudAction'], null, ['POST' => 0], null, false, false, null]],
        '/oauth/v2/auth' => [[['_route' => 'fos_oauth_server_authorize', '_controller' => 'SuplaBundle\\Controller\\OAuth\\BrokerAuthorizeController::authorizeAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/oauth/v2/token' => [[['_route' => 'fos_oauth_server_token', '_controller' => 'SuplaBundle\\Controller\\OAuth\\BrokerTokenController::tokenAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/api/oauth/v2/token' => [[['_route' => 'supla_oauth_brokertoken_token_1', '_controller' => 'SuplaBundle\\Controller\\OAuth\\BrokerTokenController::tokenAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/auth/create' => [[['_route' => '_auth_create', '_controller' => 'SuplaBundle\\Controller\\DefaultController::createAction'], null, null, null, false, false, null]],
        '/account/create' => [[['_route' => '_account_create', '_controller' => 'SuplaBundle\\Controller\\DefaultController::createAction'], null, null, null, false, false, null]],
        '/api-docs/docs.html' => [[['_route' => 'supla_default_apidocs', '_controller' => 'SuplaBundle\\Controller\\DefaultController::apiDocsAction'], null, ['GET' => 0], null, false, false, null]],
        '/api-docs/supla-api-docs.yaml' => [[['_route' => 'supla_default_getapidocsschema', '_controller' => 'SuplaBundle\\Controller\\DefaultController::getApiDocsSchemaAction'], null, ['GET' => 0], null, false, false, null]],
        '/api-docs/supla-api-docs-v3.yaml' => [[['_route' => 'supla_default_getapidocsschemaactionv24', '_controller' => 'SuplaBundle\\Controller\\DefaultController::getApiDocsSchemaActionV24'], null, ['GET' => 0], null, false, false, null]],
        '/api-docs/oauth2-redirect.html' => [[['_route' => 'supla_default_apidocsoauth2redirect', '_controller' => 'SuplaBundle\\Controller\\DefaultController::apiDocsOAuth2RedirectAction'], null, ['GET' => 0], null, false, false, null]],
        '/' => [[['_route' => '_homepage', '_controller' => 'SuplaBundle\\Controller\\DefaultController::spaBoilerplateAction'], null, null, null, false, false, null]],
        '/register' => [[['_route' => '_register', '_controller' => 'SuplaBundle\\Controller\\DefaultController::spaBoilerplateAction'], null, null, null, false, false, null]],
        '/auth/login' => [[['_route' => '_obsolete_login', '_controller' => 'SuplaBundle\\Controller\\DefaultController::spaBoilerplateAction'], null, null, null, false, false, null]],
        '/api/accessids' => [
            [['_route' => 'api_default_supla_api_accessid_getaccessids', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::getAccessidsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_accessid_postaccessid', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::postAccessidAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/channels' => [[['_route' => 'api_default_channels_list', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::getChannelsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/channels/states' => [[['_route' => 'api_default_supla_api_channel_getchannelsstate', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::getChannelsStateAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/channel-groups' => [
            [['_route' => 'api_default_channelGroups_list', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::getChannelGroupsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_channelgroup_postchannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::postChannelGroupAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/client-apps' => [[['_route' => 'api_default_supla_api_clientapp_getclientapps', '_controller' => 'SuplaBundle\\Controller\\Api\\ClientAppController::getClientAppsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/direct-links' => [
            [['_route' => 'api_default_supla_api_directlink_getdirectlinks', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getDirectLinksAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_directlink_postdirectlink', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::postDirectLinkAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/enum/functions' => [[['_route' => 'api_default_supla_api_enum_getfunctions', '_controller' => 'SuplaBundle\\Controller\\Api\\EnumController::getFunctionsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/enum/actions' => [[['_route' => 'api_default_supla_api_enum_getactions', '_controller' => 'SuplaBundle\\Controller\\Api\\EnumController::getActionsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/enum/channel-types' => [[['_route' => 'api_default_supla_api_enum_getchanneltypes', '_controller' => 'SuplaBundle\\Controller\\Api\\EnumController::getChannelTypesAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/iodevices' => [[['_route' => 'api_default_supla_api_iodevice_getiodevices', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::getIodevicesAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/subdevices' => [[['_route' => 'api_default_supla_api_iodevice_getsubdevices', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::getSubdevicesAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/integrations/amazon-alexa' => [[['_route' => 'api_default_supla_api_integrations_putamazonalexa', '_controller' => 'SuplaBundle\\Controller\\Api\\IntegrationsController::putAmazonAlexaAction', '_format' => 'json'], null, ['PUT' => 0], null, false, false, null]],
        '/api/integrations/google-home' => [[['_route' => 'api_default_supla_api_integrations_putgooglehome', '_controller' => 'SuplaBundle\\Controller\\Api\\IntegrationsController::putGoogleHomeAction', '_format' => 'json'], null, ['PUT' => 0], null, false, false, null]],
        '/api/locations' => [
            [['_route' => 'api_default_supla_api_location_getlocations', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::getLocationsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_location_postlocation', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::postLocationAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/integrations/mqtt-credentials' => [[['_route' => 'api_default_supla_api_mqttsettings_postmqttbrokercredentials', '_controller' => 'SuplaBundle\\Controller\\Api\\MqttSettingsController::postMqttBrokerCredentialsAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/settings/mqtt-broker' => [[['_route' => 'api_default_supla_api_mqttsettings_getmqttbrokersettings', '_controller' => 'SuplaBundle\\Controller\\Api\\MqttSettingsController::getMqttBrokerSettingsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/notifications' => [[['_route' => 'api_default_supla_api_notification_sendnotification', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::sendNotificationAction', '_format' => 'json'], null, ['PATCH' => 0], null, false, false, null]],
        '/api/oauth-clients' => [
            [['_route' => 'api_default_supla_api_oauth_getoauthclients', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getOAuthClientsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_oauth_postoauthclients', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::postOAuthClientsAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/oauth-authorized-clients' => [[['_route' => 'api_default_supla_api_oauth_getauthorizedclients', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getAuthorizedClientsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/oauth-personal-tokens' => [
            [['_route' => 'api_default_supla_api_oauth_getpersonaltokens', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getPersonalTokensAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_oauth_postpersonaltokens', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::postPersonalTokensAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/logout' => [[['_route' => 'api_default_supla_api_oauth_logout', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::logoutAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/public-oauth-apps' => [[['_route' => 'api_default_supla_api_oauth_getpublicoauthapps', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getPublicOAuthAppsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/access-tokens' => [[['_route' => 'api_default_supla_api_oauth_getaccesstokens', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getAccessTokensAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/reactions' => [[['_route' => 'api_default_supla_api_reaction_getreactions', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::getReactionsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/scenes' => [
            [['_route' => 'api_default_scenes_list', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getScenesAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_scenes_postscene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::postSceneAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/schedules' => [
            [['_route' => 'api_default_supla_api_schedule_getschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getSchedulesAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_schedule_postschedule', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::postScheduleAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_schedule_patchschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::patchSchedulesAction', '_format' => 'json'], null, ['PATCH' => 0], null, false, false, null],
        ],
        '/api/server-info' => [[['_route' => 'api_default_supla_api_server_getserverinfo', '_controller' => 'SuplaBundle\\Controller\\Api\\ServerController::getServerInfoAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/server-status' => [[['_route' => 'api_default_supla_api_server_getserverstatus', '_controller' => 'SuplaBundle\\Controller\\Api\\ServerController::getServerStatusAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/integrations/state-webhook' => [
            [['_route' => 'api_default_supla_api_statewebhook_updatestatewebhook', '_controller' => 'SuplaBundle\\Controller\\Api\\StateWebhookController::updateStateWebhookAction', '_format' => 'json'], null, ['PUT' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_statewebhook_deletestatewebhook', '_controller' => 'SuplaBundle\\Controller\\Api\\StateWebhookController::deleteStateWebhookAction', '_format' => 'json'], null, ['DELETE' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_statewebhook_getstatewebhook', '_controller' => 'SuplaBundle\\Controller\\Api\\StateWebhookController::getStateWebhookAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/webapp-auth' => [[['_route' => 'api_default_supla_api_token_webappauth', '_controller' => 'SuplaBundle\\Controller\\Api\\TokenController::webappAuthAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/webapp-tokens' => [[['_route' => 'api_default_supla_api_token_issuetokenforwebapp', '_controller' => 'SuplaBundle\\Controller\\Api\\TokenController::issueTokenForWebappAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/token-info' => [[['_route' => 'api_default_supla_api_token_tokeninfo', '_controller' => 'SuplaBundle\\Controller\\Api\\TokenController::tokenInfoAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/user-info' => [[['_route' => 'api_default_supla_api_user_getuser', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::getUserAction', '_format' => 'json'], null, ['PATCH' => 0], null, false, false, null]],
        '/api/users/current' => [
            [['_route' => 'api_default_supla_api_user_currentuser', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::currentUserAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_user_patchuserscurrent', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::patchUsersCurrentAction', '_format' => 'json'], null, ['PATCH' => 0], null, false, false, null],
        ],
        '/api/users/current/audit' => [[['_route' => 'api_default_supla_api_user_getuserscurrentaudit', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::getUsersCurrentAuditAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/register-account' => [[['_route' => 'api_default_supla_api_user_routeaccountcreate', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::routeAccountCreateAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/register' => [[['_route' => 'api_default_supla_api_user_accountcreate', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::accountCreateAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/register-resend' => [
            [['_route' => 'api_default_resend_activation_email_post', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::resendActivationEmailAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_default_resend_activation_email_patch', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::resendActivationEmailAction', '_format' => 'json'], null, ['PATCH' => 0], null, false, false, null],
        ],
        '/api/account-deletion' => [
            [['_route' => 'api_default_supla_api_user_requestuserdeletion', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::requestUserDeletionAction', '_format' => 'json'], null, ['PUT' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_user_confirmdeletingaccount', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::confirmDeletingAccountAction', '_format' => 'json'], null, ['PATCH' => 0], null, false, false, null],
        ],
        '/api/forgotten-password' => [
            [['_route' => 'api_default_forgot_passwd_post', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::forgotPasswordAction', '_format' => 'json'], null, ['PATCH' => 0], null, false, false, null],
            [['_route' => 'api_default_forgot_passwd_patch', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::forgotPasswordAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/user-icons' => [
            [['_route' => 'api_default_supla_api_usericon_posticon', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::postIconAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_default_user_icons_list', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::getUserIconsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/user-icons.base64' => [[['_route' => 'api_default_supla_api_usericon_posticonbase64', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::postIconBase64Action', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/a(?'
                    .'|pi/(?'
                        .'|remove\\-target\\-cloud/([^/]++)/([^/]++)(*:57)'
                        .'|([^/]++)/oauth/v2/token(*:87)'
                    .')'
                    .'|ccount/create_here(?:/([^/]++))?(*:127)'
                .')'
                .'|/((?!api|oauth/|direct/).*)?(*:164)'
                .'|/direct/([^/]++)(?'
                    .'|/([^/]++)(?'
                        .'|(*:203)'
                        .'|/([^/]++)(*:220)'
                    .')'
                    .'|(*:229)'
                .')'
                .'|/api/(?'
                    .'|([^/]++)/(?'
                        .'|acc(?'
                            .'|ess(?'
                                .'|ids(?'
                                    .'|(*:276)'
                                    .'|/([^/]++)(?'
                                        .'|(*:296)'
                                    .')'
                                    .'|(*:305)'
                                .')'
                                .'|\\-tokens(?'
                                    .'|/([^/]++)(*:334)'
                                    .'|(*:342)'
                                .')'
                            .')'
                            .'|ount\\-deletion(?'
                                .'|/([^/]++)(*:378)'
                                .'|(*:386)'
                            .')'
                        .')'
                        .'|c(?'
                            .'|hannel(?'
                                .'|s(?'
                                    .'|(*:413)'
                                    .'|/(?'
                                        .'|states(*:431)'
                                        .'|([^/]++)(?'
                                            .'|(*:450)'
                                            .'|/settings(*:467)'
                                            .'|(*:475)'
                                        .')'
                                        .'|(\\d+)/subdevice(*:499)'
                                        .'|([^/]++)/(?'
                                            .'|channel\\-groups(*:534)'
                                            .'|temperature\\-(?'
                                                .'|log\\-(?'
                                                    .'|count(*:571)'
                                                    .'|items(*:584)'
                                                .')'
                                                .'|and\\-humidity\\-(?'
                                                    .'|count(*:616)'
                                                    .'|items(*:629)'
                                                .')'
                                            .')'
                                            .'|measurement\\-logs(?'
                                                .'|(*:659)'
                                                .'|\\-csv(*:672)'
                                            .')'
                                            .'|direct\\-links(*:694)'
                                            .'|notifications(*:715)'
                                            .'|reactions(?'
                                                .'|(*:735)'
                                                .'|/([^/]++)(?'
                                                    .'|(*:755)'
                                                .')'
                                                .'|(*:764)'
                                            .')'
                                            .'|sc(?'
                                                .'|enes(*:782)'
                                                .'|hedules(*:797)'
                                            .')'
                                        .')'
                                    .')'
                                .')'
                                .'|\\-groups(?'
                                    .'|(*:820)'
                                    .'|/([^/]++)(?'
                                        .'|(*:840)'
                                        .'|/(?'
                                            .'|direct\\-links(*:865)'
                                            .'|sc(?'
                                                .'|enes(*:882)'
                                                .'|hedules(*:897)'
                                            .')'
                                        .')'
                                    .')'
                                    .'|(*:908)'
                                .')'
                            .')'
                            .'|lient\\-apps(?'
                                .'|(*:932)'
                                .'|/([^/]++)(?'
                                    .'|(*:952)'
                                .')'
                            .')'
                            .'|onfirm(?'
                                .'|\\-device\\-unlock/([^/]++)(*:996)'
                                .'|/([^/]++)(*:1013)'
                            .')'
                        .')'
                        .'|i(?'
                            .'|odevices(?'
                                .'|/(?'
                                    .'|([^/]++)/channels(*:1060)'
                                    .'|(\\d+)(*:1074)'
                                    .'|([^/]++)(?'
                                        .'|(*:1094)'
                                        .'|(*:1103)'
                                    .')'
                                    .'|(\\d+)(*:1118)'
                                    .'|([^/]++)(?'
                                        .'|(*:1138)'
                                        .'|/notifications(*:1161)'
                                    .')'
                                .')'
                                .'|(*:1172)'
                            .')'
                            .'|ntegrations/(?'
                                .'|amazon\\-alexa(*:1210)'
                                .'|google\\-home(*:1231)'
                                .'|ocr/([^/]++)/images(?'
                                    .'|/latest(*:1269)'
                                    .'|(*:1278)'
                                .')'
                                .'|mqtt\\-credentials(*:1305)'
                                .'|state\\-webhook(?'
                                    .'|(*:1331)'
                                .')'
                            .')'
                        .')'
                        .'|direct\\-links(?'
                            .'|(*:1359)'
                            .'|/([^/]++)(?'
                                .'|(*:1380)'
                                .'|/audit(*:1395)'
                            .')'
                            .'|(*:1405)'
                        .')'
                        .'|s(?'
                            .'|c(?'
                                .'|enes(?'
                                    .'|/([^/]++)(?'
                                        .'|/(?'
                                            .'|direct\\-links(*:1459)'
                                            .'|sc(?'
                                                .'|enes(*:1477)'
                                                .'|hedules(*:1493)'
                                            .')'
                                        .')'
                                        .'|(*:1504)'
                                    .')'
                                    .'|(*:1514)'
                                .')'
                                .'|hedules(?'
                                    .'|(*:1534)'
                                    .'|/(?'
                                        .'|([^/]++)(?'
                                            .'|(*:1558)'
                                        .')'
                                        .'|next\\-(?'
                                            .'|run\\-dates(*:1587)'
                                            .'|schedule\\-executions(*:1616)'
                                        .')'
                                    .')'
                                    .'|(*:1627)'
                                .')'
                            .')'
                            .'|ubdevices(*:1647)'
                            .'|e(?'
                                .'|ttings/mqtt\\-broker(*:1679)'
                                .'|rver\\-(?'
                                    .'|info(*:1701)'
                                    .'|status(*:1716)'
                                .')'
                            .')'
                        .')'
                        .'|enum/(?'
                            .'|functions(*:1745)'
                            .'|actions(*:1761)'
                            .'|channel\\-types(*:1784)'
                        .')'
                        .'|lo(?'
                            .'|cations(?'
                                .'|(*:1809)'
                                .'|/([^/]++)(?'
                                    .'|(*:1830)'
                                .')'
                            .')'
                            .'|gout(*:1845)'
                        .')'
                        .'|notifications(?'
                            .'|/([^/]++)(?'
                                .'|(*:1883)'
                            .')'
                            .'|(*:1893)'
                        .')'
                        .'|oauth\\-(?'
                            .'|clients(?'
                                .'|(*:1923)'
                                .'|/([^/]++)(?'
                                    .'|(*:1944)'
                                .')'
                                .'|(*:1954)'
                            .')'
                            .'|authorized\\-clients(?'
                                .'|(*:1986)'
                                .'|/([^/]++)(*:2004)'
                            .')'
                            .'|personal\\-tokens(?'
                                .'|(*:2033)'
                                .'|/([^/]++)(*:2051)'
                            .')'
                        .')'
                        .'|public\\-oauth\\-apps(*:2081)'
                        .'|re(?'
                            .'|actions(*:2102)'
                            .'|gister(?'
                                .'|\\-(?'
                                    .'|account(*:2132)'
                                    .'|resend(?'
                                        .'|(*:2150)'
                                    .')'
                                .')'
                                .'|(*:2161)'
                            .')'
                        .')'
                        .'|webapp\\-(?'
                            .'|auth(*:2187)'
                            .'|tokens(*:2202)'
                        .')'
                        .'|token\\-info(*:2223)'
                        .'|user(?'
                            .'|\\-i(?'
                                .'|nfo(*:2248)'
                                .'|cons(?'
                                    .'|(*:2264)'
                                    .'|\\.base64(*:2281)'
                                    .'|(*:2290)'
                                    .'|/([^/]++)(?'
                                        .'|(*:2311)'
                                        .'|/([^/]++)(*:2329)'
                                        .'|(*:2338)'
                                    .')'
                                .')'
                            .')'
                            .'|s/current(?'
                                .'|(*:2362)'
                                .'|/audit(*:2377)'
                            .')'
                        .')'
                        .'|forgotten\\-password(?'
                            .'|(*:2410)'
                            .'|(?:/([^/]++))?(?'
                                .'|(*:2436)'
                            .')'
                        .')'
                    .')'
                    .'|acc(?'
                        .'|ess(?'
                            .'|ids/([^/]++)(?'
                                .'|(*:2475)'
                            .')'
                            .'|\\-tokens/([^/]++)(*:2502)'
                        .')'
                        .'|ount\\-deletion/([^/]++)(*:2535)'
                    .')'
                    .'|c(?'
                        .'|hannel(?'
                            .'|s/(?'
                                .'|([^/]++)(?'
                                    .'|(*:2574)'
                                    .'|/settings(*:2592)'
                                    .'|(*:2601)'
                                .')'
                                .'|(\\d+)/subdevice(*:2626)'
                                .'|([^/]++)/(?'
                                    .'|channel\\-groups(*:2662)'
                                    .'|temperature\\-(?'
                                        .'|log\\-(?'
                                            .'|count(*:2700)'
                                            .'|items(*:2714)'
                                        .')'
                                        .'|and\\-humidity\\-(?'
                                            .'|count(*:2747)'
                                            .'|items(*:2761)'
                                        .')'
                                    .')'
                                    .'|measurement\\-logs(?'
                                        .'|(*:2792)'
                                        .'|\\-csv(*:2806)'
                                    .')'
                                    .'|direct\\-links(*:2829)'
                                    .'|notifications(*:2851)'
                                    .'|reactions(?'
                                        .'|(*:2872)'
                                        .'|/([^/]++)(?'
                                            .'|(*:2893)'
                                        .')'
                                        .'|(*:2903)'
                                    .')'
                                    .'|sc(?'
                                        .'|enes(*:2922)'
                                        .'|hedules(*:2938)'
                                    .')'
                                .')'
                            .')'
                            .'|\\-groups/([^/]++)(?'
                                .'|(*:2970)'
                                .'|/(?'
                                    .'|direct\\-links(*:2996)'
                                    .'|sc(?'
                                        .'|enes(*:3014)'
                                        .'|hedules(*:3030)'
                                    .')'
                                .')'
                            .')'
                        .')'
                        .'|lient\\-apps/([^/]++)(?'
                            .'|(*:3066)'
                        .')'
                        .'|onfirm(?'
                            .'|\\-device\\-unlock/([^/]++)(*:3110)'
                            .'|/([^/]++)(*:3128)'
                        .')'
                    .')'
                    .'|i(?'
                        .'|odevices/(?'
                            .'|([^/]++)/channels(*:3172)'
                            .'|(\\d+)(*:3186)'
                            .'|([^/]++)(?'
                                .'|(*:3206)'
                                .'|(*:3215)'
                            .')'
                            .'|(\\d+)(*:3230)'
                            .'|([^/]++)(?'
                                .'|(*:3250)'
                                .'|/notifications(*:3273)'
                            .')'
                        .')'
                        .'|ntegrations/ocr/([^/]++)/images(?'
                            .'|/latest(*:3325)'
                            .'|(*:3334)'
                        .')'
                    .')'
                    .'|sc(?'
                        .'|enes/([^/]++)(?'
                            .'|/(?'
                                .'|direct\\-links(*:3383)'
                                .'|sc(?'
                                    .'|enes(*:3401)'
                                    .'|hedules(*:3417)'
                                .')'
                            .')'
                            .'|(*:3428)'
                        .')'
                        .'|hedules/(?'
                            .'|([^/]++)(?'
                                .'|(*:3460)'
                            .')'
                            .'|next\\-(?'
                                .'|run\\-dates(*:3489)'
                                .'|schedule\\-executions(*:3518)'
                            .')'
                        .')'
                    .')'
                    .'|direct\\-links/([^/]++)(?'
                        .'|(*:3555)'
                        .'|/audit(*:3570)'
                    .')'
                    .'|locations/([^/]++)(?'
                        .'|(*:3601)'
                    .')'
                    .'|notifications/([^/]++)(?'
                        .'|(*:3636)'
                    .')'
                    .'|oauth\\-(?'
                        .'|clients/([^/]++)(?'
                            .'|(*:3675)'
                        .')'
                        .'|authorized\\-clients/([^/]++)(*:3713)'
                        .'|personal\\-tokens/([^/]++)(*:3747)'
                    .')'
                    .'|forgotten\\-password(?:/([^/]++))?(?'
                        .'|(*:3793)'
                    .')'
                    .'|user\\-icons/([^/]++)(?'
                        .'|(*:3826)'
                        .'|/([^/]++)(*:3844)'
                        .'|(*:3853)'
                    .')'
                .')'
            .')/?$}sD',
    ],
    [ // $dynamicRoutes
        57 => [[['_route' => 'supla_oauth_authorizeoauth_removetargetcloud', '_controller' => 'SuplaBundle\\Controller\\OAuth\\AuthorizeOAuthController::removeTargetCloudAction'], ['targetCloudId', 'token'], ['DELETE' => 0], null, false, true, null]],
        87 => [[['_route' => 'supla_oauth_brokertoken_token', '_controller' => 'SuplaBundle\\Controller\\OAuth\\BrokerTokenController::tokenAction'], ['version'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        127 => [[['_route' => '_account_create_here', 'locale' => null, '_controller' => 'SuplaBundle\\Controller\\DefaultController::createAction'], ['locale'], null, null, false, true, null]],
        164 => [[['_route' => 'supla_default_spaboilerplate', 'suffix' => null, '_controller' => 'SuplaBundle\\Controller\\DefaultController::spaBoilerplateAction'], ['suffix'], ['GET' => 0], null, false, true, null]],
        203 => [[['_route' => 'supla_executedirectlink_directlinkoptions', '_controller' => 'SuplaBundle\\Controller\\ExecuteDirectLinkController::directLinkOptionsAction'], ['directLinkId', 'slug'], ['GET' => 0], null, false, true, null]],
        220 => [[['_route' => 'supla_executedirectlink_executedirectlink_1', '_controller' => 'SuplaBundle\\Controller\\ExecuteDirectLinkController::executeDirectLinkAction'], ['directLinkId', 'slug', 'action'], ['GET' => 0, 'PATCH' => 1], null, false, true, null]],
        229 => [[['_route' => 'supla_executedirectlink_executedirectlink', '_controller' => 'SuplaBundle\\Controller\\ExecuteDirectLinkController::executeDirectLinkAction'], ['directLinkId'], ['PATCH' => 0], null, false, true, null]],
        276 => [[['_route' => 'api_supla_api_accessid_getaccessids', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::getAccessidsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        296 => [
            [['_route' => 'api_supla_api_accessid_getaccessid', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::getAccessidAction', '_format' => 'json'], ['version', 'accessId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_accessid_deleteaccessid', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::deleteAccessidAction', '_format' => 'json'], ['version', 'accessId'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_accessid_putaccessid', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::putAccessidAction', '_format' => 'json'], ['version', 'accessId'], ['PUT' => 0], null, false, true, null],
        ],
        305 => [[['_route' => 'api_supla_api_accessid_postaccessid', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::postAccessidAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        334 => [[['_route' => 'api_delete_access_token', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::deletePersonalTokenAction', '_format' => 'json'], ['version', 'accessToken'], ['DELETE' => 0], null, false, true, null]],
        342 => [[['_route' => 'api_supla_api_oauth_getaccesstokens', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getAccessTokensAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        378 => [[['_route' => 'api_supla_api_user_confirmdeletingaccounttokenexists', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::confirmDeletingAccountTokenExistsAction', '_format' => 'json'], ['version', 'token'], ['GET' => 0], null, false, true, null]],
        386 => [
            [['_route' => 'api_supla_api_user_requestuserdeletion', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::requestUserDeletionAction', '_format' => 'json'], ['version'], ['PUT' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_user_confirmdeletingaccount', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::confirmDeletingAccountAction', '_format' => 'json'], ['version'], ['PATCH' => 0], null, false, false, null],
        ],
        413 => [[['_route' => 'api_channels_list', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::getChannelsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        431 => [[['_route' => 'api_supla_api_channel_getchannelsstate', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::getChannelsStateAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        450 => [
            [['_route' => 'api_supla_api_channel_getchannel', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::getChannelAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_channel_putchannel', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::putChannelAction', '_format' => 'json'], ['version', 'channel'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_channel_patchchannel', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::patchChannelAction', '_format' => 'json'], ['version', 'channel'], ['PATCH' => 0], null, false, true, null],
        ],
        467 => [[['_route' => 'api_supla_api_channel_patchchannelsettings', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::patchChannelSettingsAction', '_format' => 'json'], ['version', 'channel'], ['PATCH' => 0], null, false, false, null]],
        475 => [[['_route' => 'api_supla_api_channel_deletechannel', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::deleteChannelAction', '_format' => 'json'], ['version', 'channel'], ['DELETE' => 0], null, false, true, null]],
        499 => [[['_route' => 'api_supla_api_channel_patchsubdevice', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::patchSubdeviceAction', '_format' => 'json'], ['version', 'channel'], ['PATCH' => 0], null, false, false, null]],
        534 => [[['_route' => 'api_channels_channelGroups_list', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::getChannelChannelGroupsAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        571 => [[['_route' => 'api_supla_api_channelmeasurementlogs_getobsoletemeasurementtemplogscount', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getObsoleteMeasurementTempLogsCountAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        584 => [[['_route' => 'api_supla_api_channelmeasurementlogs_gettemplogitems', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getTempLogItemsAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        616 => [[['_route' => 'api_supla_api_channelmeasurementlogs_getobsoletemeasurementhumlogscount', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getObsoleteMeasurementHumLogsCountAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        629 => [[['_route' => 'api_supla_api_channelmeasurementlogs_gettemphumlogitems', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getTempHumLogItemsAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        659 => [
            [['_route' => 'api_supla_api_channelmeasurementlogs_getmeasurementlogs', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getMeasurementLogsAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_channelmeasurementlogs_deletemeasurementlogs', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::deleteMeasurementLogsAction', '_format' => 'json'], ['version', 'channel'], ['DELETE' => 0], null, false, false, null],
        ],
        672 => [[['_route' => 'api_supla_api_channelmeasurementlogs_channelitemgetcsv', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::channelItemGetCSVAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        694 => [[['_route' => 'api_supla_api_directlink_getchanneldirectlinks', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getChannelDirectLinksAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        715 => [[['_route' => 'api_supla_api_notification_getchannelnotifications', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::getChannelNotificationsAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        735 => [[['_route' => 'api_supla_api_reaction_postchannelreactions', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::postChannelReactionsAction', '_format' => 'json'], ['version', 'channel'], ['POST' => 0], null, false, false, null]],
        755 => [
            [['_route' => 'api_supla_api_reaction_putchannelreaction', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::putChannelReactionAction', '_format' => 'json'], ['version', 'channel', 'vbt'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_reaction_getchannelreaction', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::getChannelReactionAction', '_format' => 'json'], ['version', 'channel', 'vbt'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_reaction_deletechannelreaction', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::deleteChannelReactionAction', '_format' => 'json'], ['version', 'channel', 'vbt'], ['DELETE' => 0], null, false, true, null],
        ],
        764 => [[['_route' => 'api_supla_api_reaction_getchannelreactions', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::getChannelReactionsAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        782 => [[['_route' => 'api_supla_api_scenes_getchannelscenes', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getChannelScenesAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        797 => [[['_route' => 'api_supla_api_schedule_getchannelschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getChannelSchedulesAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        820 => [[['_route' => 'api_channelGroups_list', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::getChannelGroupsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        840 => [
            [['_route' => 'api_supla_api_channelgroup_getchannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::getChannelGroupAction', '_format' => 'json'], ['version', 'channelGroup'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_channelgroup_putchannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::putChannelGroupAction', '_format' => 'json'], ['version', 'channelGroup'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_channelgroup_deletechannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::deleteChannelGroupAction', '_format' => 'json'], ['version', 'channelGroup'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_channelgroup_patchchannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::patchChannelGroupAction', '_format' => 'json'], ['version', 'channelGroup'], ['PATCH' => 0], null, false, true, null],
        ],
        865 => [[['_route' => 'api_supla_api_directlink_getchannelgroupdirectlinks', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getChannelGroupDirectLinksAction', '_format' => 'json'], ['version', 'channelGroup'], ['GET' => 0], null, false, false, null]],
        882 => [[['_route' => 'api_supla_api_scenes_getchannelgroupscenes', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getChannelGroupScenesAction', '_format' => 'json'], ['version', 'channelGroup'], ['GET' => 0], null, false, false, null]],
        897 => [[['_route' => 'api_supla_api_schedule_getchannelgroupschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getChannelGroupSchedulesAction', '_format' => 'json'], ['version', 'channelGroup'], ['GET' => 0], null, false, false, null]],
        908 => [[['_route' => 'api_supla_api_channelgroup_postchannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::postChannelGroupAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        932 => [[['_route' => 'api_supla_api_clientapp_getclientapps', '_controller' => 'SuplaBundle\\Controller\\Api\\ClientAppController::getClientAppsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        952 => [
            [['_route' => 'api_supla_api_clientapp_putclientapp', '_controller' => 'SuplaBundle\\Controller\\Api\\ClientAppController::putClientAppAction', '_format' => 'json'], ['version', 'clientApp'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_clientapp_deleteclientapp', '_controller' => 'SuplaBundle\\Controller\\Api\\ClientAppController::deleteClientAppAction', '_format' => 'json'], ['version', 'clientApp'], ['DELETE' => 0], null, false, true, null],
        ],
        996 => [[['_route' => 'api_supla_api_iodevice_confirmdeviceunlock', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::confirmDeviceUnlockAction', '_format' => 'json'], ['version', 'device'], ['PATCH' => 0], null, false, true, null]],
        1013 => [[['_route' => 'api_supla_api_user_confirmemail', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::confirmEmailAction', '_format' => 'json'], ['version', 'token'], ['PATCH' => 0], null, false, true, null]],
        1060 => [[['_route' => 'api_supla_api_channel_getiodevicechannels', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::getIodeviceChannelsAction', '_format' => 'json'], ['version', 'ioDevice'], ['GET' => 0], null, false, false, null]],
        1074 => [[['_route' => 'api_supla_api_iodevice_getiodevice', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::getIodeviceAction', '_format' => 'json'], ['version', 'ioDevice'], ['GET' => 0], null, false, true, null]],
        1094 => [[['_route' => 'api_supla_api_iodevice_getiodevicebyguid', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::getIodeviceByGuidAction', '_format' => 'json'], ['version', 'guid'], ['GET' => 0], null, false, true, null]],
        1103 => [[['_route' => 'api_supla_api_iodevice_putiodevice', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::putIodeviceAction', '_format' => 'json'], ['version', 'ioDevice'], ['PUT' => 0], null, false, true, null]],
        1118 => [[['_route' => 'api_supla_api_iodevice_patchiodevice', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::patchIodeviceAction', '_format' => 'json'], ['version', 'ioDevice'], ['PATCH' => 0], null, false, true, null]],
        1138 => [[['_route' => 'api_supla_api_iodevice_deleteiodevice', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::deleteIodeviceAction', '_format' => 'json'], ['version', 'ioDevice'], ['DELETE' => 0], null, false, true, null]],
        1161 => [[['_route' => 'api_supla_api_notification_getiodevicenotifications', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::getIoDeviceNotificationsAction', '_format' => 'json'], ['version', 'device'], ['GET' => 0], null, false, false, null]],
        1172 => [[['_route' => 'api_supla_api_iodevice_getiodevices', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::getIodevicesAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1210 => [[['_route' => 'api_supla_api_integrations_putamazonalexa', '_controller' => 'SuplaBundle\\Controller\\Api\\IntegrationsController::putAmazonAlexaAction', '_format' => 'json'], ['version'], ['PUT' => 0], null, false, false, null]],
        1231 => [[['_route' => 'api_supla_api_integrations_putgooglehome', '_controller' => 'SuplaBundle\\Controller\\Api\\IntegrationsController::putGoogleHomeAction', '_format' => 'json'], ['version'], ['PUT' => 0], null, false, false, null]],
        1269 => [[['_route' => 'api_supla_api_integrations_getlatestocrimage', '_controller' => 'SuplaBundle\\Controller\\Api\\IntegrationsController::getLatestOcrImageAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        1278 => [[['_route' => 'api_supla_api_integrations_getlatestocrimages', '_controller' => 'SuplaBundle\\Controller\\Api\\IntegrationsController::getLatestOcrImagesAction', '_format' => 'json'], ['version', 'channel'], ['GET' => 0], null, false, false, null]],
        1305 => [[['_route' => 'api_supla_api_mqttsettings_postmqttbrokercredentials', '_controller' => 'SuplaBundle\\Controller\\Api\\MqttSettingsController::postMqttBrokerCredentialsAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        1331 => [
            [['_route' => 'api_supla_api_statewebhook_updatestatewebhook', '_controller' => 'SuplaBundle\\Controller\\Api\\StateWebhookController::updateStateWebhookAction', '_format' => 'json'], ['version'], ['PUT' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_statewebhook_deletestatewebhook', '_controller' => 'SuplaBundle\\Controller\\Api\\StateWebhookController::deleteStateWebhookAction', '_format' => 'json'], ['version'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_statewebhook_getstatewebhook', '_controller' => 'SuplaBundle\\Controller\\Api\\StateWebhookController::getStateWebhookAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null],
        ],
        1359 => [[['_route' => 'api_supla_api_directlink_getdirectlinks', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getDirectLinksAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1380 => [
            [['_route' => 'api_supla_api_directlink_getdirectlink', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getDirectLinkAction', '_format' => 'json'], ['version', 'directLink'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_directlink_putdirectlink', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::putDirectLinkAction', '_format' => 'json'], ['version', 'directLink'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_directlink_deletedirectlink', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::deleteDirectLinkAction', '_format' => 'json'], ['version', 'directLink'], ['DELETE' => 0], null, false, true, null],
        ],
        1395 => [[['_route' => 'api_supla_api_directlink_getdirectlinkaudit', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getDirectLinkAuditAction', '_format' => 'json'], ['version', 'directLink'], ['GET' => 0], null, false, false, null]],
        1405 => [[['_route' => 'api_supla_api_directlink_postdirectlink', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::postDirectLinkAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        1459 => [[['_route' => 'api_supla_api_directlink_getscenedirectlinks', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getSceneDirectLinksAction', '_format' => 'json'], ['version', 'scene'], ['GET' => 0], null, false, false, null]],
        1477 => [[['_route' => 'api_supla_api_scenes_getscenescenes', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getSceneScenesAction', '_format' => 'json'], ['version', 'scene'], ['GET' => 0], null, false, false, null]],
        1493 => [[['_route' => 'api_supla_api_schedule_getsceneschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getSceneSchedulesAction', '_format' => 'json'], ['version', 'scene'], ['GET' => 0], null, false, false, null]],
        1504 => [
            [['_route' => 'api_supla_api_scenes_getscene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getSceneAction', '_format' => 'json'], ['version', 'scene'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_scenes_putscene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::putSceneAction', '_format' => 'json'], ['version', 'scene'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_scenes_deletescene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::deleteSceneAction', '_format' => 'json'], ['version', 'scene'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_scenes_patchscene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::patchSceneAction', '_format' => 'json'], ['version', 'scene'], ['PATCH' => 0], null, false, true, null],
        ],
        1514 => [
            [['_route' => 'api_scenes_list', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getScenesAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_scenes_postscene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::postSceneAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null],
        ],
        1534 => [[['_route' => 'api_supla_api_schedule_getschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getSchedulesAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1558 => [
            [['_route' => 'api_supla_api_schedule_getschedule', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getScheduleAction', '_format' => 'json'], ['version', 'schedule'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_schedule_putschedule', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::putScheduleAction', '_format' => 'json'], ['version', 'schedule'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_schedule_deleteschedule', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::deleteScheduleAction', '_format' => 'json'], ['version', 'schedule'], ['DELETE' => 0], null, false, true, null],
        ],
        1587 => [[['_route' => 'api_supla_api_schedule_getnextrundates', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getNextRunDatesAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        1616 => [[['_route' => 'api_supla_api_schedule_getnextscheduleexecutions', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getNextScheduleExecutionsAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        1627 => [
            [['_route' => 'api_supla_api_schedule_postschedule', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::postScheduleAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_schedule_patchschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::patchSchedulesAction', '_format' => 'json'], ['version'], ['PATCH' => 0], null, false, false, null],
        ],
        1647 => [[['_route' => 'api_supla_api_iodevice_getsubdevices', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::getSubdevicesAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1679 => [[['_route' => 'api_supla_api_mqttsettings_getmqttbrokersettings', '_controller' => 'SuplaBundle\\Controller\\Api\\MqttSettingsController::getMqttBrokerSettingsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1701 => [[['_route' => 'api_supla_api_server_getserverinfo', '_controller' => 'SuplaBundle\\Controller\\Api\\ServerController::getServerInfoAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1716 => [[['_route' => 'api_supla_api_server_getserverstatus', '_controller' => 'SuplaBundle\\Controller\\Api\\ServerController::getServerStatusAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1745 => [[['_route' => 'api_supla_api_enum_getfunctions', '_controller' => 'SuplaBundle\\Controller\\Api\\EnumController::getFunctionsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1761 => [[['_route' => 'api_supla_api_enum_getactions', '_controller' => 'SuplaBundle\\Controller\\Api\\EnumController::getActionsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1784 => [[['_route' => 'api_supla_api_enum_getchanneltypes', '_controller' => 'SuplaBundle\\Controller\\Api\\EnumController::getChannelTypesAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1809 => [
            [['_route' => 'api_supla_api_location_getlocations', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::getLocationsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_location_postlocation', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::postLocationAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null],
        ],
        1830 => [
            [['_route' => 'api_supla_api_location_getlocation', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::getLocationAction', '_format' => 'json'], ['version', 'location'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_location_deletelocation', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::deleteLocationAction', '_format' => 'json'], ['version', 'location'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_location_putlocation', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::putLocationAction', '_format' => 'json'], ['version', 'location'], ['PUT' => 0], null, false, true, null],
        ],
        1845 => [[['_route' => 'api_supla_api_oauth_logout', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::logoutAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        1883 => [
            [['_route' => 'api_supla_api_notification_getnotification', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::getNotificationAction', '_format' => 'json'], ['version', 'notification'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_notification_updatenotification', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::updateNotificationAction', '_format' => 'json'], ['version', 'notification'], ['PUT' => 0], null, false, true, null],
        ],
        1893 => [[['_route' => 'api_supla_api_notification_sendnotification', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::sendNotificationAction', '_format' => 'json'], ['version'], ['PATCH' => 0], null, false, false, null]],
        1923 => [[['_route' => 'api_supla_api_oauth_getoauthclients', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getOAuthClientsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        1944 => [
            [['_route' => 'api_supla_api_oauth_getoauthclient', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getOAuthClientAction', '_format' => 'json'], ['version', 'client'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_oauth_putoauthclient', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::putOAuthClientAction', '_format' => 'json'], ['version', 'client'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_supla_api_oauth_deleteoauthclient', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::deleteOAuthClientAction', '_format' => 'json'], ['version', 'client'], ['DELETE' => 0], null, false, true, null],
        ],
        1954 => [[['_route' => 'api_supla_api_oauth_postoauthclients', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::postOAuthClientsAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        1986 => [[['_route' => 'api_supla_api_oauth_getauthorizedclients', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getAuthorizedClientsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        2004 => [[['_route' => 'api_supla_api_oauth_deleteauthorizedclients', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::deleteAuthorizedClientsAction', '_format' => 'json'], ['version', 'authorizedApp'], ['DELETE' => 0], null, false, true, null]],
        2033 => [
            [['_route' => 'api_supla_api_oauth_getpersonaltokens', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getPersonalTokensAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_oauth_postpersonaltokens', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::postPersonalTokensAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null],
        ],
        2051 => [[['_route' => 'api_delete_personal_token', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::deletePersonalTokenAction', '_format' => 'json'], ['version', 'accessToken'], ['DELETE' => 0], null, false, true, null]],
        2081 => [[['_route' => 'api_supla_api_oauth_getpublicoauthapps', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getPublicOAuthAppsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        2102 => [[['_route' => 'api_supla_api_reaction_getreactions', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::getReactionsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        2132 => [[['_route' => 'api_supla_api_user_routeaccountcreate', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::routeAccountCreateAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        2150 => [
            [['_route' => 'api_resend_activation_email_post', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::resendActivationEmailAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null],
            [['_route' => 'api_resend_activation_email_patch', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::resendActivationEmailAction', '_format' => 'json'], ['version'], ['PATCH' => 0], null, false, false, null],
        ],
        2161 => [[['_route' => 'api_supla_api_user_accountcreate', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::accountCreateAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        2187 => [[['_route' => 'api_supla_api_token_webappauth', '_controller' => 'SuplaBundle\\Controller\\Api\\TokenController::webappAuthAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        2202 => [[['_route' => 'api_supla_api_token_issuetokenforwebapp', '_controller' => 'SuplaBundle\\Controller\\Api\\TokenController::issueTokenForWebappAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        2223 => [[['_route' => 'api_supla_api_token_tokeninfo', '_controller' => 'SuplaBundle\\Controller\\Api\\TokenController::tokenInfoAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        2248 => [[['_route' => 'api_supla_api_user_getuser', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::getUserAction', '_format' => 'json'], ['version'], ['PATCH' => 0], null, false, false, null]],
        2264 => [[['_route' => 'api_supla_api_usericon_posticon', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::postIconAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        2281 => [[['_route' => 'api_supla_api_usericon_posticonbase64', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::postIconBase64Action', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null]],
        2290 => [[['_route' => 'api_user_icons_list', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::getUserIconsAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        2311 => [[['_route' => 'api_supla_api_usericon_getusericon', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::getUserIconAction', '_format' => 'json'], ['version', 'userIcon'], ['GET' => 0], null, false, true, null]],
        2329 => [[['_route' => 'api_supla_api_usericon_getusericonimage', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::getUserIconImageAction', '_format' => 'json'], ['version', 'userIcon', 'imageIndex'], ['GET' => 0], null, false, true, null]],
        2338 => [[['_route' => 'api_supla_api_usericon_deleteusericon', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::deleteUserIconAction', '_format' => 'json'], ['version', 'userIcon'], ['DELETE' => 0], null, false, true, null]],
        2362 => [
            [['_route' => 'api_supla_api_user_currentuser', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::currentUserAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null],
            [['_route' => 'api_supla_api_user_patchuserscurrent', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::patchUsersCurrentAction', '_format' => 'json'], ['version'], ['PATCH' => 0], null, false, false, null],
        ],
        2377 => [[['_route' => 'api_supla_api_user_getuserscurrentaudit', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::getUsersCurrentAuditAction', '_format' => 'json'], ['version'], ['GET' => 0], null, false, false, null]],
        2410 => [
            [['_route' => 'api_forgot_passwd_post', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::forgotPasswordAction', '_format' => 'json'], ['version'], ['PATCH' => 0], null, false, false, null],
            [['_route' => 'api_forgot_passwd_patch', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::forgotPasswordAction', '_format' => 'json'], ['version'], ['POST' => 0], null, false, false, null],
        ],
        2436 => [
            [['_route' => 'api_forgot_passwd_head', 'token' => null, '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::forgotPasswordAction', '_format' => 'json'], ['version', 'token'], ['HEAD' => 0], null, false, true, null],
            [['_route' => 'api_forgot_passwd_put', 'token' => null, '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::forgotPasswordAction', '_format' => 'json'], ['version', 'token'], ['PUT' => 0], null, false, true, null],
        ],
        2475 => [
            [['_route' => 'api_default_supla_api_accessid_getaccessid', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::getAccessidAction', '_format' => 'json'], ['accessId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_accessid_deleteaccessid', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::deleteAccessidAction', '_format' => 'json'], ['accessId'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_accessid_putaccessid', '_controller' => 'SuplaBundle\\Controller\\Api\\AccessIDController::putAccessidAction', '_format' => 'json'], ['accessId'], ['PUT' => 0], null, false, true, null],
        ],
        2502 => [[['_route' => 'api_default_delete_access_token', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::deletePersonalTokenAction', '_format' => 'json'], ['accessToken'], ['DELETE' => 0], null, false, true, null]],
        2535 => [[['_route' => 'api_default_supla_api_user_confirmdeletingaccounttokenexists', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::confirmDeletingAccountTokenExistsAction', '_format' => 'json'], ['token'], ['GET' => 0], null, false, true, null]],
        2574 => [
            [['_route' => 'api_default_supla_api_channel_getchannel', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::getChannelAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_channel_putchannel', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::putChannelAction', '_format' => 'json'], ['channel'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_channel_patchchannel', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::patchChannelAction', '_format' => 'json'], ['channel'], ['PATCH' => 0], null, false, true, null],
        ],
        2592 => [[['_route' => 'api_default_supla_api_channel_patchchannelsettings', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::patchChannelSettingsAction', '_format' => 'json'], ['channel'], ['PATCH' => 0], null, false, false, null]],
        2601 => [[['_route' => 'api_default_supla_api_channel_deletechannel', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::deleteChannelAction', '_format' => 'json'], ['channel'], ['DELETE' => 0], null, false, true, null]],
        2626 => [[['_route' => 'api_default_supla_api_channel_patchsubdevice', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::patchSubdeviceAction', '_format' => 'json'], ['channel'], ['PATCH' => 0], null, false, false, null]],
        2662 => [[['_route' => 'api_default_channels_channelGroups_list', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::getChannelChannelGroupsAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2700 => [[['_route' => 'api_default_supla_api_channelmeasurementlogs_getobsoletemeasurementtemplogscount', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getObsoleteMeasurementTempLogsCountAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2714 => [[['_route' => 'api_default_supla_api_channelmeasurementlogs_gettemplogitems', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getTempLogItemsAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2747 => [[['_route' => 'api_default_supla_api_channelmeasurementlogs_getobsoletemeasurementhumlogscount', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getObsoleteMeasurementHumLogsCountAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2761 => [[['_route' => 'api_default_supla_api_channelmeasurementlogs_gettemphumlogitems', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getTempHumLogItemsAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2792 => [
            [['_route' => 'api_default_supla_api_channelmeasurementlogs_getmeasurementlogs', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::getMeasurementLogsAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null],
            [['_route' => 'api_default_supla_api_channelmeasurementlogs_deletemeasurementlogs', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::deleteMeasurementLogsAction', '_format' => 'json'], ['channel'], ['DELETE' => 0], null, false, false, null],
        ],
        2806 => [[['_route' => 'api_default_supla_api_channelmeasurementlogs_channelitemgetcsv', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelMeasurementLogsController::channelItemGetCSVAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2829 => [[['_route' => 'api_default_supla_api_directlink_getchanneldirectlinks', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getChannelDirectLinksAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2851 => [[['_route' => 'api_default_supla_api_notification_getchannelnotifications', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::getChannelNotificationsAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2872 => [[['_route' => 'api_default_supla_api_reaction_postchannelreactions', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::postChannelReactionsAction', '_format' => 'json'], ['channel'], ['POST' => 0], null, false, false, null]],
        2893 => [
            [['_route' => 'api_default_supla_api_reaction_putchannelreaction', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::putChannelReactionAction', '_format' => 'json'], ['channel', 'vbt'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_reaction_getchannelreaction', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::getChannelReactionAction', '_format' => 'json'], ['channel', 'vbt'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_reaction_deletechannelreaction', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::deleteChannelReactionAction', '_format' => 'json'], ['channel', 'vbt'], ['DELETE' => 0], null, false, true, null],
        ],
        2903 => [[['_route' => 'api_default_supla_api_reaction_getchannelreactions', '_controller' => 'SuplaBundle\\Controller\\Api\\ReactionController::getChannelReactionsAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2922 => [[['_route' => 'api_default_supla_api_scenes_getchannelscenes', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getChannelScenesAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2938 => [[['_route' => 'api_default_supla_api_schedule_getchannelschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getChannelSchedulesAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        2970 => [
            [['_route' => 'api_default_supla_api_channelgroup_getchannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::getChannelGroupAction', '_format' => 'json'], ['channelGroup'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_channelgroup_putchannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::putChannelGroupAction', '_format' => 'json'], ['channelGroup'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_channelgroup_deletechannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::deleteChannelGroupAction', '_format' => 'json'], ['channelGroup'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_channelgroup_patchchannelgroup', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelGroupController::patchChannelGroupAction', '_format' => 'json'], ['channelGroup'], ['PATCH' => 0], null, false, true, null],
        ],
        2996 => [[['_route' => 'api_default_supla_api_directlink_getchannelgroupdirectlinks', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getChannelGroupDirectLinksAction', '_format' => 'json'], ['channelGroup'], ['GET' => 0], null, false, false, null]],
        3014 => [[['_route' => 'api_default_supla_api_scenes_getchannelgroupscenes', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getChannelGroupScenesAction', '_format' => 'json'], ['channelGroup'], ['GET' => 0], null, false, false, null]],
        3030 => [[['_route' => 'api_default_supla_api_schedule_getchannelgroupschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getChannelGroupSchedulesAction', '_format' => 'json'], ['channelGroup'], ['GET' => 0], null, false, false, null]],
        3066 => [
            [['_route' => 'api_default_supla_api_clientapp_putclientapp', '_controller' => 'SuplaBundle\\Controller\\Api\\ClientAppController::putClientAppAction', '_format' => 'json'], ['clientApp'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_clientapp_deleteclientapp', '_controller' => 'SuplaBundle\\Controller\\Api\\ClientAppController::deleteClientAppAction', '_format' => 'json'], ['clientApp'], ['DELETE' => 0], null, false, true, null],
        ],
        3110 => [[['_route' => 'api_default_supla_api_iodevice_confirmdeviceunlock', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::confirmDeviceUnlockAction', '_format' => 'json'], ['device'], ['PATCH' => 0], null, false, true, null]],
        3128 => [[['_route' => 'api_default_supla_api_user_confirmemail', '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::confirmEmailAction', '_format' => 'json'], ['token'], ['PATCH' => 0], null, false, true, null]],
        3172 => [[['_route' => 'api_default_supla_api_channel_getiodevicechannels', '_controller' => 'SuplaBundle\\Controller\\Api\\ChannelController::getIodeviceChannelsAction', '_format' => 'json'], ['ioDevice'], ['GET' => 0], null, false, false, null]],
        3186 => [[['_route' => 'api_default_supla_api_iodevice_getiodevice', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::getIodeviceAction', '_format' => 'json'], ['ioDevice'], ['GET' => 0], null, false, true, null]],
        3206 => [[['_route' => 'api_default_supla_api_iodevice_getiodevicebyguid', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::getIodeviceByGuidAction', '_format' => 'json'], ['guid'], ['GET' => 0], null, false, true, null]],
        3215 => [[['_route' => 'api_default_supla_api_iodevice_putiodevice', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::putIodeviceAction', '_format' => 'json'], ['ioDevice'], ['PUT' => 0], null, false, true, null]],
        3230 => [[['_route' => 'api_default_supla_api_iodevice_patchiodevice', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::patchIodeviceAction', '_format' => 'json'], ['ioDevice'], ['PATCH' => 0], null, false, true, null]],
        3250 => [[['_route' => 'api_default_supla_api_iodevice_deleteiodevice', '_controller' => 'SuplaBundle\\Controller\\Api\\IODeviceController::deleteIodeviceAction', '_format' => 'json'], ['ioDevice'], ['DELETE' => 0], null, false, true, null]],
        3273 => [[['_route' => 'api_default_supla_api_notification_getiodevicenotifications', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::getIoDeviceNotificationsAction', '_format' => 'json'], ['device'], ['GET' => 0], null, false, false, null]],
        3325 => [[['_route' => 'api_default_supla_api_integrations_getlatestocrimage', '_controller' => 'SuplaBundle\\Controller\\Api\\IntegrationsController::getLatestOcrImageAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        3334 => [[['_route' => 'api_default_supla_api_integrations_getlatestocrimages', '_controller' => 'SuplaBundle\\Controller\\Api\\IntegrationsController::getLatestOcrImagesAction', '_format' => 'json'], ['channel'], ['GET' => 0], null, false, false, null]],
        3383 => [[['_route' => 'api_default_supla_api_directlink_getscenedirectlinks', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getSceneDirectLinksAction', '_format' => 'json'], ['scene'], ['GET' => 0], null, false, false, null]],
        3401 => [[['_route' => 'api_default_supla_api_scenes_getscenescenes', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getSceneScenesAction', '_format' => 'json'], ['scene'], ['GET' => 0], null, false, false, null]],
        3417 => [[['_route' => 'api_default_supla_api_schedule_getsceneschedules', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getSceneSchedulesAction', '_format' => 'json'], ['scene'], ['GET' => 0], null, false, false, null]],
        3428 => [
            [['_route' => 'api_default_supla_api_scenes_getscene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::getSceneAction', '_format' => 'json'], ['scene'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_scenes_putscene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::putSceneAction', '_format' => 'json'], ['scene'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_scenes_deletescene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::deleteSceneAction', '_format' => 'json'], ['scene'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_scenes_patchscene', '_controller' => 'SuplaBundle\\Controller\\Api\\ScenesController::patchSceneAction', '_format' => 'json'], ['scene'], ['PATCH' => 0], null, false, true, null],
        ],
        3460 => [
            [['_route' => 'api_default_supla_api_schedule_getschedule', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getScheduleAction', '_format' => 'json'], ['schedule'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_schedule_putschedule', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::putScheduleAction', '_format' => 'json'], ['schedule'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_schedule_deleteschedule', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::deleteScheduleAction', '_format' => 'json'], ['schedule'], ['DELETE' => 0], null, false, true, null],
        ],
        3489 => [[['_route' => 'api_default_supla_api_schedule_getnextrundates', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getNextRunDatesAction', '_format' => 'json'], [], ['POST' => 0], null, false, false, null]],
        3518 => [[['_route' => 'api_default_supla_api_schedule_getnextscheduleexecutions', '_controller' => 'SuplaBundle\\Controller\\Api\\ScheduleController::getNextScheduleExecutionsAction', '_format' => 'json'], [], ['POST' => 0], null, false, false, null]],
        3555 => [
            [['_route' => 'api_default_supla_api_directlink_getdirectlink', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getDirectLinkAction', '_format' => 'json'], ['directLink'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_directlink_putdirectlink', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::putDirectLinkAction', '_format' => 'json'], ['directLink'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_directlink_deletedirectlink', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::deleteDirectLinkAction', '_format' => 'json'], ['directLink'], ['DELETE' => 0], null, false, true, null],
        ],
        3570 => [[['_route' => 'api_default_supla_api_directlink_getdirectlinkaudit', '_controller' => 'SuplaBundle\\Controller\\Api\\DirectLinkController::getDirectLinkAuditAction', '_format' => 'json'], ['directLink'], ['GET' => 0], null, false, false, null]],
        3601 => [
            [['_route' => 'api_default_supla_api_location_getlocation', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::getLocationAction', '_format' => 'json'], ['location'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_location_deletelocation', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::deleteLocationAction', '_format' => 'json'], ['location'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_location_putlocation', '_controller' => 'SuplaBundle\\Controller\\Api\\LocationController::putLocationAction', '_format' => 'json'], ['location'], ['PUT' => 0], null, false, true, null],
        ],
        3636 => [
            [['_route' => 'api_default_supla_api_notification_getnotification', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::getNotificationAction', '_format' => 'json'], ['notification'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_notification_updatenotification', '_controller' => 'SuplaBundle\\Controller\\Api\\NotificationController::updateNotificationAction', '_format' => 'json'], ['notification'], ['PUT' => 0], null, false, true, null],
        ],
        3675 => [
            [['_route' => 'api_default_supla_api_oauth_getoauthclient', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::getOAuthClientAction', '_format' => 'json'], ['client'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_oauth_putoauthclient', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::putOAuthClientAction', '_format' => 'json'], ['client'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_default_supla_api_oauth_deleteoauthclient', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::deleteOAuthClientAction', '_format' => 'json'], ['client'], ['DELETE' => 0], null, false, true, null],
        ],
        3713 => [[['_route' => 'api_default_supla_api_oauth_deleteauthorizedclients', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::deleteAuthorizedClientsAction', '_format' => 'json'], ['authorizedApp'], ['DELETE' => 0], null, false, true, null]],
        3747 => [[['_route' => 'api_default_delete_personal_token', '_controller' => 'SuplaBundle\\Controller\\Api\\OAuthController::deletePersonalTokenAction', '_format' => 'json'], ['accessToken'], ['DELETE' => 0], null, false, true, null]],
        3793 => [
            [['_route' => 'api_default_forgot_passwd_head', 'token' => null, '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::forgotPasswordAction', '_format' => 'json'], ['token'], ['HEAD' => 0], null, false, true, null],
            [['_route' => 'api_default_forgot_passwd_put', 'token' => null, '_controller' => 'SuplaBundle\\Controller\\Api\\UserController::forgotPasswordAction', '_format' => 'json'], ['token'], ['PUT' => 0], null, false, true, null],
        ],
        3826 => [[['_route' => 'api_default_supla_api_usericon_getusericon', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::getUserIconAction', '_format' => 'json'], ['userIcon'], ['GET' => 0], null, false, true, null]],
        3844 => [[['_route' => 'api_default_supla_api_usericon_getusericonimage', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::getUserIconImageAction', '_format' => 'json'], ['userIcon', 'imageIndex'], ['GET' => 0], null, false, true, null]],
        3853 => [
            [['_route' => 'api_default_supla_api_usericon_deleteusericon', '_controller' => 'SuplaBundle\\Controller\\Api\\UserIconController::deleteUserIconAction', '_format' => 'json'], ['userIcon'], ['DELETE' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
