CREATE TABLE categories (
    id INTEGER PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

CREATE TABLE products (
     id INTEGER PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id INTEGER NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO cateogries (id,name) VALUES
(1, 'Fruit'),
(2, 'Bakery'),
(3, 'Dry Goods'),
(4, 'Vegetalbe');

INSERT INTO products (id,name, category_id) VALUES
(1, 'Apples', 1),
(2, 'Bannanas', 1),
(3, 'Oranges', 1),
(4, 'Strawberrys', 1),
(5, 'Bread', 2),
(6, 'Appcakeles', 2),
(7, 'Cookies', 2),
(8, 'Pasta', 3),
(9, 'Rice', 3),
(10, 'Cereal', 3);