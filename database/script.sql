CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "two_factor_secret" text, "two_factor_recovery_codes" text, "two_factor_confirmed_at" datetime, "rol" varchar not null default 'adoptante');

CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" varchar not null, "queue" varchar not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

CREATE TABLE "passkeys" ("id" integer primary key autoincrement not null, "user_id" integer not null, "name" varchar not null, "credential_id" varchar not null, "credential" text not null, "last_used_at" datetime, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "mascotas" ("id" integer primary key autoincrement not null, "user_id" integer not null, "nombre" varchar not null, "especie" varchar not null, "raza" varchar not null, "edad" integer not null, "caracter" text not null, "requisitos" text not null, "estado" varchar not null default 'Disponible', "created_at" datetime, "updated_at" datetime, "foto" varchar, "sexo" varchar not null default 'Macho', foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "solicituds" ("id" integer primary key autoincrement not null, "user_id" integer not null, "mascota" varchar not null, "motivo" text not null, "vivienda" varchar not null, "estado" varchar not null default 'Pendiente', "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "visitas" ("id" integer primary key autoincrement not null, "fecha" date not null, "hora" time not null, "tipo" varchar not null, "lugar" varchar not null, "created_at" datetime, "updated_at" datetime, "user_id" integer, foreign key("user_id") references "users"("id") on delete cascade);

INSERT INTO migrations (id, migration, batch) VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('4', '2024_01_01_000000_create_passkeys_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('5', '2025_08_14_170933_add_two_factor_columns_to_users_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('6', '2026_11_05_215628_add-rol-users-table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('7', '2026_11_12_221636_create_mascotas_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('8', '2026_11_12_222808_create_solicituds_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('9', '2026_11_12_222821_create_visitas_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('10', '2026_12_02_045904_add_user_id_to_visitas_table', '2');
INSERT INTO migrations (id, migration, batch) VALUES ('11', '2026_12_03_181550_add_foto_to_mascotas_table', '3');
INSERT INTO migrations (id, migration, batch) VALUES ('12', '2026_12_03_200135_add_sexo_to_mascotas_table', '4');

INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, rol) VALUES ('1', 'Administrador', 'admin@petadopt.test', NULL, '$2y$12$L3k7e8voWq0/RSMu41zq.Owl7RtbjXLJoEeqrGGsFHlyg7R//C0Ue', NULL, '2026-11-19 21:52:07', '2026-11-19 21:52:07', NULL, NULL, NULL, 'admin');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, rol) VALUES ('2', 'Ana Adoptante', 'adoptante@petadopt.test', NULL, '$2y$12$G.Pi4yl7dCpiGL3.r/oxHernIL45TUDfgrSkYdvETwzUnBgWxqx5K', NULL, '2026-11-19 21:52:07', '2026-11-19 21:52:07', NULL, NULL, NULL, 'adoptante');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, rol) VALUES ('3', 'Refugio Huellitas', 'refugio@petadopt.test', NULL, '$2y$12$12wZBBW95R6bSpm5gkYx6ePt0R/rWpcnO9g88C6pQMFGOdxibfW06', NULL, '2026-11-19 21:52:08', '2026-11-19 21:52:08', NULL, NULL, NULL, 'refugio');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, rol) VALUES ('4', 'jose javier', '2023110567@udh.edu.pe', NULL, '$2y$12$JI4eIRxPBW5nZPsGoV6upev9hRj3cDsPZfi3pdRzHGDyEwObpTvKS', NULL, '2026-12-02 04:52:30', '2026-12-02 04:52:30', NULL, NULL, NULL, 'adoptante');

INSERT INTO password_reset_tokens (email, token, created_at) VALUES ('2023110567@udh.edu.pe', '$2y$12$ir3WjIXtFTnv0JbNbQHBR.MTfCU02R47JWcWaOheT.KndR7/pUbb2', '2026-12-03 19:52:30');

INSERT INTO sessions (id, user_id, ip_address, user_agent, payload, last_activity) VALUES ('xfdpP2E8VsIN8cXFQXtjkfPYiB6RyDNIblUO1VlC', '4', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJQNzBva05mNVNCNjBZSTBOS3F1MVdqanV2TVY0cmhjVEFJSWlvVVNKIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Fkb3B0YW50ZVwvY2F0YWxvZ28iLCJyb3V0ZSI6ImFkb3B0YW50ZS5jYXRhbG9nbyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NCwicGFzc3dvcmRfaGFzaF93ZWIiOiJhMmUzNGI3NmZiNjNkZjVlYzgyNzU5OWI4NWRhNTVjMGE2ZGQzZDYyZjAwODIwNGU2NTk4NTAzYzkwMzA0OWFiIn0=', '1796329893');

INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-40ba0ef24842f21845f4e0e9cd0c289f:timer', 'i:1795125985;', '1795125985');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-40ba0ef24842f21845f4e0e9cd0c289f', 'i:1;', '1795125985');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-admin@petadopt|127.0.0.1:timer', 'i:1795125985;', '1795125985');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-admin@petadopt|127.0.0.1', 'i:1;', '1795125985');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-a0fbd3d21d733ffa1b6d4a5946902038:timer', 'i:1796186938;', '1796186938');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-a0fbd3d21d733ffa1b6d4a5946902038', 'i:1;', '1796186938');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-5167670f5803961f3e72ef38012ab592:timer', 'i:1796327587;', '1796327587');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-5167670f5803961f3e72ef38012ab592', 'i:1;', '1796327587');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-7d098dc344657f9eb1ce85290ddc20e8:timer', 'i:1796328844;', '1796328844');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-7d098dc344657f9eb1ce85290ddc20e8', 'i:2;', '1796328844');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-8085751941f736446b8c9aee44b4cfe2:timer', 'i:1796329707;', '1796329707');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-8085751941f736446b8c9aee44b4cfe2', 'i:2;', '1796329707');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-257fbde2a1bad67b3a8ceeaf1893e8b4:timer', 'i:1796329825;', '1796329825');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-257fbde2a1bad67b3a8ceeaf1893e8b4', 'i:1;', '1796329825');






INSERT INTO mascotas (id, user_id, nombre, especie, raza, edad, caracter, requisitos, estado, created_at, updated_at, foto, sexo) VALUES ('4', '3', 'Zeus', 'Perro', 'Pastor Aleman', '4', 'Dócil', '✅ Ser mayor de 18 años (con DNI).
✅ Todos en casa de acuerdo.
✅ Casa segura (mallas o cercos si es necesario).
✅ Compromiso de esterilización y vacunas al día.
✅ Permitir seguimiento (fotos/videos).', 'Disponible', '2026-12-03 18:37:03', '2026-12-03 18:37:03', 'mascotas/YvCGc5AisB2mihtBcKDAUaAkRXHkZDnfmLUGd8Br.webp', 'Macho');
INSERT INTO mascotas (id, user_id, nombre, especie, raza, edad, caracter, requisitos, estado, created_at, updated_at, foto, sexo) VALUES ('5', '3', 'Milo', 'Perro', 'chihuahua', '2', 'Agresivo', '✅ Ser mayor de 18 años (con DNI).
✅ Todos en casa de acuerdo.
✅ Casa segura (mallas o cercos si es necesario).
✅ Compromiso de esterilización y vacunas al día.
✅ Permitir seguimiento (fotos/videos).', 'Disponible', '2026-12-03 18:42:54', '2026-12-03 18:42:54', 'mascotas/6Fi6sEFKmowW9d1hPXQLMdl6Dzocgn0SZiSlvebU.jpg', 'Macho');
INSERT INTO mascotas (id, user_id, nombre, especie, raza, edad, caracter, requisitos, estado, created_at, updated_at, foto, sexo) VALUES ('6', '3', 'Michi', 'Gato', 'Persa', '4', 'dócil', '✅ Ser mayor de 18 años (con DNI).
✅ Todos en casa de acuerdo.
✅ Casa segura (mallas o cercos si es necesario).
✅ Compromiso de esterilización y vacunas al día.
✅ Permitir seguimiento (fotos/videos).', 'Disponible', '2026-12-03 19:56:32', '2026-12-03 19:56:32', 'mascotas/iY94YCXaVn7RtuP61uvzPGrfLCoIa4Vyh25IFj76.webp', 'Macho');
INSERT INTO mascotas (id, user_id, nombre, especie, raza, edad, caracter, requisitos, estado, created_at, updated_at, foto, sexo) VALUES ('7', '3', 'perla', 'Gato', 'Azul Ruso', '6', 'gruñón', '✅ Ser mayor de 18 años (con DNI).
✅ Todos en casa de acuerdo.
✅ Casa segura (mallas o cercos si es necesario).
✅ Compromiso de esterilización y vacunas al día.
✅ Permitir seguimiento (fotos/videos).', 'Disponible', '2026-12-03 19:58:45', '2026-12-03 19:58:45', 'mascotas/tTltD1JinkWEz30NVjvu5mEKpOMGVKefmg7Jk3jR.jpg', 'Macho');
INSERT INTO mascotas (id, user_id, nombre, especie, raza, edad, caracter, requisitos, estado, created_at, updated_at, foto, sexo) VALUES ('9', '3', 'sasy', 'Perro', 'peruano', '4', 'gruñon', '✅ Ser mayor de 18 años (con DNI).
✅ Todos en casa de acuerdo.
✅ Casa segura (mallas o cercos si es necesario).
✅ Compromiso de esterilización y vacunas al día.
✅ Permitir seguimiento (fotos/videos).', 'Adoptada', '2026-12-03 20:15:40', '2026-12-03 20:29:03', 'mascotas/Oneh2f2tYLC9dAldQYgSolCnUmqiLLIusoFzR8cb.jpg', 'Macho');

INSERT INTO solicituds (id, user_id, mascota, motivo, vivienda, estado, created_at, updated_at) VALUES ('1', '2', 'lola', 'compañia', 'Casa', 'Rechazada', '2026-11-19 22:16:11', '2026-11-19 22:22:45');
INSERT INTO solicituds (id, user_id, mascota, motivo, vivienda, estado, created_at, updated_at) VALUES ('2', '2', 'lola', 'compañia', 'Casa', 'Aprobada', '2026-11-19 22:16:43', '2026-11-19 22:22:50');
INSERT INTO solicituds (id, user_id, mascota, motivo, vivienda, estado, created_at, updated_at) VALUES ('3', '2', 'sazy', 'compañía de casa', 'Casa', 'Aprobada', '2026-11-19 22:33:11', '2026-11-19 22:34:01');
INSERT INTO solicituds (id, user_id, mascota, motivo, vivienda, estado, created_at, updated_at) VALUES ('4', '4', 'tarzan', 'compañia', 'Casa', 'Rechazada', '2026-12-02 04:53:36', '2026-12-02 04:54:09');
INSERT INTO solicituds (id, user_id, mascota, motivo, vivienda, estado, created_at, updated_at) VALUES ('5', '4', 'sasy', 'compañia', 'Casa', 'Aprobada', '2026-12-03 20:27:00', '2026-12-03 20:29:03');

INSERT INTO visitas (id, fecha, hora, tipo, lugar, created_at, updated_at, user_id) VALUES ('1', '2026-12-12', '04:55', 'Entrevista', 'oficina', '2026-11-19 22:34:38', '2026-11-19 22:34:38', NULL);
INSERT INTO visitas (id, fecha, hora, tipo, lugar, created_at, updated_at, user_id) VALUES ('2', '2026-12-12', '04:45', 'Entrevista', 'oficina', '2026-12-02 04:47:04', '2026-12-02 04:47:04', NULL);
INSERT INTO visitas (id, fecha, hora, tipo, lugar, created_at, updated_at, user_id) VALUES ('3', '2026-12-12', '05:45', 'Visita', 'oficina', '2026-12-02 05:21:39', '2026-12-02 05:21:39', '4');
INSERT INTO visitas (id, fecha, hora, tipo, lugar, created_at, updated_at, user_id) VALUES ('4', '2026-12-03', '15:30', 'Visita', 'oficina', '2026-12-03 20:28:18', '2026-12-03 20:28:18', '4');

