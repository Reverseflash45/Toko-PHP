INSERT INTO role(nama_role)
VALUES ('admin'), ('superadmin')
ON DUPLICATE KEY UPDATE nama_role = VALUES(nama_role);

INSERT INTO user(username,password,idrole)
VALUES ('admin','admin',1),
       ('superadmin','superadmin',2)
ON DUPLICATE KEY UPDATE password = VALUES(password);