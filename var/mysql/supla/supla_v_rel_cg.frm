TYPE=VIEW
query=select `r`.`group_id` AS `group_id`,`r`.`channel_id` AS `channel_id`,`c`.`iodevice_id` AS `iodevice_id`,`d`.`protocol_version` AS `protocol_version`,`g`.`client_id` AS `client_id`,`c`.`hidden` AS `channel_hidden` from (((`supla`.`supla_v_client_channel_group` `g` join `supla`.`supla_rel_cg` `r` on((`r`.`group_id` = `g`.`id`))) join `supla`.`supla_dev_channel` `c` on((`c`.`id` = `r`.`channel_id`))) join `supla`.`supla_iodevice` `d` on((`d`.`id` = `c`.`iodevice_id`))) where (`d`.`enabled` = 1)
md5=e52970785fa5e82bc94cd5a892edc331
updatable=1
algorithm=0
definer_user=supla
definer_host=%
suid=2
with_check_option=0
timestamp=2025-03-28 18:42:19
create-version=1
source=select `r`.`group_id` AS `group_id`,`r`.`channel_id` AS `channel_id`,`c`.`iodevice_id` AS `iodevice_id`,`d`.`protocol_version` AS `protocol_version`,`g`.`client_id` AS `client_id`,`c`.`hidden` AS `channel_hidden` from (((`supla_v_client_channel_group` `g` join `supla_rel_cg` `r` on(`r`.`group_id` = `g`.`id`)) join `supla_dev_channel` `c` on(`c`.`id` = `r`.`channel_id`)) join `supla_iodevice` `d` on(`d`.`id` = `c`.`iodevice_id`)) where `d`.`enabled` = 1
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_general_ci
view_body_utf8=select `r`.`group_id` AS `group_id`,`r`.`channel_id` AS `channel_id`,`c`.`iodevice_id` AS `iodevice_id`,`d`.`protocol_version` AS `protocol_version`,`g`.`client_id` AS `client_id`,`c`.`hidden` AS `channel_hidden` from (((`supla`.`supla_v_client_channel_group` `g` join `supla`.`supla_rel_cg` `r` on((`r`.`group_id` = `g`.`id`))) join `supla`.`supla_dev_channel` `c` on((`c`.`id` = `r`.`channel_id`))) join `supla`.`supla_iodevice` `d` on((`d`.`id` = `c`.`iodevice_id`))) where (`d`.`enabled` = 1)
