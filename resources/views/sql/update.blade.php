

ALTER TABLE `case_registrations` ADD COLUMN `category_id` INT(11) NULL DEFAULT NULL AFTER `case_number`;



ALTER TABLE `users` ADD COLUMN `category_id` INT(11) NULL DEFAULT NULL AFTER `ref_id`;

CREATE TABLE `case_categories` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`case_category` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
	`status` TINYINT(4) NULL DEFAULT '0',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
;


CREATE TABLE `client_categories` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`client_category` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
	`status` TINYINT(4) NULL DEFAULT '0',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
;


CREATE TABLE `status_settings` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL COLLATE 'utf8_general_ci',
	`status` TINYINT(4) NOT NULL DEFAULT '0',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
;


UPDATE case_next_schedules SET `status`=1 WHERE id=1;

ALTER TABLE `users`
	CHANGE COLUMN `reg_date` `reg_date_old` VARCHAR(191) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `status`;

ALTER TABLE `users`
	ADD COLUMN `reg_date` DATETIME NULL DEFAULT NULL AFTER `reg_date_old`;

ALTER TABLE `case_registrations`
	CHANGE COLUMN `next_date` `next_date_old` VARCHAR(250) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `case_date`,
	ADD COLUMN `next_date` DATETIME NULL DEFAULT NULL AFTER `next_date_old`;

ALTER TABLE `case_next_schedules`
	CHANGE COLUMN `next_date` `next_date_old` VARCHAR(191) NOT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `case_registration_id`,
	ADD COLUMN `next_date` DATETIME NULL DEFAULT NULL AFTER `next_date_old`;
