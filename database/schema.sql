CREATE TABLE members (
   id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
   first_name VARCHAR(255) NOT NULL,
   last_name VARCHAR(255) NOT NULL,
   email VARCHAR(255) NOT NULL,
   telephone VARCHAR(255) NOT NULL,
   date_of_registration DATE NOT NULL,
   status_ ENUM ('enabled', 'active') NOT NULL DEFAULT 'active'
);

CREATE TABLE books (
   id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
   title VARCHAR(255) NOT NULL,
   author VARCHAR(255) NOT NULL,
   isbn VARCHAR(255) NOT NULL,
   realase_date DATE NOT NULL,
   copies_number INT
);

CREATE TABLE categories (
   id INT AUTO_INCREMENT PRIMARY KEY,
   label VARCHAR(255),
   description VARCHAR(255)
);

CREATE TABLE ready (
   id INT AUTO_INCREMENT PRIMARY KEY,
   member_id INT NOT NULL,
   book_id INT NOT NULL,
   realase_date DATE,
   return_date DATE,
   CONSTRAINT fk_ready_member FOREIGN KEY (member_id) REFERENCES members (id) ON DELETE CASCADE ON UPDATE CASCADE,
   CONSTRAINT fk_ready_book FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE catgbook (
   categorie_id INT NOT NULL,
   book_id INT NOT NULL,
   PRIMARY KEY (categorie_id, book_id),
   CONSTRAINT fk_catgbook_category FOREIGN KEY (categorie_id) REFERENCES categories (id) ON DELETE CASCADE ON UPDATE CASCADE,
   CONSTRAINT fk_catgbook_book FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE ON UPDATE CASCADE
);