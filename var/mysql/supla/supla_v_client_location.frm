TYPE=VIEW
query=select `l`.`id` AS `id`,`l`.`caption` AS `caption`,`c`.`id` AS `client_id` from ((`supla`.`supla_rel_aidloc` `al` join `supla`.`supla_location` `l` on((`l`.`id` = `al`.`location_id`))) join `supla`.`supla_client` `c` on((`c`.`access_id` = `al`.`access_id`))) where (`l`.`enabled` = 1)
md5=d424659a693e13284d68846c5e875463
updatable=1
algorithm=0
definer_user=supla
definer_host=%
suid=1
with_check_option=0
timestamp=2025-03-28 18:41:47
create-version=1
source=SELECT `l`.`id` AS `id`,`l`.`caption` AS `caption`,`c`.`id` AS `client_id` \n        FROM ((`supla_rel_aidloc` `al` JOIN `supla_location` `l` ON((`l`.`id` = `al`.`location_id`))) \n        JOIN `supla_client` `c` ON((`c`.`access_id` = `al`.`access_id`))) \n        WHERE (`l`.`enabled` = 1)
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_general_ci
view_body_utf8=select `l`.`id` AS `id`,`l`.`caption` AS `caption`,`c`.`id` AS `client_id` from ((`supla`.`supla_rel_aidloc` `al` join `supla`.`supla_location` `l` on((`l`.`id` = `al`.`location_id`))) join `supla`.`supla_client` `c` on((`c`.`access_id` = `al`.`access_id`))) where (`l`.`enabled` = 1)
