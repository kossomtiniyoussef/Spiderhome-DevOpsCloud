TYPE=VIEW
query=select `l`.`id` AS `id`,`l`.`user_id` AS `user_id`,cast(`l`.`enabled` as unsigned) AS `enabled`,`u`.`limit_iodev` AS `limit_iodev`,`l`.`password` AS `password` from (`supla`.`supla_location` `l` join `supla`.`supla_user` `u` on((`u`.`id` = `l`.`user_id`)))
md5=aac9780bdb028e7fd5fae32b75012148
updatable=1
algorithm=0
definer_user=supla
definer_host=%
suid=1
with_check_option=0
timestamp=2025-03-28 18:41:47
create-version=1
source=SELECT `l`.`id` AS `id`,`l`.`user_id` AS `user_id`,cast(`l`.`enabled` as unsigned) AS `enabled`,`u`.`limit_iodev` AS `limit_iodev`,\n               `l`.`password` AS `password`\n        FROM (`supla_location` `l` JOIN `supla_user` `u` ON((`u`.`id` = `l`.`user_id`)))
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_general_ci
view_body_utf8=select `l`.`id` AS `id`,`l`.`user_id` AS `user_id`,cast(`l`.`enabled` as unsigned) AS `enabled`,`u`.`limit_iodev` AS `limit_iodev`,`l`.`password` AS `password` from (`supla`.`supla_location` `l` join `supla`.`supla_user` `u` on((`u`.`id` = `l`.`user_id`)))
