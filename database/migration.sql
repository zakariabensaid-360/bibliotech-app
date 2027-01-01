ALTER TABLE books
    MODIFY COLUMN isbn VARCHAR(20) NULL DEFAULT NULL,
    ADD CONSTRAINT uq_books_isbn UNIQUE (isbn),
    ADD COLUMN type ENUM('book', 'dvd') DEFAULT null;

ALTER TABLE members
ADD COLUMN role ENUM("admin","librarian") DEFAULT null;
