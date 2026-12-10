CREATE DATABASE IF NOT EXISTS `sid_control` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS `sid_shared` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS `sistem_desa_terpadu` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS `sistem_desa_admin` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON `sid_control`.* TO 'root'@'%';
GRANT ALL PRIVILEGES ON `sid_shared`.* TO 'root'@'%';
GRANT ALL PRIVILEGES ON `sistem_desa_terpadu`.* TO 'root'@'%';
GRANT ALL PRIVILEGES ON `sistem_desa_admin`.* TO 'root'@'%';
FLUSH PRIVILEGES;
