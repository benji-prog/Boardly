-- ============================================================================
-- Boardly – adatbázisséma (SQLite 3)
--
-- Ez a fájl hozza létre a projektdokumentáció 11–16. fejezetében leírt
-- 11 táblát, 20 idegen kulcsot és 16 indexet. Más tábla nem tartozik az
-- adatbázishoz.
--
-- Betöltés a backend mappában:  php artisan boardly:install
--
-- Az SQLite a deklarált típust csak ajánlásként kezeli, ezért minden mezőhöz
-- ellenőrző feltétel (CHECK) tartozik:
--   ck_<tábla>_<mező>_length  szöveg: legfeljebb a megadott hosszúságú
--   ck_<tábla>_<mező>_type    INTEGER: egész szám; BOOLEAN: 0 vagy 1;
--                             DATE: ÉÉÉÉ-HH-NN; TIMESTAMP: ÉÉÉÉ-HH-NN óó:pp:mm
-- Az idegen kulcsokat az SQLite csak bekapcsolt PRAGMA foreign_keys mellett
-- ellenőrzi; a Laravel minden kapcsolatnál bekapcsolja.
-- ============================================================================

PRAGMA foreign_keys = ON;

-- Felhasználói fiókok
CREATE TABLE users (
    id              INTEGER PRIMARY KEY,
    email           VARCHAR(254) NOT NULL,
    username        VARCHAR(30)  NOT NULL,
    full_name       VARCHAR(100) NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    theme           VARCHAR(10)  NOT NULL DEFAULT 'system',
    system_role     VARCHAR(10)  NOT NULL DEFAULT 'user',
    is_active       BOOLEAN      NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_users_email UNIQUE (email),
    CONSTRAINT uq_users_username UNIQUE (username),
    CONSTRAINT ck_users_email_lower CHECK (email = LOWER(email)),
    CONSTRAINT ck_users_username CHECK (LENGTH(username) >= 3 AND username NOT GLOB '*[^a-z0-9_]*'),
    CONSTRAINT ck_users_theme CHECK (theme IN ('light', 'dark', 'system')),
    CONSTRAINT ck_users_system_role CHECK (system_role IN ('user', 'admin')),
    CONSTRAINT ck_users_email_length CHECK (LENGTH(email) <= 254),
    CONSTRAINT ck_users_username_length CHECK (LENGTH(username) <= 30),
    CONSTRAINT ck_users_full_name_length CHECK (LENGTH(full_name) <= 100),
    CONSTRAINT ck_users_password_hash_length CHECK (LENGTH(password_hash) <= 255),
    CONSTRAINT ck_users_theme_length CHECK (LENGTH(theme) <= 10),
    CONSTRAINT ck_users_system_role_length CHECK (LENGTH(system_role) <= 10),
    CONSTRAINT ck_users_is_active_type CHECK (is_active IN (0, 1)),
    CONSTRAINT ck_users_created_at_type CHECK (created_at IS datetime(created_at)),
    CONSTRAINT ck_users_updated_at_type CHECK (updated_at IS datetime(updated_at))
);

-- Projektek
CREATE TABLE projects (
    id              INTEGER PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    description     TEXT         NULL,
    archived_at     TIMESTAMP    NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT ck_projects_name_length CHECK (LENGTH(name) <= 100),
    CONSTRAINT ck_projects_archived_at_type CHECK (archived_at IS datetime(archived_at)),
    CONSTRAINT ck_projects_created_at_type CHECK (created_at IS datetime(created_at)),
    CONSTRAINT ck_projects_updated_at_type CHECK (updated_at IS datetime(updated_at))
);

-- Projekttagságok és projektszintű szerepkörök
CREATE TABLE project_members (
    project_id      INTEGER      NOT NULL,
    user_id         INTEGER      NOT NULL,
    role            VARCHAR(10)  NOT NULL DEFAULT 'member',
    joined_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_project_members PRIMARY KEY (project_id, user_id),
    CONSTRAINT fk_project_members_project FOREIGN KEY (project_id)
        REFERENCES projects (id) ON DELETE CASCADE,
    CONSTRAINT fk_project_members_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT ck_project_members_role CHECK (role IN ('owner', 'manager', 'member')),
    CONSTRAINT ck_project_members_project_id_type CHECK (typeof(project_id) = 'integer'),
    CONSTRAINT ck_project_members_user_id_type CHECK (typeof(user_id) = 'integer'),
    CONSTRAINT ck_project_members_role_length CHECK (LENGTH(role) <= 10),
    CONSTRAINT ck_project_members_joined_at_type CHECK (joined_at IS datetime(joined_at))
);
CREATE INDEX ix_project_members_user ON project_members (user_id);

-- A Kanban-tábla státuszoszlopai
CREATE TABLE board_columns (
    id              INTEGER PRIMARY KEY,
    project_id      INTEGER      NOT NULL,
    name            VARCHAR(50)  NOT NULL,
    sort_order      INTEGER      NOT NULL,
    is_done         BOOLEAN      NOT NULL DEFAULT 0,
    CONSTRAINT uq_board_columns_project_id UNIQUE (project_id, id),
    CONSTRAINT uq_board_columns_project_name UNIQUE (project_id, name),
    CONSTRAINT fk_board_columns_project FOREIGN KEY (project_id)
        REFERENCES projects (id) ON DELETE CASCADE,
    CONSTRAINT ck_board_columns_sort_order CHECK (sort_order >= 0),
    CONSTRAINT ck_board_columns_project_id_type CHECK (typeof(project_id) = 'integer'),
    CONSTRAINT ck_board_columns_name_length CHECK (LENGTH(name) <= 50),
    CONSTRAINT ck_board_columns_sort_order_type CHECK (typeof(sort_order) = 'integer'),
    CONSTRAINT ck_board_columns_is_done_type CHECK (is_done IN (0, 1))
);
CREATE INDEX ix_board_columns_order ON board_columns (project_id, sort_order);

-- Projektszintű címkék
CREATE TABLE labels (
    id              INTEGER PRIMARY KEY,
    project_id      INTEGER      NOT NULL,
    name            VARCHAR(30)  NOT NULL,
    color           CHAR(7)      NOT NULL,
    CONSTRAINT uq_labels_project_id UNIQUE (project_id, id),
    CONSTRAINT uq_labels_project_name UNIQUE (project_id, name),
    CONSTRAINT fk_labels_project FOREIGN KEY (project_id)
        REFERENCES projects (id) ON DELETE CASCADE,
    CONSTRAINT ck_labels_color CHECK (color GLOB '#[0-9a-f][0-9a-f][0-9a-f][0-9a-f][0-9a-f][0-9a-f]'),
    CONSTRAINT ck_labels_project_id_type CHECK (typeof(project_id) = 'integer'),
    CONSTRAINT ck_labels_name_length CHECK (LENGTH(name) <= 30),
    CONSTRAINT ck_labels_color_length CHECK (LENGTH(color) <= 7)
);

-- Feladatkártyák
CREATE TABLE tasks (
    id              INTEGER PRIMARY KEY,
    project_id      INTEGER      NOT NULL,
    column_id       INTEGER      NOT NULL,
    title           VARCHAR(200) NOT NULL,
    description     TEXT         NULL,
    priority        VARCHAR(10)  NOT NULL DEFAULT 'medium',
    sort_order      INTEGER      NOT NULL,
    due_date        DATE         NULL,
    completed_at    TIMESTAMP    NULL,
    created_by      INTEGER      NOT NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_tasks_project_id UNIQUE (project_id, id),
    CONSTRAINT fk_tasks_project FOREIGN KEY (project_id)
        REFERENCES projects (id) ON DELETE CASCADE,
    CONSTRAINT fk_tasks_column FOREIGN KEY (project_id, column_id)
        REFERENCES board_columns (project_id, id) ON DELETE NO ACTION,
    CONSTRAINT fk_tasks_created_by FOREIGN KEY (created_by)
        REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT ck_tasks_priority CHECK (priority IN ('low', 'medium', 'high', 'urgent')),
    CONSTRAINT ck_tasks_sort_order CHECK (sort_order >= 0),
    CONSTRAINT ck_tasks_project_id_type CHECK (typeof(project_id) = 'integer'),
    CONSTRAINT ck_tasks_column_id_type CHECK (typeof(column_id) = 'integer'),
    CONSTRAINT ck_tasks_title_length CHECK (LENGTH(title) <= 200),
    CONSTRAINT ck_tasks_priority_length CHECK (LENGTH(priority) <= 10),
    CONSTRAINT ck_tasks_sort_order_type CHECK (typeof(sort_order) = 'integer'),
    CONSTRAINT ck_tasks_due_date_type CHECK (due_date IS date(due_date)),
    CONSTRAINT ck_tasks_completed_at_type CHECK (completed_at IS datetime(completed_at)),
    CONSTRAINT ck_tasks_created_by_type CHECK (typeof(created_by) = 'integer'),
    CONSTRAINT ck_tasks_created_at_type CHECK (created_at IS datetime(created_at)),
    CONSTRAINT ck_tasks_updated_at_type CHECK (updated_at IS datetime(updated_at))
);
CREATE INDEX ix_tasks_board ON tasks (project_id, column_id, sort_order);
CREATE INDEX ix_tasks_due_date ON tasks (due_date);
CREATE INDEX ix_tasks_created_by ON tasks (created_by);

-- Feladatok és címkék kapcsolata
CREATE TABLE task_labels (
    project_id      INTEGER      NOT NULL,
    task_id         INTEGER      NOT NULL,
    label_id        INTEGER      NOT NULL,
    CONSTRAINT pk_task_labels PRIMARY KEY (project_id, task_id, label_id),
    CONSTRAINT fk_task_labels_task FOREIGN KEY (project_id, task_id)
        REFERENCES tasks (project_id, id) ON DELETE CASCADE,
    CONSTRAINT fk_task_labels_label FOREIGN KEY (project_id, label_id)
        REFERENCES labels (project_id, id) ON DELETE CASCADE,
    CONSTRAINT ck_task_labels_project_id_type CHECK (typeof(project_id) = 'integer'),
    CONSTRAINT ck_task_labels_task_id_type CHECK (typeof(task_id) = 'integer'),
    CONSTRAINT ck_task_labels_label_id_type CHECK (typeof(label_id) = 'integer')
);
CREATE INDEX ix_task_labels_label ON task_labels (project_id, label_id);

-- Feladatok felelősei
CREATE TABLE task_assignees (
    project_id      INTEGER      NOT NULL,
    task_id         INTEGER      NOT NULL,
    user_id         INTEGER      NOT NULL,
    assigned_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_task_assignees PRIMARY KEY (project_id, task_id, user_id),
    CONSTRAINT fk_task_assignees_task FOREIGN KEY (project_id, task_id)
        REFERENCES tasks (project_id, id) ON DELETE CASCADE,
    CONSTRAINT fk_task_assignees_member FOREIGN KEY (project_id, user_id)
        REFERENCES project_members (project_id, user_id) ON DELETE CASCADE,
    CONSTRAINT ck_task_assignees_project_id_type CHECK (typeof(project_id) = 'integer'),
    CONSTRAINT ck_task_assignees_task_id_type CHECK (typeof(task_id) = 'integer'),
    CONSTRAINT ck_task_assignees_user_id_type CHECK (typeof(user_id) = 'integer'),
    CONSTRAINT ck_task_assignees_assigned_at_type CHECK (assigned_at IS datetime(assigned_at))
);
CREATE INDEX ix_task_assignees_member ON task_assignees (project_id, user_id);
CREATE INDEX ix_task_assignees_user ON task_assignees (user_id);

-- Hozzászólások
CREATE TABLE comments (
    id              INTEGER PRIMARY KEY,
    task_id         INTEGER      NOT NULL,
    author_id       INTEGER      NOT NULL,
    body            TEXT         NOT NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_task FOREIGN KEY (task_id)
        REFERENCES tasks (id) ON DELETE CASCADE,
    CONSTRAINT fk_comments_author FOREIGN KEY (author_id)
        REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT ck_comments_task_id_type CHECK (typeof(task_id) = 'integer'),
    CONSTRAINT ck_comments_author_id_type CHECK (typeof(author_id) = 'integer'),
    CONSTRAINT ck_comments_created_at_type CHECK (created_at IS datetime(created_at)),
    CONSTRAINT ck_comments_updated_at_type CHECK (updated_at IS datetime(updated_at))
);
CREATE INDEX ix_comments_task ON comments (task_id, created_at);
CREATE INDEX ix_comments_author ON comments (author_id);

-- Tevékenységnapló
CREATE TABLE activity_logs (
    id              INTEGER PRIMARY KEY,
    project_id      INTEGER      NOT NULL,
    task_id         INTEGER      NULL,
    actor_id        INTEGER      NOT NULL,
    event_type      VARCHAR(40)  NOT NULL,
    details         TEXT         NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_activity_logs_project FOREIGN KEY (project_id)
        REFERENCES projects (id) ON DELETE CASCADE,
    CONSTRAINT fk_activity_logs_task FOREIGN KEY (task_id)
        REFERENCES tasks (id) ON DELETE SET NULL,
    CONSTRAINT fk_activity_logs_actor FOREIGN KEY (actor_id)
        REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT ck_activity_logs_project_id_type CHECK (typeof(project_id) = 'integer'),
    CONSTRAINT ck_activity_logs_task_id_type CHECK (typeof(task_id) IN ('integer', 'null')),
    CONSTRAINT ck_activity_logs_actor_id_type CHECK (typeof(actor_id) = 'integer'),
    CONSTRAINT ck_activity_logs_event_type_length CHECK (LENGTH(event_type) <= 40),
    CONSTRAINT ck_activity_logs_created_at_type CHECK (created_at IS datetime(created_at))
);
CREATE INDEX ix_activity_logs_project ON activity_logs (project_id, created_at);
CREATE INDEX ix_activity_logs_task ON activity_logs (task_id);
CREATE INDEX ix_activity_logs_actor ON activity_logs (actor_id);

-- Értesítések
CREATE TABLE notifications (
    id              INTEGER PRIMARY KEY,
    recipient_id    INTEGER      NOT NULL,
    actor_id        INTEGER      NULL,
    project_id      INTEGER      NOT NULL,
    task_id         INTEGER      NULL,
    event_type      VARCHAR(20)  NOT NULL,
    read_at         TIMESTAMP    NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_recipient FOREIGN KEY (recipient_id)
        REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT fk_notifications_actor FOREIGN KEY (actor_id)
        REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT fk_notifications_project FOREIGN KEY (project_id)
        REFERENCES projects (id) ON DELETE CASCADE,
    CONSTRAINT fk_notifications_task FOREIGN KEY (project_id, task_id)
        REFERENCES tasks (project_id, id) ON DELETE CASCADE,
    CONSTRAINT ck_notifications_event_type CHECK
        (event_type IN ('task_assigned', 'task_commented', 'task_due_soon', 'member_added')),
    CONSTRAINT ck_notifications_recipient_id_type CHECK (typeof(recipient_id) = 'integer'),
    CONSTRAINT ck_notifications_actor_id_type CHECK (typeof(actor_id) IN ('integer', 'null')),
    CONSTRAINT ck_notifications_project_id_type CHECK (typeof(project_id) = 'integer'),
    CONSTRAINT ck_notifications_task_id_type CHECK (typeof(task_id) IN ('integer', 'null')),
    CONSTRAINT ck_notifications_event_type_length CHECK (LENGTH(event_type) <= 20),
    CONSTRAINT ck_notifications_read_at_type CHECK (read_at IS datetime(read_at)),
    CONSTRAINT ck_notifications_created_at_type CHECK (created_at IS datetime(created_at))
);
CREATE INDEX ix_notifications_inbox ON notifications (recipient_id, read_at, created_at);
CREATE INDEX ix_notifications_actor ON notifications (actor_id);
CREATE INDEX ix_notifications_task ON notifications (project_id, task_id);
