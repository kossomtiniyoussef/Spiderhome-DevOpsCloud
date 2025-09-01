TYPE=VIEW
query=select `sa`.`id` AS `id`,`sa`.`user_id` AS `user_id`,`sa`.`password` AS `password`,`sa`.`caption` AS `caption`,`sa`.`enabled` AS `enabled`,`sa`.`active_from` AS `active_from`,`sa`.`active_to` AS `active_to`,`sa`.`active_hours` AS `active_hours`,`supla_is_now_active`(`sa`.`active_from`,`sa`.`active_to`,`sa`.`active_hours`,`su`.`timezone`) AS `is_now_active` from (`supla`.`supla_accessid` `sa` join `supla`.`supla_user` `su` on((`su`.`id` = `sa`.`user_id`)))
md5=214a5498573c666e7b6804743fd1c52e
updatable=1
algorithm=0
definer_user=supla
definer_host=%
suid=2
with_check_option=0
timestamp=2025-04-01 09:34:27
create-version=1
source=SELECT sa.*,\n       supla_is_now_active(\n               active_from,\n               active_to,\n               active_hours,\n               timezone\n       ) is_now_active\nFROM supla_accessid sa\n         INNER JOIN supla_user su ON\n    su.id = sa.user_id
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_general_ci
view_body_utf8=select `sa`.`id` AS `id`,`sa`.`user_id` AS `user_id`,`sa`.`password` AS `password`,`sa`.`caption` AS `caption`,`sa`.`enabled` AS `enabled`,`sa`.`active_from` AS `active_from`,`sa`.`active_to` AS `active_to`,`sa`.`active_hours` AS `active_hours`,`supla_is_now_active`(`sa`.`active_from`,`sa`.`active_to`,`sa`.`active_hours`,`su`.`timezone`) AS `is_now_active` from (`supla`.`supla_accessid` `sa` join `supla`.`supla_user` `su` on((`su`.`id` = `sa`.`user_id`)))
