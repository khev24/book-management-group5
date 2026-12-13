CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(150) NOT NULL,
  isbn VARCHAR(20) NOT NULL UNIQUE,
  category_id INT NOT NULL,
  year_published SMALLINT NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);


INSERT INTO categories (name) VALUES
  ('Fiction'), ('Science'), ('Technology');

INSERT INTO books
  (title, author, isbn, category_id, year_published, quantity)
VALUES
  ('Noli Me Tangere', 'Jose Rizal', 'SAMPLE-0001', 1, 1887, 3),
  ('A Brief History of Time', 'Stephen Hawking', 'SAMPLE-0002', 2, 1988, 2),
  ('Clean Code', 'Robert C. Martin', 'SAMPLE-0003', 3, 2008, 5);
