TYPE=VIEW
query=select `a`.`id` AS `id`,`a`.`user_id` AS `user_id`,cast(`a`.`enabled` as unsigned) AS `enabled`,`a`.`password` AS `password`,`u`.`limit_client` AS `limit_client` from (`supla`.`supla_accessid` `a` join `supla`.`supla_user` `u` on((`u`.`id` = `a`.`user_id`)))
md5=aa0c08b4db843b343452af22be618541
updatable=1
algorithm=0
definer_user=supla
definer_host=%
suid=1
with_check_option=0
timestamp=2025-03-28 18:41:47
create-version=1
source=SELECT `a`.`id` AS `id`,`a`.`user_id` AS `user_id`,cast(`a`.`enabled` as unsigned) AS `enabled`,`a`.`password` AS `password`,\n               `u`.`limit_client` AS `limit_client` \n        FROM (`supla_accessid` `a` JOIN `supla_user` `u` ON((`u`.`id` = `a`.`user_id`)))
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_general_ci
view_body_utf8=select `a`.`id` AS `id`,`a`.`user_id` AS `user_id`,cast(`a`.`enabled` as unsigned) AS `enabled`,`a`.`password` AS `password`,`u`.`limit_client` AS `limit_client` from (`supla`.`supla_accessid` `a` join `supla`.`supla_user` `u` on((`u`.`id` = `a`.`user_id`)))
