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

CREATE TABLE "mascotas" ("id" integer primary key autoincrement not null, "user_id" integer not null, "nombre" varchar not null, "especie" varchar not null, "raza" varchar not null, "edad" integer not null, "caracter" text not null, "requisitos" text not null, "estado" varchar not null default 'Disponible', "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "solicituds" ("id" integer primary key autoincrement not null, "user_id" integer not null, "mascota" varchar not null, "motivo" text not null, "vivienda" varchar not null, "estado" varchar not null default 'Pendiente', "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "visitas" ("id" integer primary key autoincrement not null, "fecha" date not null, "hora" time not null, "tipo" varchar not null, "lugar" varchar not null, "created_at" datetime, "updated_at" datetime);

INSERT INTO migrations (id, migration, batch) VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('4', '2024_01_01_000000_create_passkeys_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('5', '2025_08_14_170933_add_two_factor_columns_to_users_table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('6', '2026_11_05_215628_add-rol-users-table', '1');
INSERT INTO migrations (id, migration, batch) VALUES ('7', '2026_11_12_221636_create_mascotas_table', '2');
INSERT INTO migrations (id, migration, batch) VALUES ('8', '2026_11_12_222808_create_solicituds_table', '3');
INSERT INTO migrations (id, migration, batch) VALUES ('9', '2026_11_12_222821_create_visitas_table', '3');

INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, rol) VALUES ('1', 'Administrador', 'admin@petadopt.test', NULL, '$2y$12$wigDnBuw7zlyPxNCIx34gOLBvGVA7OHfjBalUW/sx31HbqiJqNPiO', NULL, '2026-11-10 22:25:24', '2026-11-10 22:25:24', NULL, NULL, NULL, 'admin');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, rol) VALUES ('2', 'Ana Adoptante', 'adoptante@petadopt.test', NULL, '$2y$12$55xOl4numQ36VY1Z8nJeMeq.VxH4h3YSOY70sXdyRb.pEljMakaIm', NULL, '2026-11-10 22:25:25', '2026-11-10 22:25:25', NULL, NULL, NULL, 'adoptante');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, rol) VALUES ('3', 'Refugio Huellitas', 'refugio@petadopt.test', NULL, '$2y$12$2kDYRmt2DmAJ9H1q5LqXg.l1s0xZENqkNERR1UvaoPiyTfcW0OlLG', NULL, '2026-11-10 22:25:25', '2026-11-10 22:25:25', NULL, NULL, NULL, 'refugio');
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, rol) VALUES ('4', 'JOSE JAVIER ORIHUELA CORREA', '2023110567@udh.edu.pe', NULL, '$2y$12$ZthSh4KMR0/jHOWHjTQ.ie3TsORciuWMVS.RVJfCzmkGNqAKMmAP6', NULL, '2026-11-12 19:21:05', '2026-11-12 19:21:05', NULL, NULL, NULL, 'adoptante');


INSERT INTO sessions (id, user_id, ip_address, user_agent, payload, last_activity) VALUES ('9apY6KBcY5jVDblWqCKJgIu6sMorEdwcp4xBuW5w', '2', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI4Z1A3Y2tXeVhLMW43MVl4Q0dLSmFXaktvSUt2Y1lIVGFjdkNoV3hjIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Fkb3B0YW50ZVwvY2F0YWxvZ28iLCJyb3V0ZSI6ImFkb3B0YW50ZS5jYXRhbG9nbyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiIzYmQ5MGI5YTA3ZGMyMDRiZjYxYjQ1MjcyNDFhYzdlOWJjZGNkNjJhNzBkNzA2MjJjMTMyNDhmNTUzOTlmNjJlIn0=', '1794950420');
INSERT INTO sessions (id, user_id, ip_address, user_agent, payload, last_activity) VALUES ('oZHKRGZIckGAvG3GFMRRQaaIkoSrRssTwHfJSAcp', '2', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI1S3AxWVFSSmFwNzVFaTJNa2NFU2x1enVPc0JuOWJlNEVRM3pJRFJxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG9wdGFudGVcL2NhdGFsb2dvIiwicm91dGUiOiJhZG9wdGFudGUuY2F0YWxvZ28ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiIzYmQ5MGI5YTA3ZGMyMDRiZjYxYjQ1MjcyNDFhYzdlOWJjZGNkNjJhNzBkNzA2MjJjMTMyNDhmNTUzOTlmNjJlIn0=', '1795122628');

INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-257fbde2a1bad67b3a8ceeaf1893e8b4:timer', 'i:1794511294;', '1794511294');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-257fbde2a1bad67b3a8ceeaf1893e8b4', 'i:1;', '1794511294');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-2023110567@udh.edu.pe|127.0.0.1:timer', 'i:1794511296;', '1794511296');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-2023110567@udh.edu.pe|127.0.0.1', 'i:1;', '1794511296');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-122fbca1242ff4dcc68f12169ea6982d:timer', 'i:1794521463;', '1794521463');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-122fbca1242ff4dcc68f12169ea6982d', 'i:1;', '1794521463');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-7d098dc344657f9eb1ce85290ddc20e8:timer', 'i:1794524043;', '1794524043');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-7d098dc344657f9eb1ce85290ddc20e8', 'i:1;', '1794524043');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-8085751941f736446b8c9aee44b4cfe2:timer', 'i:1794950422;', '1794950422');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-8085751941f736446b8c9aee44b4cfe2', 'i:1;', '1794950422');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-a0fbd3d21d733ffa1b6d4a5946902038:timer', 'i:1795122672;', '1795122672');
INSERT INTO cache (key, value, expiration) VALUES ('laravel-cache-a0fbd3d21d733ffa1b6d4a5946902038', 'i:1;', '1795122672');






INSERT INTO mascotas (id, user_id, nombre, especie, raza, edad, caracter, requisitos, estado, created_at, updated_at) VALUES ('1', '3', 'aron', 'Perro', 'Pastor Aleman', '2', 'dócil', 'persona responsable', 'Disponible', '2026-11-12 22:22:21', '2026-11-12 22:22:21');
INSERT INTO mascotas (id, user_id, nombre, especie, raza, edad, caracter, requisitos, estado, created_at, updated_at) VALUES ('2', '3', 'solcito', 'Gato', 'normal', '14', 'gruñona', '1.persona responsable
2.Amar a los animales', 'Disponible', '2026-11-12 22:23:48', '2026-11-12 22:23:48');

INSERT INTO solicituds (id, user_id, mascota, motivo, vivienda, estado, created_at, updated_at) VALUES ('1', '2', 'aron', 'compañia', 'Departamento', 'Pendiente', '2026-11-12 22:50:45', '2026-11-12 22:50:45');

INSERT INTO visitas (id, fecha, hora, tipo, lugar, created_at, updated_at) VALUES ('1', '2026-11-12', '10:15', 'Entrevista', 'oficina', '2026-11-12 22:51:58', '2026-11-12 22:51:58');

