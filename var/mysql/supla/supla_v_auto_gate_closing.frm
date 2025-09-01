TYPE=VIEW
query=select `c`.`user_id` AS `user_id`,`c`.`enabled` AS `enabled`,`dc`.`iodevice_id` AS `device_id`,`c`.`channel_id` AS `channel_id`,`supla_is_now_active`(`c`.`active_from`,`c`.`active_to`,`c`.`active_hours`,`u`.`timezone`) AS `is_now_active`,`c`.`max_time_open` AS `max_time_open`,`c`.`seconds_open` AS `seconds_open`,`c`.`closing_attempt` AS `closing_attempt`,`c`.`last_seen_open` AS `last_seen_open` from ((`supla`.`supla_auto_gate_closing` `c` join `supla`.`supla_user` `u`) join `supla`.`supla_dev_channel` `dc`) where ((`c`.`user_id` = `u`.`id`) and (`c`.`channel_id` = `dc`.`id`))
md5=5817bf228f299514dc142f662d428532
updatable=1
algorithm=0
definer_user=supla
definer_host=%
suid=2
with_check_option=0
timestamp=2025-04-01 09:34:27
create-version=1
source=SELECT `c`.`user_id`         AS `user_id`,\n       `c`.`enabled`         AS `enabled`,\n       `dc`.`iodevice_id`    AS `device_id`,\n       `c`.`channel_id`      AS `channel_id`,\n       `supla_is_now_active`(\n               `c`.`active_from`,\n               `c`.`active_to`,\n               `c`.`active_hours`,\n               `u`.`timezone`\n       )                     AS `is_now_active`,\n       `c`.`max_time_open`   AS `max_time_open`,\n       `c`.`seconds_open`    AS `seconds_open`,\n       `c`.`closing_attempt` AS `closing_attempt`,\n       `c`.`last_seen_open`  AS `last_seen_open`\nFROM (\n         `supla_auto_gate_closing` `c`\n             JOIN `supla_user` `u`\n             JOIN `supla_dev_channel` `dc`\n         )\nWHERE `c`.`user_id` = `u`.`id`\n  AND `c`.`channel_id` = `dc`.`id`
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_general_ci
view_body_utf8=select `c`.`user_id` AS `user_id`,`c`.`enabled` AS `enabled`,`dc`.`iodevice_id` AS `device_id`,`c`.`channel_id` AS `channel_id`,`supla_is_now_active`(`c`.`active_from`,`c`.`active_to`,`c`.`active_hours`,`u`.`timezone`) AS `is_now_active`,`c`.`max_time_open` AS `max_time_open`,`c`.`seconds_open` AS `seconds_open`,`c`.`closing_attempt` AS `closing_attempt`,`c`.`last_seen_open` AS `last_seen_open` from ((`supla`.`supla_auto_gate_closing` `c` join `supla`.`supla_user` `u`) join `supla`.`supla_dev_channel` `dc`) where ((`c`.`user_id` = `u`.`id`) and (`c`.`channel_id` = `dc`.`id`))
