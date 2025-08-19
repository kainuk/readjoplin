create table notes
(
    id      INTEGER
        constraint notes_pk
            primary key autoincrement,
    note_id TEXT
        constraint notes_uk1
            unique,
    title   integer
);
create table tags
(
    id             integer
        constraint tags_pk
            primary key autoincrement,
    note_reference integer not null
        constraint tags_notes_id_fk
            references notes,
    tag            TEXT    not null
);
